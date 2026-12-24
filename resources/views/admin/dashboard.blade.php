<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Quản Trị — Khánh Vân Wedding Decor</title>
  <meta name="robots" content="noindex, nofollow" />
  <link rel="icon" type="image/png" href="/assets/favicon.png" />
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400&family=Great+Vibes&display=swap" rel="stylesheet" />
  <style>
    :root {
      --bg: #fdf6f9;
      --surface: #ffffff;
      --blush: #fce9f0;
      --rose: #cb4f79;
      --dark: #962c53;
      --ink: #3c212c;
      --muted: #846571;
      --line: #f1dae2;
      --radius: 16px;
    }
    * { box-sizing: border-box; }
    a { text-decoration: none; color: inherit; }
    body { margin: 0; font-family: "Be Vietnam Pro", sans-serif; background: var(--bg); color: var(--ink); font-size: 14px; line-height: 1.5; }

    /* Shell */
    .shell { display: grid; grid-template-columns: 244px 1fr; min-height: 100vh; }

    /* Sidebar */
    .sidebar { background: var(--surface); border-right: 1px solid var(--line); padding: 20px 14px; display: flex; flex-direction: column; position: sticky; top: 0; height: 100vh; overflow-y: auto; }
    .brand { display: flex; align-items: center; gap: 10px; padding: 2px 8px 16px; margin-bottom: 10px; border-bottom: 1px solid var(--line); }
    .brand img { width: 38px; height: 38px; object-fit: contain; }
    .brand strong { font-family: "Cormorant Garamond", serif; font-size: 1.35rem; color: var(--dark); display: block; line-height: 1.05; }
    .brand small { color: var(--muted); font-size: .72rem; }
    .nav-group { font-size: .66rem; font-weight: 700; text-transform: uppercase; letter-spacing: .09em; color: var(--muted); padding: 14px 10px 6px; }
    .nav-btn { width: 100%; display: flex; align-items: center; gap: 9px; padding: 9px 12px; border-radius: 11px; border: none; background: transparent; color: var(--ink); font-family: inherit; font-size: .84rem; font-weight: 500; text-align: left; cursor: pointer; transition: background .15s, color .15s; margin-bottom: 2px; }
    .nav-btn:hover { background: #fdf1f5; color: var(--dark); }
    .nav-btn.active { background: linear-gradient(135deg, #e57198, #c44771); color: #fff; font-weight: 600; box-shadow: 0 6px 14px rgba(196,71,113,.22); }
    .nav-btn .ico { width: 18px; text-align: center; font-size: .95rem; }
    .nav-count { margin-left: auto; font-size: .7rem; padding: 1px 7px; border-radius: 999px; background: var(--blush); color: var(--dark); font-weight: 600; }
    .nav-btn.active .nav-count { background: rgba(255,255,255,.25); color: #fff; }
    .side-foot { margin-top: auto; padding-top: 14px; border-top: 1px solid var(--line); display: flex; flex-direction: column; gap: 8px; }

    /* Workspace */
    .main { padding: 24px 32px 64px; max-width: 1320px; width: 100%; margin: 0 auto; }
    .topbar { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px; }
    .topbar h1 { font-family: "Cormorant Garamond", serif; font-size: 2rem; color: var(--dark); margin: 0; line-height: 1.1; }
    .topbar p { margin: 2px 0 0; font-size: .82rem; color: var(--muted); }
    .topbar-right { display: flex; align-items: center; gap: 8px; }
    .search-box { display: flex; align-items: center; background: #fff; border: 1px solid var(--line); border-radius: 999px; padding: 4px 6px 4px 14px; gap: 6px; }
    .search-box input { border: none; background: transparent; padding: 5px 0; width: 200px; outline: none; font-size: .82rem; font-family: inherit; }

    /* Tabs */
    .tab-panel { display: none; animation: fadeIn .18s ease; }
    .tab-panel.active { display: block; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(4px); } to { opacity: 1; transform: translateY(0); } }

    /* Cards & Grid */
    .card { background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius); padding: 22px; box-shadow: 0 8px 24px rgba(150,44,83,.04); margin-bottom: 18px; }
    .card-title { margin: 0 0 4px; font-size: 1.05rem; font-weight: 700; color: var(--dark); }
    .card-sub { margin: 0 0 18px; font-size: .8rem; color: var(--muted); }
    .split { display: grid; grid-template-columns: 1.15fr .85fr; gap: 22px; align-items: start; }
    .grid2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px 14px; }
    .grid3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px 14px; }
    .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 20px; }
    .stat { background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius); padding: 18px 20px; cursor: pointer; transition: transform .15s, border-color .15s; }
    .stat:hover { transform: translateY(-2px); border-color: #e4a1b7; }
    .stat small { display: block; color: var(--muted); font-size: .76rem; margin-bottom: 4px; }
    .stat strong { font-size: 1.9rem; color: var(--dark); font-weight: 700; }
    .quick-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; }
    .quick-btn { background: #fff8fb; border: 1px solid var(--line); border-radius: 14px; padding: 16px; text-align: left; cursor: pointer; font-family: inherit; transition: .15s; }
    .quick-btn:hover { background: var(--blush); border-color: #e395af; }
    .quick-btn strong { display: block; color: var(--dark); font-size: .88rem; margin-bottom: 2px; }
    .quick-btn span { font-size: .74rem; color: var(--muted); }

    /* Forms */
    .field { display: flex; flex-direction: column; gap: 5px; margin-bottom: 12px; }
    label { font-size: .76rem; font-weight: 600; color: var(--ink); }
    .hint { font-weight: 400; color: var(--muted); font-size: .7rem; }
    input[type="text"], input[type="url"], input[type="number"], input[type="password"], input[type="file"], select, textarea {
      width: 100%; padding: 9px 12px; border-radius: 10px; border: 1px solid #eccad6; background: #fffcfd; font-family: inherit; font-size: .85rem; color: var(--ink); transition: border-color .15s, box-shadow .15s;
    }
    input:focus, select:focus, textarea:focus { outline: none; border-color: var(--rose); background: #fff; box-shadow: 0 0 0 3px rgba(203,79,121,.1); }
    input[type="file"] { padding: 7px 10px; font-size: .8rem; cursor: pointer; }
    input[type="checkbox"] { width: 16px; height: 16px; accent-color: var(--rose); cursor: pointer; }
    .check-row { display: inline-flex; align-items: center; gap: 8px; font-size: .82rem; font-weight: 500; cursor: pointer; margin: 4px 0 12px; }

    /* Buttons */
    .btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 9px 18px; border-radius: 999px; border: none; cursor: pointer; font-family: inherit; font-size: .82rem; font-weight: 600; transition: opacity .15s, transform .1s; white-space: nowrap; }
    .btn:active { transform: scale(.98); }
    .btn-primary { background: linear-gradient(135deg, #e57198, #c44771, #962c53); color: #fff; box-shadow: 0 6px 16px rgba(196,71,113,.22); }
    .btn-soft { background: #fff; color: var(--dark); border: 1px solid #eac2d0; }
    .btn-soft:hover { background: #fff4f8; }
    .btn-danger { background: #fff1f3; color: #b42346; border: 1px solid #f2c3ce; }
    .btn-danger:hover { background: #ffe4e9; }
    .btn-sm { padding: 6px 12px; font-size: .76rem; }
    .save-row { display: flex; justify-content: flex-end; gap: 10px; padding-top: 14px; margin-top: 8px; border-top: 1px solid var(--line); }

    /* Alerts */
    .alert { padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: .85rem; display: flex; align-items: center; gap: 8px; }
    .alert-ok { background: #eafaf1; color: #196e43; border: 1px solid #bfead2; }
    .alert-warn { background: #fff6e6; color: #8c5308; border: 1px solid #f4d6a2; }

    /* Tables */
    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: .84rem; }
    th { text-align: left; padding: 10px 12px; font-size: .74rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .04em; background: #fff8fb; border-bottom: 1px solid var(--line); }
    td { padding: 12px; border-bottom: 1px solid var(--line); vertical-align: middle; }
    tr:last-child td { border-bottom: none; }
    .thumb { width: 64px; height: 64px; border-radius: 10px; object-fit: cover; display: block; background: var(--blush); }
    .badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: .7rem; font-weight: 600; }
    .badge-ok { background: #e8f8f0; color: #196e43; }
    .badge-off { background: #f3e8ec; color: #7a5c68; }
    .badge-feat { background: var(--blush); color: var(--dark); }

    /* Album Grid */
    .media-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
    .media-card { background: #fff; border: 1px solid var(--line); border-radius: 14px; overflow: hidden; display: flex; flex-direction: column; }
    .media-card img { width: 100%; height: 155px; object-fit: cover; background: var(--blush); display: block; }
    .media-card-body { padding: 12px; display: flex; flex-direction: column; gap: 7px; flex: 1; }

    /* Live Preview */
    .preview { background: linear-gradient(160deg, #fff, #fff2f6); border: 1px dashed #e188a5; border-radius: 16px; padding: 16px; position: sticky; top: 20px; }
    .pv-label { display: inline-flex; align-items: center; gap: 6px; font-size: .66rem; font-weight: 700; text-transform: uppercase; letter-spacing: .1em; color: var(--dark); background: var(--blush); padding: 4px 10px; border-radius: 999px; margin-bottom: 12px; }
    .pv-dot { width: 6px; height: 6px; border-radius: 50%; background: #26b26f; }
    .pv-box { background: #fff; border: 1px solid var(--line); border-radius: 13px; padding: 14px; }
    .pv-google { background: #fff; border: 1px solid #e4e6eb; border-radius: 12px; padding: 12px 14px; margin-top: 10px; font-family: Arial, sans-serif; }
    .pv-google .g-title { color: #1a0dab; font-size: .94rem; margin: 3px 0; font-weight: 500; }
    .pv-google .g-desc { color: #4d5156; font-size: .75rem; margin: 0; line-height: 1.4; }
    .pv-pills { display: flex; flex-wrap: wrap; gap: 5px; margin-top: 8px; }
    .pv-pills span { padding: 3px 10px; border-radius: 999px; background: #fff5f8; border: 1px solid var(--line); font-size: .72rem; color: var(--dark); }
    .pv-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-top: 10px; text-align: center; }
    .pv-stats div { background: #fff8fb; border: 1px solid var(--line); border-radius: 10px; padding: 8px 6px; }
    .pv-stats strong { display: block; color: var(--dark); font-size: 1.15rem; }
    .pv-stats small { font-size: .68rem; color: var(--muted); }
    .pv-product { background: #fff; border: 1px solid var(--line); border-radius: 14px; overflow: hidden; }
    .pv-main-wrap > img, .pv-product > img { width: 100%; height: 190px; object-fit: cover; display: block; background: var(--blush); }
    .pv-product-body { padding: 13px; }
    .gallery-strip { display: flex; flex-wrap: wrap; gap: 5px; }
    .g-chip { position: relative; display: inline-flex; }
    .g-chip img { width: 48px; height: 48px; border-radius: 9px; object-fit: cover; border: 2px solid transparent; }
    .g-chip.is-primary img { border-color: var(--rose); }
    .g-chip .chip-main { position: absolute; left: 2px; bottom: 2px; background: var(--rose); color: #fff; font-size: .56rem; font-weight: 700; padding: 1px 4px; border-radius: 4px; line-height: 1.2; }
    .g-chip .chip-del { position: absolute; top: -5px; right: -5px; width: 18px; height: 18px; border-radius: 50%; border: none; background: #b42346; color: #fff; font-size: .65rem; cursor: pointer; padding: 0; line-height: 18px; }
    .g-chip .chip-star { position: absolute; top: -5px; left: -5px; width: 18px; height: 18px; border-radius: 50%; border: none; background: #fff; color: var(--rose); border: 1px solid #eccad6; font-size: .62rem; cursor: pointer; padding: 0; line-height: 16px; }
    .img-group-box { border: 1px solid var(--line); border-radius: 12px; padding: 12px; margin-bottom: 12px; background: #fffafd; }
    .img-group-box h4 { margin: 0 0 8px; font-size: .78rem; color: var(--dark); display: flex; align-items: center; gap: 6px; }
    .pv-main-wrap { position: relative; }
    .pv-main-badge { position: absolute; top: 10px; left: 10px; background: rgba(150,44,83,.92); color: #fff; font-size: .64rem; font-weight: 700; padding: 3px 9px; border-radius: 999px; letter-spacing: .04em; }
    .pv-gal-wrap { padding: 10px 13px 0; }
    .pv-gal-label { font-size: .68rem; font-weight: 600; color: var(--muted); display: block; margin-bottom: 6px; }
    .pv-gal-strip { display: flex; flex-wrap: wrap; gap: 6px; }
    .pv-gal-thumb { width: 52px; height: 52px; border-radius: 8px; object-fit: cover; border: 1.5px solid #eccad6; cursor: pointer; background: var(--blush); }
    .pv-gal-thumb.active { border-color: var(--rose); box-shadow: 0 0 0 2px rgba(203,79,121,.2); }
    .tier-item { border: 1px solid var(--line); border-radius: 14px; padding: 18px; margin-top: 14px; background: #fffcfd; }
    .pv-tier { background: #fff; border: 1px solid var(--line); border-radius: 13px; padding: 14px; }
    .pv-tier.is-feat { border: 1.5px solid var(--rose); box-shadow: 0 8px 18px rgba(203,79,121,.12); }

    @media(max-width: 1120px) {
      .media-grid { grid-template-columns: repeat(2, 1fr); }
      .stats, .quick-grid { grid-template-columns: repeat(2, 1fr); }
      .split { grid-template-columns: 1fr; }
      .preview { position: static; }
    }
    @media(max-width: 820px) {
      .shell { grid-template-columns: 1fr; }
      .sidebar { position: static; height: auto; border-right: none; border-bottom: 1px solid var(--line); }
      .main { padding: 18px 14px 50px; }
      .grid2, .grid3, .media-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
<div class="shell">
  <aside class="sidebar">
    <div class="brand">
      <img src="{{ $settings['logo_url'] ?? '/assets/kv-logo.png' }}" alt="Logo" />
      <div>
        <strong>{{ $settings['brand_name'] ?? 'Khánh Vân' }}</strong>
        <small>Trang quản trị</small>
      </div>
    </div>

    <button type="button" class="nav-btn active" data-tab="overview"><span class="ico">🏠</span> Tổng quan</button>

    <div class="nav-group">Sản phẩm &amp; Dịch vụ</div>
    <button type="button" class="nav-btn" data-tab="products"><span class="ico">💐</span> Mẫu gia tiên <span class="nav-count">{{ $products->count() }}</span></button>
    <button type="button" class="nav-btn" data-tab="tiers"><span class="ico">✨</span> Gói dịch vụ <span class="nav-count">{{ $tiers->count() }}</span></button>
    <button type="button" class="nav-btn" data-tab="media"><span class="ico">🖼️</span> Ảnh Album <span class="nav-count">{{ $media->count() }}</span></button>
    <button type="button" class="nav-btn" data-tab="leads"><span class="ico">💌</span> Khách tư vấn <span class="nav-count">{{ $leads->count() }}</span></button>

    <div class="nav-group">Chỉnh sửa giao diện</div>
    <button type="button" class="nav-btn" data-tab="hero"><span class="ico">🎀</span> Hero &amp; Liên hệ</button>
    <button type="button" class="nav-btn" data-tab="intro"><span class="ico">🪟</span> Rèm mở đầu</button>
    <button type="button" class="nav-btn" data-tab="album-text"><span class="ico">📊</span> Tiêu đề &amp; Số liệu</button>
    <button type="button" class="nav-btn" data-tab="booking"><span class="ico">📅</span> Mục Đặt lịch</button>
    <button type="button" class="nav-btn" data-tab="catalog-text"><span class="ico">🔎</span> Trang Mẫu &amp; Chi tiết</button>
    <button type="button" class="nav-btn" data-tab="brand"><span class="ico">🌐</span> Logo, Nhạc &amp; SEO</button>
    <button type="button" class="nav-btn" data-tab="footer"><span class="ico">📍</span> Chân trang</button>

    <div class="side-foot">
      <a href="{{ route('home') }}" target="_blank" class="btn btn-soft">Xem trang chủ ↗</a>
      <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="btn btn-danger" style="width:100%">Đăng xuất</button></form>
    </div>
  </aside>

  <main class="main">
    <div class="topbar">
      <div>
        <h1 id="pageTitle">Tổng quan</h1>
        <p id="pageSub">Chọn mục bên trái để chỉnh sửa — mỗi mục đều có xem trước trực tiếp.</p>
      </div>
      <div class="topbar-right">
        <form method="GET" class="search-box">
          <span>🔍</span>
          <input name="q" value="{{ $q }}" placeholder="Tìm mẫu, ảnh, khách..." />
          <button class="btn btn-soft btn-sm">Tìm</button>
        </form>
      </div>
    </div>

    @if(session('success'))
      <div class="alert alert-ok">✅ {{ session('success') }}</div>
    @endif
    @if(session('upload_result'))
      <div class="alert alert-ok">✅ Đã thêm ảnh thành công!</div>
    @endif
    @if($errors->any())
      <div class="alert alert-warn">⚠️ {{ $errors->first() }}</div>
    @endif

    <!-- TAB: OVERVIEW -->
    <section class="tab-panel active" id="tab-overview">
      <div class="stats">
        <div class="stat" onclick="openTab('products')"><small>Mẫu gia tiên</small><strong>{{ $products->count() }}</strong></div>
        <div class="stat" onclick="openTab('tiers')"><small>Gói dịch vụ</small><strong>{{ $tiers->count() }}</strong></div>
        <div class="stat" onclick="openTab('media')"><small>Ảnh Album</small><strong>{{ $media->count() }}</strong></div>
        <div class="stat" onclick="openTab('leads')"><small>Khách gửi tư vấn</small><strong>{{ $leads->count() }}</strong></div>
      </div>

      <div class="card">
        <h3 class="card-title">Thao tác nhanh</h3>
        <p class="card-sub">Bấm vào mục bạn muốn cập nhật ngay.</p>
        <div class="quick-grid">
          <button type="button" class="quick-btn" onclick="openTab('products')"><strong>+ Thêm / Sửa mẫu</strong><span>Quản lý sản phẩm gia tiên</span></button>
          <button type="button" class="quick-btn" onclick="openTab('media')"><strong>🖼️ Thêm / Sửa ảnh</strong><span>Slide Hero, Dấu ấn, Khung đẹp</span></button>
          <button type="button" class="quick-btn" onclick="openTab('hero')"><strong>☎️ Sửa SĐT &amp; Hero</strong><span>Hotline, Messenger, địa chỉ</span></button>
          <button type="button" class="quick-btn" onclick="openTab('leads')"><strong>💌 Xem khách tư vấn</strong><span>Theo dõi lịch cưới mới</span></button>
        </div>
      </div>

      <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
          <h3 class="card-title" style="margin:0">Khách gửi tư vấn gần đây</h3>
          <button type="button" class="btn btn-soft btn-sm" onclick="openTab('leads')">Xem tất cả</button>
        </div>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Dâu rể</th><th>Số điện thoại</th><th>Ngày cưới</th><th>Gói quan tâm</th><th>Trạng thái</th></tr></thead>
            <tbody>
              @forelse($leads->take(5) as $l)
                <tr>
                  <td><strong>{{ $l->couple_name }}</strong></td>
                  <td><a href="tel:{{ $l->phone }}" style="color:var(--rose);font-weight:600">{{ $l->phone }}</a></td>
                  <td>{{ optional($l->wedding_date)->format('d/m/Y') ?? '—' }}</td>
                  <td>{{ $l->package_name ?: '—' }}</td>
                  <td><span class="badge {{ $l->status === 'booked' ? 'badge-ok' : 'badge-feat' }}">{{ $l->status === 'booked' ? 'Đã chốt' : ($l->status === 'contacted' ? 'Đã liên hệ' : 'Chờ tư vấn') }}</span></td>
                </tr>
              @empty
                <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:20px">Chưa có yêu cầu tư vấn nào.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- TAB: PRODUCTS -->
    <section class="tab-panel" id="tab-products">
      <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:10px">
          <div>
            <h3 class="card-title" id="prodFormHeading">+ Thêm mẫu gia tiên mới</h3>
            <p class="card-sub" style="margin:0">Ảnh tải lên sẽ tự được tối ưu cho web nhanh và nét.</p>
          </div>
          <button type="button" class="btn btn-soft btn-sm" id="cancelEditBtn" style="display:none">Hủy sửa (Thêm mới)</button>
        </div>

        <div class="split">
          <form method="POST" id="prodForm" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_method" id="prodMethod" value="POST" />
            @php
              $maxNum = 0;
              foreach ($products as $pp) {
                if (preg_match('/KV-(\d+)/i', $pp->code, $m)) {
                  $maxNum = max($maxNum, (int) $m[1]);
                }
              }
              $nextCode = 'KV-' . str_pad($maxNum + 1, 2, '0', STR_PAD_LEFT);
            @endphp
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px">
              <span class="badge badge-feat" id="autoCodeBadge" style="font-size:.76rem;padding:5px 12px">Mã tự động tạo: {{ $nextCode }}</span>
              <span class="hint">Hệ thống tự cấp mã khi lưu — không cần nhập tay.</span>
            </div>
            <div class="grid2">
              <div class="field"><label>Tên mẫu *</label><input type="text" name="title" id="pf_title" placeholder="Hồng Ngọc Phượng Hoàng" required /></div>
              <div class="field"><label>Nhóm màu *</label>
                <select name="tone_key" id="pf_tone_key">
                  <option value="pink">Hồng Phấn / Hồng Trắng</option>
                  <option value="crimson">Đỏ Nhung / Đỏ Đô</option>
                  <option value="cream">Kem Sữa / Trắng Ngọc</option>
                  <option value="green">Xanh Olive / Xanh Lá / Xanh Rêu</option>
                  <option value="blue">Xanh Dương / Xanh Pastel</option>
                  <option value="gold">Vàng Đồng / Champagne</option>
                  <option value="purple">Tím Pastel / Tím Khoai Môn</option>
                  <option value="orange">Cam Đào / Cam Đất / Đỏ Cam</option>
                  <option value="beige">Be / Nâu Tây / Earth Tone</option>
                  <option value="silver">Bạc / Xám Bạc / Trắng Bạc</option>
                  <option value="custom">Phối nhiều màu / Thiết kế riêng</option>
                </select>
              </div>
            </div>
            <div class="grid2">
              <div class="field">
                <label>Nhãn màu hiển thị</label>
                <input type="text" name="tone" id="pf_tone" list="tonePresets" placeholder="Chọn hoặc tự nhập..." />
                <datalist id="tonePresets">
                  <option value="Hồng Phấn · Trắng Ngà"></option>
                  <option value="Hồng Trắng · Nắng Sớm"></option>
                  <option value="Đỏ Nhung · Kem Sữa"></option>
                  <option value="Đỏ Đô · Vàng Đồng"></option>
                  <option value="Đỏ Trầm · Trắng"></option>
                  <option value="Kem Sữa · Trắng Ngọc"></option>
                  <option value="Trắng Ngọc · Champagne"></option>
                  <option value="Xanh Olive · Kem Sữa · Hồng Phấn"></option>
                  <option value="Xanh Lá · Trắng Tinh Khôi"></option>
                  <option value="Xanh Rêu · Kem Vàng"></option>
                  <option value="Xanh Dương Pastel · Trắng"></option>
                  <option value="Xanh Coban · Bạc"></option>
                  <option value="Vàng Đồng · Kem Sữa"></option>
                  <option value="Champagne · Trắng Ngọc"></option>
                  <option value="Tím Pastel · Trắng Kem"></option>
                  <option value="Tím Khoai Môn · Hồng Phấn"></option>
                  <option value="Cam Đào · Kem Sữa"></option>
                  <option value="Cam Đất · Nâu Tây"></option>
                  <option value="Be · Nâu Tây · Lá Khô"></option>
                  <option value="Trắng Bạc · Pha Lê"></option>
                </datalist>
              </div>
              <div class="field"><label>Giá tham khảo</label><input type="text" name="price_text" id="pf_price" placeholder="Từ 15.900.000đ" /></div>
            </div>
            <div class="pv-pills" style="margin:-4px 0 12px">
              <span style="cursor:pointer" onclick="pickTone('pink','Hồng Phấn · Trắng Ngà')">🌸 Hồng Trắng</span>
              <span style="cursor:pointer" onclick="pickTone('crimson','Đỏ Nhung · Kem Sữa')">❤️ Đỏ Nhung</span>
              <span style="cursor:pointer" onclick="pickTone('cream','Kem Sữa · Trắng Ngọc')">🤍 Kem Trắng</span>
              <span style="cursor:pointer" onclick="pickTone('green','Xanh Olive · Kem Sữa')">🌿 Xanh Olive</span>
              <span style="cursor:pointer" onclick="pickTone('blue','Xanh Dương Pastel · Trắng')">💙 Xanh Dương</span>
              <span style="cursor:pointer" onclick="pickTone('gold','Vàng Đồng · Champagne')">✨ Vàng Đồng</span>
              <span style="cursor:pointer" onclick="pickTone('purple','Tím Pastel · Trắng Kem')">💜 Tím Pastel</span>
              <span style="cursor:pointer" onclick="pickTone('orange','Cam Đào · Kem Sữa')">🧡 Cam Đào</span>
              <span style="cursor:pointer" onclick="pickTone('beige','Be · Nâu Tây')">🤎 Be Nâu</span>
              <span style="cursor:pointer" onclick="pickTone('silver','Trắng Bạc · Pha Lê')">🩶 Bạc</span>
            </div>
            <div class="img-group-box">
              <h4>★ Ảnh chính (ảnh bìa sản phẩm)</h4>
              <div class="grid2">
                <div class="field" style="margin:0"><label>Tải ảnh chính từ máy</label><input type="file" name="image_file" id="pf_file" accept="image/*" /></div>
                <div class="field" style="margin:0"><label>Hoặc dán link ảnh chính</label><input type="url" name="image_url" id="pf_url" placeholder="https://..." /></div>
              </div>
            </div>

            <div class="img-group-box">
              <h4>🖼️ Ảnh phụ (thêm nhiều ảnh cùng lúc)</h4>
              <div class="field"><label>Chọn nhiều file ảnh phụ <span class="hint">(giữ Ctrl để chọn nhiều)</span></label><input type="file" name="gallery_files[]" id="pf_gal_files" accept="image/*" multiple /></div>
              <div class="field" style="margin:0"><label>Hoặc dán nhiều link ảnh phụ <span class="hint">(mỗi dòng 1 link)</span></label><textarea name="gallery_urls" id="pf_gal_urls" rows="2" placeholder="https://...&#10;https://..."></textarea></div>
            </div>

            <div class="field"><label>Mô tả ngắn</label><textarea name="description" id="pf_desc" rows="2" placeholder="Mô tả phông lụa, hoa tươi, bàn ghế..."></textarea></div>

            <input type="hidden" name="specs_text" id="pf_specs" />
            <input type="hidden" name="includes" id="pf_inc" />

            <div class="img-group-box">
              <h4>📋 Thông số (chọn sẵn hoặc tạo thêm)</h4>
              <div id="specRows" style="display:flex;flex-direction:column;gap:6px;margin-bottom:8px"></div>
              <button type="button" class="btn btn-soft btn-sm" onclick="addSpecRow('', '')">+ Thêm thông số mới</button>
            </div>

            <div class="img-group-box">
              <h4>✅ Hạng mục đi kèm (tích chọn hoặc tạo thêm)</h4>
              <div id="incList" style="display:grid;grid-template-columns:repeat(2,1fr);gap:6px 10px;margin-bottom:10px"></div>
              <div style="display:flex;gap:8px">
                <input type="text" id="newIncInput" placeholder="Nhập hạng mục mới rồi bấm Thêm..." />
                <button type="button" class="btn btn-soft btn-sm" onclick="addCustomInclude()">+ Thêm</button>
              </div>
            </div>
            <label class="check-row"><input type="checkbox" name="is_active" id="pf_active" value="1" checked /> Hiển thị cho khách xem</label>
            <div class="save-row">
              <button type="submit" class="btn btn-primary" id="prodSubmitBtn">Lưu mẫu gia tiên</button>
            </div>
          </form>

          <div class="preview">
            <span class="pv-label"><i class="pv-dot"></i> Demo Ảnh chính &amp; Bộ ảnh phụ</span>
            <div class="pv-product">
              <div class="pv-main-wrap">
                <img id="pvp_img" src="/assets/pkg-tho-mong.jpg" alt="Preview" />
                <span class="pv-main-badge" id="pvp_img_role">ẢNH CHÍNH</span>
              </div>
              <div class="pv-gal-wrap">
                <span class="pv-gal-label" id="pvp_gal_label">Ảnh phụ (0 ảnh) — bấm vào ảnh nhỏ để xem thử</span>
                <div class="pv-gal-strip" id="pvp_gal_strip"></div>
              </div>
              <div class="pv-product-body">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px">
                  <strong id="pvp_code" style="font-size:.76rem;color:var(--rose)">Mã {{ $nextCode }}</strong>
                  <span id="pvp_status" class="badge badge-ok">Đang hiện</span>
                </div>
                <div id="pvp_tone" style="font-size:.72rem;color:var(--muted)">Hồng Phấn · Trắng</div>
                <div id="pvp_title" style="font-family:'Cormorant Garamond',serif;font-size:1.5rem;color:var(--dark);margin:2px 0">Tên mẫu gia tiên</div>
                <div id="pvp_price" style="font-size:.82rem;color:var(--rose);font-weight:600;margin-bottom:4px">Từ 15.900.000đ</div>
                <p id="pvp_desc" style="font-size:.78rem;color:var(--muted);margin:0">Mô tả sẽ hiện trực tiếp tại đây...</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card">
        <h3 class="card-title">Danh sách mẫu gia tiên hiện có ({{ $products->count() }})</h3>
        <p class="card-sub">Ảnh có viền hồng &amp; nhãn <strong>Chính</strong> là ảnh bìa. Bấm <strong>★</strong> để đổi ảnh chính, bấm <strong>×</strong> để xóa ảnh.</p>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Ảnh chính &amp; Ảnh phụ</th><th>Mã</th><th>Tên mẫu</th><th>Màu / Giá</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
            <tbody>
              @foreach($products as $p)
                @php
                  $specsText = collect($p->specs ?? [])->map(fn($s) => ($s['label'] ?? '') . ' | ' . ($s['value'] ?? ''))->implode("\n");
                  $sortedImgs = $p->images->sortByDesc('is_primary')->values();
                  $primaryUrl = $sortedImgs->first()->url ?? '/assets/kv-real-1.jpg';
                  $secondaryUrls = $sortedImgs->where('is_primary', false)->pluck('url')->values();
                @endphp
                <tr>
                  <td>
                    <div class="gallery-strip">
                      @forelse($sortedImgs as $img)
                        <span class="g-chip {{ $img->is_primary ? 'is-primary' : '' }}">
                          <img src="{{ $img->url }}" alt="" />
                          @if($img->is_primary)
                            <span class="chip-main">Chính</span>
                          @else
                            <form method="POST" action="{{ route('admin.product_images.primary', $img) }}">
                              @csrf
                              <button type="submit" class="chip-star" title="Đặt làm ảnh chính">★</button>
                            </form>
                          @endif
                          <form method="POST" action="{{ route('admin.product_images.delete', $img) }}" onsubmit="return confirm('Xóa ảnh này khỏi mẫu {{ $p->code }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="chip-del" title="Xóa ảnh">×</button>
                          </form>
                        </span>
                      @empty
                        <img class="thumb" src="/assets/kv-real-1.jpg" alt="" />
                      @endforelse
                    </div>
                  </td>
                  <td><strong>{{ $p->code }}</strong></td>
                  <td>{{ $p->title }}</td>
                  <td>
                    <div style="margin-bottom:4px">{{ $p->tone }}</div>
                    <form method="POST" action="{{ route('admin.products.price', $p) }}" style="display:flex;gap:5px;align-items:center">
                      @csrf
                      <input type="text" name="price_text" value="{{ $p->price_text }}" placeholder="Nhập giá..." style="padding:4px 8px;font-size:.76rem;min-width:160px;color:var(--rose);font-weight:600" required />
                      <button type="submit" class="btn btn-soft btn-sm" style="padding:4px 9px;font-size:.7rem">Lưu giá</button>
                    </form>
                  </td>
                  <td><span class="badge {{ $p->is_active ? 'badge-ok' : 'badge-off' }}">{{ $p->is_active ? 'Đang hiện' : 'Đang ẩn' }}</span></td>
                  <td style="white-space:nowrap">
                    <button type="button" class="btn btn-soft btn-sm"
                      onclick='startEditProduct(@json($p->id), @json($p->code), @json($p->title), @json($p->tone), @json($p->tone_key), @json($p->price_text), @json($p->description), @json(implode("\n", $p->includes ?? [])), @json($specsText), @json($p->sort_order), @json((bool) $p->is_active), @json($primaryUrl), @json($secondaryUrls))'>Sửa</button>
                    <form method="POST" action="{{ route('admin.products.delete', $p) }}" style="display:inline" onsubmit="return confirm('Xóa mẫu {{ $p->code }}?')">
                      @csrf @method('DELETE')
                      <button class="btn btn-danger btn-sm">Xóa</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- TAB: TIERS -->
    <section class="tab-panel" id="tab-tiers">
      <div class="card">
        <h3 class="card-title">+ Thêm gói dịch vụ mới</h3>
        <p class="card-sub">Hiển thị trong mục "Dịch vụ chuyên biệt" trên trang chủ.</p>
        <form method="POST" action="{{ route('admin.tiers.store') }}">
          @csrf
          <div class="grid3">
            <div class="field"><label>Tên gói *</label><input type="text" name="title" placeholder="VD: Gia Tiên Hoàng Gia" required /></div>
            <div class="field"><label>Giá / Ghi chú</label><input type="text" name="price_text" placeholder="Từ 19.900.000đ" /></div>
            <div class="field"><label>Nhãn phụ</label><input type="text" name="label" placeholder="Gói cao cấp" /></div>
          </div>
          <div class="field"><label>Quyền lợi <span class="hint">(mỗi dòng 1 mục)</span></label><textarea name="items_text" rows="2"></textarea></div>
          <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
            <div style="display:flex;align-items:center;gap:16px">
              <label class="check-row" style="margin:0"><input type="checkbox" name="is_featured" value="1" /> Gói nổi bật</label>
              <label style="display:inline-flex;align-items:center;gap:6px">Thứ tự <input type="number" name="sort_order" value="10" style="width:76px" /></label>
            </div>
            <button type="submit" class="btn btn-primary">+ Thêm gói</button>
          </div>
        </form>
      </div>

      @foreach($tiers as $t)
        <div class="card">
          <div class="split">
            <div>
              <form method="POST" action="{{ route('admin.tiers.update', $t) }}">
                @csrf
                <div class="grid2">
                  <div class="field"><label>Tên gói</label><input type="text" name="title" data-pv-target="pvt_title_{{ $t->id }}" value="{{ $t->title }}" required /></div>
                  <div class="field"><label>Giá / Ghi chú</label><input type="text" name="price_text" data-pv-target="pvt_price_{{ $t->id }}" value="{{ $t->price_text }}" /></div>
                  <div class="field"><label>Nhãn phụ</label><input type="text" name="label" data-pv-target="pvt_label_{{ $t->id }}" value="{{ $t->label }}" /></div>
                  <div class="field"><label>Thứ tự</label><input type="number" name="sort_order" value="{{ $t->sort_order }}" /></div>
                </div>
                <div class="field"><label>Quyền lợi <span class="hint">(mỗi dòng 1 mục)</span></label><textarea name="items_text" data-pv-list="pvt_list_{{ $t->id }}" rows="3">{{ implode("\n", $t->items ?? []) }}</textarea></div>
                <label class="check-row"><input type="checkbox" name="is_featured" value="1" data-pv-feat="pvt_card_{{ $t->id }}" @checked($t->is_featured) /> Đánh dấu gói nổi bật</label>
                <div class="save-row" style="justify-content:space-between">
                  <button type="submit" form="del-tier-{{ $t->id }}" class="btn btn-danger btn-sm" onclick="return confirm('Xóa gói {{ $t->title }}?')">Xóa gói</button>
                  <button type="submit" class="btn btn-primary btn-sm">Lưu gói</button>
                </div>
              </form>
              <form id="del-tier-{{ $t->id }}" method="POST" action="{{ route('admin.tiers.delete', $t) }}" style="display:none">@csrf @method('DELETE')</form>
            </div>
            <div class="preview">
              <span class="pv-label"><i class="pv-dot"></i> Xem trước thẻ gói</span>
              <div class="pv-tier {{ $t->is_featured ? 'is-feat' : '' }}" id="pvt_card_{{ $t->id }}">
                <span class="badge badge-feat" id="pvt_badge_{{ $t->id }}" style="margin-bottom:6px;display:{{ $t->is_featured ? 'inline-block' : 'none' }}">{{ $settings['services_featured_badge'] ?? 'Được chọn nhiều nhất' }}</span>
                <small id="pvt_label_{{ $t->id }}" style="display:block;color:var(--muted);font-size:.74rem">{{ $t->label }}</small>
                <div id="pvt_title_{{ $t->id }}" style="font-family:'Cormorant Garamond',serif;font-size:1.5rem;color:var(--dark);margin:2px 0">{{ $t->title }}</div>
                <div id="pvt_price_{{ $t->id }}" style="font-size:.84rem;color:var(--rose);font-weight:600">{{ $t->price_text }}</div>
                <ul id="pvt_list_{{ $t->id }}" style="margin:8px 0 0;padding-left:18px;font-size:.8rem;color:var(--muted)">
                  @foreach(($t->items ?? []) as $li)<li>{{ $li }}</li>@endforeach
                </ul>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </section>

    <!-- TAB: MEDIA -->
    <section class="tab-panel" id="tab-media">
      <div class="card">
        <h3 class="card-title">+ Thêm ảnh mới</h3>
        <p class="card-sub">Chọn ảnh từ máy hoặc dán đường dẫn. Hệ thống tự tối ưu và lưu để web tải nhanh.</p>
        <div class="split">
          <form method="POST" action="{{ route('admin.images.upload') }}" enctype="multipart/form-data">
            @csrf
            <div class="grid2">
              <div class="field"><label>Chọn ảnh từ máy</label><input type="file" name="image_file" id="up_file" accept="image/*" /></div>
              <div class="field"><label>Hoặc dán đường dẫn ảnh</label><input type="url" name="image_url" id="up_url" placeholder="https://..." /></div>
              <div class="field"><label>Chú thích ảnh</label><input type="text" name="caption" id="up_cap" placeholder="VD: Toàn cảnh lễ Vu Quy" /></div>
              <div class="field"><label>Hiển thị tại khu vực</label>
                <select name="section">
                  <option value="">Chỉ lưu ảnh</option>
                  <option value="hero">Slide Hero đầu trang</option>
                  <option value="scrapbook">Album Dấu ấn</option>
                  <option value="mosaic">Khung hình đẹp nhất</option>
                </select>
              </div>
            </div>
            <div class="field"><label>Hoặc thêm ảnh phụ vào mẫu gia tiên</label>
              <select name="product_id">
                <option value="">— Không gắn vào mẫu cụ thể —</option>
                @foreach($products as $p)
                  <option value="{{ $p->id }}">{{ $p->code }} · {{ $p->title }}</option>
                @endforeach
              </select>
            </div>
            <div class="save-row"><button type="submit" class="btn btn-primary">+ Thêm ảnh</button></div>
          </form>
          <div class="preview">
            <span class="pv-label"><i class="pv-dot"></i> Xem trước ảnh</span>
            <div class="pv-product">
              <img id="pv_up_img" src="/assets/kv-real-1.jpg" alt="Preview" style="height:175px" />
              <div class="pv-product-body" style="padding:10px 12px">
                <small id="pv_up_cap" style="color:var(--dark);font-weight:500">Chú thích ảnh sẽ hiện tại đây</small>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card">
        <h3 class="card-title">Thư viện ảnh đang hiển thị ({{ $media->count() }})</h3>
        <p class="card-sub">Chỉnh vị trí, chú thích, thứ tự hoặc thay ảnh mới rồi bấm <strong>Lưu</strong>.</p>
        <div class="media-grid">
          @foreach($media as $m)
            <div class="media-card">
              <img src="{{ $m->url }}" alt="" />
              <form method="POST" action="{{ route('admin.media.update', $m) }}" enctype="multipart/form-data" class="media-card-body">
                @csrf @method('PUT')
                <div style="display:grid;grid-template-columns:1fr 68px;gap:6px">
                  <select name="section">
                    <option value="hero" @selected($m->section === 'hero')>Hero</option>
                    <option value="scrapbook" @selected($m->section === 'scrapbook')>Dấu ấn</option>
                    <option value="mosaic" @selected($m->section === 'mosaic')>Khung đẹp</option>
                  </select>
                  <input type="number" name="sort_order" value="{{ $m->sort_order }}" title="Thứ tự" />
                </div>
                <input type="text" name="caption" value="{{ $m->caption }}" placeholder="Chú thích ảnh..." />
                <input type="text" name="url" value="{{ $m->url }}" placeholder="Link ảnh..." style="font-size:.75rem;color:var(--muted)" />
                <input type="file" name="image_file" accept="image/*" title="Chọn ảnh mới để thay thế" />
                <label class="check-row" style="margin:0;font-size:.76rem"><input type="checkbox" name="is_wide" value="1" @checked($m->is_wide) /> Hiển thị ô rộng</label>
                <div style="display:flex;gap:6px;margin-top:auto;padding-top:4px">
                  <button type="submit" class="btn btn-soft btn-sm" style="flex:1">Lưu</button>
                  <button type="submit" form="del-media-{{ $m->id }}" class="btn btn-danger btn-sm" onclick="return confirm('Xóa ảnh này?')">Xóa</button>
                </div>
              </form>
              <form id="del-media-{{ $m->id }}" method="POST" action="{{ route('admin.media.delete', $m) }}" style="display:none">@csrf @method('DELETE')</form>
            </div>
          @endforeach
        </div>
      </div>
    </section>

    <!-- TAB: LEADS -->
    <section class="tab-panel" id="tab-leads">
      <div class="card">
        <h3 class="card-title">Danh sách khách gửi tư vấn ({{ $leads->count() }})</h3>
        <p class="card-sub">Đổi trạng thái ngay trong danh sách để theo dõi tiến độ chốt lịch.</p>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Dâu rể</th><th>SĐT</th><th>Ngày cưới</th><th>Gói / Ghi chú</th><th>Trạng thái</th><th></th></tr></thead>
            <tbody>
              @forelse($leads as $l)
                <tr>
                  <td><strong>{{ $l->couple_name }}</strong></td>
                  <td><a href="tel:{{ $l->phone }}" style="color:var(--rose);font-weight:600">{{ $l->phone }}</a></td>
                  <td>{{ optional($l->wedding_date)->format('d/m/Y') ?? '—' }}</td>
                  <td>{{ $l->package_name }}<br><small style="color:var(--muted)">{{ $l->notes }}</small></td>
                  <td>
                    <form method="POST" action="{{ route('admin.leads.status', $l) }}">
                      @csrf
                      <select name="status" onchange="this.form.submit()" style="width:auto">
                        <option value="pending" @selected($l->status === 'pending')>Chờ tư vấn</option>
                        <option value="contacted" @selected($l->status === 'contacted')>Đã liên hệ</option>
                        <option value="booked" @selected($l->status === 'booked')>Đã chốt lịch</option>
                      </select>
                    </form>
                  </td>
                  <td>
                    <form method="POST" action="{{ route('admin.leads.delete', $l) }}" onsubmit="return confirm('Xóa yêu cầu này?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Xóa</button></form>
                  </td>
                </tr>
              @empty
                <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:24px">Chưa có yêu cầu tư vấn nào.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- SETTINGS TABS (each has its own focused form + live preview!) -->
    <!-- TAB: HERO -->
    <section class="tab-panel" id="tab-hero">
      <div class="card">
        <div class="split">
          <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            <div class="grid2">
              <div class="field"><label>Dòng nhỏ Hero</label><input type="text" name="hero_kicker" data-pv-target="pv_kicker" value="{{ $settings['hero_kicker'] ?? '' }}" /></div>
              <div class="field"><label>Tiêu đề chính</label><input type="text" name="hero_title" data-pv-target="pv_title" value="{{ $settings['hero_title'] ?? '' }}" /></div>
              <div class="field"><label>Chữ viết tay</label><input type="text" name="hero_script" data-pv-target="pv_script" value="{{ $settings['hero_script'] ?? '' }}" /></div>
              <div class="field"><label>Hotline / Zalo</label><input type="text" name="phone" id="in_phone" value="{{ $settings['phone'] ?? '' }}" /></div>
              <div class="field"><label>Nút chính</label><input type="text" name="hero_btn_primary" data-pv-target="pv_hero_btn1" value="{{ $settings['hero_btn_primary'] ?? 'Xem mẫu có sẵn' }}" /></div>
              <div class="field"><label>Nút phụ</label><input type="text" name="hero_btn_secondary" data-pv-target="pv_hero_btn2" value="{{ $settings['hero_btn_secondary'] ?? 'Tư vấn mẫu riêng' }}" /></div>
              <div class="field"><label>Địa chỉ</label><input type="text" name="address" data-pv-target="pv_hero_addr" value="{{ $settings['address'] ?? '' }}" /></div>
              <div class="field"><label>Giờ mở cửa</label><input type="text" name="opening_hours" value="{{ $settings['opening_hours'] ?? '08:30 – 20:30 (Tất cả các ngày)' }}" /></div>
              <div class="field"><label>Link Messenger</label><input type="url" name="messenger_url" value="{{ $settings['messenger_url'] ?? '' }}" /></div>
              <div class="field"><label>Link Facebook</label><input type="url" name="facebook_url" value="{{ $settings['facebook_url'] ?? '' }}" /></div>
            </div>
            <div class="field"><label>Tên hiển thị Facebook</label><input type="text" name="facebook_label" value="{{ $settings['facebook_label'] ?? 'Khánh Vân Phú Yên' }}" /></div>
            <div class="field"><label>Mô tả mở đầu</label><textarea name="hero_lead" data-pv-target="pv_lead" rows="3">{{ $settings['hero_lead'] ?? '' }}</textarea></div>
            <div class="save-row"><button type="submit" class="btn btn-primary">Lưu thay đổi</button></div>
          </form>
          <div class="preview">
            <span class="pv-label"><i class="pv-dot"></i> Xem trước Hero</span>
            <div class="pv-box">
              <div id="pv_kicker" style="font-size:.66rem;letter-spacing:.12em;text-transform:uppercase;color:var(--rose);font-weight:600">{{ $settings['hero_kicker'] ?? '' }}</div>
              <div id="pv_title" style="font-family:'Cormorant Garamond',serif;font-size:2.3rem;color:var(--ink);line-height:1.05;margin-top:4px">{{ $settings['hero_title'] ?? '' }}</div>
              <div id="pv_script" style="font-family:'Great Vibes',cursive;font-size:1.75rem;color:var(--rose);margin-bottom:8px">{{ $settings['hero_script'] ?? '' }}</div>
              <p id="pv_lead" style="font-size:.82rem;color:var(--muted);margin:0 0 12px">{{ $settings['hero_lead'] ?? '' }}</p>
              <div style="display:flex;gap:8px;flex-wrap:wrap">
                <span id="pv_hero_btn1" style="padding:7px 14px;border-radius:999px;background:var(--rose);color:#fff;font-size:.76rem;font-weight:600">{{ $settings['hero_btn_primary'] ?? 'Xem mẫu có sẵn' }}</span>
                <span id="pv_hero_btn2" style="padding:7px 14px;border-radius:999px;border:1px solid #eccad6;color:var(--dark);font-size:.76rem;font-weight:600">{{ $settings['hero_btn_secondary'] ?? 'Tư vấn mẫu riêng' }}</span>
              </div>
              <div style="margin-top:12px;font-size:.76rem;color:var(--muted);display:flex;gap:12px;flex-wrap:wrap">
                <strong id="pv_phone" style="color:var(--dark)">☎ {{ $settings['phone'] ?? '' }}</strong>
                <span id="pv_hero_addr">📍 {{ $settings['address'] ?? '' }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- TAB: INTRO -->
    <section class="tab-panel" id="tab-intro">
      <div class="card">
        <div class="split">
          <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            <div class="field"><label>Dòng chào phía trên logo</label><input type="text" name="intro_eyebrow" data-pv-target="pv_intro_eyebrow" value="{{ $settings['intro_eyebrow'] ?? 'Chào mừng đến với' }}" /></div>
            <div class="field"><label>Câu chúc trên rèm lụa</label><input type="text" name="intro_vow" data-pv-target="pv_intro_vow" value="{{ $settings['intro_vow'] ?? 'Nơi khởi đầu trọn vẹn của trăm năm' }}" /></div>
            <div class="field"><label>Chữ trên nút mở rèm</label><input type="text" name="intro_skip_text" data-pv-target="pv_intro_btn" value="{{ $settings['intro_skip_text'] ?? 'Mở rèm bước vào' }}" /></div>
            <div class="save-row"><button type="submit" class="btn btn-primary">Lưu thay đổi</button></div>
          </form>
          <div class="preview">
            <span class="pv-label"><i class="pv-dot"></i> Xem trước rèm mở đầu</span>
            <div style="text-align:center;padding:24px 16px;border-radius:14px;background:linear-gradient(160deg,#fff7fa,#fde4ee);border:1px solid var(--line)">
              <div id="pv_intro_eyebrow" style="font-size:.66rem;letter-spacing:.16em;text-transform:uppercase;color:var(--dark)">{{ $settings['intro_eyebrow'] ?? 'Chào mừng đến với' }}</div>
              <img src="{{ $settings['logo_url'] ?? '/assets/kv-logo.png' }}" alt="" style="width:48px;height:48px;object-fit:contain;margin:10px auto;display:block" />
              <div style="font-family:'Great Vibes',cursive;font-size:1.9rem;color:var(--rose)">{{ $settings['hero_title'] ?? 'Khánh Vân' }}</div>
              <p id="pv_intro_vow" style="font-size:.82rem;color:var(--muted);margin:6px 0 12px">{{ $settings['intro_vow'] ?? 'Nơi khởi đầu trọn vẹn của trăm năm' }}</p>
              <span id="pv_intro_btn" style="display:inline-block;padding:6px 16px;border-radius:999px;background:#fff;border:1px solid #eccad6;font-size:.76rem;color:var(--dark)">{{ $settings['intro_skip_text'] ?? 'Mở rèm bước vào' }}</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- TAB: ALBUM TEXT & STATS -->
    <section class="tab-panel" id="tab-album-text">
      <div class="card">
        <div class="split">
          <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            <div class="grid2">
              <div class="field"><label>Nhãn nhỏ Album Dấu ấn</label><input type="text" name="album_tag" data-pv-target="pv_alb_tag" value="{{ $settings['album_tag'] ?? 'Những ngày vui đã đồng hành' }}" /></div>
              <div class="field"><label>Dòng phụ Album</label><input type="text" name="album_sub" data-pv-target="pv_alb_sub" value="{{ $settings['album_sub'] ?? 'Tây Hòa, Phú Yên' }}" /></div>
              <div class="field"><label>Tiêu đề Album Dấu ấn</label><input type="text" name="album_title" data-pv-target="pv_alb_title" value="{{ $settings['album_title'] ?? 'Dấu ấn ngày cưới Khánh Vân Wedding Decor' }}" /></div>
              <div class="field"><label>Nút xem thêm dưới Album</label><input type="text" name="album_btn_text" data-pv-target="pv_alb_btn" value="{{ $settings['album_btn_text'] ?? 'Xem tất cả mẫu gia tiên có sẵn →' }}" /></div>
            </div>
            <div class="field"><label>Câu trích dẫn cam kết</label><textarea name="vow_quote" data-pv-target="pv_vow_quote" rows="2">{{ $settings['vow_quote'] ?? '' }}</textarea></div>
            <div class="grid3">
              <div class="field"><label>Số liệu 1</label><input type="text" name="stat1_num" data-pv-target="pv_s1n" value="{{ $settings['stat1_num'] ?? '350+' }}" /></div>
              <div class="field"><label>Số liệu 2</label><input type="text" name="stat2_num" data-pv-target="pv_s2n" value="{{ $settings['stat2_num'] ?? '100%' }}" /></div>
              <div class="field"><label>Số liệu 3</label><input type="text" name="stat3_num" data-pv-target="pv_s3n" value="{{ $settings['stat3_num'] ?? '07' }}" /></div>
              <div class="field"><label>Nhãn 1</label><input type="text" name="stat1_label" data-pv-target="pv_s1l" value="{{ $settings['stat1_label'] ?? 'lễ gia tiên hoàn mỹ' }}" /></div>
              <div class="field"><label>Nhãn 2</label><input type="text" name="stat2_label" data-pv-target="pv_s2l" value="{{ $settings['stat2_label'] ?? 'hoa tươi tuyển chọn sớm' }}" /></div>
              <div class="field"><label>Nhãn 3</label><input type="text" name="stat3_label" data-pv-target="pv_s3l" value="{{ $settings['stat3_label'] ?? 'năm đồng hành hạnh phúc' }}" /></div>
            </div>
            <div class="grid2">
              <div class="field"><label>Nhãn khu vực Gói dịch vụ</label><input type="text" name="services_tag" value="{{ $settings['services_tag'] ?? 'Dịch vụ chuyên biệt' }}" /></div>
              <div class="field"><label>Tiêu đề Gói dịch vụ</label><input type="text" name="services_title" value="{{ $settings['services_title'] ?? 'Trọn vẹn nghi lễ cưới hỏi' }}" /></div>
              <div class="field"><label>Huy hiệu gói nổi bật</label><input type="text" name="services_featured_badge" value="{{ $settings['services_featured_badge'] ?? 'Được chọn nhiều nhất' }}" /></div>
              <div class="field"><label>Nút trên mỗi gói</label><input type="text" name="services_btn_text" value="{{ $settings['services_btn_text'] ?? 'Nhận tư vấn gói này' }}" /></div>
              <div class="field"><label>Nhãn Khung hình đẹp nhất</label><input type="text" name="mosaic_tag" data-pv-target="pv_mos_tag" value="{{ $settings['mosaic_tag'] ?? 'Khoảnh khắc chọn lọc' }}" /></div>
              <div class="field"><label>Tiêu đề Khung hình đẹp nhất</label><input type="text" name="mosaic_title" data-pv-target="pv_mos_title" value="{{ $settings['mosaic_title'] ?? 'Những khung hình đẹp nhất' }}" /></div>
            </div>
            <div class="save-row"><button type="submit" class="btn btn-primary">Lưu thay đổi</button></div>
          </form>
          <div class="preview">
            <span class="pv-label"><i class="pv-dot"></i> Xem trước tiêu đề &amp; số liệu</span>
            <div class="pv-box" style="text-align:center">
              <small id="pv_alb_tag" style="color:var(--rose);font-size:.64rem;text-transform:uppercase;letter-spacing:.1em">{{ $settings['album_tag'] ?? 'Những ngày vui đã đồng hành' }}</small>
              <div id="pv_alb_title" style="font-family:'Cormorant Garamond',serif;font-size:1.35rem;color:var(--dark);margin:2px 0">{{ $settings['album_title'] ?? '' }}</div>
              <div id="pv_alb_sub" style="font-family:'Great Vibes',cursive;color:var(--rose);font-size:1.2rem">{{ $settings['album_sub'] ?? '' }}</div>
              <span id="pv_alb_btn" style="display:inline-block;margin-top:8px;padding:4px 12px;border-radius:999px;border:1px solid #eccad6;font-size:.7rem;color:var(--dark)">{{ $settings['album_btn_text'] ?? 'Xem tất cả mẫu gia tiên có sẵn →' }}</span>
            </div>
            <p id="pv_vow_quote" style="font-family:'Cormorant Garamond',serif;font-style:italic;font-size:1.1rem;color:var(--dark);text-align:center;margin:12px 0 8px">{{ $settings['vow_quote'] ?? '' }}</p>
            <div class="pv-stats">
              <div><strong id="pv_s1n">{{ $settings['stat1_num'] ?? '350+' }}</strong><small id="pv_s1l">{{ $settings['stat1_label'] ?? '' }}</small></div>
              <div><strong id="pv_s2n">{{ $settings['stat2_num'] ?? '100%' }}</strong><small id="pv_s2l">{{ $settings['stat2_label'] ?? '' }}</small></div>
              <div><strong id="pv_s3n">{{ $settings['stat3_num'] ?? '07' }}</strong><small id="pv_s3l">{{ $settings['stat3_label'] ?? '' }}</small></div>
            </div>
            <div style="text-align:center;margin-top:12px;padding-top:10px;border-top:1px dashed var(--line)">
              <small id="pv_mos_tag" style="color:var(--rose);font-size:.64rem;text-transform:uppercase;letter-spacing:.1em">{{ $settings['mosaic_tag'] ?? '' }}</small>
              <div id="pv_mos_title" style="font-family:'Cormorant Garamond',serif;font-size:1.2rem;color:var(--dark)">{{ $settings['mosaic_title'] ?? '' }}</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- TAB: BOOKING -->
    <section class="tab-panel" id="tab-booking">
      <div class="card">
        <div class="split">
          <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
            @csrf
            <div class="grid2">
              <div class="field"><label>Nhãn thẻ 1 (Hotline)</label><input type="text" name="contact_card1_label" data-pv-target="pv_cc1" value="{{ $settings['contact_card1_label'] ?? 'Hotline / Zalo tư vấn nhanh' }}" /></div>
              <div class="field"><label>Nhãn thẻ 2 (Messenger)</label><input type="text" name="contact_card2_label" data-pv-target="pv_cc2" value="{{ $settings['contact_card2_label'] ?? 'Nhắn tin tư vấn trực tiếp' }}" /></div>
              <div class="field"><label>Tên thẻ Messenger</label><input type="text" name="contact_card2_value" data-pv-target="pv_cc2v" value="{{ $settings['contact_card2_value'] ?? 'Messenger Khánh Vân' }}" /></div>
              <div class="field"><label>Nhãn thẻ 3 (Địa chỉ)</label><input type="text" name="contact_card3_label" data-pv-target="pv_cc3" value="{{ $settings['contact_card3_label'] ?? 'Địa chỉ phục vụ' }}" /></div>
              <div class="field"><label>Link ảnh đặt lịch</label><input type="text" name="book_photo_url" id="in_book_url" value="{{ $settings['book_photo_url'] ?? '/assets/detail-hoa-tuoi.jpg' }}" /></div>
              <div class="field"><label>Tải ảnh đặt lịch mới</label><input type="file" name="book_photo_file" id="in_book_file" accept="image/*" /></div>
              <div class="field"><label>Chữ viết tay trên ảnh</label><input type="text" name="book_photo_script" data-pv-target="pv_bk_script" value="{{ $settings['book_photo_script'] ?? 'Liên hệ Khánh Vân' }}" /></div>
              <div class="field"><label>Tiêu đề trên ảnh</label><input type="text" name="book_photo_title" data-pv-target="pv_bk_title" value="{{ $settings['book_photo_title'] ?? 'Sẵn sàng lắng nghe câu chuyện ngày cưới của bạn' }}" /></div>
              <div class="field"><label>Nhãn nhỏ form</label><input type="text" name="book_tag" data-pv-target="pv_bk_tag" value="{{ $settings['book_tag'] ?? 'Đặt lịch tư vấn' }}" /></div>
              <div class="field"><label>Tiêu đề form</label><input type="text" name="book_form_title" data-pv-target="pv_bk_ft" value="{{ $settings['book_form_title'] ?? 'Giữ ngày đẹp' }}" /></div>
              <div class="field"><label>Chữ in nghiêng form</label><input type="text" name="book_form_title_em" data-pv-target="pv_bk_ftem" value="{{ $settings['book_form_title_em'] ?? 'ngay hôm nay' }}" /></div>
              <div class="field"><label>Chữ trên nút gửi</label><input type="text" name="book_btn_text" data-pv-target="pv_bk_btn" value="{{ $settings['book_btn_text'] ?? 'Gửi & Nhắn tin Messenger ngay' }}" /></div>
            </div>
            <div class="save-row"><button type="submit" class="btn btn-primary">Lưu thay đổi</button></div>
          </form>
          <div class="preview">
            <span class="pv-label"><i class="pv-dot"></i> Xem trước đặt lịch</span>
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:6px;margin-bottom:10px">
              <div class="pv-box" style="padding:8px;font-size:.66rem"><small id="pv_cc1" style="display:block;color:var(--muted)">{{ $settings['contact_card1_label'] ?? 'Hotline / Zalo tư vấn nhanh' }}</small><strong>{{ $settings['phone'] ?? '083 324 6652' }}</strong></div>
              <div class="pv-box" style="padding:8px;font-size:.66rem"><small id="pv_cc2" style="display:block;color:var(--muted)">{{ $settings['contact_card2_label'] ?? 'Nhắn tin tư vấn trực tiếp' }}</small><strong id="pv_cc2v">{{ $settings['contact_card2_value'] ?? 'Messenger Khánh Vân' }}</strong></div>
              <div class="pv-box" style="padding:8px;font-size:.66rem"><small id="pv_cc3" style="display:block;color:var(--muted)">{{ $settings['contact_card3_label'] ?? 'Địa chỉ phục vụ' }}</small><strong>{{ $settings['address'] ?? 'Tây Hòa, Phú Yên' }}</strong></div>
            </div>
            <div style="display:grid;grid-template-columns:.9fr 1.1fr;border-radius:12px;overflow:hidden;border:1px solid var(--line);background:#fff">
              <div style="position:relative;min-height:150px">
                <img id="pv_book_img" src="{{ $settings['book_photo_url'] ?? '/assets/detail-hoa-tuoi.jpg' }}" alt="" style="width:100%;height:100%;object-fit:cover;display:block" />
                <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(72,22,42,.82),rgba(72,22,42,.1));padding:10px;display:flex;flex-direction:column;justify-content:flex-end;color:#fff">
                  <span id="pv_bk_script" style="font-family:'Great Vibes',cursive;font-size:1.1rem;color:#ffdbe7">{{ $settings['book_photo_script'] ?? 'Liên hệ Khánh Vân' }}</span>
                  <strong id="pv_bk_title" style="font-size:.74rem;line-height:1.25">{{ $settings['book_photo_title'] ?? 'Sẵn sàng lắng nghe câu chuyện ngày cưới của bạn' }}</strong>
                </div>
              </div>
              <div style="padding:12px">
                <small id="pv_bk_tag" style="font-size:.6rem;text-transform:uppercase;letter-spacing:.1em;color:var(--rose)">{{ $settings['book_tag'] ?? 'Đặt lịch tư vấn' }}</small>
                <div style="font-family:'Cormorant Garamond',serif;font-size:1.25rem;color:var(--dark);margin:2px 0 8px"><span id="pv_bk_ft">{{ $settings['book_form_title'] ?? 'Giữ ngày đẹp' }}</span> <em id="pv_bk_ftem" style="color:var(--rose)">{{ $settings['book_form_title_em'] ?? 'ngay hôm nay' }}</em></div>
                <div style="height:22px;border-radius:6px;background:#fff4f7;border:1px solid var(--line);margin-bottom:6px"></div>
                <div style="height:22px;border-radius:6px;background:#fff4f7;border:1px solid var(--line);margin-bottom:8px"></div>
                <span id="pv_bk_btn" style="display:block;text-align:center;padding:6px 10px;border-radius:999px;background:var(--rose);color:#fff;font-size:.72rem;font-weight:600">{{ $settings['book_btn_text'] ?? 'Gửi & Nhắn tin Messenger ngay' }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- TAB: CATALOG & DETAIL -->
    <section class="tab-panel" id="tab-catalog-text">
      <div class="card">
        <div class="split">
          <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            <div class="grid2">
              <div class="field"><label>Nhãn nhỏ trang Mẫu</label><input type="text" name="catalog_tag" data-pv-target="pv_cat_tag" value="{{ $settings['catalog_tag'] ?? 'Danh mục sản phẩm' }}" /></div>
              <div class="field"><label>Từ khóa gợi ý nhanh <span class="hint">(cách dấu phẩy)</span></label><input type="text" name="catalog_quick_keywords" id="in_cat_kw" value="{{ $settings['catalog_quick_keywords'] ?? 'Hồng,Đỏ,Cánh hạc,Kem,Hoàng Gia' }}" /></div>
              <div class="field"><label>Tiêu đề trang Mẫu</label><input type="text" name="catalog_title" data-pv-target="pv_cat_t" value="{{ $settings['catalog_title'] ?? 'Các mẫu gia tiên' }}" /></div>
              <div class="field"><label>Chữ in nghiêng</label><input type="text" name="catalog_title_em" data-pv-target="pv_cat_tem" value="{{ $settings['catalog_title_em'] ?? 'hiện có' }}" /></div>
            </div>
            <div class="field"><label>Mô tả trang Mẫu</label><textarea name="catalog_lead" data-pv-target="pv_cat_lead" rows="2">{{ $settings['catalog_lead'] ?? '' }}</textarea></div>
            <div class="grid2">
              <div class="field"><label>Tiêu đề mục đi kèm (Chi tiết)</label><input type="text" name="detail_includes_heading" data-pv-target="pv_det_inc" value="{{ $settings['detail_includes_heading'] ?? 'Các hạng mục & sản phẩm đi kèm' }}" /></div>
              <div class="field"><label>Nút đặt mẫu (Chi tiết)</label><input type="text" name="detail_order_btn" data-pv-target="pv_det_btn" value="{{ $settings['detail_order_btn'] ?? 'Đặt mẫu · Nhắn Messenger' }}" /></div>
              <div class="field"><label>Nhãn mục gợi ý thêm</label><input type="text" name="detail_related_tag" value="{{ $settings['detail_related_tag'] ?? 'Gợi ý thêm' }}" /></div>
              <div class="field"><label>Tiêu đề mục gợi ý thêm</label><input type="text" name="detail_related_title" value="{{ $settings['detail_related_title'] ?? 'Các mẫu gia tiên khác' }}" /></div>
            </div>
            <div class="save-row"><button type="submit" class="btn btn-primary">Lưu thay đổi</button></div>
          </form>
          <div class="preview">
            <span class="pv-label"><i class="pv-dot"></i> Xem trước trang Mẫu &amp; Chi tiết</span>
            <div class="pv-box" style="text-align:center;margin-bottom:10px">
              <small id="pv_cat_tag" style="color:var(--rose);font-size:.64rem;text-transform:uppercase;letter-spacing:.1em">{{ $settings['catalog_tag'] ?? 'Danh mục sản phẩm' }}</small>
              <div style="font-family:'Cormorant Garamond',serif;font-size:1.55rem;color:var(--dark);margin:2px 0"><span id="pv_cat_t">{{ $settings['catalog_title'] ?? 'Các mẫu gia tiên' }}</span> <em id="pv_cat_tem" style="color:var(--rose)">{{ $settings['catalog_title_em'] ?? 'hiện có' }}</em></div>
              <p id="pv_cat_lead" style="font-size:.76rem;color:var(--muted);margin:4px 0 8px">{{ $settings['catalog_lead'] ?? 'Tìm kiếm nhanh hoặc chọn mẫu gia tiên sẵn có bên dưới.' }}</p>
              <div class="pv-pills" id="pv_cat_kw" style="justify-content:center">
                @foreach(array_filter(array_map('trim', explode(',', $settings['catalog_quick_keywords'] ?? 'Hồng,Đỏ,Cánh hạc,Kem,Hoàng Gia'))) as $kw)<span>{{ $kw }}</span>@endforeach
              </div>
            </div>
            <div class="pv-box">
              <strong id="pv_det_inc" style="display:block;font-size:.82rem;color:var(--dark);margin-bottom:8px">{{ $settings['detail_includes_heading'] ?? 'Các hạng mục & sản phẩm đi kèm' }}</strong>
              <span id="pv_det_btn" style="display:inline-block;padding:7px 15px;border-radius:999px;background:var(--rose);color:#fff;font-size:.76rem;font-weight:600">{{ $settings['detail_order_btn'] ?? 'Đặt mẫu · Nhắn Messenger' }}</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- TAB: BRAND & SEO -->
    <section class="tab-panel" id="tab-brand">
      <div class="card">
        <div class="split">
          <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
            @csrf
            <div class="grid2">
              <div class="field"><label>Tên thương hiệu</label><input type="text" name="brand_name" data-pv-target="pv_brand_name" value="{{ $settings['brand_name'] ?? 'Khánh Vân' }}" /></div>
              <div class="field"><label>Dòng phụ</label><input type="text" name="brand_sub" data-pv-target="pv_brand_sub" value="{{ $settings['brand_sub'] ?? 'Wedding Decor' }}" /></div>
              <div class="field"><label>Đường dẫn Logo</label><input type="text" name="logo_url" id="in_logo_url" value="{{ $settings['logo_url'] ?? '/assets/kv-logo.png' }}" /></div>
              <div class="field"><label>Tải Logo mới</label><input type="file" name="logo_file" id="in_logo_file" accept="image/*" /></div>
            </div>
            <div class="field"><label>Đường dẫn nhạc nền (.mp3)</label><input type="text" name="music_url" value="{{ $settings['music_url'] ?? '/Music/MTP.mp3' }}" /></div>
            <div class="field"><label>Tiêu đề hiển thị trên Google</label><input type="text" name="seo_title" data-pv-target="pv_seo_title" value="{{ $settings['seo_title'] ?? '' }}" /></div>
            <div class="field"><label>Mô tả hiển thị trên Google</label><textarea name="seo_description" data-pv-target="pv_seo_desc" rows="2">{{ $settings['seo_description'] ?? '' }}</textarea></div>
            <div class="field"><label>Từ khóa SEO <span class="hint">(cách dấu phẩy)</span></label><input type="text" name="seo_keywords" value="{{ $settings['seo_keywords'] ?? '' }}" /></div>
            <div class="save-row"><button type="submit" class="btn btn-primary">Lưu thay đổi</button></div>
          </form>
          <div class="preview">
            <span class="pv-label"><i class="pv-dot"></i> Xem trước Logo &amp; Google</span>
            <div style="display:inline-flex;align-items:center;gap:10px;padding:8px 16px;border-radius:999px;background:#fff;border:1px solid var(--line)">
              <img id="pv_logo_img" src="{{ $settings['logo_url'] ?? '/assets/kv-logo.png' }}" alt="" style="width:34px;height:34px;object-fit:contain" />
              <div>
                <strong id="pv_brand_name" style="display:block;font-family:'Cormorant Garamond',serif;font-size:1.15rem;color:var(--dark);line-height:1">{{ $settings['brand_name'] ?? 'Khánh Vân' }}</strong>
                <small id="pv_brand_sub" style="font-size:.66rem;color:var(--muted);text-transform:uppercase;letter-spacing:.08em">{{ $settings['brand_sub'] ?? 'Wedding Decor' }}</small>
              </div>
            </div>
            <div class="pv-google">
              <small style="color:#202124;font-size:.7rem">https://giatienkhanhvan.vn › tây-hòa-phú-yên</small>
              <div class="g-title" id="pv_seo_title">{{ $settings['seo_title'] ?? 'Gia Tiên Khánh Vân Phú Yên' }}</div>
              <p class="g-desc" id="pv_seo_desc">{{ $settings['seo_description'] ?? '' }}</p>
            </div>
          </div>
        </div>
      </div>

      <div class="card">
        <h3 class="card-title">🔐 Đổi mật khẩu quản trị</h3>
        <p class="card-sub">Nên dùng mật khẩu tối thiểu 8 ký tự (gồm chữ hoa, chữ thường và số) khi đưa website lên mạng.</p>
        <form method="POST" action="{{ route('admin.password.update') }}">
          @csrf
          <div class="grid3">
            <div class="field"><label>Mật khẩu hiện tại *</label><input type="password" name="current_password" required /></div>
            <div class="field"><label>Mật khẩu mới (tối thiểu 8 ký tự) *</label><input type="password" name="new_password" minlength="8" required /></div>
            <div class="field"><label>Nhập lại mật khẩu mới *</label><input type="password" name="new_password_confirmation" minlength="8" required /></div>
          </div>
          <div class="save-row"><button type="submit" class="btn btn-primary">Cập nhật mật khẩu</button></div>
        </form>
      </div>
    </section>

    <!-- TAB: FOOTER -->
    <section class="tab-panel" id="tab-footer">
      <div class="card">
        <div class="split">
          <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            <div class="field"><label>Giới thiệu ở cột 1</label><textarea name="footer_about" data-pv-target="pv_ft_about" rows="3">{{ $settings['footer_about'] ?? '' }}</textarea></div>
            <div class="grid2">
              <div class="field"><label>Tiêu đề cột Dịch vụ</label><input type="text" name="footer_services_title" data-pv-target="pv_ft_c2" value="{{ $settings['footer_services_title'] ?? 'Dịch vụ gia tiên' }}" /></div>
              <div class="field"><label>Tiêu đề cột Khu vực</label><input type="text" name="footer_areas_title" data-pv-target="pv_ft_c3" value="{{ $settings['footer_areas_title'] ?? 'Khu vực phục vụ' }}" /></div>
              <div class="field"><label>Tiêu đề cột Liên hệ</label><input type="text" name="footer_contact_title" data-pv-target="pv_ft_c4" value="{{ $settings['footer_contact_title'] ?? 'Liên hệ đặt lịch' }}" /></div>
              <div class="field"><label>Câu chúc cuối trang</label><input type="text" name="footer_script" data-pv-target="pv_ft_script" value="{{ $settings['footer_script'] ?? 'Trăm năm hạnh phúc viên mãn' }}" /></div>
            </div>
            <div class="field"><label>Khu vực phục vụ <span class="hint">(cách dấu phẩy)</span></label><input type="text" name="footer_areas" id="in_ft_areas" value="{{ $settings['footer_areas'] ?? 'Tây Hòa Phú Yên, TP. Tuy Hòa, TX. Đông Hòa, Huyện Phú Hòa, Huyện Tuy An, Toàn tỉnh Phú Yên' }}" /></div>
            <div class="field"><label>Ghi chú hỗ trợ</label><input type="text" name="footer_areas_note" data-pv-target="pv_ft_note" value="{{ $settings['footer_areas_note'] ?? '' }}" /></div>
            <div class="field"><label>Dòng bản quyền</label><input type="text" name="footer_copyright" data-pv-target="pv_ft_copy" value="{{ $settings['footer_copyright'] ?? '' }}" /></div>
            <div class="save-row"><button type="submit" class="btn btn-primary">Lưu thay đổi</button></div>
          </form>
          <div class="preview">
            <span class="pv-label"><i class="pv-dot"></i> Xem trước chân trang</span>
            <div class="pv-box">
              <p id="pv_ft_about" style="font-size:.78rem;color:var(--muted);margin:0 0 8px">{{ $settings['footer_about'] ?? '' }}</p>
              <div style="display:flex;gap:14px;font-size:.72rem;font-weight:700;color:var(--dark);margin-bottom:6px">
                <span id="pv_ft_c2">{{ $settings['footer_services_title'] ?? 'Dịch vụ gia tiên' }}</span>
                <span id="pv_ft_c3">{{ $settings['footer_areas_title'] ?? 'Khu vực phục vụ' }}</span>
                <span id="pv_ft_c4">{{ $settings['footer_contact_title'] ?? 'Liên hệ đặt lịch' }}</span>
              </div>
              <div class="pv-pills" id="pv_ft_areas">
                @foreach(array_filter(array_map('trim', explode(',', $settings['footer_areas'] ?? 'Tây Hòa Phú Yên, TP. Tuy Hòa, TX. Đông Hòa'))) as $a)<span>{{ $a }}</span>@endforeach
              </div>
              <small id="pv_ft_note" style="display:block;font-size:.7rem;color:var(--muted);margin-top:8px">{{ $settings['footer_areas_note'] ?? '' }}</small>
              <div style="display:flex;justify-content:space-between;align-items:center;border-top:1px solid var(--line);margin-top:10px;padding-top:8px;gap:8px;flex-wrap:wrap">
                <small id="pv_ft_copy" style="font-size:.68rem;color:var(--muted)">{{ $settings['footer_copyright'] ?? '' }}</small>
                <span id="pv_ft_script" style="font-family:'Great Vibes',cursive;font-size:1.25rem;color:var(--rose)">{{ $settings['footer_script'] ?? 'Trăm năm hạnh phúc viên mãn' }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
</div>

<script>
const meta = {
  overview: ['Tổng quan', 'Tóm tắt nhanh website và thao tác thường dùng.'],
  products: ['Mẫu gia tiên', 'Thêm, sửa, xóa mẫu sản phẩm và xem trước thẻ hiển thị.'],
  tiers: ['Gói dịch vụ', 'Quản lý các gói gia tiên và đánh dấu gói nổi bật.'],
  media: ['Ảnh Album', 'Quản lý toàn bộ ảnh Hero, Dấu ấn và Khung hình đẹp.'],
  leads: ['Khách gửi tư vấn', 'Theo dõi và cập nhật trạng thái dâu rể đã đặt lịch.'],
  hero: ['Hero & Liên hệ', 'Tiêu đề đầu trang, hotline, Messenger và địa chỉ.'],
  intro: ['Rèm lụa mở đầu', 'Lời chào và nút mở rèm khi khách vừa vào trang.'],
  'album-text': ['Tiêu đề & Số liệu', 'Các tiêu đề khu vực và 3 con số nổi bật trên trang chủ.'],
  booking: ['Mục Đặt lịch', 'Chỉnh 3 thẻ liên hệ, ảnh và form đặt lịch.'],
  'catalog-text': ['Trang Mẫu & Chi tiết', 'Tiêu đề trang danh mục, từ khóa gợi ý và nút đặt mẫu.'],
  brand: ['Logo, Nhạc & SEO', 'Thương hiệu, nhạc nền và hiển thị tìm kiếm Google.'],
  footer: ['Chân trang', 'Thông tin giới thiệu, khu vực phục vụ và bản quyền.'],
};

window.openTab = (key) => {
  if (!document.getElementById('tab-' + key)) key = 'overview';
  document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-btn').forEach(b => b.classList.toggle('active', b.dataset.tab === key));
  document.getElementById('tab-' + key).classList.add('active');
  if (meta[key]) {
    document.getElementById('pageTitle').textContent = meta[key][0];
    document.getElementById('pageSub').textContent = meta[key][1];
  }
  localStorage.setItem('kv_admin_tab', key);
  history.replaceState(null, '', '#' + key);
  window.scrollTo({ top: 0, behavior: 'smooth' });
};

document.querySelectorAll('.nav-btn').forEach(b => b.addEventListener('click', () => openTab(b.dataset.tab)));

const initialTab = location.hash.replace('#', '') || localStorage.getItem('kv_admin_tab') || 'overview';
openTab(initialTab);

// Live Preview bindings
const bind = (inId, pvId, prefix = '') => {
  const inp = document.getElementById(inId);
  const pv = document.getElementById(pvId);
  inp?.addEventListener('input', () => { if (pv) pv.textContent = prefix + inp.value; });
};
bind('in_phone', 'pv_phone', '☎ ');
bind('pf_code', 'pvp_code', 'Mã ');
bind('pf_tone', 'pvp_tone');
bind('pf_title', 'pvp_title');
bind('pf_price', 'pvp_price');
bind('pf_desc', 'pvp_desc');
bind('up_cap', 'pv_up_cap');

document.querySelectorAll('[data-pv-target]').forEach(inp => {
  inp.addEventListener('input', () => {
    const t = document.getElementById(inp.dataset.pvTarget);
    if (t) t.textContent = inp.value;
  });
});
document.querySelectorAll('[data-pv-list]').forEach(ta => {
  ta.addEventListener('input', () => {
    const ul = document.getElementById(ta.dataset.pvList);
    if (!ul) return;
    ul.innerHTML = '';
    ta.value.split('\n').map(s => s.trim()).filter(Boolean).forEach(s => {
      const li = document.createElement('li');
      li.textContent = s;
      ul.appendChild(li);
    });
  });
});
document.querySelectorAll('[data-pv-feat]').forEach(chk => {
  chk.addEventListener('change', () => {
    const card = document.getElementById(chk.dataset.pvFeat);
    const id = chk.dataset.pvFeat.replace('pvt_card_', '');
    const badge = document.getElementById('pvt_badge_' + id);
    if (card) card.classList.toggle('is-feat', chk.checked);
    if (badge) badge.style.display = chk.checked ? 'inline-block' : 'none';
  });
});

const bindPills = (inId, boxId) => {
  document.getElementById(inId)?.addEventListener('input', e => {
    const box = document.getElementById(boxId);
    if (box) box.innerHTML = e.target.value.split(',').map(s => s.trim()).filter(Boolean).map(s => `<span>${s}</span>`).join('');
  });
};
bindPills('in_ft_areas', 'pv_ft_areas');
bindPills('in_cat_kw', 'pv_cat_kw');

const bindImgUrl = (inId, imgId) => {
  document.getElementById(inId)?.addEventListener('input', e => {
    const el = document.getElementById(imgId);
    if (e.target.value && el) el.src = e.target.value;
  });
};
const bindImgFile = (inId, imgId) => {
  document.getElementById(inId)?.addEventListener('change', e => {
    const f = e.target.files[0];
    const el = document.getElementById(imgId);
    if (f && el) el.src = URL.createObjectURL(f);
  });
};
bindImgUrl('in_logo_url', 'pv_logo_img');
bindImgFile('in_logo_file', 'pv_logo_img');
bindImgUrl('in_book_url', 'pv_book_img');
bindImgFile('in_book_file', 'pv_book_img');
bindImgUrl('up_url', 'pv_up_img');
bindImgFile('up_file', 'pv_up_img');
// Product Primary + Multi-Image Gallery Live Demo
let pvPrimaryUrl = '/assets/pkg-tho-mong.jpg';
let pvExistingSecondary = [];
let pvNewSecondaryFiles = [];
let pvNewSecondaryUrls = [];

function renderGalleryDemo() {
  const strip = document.getElementById('pvp_gal_strip');
  const label = document.getElementById('pvp_gal_label');
  const mainImg = document.getElementById('pvp_img');
  const role = document.getElementById('pvp_img_role');
  if (!strip || !label) return;

  const secondary = [...pvExistingSecondary, ...pvNewSecondaryFiles, ...pvNewSecondaryUrls];
  label.textContent = `Ảnh phụ (${secondary.length} ảnh) — bấm ảnh nhỏ để xem thử`;

  const allItems = [
    { url: pvPrimaryUrl, text: 'ẢNH CHÍNH' },
    ...secondary.map((u, i) => ({ url: u, text: `ẢNH PHỤ ${i + 1}` })),
  ];

  strip.innerHTML = '';
  allItems.forEach((item, idx) => {
    const img = document.createElement('img');
    img.src = item.url;
    img.title = item.text;
    img.className = 'pv-gal-thumb' + (idx === 0 ? ' active' : '');
    img.addEventListener('click', () => {
      strip.querySelectorAll('.pv-gal-thumb').forEach(el => el.classList.remove('active'));
      img.classList.add('active');
      mainImg.src = item.url;
      if (role) role.textContent = item.text;
    });
    strip.appendChild(img);
  });
}

document.getElementById('pf_url')?.addEventListener('input', e => {
  if (e.target.value) {
    pvPrimaryUrl = e.target.value;
    document.getElementById('pvp_img').src = pvPrimaryUrl;
    document.getElementById('pvp_img_role').textContent = 'ẢNH CHÍNH';
    renderGalleryDemo();
  }
});
document.getElementById('pf_file')?.addEventListener('change', e => {
  const f = e.target.files[0];
  if (f) {
    pvPrimaryUrl = URL.createObjectURL(f);
    document.getElementById('pvp_img').src = pvPrimaryUrl;
    document.getElementById('pvp_img_role').textContent = 'ẢNH CHÍNH';
    renderGalleryDemo();
  }
});
document.getElementById('pf_gal_files')?.addEventListener('change', e => {
  pvNewSecondaryFiles = Array.from(e.target.files || []).map(f => URL.createObjectURL(f));
  renderGalleryDemo();
});
document.getElementById('pf_gal_urls')?.addEventListener('input', e => {
  pvNewSecondaryUrls = e.target.value.split('\n').map(s => s.trim()).filter(s => /^https?:\/\//i.test(s));
  renderGalleryDemo();
});
renderGalleryDemo();

document.getElementById('pf_active')?.addEventListener('change', e => {
  const b = document.getElementById('pvp_status');
  if (!b) return;
  b.textContent = e.target.checked ? 'Đang hiện' : 'Đang ẩn';
  b.className = 'badge ' + (e.target.checked ? 'badge-ok' : 'badge-off');
});

// Specs & Includes interactive pickers
const defaultSpecs = [
  { label: 'Bàn gia tiên & Bàn họ', value: '1 bàn gia tiên + 1 bàn dài 2 họ' },
  { label: 'Số lượng ghế', value: '12 ghế đồng bộ' },
  { label: 'Phông nền / Cổng cưới', value: 'Phông lụa thiết kế theo yêu cầu' },
  { label: 'Bình nước & Ấm trà', value: '12 chai nước + 1 bộ ấm trà sứ' },
];
const defaultIncludes = [
  '01 phông lụa thiết kế riêng đồng bộ màu',
  'Bảng tên cô dâu chú rể & chữ Hỷ',
  'Cụm hoa tươi tuyển chọn theo tone',
  'Bàn gia tiên phủ khăn ren cao cấp',
  'Bàn hai họ & 12 ghế đồng bộ',
  'Bộ ấm trà sứ, khay bánh & phụ kiện lễ',
  '12 chai nước suối nhãn riêng',
  'Thảm trải sàn đồng bộ màu',
];

function addSpecRow(label = '', value = '', checked = true) {
  const wrap = document.getElementById('specRows');
  if (!wrap) return;
  const row = document.createElement('div');
  row.style.cssText = 'display:grid;grid-template-columns:22px 1fr 1.2fr 30px;gap:6px;align-items:center';
  row.innerHTML = `
    <input type="checkbox" class="spec-chk" ${checked ? 'checked' : ''} />
    <input type="text" class="spec-lbl" placeholder="Tên thông số" value="${String(label).replace(/"/g, '&quot;')}" style="padding:6px 9px;font-size:.8rem" />
    <input type="text" class="spec-val" placeholder="Giá trị" value="${String(value).replace(/"/g, '&quot;')}" style="padding:6px 9px;font-size:.8rem" />
    <button type="button" class="btn btn-danger btn-sm" style="padding:4px 8px" title="Xóa">×</button>
  `;
  row.querySelector('button').addEventListener('click', () => row.remove());
  wrap.appendChild(row);
}

function renderSpecsPicker(list) {
  const wrap = document.getElementById('specRows');
  if (!wrap) return;
  wrap.innerHTML = '';
  (list && list.length ? list : defaultSpecs).forEach(s => addSpecRow(s.label || '', s.value || '', true));
}

function renderIncludesPicker(selectedItems = []) {
  const wrap = document.getElementById('incList');
  if (!wrap) return;
  wrap.innerHTML = '';
  const all = [...defaultIncludes];
  selectedItems.forEach(item => { if (item && !all.includes(item)) all.push(item); });
  all.forEach(text => {
    const lbl = document.createElement('label');
    lbl.className = 'check-row';
    lbl.style.cssText = 'margin:0;font-size:.78rem';
    const isChecked = selectedItems.length ? selectedItems.includes(text) : defaultIncludes.indexOf(text) < 4;
    lbl.innerHTML = `<input type="checkbox" class="inc-chk" value="${String(text).replace(/"/g, '&quot;')}" ${isChecked ? 'checked' : ''} /><span>${text}</span>`;
    wrap.appendChild(lbl);
  });
}

window.addCustomInclude = () => {
  const inp = document.getElementById('newIncInput');
  const text = (inp?.value || '').trim();
  if (!text) return;
  const wrap = document.getElementById('incList');
  const lbl = document.createElement('label');
  lbl.className = 'check-row';
  lbl.style.cssText = 'margin:0;font-size:.78rem';
  lbl.innerHTML = `<input type="checkbox" class="inc-chk" value="${text.replace(/"/g, '&quot;')}" checked /><span>${text}</span>`;
  wrap.appendChild(lbl);
  inp.value = '';
};

document.getElementById('prodForm')?.addEventListener('submit', () => {
  const specsLines = [];
  document.querySelectorAll('#specRows > div').forEach(r => {
    if (!r.querySelector('.spec-chk')?.checked) return;
    const l = r.querySelector('.spec-lbl')?.value.trim();
    const v = r.querySelector('.spec-val')?.value.trim();
    if (l) specsLines.push(`${l} | ${v}`);
  });
  document.getElementById('pf_specs').value = specsLines.join('\n');

  const incLines = [];
  document.querySelectorAll('#incList .inc-chk:checked').forEach(c => incLines.push(c.value.trim()));
  document.getElementById('pf_inc').value = incLines.filter(Boolean).join('\n');
});

renderSpecsPicker(defaultSpecs);
renderIncludesPicker([]);

const baseStoreUrl = @json(route('admin.products.store'));
window.startEditProduct = (id, code, title, tone, toneKey, price, desc, inc, specs, sortOrder, isActive, img, secondaryImgs = []) => {
  openTab('products');
  const form = document.getElementById('prodForm');
  form.action = `${baseStoreUrl}/${id}`;
  document.getElementById('prodMethod').value = 'PUT';
  document.getElementById('prodFormHeading').textContent = `Sửa mẫu ${code}`;
  document.getElementById('autoCodeBadge').textContent = `Đang sửa mã: ${code}`;
  document.getElementById('prodSubmitBtn').textContent = 'Cập nhật mẫu';
  document.getElementById('cancelEditBtn').style.display = 'inline-flex';
  document.getElementById('pf_title').value = title || '';
  document.getElementById('pf_tone').value = tone || '';
  document.getElementById('pf_tone_key').value = toneKey || 'pink';
  document.getElementById('pf_price').value = price || '';
  document.getElementById('pf_desc').value = desc || '';
  const parsedSpecs = (specs || '').split('\n').map(l => l.trim()).filter(Boolean).map(l => {
    const p = l.split('|');
    return { label: (p[0] || '').trim(), value: (p[1] || '').trim() };
  });
  renderSpecsPicker(parsedSpecs);
  renderIncludesPicker((inc || '').split('\n').map(s => s.trim()).filter(Boolean));
  document.getElementById('pf_active').checked = Boolean(isActive);
  document.getElementById('pvp_code').textContent = `Mã ${code || ''}`;
  document.getElementById('pvp_title').textContent = title || '';
  document.getElementById('pvp_tone').textContent = tone || '';
  document.getElementById('pvp_price').textContent = price || '';
  document.getElementById('pvp_desc').textContent = desc || '';
  pvPrimaryUrl = img || '/assets/pkg-tho-mong.jpg';
  pvExistingSecondary = Array.isArray(secondaryImgs) ? secondaryImgs : [];
  pvNewSecondaryFiles = [];
  pvNewSecondaryUrls = [];
  document.getElementById('pvp_img').src = pvPrimaryUrl;
  document.getElementById('pvp_img_role').textContent = 'ẢNH CHÍNH';
  renderGalleryDemo();
  const st = document.getElementById('pvp_status');
  st.textContent = isActive ? 'Đang hiện' : 'Đang ẩn';
  st.className = 'badge ' + (isActive ? 'badge-ok' : 'badge-off');
};

window.pickTone = (key, label) => {
  document.getElementById('pf_tone_key').value = key;
  document.getElementById('pf_tone').value = label;
  document.getElementById('pvp_tone').textContent = label;
};

document.getElementById('cancelEditBtn')?.addEventListener('click', () => {
  const form = document.getElementById('prodForm');
  form.action = baseStoreUrl;
  form.reset();
  document.getElementById('autoCodeBadge').textContent = 'Mã tự động tạo: ' + @json($nextCode);
  renderSpecsPicker(defaultSpecs);
  renderIncludesPicker([]);
  document.getElementById('pf_active').checked = true;
  document.getElementById('pvp_status').textContent = 'Đang hiện';
  document.getElementById('pvp_status').className = 'badge badge-ok';
  document.getElementById('pvp_code').textContent = 'Mã ' + @json($nextCode);
  document.getElementById('pvp_tone').textContent = 'Hồng Phấn · Trắng';
  document.getElementById('pvp_title').textContent = 'Tên mẫu gia tiên';
  document.getElementById('pvp_price').textContent = 'Từ 15.900.000đ';
  document.getElementById('pvp_desc').textContent = 'Mô tả sẽ hiện trực tiếp tại đây...';
  pvPrimaryUrl = '/assets/pkg-tho-mong.jpg';
  pvExistingSecondary = [];
  pvNewSecondaryFiles = [];
  pvNewSecondaryUrls = [];
  document.getElementById('pvp_img').src = pvPrimaryUrl;
  document.getElementById('pvp_img_role').textContent = 'ẢNH CHÍNH';
  renderGalleryDemo();
  document.getElementById('prodMethod').value = 'POST';
  document.getElementById('prodFormHeading').textContent = '+ Thêm mẫu gia tiên mới';
  document.getElementById('prodSubmitBtn').textContent = 'Lưu mẫu gia tiên';
  document.getElementById('cancelEditBtn').style.display = 'none';
});
</script>
</body>
</html>
