<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>{{ $title ?? config('site.title') }}</title>
<meta name="description" content="{{ $description ?? config('site.description') }}">
<link rel="canonical" href="{{ url()->current() }}">

{{-- Link previews on LinkedIn, Facebook, Slack, iMessage and X. --}}
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ config('site.name') }}">
<meta property="og:locale" content="en_US">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:title" content="{{ $title ?? config('site.title') }}">
<meta property="og:description" content="{{ $description ?? config('site.description') }}">
<meta property="og:image" content="{{ asset(config('site.share_image.path')) }}">
<meta property="og:image:width" content="{{ config('site.share_image.width') }}">
<meta property="og:image:height" content="{{ config('site.share_image.height') }}">
<meta property="og:image:alt" content="{{ config('site.share_image.alt') }}">
<meta name="twitter:card" content="summary_large_image">

@include('partials.structured-data')

<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
{{-- Browsers that support it pick the icon for their own light or dark UI; the .ico is the fallback. --}}
<link rel="icon" type="image/png" href="{{ asset('favicon-light.png') }}" sizes="32x32" media="(prefers-color-scheme: light)">
<link rel="icon" type="image/png" href="{{ asset('favicon-dark.png') }}" sizes="32x32" media="(prefers-color-scheme: dark)">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
<link rel="manifest" href="{{ asset('site.webmanifest') }}">
<meta name="theme-color" content="#0b1a2e">

{{-- The weights the original theme loaded; 500/600/900 fall back to their neighbors as they always have. --}}
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=nunito:300,400,700,800&display=swap" rel="stylesheet">

{{-- Hide [data-reveal] content for its entrance animation only while scripts run; app.js sets window.revealStarted. --}}
<script>
    document.documentElement.classList.add('reveal');
    setTimeout(() => window.revealStarted || document.documentElement.classList.remove('reveal'), 3000);
</script>

@fluxAppearance

@vite(['resources/css/app.css', 'resources/js/app.js'])
