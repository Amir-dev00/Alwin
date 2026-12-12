@php use App\Support\PublicLanguage; @endphp
<div class="footer-legal">
  <p class="footer-legal__rights">
    <span class="footer-legal__mark" aria-hidden="true">©</span>
    <span>
      @if (PublicLanguage::english())
        <strong>All rights</strong> reserved for <strong><bdi lang="fa">شرکت بهینه گستری نمای آفتاب</bdi></strong>
      @else
        <strong>تمامی حقوق</strong> برای <strong>شرکت بهینه گستری نمای آفتاب</strong> محفوظ است
      @endif
    </span>
  </p>
  <a class="footer-legal__credit" href="https://novincoders.ir/">
    {{ PublicLanguage::text('طراحی و توسعه توسط', 'Designed and developed by') }}
    <strong>{{ 'نوین کدرز' }}</strong>
  </a>
</div>
