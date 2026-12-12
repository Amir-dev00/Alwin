<script>
window.ALWIN_CONFIG = {
  apiUrl: @json(rtrim((string) config('alwin.api_url', '/api/v1'), '/')),
  copy: @json(\App\Support\PublicLanguage::english() ? config('calculator_english') : ($calculatorCopy ?? [])),
  pageCopy: @json($pageCopy ?? new \stdClass())
};
</script>
{{ $extraScripts ?? $slot ?? '' }}
<script defer src="{{ asset('assets/js/config.js') }}?v=4.8"></script>
<script defer src="{{ asset('assets/js/pricing-data.js') }}?v=2.1"></script>
<script defer src="{{ asset('assets/js/pricing-engine.js') }}?v=1.0"></script>
<script defer src="{{ asset('assets/js/calculator.js') }}?v=2.4"></script>
