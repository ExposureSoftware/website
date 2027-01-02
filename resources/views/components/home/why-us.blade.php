@php
    /**
     * @var list<array{icon: string, color: string, title: string, body: string}> $reasons
     */
    $reasons = [
        [
            'icon' => 'banknotes',
            'color' => 'bg-cyan-300 text-navy-950',
            'title' => 'Fair pricing',
            'body' => 'You pay for the work, not for an agency\'s overhead. There are no account managers or sales teams built into your bill. Every project starts with a free estimate, and a weekly update shows exactly what you\'re paying for.',
        ],
        [
            'icon' => 'academic-cap',
            'color' => 'bg-azure-600 text-white',
            'title' => 'Dedicated experience',
            'body' => 'Your project gets more than 25 years of professional experience from start to finish. The person who plans it is the person who builds it, and it is never handed off to a junior team.',
        ],
        [
            'icon' => 'chat-bubble-left-right',
            'color' => 'bg-violet-700 text-white',
            'title' => 'Someone who understands',
            'body' => 'Describe what you\'re picturing in plain language. We\'ll turn it into something real, explain the trade-offs along the way, and you\'ll always talk directly to the people doing the work. No playing telephone.',
        ],
    ];
@endphp

<section id="why-us" class="pt-[105px]">
    <div class="site-container">
        <x-home.section-title eyebrow="Why Us" class="md:w-8/12 lg:w-7/12">
            Big-agency experience, <span>small-business attention.</span>
        </x-home.section-title>

        <div class="mt-[60px] bg-surface shadow-card" data-reveal="fade-up" style="--reveal-delay: 0.6s">
            <div class="grid lg:grid-cols-3">
                @foreach ($reasons as $reason)
                    <div @class([
                        'flex px-5 pt-[50px] pb-[30px] sm:px-[30px] lg:px-5 lg:pt-[65px]',
                        'border-t border-line lg:border-t-0' => ! $loop->first,
                        'lg:border-x lg:border-line' => $loop->iteration === 2,
                    ])>
                        <div class="flex size-14 shrink-0 items-center justify-center rounded-full {{ $reason['color'] }}" aria-hidden="true">
                            <flux:icon :icon="$reason['icon']" variant="outline" class="size-7" />
                        </div>
                        <div class="pl-[25px]">
                            <h3 class="text-lg font-bold">{{ $reason['title'] }}</h3>
                            <p class="mt-[15px] mb-0">{{ $reason['body'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pt-[25px] pb-[30px] text-center">
                <x-main-btn href="#contact" variant="outline">Start a project</x-main-btn>
            </div>
        </div>
    </div>
</section>
