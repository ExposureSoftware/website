<?php

test('the page describes itself for link previews', function (): void {
    config(['site.title' => 'Example Title', 'site.description' => 'An example description.']);

    $this->get('/')
        ->assertOk()
        ->assertSee('<link rel="canonical" href="'.url('/').'">', false)
        ->assertSee('<meta property="og:title" content="Example Title">', false)
        ->assertSee('<meta property="og:description" content="An example description.">', false)
        ->assertSee('<meta property="og:image" content="'.asset('og-image.png').'">', false)
        ->assertSee('<meta property="og:image:width" content="1200">', false)
        ->assertSee('<meta name="twitter:card" content="summary_large_image">', false);
});

test('the share image exists at the size the tags declare', function (): void {
    $size = getimagesize(public_path(config('site.share_image.path')));

    expect($size)->not->toBeFalse()
        ->and([$size[0], $size[1]])->toBe([config('site.share_image.width'), config('site.share_image.height')]);
});

test('the business is described as structured data', function (): void {
    config([
        'site.contact' => ['email' => 'hello@example.test', 'phone' => null, 'location' => 'Somewhere'],
        'site.social' => ['LinkedIn' => 'https://www.linkedin.com/company/example', 'GitHub' => null],
    ]);

    preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $this->get('/')->assertOk()->getContent(), $match);
    $data = json_decode($match[1] ?? '', true, flags: JSON_THROW_ON_ERROR);

    expect($data)
        ->toMatchArray([
            '@context' => 'https://schema.org',
            '@type' => 'ProfessionalService',
            'name' => 'Exposure Software',
            'legalName' => 'Exposure Software LLC',
            'foundingDate' => '2020-01-16',
            'email' => 'hello@example.test',
            'sameAs' => ['https://www.linkedin.com/company/example'],
        ])
        ->not->toHaveKey('telephone')
        ->and($data['address'])->toBe([
            '@type' => 'PostalAddress',
            'addressLocality' => 'Plant City',
            'addressRegion' => 'FL',
            'postalCode' => '33565',
            'addressCountry' => 'US',
        ])
        ->and(array_column($data['areaServed'], 'name'))->toContain('Central Florida');
});

test('config values cannot break out of the structured data script', function (): void {
    config(['site.tagline' => '</script><script>alert(1)</script>']);

    $html = $this->get('/')->assertOk()->getContent();

    expect($html)->not->toContain('</script><script>alert(1)');
});
