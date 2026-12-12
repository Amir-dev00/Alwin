@php use App\Support\PublicLanguage; @endphp
<x-layouts.app :page="$page" cms-page="articles" body-class="body-wrapper body-digital-agency">
  <x-slot:styles>
    <link rel="stylesheet" href="{{ asset('assets/css/articles.css') }}?v=1.7">
  </x-slot:styles>

  <section class="interior-hero interior-hero--journal" aria-labelledby="interior-title">
    <img class="interior-hero__image" src="{{ asset('assets/homepage/curtain-wall.webp') }}" alt="" width="1280" height="850" fetchpriority="high">
    <div class="interior-hero__body interior-hero__journal">
      <nav class="articles-breadcrumb" aria-label="{{ PublicLanguage::text('مسیر صفحه', 'Breadcrumb') }}">
        <a href="{{ route('home') }}">{{ PublicLanguage::english() ? 'Home' : ($blocks['crumb_home'] ?? 'خانه') }}</a>
        <span aria-hidden="true">/</span>
        <span>{{ PublicLanguage::english() ? 'Articles' : ($blocks['crumb_current'] ?? 'مقالات') }}</span>
      </nav>
      <div class="page-title-wrapper">
        <h1 id="interior-title" class="section-title" data-cms="hero_title">{{ PublicLanguage::english() ? 'ALWIN articles' : ($blocks['hero_title'] ?? 'مقالات آلوین') }}</h1>
        <p class="articles-hero__lead" data-cms="hero_lead">{{ PublicLanguage::english() ? 'Practical guides to double-glazed uPVC windows.' : ($blocks['hero_lead'] ?? 'راهنماها و نکات تخصصی درباره پنجره دوجداره UPVC') }}</p>
      </div>
    </div>
  </section>

  <section class="articles-listing section-spacing-bottom">
    <div class="container large">
      <div class="articles-grid" data-total="{{ $articles->count() }}">
        @forelse($articles as $article)
          @php $translated = PublicLanguage::english() ? PublicLanguage::article($article->id) : null; @endphp
          <article @class(['article-card', 'article-card--feature' => $loop->first && $article->coverUrl()]) @if($loop->iteration > 9) hidden data-extra @endif>
            <a class="article-card__link" href="{{ route('articles.show', $article) }}">
              @if($article->coverUrl())
                <div class="article-card__thumb">
                  <img src="{{ $article->coverUrl() }}" alt="{{ $translated[0] ?? ($article->cover_alt ?: $article->title) }}" width="640" height="360" loading="{{ $loop->first ? 'eager' : 'lazy' }}" decoding="async">
                </div>
              @endif
              <div class="article-card__body">
                <span class="article-card__category">{{ PublicLanguage::english() ? 'Articles' : ($blocks['card_category'] ?? 'مقالات') }}</span>
                <h2 class="article-card__title">{{ $translated[0] ?? $article->title }}</h2>
                <p class="article-card__excerpt">{{ $translated[1] ?? $article->excerpt }}</p>
                @if($article->published_at)
                  <time class="article-card__date" datetime="{{ $article->published_at->toIso8601String() }}">{{ PublicLanguage::english() ? $article->published_at->locale('en')->translatedFormat('j F Y') : $article->publishedLabel() }}</time>
                @endif
              </div>
            </a>
          </article>
        @empty
          <p>{{ (PublicLanguage::english() ? 'No articles have been published.' : ($blocks['empty_text'] ?? 'مقاله‌ای منتشر نشده است.')) }}</p>
        @endforelse
      </div>
      @if($articles->count() > 9)
        <div class="articles-more" data-articles-more-wrap>
          <button type="button" class="rr-btn hover-bg-theme" data-articles-more>
            <span class="btn-wrap">
              <span class="text-one">{{ (PublicLanguage::english() ? 'Show more articles' : ($blocks['load_more'] ?? 'نمایش مقالات بیشتر')) }}</span>
              <span class="text-two">{{ (PublicLanguage::english() ? 'Show more articles' : ($blocks['load_more'] ?? 'نمایش مقالات بیشتر')) }}</span>
            </span>
          </button>
        </div>
        <div class="articles-more" hidden data-articles-less-wrap>
          <button type="button" class="rr-btn hover-bg-theme" data-articles-less>
            <span class="btn-wrap">
              <span class="text-one">{{ (PublicLanguage::english() ? 'Show fewer articles' : ($blocks['load_less'] ?? 'نمایش مقالات کمتر')) }}</span>
              <span class="text-two">{{ (PublicLanguage::english() ? 'Show fewer articles' : ($blocks['load_less'] ?? 'نمایش مقالات کمتر')) }}</span>
            </span>
          </button>
        </div>
        <script>
          (function () {
            var extra = document.querySelectorAll('.articles-grid .article-card[data-extra]');
            var moreWrap = document.querySelector('[data-articles-more-wrap]');
            var lessWrap = document.querySelector('[data-articles-less-wrap]');
            var listing = document.querySelector('.articles-listing');
            document.querySelector('[data-articles-more]')?.addEventListener('click', function () {
              extra.forEach(function (card) { card.hidden = false; });
              if (moreWrap) moreWrap.hidden = true;
              if (lessWrap) lessWrap.hidden = false;
            });
            document.querySelector('[data-articles-less]')?.addEventListener('click', function () {
              extra.forEach(function (card) { card.hidden = true; });
              if (moreWrap) moreWrap.hidden = false;
              if (lessWrap) lessWrap.hidden = true;
              listing?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
          })();
        </script>
      @endif
    </div>
  </section>
</x-layouts.app>
