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
      <form class="public-header__search" action="{{ route('search', absolute: false) }}" method="get" role="search">
        <div class="public-header__search-field" dir="{{ $english ? 'ltr' : 'rtl' }}">
          <input type="search" name="q" maxlength="80" required autocomplete="off" enterkeyhint="search" value="{{ is_string($query) ? $query : '' }}" aria-label="{{ PublicLanguage::text('جست‌وجو در سایت', 'Search the site') }}" placeholder="{{ PublicLanguage::text('جست‌وجو…', 'Search…') }}">
          <button type="submit" aria-label="{{ PublicLanguage::text('جست‌وجو', 'Search') }}">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.3"/><path d="m16 16 4 4"/></svg>
          </button>
        </div>
      </form>
      <a class="public-header__quote{{ $home ? ' quote-trigger' : '' }}" href="{{ route('contact', absolute: false) }}">
        {{ PublicLanguage::text('استعلام قیمت', 'Get a quote') }}
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M6 18 18 6M7 6h11v11"/></svg>
      </a>
    </div>
  </div>
</header>
