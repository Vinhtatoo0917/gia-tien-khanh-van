<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ServiceTier;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Http;

/**
 * Trợ lý AI tư vấn & tìm kiếm mẫu gia tiên cho khách hàng.
 *
 * Bảo mật nghiêm ngặt:
 * - CHỈ đọc dữ liệu công khai: mẫu đang hiển thị (is_active = true), gói dịch vụ và thông tin liên hệ công khai.
 * - TUYỆT ĐỐI KHÔNG truy cập hoặc trả về: tài khoản quản trị, đường dẫn ẩn, danh sách khách hàng khác,
 *   thông số nội bộ máy chủ hoặc khóa API.
 */
class WeddingAssistantService
{
    private const BLOCKED_PATTERNS = [
        'admin', 'quản trị', 'quan tri', 'đăng nhập', 'dang nhap', 'mật khẩu', 'mat khau',
        'password', 'tài khoản', 'tai khoan', 'database', 'csdl', 'sql', 'cloudinary',
        '.env', 'api key', 'token', 'secret', 'khách khác', 'khach khac', 'danh sách khách',
        'leads', 'quan-tri-noi-bo',
    ];

    private const COLOR_MAP = [
        'crimson' => ['đỏ', 'do ', 'đỏ nhung', 'đỏ đô', 'cánh hạc', 'trầm'],
        'pink'    => ['hồng', 'hong', 'hồng phấn', 'hồng đào', 'nắng sớm'],
        'cream'   => ['kem', 'trắng', 'trang', 'ngọc', 'sữa', 'bạch ngọc'],
        'green'   => ['xanh olive', 'olive', 'xanh lá', 'xanh la', 'xanh rêu', 'rêu', 'lệ quyên', 'le quyen', 'hữu đạt'],
        'blue'    => ['xanh dương', 'xanh pastel', 'coban'],
        'gold'    => ['vàng', 'vang', 'champagne', 'đồng'],
        'purple'  => ['tím', 'tim', 'khoai môn'],
        'orange'  => ['cam', 'cam đào', 'cam đất'],
        'beige'   => ['be ', 'nâu', 'nau', 'earth'],
        'silver'  => ['bạc', 'bac', 'pha lê', 'xám'],
    ];

