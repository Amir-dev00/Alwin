<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#102637">
<meta name="description" content="{{ $page?->seo_description ?: 'آلوین، طراحی، ساخت و نصب سیستم‌های آکاردئونی، لیفت‌اند‌اسلاید و نمای کرتین‌وال. مشاهده عملکرد سیستم‌ها و استعلام قیمت پروژه.' }}">
<title>{{ $page?->seo_title ?: 'آلوین | سیستم‌های آلومینیومی درب، پنجره و نما' }}</title>
<link rel="canonical" href="{{ url()->current() }}">
<link rel="icon" href="{{ \App\Support\Site::mediaUrl($siteSettings['favicon'] ?? null, 'assets/imgs/logo/favicon.png') }}">
<noscript><style>.photo-controls{display:none!important}</style></noscript>
<link rel="stylesheet" href="{{ asset('assets/homepage/home.css') }}">
@include('partials.navigation-speculation')
</head>
<body id="top" data-alvino-endpoint="{{ url('/api/v1/alvino') }}">
<a class="skip" href="#content">رفتن به محتوا</a>
<header class="site-header">
  <div class="wrap header-inner">
    <a class="brand" href="#top" aria-label="آلوین، صفحه اول"><img src="{{ \App\Support\Site::mediaUrl($siteSettings['logo'] ?? null, 'assets/img/brand/logo.png') }}" alt="آلوین" width="155" height="46"></a>
    <div class="header-actions">
      <a class="header-phone" href="tel:+989909777090" aria-label="تماس با آلوین، ۰۹۹۰۹۷۷۷۰۹۰"><span class="icon-phone" aria-hidden="true"></span><bdi dir="ltr">۰۹۹۰۹۷۷۷۰۹۰</bdi></a>
      <a class="button primary quote-trigger" href="/contact">استعلام قیمت <span aria-hidden="true" class="diag-arrow"></span></a>
    </div>
  </div>
