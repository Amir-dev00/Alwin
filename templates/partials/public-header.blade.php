@php
    use App\Support\PublicLanguage;
    $english = PublicLanguage::english();
    $logoUrl = \App\Support\Site::mediaUrl($siteSettings['logo'] ?? null, 'assets/img/brand/logo.png');
    $home = request()->routeIs('home');
    $query = request()->routeIs('search') ? request()->query('q') : '';
@endphp
<header class="public-header">
  <div class="public-header__inner">
    <a class="public-header__brand public-header__control" href="{{ $home ? '#top' : route('home', absolute: false) }}" aria-label="{{ PublicLanguage::text('آلوین، صفحه اصلی', 'ALWIN home') }}">
      <img src="{{ $logoUrl }}" alt="ALWIN" width="800" height="200">
    </a>
    <a class="public-header__quote public-header__control{{ $home ? ' quote-trigger' : '' }}" href="{{ route('contact', absolute: false) }}">
      {{ PublicLanguage::text('استعلام قیمت', 'Get a quote') }}
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M6 18 18 6M7 6h11v11"/></svg>
    </a>
    <form class="public-header__search" action="{{ route('search', absolute: false) }}" method="get" role="search">
      <div class="public-header__search-field public-header__control" dir="{{ $english ? 'ltr' : 'rtl' }}">
        <input type="search" name="q" maxlength="80" required autocomplete="off" enterkeyhint="search" value="{{ is_string($query) ? $query : '' }}" aria-label="{{ PublicLanguage::text('جست‌وجو در سایت', 'Search the site') }}" placeholder="{{ PublicLanguage::text('جست‌وجو…', 'Search…') }}">
        <button type="submit" aria-label="{{ PublicLanguage::text('جست‌وجو', 'Search') }}">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.3"/><path d="m16 16 4 4"/></svg>
        </button>
      </div>
    </form>
    <a class="public-header__language public-header__control" href="{{ request()->fullUrlWithQuery(['lang' => $english ? 'fa' : 'en']) }}" hreflang="{{ $english ? 'fa' : 'en' }}" lang="{{ $english ? 'fa' : 'en' }}" aria-label="{{ $english ? 'تغییر زبان به فارسی' : 'Switch to English' }}">
      {{ $english ? 'فارسی' : 'EN' }}
    </a>
  </div>
</header>
