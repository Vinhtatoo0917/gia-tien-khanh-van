<?php

namespace App\Http\Controllers;

use App\Models\AlbumMedia;
use App\Models\Lead;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ServiceTier;
use App\Models\SiteSetting;
use App\Services\ImagePipelineService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Bộ điều khiển trang quản trị ẩn (chỉ truy cập qua đường dẫn bí mật ADMIN_SECRET_PATH):
 * - Đăng nhập / Đăng xuất
 * - Chỉnh sửa toàn bộ nội dung, tiêu đề, SEO, logo, nhạc, chân trang
 * - Thêm / Sửa / Xóa gói dịch vụ, mẫu gia tiên (nhiều ảnh chính & phụ), ảnh album và khách tư vấn
 * - Mọi ảnh tải lên đều tự động nâng nét, nén WebP và lưu link vào cơ sở dữ liệu
 */
class AdminController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $creds = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($creds, true)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        Log::warning('Admin login failed', [
            'ip'    => $request->ip(),
            'email' => $creds['email'],
        ]);

        return back()->withErrors(['email' => 'Email hoặc mật khẩu chưa đúng.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|string',
            'new_password'     => 'required|string|min:8|confirmed',
        ], [
            'new_password.min'       => 'Mật khẩu mới phải có ít nhất 8 ký tự.',
            'new_password.confirmed' => 'Xác nhận mật khẩu mới chưa khớp.',
        ]);

        $user = Auth::user();
        if (! $user || ! Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại chưa đúng.']);
        }

        $user->update(['password' => Hash::make($data['new_password'])]);
        $request->session()->regenerate();

        return back()->with('success', 'Đã đổi mật khẩu quản trị an toàn!');
    }

    public function dashboard(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $products = Product::with('images')
            ->when($q, fn ($query) => $query->where('code', 'like', "%{$q}%")
                ->orWhere('title', 'like', "%{$q}%")
                ->orWhere('tone', 'like', "%{$q}%"))
            ->orderBy('sort_order')
            ->get();

        $tiers = ServiceTier::orderBy('sort_order')->get();
        $media = AlbumMedia::when($q, fn ($query) => $query->where('caption', 'like', "%{$q}%")
                ->orWhere('section', 'like', "%{$q}%"))
            ->orderBy('section')
            ->orderBy('sort_order')
            ->get();

        $leads = Lead::when($q, fn ($query) => $query->where('couple_name', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")
                ->orWhere('notes', 'like', "%{$q}%"))
            ->latest()
            ->get();

        $settings = SiteSetting::getMap();
        $cloudinaryReady = (bool) (config('cloudinary.cloud_name') && (config('cloudinary.api_key') || config('cloudinary.upload_preset')));

        return view('admin.dashboard', compact('products', 'tiers', 'media', 'leads', 'settings', 'q', 'cloudinaryReady'));
    }

    private function shouldProcessExternalUrl(?string $url): bool
    {
        if (blank($url)) {
            return false;
        }
        $url = trim($url);
        if (! preg_match('#^https?://#i', $url)) {
            return false;
        }
        $cloudName = (string) config('cloudinary.cloud_name');
        if ($cloudName && str_contains($url, 'res.cloudinary.com/' . $cloudName)) {
            return false;
        }
        if (str_contains($url, '/uploads/kv-')) {
            return false;
        }
        return true;
    }

    public function updateSettings(Request $request, ImagePipelineService $pipeline)
    {
        $request->validate([
            'logo_file'       => 'nullable|image|max:10240',
            'book_photo_file' => 'nullable|image|max:12288',
        ]);

        $keys = [
            // Branding, SEO & Music
            'seo_title', 'seo_description', 'seo_keywords',
            'logo_url', 'music_url', 'brand_name', 'brand_sub',
            // Intro Curtain
            'intro_eyebrow', 'intro_vow', 'intro_skip_text',
            // Hero
            'hero_kicker', 'hero_title', 'hero_script', 'hero_lead',
            'hero_btn_primary', 'hero_btn_secondary',
            // Contact
            'phone', 'address', 'messenger_url', 'facebook_url',
            'facebook_label', 'opening_hours',
            // Scrapbook Album
            'album_tag', 'album_title', 'album_sub', 'album_btn_text',
            // Vow Band & Metrics
            'vow_quote',
            'stat1_num', 'stat1_label',
            'stat2_num', 'stat2_label',
            'stat3_num', 'stat3_label',
            // Services
            'services_tag', 'services_title', 'services_featured_badge', 'services_btn_text',
            // Mosaic
            'mosaic_tag', 'mosaic_title',
            // Booking Section
            'contact_card1_label', 'contact_card2_label', 'contact_card2_value', 'contact_card3_label',
            'book_photo_url', 'book_photo_script', 'book_photo_title',
            'book_tag', 'book_form_title', 'book_form_title_em', 'book_btn_text',
            // Catalog Page
            'catalog_tag', 'catalog_title', 'catalog_title_em', 'catalog_lead', 'catalog_quick_keywords',
            // Product Detail Page
            'detail_includes_heading', 'detail_order_btn', 'detail_related_tag', 'detail_related_title',
            // Footer
            'footer_about', 'footer_services_title', 'footer_areas_title', 'footer_areas',
            'footer_areas_note', 'footer_contact_title', 'footer_copyright', 'footer_script',
        ];
        foreach ($keys as $key) {
            if ($request->has($key)) {
                $val = (string) $request->input($key, '');
                if (in_array($key, ['logo_url', 'music_url', 'book_photo_url', 'messenger_url', 'facebook_url'], true)) {
                    if ($val !== '' && ! preg_match('#^(https?://|/)#i', trim($val))) {
                        continue;
                    }
                }
                SiteSetting::setValue($key, $val);
            }
        }

        // Auto enhance → WebP → Cloudinary for Logo & Book Photo
        $processedNotes = [];
        foreach (['logo' => 'logo_url', 'book_photo' => 'book_photo_url'] as $prefix => $settingKey) {
            $fileField = $prefix . '_file';
            $currentVal = $request->input($settingKey);
            $source = null;

            if ($request->hasFile($fileField)) {
                $source = $request->file($fileField);
            } elseif ($this->shouldProcessExternalUrl($currentVal)) {
                $source = $currentVal;
            }

            if ($source !== null) {
                $uploaded = $pipeline->processAndUpload($source, true);
                SiteSetting::setValue($settingKey, $uploaded['url']);
                $processedNotes[] = "{$settingKey} ({$uploaded['original_size_kb']}KB → {$uploaded['compressed_size_kb']}KB)";
            }
        }

        $msg = 'Đã lưu toàn bộ nội dung, SEO, liên hệ & giao diện lên Database!';
        if (! empty($processedNotes)) {
            $msg .= ' Ảnh đã tự động nâng nét, nén WebP & lưu link: ' . implode(', ', $processedNotes);
        }
        return back()->with('success', $msg);
    }

    public function storeTier(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:160',
            'label'       => 'nullable|string|max:160',
            'price_text'  => 'nullable|string|max:160',
            'items_text'  => 'nullable|string',
            'is_featured' => 'nullable|boolean',
            'sort_order'  => 'nullable|integer|min:0',
        ]);

        $items = array_values(array_filter(array_map('trim', explode("\n", (string) ($data['items_text'] ?? '')))));
        $tier = ServiceTier::create([
            'title'       => $data['title'],
            'label'       => $data['label'] ?? null,
            'price_text'  => $data['price_text'] ?? null,
            'items'       => $items,
            'is_featured' => $request->boolean('is_featured'),
            'sort_order'  => $request->integer('sort_order', 10),
        ]);

        return back()->with('success', 'Đã thêm gói dịch vụ mới: ' . $tier->title);
    }

    public function updateTier(Request $request, ServiceTier $tier)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:160',
            'label'       => 'nullable|string|max:160',
            'price_text'  => 'nullable|string|max:160',
            'items_text'  => 'nullable|string',
            'is_featured' => 'nullable|boolean',
            'sort_order'  => 'nullable|integer|min:0',
        ]);

        $items = array_values(array_filter(array_map('trim', explode("\n", (string) ($data['items_text'] ?? '')))));
        $tier->update([
            'title'       => $data['title'],
            'label'       => $data['label'],
            'price_text'  => $data['price_text'],
            'items'       => $items,
            'is_featured' => $request->boolean('is_featured'),
            'sort_order'  => $request->has('sort_order') ? $request->integer('sort_order') : $tier->sort_order,
        ]);

        return back()->with('success', 'Đã cập nhật gói dịch vụ ' . $tier->title);
    }

    public function deleteTier(ServiceTier $tier)
    {
        $name = $tier->title;
        $tier->delete();
        return back()->with('success', 'Đã xóa gói dịch vụ ' . $name);
    }

    private function parseSpecs(?string $specsText): array
    {
        if (blank($specsText)) {
            return [
                ['label' => 'Bàn gia tiên & Bàn họ', 'value' => '1 bàn thờ + 1 bàn dài 2 họ'],
                ['label' => 'Số lượng ghế', 'value' => '12 ghế đồng bộ'],
                ['label' => 'Cổng cưới / Phông', 'value' => 'Thiết kế theo yêu cầu'],
                ['label' => 'Bình nước & Ấm trà', 'value' => '12 chai nước + 1 bộ trà sứ'],
            ];
        }
        $specs = [];
        foreach (explode("\n", $specsText) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = array_map('trim', explode('|', $line, 2));
            $specs[] = [
                'label' => $parts[0] ?? 'Thông số',
                'value' => $parts[1] ?? '',
            ];
        }
        return $specs;
    }

    private function attachProductImages(Request $request, Product $product, ImagePipelineService $pipeline, bool $isUpdate = false): void
    {
        // Primary image (file or URL)
        if ($request->hasFile('image_file') || $request->filled('image_url')) {
            $source = $request->hasFile('image_file') ? $request->file('image_file') : $request->input('image_url');
            $uploaded = $pipeline->processAndUpload($source, true);
            $product->images()->where('is_primary', true)->update(['is_primary' => false]);
            $product->images()->create([
                'url'                => $uploaded['url'],
                'public_id'          => $uploaded['public_id'],
                'caption'            => $product->title . ' (Ảnh chính)',
                'original_size_kb'   => $uploaded['original_size_kb'],
                'compressed_size_kb' => $uploaded['compressed_size_kb'],
                'is_primary'         => true,
                'sort_order'         => 0,
            ]);
        }

        // Multiple secondary / gallery files
        $sort = ((int) $product->images()->max('sort_order')) + 1;
        if ($request->hasFile('gallery_files')) {
            foreach ((array) $request->file('gallery_files') as $file) {
                if (! $file || ! $file->isValid()) {
                    continue;
                }
                $uploaded = $pipeline->processAndUpload($file, true);
                $product->images()->create([
                    'url'                => $uploaded['url'],
                    'public_id'          => $uploaded['public_id'],
                    'caption'            => $product->title,
                    'original_size_kb'   => $uploaded['original_size_kb'],
                    'compressed_size_kb' => $uploaded['compressed_size_kb'],
                    'is_primary'         => false,
                    'sort_order'         => $sort++,
                ]);
            }
        }

        // Multiple secondary / gallery URLs (one per line)
        $galleryUrls = trim((string) $request->input('gallery_urls', ''));
        if ($galleryUrls !== '') {
            foreach (explode("\n", $galleryUrls) as $line) {
                $url = trim($line);
                if (! preg_match('#^https?://#i', $url)) {
                    continue;
                }
                $uploaded = $pipeline->processAndUpload($url, true);
                $product->images()->create([
                    'url'                => $uploaded['url'],
                    'public_id'          => $uploaded['public_id'],
                    'caption'            => $product->title,
                    'original_size_kb'   => $uploaded['original_size_kb'],
                    'compressed_size_kb' => $uploaded['compressed_size_kb'],
                    'is_primary'         => false,
                    'sort_order'         => $sort++,
                ]);
            }
        }

        // Ensure at least one image is marked primary if any images exist
        if ($product->images()->count() > 0 && ! $product->images()->where('is_primary', true)->exists()) {
            $first = $product->images()->orderBy('sort_order')->first();
            $first?->update(['is_primary' => true, 'sort_order' => 0]);
        }
    }

    private function generateNextProductCode(): string
    {
        $maxNum = 0;
        foreach (Product::pluck('code') as $code) {
            if (preg_match('/KV-(\d+)/i', (string) $code, $m)) {
                $maxNum = max($maxNum, (int) $m[1]);
            }
        }
        return 'KV-' . str_pad((string) ($maxNum + 1), 2, '0', STR_PAD_LEFT);
    }

    public function storeProduct(Request $request, ImagePipelineService $pipeline)
    {
        $data = $request->validate([
            'code'            => 'nullable|string|max:30|unique:products,code',
            'title'           => 'required|string|max:160',
            'tone'            => 'nullable|string|max:120',
            'tone_key'        => 'required|in:crimson,pink,cream,green,blue,gold,purple,orange,beige,silver,custom',
            'price_text'      => 'nullable|string|max:120',
            'description'     => 'nullable|string',
            'includes'        => 'nullable|string',
            'specs_text'      => 'nullable|string',
            'sort_order'      => 'nullable|integer|min:0',
            'is_active'       => 'nullable|boolean',
            'image_file'      => 'nullable|image|max:10240',
            'image_url'       => 'nullable|url',
            'gallery_files'   => 'nullable|array',
            'gallery_files.*' => 'nullable|image|max:10240',
            'gallery_urls'    => 'nullable|string',
            'enhance'         => 'nullable|boolean',
        ]);

        $autoCode = ! empty($data['code']) ? strtoupper($data['code']) : $this->generateNextProductCode();
        $nextOrder = ((int) Product::max('sort_order')) + 1;

        $product = Product::create([
            'code'        => $autoCode,
            'slug'        => Str::slug($autoCode . '-' . $data['title']),
            'title'       => $data['title'],
            'tone'        => $data['tone'],
            'tone_key'    => $data['tone_key'],
            'price_text'  => $data['price_text'] ?: 'Tư vấn theo kích thước',
            'description' => $data['description'],
            'specs'       => $this->parseSpecs($data['specs_text'] ?? null),
            'includes'    => array_values(array_filter(array_map('trim', explode("\n", (string) ($data['includes'] ?? ''))))),
            'sort_order'  => $request->has('sort_order') ? $request->integer('sort_order') : $nextOrder,
            'is_active'   => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]);

        $this->attachProductImages($request, $product, $pipeline, false);

        return back()->with('success', 'Đã thêm mẫu gia tiên ' . $product->code . ' kèm bộ ảnh thành công!');
    }

    public function updateProduct(Request $request, Product $product, ImagePipelineService $pipeline)
    {
        $data = $request->validate([
            'code'            => 'nullable|string|max:30|unique:products,code,' . $product->id,
            'title'           => 'required|string|max:160',
            'tone'            => 'nullable|string|max:120',
            'tone_key'        => 'required|in:crimson,pink,cream,green,blue,gold,purple,orange,beige,silver,custom',
            'price_text'      => 'nullable|string|max:120',
            'description'     => 'nullable|string',
            'includes'        => 'nullable|string',
            'specs_text'      => 'nullable|string',
            'sort_order'      => 'nullable|integer|min:0',
            'is_active'       => 'nullable|boolean',
            'image_file'      => 'nullable|image|max:10240',
            'image_url'       => 'nullable|url',
            'gallery_files'   => 'nullable|array',
            'gallery_files.*' => 'nullable|image|max:10240',
            'gallery_urls'    => 'nullable|string',
            'enhance'         => 'nullable|boolean',
        ]);

        $newCode = ! empty($data['code']) ? strtoupper($data['code']) : $product->code;
        $product->update([
            'code'        => $newCode,
            'slug'        => Str::slug($newCode . '-' . $data['title']),
            'title'       => $data['title'],
            'tone'        => $data['tone'],
            'tone_key'    => $data['tone_key'],
            'price_text'  => $data['price_text'] ?: 'Tư vấn theo kích thước',
            'description' => $data['description'],
            'specs'       => $request->has('specs_text') ? $this->parseSpecs($data['specs_text']) : $product->specs,
            'includes'    => array_values(array_filter(array_map('trim', explode("\n", (string) ($data['includes'] ?? ''))))),
            'sort_order'  => $request->has('sort_order') ? $request->integer('sort_order') : $product->sort_order,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        $this->attachProductImages($request, $product, $pipeline, true);

        return back()->with('success', 'Đã cập nhật mẫu gia tiên ' . $product->code . '!');
    }

    public function updateProductPrice(Request $request, Product $product)
    {
        $data = $request->validate([
            'price_text' => 'required|string|max:120',
        ]);

        $product->update(['price_text' => trim($data['price_text'])]);

        return back()->with('success', 'Đã cập nhật giá cho mẫu ' . $product->code . ': ' . $product->price_text);
    }

    public function deleteProduct(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Đã xóa mẫu ' . $product->code);
    }

    public function deleteProductImage(ProductImage $image)
    {
        $product = $image->product;
        $wasPrimary = $image->is_primary;
        $image->delete();
        if ($wasPrimary && $product) {
            $next = $product->images()->orderBy('sort_order')->first();
            $next?->update(['is_primary' => true, 'sort_order' => 0]);
        }
        return back()->with('success', 'Đã xóa ảnh khỏi mẫu sản phẩm.');
    }

    public function setPrimaryProductImage(ProductImage $image)
    {
        $product = $image->product;
        if ($product) {
            $product->images()->update(['is_primary' => false]);
            $image->update(['is_primary' => true, 'sort_order' => 0]);
        }
        return back()->with('success', 'Đã đặt làm ảnh chính cho mẫu ' . ($product->code ?? '') . '!');
    }

    public function updateMedia(Request $request, AlbumMedia $media, ImagePipelineService $pipeline)
    {
        $data = $request->validate([
            'section'    => 'required|in:hero,scrapbook,mosaic',
            'album_key'  => 'nullable|string|max:80',
            'caption'    => 'nullable|string|max:200',
            'url'        => 'required|string|max:1000',
            'image_file' => 'nullable|image|max:12288',
            'is_wide'    => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $finalUrl = $data['url'];
        $publicId = $media->public_id;
        $origKb   = $media->original_size_kb;
        $compKb   = $media->compressed_size_kb;
        $note     = '';

        if ($request->hasFile('image_file')) {
            $uploaded = $pipeline->processAndUpload($request->file('image_file'), true);
            $finalUrl = $uploaded['url'];
            $publicId = $uploaded['public_id'];
            $origKb   = $uploaded['original_size_kb'];
            $compKb   = $uploaded['compressed_size_kb'];
            $note     = " (đã nâng nét & nén WebP: {$origKb}KB → {$compKb}KB)";
        } elseif ($this->shouldProcessExternalUrl($finalUrl) && $finalUrl !== $media->url) {
            $uploaded = $pipeline->processAndUpload($finalUrl, true);
            $finalUrl = $uploaded['url'];
            $publicId = $uploaded['public_id'];
            $origKb   = $uploaded['original_size_kb'];
            $compKb   = $uploaded['compressed_size_kb'];
            $note     = " (đã nâng nét & nén WebP: {$origKb}KB → {$compKb}KB)";
        }

        $media->update([
            'section'            => $data['section'],
            'album_key'          => $data['album_key'] ?: 'all',
            'caption'            => $data['caption'],
            'url'                => $finalUrl,
            'public_id'          => $publicId,
            'original_size_kb'   => $origKb,
            'compressed_size_kb' => $compKb,
            'is_wide'            => $request->boolean('is_wide'),
            'sort_order'         => $request->has('sort_order') ? $request->integer('sort_order') : $media->sort_order,
        ]);

        return back()->with('success', 'Đã cập nhật ảnh album #' . $media->id . $note);
    }

    /**
     * Standalone Image Enhancer -> WebP Compressor -> Cloudinary CDN Upload Endpoint
     */
    public function uploadImage(Request $request, ImagePipelineService $pipeline)
    {
        $request->validate([
            'image_file' => 'nullable|image|max:12288',
            'image_url'  => 'nullable|url',
            'enhance'    => 'nullable|boolean',
            'product_id' => 'nullable|exists:products,id',
            'section'    => 'nullable|in:hero,scrapbook,mosaic',
            'caption'    => 'nullable|string|max:200',
        ]);

        if (! $request->hasFile('image_file') && ! $request->filled('image_url')) {
            return back()->withErrors(['image_file' => 'Vui lòng chọn file ảnh hoặc dán đường dẫn ảnh.']);
        }

        $source = $request->hasFile('image_file')
            ? $request->file('image_file')
            : $request->input('image_url');

        $result = $pipeline->processAndUpload($source, $request->boolean('enhance', true));

        if ($request->filled('product_id')) {
            ProductImage::create([
                'product_id'         => $request->integer('product_id'),
                'url'                => $result['url'],
                'public_id'          => $result['public_id'],
                'caption'            => $request->input('caption'),
                'original_size_kb'   => $result['original_size_kb'],
                'compressed_size_kb' => $result['compressed_size_kb'],
                'is_primary'         => false,
                'sort_order'         => 99,
            ]);
        } elseif ($request->filled('section')) {
            AlbumMedia::create([
                'section'            => $request->input('section'),
                'album_key'          => 'all',
                'caption'            => $request->input('caption'),
                'url'                => $result['url'],
                'public_id'          => $result['public_id'],
                'original_size_kb'   => $result['original_size_kb'],
                'compressed_size_kb' => $result['compressed_size_kb'],
                'sort_order'         => 99,
            ]);
        }

        $savedPct = $result['original_size_kb'] > 0
            ? max(0, round((1 - $result['compressed_size_kb'] / $result['original_size_kb']) * 100))
            : 0;

        return back()->with('upload_result', [
            'url'        => $result['url'],
            'provider'   => $result['provider'],
            'original'   => $result['original_size_kb'],
            'compressed' => $result['compressed_size_kb'],
            'saved_pct'  => $savedPct,
        ]);
    }

    public function updateLeadStatus(Request $request, Lead $lead)
    {
        $request->validate(['status' => 'required|in:pending,contacted,booked']);
        $lead->update(['status' => $request->input('status')]);
        return back()->with('success', 'Đã cập nhật trạng thái khách ' . $lead->couple_name);
    }

    public function deleteLead(Lead $lead)
    {
        $lead->delete();
        return back()->with('success', 'Đã xóa yêu cầu tư vấn.');
    }

    public function deleteMedia(AlbumMedia $media)
    {
        $media->delete();
        return back()->with('success', 'Đã xóa ảnh khỏi album.');
    }
}
