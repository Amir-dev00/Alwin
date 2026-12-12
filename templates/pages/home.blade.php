@php use App\Support\PublicLanguage; @endphp
<!doctype html>
<html class="alwin-home" lang="{{ PublicLanguage::current() }}" dir="{{ PublicLanguage::text('rtl', 'ltr') }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#004385">
<meta name="description" content="{{ PublicLanguage::english() ? 'ALWIN designs, manufactures, and installs folding doors, lift-and-slide systems, and curtain walls.' : ($page?->seo_description ?: 'آلوین، طراحی، ساخت و نصب سیستم‌های آکاردئونی، لیفت اند اسلاید و نمای کرتین‌وال. مشاهده عملکرد سیستم‌ها و استعلام قیمت پروژه.') }}">
<title>{{ PublicLanguage::english() ? 'ALWIN | Aluminium doors, windows, and façades' : ($page?->seo_title ?: 'آلوین | سیستم‌های آلومینیومی درب، پنجره و نما') }}</title>
<link rel="canonical" href="{{ url()->current() }}">
<link rel="icon" href="{{ \App\Support\Site::mediaUrl($siteSettings['favicon'] ?? null, 'assets/imgs/logo/favicon.png') }}">
<link rel="stylesheet" href="{{ asset('assets/css/brand.css') }}?v=3">
<link rel="stylesheet" href="{{ asset('assets/homepage/home.css') }}?v=55">
@include('partials.navigation-speculation')
<link rel="stylesheet" href="{{ asset('assets/css/public-dock.css') }}?v=3">
<link rel="stylesheet" href="{{ asset('assets/css/public-header.css') }}?v=16">
<link rel="stylesheet" href="{{ asset('assets/css/public-controls.css') }}?v=5">
</head>
<body id="top" data-alvino-endpoint="{{ url('/api/v1/alvino') }}">
<a class="skip" href="#content">{{ PublicLanguage::text('رفتن به محتوا', 'Skip to content') }}</a>
@include('partials.public-header')
<main id="content">
  <section class="hero" aria-labelledby="hero-title">
    <div class="hero-track" id="fold-track">
      <div class="hero-stage">
        <div class="hero-main" id="fold-hero" data-motion-hero>
          <div class="hero-visual">
            <figure class="hero-media" id="fold-view">
              <img id="hero-photo" src="{{ asset('assets/homepage/hero-coast.webp') }}?v=9"
                srcset="{{ asset('assets/homepage/hero-coast.webp') }}?v=9 1536w, {{ asset('assets/homepage/hero-coast-hd.webp') }} 3072w"
                sizes="100vw" alt="{{ PublicLanguage::text('فضای داخلی رو به تراس سنگی و ساحل', 'Interior opening onto a stone terrace and beach') }}" width="1536" height="676" fetchpriority="high">
              <canvas id="fold-canvas" width="1536" height="1024" aria-hidden="true"></canvas>
              <button class="hero-fold-play" type="button" aria-controls="fold-canvas"
                aria-label="{{ PublicLanguage::text('باز کردن در آکاردئونی', 'Open the folding door') }}"
                data-open-label="{{ PublicLanguage::text('باز کردن در آکاردئونی', 'Open the folding door') }}"
                data-close-label="{{ PublicLanguage::text('بستن در آکاردئونی', 'Close the folding door') }}" hidden></button>
              <figcaption><span>{{ PublicLanguage::text('درب آکاردئونی آلومینیومی', 'Aluminium folding door') }}</span><bdi lang="en" dir="ltr">FOLDING SYSTEM</bdi></figcaption>
            </figure>
          </div>
          <div class="hero-foreground">
            <div class="hero-copy">
              <h1 id="hero-title">{{ PublicLanguage::text('درب آکاردئونی آلوین', 'ALWIN folding doors') }}</h1>
              <p class="hero-summary">{{ PublicLanguage::text('بازشوی عریض، ساخت سفارشی.', 'Wide openings. Made to measure.') }}</p>
            </div>
            <section class="hero-assistant" aria-labelledby="hero-assistant-title">
              <div class="hero-assistant-head">
                <span class="frame-avatar hero-avatar" aria-hidden="true">@include('pages.home-avatar')</span>
                <div class="hero-assistant-intro"><h2 id="hero-assistant-title">{{ PublicLanguage::text('دستیار هوش مصنوعی آلوینو', 'Alvino AI') }}</h2><p>{{ PublicLanguage::text('راهنمای آلوین برای انتخاب سیستم و استعلام', 'ALWIN’s product and quotation guide') }}</p></div>
              </div>
              <form class="hero-composer" id="hero-assistant-form" hidden>
                <label class="sr-only" for="hero-assistant-input">{{ PublicLanguage::text('سؤال شما از آلوینو', 'Your question for Alvino') }}</label>
                <input id="hero-assistant-input" type="text" autocomplete="off" required maxlength="500" enterkeyhint="send" placeholder="{{ PublicLanguage::text('برای دهانه‌ی من چه سیستمی مناسبه؟', 'Which system fits my opening?') }}">
                <button type="submit" id="hero-assistant-send" aria-label="{{ PublicLanguage::text('ارسال سؤال از هیرو', 'Send your question') }}"><span class="send-arrow" aria-hidden="true"></span></button>
              </form>
              <div class="hero-questions" id="hero-questions" aria-label="{{ PublicLanguage::text('سؤال‌های پیشنهادی آلوینو', 'Suggested questions for Alvino') }}" hidden>
                <button type="button">{{ PublicLanguage::text('آکاردئونی یا لیفت اند اسلاید؟', 'Folding or lift-and-slide?') }}</button>
                <button type="button">{{ PublicLanguage::text('چطور قیمت بگیرم؟', 'How can I get a quote?') }}</button>
              </div>
            </section>
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('partials.partners-marquee')
  @include('partials.service-process')

  <section class="wrap systems-section" id="systems" aria-labelledby="systems-title">
    <header class="section-head">
      <div><p class="eyebrow">{{ PublicLanguage::text('درب، پنجره و نمای شیشه‌ای', 'Glazed doors, windows, and façades') }}</p><h2 id="systems-title">{{ PublicLanguage::text('سیستم‌های آلوین', 'ALWIN systems') }}</h2></div>
      <a class="button action-pill" href="#operation">@include('partials.button-roll-label', ['label' => PublicLanguage::text('مقایسه همه مدل‌ها', 'Compare all models')]) <span aria-hidden="true">←</span></a>
    </header>
    <div class="system-grid">
      <article class="system-card feature-card" id="folding-system">
        <div class="system-card-media">    <img src="{{ asset('assets/homepage/system-folding.webp') }}?v=2" alt="{{ PublicLanguage::text('درب تاشوی آکاردئونی با پروفیل آلومینیومی تیره', 'Folding door with dark aluminium profiles') }}"  width="850" height="567" loading="lazy"></div>
        <div class="system-copy"><bdi class="system-en" lang="en" dir="ltr">FOLDING</bdi><h3>{{ PublicLanguage::text('سیستم آکاردئونی', 'Folding system') }}</h3><p>{{ PublicLanguage::text('برای بازکردن بخش بزرگی از دهانه، از تراس و حیاط تا فضاهای تجاری.', 'Open up a wide span for terraces, gardens, and commercial spaces.') }}</p><a class="button action-pill action-pill--light" href="#operation" data-show="fold">@include('partials.button-roll-label', ['label' => PublicLanguage::text('مشاهده عملکرد', 'See how it works')]) <span aria-hidden="true">←</span></a></div>
      </article>
      <article class="system-card secondary-card" id="lift-slide-system">
        <div class="system-card-media">    <img src="{{ asset('assets/homepage/system-lift-slide.webp') }}?v=2" alt="{{ PublicLanguage::text('درب شیشه‌ای لیفت اند اسلاید در یک دهانه عریض', 'Wide glazed lift-and-slide door') }}"  width="900" height="600" loading="lazy"></div>
        <div class="system-copy"><bdi class="system-en" lang="en" dir="ltr">LIFT &amp; SLIDE</bdi><h3>{{ PublicLanguage::text('لیفت اند اسلاید', 'Lift & Slide') }}</h3><p>{{ PublicLanguage::text('لنگه‌های بزرگ شیشه‌ای که پس از بالا آمدن روی ریل حرکت می‌کنند.', 'Large glazed panels lift onto the track and slide open.') }}</p><a class="button action-pill" href="#operation" data-show="lift">@include('partials.button-roll-label', ['label' => PublicLanguage::text('مشاهده عملکرد', 'See how it works')]) <span aria-hidden="true">←</span></a></div>
      </article>
      <article class="system-card secondary-card" id="curtain-wall-system">
        <div class="system-card-media">    <img src="{{ asset('assets/homepage/system-curtain-wall.webp') }}?v=2" alt="{{ PublicLanguage::text('نمای شیشه‌ای کرتین‌وال با شبکه پروفیل آلومینیومی', 'Glazed curtain wall with aluminium framing') }}"  width="900" height="600" loading="lazy"></div>
        <div class="system-copy"><bdi class="system-en" lang="en" dir="ltr">CURTAIN WALL</bdi><h3>{{ PublicLanguage::text('نمای کرتین‌وال', 'Curtain Wall') }}</h3><p>{{ PublicLanguage::text('نمای شیشه‌ای ساختمان با سازه آلومینیومی و تقسیم‌بندی متناسب با پروژه.', 'A glazed façade with an aluminium frame configured for the project.') }}</p><a class="button action-pill" href="#operation" data-show="curtain">@include('partials.button-roll-label', ['label' => PublicLanguage::text('مشاهده مراحل نصب', 'See installation steps')]) <span aria-hidden="true">←</span></a></div>
      </article>
    </div>
  </section>

  <section class="operation-section" id="operation" aria-labelledby="operation-title">
    <div class="operation-shell">
      <header class="section-head"><div><p class="eyebrow">{{ PublicLanguage::text('مقایسه مدل‌ها', 'Compare systems') }}</p><h2 id="operation-title">{{ PublicLanguage::text('هر سیستم چطور کار می‌کند؟', 'How does each system work?') }}</h2></div></header>
      <div class="operation-layout">
        <div class="motion-panel" aria-labelledby="model-title">
          <div class="motion-top"><div><bdi class="system-en" lang="en" dir="ltr" id="model-en">FOLDING</bdi><h3 id="model-title">{{ PublicLanguage::text('سیستم آکاردئونی', 'Folding system') }}</h3></div><span class="motion-label" id="motion-label" hidden>{{ PublicLanguage::text('نمایش نصب', 'Installation') }}</span></div>
          <div class="motion-stage" id="motion-stage">
            <canvas id="motion-canvas" width="720" height="330" role="img" aria-label="{{ PublicLanguage::text('نمای شماتیک بازشدن سیستم آکاردئونی', 'Folding window operation diagram') }}"></canvas>
          </div>
          <div class="motion-progress" id="motion-steps" hidden aria-label="{{ PublicLanguage::text('مراحل نصب کرتین‌وال', 'Curtain wall installation stages') }}">
            <span>{{ PublicLanguage::text('۱. پروفیل‌های عمودی', '1. Mullions') }}</span><span>{{ PublicLanguage::text('۲. پروفیل‌های افقی', '2. Transoms') }}</span><span>{{ PublicLanguage::text('۳. نصب شیشه‌ها', '3. Glazing') }}</span>
          </div>
          <p class="motion-description" id="model-description">لنگه‌های متصل به هم کنار دهانه جمع می‌شوند. مناسب فضاهایی که به بازشوی وسیع نیاز دارند.</p>
          <p class="sr-only" id="motion-status" role="status"></p>
          <div class="motion-actions"><button class="button outline rolling-action" id="motion-play" type="button"><span class="play-icon" aria-hidden="true"></span>@include('partials.button-roll-label', ['label' => PublicLanguage::text('پخش حرکت', 'Play motion'), 'labelId' => 'motion-play-label'])</button><a class="button action-pill quote-trigger" href="/contact" id="model-quote">@include('partials.button-roll-label', ['label' => PublicLanguage::text('استعلام این سیستم', 'Get a quote for this system')]) <span aria-hidden="true">←</span></a></div>
        </div>
        <div class="model-selection">
          <div class="model-picker" id="model-picker" role="group" aria-label="{{ PublicLanguage::text('انتخاب سیستم درب و پنجره', 'Choose a door or window system') }}"></div>
          <button class="button action-pill action-pill--light model-picker-toggle" id="model-picker-toggle" type="button" aria-controls="model-picker" aria-expanded="false" hidden>
            @include('partials.button-roll-label', ['label' => PublicLanguage::text('مشاهده همه مدل‌ها', 'Show all models'), 'labelId' => 'model-picker-toggle-label'])
            <span class="model-picker-toggle__chevron" aria-hidden="true"></span>
          </button>
        </div>
      </div>
      <noscript><p>{{ PublicLanguage::text('برای مشاهده موشن سیستم‌ها، فایل را در مرورگری باز کنید که جاوااسکریپت فعال باشد.', 'Enable JavaScript to view the system animations.') }}</p></noscript>
    </div>
    <aside class="catalog-callout" aria-labelledby="catalog-callout-title">
      @php $catalogCover = asset('assets/homepage/alwin-catalog-cover-'.PublicLanguage::current().'.webp').'?v=2'; @endphp
      <a class="catalog-callout__cover" href="{{ $catalogCover }}" aria-label="{{ PublicLanguage::text('دیدن تصویر کامل کاتالوگ ۱۵ محصول آلوین', 'View the full ALWIN catalogue image with 15 products') }}">
        <img class="catalog-callout__image" src="{{ $catalogCover }}" width="1600" height="1104" alt="{{ PublicLanguage::text('کاتالوگ آلوین با لوگوی رسمی و ۱۵ مدل در، پنجره و توری', 'ALWIN catalogue with the official logo and all 15 doors, windows and screens') }}" loading="lazy">
      </a>
      <div class="catalog-callout__copy">
        <h3 id="catalog-callout-title">{{ PublicLanguage::text('کاتالوگ آلوین', 'ALWIN catalogue') }}</h3>
        <p>{{ PublicLanguage::text('تصاویر و مشخصات در، پنجره و توری', 'Doors, windows and screens') }}</p>
        <a class="button inverse rolling-action" href="/products">@include('partials.button-roll-label', ['label' => PublicLanguage::text('ورود به کاتالوگ', 'Browse the catalogue')]) <span aria-hidden="true" class="diag-arrow out"></span></a>
      </div>
    </aside>
  </section>

  <section class="wrap projects-section" id="projects" aria-labelledby="projects-title">
    <header class="section-head"><div><p class="eyebrow">{{ PublicLanguage::text('نمونه‌کارهای آلوین', 'Selected ALWIN work') }}</p><h2 id="projects-title">{{ PublicLanguage::english() ? 'Completed projects' : ($blocks['work_title'] ?? 'پروژه‌های اجراشده') }}</h2></div><a class="button action-pill action-pill--light" href="/projects">@include('partials.button-roll-label', ['label' => PublicLanguage::english() ? 'All projects' : ($blocks['work_all_button'] ?? 'همه پروژه‌ها')]) <span aria-hidden="true">←</span></a></header>
    <div class="project-grid">
      @foreach ($projects as $project)
        <a class="project-card" href="{{ route('projects.show', $project) }}">
          <span class="project-media">
            @if ($project->image)
              <img src="{{ $project->image->publicUrl() }}" alt="{{ $project->alt_text ?: $project->title }}" width="720" height="540" loading="lazy">
            @endif
          </span>
          <div><span>{{ PublicLanguage::english() ? PublicLanguage::projectLocation($project->location) : $project->location }}</span><h3><bdi>{{ $project->title }}</bdi></h3></div>
        </a>
      @endforeach
    </div>
  </section>

  @include('partials.customer-reviews')

  <section class="wrap contact-section" id="contact" aria-labelledby="contact-title">
    <div class="contact-band"><div><p class="eyebrow">{{ PublicLanguage::text('مشاوره و برآورد پروژه', 'Project advice and estimates') }}</p><h2 id="contact-title">{{ PublicLanguage::text('برای پروژه‌تان استعلام بگیرید', 'Get a quote for your project') }}</h2><p>{{ PublicLanguage::text('مدل و ابعاد تقریبی را وارد کنید یا درباره انتخاب سیستم با کارشناسان آلوین تماس بگیرید.', 'Enter the system and approximate dimensions, or speak to ALWIN for help choosing.') }}</p></div><div class="contact-actions"><a class="button inverse rolling-action quote-trigger" href="/contact">@include('partials.button-roll-label', ['label' => PublicLanguage::text('استعلام قیمت', 'Request a quote')]) <span aria-hidden="true" class="diag-arrow"></span></a><a class="button on-dark rolling-action" href="tel:+989909777090"><svg class="contact-phone-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.2 3H4.6C3.7 3 3 3.7 3 4.6A16.4 16.4 0 0 0 19.4 21c.9 0 1.6-.7 1.6-1.6v-2.6l-4.1-1.6-1.6 2a13 13 0 0 1-8.5-8.5l2-1.6L7.2 3Z"/></svg>@include('partials.button-roll-label', ['label' => PublicLanguage::digits('۰۹۹۰۹۷۷۷۰۹۰'), 'direction' => 'ltr'])</a></div></div>
  </section>
