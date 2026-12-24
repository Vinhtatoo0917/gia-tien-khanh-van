@extends('layouts.site')

@push('head_preload')
  <link rel="preload" as="image" href="{{ $heroMedia->first()->url ?? '/assets/hero-gia-tien.webp' }}" fetchpriority="high" />
@endpush

@section('intro')
  <div class="kv-intro" id="kvIntro" role="presentation">
    <div class="kv-curtain kv-curtain-left" aria-hidden="true"></div>
    <div class="kv-curtain kv-curtain-right" aria-hidden="true"></div>
    <div class="kv-intro-stage">
      <div class="kv-intro-ring" aria-hidden="true"></div>
      <div class="kv-intro-frame">
        <span class="kv-intro-eyebrow">{{ $settings['intro_eyebrow'] ?? 'Chào mừng đến với' }}</span>
        <img src="{{ $settings['logo_url'] ?? '/assets/kv-logo.webp' }}" alt="Khánh Vân Wedding Decor" class="kv-intro-logo" width="76" height="82" />
        <p class="kv-intro-script">{{ $settings['hero_title'] ?? 'Khánh Vân' }}</p>
        <span class="kv-intro-sub">{{ $settings['hero_script'] ?? 'Wedding Decor' }} · {{ $settings['address'] ?? 'Tây Hòa, Phú Yên' }}</span>
        <div class="kv-intro-divider" aria-hidden="true"><span></span><i>✦</i><span></span></div>
        <p class="kv-intro-vow">{{ $settings['intro_vow'] ?? 'Nơi khởi đầu trọn vẹn của trăm năm' }}</p>
        <div class="kv-intro-progress" aria-hidden="true"><span></span></div>
        <button type="button" class="kv-intro-skip" id="kvIntroSkip">{{ $settings['intro_skip_text'] ?? 'Mở rèm bước vào' }}</button>
      </div>
    </div>
  </div>
@endsection

