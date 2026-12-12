@php use App\Support\PublicLanguage; @endphp
@php
    use App\Support\Site;
    $pageCopy = [
        'tab_all' => PublicLanguage::english() ? 'All products' : ($blocks['tab_all'] ?? 'همه محصولات'),
        'load_more' => PublicLanguage::english() ? 'Show more products' : ($blocks['load_more'] ?? 'نمایش محصولات بیشتر'),
        'load_less' => PublicLanguage::english() ? 'Show fewer products' : ($blocks['load_less'] ?? 'نمایش محصولات کمتر'),
        'count_template' => PublicLanguage::english() ? 'Showing {shown} of {total} products' : ($blocks['count_template'] ?? 'نمایش {shown} از {total} محصول'),
        'load_error' => PublicLanguage::english() ? 'Products could not be loaded.' : ($blocks['load_error'] ?? 'بارگذاری محصولات با خطا مواجه شد.'),
    ];
@endphp
<x-layouts.app :page="$page" cms-page="services" body-class="body-wrapper body-digital-agency body-products">
  <x-slot:styles>
    <link rel="stylesheet" href="{{ asset('assets/css/products.css') }}?v=1.4">
  </x-slot:styles>
  <x-slot:scripts>
    <script src="{{ asset('assets/js/products.js') }}?v=2.8" defer></script>
  </x-slot:scripts>
  <script type="application/json" id="alwin-catalog-data">@json($catalog)</script>
  <script type="application/json" id="alwin-page-copy">{!! json_encode($pageCopy, JSON_UNESCAPED_UNICODE) !!}</script>

  <section class="interior-hero interior-hero--catalog" aria-labelledby="interior-title">
    <img class="interior-hero__image" src="{{ asset('assets/homepage/lift-slide.webp') }}" alt="" width="1280" height="850" fetchpriority="high">
    <div class="interior-hero__body products-hero-inner">
      <div class="section-header">
        <div class="section-title-wrapper">
          <div class="title-wrapper">
            <h1 id="interior-title" class="section-title" data-cms="hero_title">{{ PublicLanguage::english() ? 'ALWIN products' : ($blocks['hero_title'] ?? 'محصولات آلوین') }}</h1>
          </div>
        </div>
        <div class="text-wrapper">
          <p class="text" data-cms="hero_lead">{{ PublicLanguage::english() ? 'Browse double-glazed uPVC doors, windows, and screens.' : ($blocks['hero_lead'] ?? 'تمام مدل‌های پنجره و درب دوجداره UPVC و توری‌های پنجره را در یک‌جا ببینید.') }}</p>
        </div>
      </div>
      <a class="interior-action" href="#product-catalog">{{ PublicLanguage::text('مشاهدهٔ کاتالوگ', 'View catalogue') }} <span aria-hidden="true">↓</span></a>
      <div class="products-hero-meta">
        <div class="products-hero-stat">
          <span class="num">{{ PublicLanguage::english() ? $productCount : Site::fa($productCount) }}</span>
          <span class="lbl" data-cms="stat_products_label">{{ PublicLanguage::english() ? 'Products' : ($blocks['stat_products_label'] ?? 'محصول') }}</span>
        </div>
        <div class="products-hero-stat">
          <span class="num" data-cms="stat_1_number">{{ PublicLanguage::digits($blocks['stat_1_number'] ?? '۱۵+') }}</span>
          <span class="lbl" data-cms="stat_1_label">{{ (PublicLanguage::english() ? 'Years of manufacturing' : ($blocks['stat_1_label'] ?? 'سال تجربه تولید')) }}</span>
        </div>
        <div class="products-hero-stat">
          <span class="num" data-cms="stat_2_number">{{ PublicLanguage::digits($blocks['stat_2_number'] ?? '۵۰۰+') }}</span>
          <span class="lbl" data-cms="stat_2_label">{{ (PublicLanguage::english() ? 'Installations' : ($blocks['stat_2_label'] ?? 'پروژه نصب‌شده')) }}</span>
        </div>
      </div>
    </div>
  </section>

  <section class="products-filter-area" id="product-catalog" aria-label="{{ PublicLanguage::text('فیلتر محصولات', 'Product filters') }}">
    <div class="container large">
      <div class="products-filter fade-anim">
        <div class="products-tabs" id="productsTabs" role="tablist" aria-label="{{ PublicLanguage::text('نوع محصول', 'Product type') }}"></div>
        <div class="products-search">
          <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
          <input type="search" id="productsSearch" value="{{ is_string(request()->query('q')) ? \Illuminate\Support\Str::limit(request()->query('q'), 80, '') : '' }}" placeholder="{{ PublicLanguage::english() ? 'Search the catalogue…' : ($blocks['search_placeholder'] ?? 'جستجو در مدل‌ها، مثلاً «کشویی» و ...') }}" autocomplete="off">
        </div>
      </div>
      <div class="products-chips" id="productsChips" role="tablist" aria-label="{{ PublicLanguage::text('دسته محصول', 'Product category') }}"></div>
    </div>
  </section>

  <section class="products-grid-area">
    <div class="container large">
      <div class="products-grid-area-inner section-spacing-bottom">
        <div class="products-grid-header">
          <p class="products-result-count" id="productsCount"></p>
        </div>
        <div class="products-grid" id="productsGrid"></div>
        <p class="products-empty" id="productsEmpty" hidden>{{ (PublicLanguage::english() ? 'No products match your search.' : ($blocks['empty_text'] ?? 'موردی با این مشخصات پیدا نشد. جستجوی دیگری را امتحان کنید یا فیلترها را پاک کنید.')) }}</p>
        <div class="products-loadmore-wrap" id="productsLoadMoreWrap" hidden>
          <button type="button" class="rr-btn btn-border hover-bg-theme" id="productsLoadMore">
            <span class="btn-wrap">
              <span class="text-one">{{ PublicLanguage::english() ? 'Show more products' : ($blocks['load_more'] ?? 'نمایش محصولات بیشتر') }}</span>
              <span class="text-two">{{ PublicLanguage::english() ? 'Show more products' : ($blocks['load_more'] ?? 'نمایش محصولات بیشتر') }}</span>
            </span>
          </button>
        </div>
      </div>
    </div>
  </section>

  <section class="trust-badges-area">
    <div class="container large">
      <div class="trust-badges-area-inner section-spacing">
        <div class="section-header fade-anim">
          <div class="section-title-wrapper">
            <div class="title-wrapper">
              <h2 class="section-title" data-cms="trust_title">{{ PublicLanguage::english() ? 'Why ALWIN?' : ($blocks['trust_title'] ?? 'چرا آلوین؟') }}</h2>
            </div>
          </div>
        </div>
        <div class="trust-badges-wrapper fade-anim">
          <div class="trust-badge">
            <span class="icon"><i class="fa-solid fa-award"></i></span>
            <h3 data-cms="trust_1_title">{{ (PublicLanguage::english() ? 'Established profile brands' : ($blocks['trust_1_title'] ?? 'پروفیل معتبر اروپایی')) }}</h3>
            <p data-cms="trust_1_text">{{ (PublicLanguage::english() ? 'We use profiles from ویستابست, وین‌تک, پلاس پن and وین پلاس that meet European standards.' : ($blocks['trust_1_text'] ?? 'تولید با پروفیل‌های ویستابست، وینتک، پلاس پن و وین پلاس با استاندارد اروپایی.')) }}</p>
          </div>
          <div class="trust-badge">
            <span class="icon"><i class="fa-solid fa-gears"></i></span>
            <h3 data-cms="trust_2_title">{{ (PublicLanguage::english() ? 'German and Turkish hardware' : ($blocks['trust_2_title'] ?? 'یراق‌آلات آلمانی و ترک')) }}</h3>
            <p data-cms="trust_2_text">{{ (PublicLanguage::english() ? 'Choose hardware to suit your project and budget.' : ($blocks['trust_2_text'] ?? 'امکان انتخاب یراق‌آلات آلمانی یا ترک متناسب با بودجه و نیاز شما.')) }}</p>
          </div>
          <div class="trust-badge">
            <span class="icon"><i class="fa-solid fa-shield-halved"></i></span>
            <h3 data-cms="trust_3_title">{{ PublicLanguage::english() ? 'Warranty and after-sales support' : ($blocks['trust_3_title'] ?? 'گارانتی و خدمات پس از فروش') }}</h3>
            <p data-cms="trust_3_text">{{ (PublicLanguage::english() ? 'Product warranty and after-sales service are available nationwide.' : ($blocks['trust_3_text'] ?? 'پشتیبانی، گارانتی معتبر محصول و خدمات تعمیر و نگهداری در سراسر کشور.')) }}</p>
          </div>
          <div class="trust-badge">
            <span class="icon"><i class="fa-solid fa-user-check"></i></span>
            <h3 data-cms="trust_4_title">{{ (PublicLanguage::english() ? 'Free consultation and site visit' : ($blocks['trust_4_title'] ?? 'بازدید و مشاوره رایگان')) }}</h3>
            <p data-cms="trust_4_text">{{ (PublicLanguage::english() ? 'Our team visits the site and measures the opening before you order, free of charge.' : ($blocks['trust_4_text'] ?? 'کارشناسان ما پیش از سفارش، رایگان بازدید و ابعاد دقیق را اندازه‌گیری می‌کنند.')) }}</p>
          </div>
        </div>
      </div>
    </div>
  </section>
</x-layouts.app>
