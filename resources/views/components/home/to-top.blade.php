<a
    href="#home"
    x-data="{ shown: false }"
    @scroll.window.throttle.100ms="shown = window.scrollY > 600"
    x-show="shown"
    x-transition.opacity.duration.200ms
    x-cloak
    class="fixed right-5 bottom-5 z-[99] flex size-[45px] items-center justify-center rounded-full bg-accent text-accent-foreground"
    aria-label="Back to top"
>
    <flux:icon.chevron-up class="size-5" />
</a>
