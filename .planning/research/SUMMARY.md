# Project Research Summary

**Project:** Super Neatza Memory Match
**Domain:** Browser-based memory card game (React SPA)
**Researched:** 2026-02-20
**Confidence:** HIGH

## Executive Summary

Super Neatza Memory Match is a themed, single-player memory/matching card game built as a browser-only React SPA. The domain is well-understood — memory card games are one of the most documented game types in the React community — which gives this project unusually high implementation confidence across all four research dimensions. The recommended approach is a Vite + React 19 + TypeScript + Tailwind v4 + Framer Motion stack, with Zustand for global game state, howler for audio, and localStorage for all persistence. No backend is needed. All complexity is client-side.

The architecture follows a clear, established pattern: pure presentational Card components driven by a centralized `useGameState` hook (backed by `useReducer`), with custom hooks isolating sound (`useGameSounds`) and persistence (`useLeaderboard`) from rendering logic. This separation makes the core game loop independently testable and keeps components free of business logic. The themed cast photo cards are the product's identity and the primary differentiator — generic games cannot replicate them. All assets are already defined; the project's risk is not in novelty but in execution details.

The top risks are all well-known and all preventable at construction time rather than as fixes: the Web Audio autoplay policy (silent game on first load if not handled), the card flip state lock (stuck cards from rapid clicks if skipped), and Vite production image path resolution (404s from dynamic string paths). None of these is architecturally complex, but all three have a documented history of being discovered post-deployment. The mitigation strategy is to address each in the specific phase where it first appears, not defer to a polish pass.

---

## Key Findings

### Recommended Stack

The 2026 standard for a greenfield React SPA game is: `npm create vite@latest` with the `react-ts` template, then add Framer Motion, Zustand, howler, and Tailwind v4. Tailwind v4 eliminates the config file entirely (`@import "tailwindcss"` in CSS is the entire setup). Framer Motion v12 has native browser API support for 120fps GPU-accelerated transforms and explicitly supports React 19. Zustand v5 replaces React Context + useReducer for shared state with zero ceremony and built-in localStorage persistence via the `persist` middleware. Playwright is the required E2E framework; it must run against Node 20+ (which Vite 7 also requires).

**Core technologies:**
- React 19.2.4: Current stable major; concurrent features, improved hooks. No reason to stay on v18 for new projects.
- Vite 7.3.1: Sub-50ms HMR, native ESM, scaffolds the entire project in one command. CRA is deprecated.
- TypeScript 5.x: Included in the Vite `react-ts` template. Eliminates state bug classes (card state enums, difficulty types).
- Tailwind CSS 4.2: Zero-config setup. 5x faster full builds vs v3. Single import replaces `tailwind.config.js`.
- Framer Motion 12.34.2: 3D card flip via `rotateY` + `preserve-3d`; spring physics; GPU-accelerated. Package name is `framer-motion` (still maintained) or `motion`.
- Zustand 5.0.11: Hook-based global store; `persist` middleware handles localStorage serialization automatically.
- howler 2.2.4: Abstracts Web Audio API autoplay policy, codec fallbacks, and iOS Safari quirks. Do not use Web Audio API directly.
- Playwright 1.58.2: Required E2E framework. Uses Chrome for Testing. Must be paired with `npx playwright install`.

**What NOT to use:** Next.js (SSR overhead irrelevant), Redux (3-5x boilerplate vs Zustand), CRA (deprecated), Anime.js (conflicts with Framer Motion), raw Web Audio API (autoplay policy complexity), Tailwind v3 (technical debt from day one on a new project).

### Expected Features

The feature set is well-established by community research across multiple mature implementations. The themed cast photos are the only differentiator competitors cannot replicate; everything else is table stakes for the genre.

