@php
  use App\Support\PublicLanguage;

  $steps = [
    'measure' => ['بازدید و اندازه‌گیری', 'Site visit and measurement'],
    'design' => ['طراحی مطابق ابعاد پروژه', 'Made-to-measure design'],
    'install' => ['ساخت و نصب تخصصی', 'Manufacture and installation'],
    'support' => ['گارانتی و خدمات پس از فروش', 'Warranty and after-sales support'],
  ];
@endphp
<section class="service-process wrap" aria-labelledby="service-process-title">
  <h2 id="service-process-title">{{ PublicLanguage::text('مراحل اجرای پروژه', 'Project stages') }}</h2>
  <ol class="service-process__steps" role="list">
    @foreach ($steps as $icon => [$fa, $en])
      <li class="service-process__step" style="--step-index:{{ $loop->index }}">
        <span class="service-process__marker" aria-hidden="true">
          <svg class="service-process__ring" viewBox="0 0 80 80" fill="none">
            <defs>
              <linearGradient id="service-ring-{{ $icon }}" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#004385"/>
                <stop offset="100%" stop-color="#2396d4"/>
              </linearGradient>
            </defs>
            <circle class="service-process__ring-track" cx="40" cy="40" r="37"/>
            <circle class="service-process__ring-fill" stroke="url(#service-ring-{{ $icon }})" cx="40" cy="40" r="37" pathLength="100" transform="rotate(-90 40 40)"/>
          </svg>
          <svg class="service-process__icon" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
            @switch($icon)
              @case('measure')
                <g transform="rotate(-35 16 16)">
                  <rect x="3" y="10" width="26" height="12" rx="2"/>
                  <path d="M8 10v5m5-5v3m5-3v5m5-5v3"/>
                </g>
                @break
              @case('design')
                <path d="M11 5h16v16H7V7a2 2 0 0 1 4 0v12m-4 2v3a3 3 0 0 0 3 3h16M15 10h8v7h-8zm4 0v7m-4-3h4"/>
                @break
              @case('install')
                <path d="M5 28V5h22v23M3 28h26M10 28V10h12v18m-6-18v18m3-9h.1m-6 0h.1"/>
                @break
              @case('support')
                <path d="M16 4c3 2 6 3.5 10 4v7c0 6-4 10-10 13-6-3-10-7-10-13V8c4-.5 7-2 10-4Z"/>
                <path d="m12 16 3 3 5-6"/>
                @break
            @endswitch
          </svg>
          <span class="service-process__check">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <path d="m4 8 2.7 2.7L12 5.4"/>
            </svg>
          </span>
        </span>
        @unless ($loop->last)
          <span class="service-process__link" aria-hidden="true"></span>
        @endunless
        <span class="service-process__label">{{ PublicLanguage::text($fa, $en) }}</span>
      </li>
    @endforeach
  </ol>
</section>
