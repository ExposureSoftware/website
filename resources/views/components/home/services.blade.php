@php
    /**
     * @var array<string, array{icon: string, label: string, title: string, tagline: string, body: string, includes: list<string>}> $tabs
     */
    $tabs = [
        'websites' => [
            'icon' => 'globe-alt',
            'label' => 'Websites',
            'title' => 'Websites',
            'tagline' => 'that bring in business.',
            'body' => 'Your website is often the first impression your business makes. We design and build sites that load quickly, look right on every screen, show up in local search, and are easy for you to keep up to date, whether you are launching something new or replacing a site that is holding you back.',
            'includes' => [
                'Designed for phones and desktops alike',
                'Built to be found in local search',
                'Content you can update yourself',
                'Contact and request forms that reach you',
            ],
        ],
        'applications' => [
            'icon' => 'squares-2x2',
            'label' => 'Web Applications',
            'title' => 'Web applications',
            'tagline' => 'built around how you work.',
            'body' => 'When off-the-shelf software does not fit, we build what does: customer portals, booking and scheduling, internal dashboards, and tools that replace the spreadsheets your business has outgrown.',
            'includes' => [
                'Planned with you before any code is written',
                'Secure sign-in and the right access for each person',
                'Connections to the services you already use',
                'Tested and built to grow with your business',
            ],
        ],
        'upgrades' => [
            'icon' => 'arrow-path',
            'label' => 'Upgrades & Rescue',
            'title' => 'Upgrades and rescue',
            'tagline' => 'for the app you already have.',
            'body' => 'Inherited an aging application, or lost touch with the developer who built it? We take over existing projects, get them stable and bring them up to date, with particular depth in upgrading Laravel applications across major versions.',
            'includes' => [
                'An outside review of your code and infrastructure',
                'Step-by-step upgrades that keep you running',
                'Automated tests so fixes stay fixed',
                'Clear documentation for whoever comes next',
            ],
        ],
        'hosting' => [
            'icon' => 'server-stack',
            'label' => 'Hosting & Support',
            'title' => 'Hosting and support',
            'tagline' => 'long after launch.',
            'body' => 'Launch day is the beginning. We set up reliable cloud hosting, automated deployments and monitoring, then stay on hand for updates, fixes and improvements so your site or app keeps running the way it should.',
            'includes' => [
                'Cloud setup on AWS, Azure or your provider of choice',
                'Automated, repeatable deployments',
                'Monitoring, backups and security updates',
                'Ongoing maintenance and improvements',
            ],
        ],
    ];

    $keys = array_keys($tabs);
@endphp

<section id="services" class="pt-[115px]">
    <div class="site-container">
        <x-home.section-title eyebrow="What We Do" centered class="mx-auto sm:w-9/12 md:w-8/12 lg:w-6/12 xl:w-5/12">
            Web development, <span>start to finish.</span>
        </x-home.section-title>

        {{-- Tabs follow the WAI-ARIA pattern: arrow keys, Home and End move between them. --}}
        <div
            class="pt-[30px]"
            x-data="{
                tab: @js($keys[0]),
                keys: @js($keys),
                select(key) {
                    this.tab = key;
                    this.$nextTick(() => document.getElementById(`${key}-tab`).focus());
                },
                move(by) {
                    const index = this.keys.indexOf(this.tab);
                    this.select(this.keys[(index + by + this.keys.length) % this.keys.length]);
                },
            }"
        >
            <div
                class="grid grid-cols-2 sm:flex sm:justify-center sm:border-b-2 sm:border-line"
                role="tablist"
                aria-label="Services"
                data-reveal="fade"
                style="--reveal-delay: 0.5s"
                @keydown.arrow-right.prevent="move(1)"
                @keydown.arrow-left.prevent="move(-1)"
                @keydown.home.prevent="select(keys[0])"
                @keydown.end.prevent="select(keys[keys.length - 1])"
            >
                @foreach ($tabs as $key => $tab)
                    <button
                        type="button"
                        role="tab"
                        id="{{ $key }}-tab"
                        aria-controls="{{ $key }}"
                        :aria-selected="(tab === '{{ $key }}').toString()"
                        :tabindex="tab === '{{ $key }}' ? 0 : -1"
                        @click="tab = '{{ $key }}'"
                        class="relative flex min-h-[72px] w-full items-center border-b-2 border-line px-[15px] py-3 text-left text-body transition-colors duration-300 before:absolute before:-bottom-0.5 before:left-0 before:h-0.5 before:w-full before:bg-accent before:opacity-0 before:transition-opacity before:duration-300 hover:text-accent-content sm:w-auto sm:border-b-0 sm:px-2.5 md:px-[15px] lg:px-[25px]"
                        :class="tab === '{{ $key }}' && 'text-accent-content! before:opacity-100'"
                    >
                        <flux:icon :icon="$tab['icon']" variant="outline" class="size-8 shrink-0 stroke-1 md:size-10" />
                        <span class="pl-2.5 text-sm font-medium md:pl-[15px]">{{ $tab['label'] }}</span>
                    </button>
                @endforeach
            </div>

            @foreach ($tabs as $key => $tab)
                <div
                    id="{{ $key }}"
                    role="tabpanel"
                    tabindex="0"
                    aria-labelledby="{{ $key }}-tab"
                    x-show="tab === '{{ $key }}'"
                    x-transition.opacity.duration.150ms
                    @if (! $loop->first) x-cloak @endif
                    class="grid gap-x-[30px] lg:grid-cols-2"
                >
                    {{-- The logo's coat gradient, standing in for a photo until we have real project imagery. --}}
                    <div class="mt-[50px] flex min-h-[200px] items-center justify-center rounded-[7px] bg-linear-to-br from-cyan-300 via-azure-600 to-violet-700 lg:min-h-[360px]" aria-hidden="true">
                        <flux:icon :icon="$tab['icon']" variant="outline" class="size-24 stroke-1 text-white lg:size-40" />
                    </div>

                    <div class="mt-[45px]">
                        <h3 class="text-[26px] leading-tight md:text-[40px] [&_span]:font-normal">
                            {{ $tab['title'] }} <span>{{ $tab['tagline'] }}</span>
                        </h3>
                        <p class="mt-[25px]">{{ $tab['body'] }}</p>

                        <ul class="mt-[25px] grid gap-3">
                            @foreach ($tab['includes'] as $item)
                                <li class="flex items-start gap-3 text-ink">
                                    <flux:icon.check-circle variant="solid" class="mt-0.5 size-5 shrink-0 text-accent-content" />
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