@section('content')
  @php
    $phone = $settings['phone'] ?? '083 324 6652';
    $phoneClean = preg_replace('/\s+/', '', $phone);
    $messenger = $settings['messenger_url'] ?? 'https://m.me/100036867772629';
    $address = $settings['address'] ?? 'Tây Hòa, Phú Yên';
  @endphp

  <!-- Hero -->
  <section class="hero" id="top">
    <div class="hero-container">
      <div class="hero-left">
        <div class="hero-inner">
          <span class="hero-kicker">{{ $settings['hero_kicker'] ?? 'Nghệ thuật gia tiên cưới · Tây Hòa, Phú Yên' }}</span>
          <h1 class="hero-title">
            {{ $settings['hero_title'] ?? 'Khánh Vân' }}
            <span>{{ $settings['hero_script'] ?? 'Wedding Decor' }}</span>
          </h1>
          <p class="hero-lead">{{ $settings['hero_lead'] ?? '' }}</p>

          <div class="hero-cta-group">
            <button type="button" class="btn-rose" data-kv-ai="" style="border:none;cursor:pointer;font-family:inherit;display:inline-flex;align-items:center;gap:8px">
              <span aria-hidden="true">✨</span>
              <span>Tra cứu nhanh bằng AI</span>
            </button>
            <a href="{{ route('catalog') }}" class="btn-soft">{{ $settings['hero_btn_primary'] ?? 'Xem mẫu có sẵn' }}</a>
          </div>

          <div class="hero-direct-contact" style="margin-top:16px;flex-wrap:wrap;row-gap:6px">
            <a href="tel:{{ $phoneClean }}" class="direct-link"><span>{{ $phone }}</span></a>
            <span class="direct-sep" aria-hidden="true"></span>
            <a href="{{ $messenger }}" target="_blank" rel="noopener noreferrer" class="direct-link direct-fb"><span>{{ $settings['hero_btn_secondary'] ?? 'Tư vấn mẫu riêng' }} →</span></a>
          </div>

          <div class="hero-dots-wrap">
            <span class="dots-label" id="heroCaption">{{ $heroMedia->first()->caption ?? '' }}</span>
            <div class="hero-dots" role="tablist">
              @foreach($heroMedia as $idx => $hm)
                <button class="hero-dot {{ $idx === 0 ? 'active' : '' }}" data-slide="{{ $idx }}" role="tab" aria-selected="{{ $idx === 0 ? 'true' : 'false' }}" aria-label="Ảnh {{ $idx + 1 }}"></button>
              @endforeach
            </div>
          </div>
        </div>
      </div>

      <div class="hero-right">
        <div class="hero-stage-card">
          @foreach($heroMedia as $idx => $hm)
            <div class="hero-slide {{ $idx === 0 ? 'active' : '' }}" style="background-image: url('{{ $hm->url }}'); background-position: center 24%;"></div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <!-- Featured Album Scrapbook -->
  <section class="scrapbook-section" id="filmstrip">
    <div class="container">
      <div class="scrapbook-header">
        <span class="section-tag">{{ $settings['album_tag'] ?? 'Những ngày vui đã đồng hành' }}</span>
        <h2 class="section-heading">{{ $settings['album_title'] ?? 'Dấu ấn ngày cưới Khánh Vân Wedding Decor' }}</h2>
        <p class="scrapbook-script">{{ $settings['album_sub'] ?? 'Tây Hòa, Phú Yên' }}</p>
      </div>

      <div class="scrapbook-stage" id="scrapbookStage">
        @foreach($scrapbook as $idx => $item)
          <figure class="print-card p{{ ($idx % 6) + 1 }} film-card" data-album="{{ $item->album_key }}" data-caption="{{ $item->caption }}">
            <img src="{{ $item->url }}" alt="{{ $item->caption }}" width="450" height="600" loading="lazy" />
            <figcaption>{{ $item->caption }}</figcaption>
          </figure>
        @endforeach
      </div>

      <div class="album-more-wrap">
        <a href="{{ route('catalog') }}" class="btn-soft">{{ $settings['album_btn_text'] ?? 'Xem tất cả mẫu gia tiên có sẵn →' }}</a>
      </div>
    </div>
  </section>

  <!-- Vow Band -->
  <section class="vow-band">
    <div class="container vow-inner">
      <span class="vow-ornament" aria-hidden="true">✦</span>
      <p class="vow-quote">{{ $settings['vow_quote'] ?? '' }}</p>
      <div class="vow-metrics">
        <div class="vow-stat"><strong>{{ $settings['stat1_num'] ?? '350+' }}</strong><span>{{ $settings['stat1_label'] ?? 'lễ gia tiên hoàn mỹ' }}</span></div>
        <div class="vow-stat"><strong>{{ $settings['stat2_num'] ?? '100%' }}</strong><span>{{ $settings['stat2_label'] ?? 'hoa tươi tuyển chọn sớm' }}</span></div>
        <div class="vow-stat"><strong>{{ $settings['stat3_num'] ?? '07' }}</strong><span>{{ $settings['stat3_label'] ?? 'năm đồng hành hạnh phúc' }}</span></div>
      </div>
    </div>
  </section>

  <!-- Service Tiers -->
  <section class="extra-section" id="dich-vu">
    <div class="container">
      <div class="stage-top">
        <span class="section-tag">{{ $settings['services_tag'] ?? 'Dịch vụ chuyên biệt' }}</span>
        <h2 class="section-heading">{{ $settings['services_title'] ?? 'Trọn vẹn nghi lễ cưới hỏi' }}</h2>
      </div>

      <div class="tier-grid">
        @foreach($tiers as $tier)
          <article class="tier-card {{ $tier->is_featured ? 'tier-featured' : '' }}">
            @if($tier->is_featured)
              <span class="tier-badge">{{ $settings['services_featured_badge'] ?? 'Được chọn nhiều nhất' }}</span>
            @endif
            <span class="tier-label">{{ $tier->label }}</span>
            <h3>{{ $tier->title }}</h3>
            <p class="tier-price">{{ $tier->price_text }}</p>
            <ul>
              @foreach(($tier->items ?? []) as $line)
                <li>{{ $line }}</li>
              @endforeach
            </ul>
            <a href="#dat-lich" class="{{ $tier->is_featured ? 'btn-rose' : 'btn-soft' }} btn-wide">{{ $settings['services_btn_text'] ?? 'Nhận tư vấn gói này' }}</a>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Mosaic -->
  <section class="mosaic-section" id="anh-dep">
    <div class="container">
      <div class="stage-top">
        <span class="section-tag">{{ $settings['mosaic_tag'] ?? 'Khoảnh khắc chọn lọc' }}</span>
        <h2 class="section-heading">{{ $settings['mosaic_title'] ?? 'Những khung hình đẹp nhất' }}</h2>
      </div>

      <div class="mosaic-grid">
        @foreach($mosaic as $m)
          <figure class="mosaic-item {{ $m->is_wide ? 'mosaic-wide' : '' }} film-card" data-caption="{{ $m->caption }}">
            <img src="{{ $m->url }}" alt="{{ $m->caption }}" width="600" height="800" loading="lazy" />
          </figure>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Booking Form (Saves straight into MySQL leads table then redirects to Messenger after 5s) -->
  <section class="book-section" id="dat-lich">
    <div class="container">
      <div class="contact-highlight-grid">
        <a href="tel:{{ $phoneClean }}" class="contact-highlight-card">
          <span class="ch-icon">☎</span>
          <div><small>{{ $settings['contact_card1_label'] ?? 'Hotline / Zalo tư vấn nhanh' }}</small><strong>{{ $phone }}</strong></div>
        </a>
        <a href="{{ $messenger }}" target="_blank" rel="noopener noreferrer" class="contact-highlight-card ch-fb">
          <span class="ch-icon">⚡</span>
          <div><small>{{ $settings['contact_card2_label'] ?? 'Nhắn tin tư vấn trực tiếp' }}</small><strong>{{ $settings['contact_card2_value'] ?? 'Messenger Khánh Vân' }}</strong></div>
        </a>
        <div class="contact-highlight-card">
          <span class="ch-icon">📍</span>
          <div><small>{{ $settings['contact_card3_label'] ?? 'Địa chỉ phục vụ' }}</small><strong>{{ $address }}</strong></div>
        </div>
      </div>

      <div class="book-card">
        <div class="book-photo">
          <img src="{{ $settings['book_photo_url'] ?? '/assets/detail-hoa-tuoi.webp' }}" alt="Hoa tươi và bàn trà Khánh Vân" loading="lazy" width="960" height="720" />
          <div class="book-photo-overlay">
            <span class="overlay-script">{{ $settings['book_photo_script'] ?? 'Liên hệ Khánh Vân' }}</span>
            <h3>{{ $settings['book_photo_title'] ?? 'Sẵn sàng lắng nghe câu chuyện ngày cưới của bạn' }}</h3>
            <div class="studio-details">
              <a href="tel:{{ $phoneClean }}">Hotline / Zalo: <strong>{{ $phone }}</strong></a>
              <span>{{ $address }}</span>
            </div>
          </div>
        </div>

        <form class="book-form" id="laravelLeadForm">
          <div style="position:absolute;left:-9999px;opacity:0;pointer-events:none" aria-hidden="true">
            <label>Website<input type="text" name="website_url" tabindex="-1" autocomplete="off" /></label>
          </div>
          <span class="section-tag">{{ $settings['book_tag'] ?? 'Đặt lịch tư vấn' }}</span>
          <h2 class="form-title">{{ $settings['book_form_title'] ?? 'Giữ ngày đẹp' }} <em>{{ $settings['book_form_title_em'] ?? 'ngay hôm nay' }}</em></h2>
          <div class="field-pair">
            <label class="field"><span>Tên dâu rể *</span><input type="text" name="couple_name" required placeholder="VD: Minh Anh & Hoàng Nam" /></label>
            <label class="field"><span>Số điện thoại / Zalo *</span><input type="tel" name="phone" required placeholder="083 xxx xxxx" /></label>
          </div>
          <div class="field-pair">
            <label class="field"><span>Ngày làm lễ</span><input type="date" name="wedding_date" /></label>
            <label class="field"><span>Gói quan tâm</span>
              <select name="package_name">
                <option value="Tư vấn theo áo dài cô dâu">Tư vấn theo áo dài cô dâu</option>
                @foreach($tiers as $t)
                  <option value="{{ $t->title }}">{{ $t->title }}</option>
                @endforeach
              </select>
            </label>
          </div>
          <label class="field"><span>Ghi chú thêm</span><textarea name="notes" rows="3" placeholder="Tone màu yêu thích, mẫu muốn đặt..."></textarea></label>
          <button type="submit" class="btn-rose btn-wide">{{ $settings['book_btn_text'] ?? 'Gửi & Nhắn tin Messenger ngay' }}</button>
        </form>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
