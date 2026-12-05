<script type="speculationrules">
{
  "prerender": [
    {
      "where": {
        "href_matches": ["/products", "/projects", "/articles", "/about", "/contact"]
      },
      "eagerness": "moderate"
    }
  ],
  "prefetch": [
    {
      "where": {
        "href_matches": "/"
      },
      "eagerness": "moderate"
    }
  ]
}
</script>
