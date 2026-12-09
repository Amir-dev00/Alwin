<form class="{{ $searchClass }}" action="{{ route('search', absolute: false) }}" method="get" role="search">
  <div class="public-header__search-field" dir="{{ $english ? 'ltr' : 'rtl' }}">
    <input type="search" name="q" maxlength="80" required autocomplete="off" enterkeyhint="search" value="{{ is_string($query) ? $query : '' }}" aria-label="{{ \App\Support\PublicLanguage::text('جست‌وجو در سایت', 'Search the site') }}" placeholder="{{ \App\Support\PublicLanguage::text('جست‌وجو…', 'Search…') }}">
    <button type="submit" aria-label="{{ \App\Support\PublicLanguage::text('جست‌وجو', 'Search') }}">
      <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.3"/><path d="m16 16 4 4"/></svg>
    </button>
  </div>
</form>
