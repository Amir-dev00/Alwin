<span class="button-roll__clip" @isset($direction) dir="{{ $direction }}" @endisset>
  <span class="button-roll__line" @isset($labelId) id="{{ $labelId }}" @endisset>{{ $label }}</span>
  <span class="button-roll__line button-roll__line--next" aria-hidden="true">{{ $label }}</span>
</span>
