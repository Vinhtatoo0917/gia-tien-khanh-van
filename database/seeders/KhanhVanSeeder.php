<?php

namespace Database\Seeders;

use App\Models\AlbumMedia;
use App\Models\Product;
use App\Models\ServiceTier;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class KhanhVanSeeder extends Seeder
{
    public function run(): void
    {
        // Admin account (default login for private CMS)
        User::updateOrCreate(
            ['email' => 'admin@khanhvan.vn'],
            [
                'name' => 'Chủ tiệm Khánh Vân',
                'password' => Hash::make('khanhvan2026'),
            ]
        );

        // Site Settings
        $settings = [
            'hero_kicker'    => 'Nghệ thuật gia tiên cưới · Tây Hòa, Phú Yên',
            'hero_title'     => 'Khánh Vân',
            'hero_script'    => 'Wedding Decor',
            'hero_lead'      => 'Chuyên thiết kế & thi công trang trí gia tiên trọn gói, mâm quả cưới, bàn hai họ và hoa tươi nghệ thuật — đồng bộ theo đúng màu áo dài cô dâu.',
            'phone'          => '083 324 6652',
            'address'        => 'Tây Hòa, Phú Yên',
            'messenger_url'  => 'https://m.me/100036867772629',
            'facebook_url'   => 'https://www.facebook.com/profile.php?id=100036867772629',
            'vow_quote'      => '“Một bàn gia tiên đẹp là khi ba mẹ mỉm cười ấm lòng, cô dâu rạng rỡ trong từng khuôn hình và hương hoa vẫn nhẹ nhàng vương mãi trong ký ức ngày cưới.”',
            'album_title'    => 'Dấu ấn ngày cưới Khánh Vân Wedding Decor',
            'album_sub'      => 'Tây Hòa, Phú Yên · Chuyên gia tiên & mâm quả cưới hỏi',
            'services_title' => 'Trọn vẹn nghi lễ cưới hỏi',
            'mosaic_title'   => 'Những khung hình đẹp nhất',
            'music_url'      => '/Music/MTP.mp3',
            'bg_wallpaper'   => '/assets/bg-wedding-pink.jpg',
        ];
        foreach ($settings as $key => $val) {
            SiteSetting::setValue($key, $val, 'general');
        }

        // Service Tiers
        $tier1 = ServiceTier::updateOrCreate(
            ['title' => 'Gia Tiên Tinh Gọn'],
            [
                'label' => 'Phù hợp lễ dạm ngõ / nhà phố nhỏ',
                'price_text' => 'Tư vấn theo diện tích',
                'items' => [
                    'Phông lụa voan hồng trắng hoặc đỏ kem',
                    'Bảng tên cô dâu chú rể & chữ Hỷ',
                    'Bàn gia tiên, đôi bình hoa & bộ ấm trà sứ',
                    'Bàn hai họ phủ khăn & 12 ghế đồng bộ',
                ],
                'is_featured' => false,
                'sort_order' => 1,
            ]
        );
        $tier2 = ServiceTier::updateOrCreate(
            ['title' => 'Gia Tiên Trọn Gói'],
            [
                'label' => 'Thiết kế theo màu áo dài cô dâu',
                'price_text' => 'Đa dạng mẫu hoa lụa & hoa tươi',
                'items' => [
                    'Phông lụa xếp lớp kiến trúc & đèn cầu vàng ấm',
                    'Trụ hoa tươi cỡ lớn, cánh hạc hoặc vòm nghệ thuật',
                    'Bộ ấm trà, khay bánh & nhãn chai nước in tên riêng',
                    'Khảo sát tận nhà tại Tây Hòa, Phú Yên miễn phí',
                ],
                'is_featured' => true,
                'sort_order' => 2,
            ]
        );
        $tier3 = ServiceTier::updateOrCreate(
            ['title' => 'Mâm Quả Cưới Hỏi'],
            [
                'label' => 'Combo đồng bộ gia tiên & lễ vật',
                'price_text' => '5 – 7 – 9 tráp lễ truyền thống',
                'items' => [
                    'Trầu cau, trà rượu, bánh phu thê & ngũ quả',
                    'Kết hoa tươi, nơ ruy-băng đồng bộ màu gia tiên',
                    'Tư vấn đầy đủ lễ vật chuẩn phong tục Phú Yên',
                    'Bàn giao chỉn chu, đúng giờ hoàng đạo',
                ],
                'is_featured' => false,
                'sort_order' => 3,
            ]
        );

        // Products (KV-01 -> KV-07)
        $products = [
            [
                'code' => 'KV-01',
                'title' => 'Nhung Đỏ Hoàng Hôn',
                'tone' => 'Đỏ Nhung · Kem Sữa',
                'tone_key' => 'crimson',
                'price_text' => 'Tư vấn theo kích thước & yêu cầu',
                'description' => 'Mẫu thực tế nổi bật tại lễ Vu Quy Ngọc Tài & Thanh Bảo (24/01/2026). Phông lụa nhung đỏ trầm xếp lớp sang trọng kết hợp voan kem sữa, đèn cầu vàng ấm và trụ hoa hồng đỏ trắng bề thế.',
                'service_tier_id' => $tier2->id,
                'specs' => [
                    ['label' => 'Bàn gia tiên & Bàn họ', 'value' => '1 bàn thờ + 1 bàn dài 2 họ'],
                    ['label' => 'Số lượng ghế', 'value' => '12 ghế gỗ thắt lụa đỏ'],
                    ['label' => 'Cổng cưới / Phông', 'value' => 'Phông nhung đỏ 3.5m – 4.5m'],
                    ['label' => 'Bình nước & Ấm trà', 'value' => '12 chai nước in tên + 1 bộ trà sứ'],
                ],
                'includes' => [
                    '01 phông lụa nhung đỏ trầm xếp lớp + dải voan kem sữa trung tâm',
                    'Bảng tên cô dâu chú rể cắt chữ nổi + bảng Lễ Vu Quy thiết kế riêng',
                    '02 trụ hoa tươi đỏ trắng cỡ lớn kết hợp đèn cầu ánh vàng ấm',
                    '12 ghế gỗ tựa thắt nơ lụa đỏ (có thể tăng số lượng theo yêu cầu)',
                    '01 bộ ấm trà sứ trắng, khay bánh mứt 2 tầng & 12 chai nước suối gắn nhãn riêng',
                    '01 kệ trưng bày áo dài cưới & tư vấn khảo sát tận nơi tại Tây Hòa, Phú Yên',
                ],
                'images' => ['/assets/kv-real-1.jpg', '/assets/kv-real-5.jpg', '/assets/kv-real-6.jpg', '/assets/kv-real-2.jpg', '/assets/kv-real-3.jpg', '/assets/kv-real-4.jpg'],
            ],
            [
                'code' => 'KV-02',
                'title' => 'Song Hỷ Cánh Hạc',
                'tone' => 'Đỏ Trầm · Trắng',
                'tone_key' => 'crimson',
                'price_text' => 'Tư vấn theo kích thước & yêu cầu',
                'description' => 'Mẫu thực tế từ lễ Vu Quy Mỹ Duyên & Lê Tân (04/06/2026) trên fanpage chính chủ Khánh Vân. Thiết kế chữ Song Hỷ đỏ trầm kết hợp cặp cánh hạc trắng thanh tao.',
                'service_tier_id' => $tier2->id,
                'specs' => [
                    ['label' => 'Bàn gia tiên & Bàn họ', 'value' => '1 bàn thờ + 1 bàn dài 2 họ'],
                    ['label' => 'Số lượng ghế', 'value' => '12 ghế gỗ tựa nơ đỏ'],
                    ['label' => 'Cổng cưới / Phông', 'value' => 'Phông Song Hỷ + đôi hạc trắng'],
                    ['label' => 'Bình nước & Ấm trà', 'value' => '12 bình nước nơ đỏ + khay bánh'],
                ],
                'includes' => [
                    '01 phông lụa nhung đỏ trầm kết hợp chữ Song Hỷ cắt CNC lớn',
                    'Cặp hạc trắng cách điệu tạo điểm nhấn trang nghiêm, truyền thống',
                    '02 cụm hoa hồng đỏ trắng đối xứng & bảng tên dâu rể',
                    '12 ghế gỗ tựa thắt lụa đồng màu & 02 kệ bánh mứt khung vàng đồng',
                    '12 chai nước thủy tinh/bình nước thắt ruy-băng đỏ in nhãn tên riêng',
                ],
                'images' => ['/assets/fb-real-3.jpg', '/assets/fb-real-1.jpg', '/assets/fb-real-5.jpg', '/assets/fb-real-6.jpg', '/assets/fb-real-7.jpg', '/assets/fb-real-8.jpg'],
            ],
            [
                'code' => 'KV-03',
                'title' => 'Lụa Kem Xếp Ly',
                'tone' => 'Kem · Hoa Đỏ Cam',
                'tone_key' => 'cream',
                'price_text' => 'Tư vấn theo kích thước & yêu cầu',
                'description' => 'Mẫu thực tế trẻ trung, sáng sủa với nền lụa kem sữa xếp nếp chéo, chữ Hỷ gỗ ấm áp và cụm hoa tươi đỏ – trắng – cam rực rỡ.',
                'service_tier_id' => $tier1->id,
                'specs' => [
                    ['label' => 'Bàn gia tiên & Bàn họ', 'value' => '1 bàn thờ + 1 bàn dài 2 họ'],
                    ['label' => 'Số lượng ghế', 'value' => '12 ghế nơ kem / đỏ đồng bộ'],
                    ['label' => 'Cổng cưới / Phông', 'value' => 'Phông lụa kem xếp nếp chéo'],
                    ['label' => 'Bình nước & Ấm trà', 'value' => '12 chai nước + 1 bộ trà sứ'],
                ],
                'includes' => [
                    '01 phông lụa kem sữa xếp ly chéo tinh tế kèm dây đèn vàng ấm',
                    'Chữ Song Hỷ gỗ đứng cỡ lớn + logo chữ lồng tên cô dâu chú rể',
                    'Trụ hoa tươi nhiều tầng tone đỏ – trắng – cam rực rỡ',
                    'Bộ ấm trà sứ, ly thủy tinh & 12 chai nước gắn nhãn thiết kế riêng',
                ],
                'images' => ['/assets/fb-real-4.jpg', '/assets/detail-hoa-tuoi.jpg', '/assets/kv-real-3.jpg'],
            ],
            [
                'code' => 'KV-04',
                'title' => 'Bàn Họ & Kệ Áo Dài',
                'tone' => 'Đỏ Nhung · Ren Trắng',
                'tone_key' => 'crimson',
                'price_text' => 'Tư vấn theo kích thước & yêu cầu',
                'description' => 'Thiết kế nhấn mạnh góc trưng bày áo dài cưới trang trọng cùng dãy ghế gỗ thắt lụa đỏ và bàn tiệc trà tinh tế.',
                'service_tier_id' => $tier2->id,
                'specs' => [
                    ['label' => 'Bàn gia tiên & Bàn họ', 'value' => '1 bàn thờ + 1 bàn dài 2 họ'],
                    ['label' => 'Số lượng ghế', 'value' => '12 ghế gỗ tựa thắt lụa đỏ'],
                    ['label' => 'Khu vực nổi bật', 'value' => 'Kệ trưng bày áo dài cưới'],
                    ['label' => 'Bình nước & Phụ kiện', 'value' => '12 bình nước + ly thủy tinh'],
                ],
                'includes' => [
                    'Phông nhung đỏ trầm xếp lớp kết hợp voan kem mềm',
                    '01 kệ trưng bày áo dài cưới kèm hoa tươi phía sau',
                    '01 bàn hai họ phủ khăn kem viền tua rua + 12 ghế gỗ thắt lụa đỏ',
                    '01 bộ ấm chén sứ, ly thủy tinh họa tiết & 12 bình nước in tên riêng',
                ],
                'images' => ['/assets/kv-real-2.jpg', '/assets/kv-real-1.jpg', '/assets/kv-real-3.jpg', '/assets/kv-real-4.jpg'],
            ],
            [
                'code' => 'KV-05',
                'title' => 'Mộng Hồng Đào',
                'tone' => 'Hồng Phấn · Trắng',
                'tone_key' => 'pink',
                'price_text' => 'Từ 14.900.000đ',
                'description' => 'Phong cách hồng trắng thơ mộng, ngọt ngào với voan hồng phấn đan xen trắng ngà, gương vòm viền vàng và cụm hoa lan hồ điệp phối hồng vườn.',
                'service_tier_id' => $tier2->id,
                'specs' => [
                    ['label' => 'Bàn gia tiên & Bàn họ', 'value' => '1 bàn thờ + 1 bàn dài 2 họ'],
                    ['label' => 'Số lượng ghế', 'value' => '12 ghế Tiffany thắt nơ hồng'],
                    ['label' => 'Cổng cưới / Phông', 'value' => 'Phông voan hồng trắng + gương vòm'],
                    ['label' => 'Bình nước & Ấm trà', 'value' => '12 chai nước + 1 bộ trà viền vàng'],
                ],
                'includes' => [
                    '01 phông voan lụa hồng phấn – trắng ngà nhiều lớp bay bổng',
                    'Gương vòm viền vàng / chữ Hỷ mạ vàng sang trọng',
                    'Hoa lan hồ điệp trắng, hồng vườn & cẩm tú cầu nhập khẩu',
                    '12 ghế Tiffany thắt nơ hồng & 1 bộ ấm trà sứ viền vàng',
                ],
                'images' => ['/assets/pkg-tho-mong.jpg', '/assets/hero-gia-tien.jpg', '/assets/detail-hoa-tuoi.jpg'],
            ],
            [
                'code' => 'KV-06',
                'title' => 'Nắng Sớm Hồng Kem',
                'tone' => 'Hồng Trắng · Nắng Sớm',
                'tone_key' => 'pink',
                'price_text' => 'Tư vấn theo kích thước & yêu cầu',
                'description' => 'Không gian gia tiên sáng trong, nhẹ nhàng như nắng sớm với vòm hoa hồng phấn bất đối xứng và bộ ấm trà sứ trắng tinh khôi.',
                'service_tier_id' => $tier1->id,
                'specs' => [
                    ['label' => 'Bàn gia tiên & Bàn họ', 'value' => '1 bàn thờ + 1 bàn dài 2 họ'],
                    ['label' => 'Số lượng ghế', 'value' => '12 ghế chiavari trắng nơ hồng'],
                    ['label' => 'Cổng cưới / Phông', 'value' => 'Phông xếp ly kem + vòm hoa lệch'],
                    ['label' => 'Bình nước & Ấm trà', 'value' => '12 chai nước + bộ trà sứ trắng'],
                ],
                'includes' => [
                    '01 phông lụa kem trắng xếp ly cao cấp & chữ Hỷ vàng tinh tế',
                    'Vòm hoa hồng phấn, lan trắng bất đối xứng',
                    '12 ghế trắng thắt nơ hồng phấn & bộ ấm trà sứ trắng đồng bộ',
                ],
                'images' => ['/assets/hero-gia-tien.jpg', '/assets/pkg-tho-mong.jpg', '/assets/detail-hoa-tuoi.jpg'],
            ],
            [
                'code' => 'KV-07',
                'title' => 'Bạch Ngọc Hoàng Gia',
                'tone' => 'Trắng Ngọc · Champagne',
                'tone_key' => 'cream',
                'price_text' => 'Từ 24.900.000đ',
                'description' => 'Vòm kiến trúc cao sang với lan hồ điệp trắng đổ thác, bình hoa pha lê và bàn họ chân vàng đồng — lựa chọn thanh lịch vượt thời gian.',
                'service_tier_id' => $tier3->id,
                'specs' => [
                    ['label' => 'Bàn gia tiên & Bàn họ', 'value' => '1 bàn thờ + 1 bàn dài 2 họ'],
                    ['label' => 'Số lượng ghế', 'value' => '14 ghế bọc lụa trắng ngà'],
                    ['label' => 'Cổng cưới / Phông', 'value' => 'Vòm kiến trúc + hoa lan đổ thác'],
                    ['label' => 'Bình nước & Ấm trà', 'value' => '14 chai nước + bộ trà Bone China'],
                ],
                'includes' => [
                    '01 vòm kiến trúc thiết kế riêng theo kích thước phòng khách',
                    'Hoa lan hồ điệp trắng đổ thác, hồng ngoại & lá khuynh diệp',
                    '14 ghế bọc lụa kem trắng kèm nơ thiết kế riêng & bộ trà viền vàng',
                ],
                'images' => ['/assets/pkg-hoang-gia.jpg', '/assets/detail-hoa-tuoi.jpg', '/assets/hero-gia-tien.jpg'],
            ],
        ];

        foreach ($products as $i => $p) {
            $images = $p['images'];
            unset($p['images']);
            $product = Product::updateOrCreate(
                ['code' => $p['code']],
                array_merge($p, [
                    'slug' => Str::slug($p['code'] . '-' . $p['title']),
                    'is_active' => true,
                    'sort_order' => $i + 1,
                ])
            );
            $product->images()->delete();
            foreach ($images as $j => $url) {
                $product->images()->create([
                    'url' => $url,
                    'caption' => $p['title'] . ' - Ảnh ' . ($j + 1),
                    'is_primary' => $j === 0,
                    'sort_order' => $j + 1,
                ]);
            }
        }

        // Album Media (Hero, Scrapbook, Mosaic)
        if (AlbumMedia::count() === 0) {
            $media = [
                // Hero slides
                ['section' => 'hero', 'album_key' => 'all', 'caption' => '01 · Sắc hồng trắng đón nắng sớm', 'url' => '/assets/hero-gia-tien.jpg', 'is_wide' => false, 'sort_order' => 1],
                ['section' => 'hero', 'album_key' => 'ngoctai', 'caption' => '02 · Nét dịu dàng bên ô giấy trắng', 'url' => '/assets/kv-real-6.jpg', 'is_wide' => false, 'sort_order' => 2],
                ['section' => 'hero', 'album_key' => 'ngoctai', 'caption' => '03 · Khoảnh khắc rạng rỡ lễ Vu Quy', 'url' => '/assets/kv-real-5.jpg', 'is_wide' => false, 'sort_order' => 3],

                // Scrapbook (6 curated photos)
                ['section' => 'scrapbook', 'album_key' => 'ngoctai', 'caption' => 'Toàn cảnh lễ Vu Quy', 'url' => '/assets/kv-real-1.jpg', 'is_wide' => false, 'sort_order' => 1],
                ['section' => 'scrapbook', 'album_key' => 'ngoctai', 'caption' => 'Bên ô giấy trắng', 'url' => '/assets/kv-real-6.jpg', 'is_wide' => false, 'sort_order' => 2],
                ['section' => 'scrapbook', 'album_key' => 'other', 'caption' => 'Phông kem lụa xếp', 'url' => '/assets/fb-real-4.jpg', 'is_wide' => false, 'sort_order' => 3],
                ['section' => 'scrapbook', 'album_key' => 'ngoctai', 'caption' => 'Nụ cười ngày cưới', 'url' => '/assets/kv-real-5.jpg', 'is_wide' => false, 'sort_order' => 4],
                ['section' => 'scrapbook', 'album_key' => 'myduyen', 'caption' => 'Mỹ Duyên · Lê Tân', 'url' => '/assets/fb-real-1.jpg', 'is_wide' => false, 'sort_order' => 5],
                ['section' => 'scrapbook', 'album_key' => 'myduyen', 'caption' => 'Song Hỷ cánh hạc', 'url' => '/assets/fb-real-3.jpg', 'is_wide' => false, 'sort_order' => 6],

                // Mosaic (12 exact slots: 2+1+1 / 1+1+1+1 / 2+1+1)
                ['section' => 'mosaic', 'album_key' => 'all', 'caption' => 'Không gian gia tiên hồng trắng đón nắng sớm', 'url' => '/assets/hero-gia-tien.jpg', 'is_wide' => true, 'sort_order' => 1],
                ['section' => 'mosaic', 'album_key' => 'myduyen', 'caption' => 'Cô dâu chú rể hạnh phúc dưới phông nhung đỏ', 'url' => '/assets/fb-real-5.jpg', 'is_wide' => false, 'sort_order' => 2],
                ['section' => 'mosaic', 'album_key' => 'all', 'caption' => 'Mộng Hồng Đào tinh khôi', 'url' => '/assets/pkg-tho-mong.jpg', 'is_wide' => false, 'sort_order' => 3],
                ['section' => 'mosaic', 'album_key' => 'myduyen', 'caption' => 'Toàn cảnh bàn gia tiên dài', 'url' => '/assets/fb-real-7.jpg', 'is_wide' => false, 'sort_order' => 4],
                ['section' => 'mosaic', 'album_key' => 'all', 'caption' => 'Bạch Ngọc Hoàng Gia', 'url' => '/assets/pkg-hoang-gia.jpg', 'is_wide' => false, 'sort_order' => 5],
                ['section' => 'mosaic', 'album_key' => 'myduyen', 'caption' => 'Áo dài cưới & giày cưới trưng bày', 'url' => '/assets/fb-real-6.jpg', 'is_wide' => false, 'sort_order' => 6],
                ['section' => 'mosaic', 'album_key' => 'ngoctai', 'caption' => 'Bàn họ & kệ áo dài', 'url' => '/assets/kv-real-2.jpg', 'is_wide' => false, 'sort_order' => 7],
                ['section' => 'mosaic', 'album_key' => 'all', 'caption' => 'Sắc đỏ trầm & vàng đồng truyền thống', 'url' => '/assets/pkg-son-son.jpg', 'is_wide' => true, 'sort_order' => 8],
                ['section' => 'mosaic', 'album_key' => 'myduyen', 'caption' => 'Hàng ghế gỗ thắt nơ nhung đỏ', 'url' => '/assets/fb-real-8.jpg', 'is_wide' => false, 'sort_order' => 9],
                ['section' => 'mosaic', 'album_key' => 'ngoctai', 'caption' => 'Chân dung cô dâu lễ Vu Quy', 'url' => '/assets/kv-real-4.jpg', 'is_wide' => false, 'sort_order' => 10],
            ];
            AlbumMedia::insert($media);
        }
    }
}
