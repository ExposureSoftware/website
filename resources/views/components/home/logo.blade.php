{{--
    The logo mark, in the light theme's version or the dark theme's (with a
    cyan outline that stands out on navy). Tailwind's dark: variant follows the
    .dark class, so the swap matches the site's theme toggle. Decorative: the
    wordmark next to it carries the name.
--}}
<img src="{{ asset('assets/images/logo.png') }}" alt="" width="40" height="40" {{ $attributes->class(['size-10 dark:hidden']) }}>
<img src="{{ asset('assets/images/logo-dark.png') }}" alt="" width="40" height="40" {{ $attributes->class(['hidden size-10 dark:block']) }}>
