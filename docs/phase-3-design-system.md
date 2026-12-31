# Phase 3 — Visual Design System

## Design direction

A warm, contemporary farm identity that balances a premium editorial feel with the approachability of a small backyard grower. The system uses deep forest greens, soft leaf greens, warm cream surfaces, restrained earth accents, display serif headings, and a readable sans-serif body face.

## Brand foundations

- Brand: CAGAPE'S CRISP Greens — The Little Backyard Farm.
- Tagline: Small Beginnings. Meaningful Growth. Fresh Harvests.
- Primary colors: forest green `#193829`, deep forest `#142B20`, leaf green `#64865B`.
- Supporting colors: pale leaf `#DCE7D3`, warm cream `#FBFAF6`, earth `#B78359`.
- Display typography: Playfair Display with Georgia fallback.
- Interface typography: DM Sans with Arial fallback.
- Visual tone: natural, honest, calm, welcoming, editorial; avoid generic corporate gradients and unverified farm imagery.

## Implemented foundations

- CSS custom properties for colors, typography, spacing, radii, shadows, and container sizing.
- Responsive container and section primitives.
- Header, responsive navigation, footer, button variants, cards, pills, and form-control styles.
- Homepage hero, feature-card grid, and farm-visit call-to-action composition.
- Mobile navigation interaction with accessible expanded state.
- Keyboard focus-visible treatment, semantic landmarks, responsive breakpoints, and reduced-motion handling.
- Shared public layout and homepage view separated from controller logic.

## Asset and content policy

No farm photographs, logos, certificates, or awards are represented as verified assets in this phase. The hero artwork is an original CSS illustration. Brand imagery and proof documents should be supplied or verified before publication. Google Fonts are loaded remotely with local system fallbacks.

## Phase boundary

This phase establishes the reusable visual language and public shell. Full CMS-backed storytelling pages, product catalog, checkout, appointments, admin content editing, and real farm media are later phases.

## Verification

Run PHP syntax checks on changed PHP files and test the homepage through the local Apache/PHP environment. Confirm the mobile navigation at narrow viewport widths and keyboard focus visibility in a browser. External Google Fonts availability depends on network access.