**Must have (table stakes — v1 launch):**
- CSS 3D card flip animation (0.3–0.5s ease-out) — every polished memory game has it; flat swap feels broken
- Card shuffle (Fisher-Yates) — without it the game is trivially solvable
- Match detection + board lock + mismatch flip-back delay (800–1000ms) — core game mechanic
- Move counter and count-up timer — primary leaderboard metrics; absence feels unfinished
- Win state screen showing time, moves, and replay button — players need explicit end state
- Three difficulty levels (Easy 4-pairs / Medium 8-pairs / Hard 9-pairs) via grid size — different skill levels must be accommodated
- Sound effects (flip, match, mismatch, win) + mute toggle — mute toggle is required, not optional
- Visual match feedback (glow) and mismatch feedback (shake) — confirms game events
- Themed cast photo card fronts + pixelated logo card back — the product's identity
- Best score per difficulty in localStorage — players return to beat their own record
- Responsive layout (mobile/tablet/desktop) — games are played on all screen sizes

**Should have (competitive — v1.x after core validation):**
- localStorage leaderboard with player name entry — per-device, no backend needed
- Win celebration animation (confetti burst) — "game juice"; emotional payoff on win
- Animated card deal on game start — signals polish

**Defer (v2+):**
- Combo streak indicator — adds complexity; validate core loop first
- Hint system — validate whether casual users need it
- Card flip speed setting — validate whether default speed serves the audience
- Share result via Web Share API — only valuable if demand is confirmed

**Anti-features (do not build):** Backend leaderboard, user accounts, multiplayer, AI opponent, undo button. These each transform the project scope in disproportionate ways relative to their value for a branded casual game.

### Architecture Approach

The architecture follows the standard React memory game pattern: a screen router in `App.tsx`, full-page screens (`MenuScreen`, `GameScreen`, `WinScreen`, `LeaderboardScreen`), shared atom components (`Card`, `Timer`, `ScoreBoard`, `DifficultyPicker`), and three custom hooks that isolate all non-rendering logic (`useGameState` with `useReducer`, `useGameSounds` wrapping howler, `useLeaderboard` for localStorage CRUD). Components are pure presentational — they receive state slices via props and fire callbacks upward. No game logic lives in components. This is the single most important architectural choice: it makes the core game loop testable without a browser and keeps all Playwright tests stable.

**Major components:**
1. `useGameState` (hook) — all game logic: shuffle, flip handling, match detection, phase transitions, win condition. Single source of truth via `useReducer`. Guards `FLIP_CARD` action during `phase === 'checking'` to prevent triple-flip corruption.
2. `Card` (component) — pure presentational. Receives `isFlipped`, `isMatched`, `onClick`. Renders 3D flip via Framer Motion `rotateY` with `transformStyle: preserve-3d` and `backfaceVisibility: hidden`. Owns no state.
3. `useLeaderboard` (hook) — only module that reads/writes localStorage. Schema owner. Wraps all `JSON.parse` in try/catch.
4. `useGameSounds` (hook) — howler wrapper. Sound triggered by `useEffect` watching game phase, never in event handlers.
5. `App` (router) — screen switching. Also serves as the first user gesture capture point for AudioContext initialization.

**Build order (from ARCHITECTURE.md):** Types/data → `useGameState` → `Card` → `GameBoard` → `DifficultyPicker`/`MenuScreen` → `Timer`/`ScoreBoard` → `useLeaderboard`/`LeaderboardScreen` → `WinScreen` → `useGameSounds` → Framer Motion polish.

### Critical Pitfalls

1. **AudioContext created before user gesture — silent game.** Create the `AudioContext` lazily inside the first user interaction (Start Game button or first card click). Call `ctx.resume()` before every play attempt. Never at module load or in a no-dependency `useEffect`. Howler handles this if initialized correctly. Address in the sound implementation phase.

2. **Card flip state lock missing — stuck cards on rapid clicks.** The `gameReducer` must guard the `FLIP_CARD` action: return state unchanged if `phase !== 'playing'` or `flippedIds.length >= 2` or the card is already flipped. This is not a bug fix — it must be part of the initial implementation. Confirmed bug in production games via GitHub issues.