</main>
<footer class="site-footer">
  <div class="wrap"><div class="footer-main"><div><a class="brand" href="#top" aria-label="{{ PublicLanguage::text('آلوین، ابتدای صفحه', 'ALWIN, back to top') }}"><img src="{{ \App\Support\Site::mediaUrl($siteSettings['logo'] ?? null, 'assets/img/brand/logo.png') }}" alt="{{ PublicLanguage::text('آلوین', 'ALWIN') }}" width="155" height="46" loading="lazy"></a><p>{{ PublicLanguage::text('طراحی، تولید و نصب درب و پنجره و نمای شیشه‌ای', 'Design, manufacture, and installation of glazed doors, windows, and façades') }}</p></div><div><h2>{{ PublicLanguage::text('دسترسی سریع', 'Quick links') }}</h2><ul><li><a href="#systems">{{ PublicLanguage::text('سیستم‌ها', 'Systems') }}</a></li><li><a href="#projects">{{ PublicLanguage::text('پروژه‌ها', 'Projects') }}</a></li><li><a href="/about">{{ PublicLanguage::text('درباره آلوین', 'About ALWIN') }}</a></li><li><a href="/articles">{{ PublicLanguage::text('مقالات', 'Articles') }}</a></li></ul></div><div><h2>{{ PublicLanguage::text('ارتباط با آلوین', 'Contact ALWIN') }}</h2><ul><li><a href="tel:+989909777090"><bdi dir="ltr">{{ PublicLanguage::digits('۰۹۹۰۹۷۷۷۰۹۰') }}</bdi></a></li><li><a href="mailto:info@alwinco.ir"><bdi dir="ltr">info@alwinco.ir</bdi></a></li><li>{{ PublicLanguage::text('تهران، بزرگراه اشرفی اصفهانی، ابتدای جلال آل‌احمد، پلاک ۱۸۲، ساختمان آوند، طبقه ۵', 'Avand Building, 5th floor, No. 182, Jalal Al-e Ahmad and Ashrafi Esfahani, Tehran') }}</li></ul></div></div><div class="footer-bottom">@include('partials.footer-legal')</div></div>
