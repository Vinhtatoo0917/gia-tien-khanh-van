<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Pipeline xử lý ảnh tự động:
 * 1) Nhận file upload hoặc tải từ URL bên ngoài (Facebook, Zalo, Google Drive...)
 * 2) Nâng độ nét & cân sáng nhẹ (GD unsharp convolution / Cloudinary e_improve + e_sharpen)
 * 3) Resize tối ưu (max 1600px) & nén sang định dạng WebP (giảm 60–80% dung lượng)
 * 4) Đẩy lên Cloudinary CDN lấy đường dẫn HTTPS vĩnh viễn (tự fallback về public/uploads nếu chưa cấu hình key)
 */
class ImagePipelineService
{
    public function processAndUpload(UploadedFile|string $source, bool $enhance = true, int $maxWidth = 1600, int $quality = 76): array
    {
        $rawBytes = null;
        if ($source instanceof UploadedFile) {
            $rawBytes = file_get_contents($source->getRealPath());
        } else {
            $this->assertSafeExternalImageUrl($source);
            $res = Http::timeout(20)->withHeaders([
                'User-Agent' => 'Mozilla/5.0',
            ])->get($source);
            if (! $res->successful()) {
                throw new \RuntimeException('Không tải được ảnh từ đường dẫn đã nhập (HTTP ' . $res->status() . ').');
            }
            $contentType = strtolower((string) $res->header('Content-Type'));
            if ($contentType !== '' && ! str_starts_with($contentType, 'image/')) {
                throw new \RuntimeException('Đường dẫn được cung cấp không phải là tệp hình ảnh hợp lệ.');
            }
            $rawBytes = $res->body();
            if (strlen($rawBytes) > 15 * 1024 * 1024) {
                throw new \RuntimeException('Dung lượng ảnh vượt quá giới hạn an toàn (15MB).');
            }
        }

        if (! $rawBytes) {
            throw new \RuntimeException('Dữ liệu ảnh trống.');
        }

        $originalKb = (int) ceil(strlen($rawBytes) / 1024);

        // Tối ưu cục bộ: nâng nét, thu gọn kích thước và nén sang WebP bằng PHP GD
        $optimizedBytes = $this->enhanceAndCompressToWebp($rawBytes, $enhance, $maxWidth, $quality);
        $compressedKb = (int) ceil(strlen($optimizedBytes) / 1024);

        // Bước 4: Đẩy lên Cloudinary nếu đã cấu hình khóa API
        $cloudName = config('cloudinary.cloud_name');
        $apiKey    = config('cloudinary.api_key');
        $apiSecret = config('cloudinary.api_secret');
        $preset    = config('cloudinary.upload_preset');
        $folder    = config('cloudinary.folder', 'gia-tien-khanh-van');

        if ($cloudName && (($apiKey && $apiSecret) || $preset)) {
            $tmpPath = tempnam(sys_get_temp_dir(), 'kv_img_') . '.webp';
            file_put_contents($tmpPath, $optimizedBytes);

            try {
                $endpoint = "https://api.cloudinary.com/v1_1/{$cloudName}/image/upload";
                $payload = ['folder' => $folder];

                if ($preset) {
                    $payload['upload_preset'] = $preset;
                } else {
                    $timestamp = time();
                    $toSign = "folder={$folder}&timestamp={$timestamp}{$apiSecret}";
                    $payload['api_key'] = $apiKey;
                    $payload['timestamp'] = $timestamp;
                    $payload['signature'] = sha1($toSign);
                }

                $upload = Http::timeout(30)
                    ->attach('file', file_get_contents($tmpPath), 'khanhvan-' . Str::random(8) . '.webp')
                    ->post($endpoint, $payload);

                if ($upload->successful()) {
                    $json = $upload->json();
                    $secureUrl = $json['secure_url'] ?? null;
                    if ($secureUrl && $enhance) {
                        // Add on-the-fly Cloudinary enhancement + auto WebP compression
                        $secureUrl = str_replace(
                            '/upload/',
                            '/upload/e_improve,e_sharpen:60,q_auto:good,f_auto/',
                            $secureUrl
                        );
                    }
                    return [
                        'url' => $secureUrl,
                        'public_id' => $json['public_id'] ?? null,
                        'provider' => 'cloudinary',
                        'original_size_kb' => $originalKb,
                        'compressed_size_kb' => $compressedKb,
                    ];
                }
            } finally {
                @unlink($tmpPath);
            }
        }

        // Dự phòng: lưu tệp WebP đã tối ưu cục bộ trong thư mục public/uploads/
        $uploadDir = public_path('uploads');
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $filename = 'kv-' . now()->format('Ymd-His') . '-' . Str::random(5) . '.webp';
        file_put_contents($uploadDir . DIRECTORY_SEPARATOR . $filename, $optimizedBytes);

        return [
            'url' => '/uploads/' . $filename,
            'public_id' => null,
            'provider' => 'local_webp',
            'original_size_kb' => $originalKb,
            'compressed_size_kb' => $compressedKb,
        ];
    }

    private function enhanceAndCompressToWebp(string $bytes, bool $enhance, int $maxWidth, int $quality): string
    {
        if (! function_exists('imagecreatefromstring') || ! function_exists('imagewebp')) {
            return $bytes;
        }

        $src = @imagecreatefromstring($bytes);
        if (! $src) {
            throw new \RuntimeException('Định dạng ảnh không hợp lệ.');
        }

        $w = imagesx($src);
        $h = imagesy($src);

        // Resize down if larger than $maxWidth (or slight upscale if tiny < 900px and enhance is enabled)
        if ($w > $maxWidth) {
            $newW = $maxWidth;
            $newH = (int) round($h * ($maxWidth / $w));
        } elseif ($enhance && $w < 900) {
            $scale = min(1.8, 1200 / max(1, $w));
            $newW = (int) round($w * $scale);
            $newH = (int) round($h * $scale);
        } else {
            $newW = $w;
            $newH = $h;
        }

        $dst = imagecreatetruecolor($newW, $newH);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $w, $h);

        if ($enhance && function_exists('imageconvolution')) {
            // Subtle crisp wedding-editorial sharpening kernel
            $sharpen = [
                [-0.15, -0.35, -0.15],
                [-0.35,  3.00, -0.35],
                [-0.15, -0.35, -0.15],
            ];
            @imageconvolution($dst, $sharpen, 1.0, 0);
            // Gentle brightness/contrast polish for sunlit bridal tones
            @imagefilter($dst, IMG_FILTER_CONTRAST, -6);
            @imagefilter($dst, IMG_FILTER_BRIGHTNESS, 4);
        }

        ob_start();
        imagewebp($dst, null, $quality);
        $webpBytes = ob_get_clean();

        imagedestroy($src);
        imagedestroy($dst);

        return $webpBytes ?: $bytes;
    }

    /**
     * Chống SSRF: chỉ cho phép URL http/https trỏ tới IP công cộng hợp lệ,
     * chặn localhost, mạng nội bộ (127.0.0.0/8, 10.0.0.0/8, 192.168.0.0/16, 169.254.0.0/16...).
     */
    private function assertSafeExternalImageUrl(string $url): void
    {
        $parts = parse_url(trim($url));
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = (string) ($parts['host'] ?? '');

        if (! in_array($scheme, ['http', 'https'], true) || $host === '') {
            throw new \RuntimeException('Đường dẫn ảnh không hợp lệ.');
        }

        $ip = filter_var($host, FILTER_VALIDATE_IP) ? $host : gethostbyname($host);
        if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            throw new \RuntimeException('Không cho phép tải ảnh từ địa chỉ mạng nội bộ.');
        }
    }
}