</header>
<main id="content">
  <section class="hero wrap" aria-labelledby="hero-title">
    <div class="hero-track" id="fold-track">
    <div class="hero-main" id="fold-hero" data-motion-hero>
      <div class="hero-copy">
        <p class="eyebrow">طراحی، ساخت و نصب سیستم‌های آلومینیومی</p>
        <h1 id="hero-title">درب‌های آکاردئونی<br><span>برای بازشوهای عریض</span></h1>
        <p class="hero-summary">لنگه‌ها کنار هم جمع می‌شوند و دهانه را باز می‌گذارند. آلوین سیستم آکاردئونی را برای ابعاد پروژه‌ی شما طراحی، تولید و نصب می‌کند.</p>
        <div class="hero-actions"><a class="button inverse" href="#systems">مشاهده سیستم‌ها <span aria-hidden="true">←</span></a><a class="play-link" href="#fold-demo" id="hero-show-fold"><span class="play-icon" aria-hidden="true"></span> نحوه بازشدن</a></div>
      </div>
      <section class="photo-controls" id="fold-demo" aria-labelledby="photo-controls-title">
        <div><h2 id="photo-controls-title">درب آکاردئونی</h2><p id="fold-instruction">برای باز کردن درب، اسکرول کنید</p></div>
        <div class="photo-scrubber">
          <input id="fold-position" type="range" min="0" max="100" value="0" aria-label="میزان باز شدن درب" aria-valuetext="بسته" dir="rtl">
          <button type="button" class="fold-toggle" id="fold-toggle">باز کردن</button>
        </div>
      </section>
      <section class="hero-assistant" aria-labelledby="hero-assistant-title">
        <div class="hero-assistant-head">
          <span class="frame-avatar hero-avatar" aria-hidden="true">@include('pages.home-avatar')</span>
          <div class="hero-assistant-intro"><h2 id="hero-assistant-title">با آلوینو بپرسید</h2><p>راهنمای آلوین برای انتخاب سیستم و استعلام</p></div>
          <button type="button" class="hero-tour-button" id="hero-tour-open" hidden>راهنمای سایت</button>
        </div>
        <form class="hero-composer" id="hero-assistant-form" hidden>
          <label class="sr-only" for="hero-assistant-input">سؤال شما از آلوینو</label>
          <input id="hero-assistant-input" type="text" autocomplete="off" required maxlength="500" enterkeyhint="send" placeholder="برای دهانه‌ی من چه سیستمی مناسبه؟">
          <button type="submit" id="hero-assistant-send" aria-label="ارسال سؤال از هیرو"><span class="send-arrow" aria-hidden="true"></span></button>
        </form>
        <div class="hero-questions" id="hero-questions" aria-label="سؤال‌های پیشنهادی آلوینو" hidden>
          <button type="button">آکاردئونی یا لیفت‌اند‌اسلاید؟</button>
          <button type="button">چطور قیمت بگیرم؟</button>
        </div>
      </section>
      <figure class="hero-media" id="fold-view">
        <img id="hero-photo" src="{{ asset('assets/homepage/hero-open.webp') }}" alt="درب آکاردئونی آلومینیومی با لنگه‌های جمع‌شده کنار دهانه، رو به حیاط" width="1536" height="1024" fetchpriority="high">
        <canvas id="fold-canvas" width="1536" height="1024" aria-hidden="true"></canvas>
        <figcaption><span>درب آکاردئونی آلومینیومی</span><bdi lang="en" dir="ltr">FOLDING SYSTEM</bdi></figcaption>
      </figure>
      <img id="photo-clean" src="{{ asset('assets/homepage/hero-closed.webp') }}" alt="" hidden>
    </div>
    </div>
    <div class="service-strip" aria-label="خدمات آلوین">
      <div><i class="service-icon measure" aria-hidden="true"></i><span>بازدید و اندازه‌گیری</span></div>
      <div><i class="service-icon draft" aria-hidden="true"></i><span>طراحی مطابق ابعاد پروژه</span></div>
      <div><i class="service-icon install" aria-hidden="true"></i><span>ساخت و نصب تخصصی</span></div>
      <div><i class="service-icon support" aria-hidden="true"></i><span>گارانتی و خدمات پس از فروش</span></div>
    </div>
  </section>

  <section class="wrap systems-section" id="systems" aria-labelledby="systems-title">
    <header class="section-head">
      <div><p class="eyebrow">درب، پنجره و نمای شیشه‌ای</p><h2 id="systems-title">سیستم‌های آلوین</h2></div>
      <a class="text-link" href="#operation">مشاهده هر ۹ سیستم <span aria-hidden="true">←</span></a>
    </header>
    <div class="system-grid">
      <article class="system-card feature-card">
        <div class="system-card-media">    <img src="{{ asset('assets/homepage/folding.webp') }}" alt="بازشوی آکاردئونی با آلوینو آلومینیومی تیره" width="840" height="560" loading="lazy"></div>
        <div class="system-copy"><bdi class="system-en" lang="en" dir="ltr">FOLDING</bdi><h3>سیستم آکاردئونی</h3><p>برای بازکردن بخش بزرگی از دهانه، از تراس و حیاط تا فضاهای تجاری.</p><a class="text-link" href="#operation" data-show="fold">مشاهده عملکرد <span aria-hidden="true">←</span></a></div>
      </article>
      <article class="system-card secondary-card">
        <div class="system-card-media">    <img src="{{ asset('assets/homepage/lift-slide.webp') }}" alt="درب شیشه‌ای لیفت‌اند‌اسلاید در یک دهانه عریض" width="900" height="600" loading="lazy"></div>
        <div class="system-copy"><bdi class="system-en" lang="en" dir="ltr">LIFT &amp; SLIDE</bdi><h3>لیفت‌اند‌اسلاید</h3><p>لنگه‌های بزرگ شیشه‌ای که پس از بالا آمدن روی ریل حرکت می‌کنند.</p><a class="text-link" href="#operation" data-show="lift">مشاهده عملکرد <span aria-hidden="true">←</span></a></div>
      </article>
      <article class="system-card secondary-card">
        <div class="system-card-media">    <img src="{{ asset('assets/homepage/curtain-wall.webp') }}" alt="نمای شیشه‌ای کرتین‌وال با شبکه پروفیل آلومینیومی" width="900" height="600" loading="lazy"></div>
        <div class="system-copy"><bdi class="system-en" lang="en" dir="ltr">CURTAIN WALL</bdi><h3>نمای کرتین‌وال</h3><p>نمای شیشه‌ای ساختمان با سازه آلومینیومی و تقسیم‌بندی متناسب با پروژه.</p><a class="text-link" href="#operation" data-show="curtain">مشاهده مراحل نصب <span aria-hidden="true">←</span></a></div>
      </article>
    </div>
  </section>

  <section class="operation-section" id="operation" aria-labelledby="operation-title">
    <div class="wrap">
      <header class="section-head"><div><p class="eyebrow">مقایسه مدل‌ها</p><h2 id="operation-title">هر سیستم چطور کار می‌کند؟</h2></div><p class="head-note">یک مدل انتخاب کنید تا حرکت لنگه‌ها یا مراحل نصب را ببینید.</p></header>
      <div class="operation-layout">
        <div class="model-picker" id="model-picker" role="group" aria-label="انتخاب سیستم درب و پنجره"></div>
        <div class="motion-panel" aria-labelledby="model-title">
          <div class="motion-top"><div><bdi class="system-en" lang="en" dir="ltr" id="model-en">FOLDING</bdi><h3 id="model-title">سیستم آکاردئونی</h3></div><span class="motion-label" id="motion-label">نمایش بازشو</span></div>
          <div class="motion-stage" id="motion-stage">
            <canvas id="motion-canvas" width="720" height="330" role="img" aria-label="نمای شماتیک بازشدن سیستم آکاردئونی"></canvas>
          </div>
          <div class="motion-progress" id="motion-steps" hidden aria-label="مراحل نصب کرتین‌وال">
            <span>۱. پروفیل‌های عمودی</span><span>۲. پروفیل‌های افقی</span><span>۳. نصب شیشه‌ها</span>
          </div>
          <p class="motion-description" id="model-description">لنگه‌های متصل به هم کنار دهانه جمع می‌شوند. مناسب فضاهایی که به بازشوی وسیع نیاز دارند.</p>
          <p class="sr-only" id="motion-status" role="status"></p>
          <div class="motion-actions"><button class="button outline" id="motion-play" type="button"><span class="play-icon" aria-hidden="true"></span><span id="motion-play-label">پخش حرکت</span></button><a class="text-link quote-trigger" href="/contact" id="model-quote">استعلام این سیستم <span aria-hidden="true">←</span></a></div>
        </div>
      </div>
      <noscript><p>برای مشاهده موشن سیستم‌ها، فایل را در مرورگری باز کنید که جاوااسکریپت فعال باشد.</p></noscript>
      <div class="other-products"><span>به دنبال مدل‌های UPVC یا توری پنجره هستید؟</span><a class="text-link" href="/products">کاتالوگ فعلی آلوین <span aria-hidden="true" class="diag-arrow out"></span></a></div>
    </div>
  </section>

  <section class="wrap projects-section" id="projects" aria-labelledby="projects-title">
    <header class="section-head"><div><p class="eyebrow">نمونه‌کارهای آلوین</p><h2 id="projects-title">{{ $blocks['work_title'] ?? 'پروژه‌های اجراشده' }}</h2></div><a class="text-link" href="/projects">{{ $blocks['work_all_button'] ?? 'همه پروژه‌ها' }} <span aria-hidden="true">←</span></a></header>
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
      <div class="clients"><h3>{{ $blocks['clients_marquee_title'] ?? 'برخی از مشتریان آلوین' }}</h3>
        <ul aria-label="مشتریان آلوین">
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
    <div class="contact-band"><div><p class="eyebrow">مشاوره و برآورد پروژه</p><h2 id="contact-title">برای پروژه‌تان استعلام بگیرید</h2><p>مدل و ابعاد تقریبی را وارد کنید یا درباره انتخاب سیستم با کارشناسان آلوین تماس بگیرید.</p></div><div class="contact-actions"><a class="button inverse quote-trigger" href="/contact">آماده‌کردن استعلام <span aria-hidden="true" class="diag-arrow"></span></a><a class="button on-dark" href="tel:+989909777090"><span class="icon-phone" aria-hidden="true"></span><bdi dir="ltr">۰۹۹۰۹۷۷۷۰۹۰</bdi></a></div></div>
  </section>
