@php use App\Support\PublicLanguage; @endphp
@if($featuredProducts->isNotEmpty())
  <section class="wrap featured-products" id="featured-products" aria-labelledby="featured-products-title">
    <header class="section-head section-head--aligned">
      <p class="eyebrow" id="featured-products-title">{{ PublicLanguage::text('محصولات آلوین', 'ALWIN products') }}</p>
      <h2>{{ PublicLanguage::text('بازشوی مدل‌های منتخب را ببینید', 'See how our featured models open') }}</h2>
      <a class="button action-pill action-pill--light" href="{{ route('products') }}">
        @include('partials.button-roll-label', ['label' => PublicLanguage::text('همه محصولات', 'All products')])
        <span aria-hidden="true">{{ PublicLanguage::text('←', '→') }}</span>
      </a>
    </header>
    <div class="featured-products__grid">
      @foreach($featuredProducts as $product)
        @php
          $title = PublicLanguage::english()
            ? PublicLanguage::productName($product->name, (string) $product->product_type, $product->folder_number)
            : $product->name;
          $previewId = 'featured-product-'.$product->id;
        @endphp
        <article class="featured-product" aria-labelledby="{{ $previewId }}-title">
          <div class="featured-product__media" id="{{ $previewId }}-preview">
            <img class="featured-product__closed" src="{{ $product->imageClose->publicUrl() }}" alt="{{ $title }}" width="800" height="600" loading="lazy" decoding="async">
            <img class="featured-product__open" src="{{ $product->imageOpen->publicUrl() }}" alt="" aria-hidden="true" width="800" height="600" loading="lazy" decoding="async">
            <button type="button" class="featured-product__toggle" data-product-preview-toggle aria-pressed="false" aria-controls="{{ $previewId }}-preview" hidden>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 5h16v14H4zM12 5v14m-8-7h16"/>
              </svg>
              <span>{{ PublicLanguage::text('نمای باز', 'Open view') }}</span>
            </button>
          </div>
          <div class="featured-product__body">
            <h3 id="{{ $previewId }}-title">{{ $title }}</h3>
            <a class="featured-product__link" href="{{ route('products', ['q' => $product->name]) }}#product-catalog" aria-label="{{ PublicLanguage::text('مشاهده محصول', 'View product') }} · {{ $title }}">
              <span aria-hidden="true">{{ PublicLanguage::text('←', '→') }}</span>
            </a>
          </div>
        </article>
      @endforeach
    </div>
  </section>
@endif
