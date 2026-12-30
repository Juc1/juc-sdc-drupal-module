# Image (`juc_sdc_drupal_module:image`)

Responsive `<figure>` image component supporting Drupal Canvas image fields, aspect-ratio cropping, corner radii, optional link wrapping with subtle hover zoom, and captions.

## Origins & Provenance
Moved from `pagesoh/components/custom/image` (originally forked from `mercury` / `byte_theme` image component with `cq-full` removed to prevent Safari/Firefox `0x0` collapse inside flex/group containers).

## Props
- `media` (`object`, `$ref: json-schema-definitions://canvas.module/image`): Image source, alt, width, and height.
- `size` (`string`, default `auto`): Aspect ratio (`auto`, `2:1`, `16:9`, `3:2`, `4:3`, `1:1`).
- `radius` (`string`): Corner radius (`small`, `large`, `extra-large`).
- `caption` (`string`): Optional `<figcaption>` text.
- `url` (`string`, `format: uri-reference`): Optional link wrapping the image.
