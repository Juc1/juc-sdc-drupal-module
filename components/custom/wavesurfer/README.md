# WaveSurfer Audio Player (`juc_sdc_drupal_module:wavesurfer`)

An interactive SoundCloud-style audio waveform player component for Drupal Single Directory Components (SDC) powered by [WaveSurfer.js](https://wavesurfer.xyz/).

## Features

- **Progressive Streaming**: Plays immediately in 1–2 seconds via native HTML5 `<audio>` while generating the visual waveform concurrently.
- **Waveform Canvas Visualization**: Renders interactive, seekable audio waveform bars matching your theme's semantic colors (`primary` / `secondary`).
- **Interactive Controls**:
  - Circular play/pause toggle button with Phosphor icons.
  - Rewind 15 seconds & Fast Forward 15 seconds jump buttons.
  - Live tabular elapsed time and total duration readouts.
  - Scrub hover indicator showing timestamp preview under cursor.
  - Optional inline direct file download button.
- **Responsive**: Adapts gracefully across mobile, tablet, and desktop viewports.
- **Self-Contained Library**: Bundles its own CSS and minified WaveSurfer.js behavior via `juc_sdc_drupal_module/wavesurfer`.

## Props

| Prop | Type | Required | Default | Description |
| :--- | :--- | :---: | :---: | :--- |
| `src` | `string` | **Yes** | &mdash; | URL or relative path to the MP3 audio file |
| `downloadable` | `boolean` | No | `true` | Show or hide the inline download button |
| `peaks` | `array` \| `string` | No | `null` | Pre-computed peak amplitude values (or JSON string) for instant waveform rendering without downloading audio |
| `duration` | `number` \| `string` | No | `null` | Total audio duration in seconds |
| `duration_formatted` | `string` | No | `'0:00'` | Formatted duration string (e.g. `'19:04'`) displayed initially before playback starts |

## Usage in Twig

```twig
{# Basic usage #}
{{ include('juc_sdc_drupal_module:wavesurfer', {
  src: 'https://example.com/audio/episode-1.mp3'
}) }}

{# With pre-computed peaks & formatted duration (instant ~10ms load) #}
{{ include('juc_sdc_drupal_module:wavesurfer', {
  src: mp3_url,
  peaks: item.peaks,
  duration: item.duration,
  duration_formatted: item.duration_formatted,
  downloadable: true
}) }}

{# Without download button #}
{{ include('juc_sdc_drupal_module:wavesurfer', {
  src: node.field_mp3_link.0.url,
  downloadable: false
}) }}
```

## Usage in Canvas

Add the **WaveSurfer Audio Player** component into any page or Content Template and bind the `src` prop to:
`[entity:node:podcast_episode -> field_mp3_link]`
