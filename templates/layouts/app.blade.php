@props([
    'title' => null,
    'description' => null,
    'bodyClass' => 'body-wrapper body-digital-agency',
    'cmsPage' => null,
    'page' => null,
    'jsonLd' => null,
])
@php
    use App\Support\PublicLanguage;
    use App\Support\Site;
    $settings = $siteSettings ?? Site::settings();
    $englishPageTitles = ['about' => 'About ALWIN', 'contact' => 'Contact ALWIN', 'services' => 'Products | ALWIN', 'portfolio' => 'Projects | ALWIN', 'articles' => 'Articles | ALWIN'];
    $title = $title ?: (PublicLanguage::english() ? ($englishPageTitles[$page?->key] ?? 'ALWIN') : ($page?->seo_title ?? ($settings['site_name'] ?? 'ALWIN')));
    $description = $description ?: (PublicLanguage::english() ? 'ALWIN designs, manufactures and installs doors, windows and glazed façades.' : ($page?->seo_description ?? ($settings['seo_description_default'] ?? 'ALWIN — تولید و نصب پنجره دوجداره UPVC')));
    $cmsPage = $cmsPage ?: ($page?->key ?? null);
    $assetV = '5.2';
    $faviconUrl = Site::mediaUrl($settings['favicon'] ?? null, 'assets/imgs/logo/favicon.png');
    $ogImage = Site::mediaUrl($settings['og_image'] ?? ($settings['logo'] ?? null), 'assets/img/brand/logo.png');
@endphp
<!DOCTYPE html>
<html lang="{{ PublicLanguage::current() }}" dir="{{ PublicLanguage::text('rtl', 'ltr') }}" @if($cmsPage) data-cms-page="{{ $cmsPage }}" @endif>
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#004385">
  <meta name="description" content="{{ $description }}">
  <meta property="og:title" content="{{ $title }}">
  <meta property="og:description" content="{{ $description }}">
  <meta property="og:image" content="{{ $ogImage }}">
  <title>{{ $title }}</title>
  @if($jsonLd)
    <script type="application/ld+json">{!! $jsonLd !!}</script>
  @endif
  {{ $head ?? '' }}
  <link rel="canonical" href="{{ url()->current() }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="{{ $faviconUrl }}">
  <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendor/swiper-bundle.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendor/meanmenu.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendor/magnific-popup.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendor/animate.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ $assetV }}">
  <link rel="stylesheet" href="{{ asset('assets/css/brand.css') }}?v=3">
  <link rel="stylesheet" href="{{ asset('assets/css/alwin.css') }}?v=5.6">
  {{ $styles ?? '' }}
  <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}?v={{ $assetV }}">
  <link rel="stylesheet" href="{{ asset('assets/css/public-dock.css') }}?v=3">
  <link rel="stylesheet" href="{{ asset('assets/css/interiors.css') }}?v=2">
  <link rel="stylesheet" href="{{ asset('assets/css/public-header.css') }}?v=16">
  <link rel="stylesheet" href="{{ asset('assets/css/public-controls.css') }}?v=5">
  @include('partials.navigation-speculation')
</head>
<body class="{{ $bodyClass }} alwin-public-inner">
  @include('partials.chrome')
  @include('partials.public-header', ['siteSettings' => $settings])

  <div class="has-smooth" id="has_smooth"></div>
  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main>
        {{ $slot }}
      </main>
      @include('partials.footer')
    </div>
  </div>

  @include('partials.public-dock')
  @include('partials.calculator')
  @include('partials.scripts', ['extraScripts' => $scripts ?? ''])
<script src="{{ asset('assets/js/public-interactions.js') }}?v=1" defer></script>
</body>
</html>
