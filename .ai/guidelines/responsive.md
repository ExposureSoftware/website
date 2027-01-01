## Mobile and Desktop

Every page must work well on both phones and desktops. Treat mobile as a first-class target, not an afterthought.

- Check each UI change at a phone width (about 375px) and a desktop width (about 1440px), and at the tablet widths in between when the layout changes there. Look at it in a browser, not just in the markup.
- Write Tailwind mobile-first: unprefixed utilities for the smallest screens, then `sm:`, `md:`, `lg:` and up to adapt. The breakpoints are defined in `resources/css/app.css`.
- No horizontal scrolling, clipped text or overlapping elements at any width.
- Tap targets at least 44px, readable text without zooming, and inputs with the right `type` and `autocomplete` so phones show the right keyboard and autofill.
- Keep phones in mind for weight and motion too: size images for their display, avoid large off-screen animations, and respect `prefers-reduced-motion`.
