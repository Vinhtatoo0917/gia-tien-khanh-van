@extends('layouts.site')

@section('title', $product->code . ' · ' . $product->title . ' — Gia Tiên Khánh Vân Phú Yên')
@section('description', $product->title . ' (' . ($product->tone ?? '') . ') — ' . \Illuminate\Support\Str::limit(strip_tags($product->description ?? ''), 145) . ' Tư vấn Zalo/Hotline 083 324 6652.')
@section('og_image', url($product->images->first()->url ?? '/assets/hero-gia-tien.jpg'))

@push('head_meta')
  @php
    $pImg = url($product->images->first()->url ?? '/assets/hero-gia-tien.jpg');
  @endphp
  <script type="application/ld+json">
  {!! json_encode([
      '@context'    => 'https://schema.org',
      '@type'       => 'Product',
      'name'        => $product->code . ' · ' . $product->title,
      'sku'         => $product->code,
      'description' => strip_tags((string) $product->description),
      'image'       => $product->images->pluck('url')->map(fn($u) => url($u))->values()->all(),
      'brand'       => ['@type' => 'Brand', 'name' => 'Khánh Vân Wedding Decor'],
      'category'    => 'Trang trí gia tiên đám cưới',
      'offers'      => [
          '@type'         => 'Offer',
          'priceCurrency' => 'VND',
          'availability'  => 'https://schema.org/InStock',
          'url'           => url()->current(),
      ],
  ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
  document.getElementById('kvShareBtn')?.addEventListener('click', async () => {
  const shareData = {
    title: @json($product->code . ' · ' . $product->title . ' — Khánh Vân Wedding Decor'),
    text: @json('Xem thử mẫu gia tiên ' . $product->code . ' (' . ($product->tone ?? '') . ') của Khánh Vân Phú Yên nè:'),
    url: window.location.href,
  };
  if (navigator.share) {
    try { await navigator.share(shareData); return; } catch {}
  }
  navigator.clipboard?.writeText(window.location.href).catch(() => {});
  const toast = document.getElementById('toast');
  const toastMsg = document.getElementById('toastMsg');
  if (toast && toastMsg) {
    toastMsg.textContent = 'Đã sao chép link mẫu ' + @json($product->code) + ' để gửi Zalo / Messenger cho gia đình!';
    toast.hidden = false;
    setTimeout(() => { toast.hidden = true; }, 3200);
  }
});
</script>
  <script type="application/ld+json">
  {!! json_encode([
      '@context'        => 'https://schema.org',
      '@type'           => 'BreadcrumbList',
      'itemListElement' => [
          ['@type' => 'ListItem', 'position' => 1, 'name' => 'Trang chủ', 'item' => url('/')],
          ['@type' => 'ListItem', 'position' => 2, 'name' => 'Mẫu gia tiên có sẵn', 'item' => route('catalog')],
          ['@type' => 'ListItem', 'position' => 3, 'name' => $product->code . ' · ' . $product->title, 'item' => url()->current()],
      ],
  ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
  document.getElementById('kvShareBtn')?.addEventListener('click', async () => {
  const shareData = {
    title: @json($product->code . ' · ' . $product->title . ' — Khánh Vân Wedding Decor'),
    text: @json('Xem thử mẫu gia tiên ' . $product->code . ' (' . ($product->tone ?? '') . ') của Khánh Vân Phú Yên nè:'),
    url: window.location.href,
  };
  if (navigator.share) {
    try { await navigator.share(shareData); return; } catch {}
  }
  navigator.clipboard?.writeText(window.location.href).catch(() => {});
  const toast = document.getElementById('toast');
  const toastMsg = document.getElementById('toastMsg');
  if (toast && toastMsg) {
    toastMsg.textContent = 'Đã sao chép link mẫu ' + @json($product->code) + ' để gửi Zalo / Messenger cho gia đình!';
    toast.hidden = false;
    setTimeout(() => { toast.hidden = true; }, 3200);
  }
});
</script>
@endpush

@section('content')
  @php
    $phone = $settings['phone'] ?? '083 324 6652';
    $phoneClean = preg_replace('/\s+/', '', $phone);
    $messenger = $settings['messenger_url'] ?? 'https://m.me/100036867772629';
    $images = $product->images->pluck('url')->values();
  @endphp

  <section class="detail-section">
    <div class="container">
      <nav class="detail-breadcrumb">
        <a href="{{ route('home') }}">Trang chủ</a><span>/</span>
        <a href="{{ route('catalog') }}">Mẫu có sẵn</a><span>/</span>
        <strong>{{ $product->code }} · {{ $product->title }}</strong>
      </nav>

      <div class="detail-shell">
        <div class="detail-gallery">
          <div class="detail-main-frame">
            <img id="kvDetailMain" src="{{ $images->first() ?? '/assets/kv-real-1.jpg' }}" alt="{{ $product->title }}" />
            <span class="product-code">Mã {{ $product->code }}</span>
          </div>
          <div class="detail-thumbs" id="kvDetailThumbs">
            @foreach($images as $i => $url)
              <button type="button" class="detail-thumb {{ $i === 0 ? 'active' : '' }}" data-src="{{ $url }}" data-idx="{{ $i }}">
                <img src="{{ $url }}" alt="{{ $product->title }} - ảnh {{ $i + 1 }}" />
              </button>
            @endforeach
          </div>
        </div>

        <div class="detail-info">
          <span class="section-tag">{{ $product->tone }}</span>
          <h1 class="detail-title">{{ $product->title }}</h1>
          <div style="display:inline-flex;align-items:center;gap:8px;padding:8px 16px;border-radius:12px;background:var(--blush-50);border:1px solid rgba(203,79,121,.24);margin:6px 0 12px">
            <span style="font-size:.8rem;color:var(--ink-muted);font-weight:500">Giá tham khảo:</span>
            <strong class="detail-price" style="margin:0;font-size:1.18rem;color:var(--rose-800);font-variant-numeric:lining-nums tabular-nums">{{ $product->price_text ?: 'Tư vấn theo kích thước' }}</strong>
          </div>
          <p class="detail-desc">{{ $product->description }}</p>

          <div class="detail-spec-grid">
            @foreach(($product->specs ?? []) as $s)
              <div class="spec-tile">
                <small>{{ $s['label'] ?? '' }}</small>
                <strong>{{ $s['value'] ?? '' }}</strong>
              </div>
            @endforeach
          </div>

          <div class="detail-includes-box">
            <h2>{{ $settings['detail_includes_heading'] ?? 'Các hạng mục & sản phẩm đi kèm' }}</h2>
            <ul class="detail-includes">
              @foreach(($product->includes ?? []) as $inc)
                <li>{{ $inc }}</li>
              @endforeach
            </ul>
          </div>

          <div class="detail-actions">
            <button type="button" class="btn-rose" id="kvOrderBtn">{{ $settings['detail_order_btn'] ?? 'Đặt mẫu · Nhắn Messenger' }}</button>
            <a href="https://zalo.me/{{ $phoneClean }}" target="_blank" rel="noopener noreferrer" class="btn-soft">Nhắn Zalo {{ $phone }}</a>
            <button type="button" class="btn-soft" data-kv-ai="{{ 'Tư vấn giúp mình mẫu ' . $product->code . ' - ' . $product->title }}">✨ Hỏi AI mẫu này</button>
            <button type="button" class="btn-soft" id="kvShareBtn">Gửi cho gia đình ↗</button>
          </div>
        </div>
      </div>

      <div class="related-block">
        <div class="stage-top">
          <span class="section-tag">{{ $settings['detail_related_tag'] ?? 'Gợi ý thêm' }}</span>
          <h2 class="section-heading">{{ $settings['detail_related_title'] ?? 'Các mẫu gia tiên khác' }}</h2>
        </div>
        <div class="product-grid">
          @foreach($related as $rp)
            <article class="product-card">
              <div class="product-media">
                <a href="{{ route('product.show', $rp->code) }}">
                  <img src="{{ $rp->images->first()->url ?? '/assets/kv-real-1.jpg' }}" alt="{{ $rp->title }}" loading="lazy" />
                </a>
                <span class="product-code">Mã {{ $rp->code }}</span>
              </div>
              <div class="product-body">
                <small>{{ $rp->tone }}</small>
                <h2>{{ $rp->title }}</h2>
                <div style="display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:10px;background:var(--blush-50);border:1px solid rgba(203,79,121,.22);color:var(--rose-800);font-size:.9rem;font-weight:700;font-variant-numeric:lining-nums tabular-nums;margin:4px 0 10px">
                  <span style="font-size:.72rem;font-weight:500;color:var(--ink-muted)">Giá:</span>
                  <span>{{ $rp->price_text ?: 'Tư vấn theo kích thước' }}</span>
                </div>
                <p>{{ $rp->description }}</p>
                <div class="product-actions">
                  <a href="{{ route('product.show', $rp->code) }}" class="btn-rose btn-sm">Xem chi tiết</a>
                </div>
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce ?? '' }}">
const detailImgs = @json($images);
let activeIdx = 0;
const mainEl = document.getElementById('kvDetailMain');
document.querySelectorAll('#kvDetailThumbs .detail-thumb').forEach((btn) => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('#kvDetailThumbs .detail-thumb').forEach((b) => b.classList.remove('active'));
    btn.classList.add('active');
    activeIdx = Number(btn.dataset.idx);
    mainEl.src = btn.dataset.src;
  });
});
mainEl?.addEventListener('click', () => {
  if (typeof openGalleryLightbox === 'function') {
    openGalleryLightbox(detailImgs.map((src, i) => ({ src, caption: `{{ $product->code }} · {{ $product->title }} (${i + 1}/${detailImgs.length})` })), activeIdx);
  }
});
document.getElementById('kvOrderBtn')?.addEventListener('click', () => {
  navigator.clipboard?.writeText(`Chào Khánh Vân Wedding Decor, mình muốn đặt tư vấn mẫu {{ $product->code }} - {{ $product->title }} ({{ $product->tone }}).`).catch(() => {});
  const toast = document.getElementById('toast');
  const toastMsg = document.getElementById('toastMsg');
  let left = 5;
  const tick = () => {
    toastMsg.textContent = `Đã sao chép mẫu {{ $product->code }}! Dán vào tin nhắn Fanpage — mở Messenger sau ${left}s...`;
    toast.hidden = false;
  };
  tick();
  const t = setInterval(() => {
    left--;
    if (left <= 0) {
      clearInterval(t);
      window.location.href = @json($messenger);
    } else tick();
  }, 1000);
});
document.getElementById('kvShareBtn')?.addEventListener('click', async () => {
  const shareData = {
    title: @json($product->code . ' · ' . $product->title . ' — Khánh Vân Wedding Decor'),
    text: @json('Xem thử mẫu gia tiên ' . $product->code . ' (' . ($product->tone ?? '') . ') của Khánh Vân Phú Yên nè:'),
    url: window.location.href,
  };
  if (navigator.share) {
    try { await navigator.share(shareData); return; } catch {}
  }
  navigator.clipboard?.writeText(window.location.href).catch(() => {});
  const toast = document.getElementById('toast');
  const toastMsg = document.getElementById('toastMsg');
  if (toast && toastMsg) {
    toastMsg.textContent = 'Đã sao chép link mẫu ' + @json($product->code) + ' để gửi Zalo / Messenger cho gia đình!';
    toast.hidden = false;
    setTimeout(() => { toast.hidden = true; }, 3200);
  }
});
</script>
@endpush
