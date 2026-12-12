<script type="speculationrules">
{
  "prefetch": [{
    "where": { "selector_matches": "#main-nav a:not([aria-current='page'])" },
    "eagerness": "eager"
  }],
  "prerender": [{
    "where": { "selector_matches": "#main-nav a:not([aria-current='page'])" },
    "eagerness": "moderate"
  }]
}
</script>
