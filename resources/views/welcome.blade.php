<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Turkish and Balkan groceries at 6640 Tecumseh Rd E, Unit 140, Windsor, Ontario.">
    <meta name="author" content="Istanbul Gourmet Market">
    <meta name="theme-color" content="#44c4d4">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="Istanbul Gourmet Market">
    <meta property="og:description" content="Turkish and Balkan groceries at 6640 Tecumseh Rd E, Unit 140, Windsor, Ontario.">
    <meta property="og:image" content="{{ asset('istanbul-gourmet-logo.png') }}">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary">
    <meta property="twitter:url" content="{{ url('/') }}">
    <meta property="twitter:title" content="Istanbul Gourmet Market">
    <meta property="twitter:description" content="Turkish and Balkan groceries at 6640 Tecumseh Rd E, Unit 140, Windsor, Ontario.">
    
    <!-- Accessibility -->
    <meta name="color-scheme" content="light dark">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="{{ url()->current() }}">
    
    <title>Istanbul Gourmet Market | Windsor, Ontario</title>
    <script>
        // The visitor's saved choice, applied before anything is drawn. See useTheme.js.
        try {
            if (localStorage.getItem('igm-theme') === 'dark') document.documentElement.dataset.theme = 'dark';
        } catch (e) {}
    </script>
    @vite('resources/js/site.js')
</head>
<body>
    <div id="app"></div>
    
    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "GroceryStore",
      "name": "Istanbul Gourmet Market",
      "description": "Turkish and Balkan groceries",
      "url": "{{ url('/') }}",
      "telephone": "+1 (226) 220-9492",
      "address": {
        "@@type": "PostalAddress",
        "streetAddress": "6640 Tecumseh Rd E, Unit 140",
        "addressLocality": "Windsor",
        "addressRegion": "ON",
        "postalCode": "N8T 1E6",
        "addressCountry": "CA"
      }
    }
    </script>
</body>
</html>