3. **Stale closure in timer — wrong time recorded in leaderboard.** Use `useRef` to track elapsed seconds. Update a display-only state with `setDisplayTime(prev => prev + 1)`. Read `elapsedRef.current` for leaderboard writes, not the state variable. Address in the timer implementation phase.

4. **Vite dynamic image paths — 404s in production build.** Use static imports (`import cast1 from './assets/cast-member-1.jpg'`) or `import.meta.glob` for batch import. Never construct image paths as dynamic strings with `public/` folder references. Establish the import strategy in the scaffolding phase before any card images are added.

5. **Images not preloaded — card face pops in after flip.** Gate game board render on `Promise.all` over `new Image()` instances for all 9 cast photos. Show difficulty selection screen until all images resolve. Address in the game initialization phase.

---

## Implications for Roadmap

Based on the feature dependency chain, architecture build order, and pitfall-to-phase mappings from research, the recommended phase structure is:

### Phase 1: Project Scaffolding and Asset Setup
**Rationale:** Establish the build environment, TypeScript contracts, static data, and asset import strategy before any game logic. The Vite image path pitfall must be resolved here — changing the import strategy later requires touching every card reference. Getting this right first costs nothing; fixing it later costs a refactor.
**Delivers:** Runnable dev server with Vite + React 19 + TypeScript + Tailwind v4 + Framer Motion installed; `types/game.ts` defining `CardState`, `GamePhase`, `DifficultyLevel`, `ScoreEntry`; `data/cards.ts` with 9 card definitions; `utils/shuffle.ts` with Fisher-Yates; all 9 cast images imported via static `src/assets/` imports; card back asset ready; all TypeScript types compile clean.
**Addresses:** Vite dynamic image path pitfall; Tailwind dynamic class purge pitfall; unique card key structure.
**Avoids:** Having to refactor image imports mid-development; missing Tailwind classes in production.

### Phase 2: Core Game Logic
**Rationale:** The `useGameState` hook is the foundation everything else is built on. Build it first, test it in isolation before any UI exists. The card flip state lock, Fisher-Yates shuffle, and match detection must be correct here — they cannot be patched later without destabilizing downstream features. This phase has no UI dependencies, making it independently Playwright-testable via the hook's returned state.
**Delivers:** `useGameState` hook with `useReducer` implementing: `START_GAME` (shuffle, difficulty config), `FLIP_CARD` (with lock guard), `CHECK_MATCH` (match detection + phase transition), `RESET_FLIP` (mismatch recovery), `TICK` (elapsed time via ref). Win condition detection. All exported `DIFFICULTY_CONFIG` constants. Unit tests for reducer logic.
**Addresses:** Card flip state lock; Fisher-Yates shuffle; stale closure timer (use `useRef` from the start); unique card IDs.
**Avoids:** Introducing impossible game states; stuck-card bug; wrong leaderboard times.

### Phase 3: Game Board UI — Core Loop Playable
**Rationale:** Wire `useGameState` to the `Card` component and `GameBoard`. At the end of this phase the core game loop must be fully playable end-to-end (flip, match, mismatch, win) even without sound, animations, difficulty selection, or persistence. This is the most important milestone: a playable game that proves the hook/component boundary is correct.
**Delivers:** `Card` component (pure presentational, receives `isFlipped`/`isMatched`/`onClick`, renders card back and front face, basic flip via CSS or Framer Motion `rotateY`); `GameBoard` component wiring `useGameState` to `Card[]`; inline `Timer` and `ScoreBoard` (move counter, elapsed time display); win state detected and displayed; new game/restart button working. Playwright E2E test: full game completion from start to win screen.
**Addresses:** Match detection correctness; win condition timing; "play again without page reload."
**Avoids:** Game logic bleeding into Card component; win screen appearing before final animation completes.

