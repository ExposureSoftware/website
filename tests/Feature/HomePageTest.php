<?php

beforeEach(function (): void {
    config([
        'site.contact' => ['email' => null, 'phone' => null, 'location' => null],
        'site.booking_url' => null,
        'site.social' => array_fill_keys(['LinkedIn', 'GitHub', 'X', 'Facebook', 'Instagram'], null),
    ]);
});

test('placeholder sections are hidden by default', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertDontSee('id="portfolio"', false)
        ->assertDontSee('id="testimonial"', false)
        ->assertDontSee('id="brand"', false)
        ->assertDontSee('id="blog"', false)
        ->assertDontSee('href="#portfolio"', false)
        ->assertDontSee('href="#blog"', false)
        ->assertSee('href="#services"', false)
        ->assertSee('href="#contact"', false);
});

test('an enabled section is rendered and linked from the navigation', function (string $section, string $id): void {
    config(["site.sections.{$section}" => true]);

    $this->get('/')
        ->assertOk()
        ->assertSee("id=\"{$id}\"", false);
})->with([
    'portfolio' => ['portfolio', 'portfolio'],
    'testimonials' => ['testimonials', 'testimonial'],
    'blog' => ['blog', 'blog'],
]);

test('portfolio and blog get navigation links when enabled', function (): void {
    config(['site.sections.portfolio' => true, 'site.sections.blog' => true]);

    $this->get('/')
        ->assertSee('href="#portfolio"', false)
        ->assertSee('href="#blog"', false);
});

test('template contact details and fabricated stats are gone', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertDontSee('uideck')
        ->assertDontSee('Melbourne')
        ->assertDontSee('+99 000')
        ->assertDontSee('Satisfaction');
});

test('no contact details or social links render when none are configured', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertDontSee('mailto:', false)
        ->assertDontSee('tel:', false)
        ->assertDontSee('aria-label="LinkedIn"', false);
});

test('configured contact details are shown and linked', function (): void {
    config(['site.contact' => [
        'email' => 'hello@example.test',
        'phone' => '+1 (555) 010-0199',
        'location' => 'Tampa, Florida',
    ]]);

    $this->get('/')
        ->assertOk()
        ->assertSee('href="mailto:hello@example.test"', false)
        ->assertSee('href="tel:+15550100199"', false)
        ->assertSee('+1 (555) 010-0199')
        ->assertSee('Tampa, Florida');
});

test('only configured social profiles are linked', function (): void {
    config([
        'site.social.LinkedIn' => 'https://www.linkedin.com/company/example',
        'site.social.GitHub' => 'https://github.com/example',
    ]);

    $this->get('/')
        ->assertOk()
        ->assertSee('href="https://www.linkedin.com/company/example"', false)
        ->assertSee('href="https://github.com/example"', false)
        ->assertSee('aria-label="GitHub"', false)
        ->assertDontSee('aria-label="Facebook"', false)
        ->assertDontSee('aria-label="Instagram"', false)
        ->assertDontSee('aria-label="X"', false);
});

test('the hero says who we serve and where', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSeeInOrder(['Central Florida Web Development', 'from first idea to', 'from Tampa to Orlando']);
});

test('the hero offers calls to action instead of a sign-up field', function (): void {
    $html = $this->get('/')->assertOk()->getContent();

    expect($html)
        ->not->toContain('id="hero-email"')
        ->not->toContain('Sign Up')
        ->toMatch('/<a[^>]+href="#contact"[^>]*>.*?Start a project/s')
        ->toMatch('/<a[^>]+href="#services"[^>]*>.*?What we do/s');
});

test('the page title and description come from the site config', function (): void {
    config([
        'site.title' => 'Example Title | Somewhere',
        'site.description' => 'An example description for search results.',
    ]);

    $this->get('/')
        ->assertOk()
        ->assertSee('<title>Example Title | Somewhere</title>', false)
        ->assertSee('<meta name="description" content="An example description for search results.">', false);
});

test('the default title and description fit in search results', function (): void {
    expect(mb_strlen((string) config('site.title')))->toBeLessThanOrEqual(60)
        ->and(mb_strlen((string) config('site.description')))->toBeLessThanOrEqual(160);
});

test('the about section introduces the company and its founder', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSeeInOrder(['About Us', 'More than 25 years', 'marshall-davis.jpg', 'alt="Portrait of Marshall Davis"', 'Founder', 'based in Plant City', 'founded in 2020 by Marshall Davis'], false)
        ->assertDontSee('about.png')
        ->assertDontSee('Our 10 years working experience')
        ->assertDontSee('Duis et metus');
});

test('the about facts are real, not template numbers', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSeeInOrder(['Years of professional experience', '25', 'since 2015', 'Laravel', 'Based in Plant City', 'Central FL'])
        ->assertDontSee('Satisfaction')
        ->assertDontSee('>350<', false)
        ->assertDontSee('>870<', false);
});

test('why us gives three real reasons and a way to get in touch', function (): void {
    $html = $this->get('/')
        ->assertOk()
        ->assertSeeInOrder(['Why Us', 'Big-agency experience', 'Fair pricing', 'free estimate', 'Dedicated experience', 'Someone who understands', 'No playing telephone'])
        ->assertDontSee('Lorem Ipsum is simply dummy')
        ->getContent();

    expect($html)->toMatch('/id="why-us".*?<a[^>]+href="#contact"[^>]*>.*?Start a project/s');
});

