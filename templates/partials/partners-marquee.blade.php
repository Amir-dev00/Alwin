@php
  use App\Support\PublicLanguage;

  $clientLogos = $partners->filter(fn ($partner) => $partner->image);
  $animateClients = $clientLogos->count() > 1;
@endphp
@if ($clientLogos->isNotEmpty())
  <section class="clients wrap" aria-labelledby="clients-title" @if ($animateClients) data-animated @endif>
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
            @foreach ($clientLogos as $partner)
              @php
                $image = $partner->image;
                $url = $image->publicUrl();
                if ($image->disk === 'site' && preg_match('~^/assets/Images/Company Logo/[1-6]\.webp$~', $url)) {
                    $url .= '?v=2';
                }
              @endphp
              <li><img src="{{ $url }}" alt="{{ $pass === 1 ? ($partner->alt_text ?: $partner->name) : '' }}" width="180" height="72" loading="lazy" decoding="async"></li>
            @endforeach
          </ul>
        @endforeach
      </div>
    </div>
  </section>
@endif