### Phase 4: Difficulty Selection and Menu Screen
**Rationale:** Difficulty must be implemented before sound (because the Start Game button is the AudioContext initialization gate) and before leaderboard (which is per-difficulty). The `MenuScreen` also provides the critical "first user gesture" required by browser autoplay policy — without this screen, the game board appears immediately on load and there is no clean AudioContext initialization point.
**Delivers:** `DifficultyPicker` component (Easy/Medium/Hard); `MenuScreen` screen; `App.tsx` screen router with screen state; difficulty configuration flows into `useGameState(difficulty)` which controls card count and grid layout; difficulty stored in Zustand store with `persist` middleware to localStorage.
**Addresses:** AudioContext user gesture requirement; difficulty controlling grid size, card count, timer behavior.
**Avoids:** Silent game due to AudioContext created before gesture; hardcoded difficulty with no selection.

### Phase 5: Sound Effects
**Rationale:** Sound comes after the MenuScreen (Phase 4) because the Start button is the user gesture that initializes the AudioContext. Sound is wired as side effects of game state changes, not in event handlers. The mute toggle ships in this phase — never ship sound without it.
**Delivers:** `useGameSounds` hook wrapping howler; SFX assets: `flip.mp3`, `match.mp3`, `fail.mp3`, `win.mp3`; sounds triggered by `useEffect` watching `gameState.phase`; mute toggle in game header; mute preference persisted in Zustand store (localStorage). AudioContext created lazily on first user interaction (Start Game button click).
**Addresses:** AudioContext autoplay policy; iOS Safari silent audio; mute toggle required before launch.
**Avoids:** Silent game on fresh Chrome/Safari; audio playing in silent environments with no off switch.

### Phase 6: Persistence — Best Scores and Leaderboard
**Rationale:** Persistence depends on a correct timer (Phase 2), working win state (Phase 3), and difficulty selection (Phase 4). The `useLeaderboard` hook is the only module that touches localStorage for score data — centralized from day one to prevent schema drift. Best score per difficulty ships as a required v1 feature; the full named leaderboard ships as a validated v1.x feature.
**Delivers:** `useLeaderboard` hook with try/catch around all `JSON.parse` calls; read/write/sort/trim-to-top-10 operations; `WinScreen` showing time and moves with player name input triggering leaderboard save; `LeaderboardScreen` rendering sorted entries per difficulty; best score display on menu screen. Validation of parsed leaderboard shape before render (prevents XSS from name fields; graceful recovery from corrupt data).
**Addresses:** Stale closure timer (elapsed time from `useRef` is correct by now); localStorage data corruption crash; scattered localStorage reads.
**Avoids:** Leaderboard recording 0s times; game crash on corrupt localStorage; XSS via player name rendering.

### Phase 7: Polish — Animation and Game Feel
**Rationale:** Animation polish is last because it depends on all game states being stable. Adding Framer Motion 3D spring physics and celebration effects to a moving target is expensive; applying them to a stable, tested game is straightforward. This phase uses transform-only animations (never `layout` prop on card grid items) to avoid performance pitfalls on mobile.
**Delivers:** Upgraded `Card` flip to full Framer Motion 3D spring (`rotateY`, `preserve-3d`, `backfaceVisibility: hidden` including `-webkit-` prefix for Safari); staggered card deal animation on game start (`AnimatePresence` + stagger); visual match feedback (glow/highlight on matched pairs); visual mismatch feedback (shake animation before flip-back); win celebration (confetti via `canvas-confetti` ~3KB); `AnimatePresence` on screen transitions. Performance verification: Chrome DevTools confirms no layout frames during card flips; mobile test passes.
**Addresses:** Framer Motion layout jank on card grid; Safari 3D flip bleed-through; win screen appearing before final animation completes; image preload gate (confirm here if not in Phase 1).
**Avoids:** Frame drops on mobile from `layout` prop; ghost faces showing through card backs in Safari.

