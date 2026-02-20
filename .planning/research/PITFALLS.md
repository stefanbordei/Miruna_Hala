# Pitfalls Research

**Domain:** Browser-based React memory card game (React + Vite + Tailwind + Framer Motion)
**Researched:** 2026-02-20
**Confidence:** MEDIUM — Core pitfalls verified across multiple community sources and official MDN/React docs; some confirmed against GitHub issues on real memory game repos.

---

## Critical Pitfalls

### Pitfall 1: AudioContext Created Before User Gesture — Silent Game

**What goes wrong:**
The Web Audio API `AudioContext` is created at module or component initialization time, before any user interaction. Chrome, Firefox, Safari, and mobile browsers all enforce an autoplay policy: an `AudioContext` created before a user gesture starts in `"suspended"` state. Sound effects play no audio — the calls succeed silently with no errors thrown. Developers discover this only after deploy when testers report "sound doesn't work."

**Why it happens:**
Developers initialize `const ctx = new AudioContext()` at the top of a module or in a `useEffect` with no dependencies, which runs on mount. Mount happens before any click. The context is silently suspended.

**How to avoid:**
Create the `AudioContext` lazily inside the first user interaction handler (e.g., the "Start Game" button click). If a singleton context is needed, check `ctx.state === 'suspended'` before every play attempt and call `await ctx.resume()` inside the click handler before triggering any sound. Never create the context at module load time.

```js
// WRONG — created at module load, before user gesture
const audioCtx = new AudioContext();

// RIGHT — created (or resumed) inside user interaction
async function playSound(buffer) {
  if (!audioCtx) audioCtx = new AudioContext();
  if (audioCtx.state === 'suspended') await audioCtx.resume();
  // ... play
}
```

**Warning signs:**
- Console warning: "The AudioContext was not allowed to start. It must be resumed (or created) after a user gesture on the page."
- Sound plays fine in dev tools with the console already open (because opening devtools counts as a gesture in some browsers) but not in normal use.
- iOS Safari: complete silence with no console warnings.

**Phase to address:**
Sound implementation phase. Wire up the `AudioContext` lifecycle on the very first card click or Start button — do not defer to "sound polish" phase.

---

### Pitfall 2: Card Flip State Lock Missing — Double-Click Corrupts Game State

**What goes wrong:**
A player clicks two cards rapidly. Without a lock, a third click (or a second click on the first card before the mismatch timeout resolves) fires while the match-check `setTimeout` is pending. The pending timeout then resolves against stale state, marking an incorrect match or leaving a card permanently flipped.

This is a documented, recurring bug in React memory games (confirmed in GitHub issues for open-source implementations). The card appears stuck in the flipped position with no way to recover except restarting.

**Why it happens:**
`useState` batches updates asynchronously. During the ~1 second mismatch delay (cards briefly visible before flipping back), React state has not yet applied the "reset" — so a third card click operates on stale state and writes over the pending reset.

**How to avoid:**
Introduce a boolean lock state (`isChecking` or `lockBoard`). Set it to `true` immediately after the second card is selected. Reject all card click handlers while `isChecking === true`. Clear it only after the match check resolves (inside the `setTimeout` callback).

```js
function handleCardClick(card) {
  if (isChecking) return;          // lock guard
  if (flipped.length === 1) {
    setIsChecking(true);
    // ... match logic, then setIsChecking(false) in timeout
  }
}
```

Also prevent clicking the same card twice by checking `card.id === flipped[0]?.id`.

**Warning signs:**
- Cards get stuck in the flipped position after rapid clicks.
- Match count reaches impossible values (e.g., more than total pairs).
- Game completes prematurely or not at all.

**Phase to address:**
Core game logic phase. The lock must be part of the initial card-click handler implementation, not added as a bug fix later.

---

### Pitfall 3: Framer Motion Animating Layout During Card Reveal — Jank on Grid Reflow

**What goes wrong:**
Using Framer Motion's `layout` prop on card grid items causes the grid to measure and animate layout changes every time a card state changes (flip, match removal, etc.). With 18+ cards on screen, simultaneous layout animations cascade into frame drops, especially on mid-range mobile devices. The flip animation fights the layout animation.

**Why it happens:**
Developers add `layout` to enable smooth reflow without understanding that it triggers DOM measurement for every sibling on every state change. In a card grid, matching/removing cards means layout measures all remaining cards.

