<laravel-boost-guidelines>
=== .ai/accessibility rules ===

## Accessibility

This is a business's public website, so it must be accessible to everyone, including people using screen readers, keyboards or zoom. The ADA applies to it, and WCAG 2.2 Level AA is the standard we hold every page to.

- Semantic HTML first: one `h1` per page, headings in order without skipping levels, landmarks (`header`, `nav`, `main`, `footer`), real `<button>`s for actions and `<a>`s for navigation, lists for lists.
- Every image has meaningful `alt` text, or `alt=""` when purely decorative. Decorative icons get `aria-hidden="true"`; icon-only controls get an `aria-label`.
- Color contrast of at least 4.5:1 for normal text and 3:1 for large text, icons and control borders. Check new color pairings against the palette in `resources/css/app.css`, and never rely on color alone to convey meaning.
- Everything works with a keyboard alone, in a sensible order, with a clearly visible focus indicator. Custom widgets (tabs, menus, dialogs, carousels) follow the WAI-ARIA Authoring Practices, including focus management and Escape to close.
- Form fields have visible labels, errors are announced and tied to their field, and inputs use the right `type` and `autocomplete`.
- Respect `prefers-reduced-motion`, don't auto-play motion without a way to pause it, and never hide content behind animation so that it is invisible if scripts fail.
- Pages stay usable at 200% zoom and 320px width without horizontal scrolling.
- Cover accessibility-relevant markup in tests (labels, ARIA attributes, heading structure) and check keyboard use and focus in the browser when changing interactive UI.

=== .ai/git rules ===

## Git History

Commit history matters in this project. Keep it clean, atomic and useful to someone reading `git log` later.

- One logical change per commit. Each commit should build and pass the tests on its own.
- Don't mix unrelated changes: keep refactors, formatting, dependency changes and behavior changes in separate commits (e.g. "Add Laravel Pint With the Laravel Preset", then "Apply Pint").
- Commit tests together with the change they cover.
- Subject line: imperative mood, Title Case, no trailing period, about 72 characters at most (e.g. "Keep Public Contact Details in Config, Not Env").
- Body, when the subject isn't enough: explain why the change was made and anything non-obvious, not a line-by-line list of what the diff already shows.
- Fold fixes for unmerged work into the commit they belong to instead of stacking "fix" commits on a pull request branch. Ask before force-pushing.
- Land changes on `master` through pull requests.

=== .ai/responsive rules ===

## Mobile and Desktop

Every page must work well on both phones and desktops. Treat mobile as a first-class target, not an afterthought.

- Check each UI change at a phone width (about 375px) and a desktop width (about 1440px), and at the tablet widths in between when the layout changes there. Look at it in a browser, not just in the markup.
- Write Tailwind mobile-first: unprefixed utilities for the smallest screens, then `sm:`, `md:`, `lg:` and up to adapt. The breakpoints are defined in `resources/css/app.css`.
- No horizontal scrolling, clipped text or overlapping elements at any width.
- Tap targets at least 44px, readable text without zooming, and inputs with the right `type` and `autocomplete` so phones show the right keyboard and autofill.
- Keep phones in mind for weight and motion too: size images for their display, avoid large off-screen animations, and respect `prefers-reduced-motion`.

=== .ai/theming rules ===

## Colors and Dark Mode

The site has light and dark themes. Dark mode follows the visitor's system setting by default, and the header's theme toggle (`resources/views/components/home/theme-toggle.blade.php`) lets them choose Light, Dark or System. Flux's `@fluxAppearance` sets a `.dark` class on `<html>`, and Tailwind's `dark:` variant is tied to that class in `resources/css/app.css`.

- Color markup with the palette's roles, not fixed colors: `bg-page`, `bg-surface` (cards, bars, menus), `text-ink`, `text-heading`, `text-body`, `border-line`, `bg-soft`, `bg-accent` with `text-accent-foreground`, and `text-accent-content`. The `.dark` block in `resources/css/app.css` remaps every role, so markup written with roles works in both themes without extra classes.
- Don't use `bg-white`, `text-black` or fixed navy fills for page content. They stay the same in dark mode and break it. When a fixed brand color is intentional (gradients, icon circles, the hero graphic), check it on the navy dark page too, and add a `dark:` variant if it disappears or loses contrast.
- Show the logo with `<x-home.logo />`, which swaps `logo.png` for `logo-dark.png` (cyan outline) in the dark theme. Don't reference `logo.png` directly, since its navy outline disappears on the dark page.
- Add a new role to both the `@theme` block and the `.dark` block rather than scattering `dark:` overrides through the markup.
- Check every UI change in both themes. Text must meet WCAG AA contrast (4.5:1, or 3:1 for large text) against its background in light and dark.
- The hidden Portfolio, Testimonials and Blog sections still use the template's fixed light colors. Move them onto roles before enabling them.

=== foundation rules ===

- This is a Laravel application on PHP 8.5. Use the APIs of each package's installed major version.
- Do not add base folders, change dependencies, or create documentation files without approval.

=== boost rules ===

- Use `search-docs` before changes that depend on Laravel ecosystem APIs (not copy-only edits), and reuse results already in context. Use several broad topic queries without package names.
- If `.ai/rules` exists, you MUST read @.ai/rules/index.md, every rule file matching the paths in scope, and `grep -rin` hits in `.ai/rules` before planning or editing.
- Run Artisan commands as `php artisan <command> --no-interaction`.
- Do not create records with tinker without approval.

=== php rules ===

- Use TitleCase for Enum keys: `FavoritePerson`.
- Prefer PHPDoc blocks with array shapes over inline comments.

=== herd rules ===

- Herd always serves the app at `https?://[kebab-case-project-dir].test`; never start a server. Get URLs from `get-absolute-url`.

=== tests rules ===

- Add or update tests for behavior changes (not copy or styling) covering the change and its failure modes, and run them.

=== laravel/core rules ===

- Create files with `php artisan make:` commands.
- To apply or verify a migration, run `php artisan migrate`. Run `migrate:fresh`, `migrate:refresh`, `migrate:reset`, or `db:wipe` only when the user asks, because they drop every table.

- When creating models, create factories and seeders for them too and ask the user what else they need.

- For APIs, use Eloquent API Resources and versioning unless existing routes don't.

=== laravel/v13 rules ===

# Laravel 13

- Use `search-docs` for version-specific Laravel documentation and code examples before changes that depend on Laravel APIs or behavior.
- This project uses the streamlined Laravel 11+ structure: register middleware, exceptions, and routing in `bootstrap/app.php` and service providers in `bootstrap/providers.php`. There is no `app/Http/Kernel.php` or `app/Console/Kernel.php`, and commands in `app/Console/Commands/` auto-register.

## Database

- When modifying a column, the migration must include all of the attributes that were previously defined on the column. Otherwise, they will be dropped and lost.

- Laravel allows limiting eagerly loaded records natively, without external packages: `$query->latest()->limit(10);`.

### Models

- Casts can and likely should be set in a `casts()` method on a model rather than the `$casts` property. Follow existing conventions from other models.

=== livewire/core rules ===

- Keep state server-side, use Alpine.js for client-side interactions, and validate and authorize in actions as in HTTP requests.

=== pint/core rules ===

- After modifying PHP files, run `vendor/bin/pint --dirty --format agent` to fix formatting.

=== pest/core rules ===

- Create tests with `php artisan make:test --pest {name}`. Run only the affected tests with `php artisan test --compact` and a path or `--filter`.
- Do not delete tests without approval.

</laravel-boost-guidelines>
