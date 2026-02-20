# Project State

## Project Reference

See: .planning/PROJECT.md (updated 2026-02-20)

**Core value:** Card-matching gameplay must feel smooth and satisfying — flip animations, match detection, and visual feedback must work flawlessly
**Current focus:** Milestone complete

## Current Position

Phase: 8 of 8 (Testing and Verification)
Plan: 2 of 2 in current phase
Status: Milestone complete
Last activity: 2026-02-20 — Phase 8 complete, all 8 phases done

Progress: [██████████] 100%

## Performance Metrics

**Velocity:**
- Total plans completed: 11
- Average duration: 2.7min
- Total execution time: 0.57 hours

**By Phase:**

| Phase | Plans | Total | Avg/Plan |
|-------|-------|-------|----------|
| 01-scaffolding | 1 | 4min | 4min |
| 02-core-game-logic | 1 | 3min | 3min |
| 03-game-board-ui | 1 | 1min | 1min |
| 04-difficulty-and-menu | 1 | 2min | 2min |
| 05-sound | 2 | 7min | 7min |
| 06-persistence | 2 | 4min | 2min |
| 07-animation-polish | 2 | 3min | 1.5min |
| 08-testing-and-verification | 1 | 12min | 12min |

**Recent Trend:**
- Last 5 plans: 06-01 (2min), 06-02 (2min), 07-01 (1min), 07-02 (2min), 08-01 (12min)
- Trend: E2E testing plan took longer due to Playwright browser install and game completion helper debugging

*Updated after each plan completion*

## Accumulated Context

### Decisions

Decisions are logged in PROJECT.md Key Decisions table.
Recent decisions affecting current work:

- [Roadmap]: Fresh rebuild over port — new architecture, Framer Motion as core animation layer
- [Roadmap]: howler replaces raw Web Audio API — handles autoplay policy, iOS Safari, codec fallbacks
- [Roadmap]: Zustand with persist middleware replaces localStorage manual CRUD
- [Roadmap]: MenuScreen ships in Phase 4 (before sound) — it is the required user gesture gate for AudioContext
- [Research]: Hard mode uses all 9 cast members (18 cards / 9 pairs on a 3x6 grid) — confirm before Phase 1 card data is finalized
- [Research]: Sound assets (flip.mp3, match.mp3, etc.) source not yet confirmed — confirm before Phase 5
- [01-01]: Newer Vite 8 uses tsconfig types array for vite/client; created vite-env.d.ts for backward compat
- [01-01]: All image filenames normalized to kebab-case with numeric suffixes for duplicates
- [02-01]: Phase set to 'playing' directly on initGame (not 'dealing') -- dealing animation is Phase 3 UI concern
- [02-01]: Added vitest/config types to tsconfig.node.json for build compatibility with test config
- [03-01]: CSS 3D flip uses Tailwind arbitrary properties [perspective:600px] [transform-style:preserve-3d] [backface-visibility:hidden]
- [03-01]: Card uses button element for native keyboard accessibility
- [03-01]: Game hardcoded to medium difficulty (4x4, 8 pairs) for Phase 3
- [04-01]: Hardcoded initGame('medium') removed from GameBoard and VictoryScreen
- [04-01]: Brand colors defined via Tailwind v4 @theme: neatza-pink, neatza-yellow, neatza-blue, neatza-orange, neatza-green
- [04-01]: Static GRID_COLS lookup map for dynamic grid-cols (avoids Tailwind JIT purge issue)
- [04-01]: AnimatePresence mode="wait" wraps screen router in App.tsx
- [04-01]: VictoryScreen heading changed to "Felicitari!" (Romanian)
- [Phase 05]: soundStore uses module-level Howl vars (not Zustand state) and lazy initSounds() to avoid serialization issues and autoplay policy
- [Phase 05]: MP3 placeholder files generated via Python MP3 frame construction (ffmpeg unavailable, afconvert cannot produce MP3)
- [Phase 05-sound]: Used inline SVG icons for mute/unmute states to avoid emoji rendering inconsistencies
- [06-01]: safeLocalStorage wrapper returns null on error — Zustand uses defaults on null, preventing crashes from corrupted data
- [06-01]: computeScore = moves*100 + timeSeconds — moves weighted 100x, time as tiebreaker
- [06-01]: Auto-record silent personal best on VictoryScreen mount via useEffect when new best but not top-5 qualifier
- [06-01]: Inline name prompt inside VictoryScreen; no separate modal overlay needed
- [06-02]: resetGame() used for "Back to Menu" in LeaderboardScreen — cleanly resets all game state back to menu phase
- [06-02]: Ternary chain routing pattern in App.tsx for three-screen navigation (menu / leaderboard / game)
- [07-01]: Inline style backfaceVisibility + WebkitBackfaceVisibility on motion.div for Safari compatibility (Tailwind class unreliable)
- [07-01]: Safety setTimeout fallback for dealing phase in case onAnimationComplete does not fire
- [07-01]: initGame now sets phase to 'dealing'; startGame() transitions to 'playing' after deal animation
- [07-02]: canvas-confetti called imperatively in useEffect (no React wrapper needed)
- [08-01]: Card.tsx needs w-full class for proper sizing in production build (aspect-ratio requires explicit width)
- [08-01]: GameBoard.tsx cardItemVariants transition type requires 'as const' for TypeScript strict literal type
- [08-01]: completeGame helper uses force-click and Map-based card identity tracking for efficient pair matching
- [08-01]: Game flow tests use 90s timeout to accommodate full game completion with animation waits

### Pending Todos

None yet.

### Blockers/Concerns

None — sound asset blocker resolved (Python-generated MP3 placeholder files)

## Session Continuity

Last session: 2026-02-20
Stopped at: All 8 phases complete — milestone done
Resume file: None