**How to avoid:**
Do not use Framer Motion's `layout` prop on card grid items unless cards are physically removed from the DOM on match. If matched cards stay in place (hidden but occupying space, which preserves grid stability), use `animate` only for the flip rotation — a pure CSS `rotateY` transform. Layout does not change; only the card face changes.

Flip animation should be driven by a `rotateY` variant on a wrapper, not a layout animation:

```jsx
<motion.div
  animate={{ rotateY: isFlipped ? 180 : 0 }}
  transition={{ duration: 0.35, ease: "easeInOut" }}
  style={{ transformStyle: "preserve-3d" }}
/>
```

**Warning signs:**
- Chrome DevTools Performance panel shows long paint/layout frames during card flips.
- Animation feels laggy when two cards flip simultaneously.
- Console shows Framer Motion layout measurement warnings.

**Phase to address:**
Animation implementation phase. Establish the flip-as-transform-only pattern before wiring up match logic.

---

### Pitfall 4: Images Not Preloaded — Card Face Pops In After Flip

**What goes wrong:**
The 9 cast member photos are not preloaded before game start. When a player flips a card for the first time, the browser fetches the image from the network mid-animation. The card completes its flip to show a blank white rectangle, then the image pops in 200–800ms later. This breaks immersion and makes the game feel broken.

**Why it happens:**
Developers assume images will be cached after first load, or assume Vite's asset pipeline means images are available instantly. Neither is true on first visit or after cache clears. React renders the `<img>` tag; the browser fetches the asset after the DOM is painted.

**How to avoid:**
Preload all card images before the game board renders. Create an "all images loaded" gate using a promise counter or `Promise.all` over `new Image()` instances:

```js
function preloadImages(srcs) {
  return Promise.all(srcs.map(src => new Promise((resolve, reject) => {
    const img = new Image();
    img.onload = resolve;
    img.onerror = reject;
    img.src = src;
  })));
}
```

Show a loading state (or difficulty selection screen) until all images resolve. Only then render the game board.

**Warning signs:**
- Card face shows blank/white briefly after flip on first game.
- Network tab shows image fetches triggered by card interactions.
- Inconsistent behavior on fast connections (not reproducible) but visible on throttled network.

**Phase to address:**
Asset loading phase / game initialization. Wire preloading into the game-start flow before any card can be flipped.

---

### Pitfall 5: Stale Closure in Game Timer — Wrong Time Recorded in Leaderboard

**What goes wrong:**
A `useEffect`-based timer uses `setInterval` that closes over the initial `elapsedTime` value. The timer appears to count up visually (because display is re-derived from a ref), but when the game ends and the elapsed time is read from state, it returns the value from when the closure was formed — often `0`. The leaderboard records `0s` completion times.

**Why it happens:**
`setInterval` callback captures the value of state variables at the time of effect execution. If `elapsedTime` is read inside the interval without using the functional update form, it always reads the initial value.

**How to avoid:**
Use `useRef` to track elapsed seconds (mutable, no re-render, always current). Drive the display from the ref value by also keeping a display-only state that is updated via `setElapsed(prev => prev + 1)`:

```js
const elapsedRef = useRef(0);

useEffect(() => {
  const id = setInterval(() => {
    elapsedRef.current += 1;
    setDisplayTime(elapsedRef.current); // triggers re-render with current value
  }, 1000);
  return () => clearInterval(id);
}, []); // empty deps OK because we read from ref, not state
```

On game end, read `elapsedRef.current` for the leaderboard write — not the state variable.

**Warning signs:**
- Leaderboard shows all scores as `0` or identical value.
- Timer display counts correctly but recorded time is wrong.
- `console.log(elapsedTime)` inside interval always prints the same number.

**Phase to address:**
Timer and scoring phase. Establish the ref-based timer pattern first; do not use state-only timer and "fix later."

---

### Pitfall 6: Vite Dynamic Image Paths Break in Production Build

**What goes wrong:**
Card images are referenced via dynamically constructed paths like `/images/cast-${name}.jpg`. In development (Vite dev server), these paths resolve correctly because the `public/` folder is served at root. In production build (`vite build`), Vite does not process or hash assets referenced by string concatenation — the files exist in `dist/` but cache-busting hashes are never applied, and if the base path is not `/`, all paths 404.

