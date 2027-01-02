{{--
    The template's pill-shaped ".main-btn", built on flux:button.
    Flux's sizing and colors are overridden with important utilities so the
    original proportions (55px tall, fully rounded, 2px navy border) hold.
    Hovering fills it with the logo's cyan.
--}}
@props(['variant' => 'solid', 'square' => false])

@php
    $classes = \Illuminate\Support\Arr::toCssClasses([
        'h-[55px]! border-2! px-[30px]! text-base! font-bold! shadow-none! transition-all! duration-400!',
        $square ? 'rounded-[5px]!' : 'rounded-full!',
        'border-accent! bg-accent! text-accent-foreground! hover:bg-cyan-300/40! hover:text-ink!' => $variant === 'solid',
        'border-accent! bg-surface! text-ink! hover:bg-cyan-300/40!' => $variant === 'outline',
        'border-transparent! bg-surface! text-ink! hover:border-accent! hover:text-accent-content!' => $variant === 'plain',
    ]);
@endphp

<flux:button {{ $attributes->class($classes) }}>{{ $slot }}</flux:button>
