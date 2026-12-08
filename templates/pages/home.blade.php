@php use App\Support\PublicLanguage; @endphp
<!doctype html>
<html lang="{{ PublicLanguage::current() }}" dir="{{ PublicLanguage::text('rtl', 'ltr') }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#102637">
<meta name="description" content="{{ PublicLanguage::english() ? 'ALWIN designs, manufactures, and installs folding doors, lift-and-slide systems, and curtain walls.' : ($page?->seo_description ?: 'آلوین، طراحی، ساخت و نصب سیستم‌های آکاردئونی، لیفت‌اند‌اسلاید و نمای کرتین‌وال. مشاهده عملکرد سیستم‌ها و استعلام قیمت پروژه.') }}">
<title>{{ PublicLanguage::english() ? 'ALWIN | Aluminium doors, windows, and façades' : ($page?->seo_title ?: 'آلوین | سیستم‌های آلومینیومی درب، پنجره و نما') }}</title>
<link rel="canonical" href="{{ url()->current() }}">
<link rel="icon" href="{{ \App\Support\Site::mediaUrl($siteSettings['favicon'] ?? null, 'assets/imgs/logo/favicon.png') }}">
<noscript><style>.photo-controls{display:none!important}</style></noscript>
<link rel="stylesheet" href="{{ asset('assets/homepage/home.css') }}?v=13">
@include('partials.navigation-speculation')
<link rel="stylesheet" href="{{ asset('assets/css/public-dock.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('assets/css/public-header.css') }}?v=2">
</head>
<body id="top" data-alvino-endpoint="{{ url('/api/v1/alvino') }}">
<a class="skip" href="#content">{{ PublicLanguage::text('رفتن به محتوا', 'Skip to content') }}</a>
@include('partials.public-header')
<main id="content">
  <section class="hero wrap" aria-labelledby="hero-title">
    <div class="hero-track" id="fold-track">
    <div class="hero-main" id="fold-hero" data-motion-hero>
      <figure class="hero-media" id="fold-view">
        <img id="hero-photo" src="{{ asset('assets/homepage/hero-open.webp') }}" alt="{{ PublicLanguage::text('درب آکاردئونی آلومینیومی با لنگه‌های جمع‌شده کنار دهانه، رو به حیاط', 'Aluminium folding door with glazed panels stacked beside the garden opening') }}" width="1536" height="1024" fetchpriority="high">
        <canvas id="fold-canvas" width="1536" height="1024" aria-hidden="true"></canvas>
        <figcaption><span>{{ PublicLanguage::text('درب آکاردئونی آلومینیومی', 'Aluminium folding door') }}</span><bdi lang="en" dir="ltr">FOLDING SYSTEM</bdi></figcaption>
      </figure>
      <img id="photo-clean" src="{{ asset('assets/homepage/hero-closed.webp') }}" alt="" hidden>
      <div class="hero-copy">
        <p class="eyebrow">{{ PublicLanguage::text('طراحی، ساخت و نصب سیستم‌های آلومینیومی', 'Aluminium systems, designed and installed') }}</p>
        <h1 id="hero-title">{{ PublicLanguage::text('درب‌های آکاردئونی', 'Folding doors') }}<br><span>{{ PublicLanguage::text('برای بازشوهای عریض', 'for wide openings') }}</span></h1>
        <p class="hero-summary">{{ PublicLanguage::text('لنگه‌ها کنار هم جمع می‌شوند و دهانه را باز می‌گذارند. آلوین سیستم آکاردئونی را برای ابعاد پروژه‌ی شما طراحی، تولید و نصب می‌کند.', 'The glazed panels fold to the side and open up the full span. ALWIN designs, builds, and installs the system to fit your project.') }}</p>
        <div class="hero-actions"><a class="button inverse" href="#systems">{{ PublicLanguage::text('مشاهده سیستم‌ها', 'Explore systems') }} <span aria-hidden="true">←</span></a><a class="play-link" href="#fold-demo" id="hero-show-fold"><span class="play-icon" aria-hidden="true"></span> {{ PublicLanguage::text('نحوه بازشدن', 'See it open') }}</a></div>
      </div>
      <section class="photo-controls" id="fold-demo" aria-labelledby="photo-controls-title">
        <div><h2 id="photo-controls-title">{{ PublicLanguage::text('درب آکاردئونی', 'Folding door') }}</h2><p id="fold-instruction">{{ PublicLanguage::text('برای باز کردن درب، اسکرول کنید', 'Scroll to open the door') }}</p></div>
        <div class="photo-scrubber">
          <input id="fold-position" type="range" min="0" max="100" value="0" aria-label="{{ PublicLanguage::text('میزان باز شدن درب', 'Door opening') }}" aria-valuetext="{{ PublicLanguage::text('بسته', 'Closed') }}" dir="{{ PublicLanguage::text('rtl', 'ltr') }}">
          <button type="button" class="fold-toggle" id="fold-toggle">{{ PublicLanguage::text('باز کردن', 'Open') }}</button>
        </div>
      </section>
      <section class="hero-assistant" aria-labelledby="hero-assistant-title">
        <div class="hero-assistant-head">
          <span class="frame-avatar hero-avatar" aria-hidden="true">@include('pages.home-avatar')</span>
          <div class="hero-assistant-intro"><h2 id="hero-assistant-title">{{ PublicLanguage::text('با آلوینو بپرسید', 'Ask Alvino') }}</h2><p>{{ PublicLanguage::text('راهنمای آلوین برای انتخاب سیستم و استعلام', 'ALWIN’s product and quotation guide') }}</p></div>
          <button type="button" class="hero-tour-button" id="hero-tour-open" hidden>{{ PublicLanguage::text('راهنمای سایت', 'Site tour (Persian audio)') }}</button>
        </div>
        <form class="hero-composer" id="hero-assistant-form" hidden>
          <label class="sr-only" for="hero-assistant-input">{{ PublicLanguage::text('سؤال شما از آلوینو', 'Your question for Alvino') }}</label>
          <input id="hero-assistant-input" type="text" autocomplete="off" required maxlength="500" enterkeyhint="send" placeholder="{{ PublicLanguage::text('برای دهانه‌ی من چه سیستمی مناسبه؟', 'Which system fits my opening?') }}">
          <button type="submit" id="hero-assistant-send" aria-label="{{ PublicLanguage::text('ارسال سؤال از هیرو', 'Send your question') }}"><span class="send-arrow" aria-hidden="true"></span></button>
        </form>
        <div class="hero-questions" id="hero-questions" aria-label="{{ PublicLanguage::text('سؤال‌های پیشنهادی آلوینو', 'Suggested questions for Alvino') }}" hidden>
          <button type="button">{{ PublicLanguage::text('آکاردئونی یا لیفت‌اند‌اسلاید؟', 'Folding or lift-and-slide?') }}</button>
          <button type="button">{{ PublicLanguage::text('چطور قیمت بگیرم؟', 'How can I get a quote?') }}</button>
        </div>
      </section>
    </div>
    </div>
    <div class="service-strip" aria-label="{{ PublicLanguage::text('خدمات آلوین', 'ALWIN services') }}">
      <div><i class="service-icon measure" aria-hidden="true"></i><span>{{ PublicLanguage::text('بازدید و اندازه‌گیری', 'Site visit and measurement') }}</span></div>
      <div><i class="service-icon draft" aria-hidden="true"></i><span>{{ PublicLanguage::text('طراحی مطابق ابعاد پروژه', 'Made-to-measure design') }}</span></div>
      <div><i class="service-icon install" aria-hidden="true"></i><span>{{ PublicLanguage::text('ساخت و نصب تخصصی', 'Manufacture and installation') }}</span></div>
      <div><i class="service-icon support" aria-hidden="true"></i><span>{{ PublicLanguage::text('گارانتی و خدمات پس از فروش', 'Warranty and after-sales support') }}</span></div>
    </div>
  </section>

  <section class="wrap systems-section" id="systems" aria-labelledby="systems-title">
    <header class="section-head">
      <div><p class="eyebrow">{{ PublicLanguage::text('درب، پنجره و نمای شیشه‌ای', 'Glazed doors, windows, and façades') }}</p><h2 id="systems-title">{{ PublicLanguage::text('سیستم‌های آلوین', 'ALWIN systems') }}</h2></div>
      <a class="text-link" href="#operation">{{ PublicLanguage::text('مشاهده هر ۹ سیستم', 'See all nine systems') }} <span aria-hidden="true">←</span></a>
    </header>
    <div class="system-grid">
      <article class="system-card feature-card" id="folding-system">
        <div class="system-card-media">    <img src="{{ asset('assets/homepage/folding.webp') }}" alt="بازشوی آکاردئونی با آلوینو آلومینیومی تیره" width="840" height="560" loading="lazy"></div>
        <div class="system-copy"><bdi class="system-en" lang="en" dir="ltr">FOLDING</bdi><h3>{{ PublicLanguage::text('سیستم آکاردئونی', 'Folding system') }}</h3><p>{{ PublicLanguage::text('برای بازکردن بخش بزرگی از دهانه، از تراس و حیاط تا فضاهای تجاری.', 'Open up a wide span for terraces, gardens, and commercial spaces.') }}</p><a class="text-link" href="#operation" data-show="fold">{{ PublicLanguage::text('مشاهده عملکرد', 'See how it works') }} <span aria-hidden="true">←</span></a></div>
      </article>
      <article class="system-card secondary-card" id="lift-slide-system">
        <div class="system-card-media">    <img src="{{ asset('assets/homepage/lift-slide.webp') }}" alt="درب شیشه‌ای لیفت‌اند‌اسلاید در یک دهانه عریض" width="900" height="600" loading="lazy"></div>
        <div class="system-copy"><bdi class="system-en" lang="en" dir="ltr">LIFT &amp; SLIDE</bdi><h3>{{ PublicLanguage::text('لیفت‌اند‌اسلاید', 'Lift & Slide') }}</h3><p>{{ PublicLanguage::text('لنگه‌های بزرگ شیشه‌ای که پس از بالا آمدن روی ریل حرکت می‌کنند.', 'Large glazed panels lift onto the track and slide open.') }}</p><a class="text-link" href="#operation" data-show="lift">{{ PublicLanguage::text('مشاهده عملکرد', 'See how it works') }} <span aria-hidden="true">←</span></a></div>
      </article>
      <article class="system-card secondary-card" id="curtain-wall-system">
        <div class="system-card-media">    <img src="{{ asset('assets/homepage/curtain-wall.webp') }}" alt="نمای شیشه‌ای کرتین‌وال با شبکه پروفیل آلومینیومی" width="900" height="600" loading="lazy"></div>
        <div class="system-copy"><bdi class="system-en" lang="en" dir="ltr">CURTAIN WALL</bdi><h3>{{ PublicLanguage::text('نمای کرتین‌وال', 'Curtain Wall') }}</h3><p>{{ PublicLanguage::text('نمای شیشه‌ای ساختمان با سازه آلومینیومی و تقسیم‌بندی متناسب با پروژه.', 'A glazed façade with an aluminium frame configured for the project.') }}</p><a class="text-link" href="#operation" data-show="curtain">{{ PublicLanguage::text('مشاهده مراحل نصب', 'See installation steps') }} <span aria-hidden="true">←</span></a></div>
      </article>
    </div>
  </section>

  <section class="operation-section" id="operation" aria-labelledby="operation-title">
    <div class="wrap">
      <header class="section-head"><div><p class="eyebrow">{{ PublicLanguage::text('مقایسه مدل‌ها', 'Compare systems') }}</p><h2 id="operation-title">{{ PublicLanguage::text('هر سیستم چطور کار می‌کند؟', 'How does each system work?') }}</h2></div><p class="head-note">{{ PublicLanguage::text('یک مدل انتخاب کنید تا حرکت لنگه‌ها یا مراحل نصب را ببینید.', 'Choose a system to see how it opens or how it is installed.') }}</p></header>
      <div class="operation-layout">
        <div class="model-picker" id="model-picker" role="group" aria-label="انتخاب سیستم درب و پنجره"></div>
        <div class="motion-panel" aria-labelledby="model-title">
          <div class="motion-top"><div><bdi class="system-en" lang="en" dir="ltr" id="model-en">FOLDING</bdi><h3 id="model-title">{{ PublicLanguage::text('سیستم آکاردئونی', 'Folding system') }}</h3></div><span class="motion-label" id="motion-label">نمایش بازشو</span></div>
          <div class="motion-stage" id="motion-stage">
            <canvas id="motion-canvas" width="720" height="330" role="img" aria-label="نمای شماتیک بازشدن سیستم آکاردئونی"></canvas>
          </div>
          <div class="motion-progress" id="motion-steps" hidden aria-label="مراحل نصب کرتین‌وال">
            <span>۱. پروفیل‌های عمودی</span><span>۲. پروفیل‌های افقی</span><span>۳. نصب شیشه‌ها</span>
          </div>
          <p class="motion-description" id="model-description">لنگه‌های متصل به هم کنار دهانه جمع می‌شوند. مناسب فضاهایی که به بازشوی وسیع نیاز دارند.</p>
          <p class="sr-only" id="motion-status" role="status"></p>
          <div class="motion-actions"><button class="button outline" id="motion-play" type="button"><span class="play-icon" aria-hidden="true"></span><span id="motion-play-label">{{ PublicLanguage::text('پخش حرکت', 'Play motion') }}</span></button><a class="text-link quote-trigger" href="/contact" id="model-quote">استعلام این سیستم <span aria-hidden="true">←</span></a></div>
        </div>
      </div>
      <noscript><p>{{ PublicLanguage::text('برای مشاهده موشن سیستم‌ها، فایل را در مرورگری باز کنید که جاوااسکریپت فعال باشد.', 'Enable JavaScript to view the system animations.') }}</p></noscript>
      <div class="other-products"><span>{{ PublicLanguage::text('به دنبال مدل‌های UPVC یا توری پنجره هستید؟', 'Looking for uPVC models or window screens?') }}</span><a class="text-link" href="/products">{{ PublicLanguage::text('کاتالوگ فعلی آلوین', 'ALWIN catalogue') }} <span aria-hidden="true" class="diag-arrow out"></span></a></div>
    </div>
  </section>

  <section class="wrap projects-section" id="projects" aria-labelledby="projects-title">
    <header class="section-head"><div><p class="eyebrow">{{ PublicLanguage::text('نمونه‌کارهای آلوین', 'Selected ALWIN work') }}</p><h2 id="projects-title">{{ PublicLanguage::english() ? 'Completed projects' : ($blocks['work_title'] ?? 'پروژه‌های اجراشده') }}</h2></div><a class="text-link" href="/projects">{{ PublicLanguage::english() ? 'All projects' : ($blocks['work_all_button'] ?? 'همه پروژه‌ها') }} <span aria-hidden="true">←</span></a></header>
    <div class="project-grid">
      @foreach ($projects as $project)
        <a class="project-card" href="{{ route('projects.show', $project) }}">
          <span class="project-media">
            @if ($project->image)
              <img src="{{ $project->image->publicUrl() }}" alt="{{ $project->alt_text ?: $project->title }}" width="720" height="540" loading="lazy">
            @endif
          </span>
          <div><span>{{ $project->location }}</span><h3>{{ $project->title }}</h3></div>
        </a>
      @endforeach
    </div>
    @if ($partners->isNotEmpty())
      <div class="clients"><h3>{{ PublicLanguage::english() ? 'Selected clients' : ($blocks['clients_marquee_title'] ?? 'برخی از مشتریان آلوین') }}</h3>
        <ul aria-label="{{ PublicLanguage::text('مشتریان آلوین', 'ALWIN clients') }}">
          @foreach ($partners as $partner)
            @if ($partner->image)
              <li><img src="{{ $partner->image->publicUrl() }}" alt="{{ $partner->alt_text ?: $partner->name }}" width="180" height="82" loading="lazy"></li>
            @endif
          @endforeach
        </ul>
      </div>
    @endif
  </section>

  <section class="wrap contact-section" id="contact" aria-labelledby="contact-title">
    <div class="contact-band"><div><p class="eyebrow">{{ PublicLanguage::text('مشاوره و برآورد پروژه', 'Project advice and estimates') }}</p><h2 id="contact-title">{{ PublicLanguage::text('برای پروژه‌تان استعلام بگیرید', 'Get a quote for your project') }}</h2><p>{{ PublicLanguage::text('مدل و ابعاد تقریبی را وارد کنید یا درباره انتخاب سیستم با کارشناسان آلوین تماس بگیرید.', 'Enter the system and approximate dimensions, or speak to ALWIN for help choosing.') }}</p></div><div class="contact-actions"><a class="button inverse quote-trigger" href="/contact">{{ PublicLanguage::text('آماده‌کردن استعلام', 'Prepare a quote request') }} <span aria-hidden="true" class="diag-arrow"></span></a><a class="button on-dark" href="tel:+989909777090"><span class="icon-phone" aria-hidden="true"></span><bdi dir="ltr">۰۹۹۰۹۷۷۷۰۹۰</bdi></a></div></div>
  </section>