**Why it happens:**
Developers assume that putting files in `public/` is equivalent to importing them via `import`. Vite's `public/` folder bypasses the bundler — files are copied verbatim with no hashing and no build-time path resolution. Dynamic strings are never in Vite's dependency graph.

**How to avoid:**
Use static imports for all card images, which gives Vite's bundler control over asset hashing and path rewriting:

```js
import cast1 from './assets/cast-member-1.jpg';
// or use import.meta.glob for batch importing
const images = import.meta.glob('./assets/cast-*.jpg', { eager: true });
```

If `public/` is used intentionally (for pixelated logo card back), use absolute paths from root (`/logo-back.png`) never relative paths. Set `base` in `vite.config.ts` if deploying to a subpath.

**Warning signs:**
- Images load in `npm run dev` but show broken images after `npm run build && npm run preview`.
- Network tab shows 404 for image paths in the production build.
- Paths work on `localhost:4173/` (Vite preview root) but break on the actual hosting subdirectory.

**Phase to address:**
Project scaffolding / asset setup phase. Establish the import strategy before adding any card images.

---

## Technical Debt Patterns

| Shortcut | Immediate Benefit | Long-term Cost | When Acceptable |
|----------|-------------------|----------------|-----------------|
| Store all game state in a single large `useState` object | Simple to start | Any update re-renders everything; hard to isolate match logic | Never — use separate `useState` calls or a `useReducer` |
| Skip the board lock (`isChecking`) in early prototype | Faster to build match detection | Cards get stuck; requires tracing async state bugs | Never — add it in the first implementation |
| Create `AudioContext` at module level | Single instance, simple code | Silent on all browsers due to autoplay policy | Never — lazy init is only 3 extra lines |
| Use `array.sort(() => Math.random() - 0.5)` for shuffle | One-liner shuffle | Not uniformly random; produces biased shuffles visible in repeated plays | Never — use Fisher-Yates |
| Use index as React `key` for card array | No unique ID needed | After shuffle, React reuses DOM nodes incorrectly, causing animation glitches | Never — assign stable unique IDs at card creation |
| Tailwind dynamic class construction (`bg-${color}-500`) | Flexible theming | Class purged from production bundle, style missing in prod | Never — use full class names in static strings or safelist |

---

## Integration Gotchas

| Integration | Common Mistake | Correct Approach |
|-------------|----------------|------------------|
| Web Audio API + React | Creating `AudioContext` in component body or top-level `useEffect` | Create lazily on first user interaction; resume before each play call |
| Framer Motion + CSS 3D flip | Using Framer Motion `rotateY` without `style={{ transformStyle: "preserve-3d" }}` on parent | Always set `transformStyle: "preserve-3d"` on the wrapper; `backface-visibility: hidden` on front/back faces |
| Framer Motion + Safari | Omitting `-webkit-` prefixes for backface-visibility | Include both `WebkitBackfaceVisibility: "hidden"` and `backfaceVisibility: "hidden"` in inline styles |
| localStorage + JSON | Reading without try/catch; assuming valid JSON | Wrap all `JSON.parse` calls in try/catch; validate shape of parsed data before use |
| Playwright + Framer Motion animations | Using `page.waitForTimeout(ms)` to wait for flip animations | Use `await expect(locator).toHaveAttribute(...)` or `toBeVisible()` after animation; never hardcode time waits |
| Vite + image assets | Mixing `public/` folder files with `src/assets/` imports | Choose one strategy per asset type; prefer `src/assets/` with static imports for bundler control |

---

## Performance Traps

| Trap | Symptoms | Prevention | When It Breaks |
|------|----------|------------|----------------|
| Animating all cards simultaneously with Framer Motion `layout` | Frame drops, janky flip on match | Use transform-only flip; no `layout` prop on grid items | 12+ cards on mobile |
| Synchronous localStorage read on every render | Sluggish game start, blocked UI thread on slow devices | Read localStorage once on mount into state; never in render body | Always; localStorage is synchronous I/O |
| Re-rendering entire card grid on every state update | All 18 cards re-render when 1 flips | Memoize `Card` component with `React.memo`; keep card state as flat array, not nested object | 18+ cards without memoization |
| Loading images without preloading gate | Image pop-in after flip, broken first-impression | `Promise.all` image preload before board render | Every game on cold cache |
| Playing sound by creating a new `AudioBufferSourceNode` incorrectly | Audio glitches, double-plays on rapid clicks | Use one `AudioContext`; create a new source node per play (correct pattern); cancel previous if needed | Rapid card clicking |

