@php
    $links = array_filter([
        'home' => 'Home',
        'about' => 'About',
        'services' => 'Services',
        'how-we-work' => 'How We Work',
        'portfolio' => config('site.sections.portfolio') ? 'Portfolio' : null,
        'blog' => config('site.sections.blog') ? 'Blog' : null,
        'contact' => 'Contact',
    ]);
@endphp

{{--
    Sits over the hero at the top of the page, turns into a solid fixed bar once
    scrolled, hides while scrolling down and returns when scrolling up. The link
    for the section under the middle of the viewport is highlighted.
--}}
<header
    x-data="{
        atTop: true,
        pinned: true,
        open: false,
        active: 'home',
        lastY: 0,
        sections: @js(array_keys($links)),
        onScroll() {
            const y = window.scrollY;
            this.atTop = y <= 0;
            this.pinned = this.atTop || y < this.lastY;
            this.lastY = y;

            const probe = y + window.innerHeight / 2;
            this.active = this.sections.findLast((id) => {
                const el = document.getElementById(id);
                return el && el.offsetTop <= probe;
            }) ?? 'home';
        },
    }"
    x-init="onScroll()"
    @scroll.window.throttle.50ms="onScroll()"
    @keydown.escape.window="open = false"
    class="absolute top-0 left-0 z-[99] w-full transition-all duration-300 will-change-transform"
    :class="{
        'fixed! bg-surface shadow-soft': !atTop,
        '-translate-y-full': !pinned && !open,
    }"
>
    <div class="site-container">
        <nav class="relative flex flex-wrap items-center justify-between transition-all duration-300" :class="atTop ? 'px-4 py-2' : 'py-2.5'">
            <a href="#home" class="flex items-center gap-1.5 text-lg text-ink">
                <img class="h-10 w-10" src="{{ asset('assets/images/logo.png') }}" alt="" width="40" height="40">
                <x-home.wordmark />
            </a>

            <div class="flex items-center gap-3 lg:order-last lg:ml-[30px]">
                <x-home.theme-toggle />

                <button
                    type="button"
                    class="group lg:hidden"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-controls="site-nav"
                    aria-label="Toggle navigation"
                >
                    <span class="relative my-[5px] block h-0.5 w-[30px] bg-ink transition-all duration-300" :class="open && 'top-[7px] rotate-45'"></span>
                    <span class="relative my-[5px] block h-0.5 w-[30px] bg-ink transition-all duration-300" :class="open && 'opacity-0'"></span>
                    <span class="relative my-[5px] block h-0.5 w-[30px] bg-ink transition-all duration-300" :class="open && '-top-[7px] rotate-[135deg]'"></span>
                </button>
            </div>

            <div
                id="site-nav"
                class="absolute top-full left-0 z-10 w-full bg-surface px-3 py-1 shadow-[0_15px_20px_0_rgb(0_0_0/0.1)] lg:static lg:flex lg:w-auto lg:flex-1 lg:bg-transparent lg:p-0 lg:shadow-none max-lg:hidden"
                :class="open && 'max-lg:block!'"
            >
                <ul class="lg:mx-auto lg:flex lg:gap-[30px] xl:gap-10">
                    @foreach ($links as $id => $label)
                        <li>
                            <a
                                href="#{{ $id }}"
                                @click="open = false"
                                class="block py-1 text-base font-black text-ink transition-colors duration-300 hover:text-accent-content lg:py-2.5"
                                :class="active === '{{ $id }}' && 'text-accent-content!'"
                                :aria-current="active === '{{ $id }}' ? 'true' : null"
                            >{{ $label }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </nav>
    </div>
</header>