</main>
<footer class="site-footer">
  <div class="wrap"><div class="footer-main"><div><a class="brand" href="#top" aria-label="{{ PublicLanguage::text('آلوین، ابتدای صفحه', 'ALWIN, back to top') }}"><img src="{{ \App\Support\Site::mediaUrl($siteSettings['logo'] ?? null, 'assets/img/brand/logo.png') }}" alt="{{ PublicLanguage::text('آلوین', 'ALWIN') }}" width="155" height="46" loading="lazy"></a><p>{{ PublicLanguage::text('طراحی، تولید و نصب درب و پنجره و نمای شیشه‌ای', 'Design, manufacture, and installation of glazed doors, windows, and façades') }}</p></div><div><h2>{{ PublicLanguage::text('دسترسی سریع', 'Quick links') }}</h2><ul><li><a href="#systems">{{ PublicLanguage::text('سیستم‌ها', 'Systems') }}</a></li><li><a href="#projects">{{ PublicLanguage::text('پروژه‌ها', 'Projects') }}</a></li><li><a href="/about">{{ PublicLanguage::text('درباره آلوین', 'About ALWIN') }}</a></li><li><a href="/articles">{{ PublicLanguage::text('مقالات', 'Articles') }}</a></li></ul></div><div><h2>{{ PublicLanguage::text('ارتباط با آلوین', 'Contact ALWIN') }}</h2><ul><li><a href="tel:+989909777090"><bdi dir="ltr">۰۹۹۰۹۷۷۷۰۹۰</bdi></a></li><li><a href="mailto:info@alwinco.ir"><bdi dir="ltr">info@alwinco.ir</bdi></a></li><li>{{ PublicLanguage::text('تهران، بزرگراه اشرفی اصفهانی، ابتدای جلال آل‌احمد، پلاک ۱۸۲، ساختمان آوند، طبقه ۵', 'Avand Building, 5th floor, No. 182, Jalal Al-e Ahmad and Ashrafi Esfahani, Tehran') }}</li></ul></div></div><div class="footer-bottom"><span>{{ PublicLanguage::text('© آلوین. همه حقوق محفوظ است.', '© ALWIN. All rights reserved.') }}</span><a href="#top">{{ PublicLanguage::text('ابتدای صفحه', 'Back to top') }} <span aria-hidden="true">↑</span></a></div></div>
