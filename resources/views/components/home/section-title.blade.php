{{--
    Small uppercase eyebrow over the section's 32px h2 heading; a <span> in the slot renders
    in the regular weight. Pass :reveal="false" when a parent already animates in.
--}}
@props(['eyebrow', 'centered' => false, 'reveal' => 'fade-up', 'delay' => '0.2s'])

<div {{ $attributes->class(['text-center' => $centered]) }} @if ($reveal) data-reveal="{{ $reveal }}" style="--reveal-delay: {{ $delay }}" @endif>
    <p class="mb-2 text-base leading-[1.2] font-normal uppercase text-accent-content md:text-lg">{{ $eyebrow }}</p>
    <h2 class="pt-2.5 text-2xl md:text-[32px] lg:text-[30px] xl:text-[32px] [&_span]:font-normal">{{ $slot }}</h2>
</div>
