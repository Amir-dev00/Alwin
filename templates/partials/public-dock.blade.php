@php use App\Support\PublicLanguage; @endphp
<div class="quick-bar">
  <nav class="dock" id="main-nav" aria-label="{{ PublicLanguage::text('منوی اصلی', 'Main navigation') }}">
    <a href="{{ route('products', absolute: false) }}" @if(request()->routeIs('products')) aria-current="page" @endif><span class="dock-icon icon-system" aria-hidden="true"></span><span>{{ PublicLanguage::text('محصولات', 'Products') }}</span></a>
    <a href="{{ route('projects.index', absolute: false) }}" @if(request()->routeIs('projects.*')) aria-current="{{ request()->routeIs('projects.index') ? 'page' : 'location' }}" @endif><span class="dock-icon icon-project" aria-hidden="true"></span><span>{{ PublicLanguage::text('پروژه‌ها', 'Projects') }}</span></a>
    <a href="{{ route('home', absolute: false) }}" class="dock-home" aria-label="{{ PublicLanguage::text('خانه', 'Home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>
      <span class="dock-home-glass" aria-hidden="true"></span>
      <svg class="dock-home-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
    </a>
    <a href="{{ route('articles.index', absolute: false) }}" @if(request()->routeIs('articles.*')) aria-current="{{ request()->routeIs('articles.index') ? 'page' : 'location' }}" @endif><span class="dock-icon icon-articles" aria-hidden="true"></span><span>{{ PublicLanguage::text('مقالات', 'Articles') }}</span></a>
    <a href="{{ route('contact', absolute: false) }}" @if(request()->routeIs('contact')) aria-current="page" @endif><span class="dock-icon icon-contact" aria-hidden="true"></span><span>{{ PublicLanguage::text('تماس', 'Contact') }}</span></a>
  </nav>
</div>
