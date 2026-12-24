@extends('layouts.site')

@section('title', 'Mẫu Gia Tiên Hiện Có Phú Yên — Gia Tiên Khánh Vân Tây Hòa')
@section('description', 'Xem ngay các mẫu trang trí gia tiên cưới hỏi đẹp nhất tại Tây Hòa, Tuy Hòa, Phú Yên kèm bảng giá tham khảo chi tiết từ 5.500.000đ. Tư vấn phối màu theo áo dài cô dâu.')

@push('head_meta')
  <script type="application/ld+json">
  {!! json_encode([
      '@' . 'context' => 'https://schema.org',
      '@type'       => 'CollectionPage',
      'name'        => 'Mẫu Gia Tiên Hiện Có — Khánh Vân Wedding Decor Phú Yên',
      'description' => 'Bộ sưu tập mẫu trang trí gia tiên cưới hỏi đẹp kèm báo giá minh bạch tại Phú Yên.',
      'url'         => route('catalog'),
      'mainEntity'  => [
          '@type'           => 'ItemList',
          'numberOfItems'   => $products->count(),
          'itemListElement' => $products->values()->map(fn ($p, $idx) => [
              '@type'    => 'ListItem',
              'position' => $idx + 1,
              'name'     => $p->code . ' · ' . $p->title . ($p->price_text ? ' (' . $p->price_text . ')' : ''),
              'url'      => route('product.show', $p->code),
          ])->all(),
      ],
  ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
  </script>
@endpush

@section('content')
  <section class="catalog-hero">
    <div class="container">
      <span class="section-tag">{{ $settings['catalog_tag'] ?? 'Danh mục sản phẩm' }} · {{ $settings['address'] ?? 'Tây Hòa, Phú Yên' }}</span>
      <h1 class="section-heading">{{ $settings['catalog_title'] ?? 'Các mẫu gia tiên' }} <em>{{ $settings['catalog_title_em'] ?? 'hiện có' }}</em></h1>
      <p class="catalog-lead">{{ $settings['catalog_lead'] ?? 'Tìm kiếm nhanh hoặc chọn mẫu gia tiên sẵn có bên dưới — bấm xem chi tiết đầy đủ ảnh, bàn ghế, cổng cưới & phụ kiện.' }}</p>

      <form method="GET" action="{{ route('catalog') }}" class="catalog-search-wrap">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5" stroke-linecap="round"/></svg>
        <input type="search" id="catalogSearchInput" name="q" value="{{ request('q') }}" placeholder="Tìm mẫu, màu sắc, mã KV-01..." />
      </form>

      <div style="margin:12px 0 4px;display:flex;justify-content:center">
        <button type="button" class="btn-rose" data-kv-ai="" data-kv-ai-input="catalogSearchInput" style="border:none;cursor:pointer;font-family:inherit;display:inline-flex;align-items:center;gap:7px;padding:10px 22px;font-size:.86rem">
          <span aria-hidden="true">✨</span>
          <span>Tra cứu nhanh bằng AI</span>
        </button>
      </div>

      @php
        $kwList = array_values(array_filter(array_map('trim', explode(',', $settings['catalog_quick_keywords'] ?? 'Hồng,Đỏ,Cánh hạc,Kem,Hoàng Gia'))));
      @endphp
      <div class="quick-keywords">
        @foreach($kwList as $kw)
          <a href="{{ route('catalog', ['q' => $kw]) }}">{{ $kw }}</a>
        @endforeach
      </div>

      <div class="album-filters" role="tablist">
        @php
          $curTone = request('tone', 'all');
          $toneFilters = [
            'all'     => 'Tất cả',
            'crimson' => 'Đỏ Nhung',
            'pink'    => 'Hồng Trắng',
            'cream'   => 'Kem / Trắng',
            'green'   => 'Xanh Olive / Lá',
            'blue'    => 'Xanh Dương',
            'gold'    => 'Vàng Đồng / Champagne',
            'purple'  => 'Tím Pastel',
            'orange'  => 'Cam Đào / Đất',
            'beige'   => 'Be / Nâu Tây',
            'silver'  => 'Bạc / Trắng Bạc',
            'custom'  => 'Thiết kế riêng',
          ];
        @endphp
        @foreach($toneFilters as $k => $lbl)
          <a href="{{ route('catalog', ['tone' => $k, 'q' => request('q')]) }}" class="catalog-filter {{ $curTone === $k ? 'active' : '' }}">{{ $lbl }}</a>
        @endforeach
      </div>
    </div>
  </section>

  <section class="catalog-section">
    <div class="container">
      <div class="product-grid">
        @forelse($products as $p)
          <article class="product-card">
            <div class="product-media">
              <a href="{{ route('product.show', $p->code) }}">
                <img src="{{ $p->images->first()->url ?? '/assets/kv-real-1.jpg' }}" alt="{{ $p->title }}" loading="lazy" />
              </a>
              <span class="product-code">Mã {{ $p->code }}</span>
              <span style="position:absolute;top:14px;right:14px;padding:5px 12px;border-radius:999px;background:rgba(156,48,87,.92);color:#fff;font-size:.74rem;font-weight:700;font-variant-numeric:lining-nums tabular-nums;box-shadow:0 6px 16px rgba(72,22,42,.22);max-width:58%;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $p->price_text ?: 'Tư vấn theo kích thước' }}</span>
            </div>
            <div class="product-body">
              <small>{{ $p->tone }}</small>
              <h2>{{ $p->title }}</h2>
              <div style="display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:10px;background:var(--blush-50);border:1px solid rgba(203,79,121,.22);color:var(--rose-800);font-size:.92rem;font-weight:700;font-variant-numeric:lining-nums tabular-nums;margin:4px 0 10px">
                <span style="font-size:.72rem;font-weight:500;color:var(--ink-muted)">Giá:</span>
                <span>{{ $p->price_text ?: 'Tư vấn theo kích thước' }}</span>
              </div>
              <p>{{ $p->description }}</p>
              <div class="product-actions">
                <a href="{{ route('product.show', $p->code) }}" class="btn-rose btn-sm">Xem chi tiết</a>
                <a href="tel:{{ preg_replace('/\s+/', '', $settings['phone'] ?? '0833246652') }}" class="btn-soft btn-sm">Gọi tư vấn</a>
              </div>
            </div>
          </article>
        @empty
          <div class="catalog-empty" style="grid-column:1/-1">
            <p>Không tìm thấy mẫu phù hợp.</p>
            <a href="{{ route('catalog') }}" class="btn-soft btn-sm">Hiện tất cả mẫu</a>
          </div>
        @endforelse
      </div>
    </div>
  </section>
@endsection
