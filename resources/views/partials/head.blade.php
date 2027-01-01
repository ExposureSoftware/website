<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>{{ $title ?? config('app.name') }}</title>
<meta name="description" content="{{ $description ?? 'Exposure Software helps you build the tools you need to grow your business and optimize your workflows.' }}">

<link rel="icon" href="https://exposuresoftware.s3.amazonaws.com/images/logo.svg" type="image/svg+xml">

{{-- The weights the original theme loaded; 500/600/900 fall back to their neighbors as they always have. --}}
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=nunito:300,400,700,800&display=swap" rel="stylesheet">

@vite(['resources/css/app.css', 'resources/js/app.js'])