</footer>

@include('partials.public-dock')
<button class="assistant-launch" id="assistant-launch" type="button" aria-label="{{ PublicLanguage::text('باز کردن گفت‌وگو با آلوینو', 'Open Alvino chat') }}" aria-expanded="false" aria-controls="assistant-panel" hidden>
  <span class="frame-avatar launch-avatar" aria-hidden="true">@include('pages.home-avatar')</span><span class="assistant-launch-label">{{ PublicLanguage::text('آلوینو', 'Alvino') }}</span>
</button>
<aside class="assistant-panel" id="assistant-panel" aria-labelledby="assistant-title" hidden>
  <header class="assistant-header">
    <span class="frame-avatar panel-avatar" aria-hidden="true">@include('pages.home-avatar')</span>
    <div><h2 id="assistant-title">{{ PublicLanguage::text('آلوینو، دستیار آلوین', 'Alvino, the ALWIN assistant') }}</h2><p id="assistant-mode">{{ PublicLanguage::text('راهنمای محصولات و استعلام', 'Products and quotations') }}</p></div>
    <button class="assistant-guide" type="button" id="panel-tour-open">{{ PublicLanguage::text('راهنمای سایت', 'Site tour (Persian audio)') }}</button>
    <button class="assistant-close" type="button" id="assistant-close" aria-label="{{ PublicLanguage::text('بستن دستیار', 'Close assistant') }}">×</button>
  </header>
  <div class="assistant-content">
    <div class="assistant-thread" id="assistant-thread" role="log" aria-label="{{ PublicLanguage::text('گفت‌وگو با آلوینو', 'Chat with Alvino') }}" aria-live="polite" aria-relevant="additions text" tabindex="0">
      <div class="message assistant-reply"><p>{{ PublicLanguage::text('سلام! بگو برای چه فضایی دنبال در یا پنجره‌ای. اگر عرض تقریبی دهانه و اولویتت رو هم بگی، می‌تونم دقیق‌تر راهنمایی‌ات کنم.', 'Hi! Tell me where the door or window will go. The approximate opening width and your priorities help me narrow it down.') }}</p></div>
    </div>
    <p class="assistant-status" id="assistant-status" role="status" hidden></p>
    <div class="assistant-prompts" aria-label="{{ PublicLanguage::text('سؤال‌های پیشنهادی', 'Suggested questions') }}">
      <button type="button">{{ PublicLanguage::text('برای یه بالکن باریک چی بهتره؟', 'What works for a narrow balcony?') }}</button>
      <button type="button">{{ PublicLanguage::text('آکاردئونی یا لیفت‌اند‌اسلاید؟', 'Folding or lift-and-slide?') }}</button>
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
<div id="tour-spotlight" class="tour-spotlight" aria-hidden="true" hidden></div>
<div id="tour-mascot" class="tour-mascot" aria-hidden="true" hidden>@include('pages.home-avatar')</div>
<audio id="tour-voice" preload="none"></audio>
<aside class="tour-panel" id="tour-panel" lang="fa" dir="rtl" aria-labelledby="tour-title" hidden>
  <div class="tour-heading">
    <span class="frame-avatar tour-avatar" aria-hidden="true">@include('pages.home-avatar')</span>
    <div class="tour-copy" aria-live="polite"><p class="tour-count" id="tour-count" hidden></p><h2 id="tour-title" tabindex="-1">سلام، من آلوینو‌ام!</h2><p id="tour-description">می‌خواید توی چند قدم ببینیم از کجا مدل مناسب رو پیدا کنید و چطور قیمت بگیرید؟</p></div>
    <button class="tour-sound" id="tour-sound" type="button" aria-pressed="true" aria-label="پخش صدای معرفی" title="صدای راهنما"><span class="sound-icon" aria-hidden="true"><i></i><b></b><em></em></span></button>
    <button class="tour-close" id="tour-close" type="button" aria-label="{{ PublicLanguage::text('بستن راهنمای سایت', 'Close site tour') }}">×</button>
  </div>
  <p id="tour-voice-status" class="sr-only" role="status"></p>
  <div class="tour-actions">
    <button type="button" class="tour-back" id="tour-back" hidden>{{ PublicLanguage::text('قبلی', 'Previous') }}</button>
    <a id="tour-target" class="tour-target" href="#systems" hidden></a>
    <button id="tour-next" class="button primary" type="button">شروع تور با صدا <span aria-hidden="true">←</span></button>
    <button id="tour-chat" class="tour-chat" type="button">{{ PublicLanguage::text('گفت‌وگو با آلوینو', 'Chat with Alvino') }}</button>
  </div>