---

## Security Mistakes

| Mistake | Risk | Prevention |
|---------|------|------------|
| Trusting localStorage leaderboard data without validation | User can edit localStorage to inject arbitrary scores or XSS via malformed JSON | Validate parsed leaderboard shape (array of objects with expected keys/types) before rendering; use `textContent` not `innerHTML` for score display |
| Storing player name in localStorage without sanitization | If name is ever rendered as HTML, stored XSS | Always render player names as text nodes, never `dangerouslySetInnerHTML` |
| No storage quota check before leaderboard write | `QuotaExceededError` crash in browsers with restricted storage (private mode iOS Safari) | Wrap localStorage writes in try/catch; handle quota error gracefully |

---

## UX Pitfalls

| Pitfall | User Impact | Better Approach |
|---------|-------------|-----------------|
| No visual distinction between "matched" and "unmatched but flipped" cards | Players lose track of which pairs are done | Apply a distinct matched style (e.g., muted color, checkmark overlay, reduced opacity) immediately on match confirmation |
| Mismatch flip-back too fast (< 500ms) | Player cannot see what the second card was; frustrating | Use 800–1000ms delay before flipping mismatched cards back; keep both visible long enough to register |
| No sound disable control | Sound annoys users in public spaces; game feels inaccessible | Include a mute toggle in the header from day one, not as a polish feature |
| Game immediately starts on load without a difficulty selection screen | Player cannot set difficulty; hard-coded medium feels arbitrary | Always show difficulty/name entry screen before board render; it also serves as the user gesture for AudioContext init |
| Showing completion message before final match animation completes | Jarring — victory overlay appears over the last card still mid-flip | Delay win condition check until all Framer Motion `onAnimationComplete` callbacks for the last pair have fired |
| No "New Game" without page reload | Player must reload browser to play again; breaks leaderboard flow | Wire explicit "Play Again" button that resets all state without unmounting the root component |

---

## "Looks Done But Isn't" Checklist

- [ ] **Card shuffle:** Uses Fisher-Yates, not `array.sort(Math.random)` — verify by logging shuffle output distribution.
- [ ] **Unique card keys:** Each card in the doubled array has a unique ID (not the same ID as its pair) — verify by checking React DevTools for key warnings.
- [ ] **AudioContext gate:** Sound plays on first click in a fresh Chrome incognito window — verify in incognito to bypass cached context state.
- [ ] **Image preloading:** Flip a card on throttled 3G in DevTools — image must already be present, no pop-in.
- [ ] **Board lock:** Rapidly click 3 different cards in sequence — third click must be ignored.
- [ ] **Timer accuracy:** Complete a game, record time, verify leaderboard entry matches elapsed time — not 0.
- [ ] **localStorage resilience:** Manually corrupt the leaderboard JSON in DevTools, reload — game must not crash, must start fresh leaderboard.
- [ ] **Tailwind production:** Run `npm run build && npm run preview` — verify all styles present, no missing colors or transforms.
- [ ] **Safari 3D flip:** Test card flip in Safari — front face must not show through during flip (backface-visibility).
- [ ] **Win condition timing:** On the final match, confirm the win screen does not appear until the flip animation completes.
- [ ] **Mute toggle:** Toggle mute mid-game — confirm no sound plays after mute, sound resumes after unmute.
- [ ] **Playwright tests pass with animations:** Run test suite without disabling animations — tests must not rely on `waitForTimeout`.

---

## Recovery Strategies

| Pitfall | Recovery Cost | Recovery Steps |
|---------|---------------|----------------|
| AudioContext autoplay blocked | LOW | Add `ctx.resume()` call in the first user interaction handler; no architecture change needed |
| Card lock missing — stuck cards | MEDIUM | Add `isChecking` state variable; refactor click handler to check it; add test coverage for rapid clicks |
| Framer Motion layout jank | MEDIUM | Remove `layout` prop from card components; convert to transform-only animation; re-test on mobile |
| Images not preloaded | LOW | Add preload promise gate before board render; wrap in loading UI |
| Stale closure timer | LOW | Refactor timer to use `useRef` for elapsed tracking; one-time change, low risk |
| Vite image path 404 in prod | LOW–MEDIUM | Migrate from `public/` string paths to `src/assets/` static imports; update all references |
| Tailwind dynamic classes purged | LOW | Move dynamic class logic to static lookup objects; or add to `safelist` in `tailwind.config` |
| localStorage crash on corrupt data | LOW | Add try/catch with fallback to empty array in leaderboard read hook |

