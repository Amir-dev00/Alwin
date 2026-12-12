@php use App\Support\PublicLanguage; @endphp
@php
    use App\Support\Site;
    $settings = $siteSettings ?? [];
    $email = $settings['email'] ?? 'info@alwinco.ir';
    $phone = $settings['phone'] ?? '09909777090';
    $logoUrl = Site::mediaUrl($settings['logo'] ?? null, 'assets/img/brand/logo.png');
    $englishLinks = [
        '/' => 'Home', '/about' => 'About ALWIN', '/contact#about' => 'About ALWIN', '/products' => 'Products',
        '/projects' => 'Projects', '/articles' => 'Articles', '/contact' => 'Contact',
    ];
    $social = [
        ['instagram', 'اینستاگرام', 'fa-brands fa-instagram'],
        ['telegram', 'تلگرام', 'fa-brands fa-telegram'],
        ['whatsapp', 'واتساپ', 'fa-brands fa-whatsapp'],
        ['aparat', 'آپارات', 'fa-brands fa-play'],
        ['linkedin', 'لینکدین', 'fa-brands fa-linkedin-in'],
    ];
@endphp
<footer class="footer-area alwin-footer">
  <div class="container large">
    <div class="alwin-footer__inner">
      <div class="alwin-footer__grid">
        <div class="alwin-footer__brand">
          <a class="alwin-footer__logo" href="{{ route('home') }}">
            <img src="{{ $logoUrl }}" alt="{{ PublicLanguage::english() ? 'ALWIN' : ($settings['site_name'] ?? 'آلوین') }}">
          </a>
          <p class="alwin-footer__tagline">{{ PublicLanguage::english() ? 'ALWIN manufactures and installs double-glazed uPVC windows and doors.' : ($settings['tagline'] ?? 'آلوین — تولیدکننده و نصاب پنجره و درب دوجداره UPVC') }}</p>
          <ul class="alwin-footer__contact">
            <li>
              <i class="fa-solid fa-envelope" aria-hidden="true"></i>
              <a href="mailto:{{ $email }}">{{ $email }}</a>
            </li>
            <li>
              <i class="fa-solid fa-phone" aria-hidden="true"></i>
              <a href="{{ Site::phoneHref($phone) }}" dir="ltr">{{ $settings['phone_display'] ?? $phone }}</a>
            </li>
            <li>
              <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
              <span>{{ PublicLanguage::english() ? '5th floor, Avand Building, No. 182, Ashrafi Esfahani Expressway, Tehran' : ($settings['address'] ?? '') }}</span>
            </li>
          </ul>
        </div>
        <div class="alwin-footer__col">
          <h2 class="alwin-footer__title">{{ PublicLanguage::english() ? 'Quick links' : ($settings['footer_links_title'] ?? 'دسترسی سریع') }}</h2>
          <ul class="alwin-footer__links">
            @foreach($footerNav as $item)
              @php
                  $path = parse_url($item->href, PHP_URL_PATH) ?: '/';
                  $fragment = parse_url($item->href, PHP_URL_FRAGMENT);
                  $linkKey = $fragment ? $path.'#'.$fragment : $path;
              @endphp
              <li><a href="{{ $item->href }}">{{ PublicLanguage::english() ? ($englishLinks[$linkKey] ?? $englishLinks[$path] ?? $item->label) : $item->label }}</a></li>
            @endforeach
          </ul>
          <button type="button" class="alwin-footer__estimate" data-calculator-open>
            {{ PublicLanguage::english() ? 'Get an estimate' : ($settings['cta_label'] ?? 'محاسبه قیمت') }}
          </button>
        </div>
        <div class="alwin-footer__col">
          <h2 class="alwin-footer__title">{{ PublicLanguage::english() ? 'Social media' : ($settings['footer_social_title'] ?? 'شبکه‌های اجتماعی') }}</h2>
          <div class="alwin-footer__social" aria-label="{{ PublicLanguage::english() ? 'Social media' : ($settings['footer_social_title'] ?? 'شبکه‌های اجتماعی') }}">
            @foreach($social as [$key, $label, $icon])
              @php
                $href = trim((string) ($settings[$key] ?? ''));
                $core = in_array($key, ['instagram', 'telegram', 'whatsapp'], true);
                $custom = $href !== '' && ! in_array($href, ['/contact', '#'], true);
              @endphp
              @if($core || $custom)
                <a class="alwin-footer__social-link" href="{{ Site::href($href !== '' ? $href : '/contact') }}" aria-label="{{ PublicLanguage::english() ? ucfirst($key) : $label }}">
                  <i class="{{ $icon }}" aria-hidden="true"></i>
                </a>
              @endif
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="alwin-footer__bottom">
    <div class="container large">
      <div class="alwin-footer__bottom-inner">
        @include('partials.footer-legal')
      </div>
    </div>
  </div>
</footer>
