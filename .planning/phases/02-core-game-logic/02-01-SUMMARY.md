---
phase: 02-core-game-logic
plan: 01
subsystem: game-logic
tags: [zustand, vitest, state-machine, fisher-yates, memory-match]

# Dependency graph
requires:
  - phase: 01-scaffolding
    provides: "Project scaffolding, asset imports, TypeScript types (CardState, GamePhase, DifficultyConfig)"
provides:
  - "useGameStore Zustand store with full game state machine"
  - "fisherYatesShuffle utility"
  - "createDeck utility for generating card decks per difficulty"
  - "CAST_MEMBERS data mapping 9 cast members to images"
  - "Vitest test infrastructure with 51 passing tests"
affects: [03-card-components, 04-game-screens, 05-sound-effects, 06-score-persistence]

# Tech tracking
tech-stack:
  added: [vitest, "@testing-library/react", "@testing-library/jest-dom", jsdom]
  patterns: [zustand-v5-curried-create, fisher-yates-shuffle, fake-timers-testing, deterministic-deck-testing]

key-files:
  created:
    - src/store/gameStore.ts
    - src/store/gameStore.test.ts
    - src/utils/shuffle.ts
    - src/utils/shuffle.test.ts
    - src/utils/createDeck.ts
    - src/utils/createDeck.test.ts
    - src/data/castMembers.ts
    - src/test/setup.ts
  modified:
    - vite.config.ts
    - package.json
    - tsconfig.node.json

key-decisions:
  - "Phase set to 'playing' directly on initGame (not 'dealing') -- dealing animation is a Phase 3 UI concern"
  - "Added vitest/config types to tsconfig.node.json to fix build with test config in vite.config.ts"

patterns-established:
  - "Zustand store testing: use getState()/setState() directly, no React rendering needed"
  - "Deterministic deck tests: inject identity shuffleFn to control card order"
  - "Fake timers pattern: vi.useFakeTimers() in beforeEach, vi.useRealTimers() in afterEach"
  - "Closure capture pattern: capture card IDs before setTimeout to avoid stale closures"

requirements-completed: [GAME-01, GAME-02, GAME-03, GAME-05, GAME-06]

# Metrics
duration: 3min
completed: 2026-02-20
---

# Phase 2 Plan 1: Core Game Logic Summary

**Zustand game store with card flip state machine, match/mismatch detection with 800ms timeout, board locking, move counter, and timer -- backed by 51 Vitest tests**

## Performance

- **Duration:** 3 min
- **Started:** 2026-02-20T15:54:43Z
- **Completed:** 2026-02-20T15:58:08Z
- **Tasks:** 2
- **Files modified:** 11

## Accomplishments
- Complete memory-match game loop as pure tested state: flip, match, mismatch, board lock, victory
- Fisher-Yates shuffle and createDeck utilities with injectable shuffle for deterministic testing
- CAST_MEMBERS data mapping all 9 cast members to their image imports
- 51 tests covering all 5 success criteria (GAME-01, GAME-02, GAME-03, GAME-05, GAME-06)

## Task Commits

Each task was committed atomically:

1. **Task 1: Testing infrastructure and data utilities** - `c31deb5` (feat)
2. **Task 2: Zustand game store with full game loop** - `307e3a9` (feat)

## Files Created/Modified
- `src/store/gameStore.ts` - Zustand store with full game state machine (initGame, flipCard, resetGame)
- `src/store/gameStore.test.ts` - 37 tests covering all game mechanics
- `src/utils/shuffle.ts` - Fisher-Yates shuffle returning new array
- `src/utils/shuffle.test.ts` - 6 tests including statistical shuffle verification
- `src/utils/createDeck.ts` - Deck generation from difficulty config with injectable shuffle
- `src/utils/createDeck.test.ts` - 8 tests for deck structure and correctness
- `src/data/castMembers.ts` - 9 cast members with image URL mappings
- `src/test/setup.ts` - Vitest setup with jest-dom matchers
- `vite.config.ts` - Added Vitest configuration block
- `package.json` - Added test dependencies and test script
- `tsconfig.node.json` - Added vitest/config types for build compatibility

## Decisions Made
- Phase set to 'playing' directly on initGame (not 'dealing') -- dealing animation is a Phase 3 UI concern per research recommendation
- Added vitest/config types to tsconfig.node.json to fix TypeScript build error with test config in vite.config.ts

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] Fixed TypeScript build error for vitest config types**
- **Found during:** Task 2 (build verification)
- **Issue:** `tsc -b` failed because `test` property in vite.config.ts was not recognized -- tsconfig.node.json lacked vitest types
- **Fix:** Added `"vitest/config"` to tsconfig.node.json types array
- **Files modified:** tsconfig.node.json
- **Verification:** `npm run build` succeeds
- **Committed in:** 307e3a9 (Task 2 commit)

---

**Total deviations:** 1 auto-fixed (1 blocking)
**Impact on plan:** Essential fix for build to pass. No scope creep.

## Issues Encountered
None beyond the auto-fixed deviation above.

## User Setup Required
None - no external service configuration required.

## Next Phase Readiness
- useGameStore is exported and ready for UI components to consume
- All game mechanics are tested and working: flip, match, mismatch with timeout, board lock, move counter, timer
- createDeck and CAST_MEMBERS provide the data layer for card rendering
- Vitest infrastructure is ready for additional test files in future phases

## Self-Check: PASSED

All 8 created files verified present. Both task commits (c31deb5, 307e3a9) verified in git log.

---
*Phase: 02-core-game-logic*
*Completed: 2026-02-20*
