{{--
    The template's pill-shaped ".main-btn", built on flux:button.
    Flux's sizing and colors are overridden with important utilities so the
    original proportions (55px tall, fully rounded, 2px navy border) hold.
--}}
@props(['variant' => 'solid', 'square' => false])

@php
    $classes = \Illuminate\Support\Arr::toCssClasses([
        'h-[55px]! border-2! px-[30px]! text-base! font-bold! shadow-none! transition-all! duration-400!',
        $square ? 'rounded-[5px]!' : 'rounded-full!',
        'border-accent! bg-accent! text-white! hover:bg-[rgb(54_144_241/0.3)]! hover:text-accent!' => $variant === 'solid',
        'border-accent! bg-white! text-accent! hover:bg-[rgb(54_144_241/0.3)]!' => $variant === 'outline',
        'border-transparent! bg-white! text-ink! hover:border-accent! hover:text-accent!' => $variant === 'plain',
    ]);
@endphp

<flux:button {{ $attributes->class($classes) }}>{{ $slot }}</flux:button>
