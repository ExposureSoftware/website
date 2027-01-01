@php
    $filters = ['*' => 'See All', 'apps' => 'Apps', 'branding' => 'Branding', 'creative' => 'Creative', 'laptop' => 'Laptop', 'product' => 'Product'];

    $items = collect([
        ['image' => 'protfolio-1.jpg', 'tags' => ['apps', 'creative', 'laptop']],
        ['image' => 'protfolio-2.jpg', 'tags' => ['branding', 'creative']],
        ['image' => 'protfolio-3.jpg', 'tags' => ['apps', 'branding', 'product']],
        ['image' => 'protfolio-5.jpg', 'tags' => ['laptop', 'product']],
        ['image' => 'protfolio-4.jpg', 'tags' => ['branding', 'creative']],
        ['image' => 'protfolio-6.jpg', 'tags' => ['apps', 'laptop', 'product']],
    ])->map(function (array $item) {
        [$width, $height] = getimagesize(public_path('assets/images/'.$item['image']));

        return $item + ['src' => asset('assets/images/'.$item['image']), 'ratio' => $height / $width];
    });
@endphp

{{--
    Masonry portfolio with category filters and a lightbox (replaces Isotope
    and Magnific Popup). Each visible item goes into the currently shortest
    column, using the image's aspect ratio, as Isotope's masonry layout did.
--}}
<section
    id="portfolio"
    class="pt-[115px]"
    x-data="{
        items: @js($items->values()),
        filter: '*',
        columnCount: 3,
        lightbox: null,
        get visible() {
            return this.items.filter((item) => this.filter === '*' || item.tags.includes(this.filter));
        },
        get columns() {
            const columns = Array.from({ length: this.columnCount }, () => ({ height: 0, items: [] }));
            this.visible.forEach((item) => {
                const shortest = columns.reduce((a, b) => (b.height < a.height ? b : a));
                shortest.items.push(item);
                shortest.height += item.ratio;
            });
            return columns.map((column) => column.items);
        },
        init() {
            const lg = window.matchMedia('(min-width: 62rem)');
            const sm = window.matchMedia('(min-width: 36rem)');
            const update = () => (this.columnCount = lg.matches ? 3 : sm.matches ? 2 : 1);
            update();
            lg.addEventListener('change', update);
            sm.addEventListener('change', update);
        },
        open(item) {
            this.lightbox = this.visible.indexOf(item);
        },
        step(by) {
            const count = this.visible.length;
            this.lightbox = (this.lightbox + by + count) % count;
        },
    }"
    @keydown.escape.window="lightbox = null"
    @keydown.arrow-right.window="lightbox !== null && step(1)"
    @keydown.arrow-left.window="lightbox !== null && step(-1)"
>
    <div class="site-container">
        <div class="flex flex-wrap items-end">
            <x-home.section-title eyebrow="Portfolio" reveal="fade" delay="0.4s" class="w-full pb-5 lg:w-4/12">
                Portfolio <span>Gallery.</span>
            </x-home.section-title>

            <div class="w-full pb-5 text-center sm:text-left lg:w-8/12 lg:text-right">
                <ul>
                    @foreach ($filters as $key => $label)
                        <li class="inline-block">
                            <button
                                type="button"
                                @click="filter = '{{ $key }}'"
                                :aria-pressed="(filter === '{{ $key }}').toString()"
                                class="relative mx-[15px] mt-2.5 cursor-pointer pb-[3px] text-base text-body before:absolute before:bottom-0 before:left-0 before:h-0.5 before:w-0 before:bg-body before:transition-all before:duration-300 hover:before:w-full md:mx-0 md:ml-[50px] {{ $loop->first ? 'md:ml-0' : '' }}"
                                :class="filter === '{{ $key }}' && 'before:w-full'"
                            >{{ $label }}</button>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="flex items-start gap-x-[30px]">
            <template x-for="(column, index) in columns" :key="index">
                <div class="min-w-0 flex-1">
                    <template x-for="item in column" :key="item.image">
                        <div class="group relative mt-[30px] overflow-hidden rounded-[7px]">
                            <img :src="item.src" alt="" class="w-full">
                            <button
                                type="button"
                                @click="open(item)"
                                class="absolute top-1/2 left-1/2 size-[120px] -translate-1/2 scale-0 bg-accent transition-transform duration-300 group-hover:scale-100 focus-visible:scale-100 md:max-lg:size-20"
                                aria-label="View larger image"
                            >
                                <span class="absolute top-1/2 left-1/2 size-10 -translate-1/2 before:absolute before:top-0 before:left-1/2 before:h-full before:w-0.5 before:-translate-x-1/2 before:bg-white after:absolute after:top-1/2 after:left-0 after:h-0.5 after:w-full after:-translate-y-1/2 after:bg-white md:max-lg:size-[30px]"></span>
                            </button>
                        </div>
                    </template>
                </div>
            </template>
        </div>

        <div class="mt-[60px] text-center">
            <x-main-btn href="#">Load More</x-main-btn>
        </div>
    </div>

    {{-- Lightbox --}}
    <div
        x-cloak
        x-show="lightbox !== null"
        x-transition.opacity
        class="fixed inset-0 z-[1000] flex items-center justify-center bg-black/80 p-4"
        @click.self="lightbox = null"
        role="dialog"
        aria-modal="true"
        aria-label="Portfolio image"
    >
        <template x-if="lightbox !== null">
            <figure class="relative">
                <img :src="visible[lightbox].src" alt="" class="max-h-[85vh] w-auto shadow-2xl">
                <figcaption class="mt-2 text-right text-xs text-white/70" x-text="`${lightbox + 1} of ${visible.length}`"></figcaption>
            </figure>
        </template>

        <button type="button" @click="lightbox = null" class="absolute top-4 right-4 text-white/80 hover:text-white" aria-label="Close">
            <flux:icon.x-mark class="size-8" />
        </button>
        <button type="button" @click="step(-1)" class="absolute left-4 text-white/80 hover:text-white" aria-label="Previous image">
            <flux:icon.chevron-left class="size-10" />
        </button>
        <button type="button" @click="step(1)" class="absolute right-4 text-white/80 hover:text-white" aria-label="Next image">
            <flux:icon.chevron-right class="size-10" />
        </button>
    </div>
</section>
