<x-layouts.site>
    <x-home.header />

    <main>
        <x-home.hero />
        <x-home.about />
        <x-home.services />
        <x-home.why-us />
        <x-home.how-we-work />

        @if (config('site.sections.portfolio'))
            <x-home.gallery />
        @endif

        @if (config('site.sections.testimonials'))
            <x-home.testimonials />
        @endif

        @if (config('site.sections.blog'))
            <x-home.blog />
        @endif

        <x-home.contact />
    </main>

    <x-home.footer />
    <x-home.to-top />
</x-layouts.site>