</main>
<footer class="site-footer">
  <div class="wrap"><div class="footer-main"><div><a class="brand" href="#top" aria-label="آلوین، ابتدای صفحه"><img src="{{ \App\Support\Site::mediaUrl($siteSettings['logo'] ?? null, 'assets/img/brand/logo.png') }}" alt="آلوین" width="155" height="46" loading="lazy"></a><p>طراحی، تولید و نصب درب و پنجره و نمای شیشه‌ای</p></div><div><h2>دسترسی سریع</h2><ul><li><a href="#systems">سیستم‌ها</a></li><li><a href="#projects">پروژه‌ها</a></li><li><a href="/about">درباره آلوین</a></li><li><a href="/articles">مقالات</a></li></ul></div><div><h2>ارتباط با آلوین</h2><ul><li><a href="tel:+989909777090"><bdi dir="ltr">۰۹۹۰۹۷۷۷۰۹۰</bdi></a></li><li><a href="mailto:info@alwinco.ir"><bdi dir="ltr">info@alwinco.ir</bdi></a></li><li>تهران، بزرگراه اشرفی اصفهانی، ابتدای جلال آل‌احمد، پلاک ۱۸۲، ساختمان آوند، طبقه ۵</li></ul></div></div><div class="footer-bottom"><span>© آلوین. همه حقوق محفوظ است.</span><a href="#top">ابتدای صفحه <span aria-hidden="true">↑</span></a></div></div>
