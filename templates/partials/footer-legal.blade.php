@php
  use App\Support\PublicLanguage;
  use App\Support\Site;
  $year = date('Y');
@endphp
<div class="footer-legal">
  <p class="footer-legal__rights">
    <span class="footer-legal__mark" aria-hidden="true">©</span>
    <span>
      @if (PublicLanguage::english())
        <strong>All rights</strong> reserved for <strong>Behineh Gostari Nemaye Aftab</strong>
      @else
        <strong>تمامی حقوق</strong> برای <strong>شرکت بهینه گستری نمای آفتاب</strong> محفوظ است
      @endif
    </span>
    <time class="footer-legal__year" datetime="{{ $year }}">{{ PublicLanguage::english() ? $year : Site::fa($year) }}</time>
  </p>
  <a class="footer-legal__credit" href="https://novincoders.ir/">
    {{ PublicLanguage::text('طراحی و توسعه توسط', 'Designed and developed by') }}
    <strong>{{ PublicLanguage::text('نوین کدرز', 'Novin Coders') }}</strong>
  </a>
</div>
