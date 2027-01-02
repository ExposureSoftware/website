<?php

test('the page links self-hosted icons that exist', function (): void {
    $html = $this->get('/')->assertOk()->getContent();

    preg_match_all('/<link rel="(?:icon|apple-touch-icon|manifest)" href="([^"]+)"/', $html, $matches);

    expect($matches[1])->toHaveCount(3);

    foreach ($matches[1] as $href) {
        expect($href)->toStartWith(config('app.url'))
            ->and(public_path(parse_url($href, PHP_URL_PATH)))->toBeFile();
    }
});

test('the header and footer swap to a dark logo in the dark theme', function (): void {
    $html = $this->get('/')->assertOk()->getContent();

    foreach (['header', 'footer'] as $landmark) {
        $section = (string) str($html)->after("<{$landmark}")->before("</{$landmark}>");

        expect($section)
            ->toMatch('#<img src="'.preg_quote(asset('assets/images/logo.png'), '#').'"[^>]*class="[^"]*dark:hidden#')
            ->toMatch('#<img src="'.preg_quote(asset('assets/images/logo-dark.png'), '#').'"[^>]*class="[^"]*hidden[^"]*dark:block#');
    }

    expect(public_path('assets/images/logo-dark.png'))->toBeFile();
});

test('browsers get a favicon for their light or dark UI', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSee('href="'.asset('favicon-light.png').'" sizes="32x32" media="(prefers-color-scheme: light)"', false)
        ->assertSee('href="'.asset('favicon-dark.png').'" sizes="32x32" media="(prefers-color-scheme: dark)"', false);

    expect(public_path('favicon-light.png'))->toBeFile()
        ->and(public_path('favicon-dark.png'))->toBeFile();
});

test('the header and footer use the self-hosted logo', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSee(asset('assets/images/logo.png'), false)
        ->assertDontSee('s3.amazonaws.com', false);
});

test('the web manifest is valid and its icons exist', function (): void {
    $manifest = json_decode((string) file_get_contents(public_path('site.webmanifest')), true, flags: JSON_THROW_ON_ERROR);

    expect($manifest)->toMatchArray(['name' => 'Exposure Software', 'start_url' => '/', 'theme_color' => '#0b1a2e'])
        ->and($manifest['icons'])->not->toBeEmpty();

    foreach ($manifest['icons'] as $icon) {
        expect(public_path(ltrim($icon['src'], '/')))->toBeFile();

        [$width, $height] = getimagesize(public_path(ltrim($icon['src'], '/')));
        expect("{$width}x{$height}")->toBe($icon['sizes']);
    }
});