</footer>

@include('partials.public-dock')
<aside class="assistant-panel" id="assistant-panel" aria-labelledby="assistant-title" hidden>
  <header class="assistant-header">
    <span class="frame-avatar panel-avatar" aria-hidden="true">@include('pages.home-avatar')</span>
    <div><h2 id="assistant-title">{{ PublicLanguage::text('دستیار هوش مصنوعی آلوینو', 'Alvino, the ALWIN assistant') }}</h2><p id="assistant-mode">{{ PublicLanguage::text('راهنمای محصولات و استعلام', 'Products and quotations') }}</p></div>
    <button class="assistant-close" type="button" id="assistant-close" aria-label="{{ PublicLanguage::text('بستن دستیار', 'Close assistant') }}">×</button>
  </header>
  <div class="assistant-content">
    <div class="assistant-thread" id="assistant-thread" role="log" aria-label="{{ PublicLanguage::text('گفت‌وگو با آلوینو', 'Chat with Alvino') }}" aria-live="polite" aria-relevant="additions text" tabindex="0">
      <div class="message assistant-reply"><p dir="auto">{{ PublicLanguage::text('سلام! بگو برای چه فضایی دنبال در یا پنجره‌ای. اگر عرض تقریبی دهانه و اولویتت رو هم بگی، می‌تونم دقیق‌تر راهنمایی‌ات کنم.', 'Hi! Tell me where the door or window will go. The approximate opening width and your priorities help me narrow it down.') }}</p></div>
    </div>
    <p class="assistant-status" id="assistant-status" role="status" hidden></p>
    <div class="assistant-prompts" aria-label="{{ PublicLanguage::text('سؤال‌های پیشنهادی', 'Suggested questions') }}">
      <button type="button">{{ PublicLanguage::text('برای یه بالکن باریک چی بهتره؟', 'What works for a narrow balcony?') }}</button>
      <button type="button">{{ PublicLanguage::text('آکاردئونی یا لیفت اند اسلاید؟', 'Folding or lift-and-slide?') }}</button>
      <button type="button">{{ PublicLanguage::text('کرتین‌وال چطور نصب می‌شه؟', 'How is a curtain wall installed?') }}</button>
      <button type="button">{{ PublicLanguage::text('چطور قیمت بگیرم؟', 'How can I get a quote?') }}</button>
    </div>
  </div>
  <form class="assistant-composer" id="assistant-form">
    <label class="sr-only" for="assistant-input">{{ PublicLanguage::text('سؤال شما از آلوینو', 'Your question for Alvino') }}</label>
    <input id="assistant-input" maxlength="500" required autocomplete="off" placeholder="{{ PublicLanguage::text('سؤالتان را بنویسید…', 'Write your question…') }}" enterkeyhint="send">
    <button type="submit" id="assistant-send" aria-label="{{ PublicLanguage::text('ارسال سؤال', 'Send question') }}"><span aria-hidden="true"></span></button>
  </form>
  <div class="assistant-tools" id="assistant-tools" hidden><button type="button" class="web-switch" id="assistant-web" aria-pressed="false">{{ PublicLanguage::text('جست‌وجوی وب', 'Web search') }}</button><span id="assistant-tools-hint">{{ PublicLanguage::text('در صورت نیاز، آلوینو وب را هم بررسی می‌کند.', 'Alvino can consult the web when needed.') }}</span></div>
  <p class="assistant-disclosure" id="assistant-disclosure" hidden>{{ PublicLanguage::text('پاسخ آنلاین از طریق AvalAI آماده می‌شود. اطلاعات حساس وارد نکنید.', 'Online answers use AvalAI. Please omit sensitive information.') }}</p>
