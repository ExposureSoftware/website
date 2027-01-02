@php
    $posts = [
        ['image' => 'news-1.jpg', 'author' => 'Isabela Moreira', 'avatar' => 'author-1.jpg', 'delay' => '0.4s'],
        ['image' => 'news-2.jpg', 'author' => 'Elon Musk', 'avatar' => 'author-2.jpg', 'delay' => '0.7s'],
        ['image' => 'news-3.jpg', 'author' => 'Fiona', 'avatar' => 'author-3.jpg', 'delay' => '1s'],
    ];
@endphp

<section id="blog" class="pt-[115px]">
    <div class="site-container">
        <x-home.section-title eyebrow="Our Blog" centered delay="0.3s" class="mx-auto pb-5 lg:w-4/12">
            Letest <span>News.</span>
        </x-home.section-title>

        <div class="flex flex-wrap justify-center gap-x-[30px] lg:flex-nowrap">
            @foreach ($posts as $post)
                <article class="mt-[30px] w-full sm:w-8/12 md:w-[calc(50%-15px)] lg:w-1/3" data-reveal="fade-up" style="--reveal-delay: {{ $post['delay'] }}">
                    <a href="#" class="block">
                        <img src="{{ asset('assets/images/'.$post['image']) }}" alt="" class="w-full">
                    </a>
                    <div class="pt-[25px]">
                        <h3>
                            <a href="#" class="text-xl font-semibold text-ink transition-colors duration-300 hover:text-accent-content md:max-lg:text-2xl xl:text-2xl">
                                Nulla eget urna at tortor turpi feugiat tristique in sit.
                            </a>
                        </h3>
                        <div class="flex items-center pt-5">
                            <img src="{{ asset('assets/images/'.$post['avatar']) }}" alt="" class="w-[65px] rounded-full">
                            <div class="pl-5">
                                <p class="mb-0 text-sm leading-[1.2] font-normal text-accent-content!">Posted by</p>
                                <p class="mt-[5px] text-base font-semibold">{{ $post['author'] }}</p>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