</footer>

<div class="quick-bar">
  <nav class="dock" id="main-nav" aria-label="منوی اصلی">
    <a href="/products"><span class="dock-icon icon-system" aria-hidden="true"></span><span>محصولات</span></a>
    <a href="/projects"><span class="dock-icon icon-project" aria-hidden="true"></span><span>پروژه‌ها</span></a>
    <a href="/" class="dock-home" aria-label="خانه" aria-current="page">
      <span class="dock-home-glass" aria-hidden="true"></span>
      <svg class="dock-home-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
    </a>
    <a href="/articles"><span class="dock-icon icon-articles" aria-hidden="true"></span><span>مقالات</span></a>
    <a href="/contact"><span class="dock-icon icon-contact" aria-hidden="true"></span><span>تماس</span></a>
  </nav>
</div>
<button class="assistant-launch" id="assistant-launch" type="button" aria-label="باز کردن گفت‌وگو با آلوینو" aria-expanded="false" aria-controls="assistant-panel" hidden>
  <span class="frame-avatar launch-avatar" aria-hidden="true">@include('pages.home-avatar')</span><span class="assistant-launch-label">آلوینو</span>
</button>
<aside class="assistant-panel" id="assistant-panel" aria-labelledby="assistant-title" hidden>
  <header class="assistant-header">
    <span class="frame-avatar panel-avatar" aria-hidden="true">@include('pages.home-avatar')</span>
    <div><h2 id="assistant-title">آلوینو، دستیار آلوین</h2><p id="assistant-mode">راهنمای محصولات و استعلام</p></div>
    <button class="assistant-guide" type="button" id="panel-tour-open">راهنمای سایت</button>
    <button class="assistant-close" type="button" id="assistant-close" aria-label="بستن دستیار">×</button>
  </header>
  <div class="assistant-content">
    <div class="assistant-thread" id="assistant-thread" role="log" aria-label="گفت‌وگو با آلوینو" aria-live="polite" aria-relevant="additions text" tabindex="0">
      <div class="message assistant-reply"><p>سلام! بگو برای چه فضایی دنبال در یا پنجره‌ای. اگر عرض تقریبی دهانه و اولویتت رو هم بگی، می‌تونم دقیق‌تر راهنمایی‌ات کنم.</p></div>
    </div>
    <p class="assistant-status" id="assistant-status" role="status" hidden></p>
    <div class="assistant-prompts" aria-label="سؤال‌های پیشنهادی">
      <button type="button">برای یه بالکن باریک چی بهتره؟</button>
      <button type="button">آکاردئونی یا لیفت‌اند‌اسلاید؟</button>
      <button type="button">کرتین‌وال چطور نصب می‌شه؟</button>
      <button type="button">چطور قیمت بگیرم؟</button>
    </div>
  </div>
  <form class="assistant-composer" id="assistant-form">
    <label class="sr-only" for="assistant-input">سؤال شما از آلوینو</label>
    <input id="assistant-input" maxlength="500" required autocomplete="off" placeholder="سؤالتان را بنویسید…" enterkeyhint="send">
    <button type="submit" id="assistant-send" aria-label="ارسال سؤال"><span aria-hidden="true"></span></button>
  </form>
  <div class="assistant-tools" id="assistant-tools" hidden><button type="button" class="web-switch" id="assistant-web" aria-pressed="false">جست‌وجوی وب</button><span id="assistant-tools-hint">در صورت نیاز، آلوینو وب را هم بررسی می‌کند.</span></div>
  <p class="assistant-disclosure" id="assistant-disclosure" hidden>پاسخ آنلاین از طریق AvalAI آماده می‌شود. اطلاعات حساس وارد نکنید.</p>