</aside>
<dialog id="quote-dialog" aria-labelledby="quote-title">
  <div class="dialog-head"><h2 id="quote-title">{{ PublicLanguage::english() ? 'Project quote request' : ($calculatorCopy['calc_title'] ?? 'استعلام قیمت پروژه') }}</h2><button class="close-dialog" type="button" aria-label="{{ PublicLanguage::text('بستن', 'Close') }}" id="quote-close">×</button></div>
  <p>{{ PublicLanguage::text('مشخصات را وارد کنید تا متن درخواست برای ارسال به ایمیل آلوین آماده شود.', 'Enter the project details to prepare an email to ALWIN.') }}</p>
  <form id="quote-form">
    <label for="quote-model">{{ PublicLanguage::text('سیستم موردنظر', 'System') }}</label><select id="quote-model" name="model"><option value="">{{ PublicLanguage::text('برای انتخاب مدل مشاوره می‌خواهم', 'Help me choose a system') }}</option></select>
    <fieldset><legend>{{ PublicLanguage::text('ابعاد تقریبی دهانه به سانتی‌متر، در صورت اطلاع', 'Approximate opening dimensions in centimetres, if known') }}</legend><div class="dimensions"><div><label for="quote-width">{{ PublicLanguage::text('عرض', 'Width') }}</label><input id="quote-width" name="width" inputmode="decimal" maxlength="9" placeholder="{{ PublicLanguage::text('مثلاً ۳۲۰', 'e.g. 320') }}"></div><div><label for="quote-height">{{ PublicLanguage::text('ارتفاع', 'Height') }}</label><input id="quote-height" name="height" inputmode="decimal" maxlength="9" placeholder="{{ PublicLanguage::text('مثلاً ۲۴۰', 'e.g. 240') }}"></div></div></fieldset>
    <label for="quote-notes">{{ PublicLanguage::text('توضیحات پروژه', 'Project details') }} <span>{{ PublicLanguage::text('اختیاری', 'Optional') }}</span></label><textarea id="quote-notes" name="notes" rows="3" maxlength="600" placeholder="{{ PublicLanguage::text('شهر پروژه، تعداد دهانه‌ها یا نیاز به بازدید', 'Location, number of openings, or whether you need a site visit') }}"></textarea>
    <div class="dialog-actions"><button class="button primary rolling-action" type="submit">@include('partials.button-roll-label', ['label' => PublicLanguage::text('بازکردن برنامه ایمیل', 'Open email app')]) <span aria-hidden="true" class="diag-arrow"></span></button><a class="button action-pill action-pill--light" href="/products">@include('partials.button-roll-label', ['label' => PublicLanguage::text('محاسبه‌گر سایت آلوین', 'ALWIN estimate calculator')]) <span aria-hidden="true" class="diag-arrow out"></span></a></div>
  </form>
</dialog>
<script src="{{ asset('assets/homepage/home.js') }}?v=18" defer></script>
<script src="{{ asset('assets/homepage/hero-fold.js') }}?v=18" defer></script>
<script src="{{ asset('assets/js/public-interactions.js') }}?v=1" defer></script>
<script src="{{ asset('assets/homepage/customer-reviews.js') }}?v=2" defer></script>
</body>
</html>
