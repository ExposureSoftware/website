@php
    /*
     * Describes the business to search engines as schema.org JSON-LD. JSON_HEX_TAG
     * keeps any "</script>" in config values from ending the script element.
     */
    $business = config('site.business');
    $contact = config('site.contact');

    /** @var array<string, mixed> $data */
    $data = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'ProfessionalService',
        '@id' => url('/').'/#business',
        'name' => config('site.name'),
        'legalName' => $business['legal_name'],
        'slogan' => config('site.tagline'),
        'description' => config('site.description'),
        'url' => url('/'),
        'logo' => asset('icon-512.png'),
        'image' => asset(config('site.share_image.path')),
        'email' => $contact['email'],
        'telephone' => $contact['phone'],
        'foundingDate' => $business['founding_date'],
        'founder' => ['@type' => 'Person', 'name' => $business['founder']],
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => $business['locality'],
            'addressRegion' => $business['region'],
            'postalCode' => $business['postal_code'],
            'addressCountry' => $business['country'],
        ],
        'areaServed' => array_map(fn (string $place): array => ['@type' => 'Place', 'name' => $place], $business['area_served']),
        'sameAs' => array_values(array_filter(config('site.social'))),
    ]);
@endphp
<script type="application/ld+json">{!! json_encode($data, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_THROW_ON_ERROR) !!}</script>
