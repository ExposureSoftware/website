@php
    $counters = [
        ['value' => 350, 'suffix' => '', 'label' => 'Clients', 'gradient' => 'from-[#1cbe99] to-[#05de7d]', 'delay' => '0.3s'],
        ['value' => 99, 'suffix' => '%', 'label' => 'Satisfaction', 'gradient' => 'from-[#3e2cea] to-[#4bb3f9]', 'delay' => '0.6s'],
        ['value' => 870, 'suffix' => '', 'label' => 'Projects', 'gradient' => 'from-[#f14836] to-[#ff9387]', 'delay' => '0.9s'],
    ];
@endphp

<section id="about" class="pt-[115px]">
    <div class="site-container">
        <div class="mx-auto text-center lg:w-9/12" data-reveal="fade-up" style="--reveal-delay: 0.3s">
            <h6 class="text-base font-normal tracking-[5px] uppercase text-accent md:text-lg">Welcome</h6>
            <h3 class="pt-2.5 text-2xl font-normal md:text-[32px]">
                <span class="font-bold">Our 10 years working experience to</span> take care of your business goal.
            </h3>
        </div>

        <div class="mt-[60px] text-center" data-reveal="fade" style="--reveal-delay: 0.5s">
            <img src="{{ asset('assets/images/about.png') }}" alt="" class="inline-block">
        </div>

        <div class="mx-auto pt-[45px] lg:w-10/12">
            <p data-reveal="fade-up" style="--reveal-delay: 0.4s">
                Duis et metus et massa tempus lacinia. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per
                inceptos himenaeos. Maecenas ultricies, orci molestie blandit interdum. ipsum ante pellentesque nisl, eget
                mollis turpis quam nec eros. ultricies, orci molestie blandit interdum.
            </p>

            <div class="grid gap-x-[30px] pt-[60px] sm:grid-cols-3">
                @foreach ($counters as $counter)
                    <div class="mt-[30px] flex" data-reveal="fade-up" style="--reveal-delay: {{ $counter['delay'] }}">
                        {{-- Two slanted bars --}}
                        <div class="relative w-[55px] shrink-0" aria-hidden="true">
                            @foreach ([['left-[15px] -bottom-px opacity-50'], ['left-3']] as [$position])
                                <span class="relative inline-block h-[70px] w-3.5 rotate-[25deg] bg-linear-to-r sm:max-md:w-2.5 {{ $counter['gradient'] }} {{ $position }} [clip-path:polygon(0_0,100%_12px,100%_calc(100%-6px),0_100%)]"></span>
                            @endforeach
                        </div>

                        <div
                            class="pl-2.5"
                            x-data="{ value: 0, target: {{ $counter['value'] }} }"
                            x-intersect.once="
                                const start = performance.now();
                                const tick = (now) => {
                                    const progress = Math.min((now - start) / 1000, 1);
                                    value = Math.round(target * (1 - Math.pow(1 - progress, 3)));
                                    if (progress < 1) requestAnimationFrame(tick);
                                };
                                requestAnimationFrame(tick);
                            "
                        >
                            <span class="text-5xl leading-[50px] font-bold text-ink sm:max-md:text-[32px]">
                                <span x-text="value">{{ $counter['value'] }}</span>{{ $counter['suffix'] }}
                            </span>
                            <p class="font-medium">{{ $counter['label'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
