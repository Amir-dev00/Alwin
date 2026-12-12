@php use App\Support\PublicLanguage; @endphp
@php
    use App\Support\Site;
    $officePhones = Site::lines($siteSettings['office_phones'] ?? null, "021-44245247\n021-44245429\n021-44252799");
    $factoryPhones = Site::lines($siteSettings['factory_phones'] ?? null, "021-65583141\n021-65583140");
@endphp
<x-layouts.app :page="$page" cms-page="about" body-class="body-wrapper body-digital-agency body-about">
  <x-slot:styles>
    <link rel="stylesheet" href="{{ asset('assets/css/about.css') }}?v=1.3">
  </x-slot:styles>
  <x-slot:scripts>
    <script src="{{ asset('assets/js/about.js') }}?v=1.0" defer></script>
    <script src="{{ asset('assets/js/contact.js') }}?v=1.3" defer></script>
  </x-slot:scripts>

  @php
    $formCopy = [
        'err_name' => (PublicLanguage::english() ? 'Enter your full name.' : ($blocks['callback_err_name'] ?? 'نام را کامل وارد کنید.')),
        'err_phone' => (PublicLanguage::english() ? 'Enter a valid phone number.' : ($blocks['callback_err_phone'] ?? 'شماره تماس معتبر وارد کنید.')),
        'err_fix' => (PublicLanguage::english() ? 'Please correct the marked fields.' : ($blocks['callback_err_fix'] ?? 'لطفاً موارد مشخص‌شده را اصلاح کنید.')),
        'submitting' => (PublicLanguage::english() ? 'Sending…' : ($blocks['callback_submitting'] ?? 'در حال ثبت...')),
        'success' => (PublicLanguage::english() ? 'Request received. The ALWIN team will call you soon.' : ($blocks['callback_success'] ?? 'درخواست ثبت شد. کارشناسان آلوین به‌زودی تماس می‌گیرند.')),
        'error' => (PublicLanguage::english() ? 'Could not send your request. Try again or call {phone}.' : ($blocks['callback_error'] ?? 'ثبت نشد. لطفاً دوباره تلاش کنید یا با {phone} تماس بگیرید.')),
        'phone' => $siteSettings['phone_display'] ?? ($siteSettings['phone'] ?? '۰۹۹۰۹۷۷۷۰۹۰'),
    ];
  @endphp
  <script type="application/json" id="alwin-form-copy">{!! json_encode($formCopy, JSON_UNESCAPED_UNICODE) !!}</script>

  <section class="interior-hero interior-hero--about" aria-labelledby="interior-title">
    <img class="interior-hero__image" src="{{ asset('assets/homepage/folding.webp') }}" alt="" width="1280" height="850" fetchpriority="high">
    <div class="interior-hero__body about-hero__inner">
      <p class="about-hero__legal" data-cms="legal_name">{{ $blocks['legal_name'] ?? 'شرکت بهینه گستر نمای آفتاب' }}</p>
      <h1 id="interior-title" class="about-hero__title" data-cms="hero_title">{{ PublicLanguage::english() ? 'Manufacturing doors and windows since 2013' : ($blocks['hero_title'] ?? 'از ثبت ۱۳۹۲ تا تولید حرفه‌ای در و پنجره') }}</h1>
      <p class="about-hero__lead" data-cms="hero_lead">{{ PublicLanguage::english() ? 'ALWIN manufactures uPVC and aluminium doors, windows, and screens, and represents established profile brands.' : ($blocks['hero_lead'] ?? 'آلوین با مدرن‌ترین ماشین‌آلات روز دنیا، تولید در و پنجره‌های UPVC، آلومینیوم و انواع توری را آغاز کرد — و مسیر کیفیت را با نمایندگی برندهای معتبر ادامه داد.') }}</p>
      <div class="about-hero__actions">
        <a href="#calling-form" class="rr-btn hover-bg-theme">
          <span class="btn-wrap">
            <span class="text-one" data-cms="cta_contact">{{ PublicLanguage::english() ? 'Contact us' : ($blocks['cta_contact'] ?? 'تماس با ما') }}</span>
            <span class="text-two" data-cms="cta_contact">{{ PublicLanguage::english() ? 'Contact us' : ($blocks['cta_contact'] ?? 'تماس با ما') }}</span>
          </span>
        </a>
        <a href="#about-story" class="rr-btn rr-btn--ghost">
          <span class="btn-wrap">
            <span class="text-one" data-cms="cta_story">{{ PublicLanguage::english() ? 'Our story' : ($blocks['cta_story'] ?? 'داستان ما') }}</span>
            <span class="text-two" data-cms="cta_story">{{ PublicLanguage::english() ? 'Our story' : ($blocks['cta_story'] ?? 'داستان ما') }}</span>
          </span>
        </a>
      </div>
      <div class="about-hero__facts">
        <div class="about-hero__fact">
          <span class="about-hero__fact-value" data-cms="fact_1_value">{{ (PublicLanguage::english() ? '2013' : ($blocks['fact_1_value'] ?? '۱۳۹۲')) }}</span>
          <span class="about-hero__fact-label" data-cms="fact_1_label">{{ PublicLanguage::english() ? 'Founded' : ($blocks['fact_1_label'] ?? 'سال تأسیس') }}</span>
        </div>
        <div class="about-hero__fact">
          <span class="about-hero__fact-value" data-cms="fact_2_value">{{ (PublicLanguage::english() ? '446419' : ($blocks['fact_2_value'] ?? '۴۴۶۴۱۹')) }}</span>
          <span class="about-hero__fact-label" data-cms="fact_2_label">{{ PublicLanguage::english() ? 'Registration number' : ($blocks['fact_2_label'] ?? 'شماره ثبت') }}</span>
        </div>
        <div class="about-hero__fact">
          <span class="about-hero__fact-value" data-cms="fact_3_value">{{ (PublicLanguage::english() ? '10 years' : ($blocks['fact_3_value'] ?? '۱۰ سال')) }}</span>
          <span class="about-hero__fact-label" data-cms="fact_3_label">{{ PublicLanguage::english() ? 'Profile warranty' : ($blocks['fact_3_label'] ?? 'گارانتی پروفیل') }}</span>
        </div>
      </div>
    </div>
  </section>

  <section class="about-story" id="about-story">
    <div class="container large">
      <div class="about-story__grid">
        <div class="about-reveal">
          <span class="about-eyebrow" data-cms="story_eyebrow">{{ (PublicLanguage::english() ? 'Company identity' : ($blocks['story_eyebrow'] ?? 'هویت شرکت')) }}</span>
          <h2 class="about-section-title" data-cms="story_title">{{ (PublicLanguage::english() ? 'The company behind ALWIN' : ($blocks['story_title'] ?? 'بهینه گستر نمای آفتاب؛ نام تجاری آلوین')) }}</h2>
          <div class="about-story__body" data-cms="story_html" data-cms-html="true">
            @if (PublicLanguage::english())
              <p><bdi lang="fa">بهینه گستر نمای آفتاب</bdi>, trading as ALWIN, registered in 2013 under number 446419. The company began manufacturing uPVC and aluminium doors, windows, and screens with modern production equipment.</p>
              <p>ALWIN earned a Grade A dealership from <bdi lang="fa">وین‌تک</bdi> and has represented <bdi lang="fa">ویستابست</bdi> since 2020.</p>
              <p>Our teams draw on manufacturing and installation experience to improve the service customers receive from planning through after-sales support.</p>
            @else
            {!! $blocks['story_html'] ?? '<p>شرکت <strong>بهینه گستر نمای آفتاب</strong> با نام تجاری <strong>آلوین (ALWIN)</strong> در سال ۱۳۹۲ با شماره ثبت <strong>۴۴۶۴۱۹</strong> ثبت شد و با بهره‌گیری از مدرن‌ترین ماشین‌آلات روز دنیا، فعالیت خود را در زمینه تولید <strong>در و پنجره‌های UPVC، آلومینیوم و انواع توری</strong> آغاز نمود.</p><p>این مجموعه در راستای توسعه و پیشبرد اهداف خود موفق به اخذ نمایندگی از شرکت <strong>وین‌تک</strong> با درجه کیفی <strong>A</strong> و همچنین اخذ نمایندگی از شرکت <strong>ویستابست</strong> از سال ۹۹ گردیده است.</p><p>امید است با استعانت و یاری از پروردگار یکتا و تأییدات الهی، با ساختار کارگروهی، تکیه بر سرمایه‌های اجتماعی، بهره‌گیری از تجربه مدیران و پیاده‌سازی استراتژی‌ها در عمل، بتوانیم بیش از پیش رضایت مشتریان خود را فراهم نماییم.</p>' !!}
            @endif
          </div>
        </div>
        <aside class="about-story__aside about-reveal">
          <div class="about-story__chip">
            <span class="about-story__chip-icon" aria-hidden="true"><i class="fa-solid fa-industry"></i></span>
            <span>
              <span class="about-story__chip-title" data-cms="chip_1_title">{{ (PublicLanguage::english() ? 'Specialist manufacturing' : ($blocks['chip_1_title'] ?? 'تولید تخصصی')) }}</span>
              <span class="about-story__chip-text" data-cms="chip_1_text">{{ (PublicLanguage::english() ? 'uPVC and aluminium doors, windows and screens manufactured with modern equipment.' : ($blocks['chip_1_text'] ?? 'در و پنجره UPVC، آلومینیوم و انواع توری با ماشین‌آلات مدرن')) }}</span>
            </span>
          </div>
          <div class="about-story__chip">
            <span class="about-story__chip-icon" aria-hidden="true"><i class="fa-solid fa-certificate"></i></span>
            <span>
              <span class="about-story__chip-title" data-cms="chip_2_title">{{ (PublicLanguage::english() ? 'وین‌تک — Grade A' : ($blocks['chip_2_title'] ?? 'وین‌تک درجه A')) }}</span>
              <span class="about-story__chip-text" data-cms="chip_2_text">{{ (PublicLanguage::english() ? 'Grade A dealership for وین‌تک.' : ($blocks['chip_2_text'] ?? 'اخذ نمایندگی شرکت وین‌تک با بالاترین درجه کیفی')) }}</span>
            </span>
          </div>
          <div class="about-story__chip">
            <span class="about-story__chip-icon" aria-hidden="true"><i class="fa-solid fa-handshake"></i></span>
            <span>
              <span class="about-story__chip-title" data-cms="chip_3_title">{{ (PublicLanguage::english() ? 'ویستابست — since 2020' : ($blocks['chip_3_title'] ?? 'ویستابست از ۹۹')) }}</span>
              <span class="about-story__chip-text" data-cms="chip_3_text">{{ (PublicLanguage::english() ? 'Official ویستابست dealership in western Tehran and Karaj.' : ($blocks['chip_3_text'] ?? 'نمایندگی رسمی ویستابست در غرب تهران و کرج')) }}</span>
            </span>
          </div>
          <div class="about-story__chip">
            <span class="about-story__chip-icon" aria-hidden="true"><i class="fa-solid fa-shield-halved"></i></span>
            <span>
              <span class="about-story__chip-title" data-cms="chip_4_title">{{ (PublicLanguage::english() ? 'Warranty and support' : ($blocks['chip_4_title'] ?? 'ضمانت و خدمات')) }}</span>
              <span class="about-story__chip-text" data-cms="chip_4_text">{{ (PublicLanguage::english() ? 'Product warranties and after-sales service.' : ($blocks['chip_4_text'] ?? 'محصولات همراه با گارانتی و خدمات پس از فروش')) }}</span>
            </span>
          </div>
        </aside>
      </div>
    </div>
  </section>

  <section class="about-path" aria-labelledby="path-title">
    <div class="container large">
      <div class="about-path__head about-reveal">
        <span class="about-eyebrow" data-cms="path_eyebrow">{{ (PublicLanguage::english() ? 'Our growth' : ($blocks['path_eyebrow'] ?? 'مسیر رشد')) }}</span>
        <h2 class="about-section-title" id="path-title" data-cms="path_title">{{ PublicLanguage::english() ? 'From our founding to official dealerships' : ($blocks['path_title'] ?? 'از تأسیس تا نمایندگی‌های رسمی') }}</h2>
        <p class="about-section-lead" data-cms="path_lead">{{ (PublicLanguage::english() ? 'Milestones in the company’s development.' : ($blocks['path_lead'] ?? 'نقاط کلیدی در شکل‌گیری هویت صنعتی آلوین، بر اساس مسیر واقعی شرکت.')) }}</p>
      </div>
      <ol class="about-path__list">
        <li class="about-path__item about-reveal">
          <span class="about-path__year" data-cms="path_1_year">{{ (PublicLanguage::english() ? '2013' : ($blocks['path_1_year'] ?? '۱۳۹۲')) }}</span>
          <h3 class="about-path__title" data-cms="path_1_title">{{ (PublicLanguage::english() ? 'Registration and start of production' : ($blocks['path_1_title'] ?? 'ثبت شرکت و آغاز تولید')) }}</h3>
          <p class="about-path__text" data-cms="path_1_text">{{ (PublicLanguage::english() ? 'Company registered under number 446419 and began manufacturing uPVC and aluminium joinery and screens.' : ($blocks['path_1_text'] ?? 'ثبت شرکت بهینه گستر نمای آفتاب با شماره ۴۴۶۴۱۹ و شروع تولید در و پنجره UPVC، آلومینیوم و توری.')) }}</p>
        </li>
        <li class="about-path__item about-reveal">
          <span class="about-path__year" data-cms="path_2_year">{{ $blocks['path_2_year'] ?? 'وین‌تک' }}</span>
          <h3 class="about-path__title" data-cms="path_2_title">{{ (PublicLanguage::english() ? 'Grade A dealership' : ($blocks['path_2_title'] ?? 'نمایندگی درجه کیفی A')) }}</h3>
          <p class="about-path__text" data-cms="path_2_text">{{ (PublicLanguage::english() ? 'وین‌تک awarded the company a Grade A dealership.' : ($blocks['path_2_text'] ?? 'اخذ نمایندگی شرکت وین‌تک با درجه کیفی A در مسیر توسعه و ارتقای استاندارد تولید.')) }}</p>
        </li>
        <li class="about-path__item about-reveal">
          <span class="about-path__year" data-cms="path_3_year">{{ (PublicLanguage::english() ? 'Since 2020' : ($blocks['path_3_year'] ?? 'از سال ۹۹')) }}</span>
          <h3 class="about-path__title" data-cms="path_3_title">{{ (PublicLanguage::english() ? 'ویستابست dealership' : ($blocks['path_3_title'] ?? 'نمایندگی ویستابست')) }}</h3>
          <p class="about-path__text" data-cms="path_3_text">{{ (PublicLanguage::english() ? 'Official dealership in western Tehran and Karaj, with warranty and after-sales support.' : ($blocks['path_3_text'] ?? 'اخذ نمایندگی ویستابست و سپس نمایندگی رسمی در غرب تهران و کرج، با ضمانت و خدمات پس از فروش.')) }}</p>
        </li>
      </ol>
    </div>
  </section>

  <section class="about-dealers" aria-labelledby="dealers-title">
    <div class="container large">
      <div class="about-reveal">
        <span class="about-eyebrow" data-cms="dealers_eyebrow">{{ (PublicLanguage::english() ? 'Official partnerships' : ($blocks['dealers_eyebrow'] ?? 'شراکت‌های رسمی')) }}</span>
        <h2 class="about-section-title" id="dealers-title" data-cms="dealers_title">{{ PublicLanguage::english() ? 'Profile brands we represent' : ($blocks['dealers_title'] ?? 'نمایندگی برندهای معتبر پروفیل') }}</h2>
        <p class="about-section-lead" data-cms="dealers_lead">{{ (PublicLanguage::english() ? 'Meet the profile brands we represent.' : ($blocks['dealers_lead'] ?? 'آلوین مسیر کیفیت را با نمایندگی برندهایی طی کرده که استاندارد ساخت و نصب را جدی می‌گیرند.')) }}</p>
      </div>
      <div class="about-dealers__grid">
        <article class="about-dealer about-reveal">
          <span class="about-dealer__tag" data-cms="dealer_1_tag">{{ (PublicLanguage::english() ? 'Dealership' : ($blocks['dealer_1_tag'] ?? 'نمایندگی')) }}</span>
          <h3 class="about-dealer__name" data-cms="dealer_1_name">{{ (PublicLanguage::english() ? 'وین‌تک — Grade A' : ($blocks['dealer_1_name'] ?? 'وین‌تک — درجه A')) }}</h3>
          <p class="about-dealer__text" data-cms="dealer_1_text">{{ (PublicLanguage::english() ? 'Grade A dealership supporting the company’s manufacturing development.' : ($blocks['dealer_1_text'] ?? 'اخذ نمایندگی شرکت وین‌تک با درجه کیفی A، در راستای توسعه و پیشبرد اهداف تولیدی مجموعه.')) }}</p>
        </article>
        <article class="about-dealer about-reveal">
          <span class="about-dealer__tag" data-cms="dealer_2_tag">{{ (PublicLanguage::english() ? 'Official dealership' : ($blocks['dealer_2_tag'] ?? 'نمایندگی رسمی')) }}</span>
          <h3 class="about-dealer__name" data-cms="dealer_2_name">{{ (PublicLanguage::english() ? 'ویستابست — Western Tehran and Karaj' : ($blocks['dealer_2_name'] ?? 'ویستابست — غرب تهران و کرج')) }}</h3>
          <p class="about-dealer__text" data-cms="dealer_2_text">{{ (PublicLanguage::english() ? 'Products conform to the brand’s technical requirements and come with warranty and after-sales support.' : ($blocks['dealer_2_text'] ?? 'نمایندگی رسمی شرکت ویستابست در غرب تهران و کرج؛ محصولات مطابق استانداردهای فنی ویستابست، همراه با ضمانت و خدمات پس از فروش.')) }}</p>
        </article>
      </div>
    </div>
  </section>

  <section class="about-vista" aria-labelledby="vista-title">
    <div class="container large">
      <div class="about-vista__inner">
        <div class="about-reveal">
          <span class="about-eyebrow" data-cms="vista_eyebrow">{{ (PublicLanguage::english() ? 'Profile quality' : ($blocks['vista_eyebrow'] ?? 'چرا ویستابست؟')) }}</span>
          <h2 class="about-vista__title" id="vista-title" data-cms="vista_title">{{ (PublicLanguage::english() ? 'ویستابست profiles and windows' : ($blocks['vista_title'] ?? 'کیفیت پروفیل‌ها و پنجره‌های ویستابست')) }}</h2>
          <p class="about-vista__intro" data-cms="vista_intro">{{ (PublicLanguage::english() ? 'The manufacturer publishes technical requirements to help window makers follow fabrication and installation standards.' : ($blocks['vista_intro'] ?? 'در راستای دیدگاه کیفیت‌محور شرکت ویستابست، حمایت از حقوق مصرف‌کنندگان و آشنایی تولیدکنندگان پنجره با استانداردهای ساخت و نصب، این شرکت دفترچه الزامات فنی ویستابست را منتشر نموده است.')) }}</p>
        </div>
        <ul class="about-vista__points about-reveal">
          @foreach(PublicLanguage::english() ? [
            'Uses modern machinery and internationally sourced technical expertise.',
            'Manufactures profiles designed for the range of climates in Iran.',
            'Monitors quality during production and tests profiles in a dedicated laboratory.',
            'Applies national and international standards to its products.',
          ] : Site::lines($blocks['vista_points'] ?? null, "بهره‌گیری از دانش فنی شرکت‌های معتبر بین‌المللی در تأمین مواد اولیه و استفاده از ماشین‌آلات مدرن.\nتولید پروفیل‌هایی با ماندگاری و کیفیت بالا در شرایط آب‌وهوایی مختلف ایران.\nنظارت واحد کنترل کیفیت بر فرآیند تولید و انجام آزمون‌های تخصصی در آزمایشگاه مجهز.\nتضمین کیفیت محصولات مطابق با استانداردهای ملی و بین‌المللی.") as $point)
            <li>{{ $point }}</li>
          @endforeach
        </ul>
      </div>
    </div>
    <span class="about-vista__watermark" aria-hidden="true">VISTA</span>
  </section>

  <section class="about-warranty" aria-labelledby="warranty-title">
    <div class="container large">
      <div class="about-warranty__head about-reveal">
        <span class="about-eyebrow" data-cms="warranty_eyebrow">{{ (PublicLanguage::english() ? 'After-sales commitment' : ($blocks['warranty_eyebrow'] ?? 'تعهد پس از فروش')) }}</span>
        <h2 class="about-section-title" id="warranty-title" data-cms="warranty_title">{{ PublicLanguage::english() ? 'Warranty and after-sales support' : ($blocks['warranty_title'] ?? 'گارانتی و خدمات پس از فروش') }}</h2>
        <p class="about-section-lead" data-cms="warranty_lead">{{ (PublicLanguage::english() ? 'Coverage for profiles, hardware, glazing, and readjustment.' : ($blocks['warranty_lead'] ?? 'پوشش گارانتی آلوین بر اساس تعهدات اعلام‌شده برای پروفیل، یراق، شیشه و رگلاژ.')) }}</p>
      </div>
      <div class="about-warranty__grid">
        <div class="about-warranty__item about-reveal"><span class="about-warranty__years">{{ (PublicLanguage::english() ? '10' : ($blocks['warranty_1_years'] ?? '۱۰')) }}<span class="about-warranty__unit">{{ (PublicLanguage::english() ? 'yr' : ($blocks['warranty_unit'] ?? 'سال')) }}</span></span><span class="about-warranty__label" data-cms="warranty_1_label">{{ PublicLanguage::english() ? 'Profile warranty' : ($blocks['warranty_1_label'] ?? 'گارانتی پروفیل') }}</span></div>
        <div class="about-warranty__item about-reveal"><span class="about-warranty__years">{{ (PublicLanguage::english() ? '5' : ($blocks['warranty_2_years'] ?? '۵')) }}<span class="about-warranty__unit">{{ (PublicLanguage::english() ? 'yr' : ($blocks['warranty_unit'] ?? 'سال')) }}</span></span><span class="about-warranty__label" data-cms="warranty_2_label">{{ (PublicLanguage::english() ? 'Hardware' : ($blocks['warranty_2_label'] ?? 'یراق‌آلات')) }}</span></div>
        <div class="about-warranty__item about-reveal"><span class="about-warranty__years">{{ (PublicLanguage::english() ? '5' : ($blocks['warranty_3_years'] ?? '۵')) }}<span class="about-warranty__unit">{{ (PublicLanguage::english() ? 'yr' : ($blocks['warranty_unit'] ?? 'سال')) }}</span></span><span class="about-warranty__label" data-cms="warranty_3_label">{{ (PublicLanguage::english() ? 'Glazing' : ($blocks['warranty_3_label'] ?? 'شیشه')) }}</span></div>
        <div class="about-warranty__item about-reveal"><span class="about-warranty__years">{{ (PublicLanguage::english() ? '1' : ($blocks['warranty_4_years'] ?? '۱')) }}<span class="about-warranty__unit">{{ (PublicLanguage::english() ? 'yr' : ($blocks['warranty_unit'] ?? 'سال')) }}</span></span><span class="about-warranty__label" data-cms="warranty_4_label">{{ (PublicLanguage::english() ? 'Readjustment and resealing' : ($blocks['warranty_4_label'] ?? 'رگلاژ و آب‌بندی مجدد')) }}</span></div>
      </div>
    </div>
  </section>

  <section class="about-locations" aria-labelledby="locations-title">
    <div class="container large">
      <div class="about-reveal" style="margin-bottom: 1.5rem;">
        <span class="about-eyebrow" data-cms="locations_eyebrow">{{ (PublicLanguage::english() ? 'Where to find us' : ($blocks['locations_eyebrow'] ?? 'حضور ما')) }}</span>
        <h2 class="about-section-title" id="locations-title" data-cms="locations_title">{{ PublicLanguage::english() ? 'Head office and factory' : ($blocks['locations_title'] ?? 'دفتر مرکزی و کارخانه') }}</h2>
      </div>
      <div class="about-locations__grid">
        <article class="about-place about-reveal">
          <span class="about-place__type" data-cms="office_type">{{ (PublicLanguage::english() ? 'Head office' : ($blocks['office_type'] ?? 'دفتر مرکزی')) }}</span>
          <h3 class="about-place__title" data-cms="office_place_title">{{ (PublicLanguage::english() ? 'Tehran — Avand Building' : ($blocks['office_place_title'] ?? 'تهران — ساختمان آوند')) }}</h3>
          <p class="about-place__address">{{ PublicLanguage::english() ? '5th floor, Avand Building, No. 182, Ashrafi Esfahani Expressway at Jalal Al-e Ahmad, Tehran' : ($siteSettings['address'] ?? 'بزرگراه اشرفی اصفهانی، ابتدای جلال آل احمد، پلاک ۱۸۲، ساختمان آوند، طبقه ۵') }}</p>
          <ul class="about-place__phones">
            @foreach($officePhones as $n)
              <li><a href="{{ Site::phoneHref($n) }}">{{ $n }}</a></li>
            @endforeach
          </ul>
          <p class="about-place__hotline">{{ (PublicLanguage::english() ? 'Orders and consultation hotline' : ($blocks['office_hotline_label'] ?? 'خط ویژه سفارشات و مشاوره')) }}: <a href="{{ Site::phoneHref($siteSettings['phone'] ?? '09909777090') }}">{{ $siteSettings['phone_display'] ?? ($siteSettings['phone'] ?? '09909777090') }}</a></p>
          <a class="about-place__email" href="mailto:{{ $siteSettings['email'] ?? 'info@alwinco.ir' }}">{{ $siteSettings['email'] ?? 'info@alwinco.ir' }}</a>
        </article>
        <article class="about-place about-reveal">
          <span class="about-place__type" data-cms="factory_type">{{ (PublicLanguage::english() ? 'Factory' : ($blocks['factory_type'] ?? 'کارخانه')) }}</span>
          <h3 class="about-place__title">{{ PublicLanguage::english() ? 'Safadasht, Qebchaq Boulevard' : ($siteSettings['factory_title'] ?? 'صفادشت — بلوار قبچاق') }}</h3>
          <p class="about-place__address">{{ PublicLanguage::english() ? 'No. 1, Shohadaye Panjom, Qebchaq Boulevard, Malard–Safadasht Road' : ($siteSettings['factory_address'] ?? 'جاده ملارد - صفادشت، بلوار قبچاق، نبش شهدای پنجم، پلاک ۱') }}</p>
          <ul class="about-place__phones">
            @foreach($factoryPhones as $n)
              <li><a href="{{ Site::phoneHref($n) }}">{{ $n }}</a></li>
            @endforeach
          </ul>
        </article>
      </div>
    </div>
  </section>

  <section class="about-cta" id="calling-form">
    <div class="container large">
      <div class="about-cta__inner about-reveal">
        <div>
          <span class="about-eyebrow" data-cms="callback_eyebrow">{{ (PublicLanguage::english() ? 'Request a call' : ($blocks['callback_eyebrow'] ?? 'درخواست تماس')) }}</span>
          <h2 class="about-cta__title" data-cms="callback_title">{{ (PublicLanguage::english() ? 'Let’s talk about your next project' : ($blocks['callback_title'] ?? 'آماده همکاری با پروژه‌ی بعدی شما هستیم')) }}</h2>
          <p class="about-cta__text" data-cms="callback_text">{{ (PublicLanguage::english() ? 'Leave your name and number and we’ll call to discuss your project, arrange a visit, or take an order.' : ($blocks['callback_text'] ?? 'نام و شماره را بگذارید؛ کارشناس آلوین برای مشاوره، بازدید یا ثبت سفارش با شما تماس می‌گیرد.')) }}</p>
          <div class="about-cta__actions">
            <a href="{{ Site::phoneHref($siteSettings['phone'] ?? '09909777090') }}" class="rr-btn rr-btn--ghost">
              <span class="btn-wrap">
                <span class="text-one">{{ $siteSettings['phone_display'] ?? ($siteSettings['phone'] ?? '۰۹۹۰۹۷۷۷۰۹۰') }}</span>
                <span class="text-two">{{ $siteSettings['phone_display'] ?? ($siteSettings['phone'] ?? '۰۹۹۰۹۷۷۷۰۹۰') }}</span>
              </span>
            </a>
          </div>
        </div>
        <form class="about-call" id="callingForm" novalidate>
          <input class="about-call__hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
          <input type="hidden" name="source" value="about">
          <input type="hidden" name="subject" value="callback">
          <div class="about-call__row">
            <label class="about-call__field" for="calling-name">
              <span data-cms="callback_name_label">{{ (PublicLanguage::english() ? 'Full name' : ($blocks['callback_name_label'] ?? 'نام و نام خانوادگی')) }}</span>
              <input id="calling-name" name="name" type="text" autocomplete="name" required placeholder="{{ (PublicLanguage::english() ? 'Full name' : ($blocks['callback_name_label'] ?? 'نام شما')) }}">
              <small class="about-call__hint" id="calling-hint-name" role="alert"></small>
            </label>
            <label class="about-call__field" for="calling-phone">
              <span data-cms="callback_phone_label">{{ (PublicLanguage::english() ? 'Phone number' : ($blocks['callback_phone_label'] ?? 'شماره تماس')) }}</span>
              <input id="calling-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required placeholder="{{ $blocks['callback_phone_placeholder'] ?? '09xxxxxxxxx' }}" dir="ltr">
              <small class="about-call__hint" id="calling-hint-phone" role="alert"></small>
            </label>
          </div>
          <label class="about-call__field" for="calling-message">
            <span>{{ (PublicLanguage::english() ? 'Order details' : ($blocks['callback_message_label'] ?? 'توضیح سفارش')) }} <em>{{ (PublicLanguage::english() ? '(optional)' : ($blocks['callback_message_optional'] ?? '(اختیاری)')) }}</em></span>
            <textarea id="calling-message" name="message" rows="3" placeholder="{{ (PublicLanguage::english() ? 'Window type, approximate dimensions, or the best time to call' : ($blocks['callback_message_placeholder'] ?? 'نوع پنجره، ابعاد تقریبی یا زمان مناسب تماس…')) }}"></textarea>
          </label>
          <div class="about-call__foot">
            <button type="submit" class="rr-btn hover-bg-theme" id="callingFormSubmit">
              <span class="btn-wrap">
                <span class="text-one" data-cms="callback_submit">{{ (PublicLanguage::english() ? 'Request a callback' : ($blocks['callback_submit'] ?? 'ثبت درخواست تماس')) }}</span>
                <span class="text-two" data-cms="callback_submit">{{ (PublicLanguage::english() ? 'Request a callback' : ($blocks['callback_submit'] ?? 'ثبت درخواست تماس')) }}</span>
              </span>
            </button>
            <p class="about-call__status" id="callingFormStatus" role="status" aria-live="polite"></p>
          </div>
        </form>
      </div>
    </div>
  </section>
</x-layouts.app>