test('services lists the four web development offerings as tabs', function (): void {
    $html = $this->get('/')
        ->assertOk()
        ->assertSeeInOrder(['What We Do', 'Web development,', 'Websites', 'Web Applications', 'Upgrades &amp; Rescue', 'Hosting &amp; Support'], false)
        ->assertDontSee('Agency Skill')
        ->assertDontSee('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam nec est arcu.')
        ->getContent();

    foreach (['websites', 'applications', 'upgrades', 'hosting'] as $key) {
        expect($html)
            ->toContain("id=\"{$key}-tab\"")
            ->toMatch("/id=\"{$key}\"\\s+role=\"tabpanel\"/");
    }
});

test('each service says what it includes', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSee('Built to be found in local search')
        ->assertSee('Planned with you before any code is written')
        ->assertSee('An outside review of your code and infrastructure')
        ->assertSee('Monitoring, backups and security updates');
});

test('how we work explains billing without publishing rates', function (): void {
    $html = $this->get('/')
        ->assertOk()
        ->assertSeeInOrder(['How We Work', 'Clear billing', 'Free estimate', 'Pay as you go', 'rounded down', 'Prepaid hours', 'weekly update'])
        ->getContent();

    expect($html)
        ->not->toContain('id="pricing"')
        ->not->toMatch('/\$\s?\d/')
        ->not->toContain('refund')
        ->toMatch('/support agreement.*?<a[^>]+href="#contact"/s');
});

test('the contact section invites a conversation with a plainly labelled form', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSeeInOrder(['id="contact"', 'Contact', "Let's talk about", 'The first conversation and the estimate are free', '<form', 'Name', 'Email', 'Message', 'Send message'], false)
        ->assertDontSee('Get In')
        ->assertDontSee('Enter Your')
        ->assertDontSee('Send Now');
});

test('a booking link is offered only when one is configured', function (): void {
    $this->get('/')->assertDontSee('Book a 30-minute call');

    config(['site.booking_url' => 'https://calendly.example.test/30min']);

    expect($this->get('/')->assertOk()->getContent())
        ->toMatch('/id="contact".*?<a[^>]+href="https:\/\/calendly\.example\.test\/30min"[^>]*target="_blank"[^>]*>.*?Book a 30-minute call.*?opens in a new tab/s');
});

test('the footer carries the tagline, real links and the copyright', function (): void {
    config(['site.tagline' => 'An example tagline.', 'site.booking_url' => 'https://calendly.example.test/30min']);

    $footer = str($this->get('/')->assertOk()->getContent())->after('<footer')->before('</footer>');

    expect((string) $footer)
        ->toContain('An example tagline.')
        ->toContain('href="#how-we-work"')
        ->toContain('href="#contact"')
        ->toContain('href="https://calendly.example.test/30min"')
        ->toContain('Exposure Software LLC')
        ->toContain((string) now()->year)
        ->not->toContain('href="#"')
        ->not->toContain('Lorem')
        ->not->toContain('Business Consultancy');
});

test('content hidden for entrance animations reappears if scripts never start', function (): void {
    $html = $this->get('/')->assertOk()->getContent();

    expect($html)
        ->toMatch("/<head>.*classList\\.add\\('reveal'\\).*classList\\.remove\\('reveal'\\).*<\\/head>/s")
        ->not->toContain('data-reveal="fade-up-big"');
});

test('headings form an outline with one h1 and no skipped levels', function (bool $allSections): void {
    if ($allSections) {
        config(['site.sections' => array_fill_keys(array_keys(config('site.sections')), true)]);
    }

    preg_match_all('/<h([1-6])[\s>]/', $this->get('/')->assertOk()->getContent(), $matches);
    $levels = array_map(intval(...), $matches[1]);

    expect($levels)->not->toBeEmpty()
        ->and($levels[0])->toBe(1)
        ->and(array_count_values($levels)[1])->toBe(1);

    foreach (array_slice($levels, 1) as $index => $level) {
        expect($level)->toBeLessThanOrEqual($levels[$index] + 1);
    }
})->with(['default sections' => false, 'all sections enabled' => true]);

test('the business name and legal name come from config', function (): void {
    config([
        'site.name' => 'Acme Widgets',
        'site.business.legal_name' => 'Acme Widgets Inc.',
        'site.business.founding_date' => '2011-05-01',
    ]);

    $html = $this->get('/')->assertOk()->getContent();

    expect(substr_count($html, '<strong>Acme</strong> Widgets'))->toBe(2)
        ->and($html)->toContain('<meta property="og:site_name" content="Acme Widgets">')
        ->and($html)->toContain('&copy; 2011&ndash;'.now()->year.' Acme Widgets Inc.');
});

test('dark mode follows the system by default and can be chosen in the header', function (): void {
    $html = $this->get('/')->assertOk()->getContent();
    $head = str($html)->after('<head>')->before('</head>');
    $header = str($html)->after('<header')->before('</header>');

    expect((string) $head)->toContain('prefers-color-scheme: dark')->toContain('flux.appearance');

    expect((string) $header)
        ->toContain('aria-label="Color theme"')
        ->toContain("\$flux.appearance = 'light'")
        ->toContain("\$flux.appearance = 'dark'")
        ->toContain("\$flux.appearance = 'system'");
});
