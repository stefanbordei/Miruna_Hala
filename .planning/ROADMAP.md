# Roadmap: Super Neatza Memory Match

## Overview

Eight phases build the game from the ground up along a strict dependency chain: scaffolding and types first, then the pure game logic hook, then the playable board UI, then difficulty selection (which also gates AudioContext initialization), then sound, then persistence, then animation polish, and finally a dedicated verification pass. Each phase leaves the game in a runnable, verifiable state before the next layer is added.

## Phases

**Phase Numbering:**
- Integer phases (1, 2, 3): Planned milestone work
- Decimal phases (2.1, 2.2): Urgent insertions (marked with INSERTED)

Decimal phases appear between their surrounding integers in numeric order.

- [x] **Phase 1: Scaffolding** - Vite + React 19 + TypeScript + Tailwind v4 + Framer Motion project with all assets imported and types defined *(completed 2026-02-20)*
- [x] **Phase 2: Core Game Logic** - useGameState hook with full game loop: shuffle, flip, match detection, board lock, timer *(completed 2026-02-20)*
- [x] **Phase 3: Game Board UI** - Card component and GameBoard wired to game hook; core loop fully playable end-to-end *(completed 2026-02-20)*
- [x] **Phase 4: Difficulty and Menu** - DifficultyPicker, MenuScreen, screen router; difficulty drives grid layout and card count *(completed 2026-02-20)*
- [x] **Phase 5: Sound** - useGameSounds hook with howler; flip/match/mismatch/win SFX; mute toggle; lazy AudioContext *(completed 2026-02-20)*
- [x] **Phase 6: Persistence** - useLeaderboard hook; best score and top-5 named leaderboard per difficulty; player name prompt *(completed 2026-02-20)*
- [x] **Phase 7: Animation Polish** - Full Framer Motion 3D card flip, staggered deal, match glow, mismatch shake, win confetti *(completed 2026-02-20)*
- [x] **Phase 8: Testing and Verification** - Full Playwright E2E suite; production build verification; browser edge-case testing *(completed 2026-02-20)*

## Phase Details

### Phase 1: Scaffolding
**Goal**: Runnable dev server on localhost:20000 with all stack dependencies installed, TypeScript contracts defined, and every cast photo imported via static src/assets/ imports
**Depends on**: Nothing (first phase)
**Requirements**: INFRA-01, INFRA-02
**Success Criteria** (what must be TRUE):
  1. `npm run dev` serves the app at localhost:20000 with no console errors
  2. All 9 cast photos and the card back logo render on screen (no broken image icons)
  3. TypeScript compiles clean with card state, game phase, difficulty level, and score entry types defined
  4. Tailwind v4 styles apply correctly in dev; no tailwind.config.js file needed
**Plans**: TBD

### Phase 2: Core Game Logic
**Goal**: The complete game loop — shuffle, flip, match detection, board lock, timer — implemented as a pure useGameState hook, testable without any browser UI
**Depends on**: Phase 1
**Requirements**: GAME-01, GAME-02, GAME-03, GAME-05, GAME-06
**Success Criteria** (what must be TRUE):
  1. Clicking a face-down card reveals it; clicking a second card triggers match check
  2. A matched pair stays face-up permanently; a mismatched pair flips back after 800ms
  3. Clicking a third card while match check is in progress has no effect (board locked)
  4. Move counter increments once per pair attempt, not once per card click
  5. Timer starts on the first card click and stops when the last pair is matched
**Plans:** 1 plan
Plans:
- [ ] 02-01-PLAN.md — Game state store, utilities, and comprehensive test suite

### Phase 3: Game Board UI
**Goal**: The core game is fully playable end-to-end in the browser — flip cards, find all pairs, see the win screen, restart without a page reload
**Depends on**: Phase 2
**Requirements**: GAME-07, GAME-08, VIS-02, VIS-03, VIS-05
**Success Criteria** (what must be TRUE):
  1. The game board renders with all card backs visible; no cast photo face is visible before a card is flipped
  2. All 9 cast photos are preloaded before the board appears — no image pop-in after flip
  3. Completing all pairs triggers a victory screen showing move count and elapsed time
  4. "Play Again" on the victory screen resets the board and timer without reloading the page
  5. The layout adapts correctly to at least three viewport widths (mobile, tablet, desktop)
**Plans:** 1 plan
Plans:
- [ ] 03-01-PLAN.md — Game board components, card flip, preloading, timer, victory screen

### Phase 4: Difficulty and Menu
**Goal**: Players choose Easy, Medium, or Hard before the game starts; the selected difficulty controls grid dimensions and card count; the menu provides the first user gesture required for AudioContext
**Depends on**: Phase 3
**Requirements**: GAME-04, VIS-01, VIS-04
**Success Criteria** (what must be TRUE):
  1. The app opens to a menu screen before any game board appears
  2. Selecting Easy starts a 3x4 board (6 pairs); Medium starts a 4x4 board (8 pairs); Hard starts a 3x6 board (9 pairs)
  3. The card back displays the pixelated Super Neatza logo on every card
  4. The visual design reflects the show's colorful, playful energy (not a generic grey card game)