---

## Pitfall-to-Phase Mapping

| Pitfall | Prevention Phase | Verification |
|---------|------------------|--------------|
| AudioContext autoplay blocked | Sound implementation phase | Test in Chrome incognito on first click |
| Card lock / double-click bug | Core game logic phase | Playwright test: rapid click 3 cards, assert only 2 are flipped |
| Framer Motion layout jank | Animation phase | DevTools Performance profile: no layout frames during flip |
| Images not preloaded | Asset loading / game init phase | DevTools Network throttle: no image fetches during card flip |
| Stale closure timer | Timer and scoring phase | E2E test: complete game in ~10s, verify leaderboard records ~10s |
| Vite image path 404 | Project scaffolding phase | `npm run build && npm run preview`: all images load |
| Unique card keys / shuffle bias | Core game logic phase | React DevTools: no key warnings; log shuffle output |
| Tailwind dynamic class purge | Styling phase | `npm run build`: inspect generated CSS for expected utility classes |
| localStorage data corruption | Leaderboard phase | Unit test: write malformed JSON, read leaderboard, assert no throw |
| Safari 3D flip bleed-through | Animation phase | Manual Safari test: flip cards, confirm backface not visible |
| Win condition fires mid-animation | Game logic + animation integration phase | Playwright: assert win modal appears only after last card animation |

---

## Sources

- MDN — Web Audio API Best Practices: https://developer.mozilla.org/en-US/docs/Web/API/Web_Audio_API/Best_practices
- MDN — Audio for Web Games: https://developer.mozilla.org/en-US/docs/Games/Techniques/Audio_for_Web_Games
- Chrome for Developers — Web Audio Autoplay Policy: https://developer.chrome.com/blog/web-audio-autoplay
- MDN — Autoplay guide for Web Audio APIs: https://developer.mozilla.org/en-US/docs/Web/Media/Guides/Autoplay
- GitHub — cards-memory-game double-click bug issue (confirmed in prod React game): https://github.com/GeraAlcantara/cards-memory-game/issues/38
- GitHub — cards-memory-game double-click bug (React): https://github.com/GeraAlcantara/cards-memory-game/issues/40
- Medium — React useEffect and Stale Closures: https://substack.com/home/post/p-164979537
- Brains & Beards — Stale Callback Values in React Timer: https://brainsandbeards.com/blog/2024-stale-callback-values-in-react/
- Medium — When Images are part of the Game (React): https://leidson.medium.com/when-images-are-part-of-the-game-blocking-ui-until-images-are-ready-in-react-8714dc198be1
- Vite — Static Asset Handling: https://vite.dev/guide/assets
- ThatSoftwareDude — Public vs Src Assets in Vite: https://www.thatsoftwaredude.com/content/14144/public-vs-src-assets-when-to-use-each-approach-in-vite
- Medium — Stop Using localStorage Like This in React: https://medium.com/@hardlight/stop-using-localstorage-like-this-in-react-beac6351f5f1
- InfiniteJS — Master Local Storage in React: https://infinitejs.com/posts/master-local-storage-react-pitfalls/
- Tailwind — Safelist for Dynamic Classes: https://blogs.perficient.com/2025/08/19/understanding-tailwind-css-safelist-keep-your-dynamic-classes-safe/
- BetterStack — Avoiding Flaky Playwright Tests: https://betterstack.com/community/guides/testing/avoid-flaky-playwright-tests/
- Motion.dev — Framer Motion React Layout Animations: https://motion.dev/docs/react-layout-animations
- Framer Motion vs Motion One Mobile Performance (2025): https://reactlibraries.com/blog/framer-motion-vs-motion-one-mobile-animation-performance-in-2025
- CSS-Tricks — backface-visibility: https://css-tricks.com/almanac/properties/b/backface-visibility/

---
*Pitfalls research for: React browser-based memory card game (Super Neatza Memory Match)*
*Researched: 2026-02-20*
