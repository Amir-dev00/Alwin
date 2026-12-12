@php use App\Support\PublicLanguage; @endphp
@php
    $translated = PublicLanguage::english() ? PublicLanguage::article($article->id) : null;
    $jsonLd = json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $translated[0] ?? $article->title,
        'description' => $translated[1] ?? $article->excerpt,
        'datePublished' => optional($article->published_at)?->toIso8601String(),
        'dateModified' => optional($article->updated_at)?->toIso8601String(),
        'author' => ['@type' => 'Organization', 'name' => $article->author ?: 'آلوین'],
        'mainEntityOfPage' => route('articles.show', $article),
        'image' => $article->coverUrl() ? url($article->coverUrl()) : null,
        'publisher' => ['@type' => 'Organization', 'name' => 'آلوین پنجره', 'url' => url('/')],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
@endphp
<x-layouts.app
  :title="$translated[0] ?? ($article->seo_title ?: $article->title)"
  :description="$translated[1] ?? ($article->seo_description ?: $article->excerpt)"
  :json-ld="$jsonLd"
  :page="$page ?? null"
  cms-page="articles"
  body-class="body-wrapper body-page-inner body-digital-agency"
>
  <x-slot:styles>
    <link rel="stylesheet" href="{{ asset('assets/css/articles.css') }}?v=1.5">
  </x-slot:styles>

  <section class="article-detail section-spacing-top">
    <div class="container">
      <nav class="articles-breadcrumb" aria-label="{{ PublicLanguage::text('مسیر صفحه', 'Breadcrumb') }}">
        <a href="{{ route('home') }}">{{ PublicLanguage::english() ? 'Home' : ($blocks['crumb_home'] ?? 'خانه') }}</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('articles.index') }}">{{ PublicLanguage::english() ? 'Articles' : ($blocks['crumb_current'] ?? 'مقالات') }}</a>
        <span aria-hidden="true">/</span>
        <span>{{ $translated[0] ?? $article->title }}</span>
      </nav>
      <header class="article-detail__header">
        <span class="article-card__category">{{ PublicLanguage::english() ? 'Articles' : ($blocks['card_category'] ?? 'مقالات') }}</span>
        <h1 class="article-detail__title" dir="{{ $translated ? 'ltr' : 'rtl' }}">{{ $translated[0] ?? $article->title }}</h1>
        <div class="article-detail__meta">
          @if($article->published_at)
            <time datetime="{{ $article->published_at->toIso8601String() }}">{{ (PublicLanguage::english() ? 'Published:' : ($blocks['published_label'] ?? 'انتشار:')) }} {{ $translated ? $article->published_at->locale('en')->translatedFormat('j F Y') : $article->publishedLabel() }}</time>
          @endif
          @if($article->author)
            <span>{{ (PublicLanguage::english() ? 'Author:' : ($blocks['author_label'] ?? 'نویسنده:')) }} {{ $article->author }}</span>
          @endif
        </div>
      </header>
      @if($article->coverUrl())
        <div class="article-detail__cover">
          <img src="{{ $article->coverUrl() }}" alt="{{ $translated[0] ?? ($article->cover_alt ?: $article->title) }}" width="1280" height="720" fetchpriority="high">
        </div>
      @endif
      @if($translated)
        <div class="article-content" lang="en" dir="ltr">
          <h2>English overview</h2>
          <p>{{ $translated[1] }}</p>
          <p>{{ $translated[2] }}</p>
          <p><a href="{{ request()->fullUrlWithQuery(['lang' => 'fa']) }}">Read the full article in Persian</a></p>
        </div>
      @else
        <div class="article-content" lang="fa" dir="rtl">
          {!! $article->body !!}
        </div>
      @endif
      <p class="article-back"><a href="{{ route('articles.index') }}">{{ PublicLanguage::english() ? 'Back to articles' : ($blocks['back_label'] ?? 'بازگشت به مقالات') }}</a></p>

      @if($more->isNotEmpty())
        <aside class="article-more">
          <h2 class="about-section-title">{{ PublicLanguage::english() ? 'Related articles' : ($blocks['related_title'] ?? 'مقالات مرتبط') }}</h2>
          <div class="articles-grid">
            @foreach($more as $item)
              @php $relatedTranslation = PublicLanguage::english() ? PublicLanguage::article($item->id) : null; @endphp
              <article class="article-card">
                <a class="article-card__link" href="{{ route('articles.show', $item) }}">
                  @if($item->coverUrl())
                    <div class="article-card__thumb">
                      <img src="{{ $item->coverUrl() }}" alt="{{ $relatedTranslation[0] ?? $item->title }}" width="640" height="360" loading="lazy">
                    </div>
                  @endif
                  <div class="article-card__body">
                    <h2 class="article-card__title">{{ $relatedTranslation[0] ?? $item->title }}</h2>
                  </div>
                </a>
              </article>
            @endforeach
          </div>
        </aside>
      @endif
    </div>
  </section>
</x-layouts.app>
