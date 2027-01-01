@php
    $columns = [
        'Services' => ['Business Consultancy', 'Digital Marketing', 'Market Analysis', 'Web Development'],
        'About Us' => ['Overview', 'Why us', 'Awards & Recognitions', 'Team'],
    ];

    // Simple Icons paths (CC0), drawn on a 24px grid.
    $social = [
        'Facebook' => 'M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103a8.68 8.68 0 0 1 1.141.195v3.325a8.623 8.623 0 0 0-.653-.036 26.805 26.805 0 0 0-.733-.009c-.707 0-1.259.096-1.675.309a1.686 1.686 0 0 0-.679.622c-.258.42-.374.995-.374 1.752v1.297h3.919l-.386 2.103-.287 1.564h-3.246v8.245C19.396 23.238 24 18.179 24 12.044c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.628 3.874 10.35 9.101 11.647Z',
        'X' => 'M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z',
        'Instagram' => 'M12 2.163c3.204 0 3.584.012 4.85.07 1.17.054 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.012 3.584-.07 4.85c-.053 1.17-.249 1.805-.413 2.227-.217.562-.477.96-.896 1.382-.42.419-.82.679-1.382.896-.422.164-1.057.36-2.227.413-1.266.057-1.646.07-4.85.07s-3.584-.012-4.85-.07c-1.17-.053-1.805-.249-2.227-.413a3.71 3.71 0 0 1-1.381-.896 3.71 3.71 0 0 1-.896-1.382c-.164-.422-.36-1.057-.413-2.227-.057-1.266-.07-1.646-.07-4.85s.012-3.584.07-4.85c.053-1.17.249-1.805.413-2.227.217-.562.477-.96.896-1.381.42-.42.819-.679 1.381-.896.422-.166 1.057-.361 2.227-.415 1.266-.057 1.646-.07 4.85-.07M12 0C8.741 0 8.333.014 7.053.072 5.775.13 4.902.333 4.14.63a5.88 5.88 0 0 0-2.126 1.384A5.88 5.88 0 0 0 .63 4.14C.333 4.902.131 5.775.072 7.053.012 8.333 0 8.741 0 12s.014 3.668.072 4.948c.059 1.277.261 2.15.558 2.913a5.88 5.88 0 0 0 1.384 2.126A5.88 5.88 0 0 0 4.14 23.37c.763.296 1.636.499 2.913.558C8.333 23.988 8.741 24 12 24s3.668-.014 4.948-.072c1.277-.059 2.15-.262 2.913-.558a5.88 5.88 0 0 0 2.126-1.384 5.88 5.88 0 0 0 1.384-2.126c.296-.763.499-1.636.558-2.913.06-1.28.072-1.689.072-4.948s-.014-3.667-.072-4.947c-.059-1.277-.262-2.15-.558-2.913a5.88 5.88 0 0 0-1.384-2.126A5.88 5.88 0 0 0 19.86.63C19.098.333 18.225.131 16.948.072 15.668.012 15.259 0 12 0Zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324ZM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8Zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881Z',
        'LinkedIn' => 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286ZM5.337 7.433a2.062 2.062 0 1 1 0-4.125 2.062 2.062 0 0 1 0 4.125ZM7.119 20.452H3.555V9h3.564v11.452ZM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003Z',
    ];
@endphp

<footer id="footer" class="bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('assets/images/footer-bg.jpg') }}')">
    <div class="site-container">
        <div class="grid gap-x-[30px] pt-[30px] pb-[70px] sm:grid-cols-2 lg:grid-cols-4">
            <div class="pt-10 sm:order-1">
                <a href="#home" class="inline-flex items-center gap-1.5 text-black">
                    <img class="h-10 w-10" src="{{ asset('assets/images/logo.png') }}" alt="" width="40" height="40">
                    Exposure Software
                </a>
                <p class="pt-[25px] text-base">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Repellendus, repudiandae! Totam, nemo sed? Provident.</p>
                <p class="pt-[25px] text-base">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Repellendus</p>
            </div>

            @foreach ($columns as $title => $links)
                <div @class(['pt-10', 'sm:order-3 lg:order-2' => $loop->first, 'sm:order-4 lg:order-3' => $loop->last])>
                    <h5 class="text-lg font-black text-ink! uppercase">{{ $title }}</h5>
                    <ul>
                        @foreach ($links as $link)
                            <li class="mt-[25px]"><a href="#" class="text-base text-body transition-colors duration-300 hover:text-ink">{{ $link }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach

            <div class="pt-10 sm:order-2 lg:order-4">
                <h5 class="text-lg font-black text-ink! uppercase">Contact Info</h5>
                <div class="pt-2.5">
                    <p class="pt-[15px] text-base">21 King Street, Melbourne <br> Victoria, 1202 Australia.</p>
                    <p class="pt-[15px] text-base">support@uideck.com</p>
                    <p class="pt-[15px] text-base">+99 000 555 66 22</p>

                    <ul class="mt-10 flex gap-[26px]">
                        @foreach ($social as $name => $path)
                            <li>
                                <a href="#" class="text-body transition-colors duration-300 hover:text-accent" aria-label="{{ $name }}">
                                    <svg class="size-[22px] fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $path }}" /></svg>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>
