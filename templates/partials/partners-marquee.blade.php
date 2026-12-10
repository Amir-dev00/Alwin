@php
  use App\Support\PublicLanguage;

  $clientLogos = $partners->filter(fn ($partner) => $partner->image)->map(function ($partner) {
      $image = $partner->image;
      $url = $image->publicUrl();
      if ($image->disk === 'site' && preg_match('~^/assets/Images/Company Logo/[1-6]\.webp$~', $url)) {
          $url .= '?v=2';
      }

      return ['url' => $url, 'alt' => $partner->alt_text ?: $partner->name];
  });
  $clientCount = $clientLogos->count();
  $animateClients = $clientCount > 1;
  $cycles = $animateClients ? (int) ceil(8 / $clientCount) : 1;
@endphp
@if ($clientLogos->isNotEmpty())
  <section class="clients" aria-labelledby="clients-title" @if ($animateClients) data-animated style="--clients-slots:{{ $cycles * $clientCount }}" @endif>
    <h2 id="clients-title">{{ PublicLanguage::english() ? 'Selected clients' : ($blocks['clients_marquee_title'] ?? 'برخی از مشتریان ما') }}</h2>
    @if ($animateClients)
      <input class="clients__pause-state sr-only" id="clients-pause" type="checkbox">
      <label class="clients__pause" for="clients-pause">
        <span class="sr-only">{{ PublicLanguage::text('توقف حرکت لوگوی مشتریان', 'Pause client logos') }}</span>
      </label>
    @endif
    <div class="clients__viewport">
      <div class="clients__track">
        @foreach (range(1, $animateClients ? 2 : 1) as $pass)
          <ul class="clients__logos" role="list" @if ($pass === 2) aria-hidden="true" @endif>
            @for ($cycle = 0; $cycle < $cycles; $cycle++)
              @foreach ($clientLogos as $logo)
                <li @if ($cycle > 0) aria-hidden="true" @endif>
                  <img src="{{ $logo['url'] }}" alt="{{ $pass === 1 && $cycle === 0 ? $logo['alt'] : '' }}" width="280" height="84" decoding="async">
                </li>
              @endforeach
            @endfor
          </ul>
        @endforeach
      </div>
    </div>
  </section>
@endif