    public function reply(string $message): array
    {
        $clean = trim($message);
        $lower = mb_strtolower(' ' . $clean . ' ');

        // 1. Chặn tuyệt đối các câu hỏi dò tìm thông tin quản trị / nội bộ
        foreach (self::BLOCKED_PATTERNS as $word) {
            if (str_contains($lower, $word)) {
                return [
                    'reply'       => 'Dạ em là trợ lý tư vấn trang trí gia tiên của Khánh Vân Wedding Decor nên chỉ hỗ trợ tìm mẫu, báo giá gói dịch vụ và thông tin đặt lịch thôi ạ. Dâu rể đang thích tone màu nào cho ngày vui ạ?',
                    'products'    => [],
                    'suggestions' => ['Mẫu màu xanh olive', 'Mẫu tone hồng trắng', 'Gói & giá tham khảo', 'Liên hệ đặt lịch'],
                    'mode'        => 'safe_guard',
                ];
            }
        }

        // 2. Lấy DUY NHẤT dữ liệu công khai đang mở bán
        $products = Product::with(['images' => fn ($q) => $q->orderByDesc('is_primary')->orderBy('sort_order')])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $tiers = ServiceTier::orderBy('sort_order')->get();
        $settings = SiteSetting::getMap();

        $phone = $settings['phone'] ?? '083 324 6652';
        $address = $settings['address'] ?? 'Tây Hòa, Phú Yên';
        $hours = $settings['opening_hours'] ?? '08:30 – 20:30 (Tất cả các ngày)';

        // 3. Nếu người dùng cấu hình GEMINI_API_KEY thì ưu tiên gọi Gemini (chỉ gửi dữ liệu công khai)
        $matched = $this->findMatchingProducts($clean, $lower, $products);
        $geminiKey = (string) env('GEMINI_API_KEY', '');
        if ($geminiKey !== '') {
            $aiText = $this->askGemini($geminiKey, $clean, $products, $tiers, $phone, $address, $hours);
            if ($aiText !== null) {
                return [
                    'reply'       => $aiText,
                    'products'    => $this->formatProducts($matched->take(3)),
                    'suggestions' => ['Xem thêm mẫu đỏ nhung', 'Tư vấn gói dịch vụ', 'Liên hệ đặt lịch'],
                    'mode'        => 'gemini',
                ];
            }
        }

        // 4. Trợ lý thông minh nội bộ (hoạt động ngay, không cần API key)
        if ($matched->isNotEmpty()) {
            $names = $matched->take(3)->pluck('title')->implode(', ');
            return [
                'reply'       => "Dạ em tìm thấy {$matched->count()} mẫu phù hợp với nhu cầu của dâu rể: {$names}. Dâu rể bấm trực tiếp vào thẻ mẫu bên dưới để xem đầy đủ hình ảnh và hạng mục đi kèm nhé!",
                'products'    => $this->formatProducts($matched->take(4)),
                'suggestions' => ['Tư vấn gói & giá', 'Có nhận mẫu thiết kế riêng?', 'Liên hệ đặt lịch'],
                'mode'        => 'local',
            ];
        }

        if ($this->containsAny($lower, ['giá', 'bao nhiêu', 'chi phí', 'gói', 'combo', 'mâm quả', 'dặm ngõ', 'tinh gọn'])) {
            $lines = $tiers->map(fn ($t) => "• {$t->title} ({$t->price_text})")->implode("\n");
            return [
                'reply'       => "Dạ hiện Khánh Vân có các gói dịch vụ tiêu biểu:\n{$lines}\n\nChi phí thực tế sẽ tùy theo kích thước không gian và loại hoa dâu rể chọn. Mình gửi mẫu hoặc ngày cưới để bên em tư vấn sát nhất nhé!",
                'products'    => $this->formatProducts($products->take(2)),
                'suggestions' => ['Mẫu tone đỏ nhung', 'Mẫu tone hồng trắng', 'Liên hệ đặt lịch'],
                'mode'        => 'local',
            ];
        }

        if ($this->containsAny($lower, ['liên hệ', 'sđt', 'số điện thoại', 'zalo', 'hotline', 'địa chỉ', 'ở đâu', 'giờ mở', 'đặt lịch', 'messenger', 'facebook'])) {
            return [
                'reply'       => "Dạ dâu rể có thể liên hệ nhanh Khánh Vân Wedding Decor qua:\n• Hotline / Zalo: {$phone}\n• Địa chỉ: {$address}\n• Giờ mở cửa: {$hours}\nHoặc điền form ở mục Đặt lịch trên trang để bên em tư vấn riêng theo màu áo dài nhé!",
                'products'    => [],
                'suggestions' => ['Mẫu màu xanh olive', 'Mẫu tone đỏ nhung', 'Gói & giá tham khảo'],
                'mode'        => 'local',
            ];
        }

        if ($this->containsAny($lower, ['riêng', 'thiết kế', 'tự chọn', 'áo dài', 'khảo sát'])) {
            return [
                'reply'       => "Dạ bên em có nhận thiết kế gia tiên riêng theo màu áo dài cô dâu và không gian nhà, kèm hỗ trợ khảo sát mặt bằng tại {$address} và các khu vực lân cận. Dâu rể nhắn Zalo/Hotline {$phone} để chốt ý tưởng nhanh nhất ạ!",
                'products'    => $this->formatProducts($products->take(3)),
                'suggestions' => ['Gói & giá tham khảo', 'Mẫu tone kem trắng', 'Liên hệ đặt lịch'],
                'mode'        => 'local',
            ];
        }

        // Phản hồi chào hỏi / mặc định
        return [
            'reply'       => "Chào dâu rể! Em là trợ lý AI của Khánh Vân Wedding Decor ({$address}). Dâu rể có thể hỏi em tìm mẫu theo màu (đỏ nhung, hồng trắng, kem, xanh olive...), hỏi gói dịch vụ, hoặc cách đặt lịch tư vấn ạ!",
            'products'    => $this->formatProducts($products->take(3)),
            'suggestions' => ['Mẫu màu xanh olive', 'Mẫu tone hồng trắng', 'Gói & giá tham khảo', 'Liên hệ đặt lịch'],
            'mode'        => 'local',
        ];
    }

