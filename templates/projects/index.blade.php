@php use App\Support\PublicLanguage; @endphp
@php
    use App\Support\Site;
    $pageCopy = [
        'filter_all' => (PublicLanguage::english() ? 'All' : ($blocks['filter_all'] ?? 'همه')),
        'filter_upvc' => (PublicLanguage::english() ? 'uPVC windows' : ($blocks['filter_upvc'] ?? 'پنجره UPVC')),
        'filter_curtain' => (PublicLanguage::english() ? 'Curtain walls' : ($blocks['filter_curtain'] ?? 'نمای کرتین وال')),
        'filter_balcony' => (PublicLanguage::english() ? 'Balcony glazing' : ($blocks['filter_balcony'] ?? 'جام بالکن')),
        'filter_glass' => (PublicLanguage::english() ? 'Double glazing' : ($blocks['filter_glass'] ?? 'شیشه دوجداره')),
        'load_more' => (PublicLanguage::english() ? 'Show more projects' : ($blocks['load_more'] ?? 'نمایش پروژه‌های بیشتر')),
        'load_less' => (PublicLanguage::english() ? 'Show fewer projects' : ($blocks['load_less'] ?? 'نمایش پروژه‌های کمتر')),
        'count_template' => (PublicLanguage::english() ? 'Showing {shown} of {total} projects' : ($blocks['count_template'] ?? 'نمایش {shown} از {total} پروژه')),
        'load_error' => (PublicLanguage::english() ? 'Projects could not be loaded.' : ($blocks['load_error'] ?? 'بارگذاری پروژه‌ها با خطا مواجه شد.')),
    ];
@endphp
<x-layouts.app :page="$page" cms-page="portfolio" body-class="body-wrapper body-digital-agency body-portfolio">
  <x-slot:styles>
    <link rel="stylesheet" href="{{ asset('assets/css/portfolio.css') }}?v=1.3">
  </x-slot:styles>
  <x-slot:scripts>
    <script src="{{ asset('assets/js/portfolio.js') }}?v=2.3" defer></script>
  </x-slot:scripts>
  <script type="application/json" id="alwin-catalog-data">@json($catalog)</script>
  <script type="application/json" id="alwin-page-copy">{!! json_encode($pageCopy, JSON_UNESCAPED_UNICODE) !!}</script>

  <section class="interior-hero interior-hero--portfolio" aria-labelledby="interior-title">
    <img class="interior-hero__image" src="{{ asset('assets/Images/Projects/1.webp') }}" alt="" width="1280" height="850" fetchpriority="high">
    <div class="interior-hero__body portfolio-hero-inner">
      <div class="section-header">
        <div class="section-title-wrapper">
          <div class="title-wrapper">
            <h1 id="interior-title" class="section-title portfolio-hero-title" data-cms="hero_title">{{ PublicLanguage::english() ? 'ALWIN installations' : ($blocks['hero_title'] ?? 'پروژه‌های اجرایی آلوین') }}</h1>
          </div>
        </div>
        <div class="text-wrapper">
          <p class="text" data-cms="hero_lead">{{ PublicLanguage::english() ? 'Explore our uPVC doors and windows, curtain walls, balcony glazing, and double-glazing installations.' : ($blocks['hero_lead'] ?? 'نمونه‌ای از پروژه‌های نصب پنجره و درب UPVC، نمای کرتین وال، جام بالکن و شیشه دوجداره.') }}</p>
        </div>
      </div>
      <a class="interior-action" href="#project-collection">{{ PublicLanguage::text('مشاهده پروژه‌ها', 'View projects') }} <span aria-hidden="true">↓</span></a>
      <div class="portfolio-hero-meta">
        <div class="portfolio-hero-stat"><span class="num" data-cms="stat_1_number">{{ PublicLanguage::digits($blocks['stat_1_number'] ?? '+۵۰۰') }}</span><span class="lbl" data-cms="stat_1_label">{{ (PublicLanguage::english() ? 'Completed projects' : ($blocks['stat_1_label'] ?? 'پروژه موفق')) }}</span></div>
        <div class="portfolio-hero-stat"><span class="num" data-cms="stat_2_number">{{ PublicLanguage::digits($blocks['stat_2_number'] ?? '+۱۵') }}</span><span class="lbl" data-cms="stat_2_label">{{ (PublicLanguage::english() ? 'Years of experience' : ($blocks['stat_2_label'] ?? 'سال تجربه')) }}</span></div>
        <div class="portfolio-hero-stat"><span class="num">{{ PublicLanguage::english() ? $projectCount : Site::fa($projectCount) }}</span><span class="lbl" data-cms="stat_3_label">{{ (PublicLanguage::english() ? 'Selected installations' : ($blocks['stat_3_label'] ?? 'نمونه‌کار برگزیده')) }}</span></div>
      </div>
    </div>
  </section>

  <section class="portfolio-filter-area" id="project-collection" aria-label="{{ PublicLanguage::text('فیلتر پروژه‌ها', 'Project filters') }}">
    <div class="container large">
      <div class="portfolio-filters fade-anim" id="portfolioFilters" role="tablist" aria-label="{{ PublicLanguage::text('فیلتر دسته‌بندی پروژه‌ها', 'Project categories') }}"></div>
    </div>
  </section>

  <section class="portfolio-grid-area">
    <div class="container large">
      <div class="portfolio-grid-area-inner section-spacing-bottom">
        <div class="portfolio-grid-header">
          <p class="portfolio-result-count" id="portfolioCount"></p>
        </div>
        <div class="portfolio-grid" id="portfolioGrid"></div>
        <p class="portfolio-empty" id="portfolioEmpty" hidden>{{ (PublicLanguage::english() ? 'There are no projects in this category.' : ($blocks['empty_text'] ?? 'پروژه‌ای در این دسته یافت نشد. دسته دیگری را انتخاب کنید.')) }}</p>
        <div class="portfolio-loadmore-wrap" id="portfolioLoadMoreWrap" hidden>
          <button type="button" class="rr-btn btn-border hover-bg-theme" id="portfolioLoadMore">
            <span class="btn-wrap">
              <span class="text-one">{{ (PublicLanguage::english() ? 'Show more projects' : ($blocks['load_more'] ?? 'نمایش پروژه‌های بیشتر')) }}</span>
              <span class="text-two">{{ (PublicLanguage::english() ? 'Show more projects' : ($blocks['load_more'] ?? 'نمایش پروژه‌های بیشتر')) }}</span>
            </span>
          </button>
        </div>
      </div>
    </div>
  </section>
</x-layouts.app>