<script data-kv-page-script nonce="{{ $cspNonce ?? '' }}">
(() => {
document.getElementById('laravelLeadForm')?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const fd = new FormData(e.target);
  const payload = Object.fromEntries(fd.entries());
  const msg = `Chào Khánh Vân Wedding Decor, mình cần tư vấn:\n- Dâu rể: ${payload.couple_name}\n- SĐT: ${payload.phone}\n- Ngày lễ: ${payload.wedding_date || 'Chưa chốt'}\n- Gói: ${payload.package_name || ''}\n- Ghi chú: ${payload.notes || ''}`;
  navigator.clipboard?.writeText(msg).catch(() => {});

  try {
    await fetch('/api/leads', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
      },
      body: JSON.stringify(payload),
    });
  } catch {}

  e.target.reset();
  const toast = document.getElementById('toast');
  const toastMsg = document.getElementById('toastMsg');
  let left = 5;
  const tick = () => {
    toastMsg.textContent = `Đã lưu & sao chép thông tin! Vui lòng dán vào tin nhắn Fanpage — mở Messenger sau ${left}s...`;
    toast.hidden = false;
  };
  tick();
  const timer = setInterval(() => {
    left--;
    if (left <= 0) {
      clearInterval(timer);
      window.location.href = @json($messenger);
    } else tick();
  }, 1000);
});
})();
</script>
@endpush