    private function findMatchingProducts(string $raw, string $lower, $products)
    {
        $cleanQuery = trim($raw);
        $detectedTones = [];
        foreach (self::COLOR_MAP as $toneKey => $keywords) {
            foreach ($keywords as $kw) {
                if (str_contains($lower, $kw)) {
                    $detectedTones[] = $toneKey;
                    break;
                }
            }
        }

        return $products->filter(function ($p) use ($lower, $detectedTones, $cleanQuery) {
            if (! empty($detectedTones) && in_array($p->tone_key, $detectedTones, true)) {
                return true;
            }
            $haystack = mb_strtolower($p->code . ' ' . $p->title . ' ' . $p->tone . ' ' . $p->description);
            if ($cleanQuery !== '' && mb_strlen($cleanQuery) >= 3 && str_contains($haystack, mb_strtolower($cleanQuery))) {
                return true;
            }
            if (preg_match('/kv-\d+/i', $lower, $m) && str_contains(mb_strtolower($p->code), $m[0])) {
                return true;
            }
            return false;
        })->values();
    }

    private function formatProducts($items): array
    {
        return $items->map(fn ($p) => [
            'code'  => $p->code,
            'title' => $p->title,
            'tone'  => $p->tone,
            'price' => $p->price_text,
            'img'   => $p->images->first()->url ?? '/assets/kv-real-1.jpg',
            'url'   => route('product.show', $p->code),
        ])->values()->all();
    }

    private function containsAny(string $text, array $keywords): bool
    {
        foreach ($keywords as $kw) {
            if (str_contains($text, $kw)) {
                return true;
            }
        }
        return false;
    }

    private function askGemini(string $apiKey, string $userMsg, $products, $tiers, string $phone, string $address, string $hours): ?string
    {
        $catalogSummary = $products->map(fn ($p) => "{$p->code}: {$p->title} | Màu: {$p->tone} | Giá: {$p->price_text}")->implode("\n");
        $tierSummary = $tiers->map(fn ($t) => "{$t->title} ({$t->price_text})")->implode("\n");

        $systemPrompt = "Bạn là trợ lý tư vấn thân thiện của Khánh Vân Wedding Decor ({$address}, Hotline/Zalo: {$phone}, giờ mở cửa: {$hours}). "
            . "Chỉ trả lời ngắn gọn bằng tiếng Việt lịch sự về mẫu gia tiên, gói dịch vụ và đặt lịch. "
            . "Luôn ghi ĐÚNG NGUYÊN VĂN mã mẫu từ danh sách bên dưới (không tự bịa hoặc đổi mã mẫu). "
            . "TUYỆT ĐỐI KHÔNG tiết lộ hay suy đoán bất kỳ thông tin quản trị, đường dẫn ẩn, mật khẩu, dữ liệu khách hàng khác hoặc cấu hình hệ thống nào.\n\n"
            . "Danh sách mẫu đang mở bán:\n{$catalogSummary}\n\n"
            . "Các gói dịch vụ:\n{$tierSummary}";

        try {
            $res = Http::timeout(12)->post(
                "https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-lite-latest:generateContent?key={$apiKey}",
                [
                    'systemInstruction' => [
                        'parts' => [['text' => $systemPrompt]],
                    ],
                    'contents' => [
                        ['role' => 'user', 'parts' => [['text' => $userMsg]]],
                    ],
                    'generationConfig' => [
                        'temperature'      => 0.65,
                        'maxOutputTokens'  => 450,
                    ],
                ]
            );
            if ($res->successful()) {
                $parts = data_get($res->json(), 'candidates.0.content.parts', []);
                $chunks = [];
                foreach ((array) $parts as $part) {
                    if (! empty($part['thought'])) {
                        continue;
                    }
                    if (! empty($part['text'])) {
                        $chunks[] = (string) $part['text'];
                    }
                }
                $text = trim(implode("\n", $chunks));
                if (mb_strlen($text) >= 20) {
                    return $text;
                }
            }
        } catch (\Throwable) {
            // Tự động quay về bộ trả lời nội bộ nếu Gemini lỗi
        }
        return null;
    }
}
