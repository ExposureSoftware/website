@php
    /**
     * How engagements are billed. No rates are published yet on purpose.
     *
     * @var list<array{icon: string, title: string, body: string}> $options
     */
    $options = [
        [
            'icon' => 'clipboard-document-check',
            'title' => 'Free estimate',
            'body' => 'Tell us what you need and we\'ll scope it with you at no cost. You\'ll know what to expect, and exactly how billing works, before any work begins.',
        ],
        [
            'icon' => 'clock',
            'title' => 'Pay as you go',
            'body' => 'Billed hourly for the time actually spent, recorded in quarter hours and always rounded down. Invoiced weekly or monthly, with an alert or a pause before you reach a budget you set.',
        ],
        [
            'icon' => 'wallet',
            'title' => 'Prepaid hours',
            'body' => 'Buy time in blocks of ten hours at a lower rate, then use it whenever you need it. We\'ll let you know as your balance runs low.',
        ],
    ];
@endphp

<section id="how-we-work" class="pt-[115px]">
    <div class="site-container">
        <x-home.section-title eyebrow="How We Work" centered class="mx-auto sm:w-9/12 md:w-8/12 lg:w-6/12">
            Clear billing, <span>no surprises.</span>
        </x-home.section-title>

        <ul class="grid gap-[30px] pt-[30px] md:grid-cols-3">
            @foreach ($options as $option)
                <li class="flex flex-col rounded-[7px] bg-surface px-[30px] pt-10 pb-[35px] shadow-card" data-reveal="fade-up" style="--reveal-delay: {{ 0.2 + 0.2 * $loop->iteration }}s">
                    <div class="flex size-14 items-center justify-center rounded-full bg-navy-950 text-cyan-300 dark:bg-navy-800" aria-hidden="true">
                        <flux:icon :icon="$option['icon']" variant="outline" class="size-7" />
                    </div>
                    <h3 class="mt-[25px] text-xl font-bold">{{ $option['title'] }}</h3>
                    <p class="mt-[10px] mb-0">{{ $option['body'] }}</p>
                </li>
            @endforeach
        </ul>

        <p class="mt-[45px] mb-0 flex items-start justify-center gap-3 text-base text-ink" data-reveal="fade-up" style="--reveal-delay: 0.3s">
            <flux:icon.check-circle variant="solid" class="mt-0.5 size-5 shrink-0 text-accent-content" />
            <span>Whichever you choose, you'll get a weekly update showing exactly what you're paying for.</span>
        </p>

        <div class="mt-[30px] flex flex-col items-center gap-4 rounded-[7px] border border-line px-[30px] py-[25px] text-center md:flex-row md:justify-between md:text-left" data-reveal="fade-up" style="--reveal-delay: 0.4s">
            <p class="mb-0 text-base text-ink">
                <strong>Need guaranteed response times or ongoing coverage?</strong>
                Ask about a support agreement built around your business.
            </p>
            <x-main-btn href="#contact" variant="outline" class="shrink-0">Let's talk</x-main-btn>
        </div>
    </div>
</section>
