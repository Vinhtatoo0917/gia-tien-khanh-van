<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', $settings['seo_title'] ?? 'Gia Tiên Khánh Vân Phú Yên — Trang Trí Gia Tiên Tây Hòa & Mâm Quả Cưới Hỏi')</title>
  <link rel="icon" type="image/png" href="/assets/favicon.png" />
  <meta name="description" content="@yield('description', $settings['seo_description'] ?? 'Trang Trí Gia Tiên Khánh Vân Phú Yên chuyên thiết kế & thi công gia tiên đám cưới tại Tây Hòa, Tuy Hòa, Phú Yên. Gọi/Zalo 083 324 6652.')" />
  <meta name="keywords" content="{{ $settings['seo_keywords'] ?? 'gia tiên phú yên, gia tiên tây hoà, gia tiên khánh vân, trang trí gia tiên phú yên, mâm quả cưới hỏi phú yên, Khánh Vân Wedding Decor' }}" />
  <meta name="robots" content="index, follow, max-image-preview:large" />
  <meta name="geo.region" content="VN-32" />
  <meta name="geo.placename" content="Tây Hòa, Phú Yên" />
  <link rel="canonical" href="{{ url()->current() }}" />
  @php
    $ogTitle = trim($__env->yieldContent('title', $settings['seo_title'] ?? 'Gia Tiên Khánh Vân Phú Yên — Trang Trí Gia Tiên Tây Hòa & Mâm Quả Cưới Hỏi'));
    $ogDesc  = trim($__env->yieldContent('description', $settings['seo_description'] ?? 'Trang Trí Gia Tiên Khánh Vân Phú Yên chuyên thiết kế & thi công gia tiên đám cưới tại Tây Hòa, Tuy Hòa, Phú Yên. Gọi/Zalo 083 324 6652.'));
    $ogImg   = trim($__env->yieldContent('og_image', url($settings['logo_url'] ?? '/assets/hero-gia-tien.jpg')));
    $ldPhone = '+84' . ltrim(preg_replace('/\D+/', '', $settings['phone'] ?? '0833246652'), '0');
  @endphp
  <meta property="og:locale" content="vi_VN" />
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="Gia Tiên Khánh Vân Phú Yên" />
  <meta property="og:title" content="{{ $ogTitle }}" />
  <meta property="og:description" content="{{ $ogDesc }}" />
  <meta property="og:url" content="{{ url()->current() }}" />
  <meta property="og:image" content="{{ $ogImg }}" />
  <meta property="og:image:alt" content="{{ $ogTitle }}" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="{{ $ogTitle }}" />
  <meta name="twitter:description" content="{{ $ogDesc }}" />
  <meta name="twitter:image" content="{{ $ogImg }}" />
  <script type="application/ld+json">
  {!! json_encode([
      '@' . 'context' => 'https://schema.org',
      '@type'       => 'LocalBusiness',
      'name'        => 'Trang Trí Gia Tiên Khánh Vân Phú Yên',
      'alternateName' => 'Khánh Vân Wedding Decor',
      'description' => $ogDesc,
      'url'         => url('/'),
      'telephone'   => $ldPhone,
      'image'       => url('/assets/hero-gia-tien.jpg'),
      'logo'        => url($settings['logo_url'] ?? '/assets/kv-logo.png'),
      'priceRange'  => '$$',
      'openingHours'=> 'Mo-Su 08:30-20:30',
      'address'     => [
          '@type'           => 'PostalAddress',
          'streetAddress'   => $settings['address'] ?? 'Tây Hòa, Phú Yên',
          'addressLocality' => 'Tây Hòa',
          'addressRegion'   => 'Phú Yên',
          'addressCountry'  => 'VN',
      ],
      'geo'         => [
          '@type'     => 'GeoCoordinates',
          'latitude'  => 12.9765,
          'longitude' => 109.2575,
      ],
      'areaServed'  => ['Tây Hòa', 'Tuy Hòa', 'Đông Hòa', 'Phú Hòa', 'Tuy An', 'Phú Yên'],
      'hasOfferCatalog' => [
          '@type' => 'OfferCatalog',
          'name'  => 'Dịch vụ trang trí gia tiên & mâm quả cưới hỏi Phú Yên',
          'itemListElement' => [
              ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Trang trí gia tiên trọn gói Phú Yên']],
              ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Mâm quả cưới hỏi rồng phụng Phú Yên']],
              ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Bàn ghế hai họ & phông lụa cưới hỏi Tây Hòa']],
          ],
      ],
      'sameAs'      => array_values(array_filter([
          $settings['facebook_url'] ?? 'https://www.facebook.com/profile.php?id=100036867772629',
          $settings['messenger_url'] ?? 'https://m.me/100036867772629',
      ])),
  ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
  </script>
  <meta name="theme-color" content="#cb4f79" />
  @stack('head_meta')
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link id="kvFontsCss" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;1,300&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,500&family=Great+Vibes&display=swap" rel="stylesheet" media="print" />
  <script nonce="{{ $cspNonce ?? '' }}">
    (function(){var f=document.getElementById('kvFontsCss');if(f){f.addEventListener('load',function(){f.media='all';});if(f.sheet)f.media='all';}})();
  </script>
  @stack('head_preload')
  <link rel="stylesheet" href="/styles.min.css" />
  <style>
    html { scroll-behavior:smooth; }
    main { animation: kvPageIn .24s ease-out both; }
    @keyframes kvPageIn { from { opacity:.82; transform:translateY(6px); } to { opacity:1; transform:none; } }
    .mosaic-section { overflow-anchor: none; }
    /* Thanh tiến độ đọc siêu mảnh ở mép trên (GPU scaleX, 0 lag) */
    #kvScrollBar { position:fixed; top:0; left:0; width:100%; height:2.5px; z-index:200; transform-origin:0 50%; transform:scaleX(0); background:linear-gradient(90deg,#f6a6c1,#cb4f79,#9c3057); pointer-events:none; opacity:.9; }
    /* Phản hồi chạm mượt & zoom ảnh nhẹ khi rê chuột trên máy tính */
    .btn-rose:active, .btn-soft:active, .nav-cta:active, .kv-ai-fab:active { transform:scale(.97); }
    @media (hover:hover) {
      .mosaic-item img, .product-media img { transition:transform .5s cubic-bezier(.22,.61,.36,1); }
      .mosaic-item:hover img, .product-card:hover .product-media img { transform:scale(1.035); }
      .product-card { transition:transform .28s ease, box-shadow .28s ease; }
      .product-card:hover { transform:translateY(-4px); box-shadow:0 22px 46px rgba(156,48,87,.12); }
    }
    /* Đảm bảo chữ dễ đọc & vùng chạm >= 44px chuẩn Accessibility trên điện thoại */
    a, button { -webkit-tap-highlight-color:rgba(203,79,121,.12); }
    .nav-pills .nav-pill, .chip-filter, .catalog-chip, .detail-thumb { min-height:40px; }
    .quick-dock a, .quick-dock button, #backTopBtn { min-width:44px; min-height:44px; }
    /* Hiệu ứng chạm / click gợn hồng & hoa nhỏ bung nhẹ (hoạt động mượt kể cả bật tiết kiệm pin) */
    .kv-click-ring { position:fixed; width:18px; height:18px; margin:-9px 0 0 -9px; border-radius:50%; border:2px solid rgba(203,79,121,.78); pointer-events:none; z-index:99999; opacity:.95; transform:scale(.55); transition:transform .52s cubic-bezier(.22,.61,.36,1), opacity .52s ease-out; }
    .kv-click-petal { position:fixed; width:9px; height:13px; margin:-6.5px 0 0 -4.5px; border-radius:70% 0 70% 0; background:linear-gradient(135deg,#fff,#f283aa); box-shadow:0 1px 4px rgba(156,48,87,.24); pointer-events:none; z-index:99999; opacity:1; transition:transform .58s cubic-bezier(.22,.61,.36,1), opacity .58s ease-out; }
    .mosaic-item img { transform: translateZ(0); backface-visibility: hidden; }
    /* Hiệu ứng trượt hiện mượt 1 lần khi lướt (chỉ dùng opacity + transform GPU, không bao giờ chớp khi cuộn ngược) */
    .kv-fx { opacity: 0; transform: translate3d(0, 18px, 0); transition: opacity .55s cubic-bezier(.22,.61,.36,1), transform .55s cubic-bezier(.22,.61,.36,1); will-change: opacity, transform; }
    .kv-fx.kv-in { opacity: 1; transform: none; will-change: auto; }
    @media (prefers-reduced-motion: reduce) {
      .kv-fx { opacity: 1; transform: none; transition: none; }
    }
    .kv-ai-panel { transform-origin:bottom right; animation: kvAiPop .18s ease-out; }
    @keyframes kvAiPop { from { opacity:0; transform:translateY(8px) scale(.97); } to { opacity:1; transform:none; } }
    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior:auto; }
      main, .kv-ai-panel { animation:none; }
    }
    .nav-search-wrap { position: relative; display: flex; align-items: center; }
    .nav-search-form { display:flex; align-items:center; gap:6px; padding:5px 12px; border-radius:999px; background:var(--blush-50); border:1px solid var(--line); }
    .nav-search-form input { width:126px; border:none; background:transparent; font-size:.78rem; color:var(--ink); outline:none; transition:width .25s ease; }
    .nav-search-form input:focus { width:175px; }
    .nav-search-results { position:absolute; top:calc(100% + 10px); right:0; width:300px; background:rgba(255,255,255,.98); border:1px solid var(--line); border-radius:18px; box-shadow:0 20px 50px rgba(180,63,104,.14); padding:8px; z-index:90; }
    .nav-search-results[hidden] { display:none; }
    .nsr-item { display:flex; align-items:center; gap:10px; padding:8px; border-radius:12px; color:var(--ink); text-decoration:none; }
    .nsr-item:hover { background:var(--blush-50); }
    .nsr-item img { width:44px; height:44px; border-radius:9px; object-fit:cover; flex-shrink:0; }
    .nsr-item strong { display:block; font-size:.82rem; color:var(--rose-800); line-height:1.2; }
    .nsr-item small { font-size:.72rem; color:var(--ink-muted); }
    .nsr-empty { padding:14px; text-align:center; font-size:.8rem; color:var(--ink-muted); }
    .quick-keywords { display:flex; flex-wrap:wrap; justify-content:center; gap:8px; margin-top:12px; }
    .quick-keywords a { padding:5px 13px; border-radius:999px; background:rgba(255,255,255,.85); border:1px solid var(--line); font-size:.76rem; color:var(--rose-800); }
    .quick-keywords a:hover { background:var(--blush-100); }
    .seo-footer { background:rgba(255,248,251,.97); border-top:1px solid rgba(203,79,121,.2); padding:56px 0 140px; margin-top:20px; }
    .seo-footer-grid { display:grid; grid-template-columns:1.35fr 1fr 1fr 1.15fr; gap:32px; padding-bottom:32px; border-bottom:1px solid var(--line); }
    .sf-col h3, .sf-col h4 { font-family:var(--serif); font-size:1.3rem; font-weight:600; color:var(--rose-800); margin:0 0 12px; }
    .sf-col p, .sf-col li, .sf-col a { font-size:.86rem; color:var(--ink-soft); line-height:1.75; }
    .sf-col ul { list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:6px; }
    .sf-col a:hover { color:var(--rose-700); }
    .sf-areas { display:flex; flex-wrap:wrap; gap:6px; }
    .sf-areas span { padding:4px 11px; border-radius:999px; background:var(--white); border:1px solid var(--line); font-size:.76rem; color:var(--rose-800); }
    .sf-bottom { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:12px; padding-top:20px; font-size:.8rem; color:var(--ink-muted); }
    /* Fix .book-photo image fill & text contrast across all viewports */
    .book-photo { position:relative; overflow:hidden; min-height:360px; }
    .book-photo > img { width:100%; height:100%; object-fit:cover; display:block; position:absolute; inset:0; }
    .book-photo-overlay { position:relative; z-index:2; height:100%; display:flex; flex-direction:column; justify-content:flex-end; background:linear-gradient(to top, rgba(70,18,38,.9) 0%, rgba(70,18,38,.48) 55%, rgba(70,18,38,.12) 100%) !important; }
    .book-photo-overlay .overlay-script, .book-photo-overlay h3, .book-photo-overlay a, .book-photo-overlay span { text-shadow:0 2px 10px rgba(45,8,22,.45); }
    /* Smooth mobile horizontal pills for catalog filters */
    @media(max-width:1024px){
      .seo-footer-grid { grid-template-columns:repeat(2,1fr); }
      .seo-footer { padding-bottom:150px; }
      .back-top-btn { left:16px !important; right:auto !important; bottom:88px !important; }
    }
    @media(max-width:640px){
      .seo-footer-grid { grid-template-columns:1fr; gap:24px; }
      .seo-footer { padding-bottom:calc(156px + env(safe-area-inset-bottom, 0px)); }
      .sf-bottom { flex-direction:column; text-align:center; }
      /* Tránh iOS tự phóng to màn hình khi chạm vào ô nhập liệu */
      input[type="text"], input[type="tel"], input[type="search"], input[type="date"], select, textarea, .kv-ai-form input { font-size:16px !important; }
      /* Vùng chạm chuẩn ngón cái >= 44px */
      .btn-rose, .btn-soft, .catalog-filter, .kv-ai-form button { min-height:44px; }
      .kv-ai-chip { padding:7px 12px; font-size:.76rem; }
      /* Nút Hero full-width cân đối trên màn hình dọc */
      .hero-cta-group { display:grid !important; grid-template-columns:1fr; gap:10px; width:100%; }
      .hero-cta-group > * { width:100%; justify-content:center; text-align:center; }
      .hero-direct-contact { justify-content:center; }
      /* Cuộn ngang mượt không thanh cuộn thô */
      .catalog-hero .album-filters { flex-wrap:nowrap !important; overflow-x:auto; justify-content:flex-start !important; padding:4px 4px 10px; -webkit-overflow-scrolling:touch; scrollbar-width:none; }
      .catalog-hero .album-filters::-webkit-scrollbar, .detail-thumbs::-webkit-scrollbar { display:none; }
      .catalog-hero .album-filters .catalog-filter { flex:0 0 auto; white-space:nowrap; }
      .detail-thumbs { flex-wrap:nowrap !important; overflow-x:auto; -webkit-overflow-scrolling:touch; scrollbar-width:none; padding-bottom:4px; }
      .detail-thumb { flex:0 0 auto; }
      /* Hỗ trợ vùng an toàn thanh Home trên iPhone */
      .quick-dock { bottom:calc(12px + env(safe-area-inset-bottom, 0px)) !important; }
    }
    @media(max-width:1180px){ .nav-search-wrap { display:none; } }
    /* Vùng chạm chuẩn cho nút chấm Hero trên điện thoại (Lighthouse Accessibility) */
    .hero-dots { gap:6px !important; }
    .hero-dot { position:relative; }
    .hero-dot::after { content:''; position:absolute; inset:-10px -8px; }
    .kv-intro-progress > span { transform-origin:0 50%; }
  </style>
</head>
<body>
  <div id="kvScrollBar" aria-hidden="true"></div>
  <audio id="bgMusic" src="{{ $settings['music_url'] ?? '/Music/MTP.mp3' }}" preload="metadata"></audio>
  <canvas id="petal-canvas" aria-hidden="true"></canvas>

  @yield('intro')

  <header class="float-nav" id="floatNav">
    <a href="{{ route('home') }}" class="nav-brand" aria-label="{{ $settings['brand_name'] ?? 'Khánh Vân' }} {{ $settings['brand_sub'] ?? 'Wedding Decor' }}">
      <img src="{{ $settings['logo_url'] ?? '/assets/kv-logo.webp' }}" alt="Logo {{ $settings['brand_name'] ?? 'Khánh Vân' }} Wedding Decor" class="brand-logo-img" width="42" height="45" />
      <span class="brand-copy">
        <strong>{{ $settings['brand_name'] ?? ($settings['hero_title'] ?? 'Khánh Vân') }}</strong>
        <small>{{ $settings['brand_sub'] ?? ($settings['hero_script'] ?? 'Wedding Decor') }}</small>
      </span>
    </a>

    <nav class="nav-center" aria-label="Điều hướng chính">
      <a href="{{ route('home') }}">Trang chủ</a>
      <a href="{{ route('catalog') }}" class="{{ request()->routeIs('catalog', 'product.show') ? 'nav-active' : '' }}">Mẫu có sẵn</a>
      <a href="{{ route('home') }}#dich-vu">Dịch vụ</a>
      <a href="{{ route('home') }}#filmstrip">Dấu ấn</a>
      <a href="{{ route('home') }}#anh-dep">Ảnh đẹp</a>
    </nav>

    <div class="nav-right">
      <div class="nav-search-wrap">
        <form action="{{ route('catalog') }}" method="GET" class="nav-search-form">
          <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" style="color:var(--rose-600);flex-shrink:0"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5" stroke-linecap="round"/></svg>
          <input type="search" id="navSearchInput" name="q" value="{{ request('q') }}" placeholder="Tìm mẫu..." autocomplete="off" aria-label="Tìm kiếm mẫu gia tiên" />
        </form>
        <div class="nav-search-results" id="navSearchResults" hidden></div>
      </div>
      <button class="pill-toggle music-toggle" id="musicToggle" type="button" aria-pressed="true" title="Bật / Tắt nhạc cưới nhẹ">
        <span class="music-icon" aria-hidden="true">♪</span>
        <span>Tắt nhạc</span>
      </button>
      <button class="pill-toggle" id="petalToggle" type="button" aria-pressed="true" title="Bật / Tắt hoa rơi">
        <span class="dot"></span>
        <span>Hoa rơi</span>
      </button>
      <button class="pill-toggle" type="button" data-kv-ai="" title="Mở Trợ lý AI tìm mẫu & tư vấn nhanh" style="background:linear-gradient(135deg,#fde7ef,#fff);border-color:#e58aa9;color:#9c3057;font-weight:600">
        <span aria-hidden="true">✨</span>
        <span>Hỏi AI</span>
      </button>
      <a href="{{ route('home') }}#dat-lich" class="nav-cta">Đặt lịch</a>
      <button class="burger" id="burgerBtn" type="button" aria-label="Mở menu" aria-expanded="false">
        <span></span><span></span>
      </button>
    </div>
  </header>

  <div class="mobile-overlay" id="mobileOverlay" hidden>
    <form action="{{ route('catalog') }}" method="GET" class="catalog-search-wrap" style="width:100%;margin:0 0 8px;height:44px">
      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5" stroke-linecap="round"/></svg>
      <input type="search" name="q" placeholder="Tìm mẫu: hồng, đỏ, xanh..." />
    </form>
    <a href="{{ route('home') }}">Trang chủ</a>
    <a href="{{ route('catalog') }}">Mẫu gia tiên có sẵn</a>
    <a href="{{ route('home') }}#dich-vu">Dịch vụ &amp; Mâm quả</a>
    <a href="{{ route('home') }}#filmstrip">Dấu ấn ngày vui</a>
    <a href="{{ route('home') }}#anh-dep">Khung hình đẹp nhất</a>
    <button type="button" data-kv-ai="" data-kv-close-menu="1" style="background:linear-gradient(135deg,#fde7ef,#fff);border:1px solid #e58aa9;color:#9c3057;padding:11px 18px;border-radius:999px;font-weight:600;font-family:inherit;font-size:.95rem;cursor:pointer">✨ Hỏi AI tìm mẫu nhanh</button>
    <a href="{{ route('home') }}#dat-lich" class="overlay-cta">Đặt lịch tư vấn</a>
  </div>

  <main>@yield('content')</main>

  @php
    $phone = $settings['phone'] ?? '083 324 6652';
    $phoneClean = preg_replace('/\s+/', '', $phone);
    $messenger = $settings['messenger_url'] ?? 'https://m.me/100036867772629';
    $facebook = $settings['facebook_url'] ?? 'https://www.facebook.com/profile.php?id=100036867772629';
    $address = $settings['address'] ?? 'Tây Hòa, Phú Yên';
    $footerAreas = array_values(array_filter(array_map('trim', explode(',', $settings['footer_areas'] ?? 'Tây Hòa Phú Yên, TP. Tuy Hòa, TX. Đông Hòa, Huyện Phú Hòa, Huyện Tuy An, Toàn tỉnh Phú Yên'))));
  @endphp

  <footer class="seo-footer">
    <div class="container">
      <div class="seo-footer-grid">
        <div class="sf-col">
          <div class="footer-brand" style="margin-bottom:12px">
            <img src="{{ $settings['logo_url'] ?? '/assets/kv-logo.webp' }}" alt="Logo {{ $settings['brand_name'] ?? 'Khánh Vân' }}" class="footer-logo-img" width="42" height="45" />
            <div>
              <strong>{{ mb_strtoupper($settings['brand_name'] ?? 'KHÁNH VÂN') }}</strong>
              <span>{{ $settings['brand_sub'] ?? 'Wedding Decor' }} · {{ $address }}</span>
            </div>
          </div>
          <p>{{ $settings['footer_about'] ?? 'Trang Trí Gia Tiên Khánh Vân Phú Yên chuyên thiết kế & thi công gia tiên đám cưới, mâm quả cưới hỏi và bàn ghế hai họ trọn gói tại Tây Hòa, Tuy Hòa, Phú Yên. Chuẩn nghi lễ truyền thống, phối màu tinh tế theo áo dài cô dâu.' }}</p>
        </div>

        <div class="sf-col">
          <h3>{{ $settings['footer_services_title'] ?? 'Dịch vụ gia tiên' }}</h3>
          <ul>
            <li><a href="{{ route('catalog') }}">Tất cả mẫu gia tiên có sẵn</a></li>
            <li><a href="{{ route('catalog', ['tone' => 'pink']) }}">Mẫu gia tiên tone hồng trắng</a></li>
            <li><a href="{{ route('catalog', ['tone' => 'crimson']) }}">Mẫu gia tiên tone đỏ nhung</a></li>
            <li><a href="{{ route('catalog', ['tone' => 'cream']) }}">Mẫu gia tiên tone kem trắng</a></li>
            <li><a href="{{ route('home') }}#dich-vu">Mâm quả cưới hỏi trọn gói</a></li>
          </ul>
        </div>

        <div class="sf-col">
          <h3>{{ $settings['footer_areas_title'] ?? 'Khu vực phục vụ' }}</h3>
          <div class="sf-areas">
            @foreach($footerAreas as $area)
              <span>{{ $area }}</span>
            @endforeach
          </div>
          <p style="margin-top:12px;font-size:.8rem">{{ $settings['footer_areas_note'] ?? 'Hỗ trợ khảo sát mặt bằng & tư vấn phối màu tận nơi trước ngày cưới.' }}</p>
        </div>

        <div class="sf-col">
          <h3>{{ $settings['footer_contact_title'] ?? 'Liên hệ đặt lịch' }}</h3>
          <address style="font-style:normal;display:flex;flex-direction:column;gap:6px">
            <a href="tel:{{ $phoneClean }}">Hotline: <strong>{{ $phone }}</strong></a>
            <a href="https://zalo.me/{{ $phoneClean }}" target="_blank" rel="noopener noreferrer">Nhắn Zalo tư vấn nhanh</a>
            <a href="{{ $messenger }}" target="_blank" rel="noopener noreferrer">Nhắn tin Messenger tư vấn</a>
            <a href="{{ $facebook }}" target="_blank" rel="noopener noreferrer">Facebook: {{ $settings['facebook_label'] ?? 'Khánh Vân Phú Yên' }}</a>
            <span>Địa chỉ: {{ $address }}</span>
            <span>Giờ mở cửa: {{ $settings['opening_hours'] ?? '08:30 – 20:30 (Tất cả các ngày)' }}</span>
          </address>
        </div>
      </div>

      <div class="sf-bottom">
        <span>{{ $settings['footer_copyright'] ?? ('© ' . date('Y') . ' Trang Trí Gia Tiên Khánh Vân Phú Yên. Bảo lưu mọi quyền.') }}</span>
        <span class="footer-script">{{ $settings['footer_script'] ?? 'Trăm năm hạnh phúc viên mãn' }}</span>
      </div>
    </div>
  </footer>

  <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" hidden>
    <button class="lightbox-close" id="lightboxClose" type="button" aria-label="Đóng">×</button>
    <figure>
      <img id="lightboxImg" src="" alt="" width="800" height="1066" />
      <figcaption id="lightboxCaption"></figcaption>
    </figure>
  </div>

  <div class="toast" id="toast" role="status" aria-live="polite" hidden>
    <span id="toastMsg"></span>
  </div>

  <div class="quick-dock" aria-label="Liên hệ nhanh">
    <a href="tel:{{ $phoneClean }}" class="dock-btn dock-call"><span>{{ $phone }}</span></a>
    <a href="{{ $messenger }}" target="_blank" rel="noopener noreferrer" class="dock-btn dock-fb"><span>Messenger</span></a>
  </div>

  <button class="back-top-btn" id="backTopBtn" type="button" aria-label="Lên đầu trang" hidden>↑</button>

  <!-- Trợ lý AI tư vấn & tìm mẫu nhanh (chỉ đọc dữ liệu công khai) -->
  <style>
    .kv-ai-fab { position:fixed; right:20px; bottom:84px; z-index:95; display:inline-flex; align-items:center; gap:7px; padding:11px 16px; border-radius:999px; border:1px solid rgba(255,255,255,.7); background:linear-gradient(135deg,#e57198,#cb4f79,#9c3057); color:#fff; font-family:inherit; font-size:.82rem; font-weight:600; box-shadow:0 10px 28px rgba(156,48,87,.32); cursor:pointer; transition:transform .2s, box-shadow .2s; }
    .kv-ai-fab:hover { transform:translateY(-2px); box-shadow:0 14px 34px rgba(156,48,87,.4); }
    .kv-ai-panel { position:fixed; right:20px; bottom:138px; z-index:96; width:356px; max-width:calc(100vw - 24px); height:490px; max-height:70vh; background:rgba(255,252,253,.99); border:1px solid rgba(203,79,121,.22); border-radius:22px; box-shadow:0 24px 60px rgba(112,35,64,.2); display:flex; flex-direction:column; overflow:hidden; }
    .kv-ai-panel[hidden] { display:none; }
    .kv-ai-head { padding:13px 16px; background:linear-gradient(135deg,#fde7ef,#fff4f8); border-bottom:1px solid rgba(203,79,121,.15); display:flex; justify-content:space-between; align-items:center; }
    .kv-ai-head strong { display:block; color:#9c3057; font-size:.9rem; }
    .kv-ai-head small { color:#8b6875; font-size:.7rem; }
    .kv-ai-close { width:30px; height:30px; border-radius:50%; border:none; background:#fff; color:#9c3057; font-size:1.15rem; cursor:pointer; line-height:1; }
    .kv-ai-msgs { flex:1; overflow-y:auto; padding:12px 14px; display:flex; flex-direction:column; gap:10px; }
    .kv-msg { max-width:88%; padding:9px 12px; border-radius:14px; font-size:.82rem; line-height:1.5; white-space:pre-line; }
    .kv-msg-bot { align-self:flex-start; background:#fff; border:1px solid rgba(203,79,121,.16); color:#442430; border-bottom-left-radius:4px; }
    .kv-msg-user { align-self:flex-end; background:#cb4f79; color:#fff; border-bottom-right-radius:4px; }
    .kv-ai-cards { display:grid; gap:7px; margin-top:4px; width:100%; }
    .kv-ai-card { display:flex; gap:9px; align-items:center; padding:7px; border-radius:12px; background:#fff; border:1px solid rgba(203,79,121,.18); text-decoration:none; color:#442430; }
    .kv-ai-card:hover { background:#fff3f7; }
    .kv-ai-card img { width:50px; height:50px; border-radius:9px; object-fit:cover; flex-shrink:0; }
    .kv-ai-card strong { display:block; font-size:.78rem; color:#9c3057; line-height:1.25; }
    .kv-ai-card small { display:block; font-size:.7rem; color:#8b6875; }
    .kv-ai-chips { display:flex; flex-wrap:wrap; gap:6px; padding:0 14px 8px; }
    .kv-ai-chip { padding:5px 10px; border-radius:999px; border:1px solid rgba(203,79,121,.22); background:#fff; color:#9c3057; font-size:.72rem; cursor:pointer; font-family:inherit; }
    .kv-ai-chip:hover { background:#fde7ef; }
    .kv-ai-form { display:flex; gap:7px; padding:10px 12px; border-top:1px solid rgba(203,79,121,.14); background:#fff; }
    .kv-ai-form input { flex:1; border:1px solid #f0c9d8; border-radius:999px; padding:8px 13px; font-size:.82rem; outline:none; font-family:inherit; }
    .kv-ai-form button { border:none; border-radius:999px; padding:0 15px; background:#cb4f79; color:#fff; font-size:.8rem; font-weight:600; cursor:pointer; }
    @media(max-width:1024px) {
      .kv-ai-fab { right:16px; bottom:88px; }
    }
    @media(max-width:640px) {
      .kv-ai-fab { right:12px; bottom:calc(88px + env(safe-area-inset-bottom, 0px)); padding:10px 15px; font-size:.78rem; }
      .kv-ai-panel { left:12px; right:12px; width:auto; bottom:calc(140px + env(safe-area-inset-bottom, 0px)); height:62dvh; max-height:520px; border-radius:22px; }
      .back-top-btn { left:12px !important; right:auto !important; bottom:calc(88px + env(safe-area-inset-bottom, 0px)) !important; }
    }
  </style>

  <button type="button" class="kv-ai-fab" id="kvAiFab" aria-label="Mở trợ lý AI tư vấn">
    <span>✨</span><span>Trợ lý AI</span>
  </button>

  <section class="kv-ai-panel" id="kvAiPanel" aria-label="Trợ lý AI Khánh Vân" hidden>
    <div class="kv-ai-head">
      <div>
        <strong>✨ Trợ lý AI Khánh Vân</strong>
        <small>Tìm mẫu nhanh &amp; tư vấn ngày cưới</small>
      </div>
      <button type="button" class="kv-ai-close" id="kvAiClose" aria-label="Đóng">×</button>
    </div>
    <div class="kv-ai-msgs" id="kvAiMsgs">
      <div class="kv-msg kv-msg-bot">Chào dâu rể! Em là trợ lý AI của Khánh Vân Wedding Decor. Mình đang muốn tìm mẫu theo tone màu nào, hay cần xem gói dịch vụ &amp; đặt lịch ạ?</div>
    </div>
    <div class="kv-ai-chips" id="kvAiChips">
      <button type="button" class="kv-ai-chip" data-q="Mẫu màu xanh olive">Mẫu xanh olive</button>
      <button type="button" class="kv-ai-chip" data-q="Mẫu tone hồng trắng">Tone hồng trắng</button>
      <button type="button" class="kv-ai-chip" data-q="Gói và giá tham khảo">Gói &amp; giá</button>
      <button type="button" class="kv-ai-chip" data-q="Liên hệ đặt lịch">Đặt lịch</button>
    </div>
    <form class="kv-ai-form" id="kvAiForm">
      <input type="text" id="kvAiInput" placeholder="Nhập câu hỏi (vd: mẫu đỏ nhung...)" autocomplete="off" />
      <button type="submit">Gửi</button>
    </form>
  </section>

  <script nonce="{{ $cspNonce ?? '' }}">
    (function () {
      const fab = document.getElementById('kvAiFab');
      const panel = document.getElementById('kvAiPanel');
      const closeBtn = document.getElementById('kvAiClose');
      const msgs = document.getElementById('kvAiMsgs');
      const chips = document.getElementById('kvAiChips');
      const form = document.getElementById('kvAiForm');
      const input = document.getElementById('kvAiInput');
      if (!fab || !panel) return;

      window.openKvAi = (prefill = '') => {
        panel.hidden = false;
        if (prefill) {
          sendQuery(prefill);
        } else {
          input?.focus();
        }
      };

      document.addEventListener('click', (e) => {
        const trigger = e.target.closest('[data-kv-ai]');
        if (!trigger) return;
        let q = trigger.getAttribute('data-kv-ai') || '';
        const inputId = trigger.getAttribute('data-kv-ai-input');
        if (inputId) {
          q = document.getElementById(inputId)?.value || q;
        }
        if (trigger.hasAttribute('data-kv-close-menu')) {
          const ov = document.getElementById('mobileOverlay');
          if (ov) ov.hidden = true;
        }
        window.openKvAi(q);
      });

      fab.addEventListener('click', () => {
        panel.hidden = !panel.hidden;
        if (!panel.hidden) input?.focus();
      });
      closeBtn?.addEventListener('click', () => { panel.hidden = true; });
      document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        if (!panel.hidden) panel.hidden = true;
        const overlay = document.getElementById('mobileOverlay');
        if (overlay && !overlay.hidden) overlay.hidden = true;
        const lb = document.getElementById('lightbox');
        if (lb && !lb.hidden) document.getElementById('lightboxClose')?.click();
      });

      const formatSafeMarkdown = (text) => {
        const escaped = String(text || '')
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;');
        return escaped
          .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
          .replace(/(^|\n)[*-]\s+/g, '$1• ');
      };

      const addMsg = (text, who) => {
        const div = document.createElement('div');
        div.className = 'kv-msg kv-msg-' + who;
        if (who === 'bot') {
          div.innerHTML = formatSafeMarkdown(text);
        } else {
          div.textContent = text;
        }
        msgs.appendChild(div);
        msgs.scrollTop = msgs.scrollHeight;
        return div;
      };

      const renderProducts = (items) => {
        if (!Array.isArray(items) || !items.length) return;
        const wrap = document.createElement('div');
        wrap.className = 'kv-ai-cards';
        items.forEach(p => {
          const a = document.createElement('a');
          a.href = p.url;
          a.className = 'kv-ai-card';
          const img = document.createElement('img');
          img.src = p.img;
          img.alt = p.title;
          const info = document.createElement('div');
          const strong = document.createElement('strong');
          strong.textContent = `${p.code} · ${p.title}`;
          const small = document.createElement('small');
          small.textContent = `${p.tone || ''} · ${p.price || ''}`;
          info.append(strong, small);
          a.append(img, info);
          wrap.appendChild(a);
        });
        msgs.appendChild(wrap);
        msgs.scrollTop = msgs.scrollHeight;
      };

      const sendQuery = async (text) => {
        const q = (text || '').trim();
        if (!q) return;
        addMsg(q, 'user');
        const loading = addMsg('Đang tìm mẫu phù hợp...', 'bot');
        try {
          const res = await fetch('/api/tro-ly-ai', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            },
            body: JSON.stringify({ message: q }),
          });
          const data = await res.json();
          loading.innerHTML = formatSafeMarkdown(data.reply || 'Dạ em chưa nghe rõ, dâu rể thử hỏi lại nhé!');
          renderProducts(data.products || []);
          if (Array.isArray(data.suggestions) && data.suggestions.length) {
            chips.innerHTML = '';
            data.suggestions.forEach(s => {
              const btn = document.createElement('button');
              btn.type = 'button';
              btn.className = 'kv-ai-chip';
              btn.textContent = s;
              btn.addEventListener('click', () => sendQuery(s));
              chips.appendChild(btn);
            });
          }
        } catch {
          loading.textContent = 'Hiện chưa kết nối được trợ lý. Dâu rể vui lòng thử lại sau ít giây nhé!';
        }
      };

      form?.addEventListener('submit', (e) => {
        e.preventDefault();
        const val = input.value;
        input.value = '';
        sendQuery(val);
      });
      chips?.querySelectorAll('.kv-ai-chip').forEach(btn => {
        btn.addEventListener('click', () => sendQuery(btn.dataset.q || btn.textContent));
      });
    })();
  </script>

  <script src="/script.min.js" defer></script>
  <script nonce="{{ $cspNonce ?? '' }}">
    // Chuyển trang mượt không reload DOM (PJAX) để giữ nhạc nền, hoa rơi và hiệu ứng liên tục 100%
    (function () {
      const myNonce = document.currentScript?.nonce || '';
      let loading = false;

      const isPjaxEligible = (url) => {
        if (!url || url.origin !== window.location.origin) return false;
        if (url.pathname.startsWith('/quan-tri-noi-bo-kv')) return false;
        if (url.pathname === window.location.pathname && url.search === window.location.search) return false;
        return true;
      };

      const syncNavActive = (url) => {
        document.querySelectorAll('#floatNav .nav-center a').forEach((a) => {
          try {
            const u = new URL(a.href, window.location.origin);
            const active = (u.pathname === url.pathname) ||
              (u.pathname === '/mau-gia-tien' && url.pathname.startsWith('/mau-gia-tien'));
            a.classList.toggle('nav-active', active);
          } catch {}
        });
      };

      const navigate = async (targetUrl, push = true) => {
        if (loading) return;
        loading = true;
        try {
          const res = await fetch(targetUrl.href, {
            headers: { 'X-Requested-With': 'KV-PJAX' },
            credentials: 'same-origin',
          });
          if (!res.ok) throw new Error('HTTP ' + res.status);
          const html = await res.text();
          const doc = new DOMParser().parseFromString(html, 'text/html');
          const newMain = doc.querySelector('main');
          const curMain = document.querySelector('main');
          if (!newMain || !curMain) throw new Error('Missing main');

          curMain.replaceWith(newMain);
          if (doc.title) document.title = doc.title;

          // Đóng menu mobile & kết quả tìm kiếm nếu đang mở
          const ov = document.getElementById('mobileOverlay');
          const bg = document.getElementById('burgerBtn');
          if (ov) ov.hidden = true;
          if (bg) bg.setAttribute('aria-expanded', 'false');
          document.body.style.overflow = '';
          const nsr = document.getElementById('navSearchResults');
          if (nsr) nsr.hidden = true;

          if (push) history.pushState({ pjax: true, url: targetUrl.href }, '', targetUrl.href);
          syncNavActive(targetUrl);

          if (typeof window.kvReinitPage === 'function') {
            window.kvReinitPage();
          }

          doc.querySelectorAll('script[data-kv-page-script]').forEach((oldScript) => {
            const s = document.createElement('script');
            if (myNonce) s.nonce = myNonce;
            s.textContent = oldScript.textContent;
            document.body.appendChild(s);
            s.remove();
          });

          if (targetUrl.hash) {
            const targetEl = document.querySelector(targetUrl.hash);
            if (targetEl) targetEl.scrollIntoView({ behavior: 'smooth' });
            else window.scrollTo(0, 0);
          } else {
            window.scrollTo(0, 0);
          }
        } catch {
          window.location.href = targetUrl.href;
        } finally {
          loading = false;
        }
      };

      document.addEventListener('click', (e) => {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        const a = e.target.closest('a[href]');
        if (!a) return;
        if (a.target && a.target !== '_self') return;
        if (a.hasAttribute('download')) return;
        const rawHref = a.getAttribute('href') || '';
        if (rawHref.startsWith('#') || rawHref.startsWith('tel:') || rawHref.startsWith('mailto:')) return;
        let url;
        try { url = new URL(a.href, window.location.href); } catch { return; }
        if (!isPjaxEligible(url)) return;
        e.preventDefault();
        navigate(url, true);
      });

      window.addEventListener('popstate', () => {
        const url = new URL(window.location.href);
        if (url.pathname.startsWith('/quan-tri-noi-bo-kv')) {
          window.location.reload();
          return;
        }
        navigate(url, false);
      });
    })();
  </script>
  <script nonce="{{ $cspNonce ?? '' }}">
    (function () {
      const input = document.getElementById('navSearchInput');
      const box = document.getElementById('navSearchResults');
      if (!input || !box) return;
      let timer = null;
      input.addEventListener('input', () => {
        const q = input.value.trim();
        clearTimeout(timer);
        if (!q) { box.hidden = true; return; }
        timer = setTimeout(async () => {
          try {
            const res = await fetch('/api/search?q=' + encodeURIComponent(q));
            const items = await res.json();
            box.innerHTML = '';
            if (!items.length) {
              const empty = document.createElement('div');
              empty.className = 'nsr-empty';
              empty.textContent = 'Chưa tìm thấy mẫu phù hợp.';
              box.appendChild(empty);
            } else {
              items.forEach(p => {
                const a = document.createElement('a');
                a.href = p.url;
                a.className = 'nsr-item';
                const img = document.createElement('img');
                img.src = p.img;
                img.alt = p.title || '';
                const info = document.createElement('div');
                const strong = document.createElement('strong');
                strong.textContent = `${p.code} · ${p.title}`;
                const small = document.createElement('small');
                small.textContent = [p.tone, p.price].filter(Boolean).join(' · ');
                info.append(strong, small);
                a.append(img, info);
                box.appendChild(a);
              });
            }
            box.hidden = false;
          } catch {}
        }, 180);
      });
      document.addEventListener('click', (e) => {
        if (!e.target.closest('.nav-search-wrap')) box.hidden = true;
      });
    })();
  </script>
  <script nonce="{{ $cspNonce ?? '' }}">
    // Prefetch liên kết nội bộ khi rê chuột / chạm để chuyển trang mượt tức thì
    (function () {
      const seen = new Set();
      const prefetch = (url) => {
        if (!url || seen.has(url)) return;
        try {
          const u = new URL(url, location.origin);
          if (u.origin !== location.origin || u.hash && u.pathname === location.pathname) return;
          if (u.pathname.includes('quan-tri')) return;
          seen.add(u.href);
          const l = document.createElement('link');
          l.rel = 'prefetch';
          l.href = u.href;
          document.head.appendChild(l);
        } catch {}
      };
      document.addEventListener('pointerover', (e) => {
        const a = e.target.closest('a[href]');
        if (a) prefetch(a.href);
      }, { passive: true });
      document.addEventListener('touchstart', (e) => {
        const a = e.target.closest('a[href]');
        if (a) prefetch(a.href);
      }, { passive: true });
    })();
  </script>
  <script nonce="{{ $cspNonce ?? '' }}">
    // Hiệu ứng chuyển động nhẹ nhàng 1 lần khi cuộn tới (không ẩn lại khi lướt ngược lên)
    (function () {
      if (!('IntersectionObserver' in window)) return;
      if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

      const targets = document.querySelectorAll('.tier-card, .mosaic-item, .product-card, .contact-highlight-card, .vow-inner');
      if (!targets.length) return;

      const vh = window.innerHeight || 800;
      const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          entry.target.classList.add('kv-in');
          io.unobserve(entry.target);
        });
      }, { threshold: 0.08, rootMargin: '0px 0px -32px 0px' });

      targets.forEach((el, idx) => {
        const rect = el.getBoundingClientRect();
        // Các phần đang nằm sẵn trong màn hình đầu thì giữ hiện ngay, không chớp
        if (rect.top < vh * 0.96) return;
        el.style.transitionDelay = ((idx % 4) * 55) + 'ms';
        el.classList.add('kv-fx');
        io.observe(el);
      });
    })();

    // Thanh tiến độ cuộn siêu nhẹ (passive + requestAnimationFrame)
    (function () {
      const bar = document.getElementById('kvScrollBar');
      if (!bar) return;
      let ticking = false;
      const update = () => {
        const doc = document.documentElement;
        const max = Math.max(1, doc.scrollHeight - window.innerHeight);
        const pct = Math.min(1, Math.max(0, window.scrollY / max));
        bar.style.transform = `scaleX(${pct.toFixed(4)})`;
        ticking = false;
      };
      window.addEventListener('scroll', () => {
        if (!ticking) {
          ticking = true;
          requestAnimationFrame(update);
        }
      }, { passive: true });
      update();
    })();

    // Hiệu ứng click / chạm dùng transition trực tiếp (chạy mượt kể cả khi điện thoại bật Tiết kiệm pin)
    (function () {
      let lastBurst = 0;
      const burst = (x, y) => {
        const now = Date.now();
        if (now - lastBurst < 90 || !Number.isFinite(x) || !Number.isFinite(y)) return;
        lastBurst = now;

        const ring = document.createElement('span');
        ring.className = 'kv-click-ring';
        ring.style.left = x + 'px';
        ring.style.top = y + 'px';
        document.body.appendChild(ring);

        const petals = [];
        const count = 5;
        for (let i = 0; i < count; i++) {
          const p = document.createElement('span');
          const angle = (Math.PI * 2 * i) / count + (Math.random() - 0.5) * 0.45;
          const dist = 28 + Math.random() * 18;
          const rot = Math.round(Math.random() * 360);
          p.className = 'kv-click-petal';
          p.style.left = x + 'px';
          p.style.top = y + 'px';
          p.style.transform = `translate3d(0,0,0) rotate(${rot}deg) scale(1.05)`;
          p.dataset.tx = (Math.cos(angle) * dist).toFixed(1);
          p.dataset.ty = (Math.sin(angle) * dist).toFixed(1);
          p.dataset.rot = String(rot + 105);
          document.body.appendChild(p);
          petals.push(p);
        }

        // Ép reflow đồng bộ + setTimeout để đảm bảo transition luôn kích hoạt kể cả trong Low Power Mode
        void ring.offsetWidth;
        setTimeout(() => {
          ring.style.transform = 'scale(3.8)';
          ring.style.opacity = '0';
          petals.forEach((p) => {
            p.style.transform = `translate3d(${p.dataset.tx}px,${p.dataset.ty}px,0) rotate(${p.dataset.rot}deg) scale(0.35)`;
            p.style.opacity = '0';
          });
        }, 16);

        setTimeout(() => {
          ring.remove();
          petals.forEach((p) => p.remove());
        }, 650);
      };

      document.addEventListener('pointerdown', (e) => {
        if (e.button !== undefined && e.button !== 0) return;
        burst(e.clientX, e.clientY);
      }, { passive: true });
      document.addEventListener('touchstart', (e) => {
        const t = e.touches && e.touches[0];
        if (t) burst(t.clientX, t.clientY);
      }, { passive: true });
    })();
  </script>
  @stack('scripts')
</body>
</html>
