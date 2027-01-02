{{--
    The hero's illustration: a website taking shape in a browser, with its
    code and its phone layout alongside. Drawn in the brand palette so it
    stays sharp at any size. Decorative, so hidden from assistive tech.
    The outer <g> of each floating piece positions it; the inner one is
    free to animate in, since a CSS transform would replace the attribute.
--}}
<svg {{ $attributes->merge(['viewBox' => '-40 0 720 590', 'aria-hidden' => 'true', 'focusable' => 'false']) }} xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="hero-art-brand" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#23e0e3" />
            <stop offset="0.5" stop-color="#3868d8" />
            <stop offset="1" stop-color="#4f48db" />
        </linearGradient>
        <radialGradient id="hero-art-glow">
            <stop offset="0" stop-color="#ccddfe" stop-opacity="0.9" />
            <stop offset="0.6" stop-color="#e6fcfc" stop-opacity="0.6" />
            <stop offset="1" stop-color="#f3f7fb" stop-opacity="0" />
        </radialGradient>
        <filter id="hero-art-shadow" x="-50%" y="-50%" width="200%" height="250%">
            <feDropShadow dx="0" dy="18" stdDeviation="18" flood-color="#0b1a2e" flood-opacity="0.14" />
        </filter>
    </defs>

    <circle cx="320" cy="290" r="270" fill="url(#hero-art-glow)" class="dark:opacity-15" />

    {{-- The browser window and the site inside it. --}}
    <g transform="translate(40 70)">
        <rect width="480" height="340" rx="14" fill="#fff" filter="url(#hero-art-shadow)" />
        <path d="M0 14a14 14 0 0 1 14-14h452a14 14 0 0 1 14 14v24H0z" fill="#e5eef7" />
        <circle cx="20" cy="19" r="5" fill="#23e0e3" />
        <circle cx="36" cy="19" r="5" fill="#3868d8" />
        <circle cx="52" cy="19" r="5" fill="#4f48db" />
        <rect x="110" y="10" width="260" height="18" rx="9" fill="#fff" />
        <rect x="122" y="16.5" width="8" height="7" rx="1.5" fill="#7596b6" />
        <path d="M123.5 16.5v-2a2.5 2.5 0 0 1 5 0v2" fill="none" stroke="#7596b6" stroke-width="1.5" />
        <text x="138" y="23" font-size="11" fill="#4a7298">yourbusiness.com</text>

        <rect x="24" y="56" width="16" height="16" rx="4" fill="#0b1a2e" />
        <rect x="46" y="60" width="60" height="8" rx="4" fill="#253751" />
        <rect x="290" y="60" width="32" height="8" rx="4" fill="#cfdeee" />
        <rect x="330" y="60" width="32" height="8" rx="4" fill="#cfdeee" />
        <rect x="370" y="60" width="32" height="8" rx="4" fill="#cfdeee" />
        <rect x="414" y="56" width="42" height="16" rx="8" fill="#0b1a2e" />

        <rect x="24" y="88" width="432" height="132" rx="12" fill="url(#hero-art-brand)" />
        <circle cx="372" cy="160" r="48" fill="#fff" fill-opacity="0.16" />
        <circle cx="408" cy="124" r="22" fill="#fff" fill-opacity="0.22" />
        <rect x="48" y="112" width="190" height="14" rx="7" fill="#fff" />
        <rect x="48" y="134" width="140" height="14" rx="7" fill="#fff" />
        <rect x="48" y="160" width="170" height="7" rx="3.5" fill="#fff" fill-opacity="0.65" />
        <rect x="48" y="173" width="130" height="7" rx="3.5" fill="#fff" fill-opacity="0.65" />
        <rect x="48" y="190" width="76" height="20" rx="10" fill="#fff" />
        <rect x="62" y="197" width="48" height="6" rx="3" fill="#0b1a2e" />

        @foreach (['#23e0e3', '#3868d8', '#4f48db'] as $i => $color)
            <g transform="translate({{ 24 + $i * 148 }} 236)">
                <rect width="136" height="84" rx="10" fill="#f3f7fb" stroke="#cfdeee" />
                <circle cx="24" cy="24" r="10" fill="{{ $color }}" />
                <rect x="14" y="46" width="90" height="7" rx="3.5" fill="#253751" />
                <rect x="14" y="60" width="70" height="6" rx="3" fill="#b1c9e0" />
            </g>
        @endforeach
    </g>

    {{-- The code behind it. --}}
    <g transform="translate(0 360)">
        <g data-reveal="fade-up" style="--reveal-delay: 0.6s">
            <rect width="230" height="150" rx="14" fill="#0b1a2e" stroke="#344b6b" filter="url(#hero-art-shadow)" />
            <circle cx="18" cy="18" r="4" fill="#344b6b" />
            <circle cx="32" cy="18" r="4" fill="#344b6b" />
            <circle cx="46" cy="18" r="4" fill="#344b6b" />
            @foreach ([
                [[18, 40, '#99a4fd'], [62, 70, '#23e0e3']],
                [[30, 56, '#83abfd'], [90, 90, '#92b0ce']],
                [[30, 30, '#99a4fd'], [64, 60, '#23e0e3'], [128, 40, '#7596b6']],
                [[42, 110, '#aac6fe']],
                [[30, 70, '#92b0ce']],
                [[18, 24, '#99a4fd']],
            ] as $row => $tokens)
                @foreach ($tokens as [$x, $width, $color])
                    <rect x="{{ $x }}" y="{{ 40 + $row * 16 }}" width="{{ $width }}" height="7" rx="3.5" fill="{{ $color }}" />
                @endforeach
            @endforeach
            <rect x="48" y="118" width="2" height="11" fill="#23e0e3" />
        </g>
    </g>

    {{-- The same site on a phone. --}}
    <g transform="translate(508 190)">
        <g data-reveal="fade-up" style="--reveal-delay: 0.8s">
            <rect width="124" height="250" rx="20" fill="#0b1a2e" stroke="#344b6b" filter="url(#hero-art-shadow)" />
            <rect x="6" y="6" width="112" height="238" rx="15" fill="#fff" />
            <rect x="47" y="12" width="30" height="6" rx="3" fill="#0b1a2e" />
            <rect x="14" y="28" width="96" height="78" rx="9" fill="url(#hero-art-brand)" />
            <rect x="24" y="44" width="60" height="8" rx="4" fill="#fff" />
            <rect x="24" y="58" width="44" height="8" rx="4" fill="#fff" />
            <rect x="24" y="80" width="38" height="12" rx="6" fill="#fff" />
            @foreach (['#23e0e3', '#3868d8', '#4f48db'] as $i => $color)
                <g transform="translate(14 {{ 116 + $i * 42 }})">
                    <rect width="96" height="34" rx="7" fill="#f3f7fb" stroke="#cfdeee" />
                    <circle cx="16" cy="17" r="7" fill="{{ $color }}" />
                    <rect x="30" y="11" width="52" height="6" rx="3" fill="#253751" />
                    <rect x="30" y="21" width="36" height="5" rx="2.5" fill="#b1c9e0" />
                </g>
            @endforeach
        </g>
    </g>

    {{-- Launched. --}}
    <g transform="translate(410 26)">
        <g data-reveal="fade-up" style="--reveal-delay: 1s">
            <rect width="176" height="50" rx="25" fill="#fff" filter="url(#hero-art-shadow)" />
            <circle cx="25" cy="25" r="15" fill="#23e0e3" />
            <path d="M18 25.5l5 5 9.5-10" fill="none" stroke="#0b1a2e" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
            <text x="50" y="22" font-size="14" font-weight="700" fill="#0b1a2e">Launched</text>
            <text x="50" y="38" font-size="11" fill="#4a7298">Fast on every screen</text>
        </g>
    </g>
</svg>