### Phase 8: Testing and Production Verification
**Rationale:** A dedicated verification phase prevents the "looks done but isn't" failures documented in PITFALLS.md. These failures (Tailwind class purge, Vite production image paths, AudioContext in incognito, localStorage corruption) are invisible in development and appear only in production or specific browser conditions.
**Delivers:** Full Playwright E2E test suite covering: rapid-click triple-card attempt (third click blocked); complete game in ~10s with leaderboard recording correct elapsed time; mute toggle during active game; play again without page reload; localStorage corruption recovery. Manual verification checklist from PITFALLS.md completed. `npm run build && npm run preview` verified: all images load, all Tailwind classes present, no 404s. Safari card flip tested: no backface bleed-through. Chrome incognito first-load test: sound plays on first card click.
**Addresses:** All "looks done but isn't" items from PITFALLS.md; Playwright tests not relying on `waitForTimeout`.
**Avoids:** Post-deployment discovery of silent game, stuck cards, wrong leaderboard times, broken production images.

### Phase Ordering Rationale

- **Types and data before everything** because `types/game.ts` and `data/cards.ts` are the shared contracts that all other phases compile against. Changing them later cascades through every hook and component.
- **Game logic before UI** because `useGameState` must be testable in isolation. The architecture research explicitly recommends this build order; it enables Playwright testing of game logic before any browser rendering exists.
- **MenuScreen before sound** because the Start button is the required user gesture for AudioContext initialization. The autoplay policy pitfall is guaranteed to surface if sound is wired before a user interaction exists.
- **Persistence after timer and win state** because leaderboard writes depend on correct elapsed time (from `useRef`, established in Phase 2) and correct win detection (established in Phase 3).
- **Polish last** because Framer Motion 3D enhancements and celebration effects should be layered onto a stable, tested game. Animating unstable state is expensive to debug.

### Research Flags

Phases with standard, well-documented patterns — skip `/gsd:research-phase` unless implementation reveals unexpected complexity:
- **Phase 1 (Scaffolding):** Vite + React 19 + Tailwind v4 setup is fully documented with verified commands.
- **Phase 2 (Game Logic):** `useReducer` pattern for memory games is one of the most documented React exercises.
- **Phase 3 (Game Board):** Card/GameBoard component split is well-established; multiple reference implementations confirmed.
- **Phase 4 (Difficulty/Menu):** Straightforward composition of existing state and components.

Phases that may benefit from targeted research during planning:
- **Phase 5 (Sound):** The howler + React lazy AudioContext initialization pattern is documented but involves browser-specific edge cases (iOS Safari, incognito mode). Consider a focused spike before committing the implementation approach.
- **Phase 7 (Polish):** Framer Motion `backfaceVisibility` + Safari `-webkit-` prefix interaction has community-confirmed gotchas. Prototype the 3D card flip in isolation before wiring to full game state.

---

## Confidence Assessment

| Area | Confidence | Notes |
|------|------------|-------|
| Stack | HIGH | All versions verified via npm registries and official changelogs. React 19, Vite 7, Tailwind v4, Framer Motion v12, Zustand v5, Playwright 1.58 all confirmed current as of 2026-02-20. Version compatibility cross-checked. |
| Features | HIGH | Core mechanics verified across multiple mature implementations (Helpful Games, Memozor, GitHub community repos). Feature prioritization matrix well-supported by game design research (GameAnalytics). Leaderboard scope decision (localStorage vs backend) is the only MEDIUM-confidence item — but the answer is clearly localStorage for this scope. |
| Architecture | HIGH (core patterns), MEDIUM (sound/animation specifics) | Component structure and data flow patterns are confirmed by multiple React memory game tutorials and reference codebases. Sound-as-side-effect hook pattern is author-documented (Josh W. Comeau). Framer Motion 3D flip specifics (especially Safari `-webkit-` prefix) come from community examples, not official docs. |
| Pitfalls | MEDIUM | Core pitfalls (AudioContext, card lock, stale closure timer, Vite image paths) are verified against MDN, Chrome dev docs, and confirmed GitHub issues on production React memory games. UX pitfall delays (800–1000ms mismatch) are community consensus, not spec. |

