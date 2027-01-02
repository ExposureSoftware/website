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
