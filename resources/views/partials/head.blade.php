<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>{{ $title ?? config('site.title') }}</title>
<meta name="description" content="{{ $description ?? config('site.description') }}">

<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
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

@vite(['resources/css/app.css', 'resources/js/app.js'])
