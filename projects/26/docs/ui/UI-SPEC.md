# PlainPage UI Spec — Conqueror REA design language (MC 558)

Built Dec 5, 2026 by Janine from the conquerorapp.com REA recreation (`~/workspace/rea-builds/conquerorapp/`, inspected Nov 29, 2026, recreation verified Dec 4, 2026). Reference files in this folder: `conqueror-tokens.css` (measured tokens), `conqueror-starter.html` (layout starter), `ref-desktop-hero.png`, `ref-mobile-hero.png`.

**Reference boundary:** visual/motion *inspiration adapted* to PlainPage — do not copy Conqueror's logo, brand assets, copy, prices, or data. PlainPage copy stays PRD v2 verbatim; $299 is the only price.

## Design language (measured, VERIFIED unless noted)

- **Ground:** warm off-white `#F6F6F1`; surface white `#FFFFFF`; alt grounds `#F0F0E8`, `#FDFDF7`.
- **Ink:** `#272835` primary text; muted `#69655F` secondary; near-black `#191919` headlines.
- **Brand:** primary `#a9654e` (terracotta brown — sits next to Glenride sienna-deep `#B84A2B`; use sienna-deep for PlainPage CTAs/links on light, ink text on sienna fills); accent amber `#ff9f22` sparingly; link blue `#2d62ff` only for inline links if needed — prefer sienna-deep.
- **Type:** EB Garamond 400/500 for headlines (H1 58px/500, lh 69.6, tracking -1.32px desktop; scale down on mobile), Manrope for body/UI (body ~20px/28px desktop, 16px base UI), Inconsolata for mono labels/scores. Load via Google Fonts (EB Garamond 400/500, Manrope 400/500/700, Inconsolata 400/700).
- **Shape:** radius 8px cards/buttons; pill tags (50% / 27% observed); soft shadows `rgba(0,0,0,.06) 0 2px 2px, rgba(0,0,0,.07) 0 4px 3px`; hairline borders `rgba(15,14,14,.06–.1)`.
- **Layout:** max width 1440, generous whitespace, fixed translucent nav (`rgba(255,255,255,.3)` + blur), hero with soft radial amber wash (`radial-gradient(rgba(231,176,26,.16), transparent 70%)`), bottom fade to ground (`linear-gradient(to top, #F0F0E8, transparent)`).
- **Motion:** gentle float on hero decorative elements (6.5–8s linear infinite, staggered); ease `cubic-bezier(0.22,1,0.36,1)` for entrances; `prefers-reduced-motion` stops float/entrances, final states visible. No scroll-jacking.
- **Bans (standing):** no gradient text, no decorative glass beyond nav translucency, no eyebrow/kicker above headings, no identical card grids, no >1px side-stripe borders, no hard offset shadows.

## PlainPage application (thin pages rule still governs)

Every page: hero = headline + at most one short line + CTA. No visible text block over 2 sentences / ~40 words outside a collapsible. Dense detail goes in `<details>` or tabs.

1. **Landing (`/`):** fixed translucent nav (PlainPage wordmark EB Garamond, Sign in = Albert Pass label only). Hero: H1 "A web page that sounds like a person wrote it." + one line "I build a one-page site for your one service. No buzzwords. Live in a day. $299." + CTA "Send me your current page. I'll show you a before/after, free." Soft amber radial wash, one floating decorative element max. Below: before/after demo panel (14-buzzword example, Inconsolata score), How it works (4 steps, numbered, no card grid — stacked rows with hairlines), email capture (from Order 02 item 4), footer with PRD v2 tagline.
2. **Plain check (`/plain-check`):** paste textarea (Manrope, 8px radius, hairline border), score in Inconsolata large, highlighted buzzwords with plainer replacements in two columns desktop / stacked mobile, shareable summary line, email capture under result.
3. **Pricing (`/pricing`):** two options only — Free check ($0) and Build ($299). No $49 anywhere. Sienna-deep CTA on Build.
4. **Dashboard / editor / preview (signed-in):** same tokens, Manrope UI, 8px radius, hairlines; editor fields stacked, preview renders the published plain page exactly as visitors see it.
5. **Published plain pages:** keep them *plain* — the product is anti-marketing. Minimal styling, fast, readable. The Conqueror polish applies to PlainPage's own marketing/app chrome, never to customer pages beyond clean typography.

## Verification

Screenshot every changed page at 390px and 1280px into `projects/26/docs/ui-shots/`; compare hero against `ref-desktop-hero.png` / `ref-mobile-hero.png` for feel (ground, type scale, whitespace), not pixel copy. Contrast check ink/muted on ground before ship. Full test suite green.