</aside>

<dialog id="quote-dialog" aria-labelledby="quote-title">
  <div class="dialog-head"><h2 id="quote-title">{{ PublicLanguage::english() ? 'Project quote request' : ($calculatorCopy['calc_title'] ?? 'استعلام قیمت پروژه') }}</h2><button class="close-dialog" type="button" aria-label="{{ PublicLanguage::text('بستن', 'Close') }}" id="quote-close">×</button></div>
  <p>{{ PublicLanguage::text('مشخصات را وارد کنید تا متن درخواست برای ارسال به ایمیل آلوین آماده شود.', 'Enter the project details to prepare an email to ALWIN.') }}</p>
  <form id="quote-form">
    <label for="quote-model">{{ PublicLanguage::text('سیستم موردنظر', 'System') }}</label><select id="quote-model" name="model"><option value="">{{ PublicLanguage::text('برای انتخاب مدل مشاوره می‌خواهم', 'Help me choose a system') }}</option></select>
    <fieldset><legend>{{ PublicLanguage::text('ابعاد تقریبی دهانه به سانتی‌متر، در صورت اطلاع', 'Approximate opening dimensions in centimetres, if known') }}</legend><div class="dimensions"><div><label for="quote-width">{{ PublicLanguage::text('عرض', 'Width') }}</label><input id="quote-width" name="width" inputmode="decimal" maxlength="9" placeholder="{{ PublicLanguage::text('مثلاً ۳۲۰', 'e.g. 320') }}"></div><div><label for="quote-height">{{ PublicLanguage::text('ارتفاع', 'Height') }}</label><input id="quote-height" name="height" inputmode="decimal" maxlength="9" placeholder="{{ PublicLanguage::text('مثلاً ۲۴۰', 'e.g. 240') }}"></div></div></fieldset>
    <label for="quote-notes">{{ PublicLanguage::text('توضیحات پروژه', 'Project details') }} <span>{{ PublicLanguage::text('اختیاری', 'Optional') }}</span></label><textarea id="quote-notes" name="notes" rows="3" maxlength="600" placeholder="{{ PublicLanguage::text('شهر پروژه، تعداد دهانه‌ها یا نیاز به بازدید', 'Location, number of openings, or whether you need a site visit') }}"></textarea>
    <div class="dialog-actions"><button class="button primary" type="submit">{{ PublicLanguage::text('بازکردن برنامه ایمیل', 'Open email app') }} <span aria-hidden="true" class="diag-arrow"></span></button><a class="text-link" href="/products">{{ PublicLanguage::text('محاسبه‌گر سایت آلوین', 'ALWIN estimate calculator') }} <span aria-hidden="true" class="diag-arrow out"></span></a></div>
  </form>
</dialog>
<script src="{{ asset('assets/homepage/home.js') }}?v=2" defer></script>
</body>
</html>
