<?php

namespace App\Http\Controllers;

use App\Models\AlbumMedia;
use App\Models\Lead;
use App\Models\Product;
use App\Models\ServiceTier;
use App\Models\SiteSetting;
use App\Services\WeddingAssistantService;
use Illuminate\Http\Request;

/**
 * Bộ điều khiển hiển thị website công khai cho khách hàng:
 * - Trang chủ
 * - Danh mục mẫu gia tiên & tìm kiếm nhanh
 * - Trang chi tiết từng mẫu
 * - API lưu yêu cầu tư vấn đặt lịch
 */
class SiteController extends Controller
{
    public function home()
    {
        $settings  = SiteSetting::getMap();
        $tiers     = ServiceTier::orderBy('sort_order')->get();
        $heroMedia = AlbumMedia::where('section', 'hero')->orderBy('sort_order')->get();
        $scrapbook = AlbumMedia::where('section', 'scrapbook')->orderBy('sort_order')->get();
        $mosaic    = AlbumMedia::where('section', 'mosaic')->orderBy('sort_order')->get();
        $featured  = Product::with('images')->where('is_active', true)->orderBy('sort_order')->take(3)->get();

        return view('home', compact('settings', 'tiers', 'heroMedia', 'scrapbook', 'mosaic', 'featured'));
    }

    public function catalog(Request $request)
    {
        $settings = SiteSetting::getMap();
        $query = Product::with('images')->where('is_active', true)->orderBy('sort_order');

        if ($tone = $request->query('tone')) {
            if ($tone !== 'all') {
                $query->where('tone_key', $tone);
            }
        }
        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($sub) use ($q) {
                $sub->where('code', 'like', "%{$q}%")
                    ->orWhere('title', 'like', "%{$q}%")
                    ->orWhere('tone', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }

        $products = $query->get();

        return view('catalog', compact('settings', 'products'));
    }

    public function show(string $code)
    {
        $settings = SiteSetting::getMap();
        $product  = Product::with('images')->where('code', strtoupper($code))->firstOrFail();
        $related  = Product::with('images')
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return view('product-detail', compact('settings', 'product', 'related'));
    }

    public function searchApi(Request $request)
    {
        $q = trim((string) $request->query('q'));
        if (mb_strlen($q) < 1) {
            return response()->json([]);
        }

        $items = Product::with('images')
            ->where('is_active', true)
            ->where(function ($sub) use ($q) {
                $sub->where('code', 'like', "%{$q}%")
                    ->orWhere('title', 'like', "%{$q}%")
                    ->orWhere('tone', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            })
            ->orderBy('sort_order')
            ->take(6)
            ->get()
            ->map(fn ($p) => [
                'code'  => $p->code,
                'title' => $p->title,
                'tone'  => $p->tone,
                'price' => $p->price_text,
                'img'   => $p->images->first()->url ?? '/assets/kv-real-1.jpg',
                'url'   => route('product.show', $p->code),
            ]);

        return response()->json($items);
    }

    public function storeLead(Request $request)
    {
        // Bẫy bot tự động (honeypot): nếu bot điền trường ẩn thì bỏ qua không lưu rác vào DB
        if ($request->filled('website_url')) {
            return response()->json(['ok' => true, 'message' => 'Đã ghi nhận.']);
        }

        $data = $request->validate([
            'couple_name'  => 'required|string|max:160',
            'phone'        => 'required|string|max:40',
            'wedding_date' => 'nullable|date',
            'product_id'   => 'nullable|exists:products,id',
            'package_name' => 'nullable|string|max:180',
            'notes'        => 'nullable|string|max:1000',
        ]);

        $lead = Lead::create($data);

        return response()->json([
            'ok' => true,
            'id' => $lead->id,
            'message' => 'Đã lưu yêu cầu tư vấn.',
        ]);
    }

    /**
     * API Trợ lý AI tư vấn mẫu gia tiên (chỉ dùng dữ liệu công khai, tuyệt đối không lộ thông tin quản trị).
     */
    public function assistantChat(Request $request, WeddingAssistantService $assistant)
    {
        $data = $request->validate([
            'message' => 'required|string|max:500',
        ]);

        return response()->json($assistant->reply($data['message']));
    }

    /**
     * Xuất Sitemap XML động cho Google Search Console (chỉ gồm trang công khai).
     */
    public function sitemap()
    {
        $products = Product::with(['images' => fn ($q) => $q->orderByDesc('is_primary')->orderBy('sort_order')])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'code', 'title', 'updated_at']);

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
        $xml .= '  <url><loc>' . e(url('/')) . '</loc><changefreq>weekly</changefreq><priority>1.0</priority></url>' . "\n";
        $xml .= '  <url><loc>' . e(url('/mau-gia-tien')) . '</loc><changefreq>daily</changefreq><priority>0.9</priority></url>' . "\n";
        foreach ($products as $p) {
            $loc = e(route('product.show', $p->code));
            $mod = optional($p->updated_at)->toDateString() ?? date('Y-m-d');
            $xml .= "  <url>\n    <loc>{$loc}</loc>\n    <lastmod>{$mod}</lastmod>\n    <changefreq>weekly</changefreq>\n    <priority>0.8</priority>\n";
            foreach ($p->images->take(4) as $img) {
                $imgUrl = e(str_starts_with($img->url, 'http') ? $img->url : url($img->url));
                $imgTitle = e($p->code . ' - ' . $p->title . ' | Gia Tiên Khánh Vân Phú Yên');
                $xml .= "    <image:image><image:loc>{$imgUrl}</image:loc><image:title>{$imgTitle}</image:title></image:image>\n";
            }
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    /**
     * Xuất robots.txt động với đường dẫn Sitemap tuyệt đối chuẩn Google SEO.
     */
    public function robots()
    {
        $txt = "User-agent: *\nAllow: /\nDisallow: /quan-tri-noi-bo-kv\nDisallow: /api/\n\nSitemap: " . url('/sitemap.xml') . "\n";
        return response($txt, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
