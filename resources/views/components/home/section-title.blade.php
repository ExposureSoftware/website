{{--
    Small uppercase navy eyebrow over a 32px heading; a <span> in the slot renders
    in the regular weight. Pass :reveal="false" when a parent already animates in.
--}}
@props(['eyebrow', 'centered' => false, 'reveal' => 'fade-up', 'delay' => '0.2s'])

<div {{ $attributes->class(['text-center' => $centered]) }} @if ($reveal) data-reveal="{{ $reveal }}" style="--reveal-delay: {{ $delay }}" @endif>
    <h6 class="text-base font-normal uppercase text-accent-content md:text-lg">{{ $eyebrow }}</h6>
    <h4 class="pt-2.5 text-2xl md:text-[32px] lg:text-[30px] xl:text-[32px] [&_span]:font-normal">{{ $slot }}</h4>
</div>
