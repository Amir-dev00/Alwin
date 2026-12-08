@php
    use App\Support\PublicLanguage;
    $title = PublicLanguage::text('جست‌وجو در آلوین', 'Search ALWIN');
    $hasResults = collect($groups)->contains(fn ($items) => $items->isNotEmpty());
@endphp

<x-layouts.app :title="$title">
  <section class="public-search-results" aria-labelledby="search-title">
    <h1 id="search-title">{{ $title }}</h1>

    @if ($query !== '')
      <p>{{ PublicLanguage::text('عبارت جست‌وجو', 'Search query') }} <bdi dir="auto">{{ $query }}</bdi></p>
    @endif

    @if ($hasResults)
      @foreach ($groups as $label => $items)
        @if ($items->isNotEmpty())
          <section class="public-search-results__group">
            <h2>{{ $label }}</h2>
            <ul>
              @foreach ($items as $item)
                <li>
                  <a href="{{ $item['url'] }}">
                    <bdi dir="auto">{{ $item['title'] }}</bdi>
                    @if (PublicLanguage::english() && $item['original'] && preg_match('/\p{Arabic}/u', $item['title']))
                      <small>Persian</small>
                    @endif
                  </a>
                </li>
              @endforeach
            </ul>
          </section>
        @endif
      @endforeach
    @else
      <p>{{ $query === ''
          ? PublicLanguage::text('نام یک سیستم، پروژه یا مقاله را در کادر بالا وارد کنید.', 'Enter a system, project, or article in the search bar.')
          : PublicLanguage::text('نتیجه‌ای پیدا نشد. عبارت دیگری را امتحان کنید.', 'No results found. Try a different search.') }}</p>
    @endif
  </section>
</x-layouts.app>
