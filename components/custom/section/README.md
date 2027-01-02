# Section (`juc_sdc_drupal_module:section`)

A full-featured page section layout component for Drupal Single Directory Components (SDC) and Drupal Canvas. Manages responsive content widths, multi-column CSS Grid layouts, Views grid overrides, vertical/horizontal spacing, full-width or boxed backgrounds (color and media), DaisyUI `data-theme` scoping, and header/main/footer slots.

---

## Width Behavior & Removal of Tailwind's `.container` (CSS Conflict Fix)

### The Problem
Previously, the outer content wrapper inside `section.twig` used Tailwind CSS's built-in `.container` utility class:

```html
<div class="container mx-auto px-4 relative z-10 ...">
  <div class="... lg:max-w-9/10 ...">
```

Tailwind CSS v4 compiles default stepped `max-width` breakpoints onto `.container`:
- `sm` (`>= 640px`): `max-width: 640px`
- `md` (`>= 768px`): `max-width: 768px`
- `lg` (`>= 1024px`): `max-width: 1024px`
- `xl` (`>= 1280px`): `max-width: 1280px`
- `2xl` (`>= 1536px`): `max-width: 1536px`

Because `section.twig` applied the component's percentage `width` prop (`lg:max-w-9/10`, `lg:max-w-8/10`, `lg:max-w-3/4`, etc.) **inside** `.container`, the two rules **compounded / multiplied together** instead of acting as a single predictable constraint:
- On a **1920px** viewport, `.container` capped the wrapper at `1536px` (80% of the viewport), minus `px-4` (`32px`) = `1504px`, and then `lg:max-w-9/10` took 90% of *that* (`1354px`), resulting in **~70% of the viewport** (even smaller if nested children like `group` add inner padding).
- On a **1440px** viewport, `.container` capped the wrapper at `1280px`, causing `width: "90%"` to render closer to **~76% of the viewport**.
- Additionally, when `.container` and `lg:max-w-*` are placed on the *same* element (as in earlier Astro ports), the two rules actively compete via CSS media-query cascade at `xl`/`2xl`.

### The Fix
Replaced `container` with `w-full` on the outer content wrapper in `section.twig`, and added `w-full` to the inner `section_content` wrapper:

```html
<div class="w-full mx-auto px-4 relative z-10 [&_.cq-full]:mx-0 [&_.cq-full]:w-full">
  <div class="{{ section_content }} w-full relative ...">
```

- **Single source of truth:** `Section`'s `width` prop (`100%`, `90%`, `80%`, `75%`, `50%`, `33%`) is now measured directly against the full viewport width (minus the `px-4` horizontal edge padding), with no hidden `.container` breakpoint caps interfering.
- **Note on `@container`:** The `@container` class on `<section>` and `section_content` is Tailwind's CSS container-query utility (`container-type: inline-size`) used for `@sm:` / `@3xl:` grid gap queries — it is **not** `.container` and does **not** set any `max-width`.
- **Breakpoint note:** The `width` prop applies from the `lg` breakpoint (`>= 1024px`) upward; below `1024px`, sections use the full available width inside `px-4` edge padding.
- **Decoupled Astro parity:** If you also use `Section.astro` in `juc-astro`, ensure `container` is similarly replaced with `w-full` there so Drupal and Astro render identical widths.

---

## Props

| Prop | Type | Default | Description |
| :--- | :--- | :--- | :--- |
| `width` | `enum` (`"100%"`, `"90%"`, `"80%"`, `"75%"`, `"50%"`, `"33%"`) | `"100%"` | Max-width of section content at `lg` (`>= 1024px`), centered via `mx-auto`. |
| `columns` | `enum` (`"100"`, `"50-50"`, `"33-33-33"`, `"25-25-25-25"`, `"75-25"`, `"25-75"`, `"67-33"`, `"33-67"`, `"50-25-25"`, `"25-25-50"`) | `"50-50"` | Desktop/tablet CSS Grid column layout for `main_slot`. |
| `views_columns` | `enum` (`"50-50"`, `"33-33-33"`, `"25-25-25-25"`) | — | Optional grid layout applied to `.view-content` when embedding a Drupal View. |
| `mobile_columns` | `enum` (`"1"`, `"2"`, `"3"`, `"4"`) | `"1"` | Column count on mobile viewports. |
| `margin_block_start` | `enum` (`"0"`–`"256"`) | — | Responsive top margin (`mt-*`). |
| `margin_block_end` | `enum` (`"0"`–`"256"`) | — | Responsive bottom margin (`mb-*`). |
| `padding_block_start` | `enum` (`"0"`, `"16"`, `"32"`, `"64"`) | — | Responsive top padding (`pt-*`). |
| `padding_block_end` | `enum` (`"0"`, `"16"`, `"32"`, `"64"`) | — | Responsive bottom padding (`pb-*`). |
| `padding_left` | `enum` (`"0"`–`"128"`) | `"0"` | Responsive left padding (`pl-*`) on inner content. |
| `inner_spacing` | `enum` (`small`, `medium`, `large`, `xl`) | `small` | Spacing between `header_slot`, `main_slot`, and `footer_slot`. |
| `theme` | `enum` (`default`, `coffee`, `light`, `lemonade`, `pagesoh`) | `default` | Optional DaisyUI `data-theme` attribute scoped to this section. |
| `background_color` | `enum` (`default`, `base-100`, `base-200`, `base-300`, `primary`, `secondary`, `accent`, `neutral`, `info`, `success`, `warning`, `error`) | `default` | DaisyUI semantic background color. |
| `background_media` | `object` (`canvas.module/image`) | — | Optional background image layer. |
| `full_width_background` | `boolean` | `true` | When `true`, background color/media spans full viewport width; when `false`, it is boxed to match `width`. |
| `section_header` | `boolean` | `true` | Toggles rendering of `header_slot`. |
| `section_footer` | `boolean` | `true` | Toggles rendering of `footer_slot`. |

---

## Slots

| Slot | Description |
| :--- | :--- |
| `header_slot` | Optional section header area rendered above the grid inside `<header>`. |
| `main_slot` | Primary grid content area controlled by `columns` / `mobile_columns`. |
| `footer_slot` | Optional section footer area rendered below the grid inside `<footer>`. |

---

## Twig Usage Example

```twig
{% embed 'juc_sdc_drupal_module:section' with {
  width: '90%',
  columns: '50-50',
  mobile_columns: '1',
  margin_block_start: '48',
  margin_block_end: '48',
  padding_block_start: '32',
  padding_block_end: '32',
  inner_spacing: 'medium',
  theme: 'default',
  background_color: 'base-200',
  full_width_background: true,
} %}
  {% block header_slot %}
    <h2>Services</h2>
  {% endblock %}
  {% block main_slot %}
    <div>Column 1</div>
    <div>Column 2</div>
  {% endblock %}
{% endembed %}
```
