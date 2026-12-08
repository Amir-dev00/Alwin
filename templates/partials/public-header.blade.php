@php
    $logoUrl = \App\Support\Site::mediaUrl($siteSettings['logo'] ?? null, 'assets/img/brand/logo.png');
@endphp
<header class="public-header">
  <div class="public-header__inner">
    <a class="public-header__brand" href="{{ request()->routeIs('home') ? '#top' : route('home', absolute: false) }}" aria-label="آلوین، صفحه اصلی">
      <img src="{{ $logoUrl }}" alt="آلوین" width="800" height="200">
    </a>
    @if($showActions ?? false)
      <div class="header-actions">
        <a class="header-phone" href="tel:+989909777090" aria-label="تماس با آلوین، ۰۹۹۰۹۷۷۷۰۹۰"><span class="icon-phone" aria-hidden="true"></span><bdi dir="ltr">۰۹۹۰۹۷۷۷۰۹۰</bdi></a>
        <a class="button primary quote-trigger" href="{{ route('contact', absolute: false) }}">استعلام قیمت <span aria-hidden="true" class="diag-arrow"></span></a>
      </div>
    @endif
  </div>
</header>
