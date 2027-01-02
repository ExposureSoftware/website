## Colors and Dark Mode

The site has light and dark themes. Dark mode follows the visitor's system setting by default, and the header's theme toggle (`resources/views/components/home/theme-toggle.blade.php`) lets them choose Light, Dark or System. Flux's `@fluxAppearance` sets a `.dark` class on `<html>`, and Tailwind's `dark:` variant is tied to that class in `resources/css/app.css`.

- Color markup with the palette's roles, not fixed colors: `bg-page`, `bg-surface` (cards, bars, menus), `text-ink`, `text-heading`, `text-body`, `border-line`, `bg-soft`, `bg-accent` with `text-accent-foreground`, and `text-accent-content`. The `.dark` block in `resources/css/app.css` remaps every role, so markup written with roles works in both themes without extra classes.
- Don't use `bg-white`, `text-black` or fixed navy fills for page content. They stay the same in dark mode and break it. When a fixed brand color is intentional (gradients, icon circles, the hero graphic), check it on the navy dark page too, and add a `dark:` variant if it disappears or loses contrast.
- Show the logo with `<x-home.logo />`, which swaps `logo.png` for `logo-dark.png` (cyan outline) in the dark theme. Don't reference `logo.png` directly, since its navy outline disappears on the dark page.
- Add a new role to both the `@theme` block and the `.dark` block rather than scattering `dark:` overrides through the markup.
- Check every UI change in both themes. Text must meet WCAG AA contrast (4.5:1, or 3:1 for large text) against its background in light and dark.
- The hidden Portfolio, Testimonials and Blog sections still use the template's fixed light colors. Move them onto roles before enabling them.