**Plans:** 1 plan
Plans:
- [ ] 04-01-PLAN.md — Menu screen, screen router, dynamic grid, brand theming, victory navigation

### Phase 5: Sound
**Goal**: Sound effects play on every game event with no browser autoplay violations; players can mute and unmute at any time during play
**Depends on**: Phase 4
**Requirements**: SND-01, SND-02, SND-03, SND-04, SND-05, SND-06
**Success Criteria** (what must be TRUE):
  1. A distinct sound plays on card flip, successful match, mismatch, and game completion
  2. Sound plays correctly on first card click in a fresh Chrome and Safari session (no silent game)
  3. The mute toggle is reachable from the game screen and silences all SFX immediately
  4. Mute preference persists across game restarts within the same session
**Plans:** 2 plans
Plans:
- [x] 05-01-PLAN.md — Sound assets, sound store (Zustand), and useSoundEffects hook
- [x] 05-02-PLAN.md — MuteButton component, GameBoard integration, browser verification

### Phase 6: Persistence
**Goal**: Players can see their best score and a named top-5 leaderboard per difficulty; all data survives page refresh; corrupted storage never crashes the game
**Depends on**: Phase 5
**Requirements**: PERS-01, PERS-02, PERS-03, PERS-04, PERS-05
**Success Criteria** (what must be TRUE):
  1. After completing a game, the best score (time + moves) for that difficulty updates if the new score is better
  2. On completing a game that qualifies for the top 5, the player is prompted to enter their name
  3. The leaderboard screen shows up to 5 named entries per difficulty, sorted by best score
  4. Manually corrupting localStorage (via DevTools) and reloading does not crash the game — it resets gracefully
**Plans:** 2 plans
Plans:
- [x] 06-01-PLAN.md — Leaderboard store with persist middleware, VictoryScreen name prompt integration
- [x] 06-02-PLAN.md — LeaderboardScreen component, screen routing, menu navigation

### Phase 7: Animation Polish
**Goal**: Every game event has satisfying animated feedback; the 3D card flip uses Framer Motion spring physics; the win screen celebrates with confetti
**Depends on**: Phase 6
**Requirements**: ANIM-01, ANIM-02, ANIM-03, ANIM-04
**Success Criteria** (what must be TRUE):
  1. Card flip is a smooth 3D perspective transform with no face bleed-through on Safari
  2. Cards deal onto the board with a staggered entrance animation at game start
  3. A matched pair shows a visible highlight or glow immediately after matching
  4. A confetti or particle celebration plays when the final pair is matched
**Plans:** 2 plans
Plans:
- [x] 07-01-PLAN.md — Framer Motion 3D card flip, match glow, staggered deal animation
- [x] 07-02-PLAN.md — Victory confetti celebration with canvas-confetti

### Phase 8: Testing and Verification
**Goal**: A Playwright E2E suite catches regressions; the production build passes all asset, audio, and layout checks across Chrome and Safari
**Depends on**: Phase 7
**Requirements**: INFRA-03
**Success Criteria** (what must be TRUE):
  1. Playwright tests cover: rapid triple-click (third click blocked), full game completion with correct leaderboard time, mute toggle during play, play again without page reload, corrupted localStorage recovery
  2. `npm run build && npm run preview` produces no 404s for images and no missing Tailwind classes
  3. A fresh Chrome incognito session plays sound on the first card click without any console AudioContext errors
  4. Safari shows no card face bleed-through during the 3D flip animation
**Plans:** 2 plans
Plans:
- [x] 08-01-PLAN.md — Playwright E2E test suite with all five required scenarios
- [x] 08-02-PLAN.md — Browser-specific human verification (Safari 3D flip, Chrome audio)

## Progress

**Execution Order:**
Phases execute in numeric order: 1 -> 2 -> 3 -> 4 -> 5 -> 6 -> 7 -> 8

| Phase | Plans Complete | Status | Completed |
|-------|----------------|--------|-----------|
| 1. Scaffolding | 1/1 | Complete | 2026-02-20 |
| 2. Core Game Logic | 1/1 | Complete | 2026-02-20 |
| 3. Game Board UI | 1/1 | Complete | 2026-02-20 |
| 4. Difficulty and Menu | 1/1 | Complete | 2026-02-20 |
| 5. Sound | 2/2 | Complete | 2026-02-20 |
| 6. Persistence | 2/2 | Complete | 2026-02-20 |
| 7. Animation Polish | 2/2 | Complete | 2026-02-20 |
| 8. Testing and Verification | 2/2 | Complete | 2026-02-20 |