**Overall confidence:** HIGH

### Gaps to Address

- **Hard mode card count:** FEATURES.md flags that Hard mode (18 cards / 9 pairs) uses all 9 cast members. If the project wants a 6x6 grid (36 cards / 18 pairs), it needs either 18 distinct images or a design decision to repeat pairs. Confirm card count strategy before Phase 1 card data is finalized.
- **Sound assets:** Research assumes sound assets (`flip.mp3`, `match.mp3`, etc.) will be sourced. No asset creation plan exists. Confirm source (royalty-free, custom, or placeholder) before Phase 5.
- **Safari `-webkit-` prefix for backfaceVisibility:** Framer Motion docs do not explicitly document this requirement. Confirm with a manual test in Phase 7 before assuming it works without prefixes.
- **Playwright test strategy for animations:** PITFALLS.md confirms `waitForTimeout` is an anti-pattern. The roadmap should include a plan for animation-stable Playwright assertions (use `toBeVisible`, `toHaveAttribute`, `onAnimationComplete` callbacks) before Phase 8 test authoring begins.

---

## Sources

### Primary (HIGH confidence)
- https://vite.dev/blog/announcing-vite7 — Vite 7.0 release, version 7.3.1 confirmed
- https://react.dev/blog/2025/10/01/react-19-2 — React 19.2 release, current version 19.2.4
- https://tailwindcss.com/blog/tailwindcss-v4 — Tailwind v4.0 release, v4.2 current
- https://motion.dev/docs/react — Framer Motion / Motion v12.34.2 official docs
- https://www.npmjs.com/package/zustand — Zustand 5.0.11 confirmed current
- https://playwright.dev/docs/release-notes — Playwright 1.58.2 confirmed current
- https://developer.mozilla.org/en-US/docs/Web/API/Web_Audio_API/Best_practices — AudioContext autoplay policy
- https://developer.chrome.com/blog/web-audio-autoplay — Chrome autoplay policy documentation
- https://www.freecodecamp.org/news/how-to-build-a-memory-card-game-using-react/ — Component structure, state pattern
- https://www.joshwcomeau.com/react/announcing-use-sound-react-hook/ — Sound-as-hook pattern (library author)
- https://www.helpfulgames.com/subjects/brain-training/memory.html — Mature memory game feature inventory
- https://gameaccessibilityguidelines.com/ — Accessibility standards
- https://gamedevjs.com/articles/using-local-storage-for-high-scores-and-game-progress/ — localStorage pattern for game scores

### Secondary (MEDIUM confidence)
- https://github.com/GeraAlcantara/cards-memory-game/issues/38 — Card lock bug confirmed in production React memory game
- https://github.com/GeraAlcantara/cards-memory-game/issues/40 — Double-click bug confirmed
- https://codesandbox.io/s/flip-card-framer-motion-or7kv — 3D flip implementation example
- https://www.memozor.com/ — Memory game platform feature set
- https://github.com/topics/memory-matching-game — Community implementations feature inventory
- https://brainsandbeards.com/blog/2024-stale-callback-values-in-react/ — Stale closure timer pattern
- https://leidson.medium.com/when-images-are-part-of-the-game-blocking-ui-until-images-are-ready-in-react-8714dc198be1 — Image preload gate pattern
- https://vite.dev/guide/assets — Vite static asset handling (public/ vs src/assets/)
- https://betterstack.com/community/guides/testing/avoid-flaky-playwright-tests/ — Animation-stable Playwright assertions
- https://motion.dev/docs/react-layout-animations — Framer Motion layout animation performance

### Tertiary (LOW confidence)
- https://thewilfulyouth.medium.com/building-syncd-a-feature-rich-memory-game-powered-by-modern-web-tech-c77503dc78b2 — Feature-rich modern implementation (single source, access limited)
- https://ui-game.com/ — Global leaderboard in branded memory game (referenced indirectly)

---
*Research completed: 2026-02-20*
*Ready for roadmap: yes*
