# Exposure Software

The public website for [Exposure Software LLC](https://exposuresoftware.com), a web development consultancy in Plant City, Florida, serving Central Florida from Tampa to Orlando.

It's a single-page Laravel site: hero, About, Services, Why Us, How We Work and Contact, with a working contact form, a booking link, light and dark themes, and structured data for search engines.

## Stack

- **Laravel 13** on **PHP 8.5**
- **Livewire 4** and **Flux 2** for the contact form and UI components, with **Alpine.js** (bundled with Livewire) for small interactions
- **Tailwind CSS 4**, configured in CSS (`resources/css/app.css`), built with **Vite**
- **Pest** for tests, **Pint** and **Rector** for code style, **PHPStan/Larastan** for static analysis
- **Laravel Boost** for AI agent guidelines (`AGENTS.md`)

## Local Setup

You'll need PHP 8.5, Composer, Node (LTS) and [Laravel Herd](https://herd.laravel.com).

```bash
git clone git@github.com:ExposureSoftware/website.git exposuresoftware
cd exposuresoftware
composer setup          # installs dependencies, creates .env, migrates, builds assets
herd secure exposuresoftware
```

The site is then served at <https://exposuresoftware.test>. Herd serves it automatically, so there's no server to start.

`.env.example` is set up for this. A few settings matter locally:

| Setting | Local value | Why |
|---|---|---|
| `DB_CONNECTION` / `DB_DATABASE` | `sqlite`, with `DB_DATABASE` unset (uses `database/database.sqlite`) or an **absolute** path | A relative SQLite path fails as soon as anything touches the database. |
| `CACHE_STORE` | `file`, or `database` after `php artisan migrate` | The contact form's rate limiter uses the cache. |
| `MAIL_MAILER` | `log` | Contact form messages are written to `storage/logs/laravel.log` instead of being sent. |
| `MAIL_CONTACT_ADDRESS` | any address | Where contact form messages are delivered. Defaults to `MAIL_FROM_ADDRESS`. |

For front-end work, `npm run dev` runs Vite with hot reloading. Run `npm run build` to rebuild assets once.

## Editing Content

Public content lives in config and Blade views. Environment variables are only for secrets and values that differ between environments.

- **`config/site.php`** holds the business name, page title and description, tagline, public contact details, booking link, social profiles, structured data details, the share image, and the switches for the optional sections. Anything left `null` is hidden. The name is set once at the top and built into the other values.
- **`resources/views/components/home/`** holds one Blade component per section (`hero`, `about`, `services`, `why-us`, `how-we-work`, `contact`, `footer`, and so on), assembled in `resources/views/home.blade.php`.
- **`resources/views/components/⚡contact-form.blade.php`** is the Livewire contact form.
- **`resources/css/app.css`** holds the design tokens: the brand palette (navy, cyan, azure, violet and steel scales sampled from the logo), role colors, shadows and the page container. Dark mode remaps the role colors (`page`, `surface`, `ink`, `heading`, `body`, `line`, `accent` and so on) under a `.dark` class, so markup written with roles works in both themes. Avoid hard-coded `bg-white` or `text-black`.
- **`public/assets/images/`** holds site images. Favicons, app icons and `og-image.png` (the 1200×630 link preview image) are in `public/`.

## Quality Checks

```bash
composer test         # Pest test suite
composer lint         # apply Rector and Pint
composer lint:check   # check style without changing anything
composer analyse      # PHPStan
```

Pull requests run the same checks in GitHub Actions as **Lint**, **Static Analysis** and **Tests**. All three must pass before a pull request can merge into `master`.

The site is held to **WCAG 2.2 AA** and must work at phone (375px) and desktop (1440px) widths. See `AGENTS.md` for the full guidelines, including commit conventions.

## Contributing

- Branch from `master` and open a pull request. `master` is protected and only changes through pull requests.
- Keep commits atomic, with imperative, Title Case subjects and a body explaining why.
- Add or update tests with behavior changes.
- Agent guidelines live in `.ai/guidelines/`. Regenerate `AGENTS.md` with `php artisan boost:update --no-discover --no-interaction` rather than editing it by hand.

## Deployment

Every push to `master` triggers the **Build and Deploy** workflow. It builds the Docker image (`exposuresoftware.dockerfile`), pushes it to GitHub Container Registry, then deploys it to the `exposure-eks` Kubernetes cluster with Helm, using the charts and environment settings in the private infrastructure repository. Production is <https://exposuresoftware.com>.

## TODO

- [ ] **Portfolio section** (`sections.portfolio`): hidden. It still shows template project images and needs real case studies.
- [ ] **Testimonials section** (`sections.testimonials`): hidden. It still has template quotes, avatars and partner logos, and needs real client testimonials.
- [ ] **Blog section** (`sections.blog`): hidden. It still has template posts and needs real articles, or removal if there won't be a blog.
- [ ] **Logo variants for dark mode**: the logo (`public/assets/images/logo.png`) has a dark navy outline and silhouette that get lost on the dark theme's navy page. Generate light-on-dark variants for the header and footer logo, and consider the favicon and app icons.
- [ ] **Phone number**: add one to `config/site.php` once there's a business line.