</aside>
<div id="tour-spotlight" class="tour-spotlight" aria-hidden="true" hidden></div>
<div id="tour-mascot" class="tour-mascot" aria-hidden="true" hidden>@include('pages.home-avatar')</div>
<audio id="tour-voice" preload="none"></audio>
<aside class="tour-panel" id="tour-panel" aria-labelledby="tour-title" hidden>
  <div class="tour-heading">
    <span class="frame-avatar tour-avatar" aria-hidden="true">@include('pages.home-avatar')</span>
    <div class="tour-copy" aria-live="polite"><p class="tour-count" id="tour-count" hidden></p><h2 id="tour-title" tabindex="-1">سلام، من آلوینو‌ام!</h2><p id="tour-description">می‌خواید توی چند قدم ببینیم از کجا مدل مناسب رو پیدا کنید و چطور قیمت بگیرید؟</p></div>
    <button class="tour-sound" id="tour-sound" type="button" aria-pressed="true" aria-label="پخش صدای معرفی" title="صدای راهنما"><span class="sound-icon" aria-hidden="true"><i></i><b></b><em></em></span></button>
    <button class="tour-close" id="tour-close" type="button" aria-label="بستن راهنمای سایت">×</button>
  </div>
  <p id="tour-voice-status" class="sr-only" role="status"></p>
  <div class="tour-actions">
    <button type="button" class="tour-back" id="tour-back" hidden>قبلی</button>
    <a id="tour-target" class="tour-target" href="#systems" hidden></a>
    <button id="tour-next" class="button primary" type="button">شروع تور با صدا <span aria-hidden="true">←</span></button>
    <button id="tour-chat" class="tour-chat" type="button">گفت‌وگو با آلوینو</button>
  </div>
</aside>

<dialog id="quote-dialog" aria-labelledby="quote-title">
  <div class="dialog-head"><h2 id="quote-title">{{ $calculatorCopy['calc_title'] ?? 'استعلام قیمت پروژه' }}</h2><button class="close-dialog" type="button" aria-label="بستن" id="quote-close">×</button></div>
  <p>مشخصات را وارد کنید تا متن درخواست برای ارسال به ایمیل آلوین آماده شود.</p>
  <form id="quote-form">
    <label for="quote-model">سیستم موردنظر</label><select id="quote-model" name="model"><option value="">برای انتخاب مدل مشاوره می‌خواهم</option></select>
    <fieldset><legend>ابعاد تقریبی دهانه به سانتی‌متر، در صورت اطلاع</legend><div class="dimensions"><div><label for="quote-width">عرض</label><input id="quote-width" name="width" inputmode="decimal" maxlength="9" placeholder="مثلاً ۳۲۰"></div><div><label for="quote-height">ارتفاع</label><input id="quote-height" name="height" inputmode="decimal" maxlength="9" placeholder="مثلاً ۲۴۰"></div></div></fieldset>
    <label for="quote-notes">توضیحات پروژه <span>اختیاری</span></label><textarea id="quote-notes" name="notes" rows="3" maxlength="600" placeholder="شهر پروژه، تعداد دهانه‌ها یا نیاز به بازدید"></textarea>
    <div class="dialog-actions"><button class="button primary" type="submit">بازکردن برنامه ایمیل <span aria-hidden="true" class="diag-arrow"></span></button><a class="text-link" href="/products">محاسبه‌گر سایت آلوین <span aria-hidden="true" class="diag-arrow out"></span></a></div>
  </form>
</dialog>
<script src="{{ asset('assets/homepage/home.js') }}" defer></script>
</body>
</html>
