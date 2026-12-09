@php
    use App\Support\PublicLanguage;
    $english = PublicLanguage::english();
    $logoUrl = \App\Support\Site::mediaUrl($siteSettings['logo'] ?? null, 'assets/img/brand/logo.png');
    $home = request()->routeIs('home');
    $query = request()->routeIs('search') ? request()->query('q') : '';
    $faUrl = request()->fullUrlWithQuery(['lang' => 'fa']);
    $enUrl = request()->fullUrlWithQuery(['lang' => 'en']);
@endphp
<header class="public-header">
  <div class="public-header__inner">
    <div class="public-header__top">
      <div class="public-header__language" role="group" aria-label="{{ PublicLanguage::text('انتخاب زبان', 'Language') }}">
        <a class="public-header__lang{{ $english ? '' : ' is-active' }}" href="{{ $faUrl }}" hreflang="fa" lang="fa" @if(!$english) aria-current="true" @endif>FA</a>
        <a class="public-header__lang{{ $english ? ' is-active' : '' }}" href="{{ $enUrl }}" hreflang="en" lang="en" @if($english) aria-current="true" @endif>EN</a>
      </div>
      <a class="public-header__brand" href="{{ $home ? '#top' : route('home', absolute: false) }}" aria-label="{{ PublicLanguage::text('آلوین، صفحه اصلی', 'ALWIN home') }}">
        <img src="{{ $logoUrl }}" alt="ALWIN" width="800" height="200">
      </a>
    </div>
    <div class="public-header__tools">
      @include('partials.public-header-search', ['searchClass' => 'public-header__search'])
      <details class="public-header__mobile-search">
        <summary dir="{{ $english ? 'ltr' : 'rtl' }}" aria-label="{{ PublicLanguage::text('جست‌وجو در سایت', 'Search the site') }}">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.3"/><path d="m16 16 4 4"/></svg>
          <span class="public-header__search-label" aria-hidden="true">{{ PublicLanguage::text('جست‌وجو', 'Search') }}</span>
        </summary>
        @include('partials.public-header-search', ['searchClass' => 'public-header__mobile-search-panel'])
      </details>
      <a class="public-header__alvino" href="{{ route('home', ['chat' => 'alvino'], absolute: false) }}"
        @if($home) data-alvino-header aria-controls="assistant-panel" aria-expanded="false" @endif>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3.5 13.8 9l5.7 2-5.7 1.9L12 18.5l-1.9-5.6L4.5 11l5.6-2L12 3.5ZM19 15v5m-2.5-2.5h5"/></svg>
        <span>{{ PublicLanguage::text('دستیار آلوینو', 'Alvino AI') }}</span>
      </a>
      <a class="public-header__quote{{ $home ? ' quote-trigger' : '' }}" href="{{ route('contact', absolute: false) }}" aria-label="{{ PublicLanguage::text('استعلام قیمت', 'Get a quote') }}">
        <span class="public-header__quote-full">{{ PublicLanguage::text('استعلام قیمت', 'Get a quote') }}</span>
        <span class="public-header__quote-short" aria-hidden="true">{{ PublicLanguage::text('استعلام', 'Quote') }}</span>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M6 18 18 6M7 6h11v11"/></svg>
      </a>
    </div>
  </div>
</header>
