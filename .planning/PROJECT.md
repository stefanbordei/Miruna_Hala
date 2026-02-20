# Super Neatza Memory Match

## What This Is

A themed memory card-matching game featuring the cast of "Super Neatza cu Razvan si Dani" (Romanian morning TV show). Players flip cards to find matching pairs of cast member photos, with the show's logo as a pixelated card back. Built as a polished web game with sound effects, animations, difficulty levels, and a local leaderboard.

## Core Value

The card-matching gameplay must feel smooth and satisfying — flip animations, match detection, and visual feedback must work flawlessly so players stay engaged.

## Requirements

### Validated

(None yet — ship to validate)

### Active

- [ ] Memory card game with pair-matching mechanic
- [ ] 9 unique card fronts featuring Neatza cast photos (Dani Otil x2, Razvan Simion x2, Florin Ristei x2, Ramona Olaru x2, Razvan & Dani together x1)
- [ ] Pixelated "Super Neatza" logo as card back design
- [ ] 3 difficulty levels: Easy (3x4, 6 pairs), Medium (4x4, 8 pairs), Hard (3x6, 9 pairs)
- [ ] Framer Motion card flip animations (3D perspective transform)
- [ ] Sound effects: card flip, match, mismatch, victory (Web Audio API)
- [ ] Volume control (slider + mute toggle)
- [ ] Move counter and timer
- [ ] Victory modal with stats
- [ ] Local leaderboard with localStorage persistence (per difficulty)
- [ ] Playful, colorful visual design matching the show's energy
- [ ] Responsive layout
- [ ] Served on localhost:20000

### Out of Scope

- Multiplayer / online play — single-player only for v1
- Backend / database — pure client-side with localStorage
- Mobile app — web only
- User accounts / authentication — anonymous play

## Context

- Based on existing prototype at `neata_cards/neatza_card/` (React + Vite + Tailwind, port 10000)
- This is a fresh rebuild, not a port — new architecture, new features
- Card images provided in `neata_cards/fata carti/` (9 JPEG/WebP files)
- Card back logo in `neata_cards/spate carti/logo superneata.png`
- Sound design spec exists in original project (SOUND_DESIGN_SPEC.md)
- Framer Motion already a dependency in prototype but unused — will be core to rebuild
- Playwright MCP available for browser testing and verification
- Agency/specialized agents available for parallel development

## Constraints

- **Port**: Must serve on localhost:20000
- **Stack**: React + Vite + Tailwind CSS + Framer Motion
- **Images**: Use provided cast photos as-is (copy into project assets)
- **Card back**: Pixelated rendering of the Super Neatza logo
- **Testing**: Playwright MCP for browser verification
- **Development**: Use agency/specialized agents for parallel work

## Key Decisions

| Decision | Rationale | Outcome |
|----------|-----------|---------|
| Fresh rebuild over port | User wants new architecture with full feature set | -- Pending |
| React + Vite + Tailwind + Framer Motion | Proven stack from prototype, user confirmed | -- Pending |
| Web Audio API for sounds | Spec from original project, low latency | -- Pending |
| localStorage for leaderboard | No backend needed, keeps it simple | -- Pending |
| 9 cast images with 3 difficulty tiers | Maps naturally to 6/8/9 pair grids | -- Pending |

---
*Last updated: 2026-02-20 after initialization*
