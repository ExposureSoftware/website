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
