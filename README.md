# Rive Animation in WordPress: a lightweight [rive] shortcode

A tiny WordPress plugin that plays Rive (.riv) animations with the official Rive web runtime. It lets you upload .riv files to the Media Library, adds a `[rive]` shortcode that works in Gutenberg, Elementor and classic themes, loads each animation only when it scrolls into view, and skips autoplay for visitors who prefer reduced motion.

This repo goes with my article: [Rive Animation in WordPress: Embed .riv Files with a Simple Shortcode](https://hireriveanimator.com/rive-animation-wordpress/)

## Files

- [`rive-embed/rive-embed.php`](rive-embed/rive-embed.php): the plugin. Allows .riv uploads, registers the scripts and the `[rive]` shortcode
- [`rive-embed/rive-embed.js`](rive-embed/rive-embed.js): starts each canvas with `@rive-app/webgl2`, lazy-loads with IntersectionObserver, stops rendering off screen, respects reduced motion
- [`examples/theme-data-binding.js`](examples/theme-data-binding.js): sets a Data Binding property from your theme on the `rive:load` event

## Quick start

1. Zip the `rive-embed` folder and upload it under **Plugins → Add New → Upload Plugin**, then activate it.
2. Upload your .riv file to the Media Library and copy its file URL.
3. Add a Shortcode block (Gutenberg) or Shortcode widget (Elementor) and paste:

```text
[rive src="https://example.com/wp-content/uploads/2026/12/mascot.riv" state_machine="State Machine 1" height="420px" label="Mascot waving hello"]
```

Attributes: `src` (required), `state_machine` (default `State Machine 1`), `artboard`, `fit` (`contain`, `cover`, `fill`, `fit-width`, `fit-height`, `scale-down`, `layout`, `none`), `width`, `height`, `label`.

The runtime is pinned to `@rive-app/webgl2@2.59.0` from unpkg. Change `RIVE_EMBED_RUNTIME` in the PHP file to upgrade, and test on staging first.

## Gotchas

- Artboard and state machine names must match the Rive Editor exactly, spaces and capitals included.
- The canvas needs a CSS size. The shortcode sets one, and the script calls `resizeDrawingSurfaceToCanvas()` on load and on resize.
- A .riv on another domain (CDN, S3) needs CORS headers.
- If your Content Security Policy blocks `unsafe-eval`, allow `wasm-unsafe-eval`.
- If a caching or optimization plugin combines or delays JavaScript and the animation doesn't start, exclude the Rive runtime and `rive-embed.js`.
- With no `label`, the canvas is hidden from screen readers. Add one when the animation carries meaning.

## Need a Rive animator?

I'm Maxim, a Rive animator and motion designer with 10+ years of experience and 100+ projects. I create interactive mascots, animated logos and icons, and UI animations, with a clean developer handoff: clear View Models, exact state machine names, and files ready for your website or app.

**See my work and get in touch at [hireriveanimator.com](https://hireriveanimator.com/).**

## License

MIT
