@php
  use App\Support\PublicLanguage;
  $english = PublicLanguage::english();
  $reviewCount = count($customerReviews);
  $reviewCopies = $reviewCount ? (int) ceil(6 / $reviewCount) : 0;
  $reviewErrors = $errors->getBag('customerReview');
@endphp
<section class="customer-reviews" id="customer-reviews" aria-labelledby="customer-reviews-title">
  <header class="customer-reviews__head wrap">
    <div>
      <h2 id="customer-reviews-title">{{ PublicLanguage::text('رضایت مشتریان', 'Customer reviews') }}</h2>
      <p>{{ PublicLanguage::text('تجربه مشتریان از پروژه‌های آلوین', 'What customers say about their ALWIN projects') }}</p>
    </div>
    @if($reviewCount)
      <button class="customer-reviews__pause" type="button" aria-controls="customer-reviews-track" aria-pressed="false" hidden>
        <span aria-hidden="true">Ⅱ</span>
        <span class="sr-only">{{ PublicLanguage::text('توقف حرکت نظرها', 'Pause scrolling reviews') }}</span>
      </button>
    @endif
  </header>

  @if($reviewCount)
    <div class="customer-reviews__viewport" style="--review-slots:{{ $reviewCount * $reviewCopies }}">
      <div class="customer-reviews__track" id="customer-reviews-track">
        @for($pass = 0; $pass < 2; $pass++)
          <ul class="customer-reviews__group" role="list" @if($pass) aria-hidden="true" @endif>
            @for($copy = 0; $copy < $reviewCopies; $copy++)
              @foreach($customerReviews as $item)
                <li class="review-card" dir="{{ $english ? 'ltr' : 'rtl' }}" @if($copy) data-duplicate aria-hidden="true" @endif>
                  <span class="review-card__stars" role="img" aria-label="{{ $english ? $item['rating'].' out of 5 stars' : $item['rating'].' از ۵ ستاره' }}">
                    @for($star = 1; $star <= 5; $star++)
                      <span @class(['review-card__star--filled' => $star <= $item['rating']]) aria-hidden="true">★</span>
                    @endfor
                  </span>
                  <blockquote dir="auto">{{ $item['review'] }}</blockquote>
                  <div class="review-card__byline">
                    <span class="review-card__initial" aria-hidden="true">{{ mb_substr($item['first_name'], 0, 1) }}</span>
                    <div><strong><bdi>{{ $item['first_name'].' '.$item['last_name'] }}</bdi></strong><span><bdi>{{ $item['project'] }}</bdi></span></div>
                  </div>
                </li>
              @endforeach
            @endfor
          </ul>
        @endfor
      </div>
    </div>
  @endif

  <div class="customer-reviews__form-wrap wrap">
    <div class="customer-reviews__intro">
      <span class="customer-reviews__emblem" aria-hidden="true">★</span>
      <h3 id="write-review">{{ PublicLanguage::text('تجربه شما چه بود؟', 'How was your experience?') }}</h3>
      <p>{{ $reviewCount ? PublicLanguage::text('پروژه‌تان را مشخص کنید، ستاره بدهید و تجربه‌تان را بنویسید.', 'Choose your project, leave a rating, and tell us about your experience.') : PublicLanguage::text('اولین تجربه را شما ثبت کنید.', 'Be the first to share your experience.') }}</p>
    </div>
    <form class="customer-review-form" method="post" action="{{ route('customer-reviews.store') }}" aria-labelledby="write-review">
      @csrf
      @if(session('customerReviewSaved'))
        <p class="customer-review-form__notice" role="status">{{ PublicLanguage::text('نظر شما ثبت شد و پس از بررسی نمایش داده می‌شود.', 'Your review was received and will appear after moderation.') }}</p>
      @endif
      @if($reviewErrors->any())
        <ul class="customer-review-form__notice is-error" role="alert">
          @foreach($reviewErrors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      @endif
      <div class="sr-only" aria-hidden="true"><label>Website<input name="website" type="text" tabindex="-1" autocomplete="off"></label></div>
      <div class="customer-review-form__grid">
        <label>{{ PublicLanguage::text('نام', 'First name') }}<input name="first_name" autocomplete="given-name" maxlength="60" value="{{ old('first_name') }}" required></label>
        <label>{{ PublicLanguage::text('نام خانوادگی', 'Last name') }}<input name="last_name" autocomplete="family-name" maxlength="60" value="{{ old('last_name') }}" required></label>
        <label>{{ PublicLanguage::text('پروژه', 'Project') }}
          <select name="project" required>
            <option value="">{{ PublicLanguage::text('انتخاب پروژه', 'Select a project') }}</option>
            @foreach($reviewProjects as $project)
              <option value="{{ $project->id }}" @selected(old('project') == $project->id)>{{ $project->title }}</option>
            @endforeach
            <option value="other" @selected(old('project') === 'other')>{{ PublicLanguage::text('پروژه من در فهرست نیست', 'My project is not listed') }}</option>
          </select>
        </label>
        <label data-review-project-name>{{ PublicLanguage::text('نام یا محل پروژه', 'Project name or location') }}
          <input name="project_name" maxlength="100" value="{{ old('project_name') }}">
        </label>
        <fieldset class="customer-review-form__rating">
          <legend>{{ PublicLanguage::text('امتیاز شما', 'Your rating') }}</legend>
          <div class="customer-review-form__stars">
            @for($star = 1; $star <= 5; $star++)
              <label>
                <input class="sr-only" type="radio" name="rating" value="{{ $star }}" aria-label="{{ $english ? $star.' stars' : $star.' ستاره' }}" @checked(old('rating') == $star) required>
                <span aria-hidden="true">★</span>
              </label>
            @endfor
          </div>
        </fieldset>
        <label class="customer-review-form__body">{{ PublicLanguage::text('متن نظر', 'Your review') }}
          <textarea name="review" rows="3" minlength="10" maxlength="1000" required placeholder="{{ PublicLanguage::text('از کیفیت کار، نصب یا پیگیری پروژه بگید', 'Tell us about the work, installation, or follow-up') }}">{{ old('review') }}</textarea>
        </label>
      </div>
      <div class="customer-review-form__footer">
        <label class="customer-review-form__permission">
          <input type="checkbox" name="permission" value="1" @checked(old('permission')) required>
          {{ PublicLanguage::text('با نمایش نام، پروژه و نظرم پس از بررسی موافقم.', 'I agree to publish my name, project and review after moderation.') }}
        </label>
        <button class="button action-pill" type="submit">@include('partials.button-roll-label', ['label' => PublicLanguage::text('ثبت نظر', 'Submit review')])</button>
      </div>
    </form>
  </div>
</section>
