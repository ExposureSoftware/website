@php
    /**
     * Facts shown under the introduction. A numeric value counts up when it
     * scrolls into view; anything else is shown as written.
     *
     * @var list<array{value: int|string, suffix?: string, label: string, gradient: string}> $facts
     */
    $facts = [
        ['value' => 25, 'suffix' => '+', 'label' => 'Years of professional experience', 'gradient' => 'from-cyan-300 to-azure-600'],
        ['value' => 'Laravel', 'label' => 'Our framework of choice since 2015', 'gradient' => 'from-azure-600 to-violet-700'],
        ['value' => 'Central FL', 'label' => 'Based in Plant City', 'gradient' => 'from-violet-700 to-navy-950 dark:to-azure-300'],
    ];
@endphp

<section id="about" class="pt-[115px]">
    <div class="site-container">
        <div class="mx-auto text-center lg:w-9/12" data-reveal="fade-up" style="--reveal-delay: 0.3s">
            <p class="mb-2 text-base leading-[1.2] font-normal tracking-[5px] uppercase text-accent-content md:text-lg">About Us</p>
            <h2 class="mb-4 pt-2.5 text-2xl leading-snug font-normal text-heading md:text-[32px]">
                <span class="font-bold">More than 25 years</span> of professional experience, working for you.
            </h2>
        </div>

        <div class="grid items-center gap-x-[50px] gap-y-10 pt-[50px] lg:grid-cols-12">
            <figure class="mx-auto w-[220px] sm:w-[260px] lg:col-span-4 lg:w-full lg:max-w-[300px]" data-reveal="fade" style="--reveal-delay: 0.4s">
                <div class="rounded-full bg-linear-to-br from-cyan-300 via-azure-600 to-violet-700 p-1.5 shadow-card">
                    <img
                        src="{{ asset('assets/images/marshall-davis.jpg') }}"
                        alt="Portrait of Marshall Davis"
                        width="720"
                        height="720"
                        loading="lazy"
                        class="aspect-square w-full rounded-full border-4 border-surface object-cover"
                    >
                </div>
                <figcaption class="mt-5 text-center">
                    <span class="block text-lg font-bold text-ink">Marshall Davis</span>
                    <span class="text-sm">Founder</span>
                </figcaption>
            </figure>

            <div class="lg:col-span-8">
                <p data-reveal="fade-up" style="--reveal-delay: 0.4s">
                    Exposure Software is a web development company based in Plant City, right between Tampa and Orlando.
                    It was founded in 2020 by Marshall Davis, who brings more than 25 years of professional experience to every
                    project, including the last decade building and running web applications in PHP and Laravel.
                </p>

                <p class="mb-0" data-reveal="fade-up" style="--reveal-delay: 0.5s">
                    That decade took him through a Tampa software agency, lead engineering roles, and a staff engineer and
                    engineering manager position at a fast-growing sports-technology company: leading development teams,
                    moving products between cloud providers, automating testing and deployment, and keeping long-running
                    applications upgraded and healthy. Exposure Software puts that experience to work directly for local
                    businesses and new ventures.
                </p>
            </div>
        </div>

        <div class="mx-auto pt-[15px] lg:w-10/12">
            <dl class="grid gap-x-[30px] pt-[30px] sm:grid-cols-3">
                @foreach ($facts as $fact)
                    <div class="mt-[30px] flex" data-reveal="fade-up" style="--reveal-delay: {{ 0.3 * $loop->iteration }}s">
                        {{-- Two slanted bars in the logo's gradient --}}
                        <div class="relative w-[55px] shrink-0" aria-hidden="true">
                            @foreach (['left-[15px] -bottom-px opacity-50', 'left-3'] as $position)
                                <span class="relative inline-block h-[70px] w-3.5 rotate-[25deg] bg-linear-to-r sm:max-md:w-2.5 {{ $fact['gradient'] }} {{ $position }} [clip-path:polygon(0_0,100%_12px,100%_calc(100%-6px),0_100%)]"></span>
                            @endforeach
                        </div>

                        <div class="flex flex-col-reverse justify-end pl-2.5">
                            <dt class="font-medium">{{ $fact['label'] }}</dt>
                            <dd class="text-[32px] leading-[50px] font-bold text-ink sm:max-md:text-2xl lg:text-[40px]">
                                @if (is_int($fact['value']))
                                    <span
                                        x-data="{ value: {{ $fact['value'] }}, target: {{ $fact['value'] }} }"
                                        x-intersect.once="
                                            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                                            const start = performance.now();
                                            const tick = (now) => {
                                                const progress = Math.min((now - start) / 1000, 1);
                                                value = Math.round(target * (1 - Math.pow(1 - progress, 3)));
                                                if (progress < 1) requestAnimationFrame(tick);
                                            };
                                            requestAnimationFrame(tick);
                                        "
                                        x-text="value"
                                    >{{ $fact['value'] }}</span>{{ $fact['suffix'] ?? '' }}
                                @else
                                    {{ $fact['value'] }}
                                @endif
                            </dd>
                        </div>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</section>
