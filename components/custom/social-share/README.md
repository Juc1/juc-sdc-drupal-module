# Social Share (`juc_sdc_drupal_module:social-share`)

Lightweight, privacy-friendly social sharing buttons (Facebook & Bluesky) built with `daisyui_sdc:daisy-button` (no third-party tracking scripts).

## Origins & Provenance
Moved from `pagesoh/components/custom/social-share` into `juc_sdc_drupal_module` so it can be shared across sites without depending on a specific theme.

## Dependencies
- `daisyui_sdc:daisy-button` (for rendering the share buttons)
- Phosphor icon pack (`facebook-logo-fill`, `butterfly-fill`)

## Usage in Twig

```twig
{% include 'juc_sdc_drupal_module:social-share' with {
  url: url('entity.node.canonical', {'node': node.id}),
  title: node.label,
  size: 'md'
} %}
```
