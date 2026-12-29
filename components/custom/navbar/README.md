# Navbar (`juc_sdc:navbar`)

Responsive navigation header component with desktop horizontal menu layout, mobile slide-over drawer (`navbar.js`), and a `navigation` slot for Drupal menus.

## Origins & Provenance
Moved from `pagesoh/components/custom/navbar` (originally forked from `mercury` / `byte_theme` navbar) into `juc_sdc`, with:
- JS helpers (`component.js`, `measureScrollbar.js`) bundled in `juc_sdc/lib/` so the component is self-contained.
- Mobile drawer close (`x`) and hamburger (`list`) icons updated to include `juc_sdc:icon` instead of a theme-specific Twig path.
- Explicit `properties: {}` added under `props` to prevent Drupal 11.4 `ComponentValidator` PHP warnings.

## Slots
- `navigation`: Main navigation menu block.

## Theme CSS Integration
Themes compiling Tailwind CSS v4 should import `modules/custom/juc_sdc/components/navbar/navbar.tailwind.css` (and include `modules/custom/juc_sdc/components` in `@source`).
