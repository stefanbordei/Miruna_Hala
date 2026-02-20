# Phase 3: Game Board UI - Research

**Researched:** 2026-02-20
**Domain:** React game UI — responsive grid, card flip, image preloading, timer, victory screen
**Confidence:** HIGH

## Summary

Phase 3 wires the existing Zustand game store (with full flip/match/victory logic) to a playable React UI. The store already handles `initGame`, `flipCard`, `resetGame`, game phases, move counting, and timing — so this phase is purely about building components that consume that state and rendering a responsive card grid with image preloading, a basic flip visual, a live timer, and a victory overlay.

The stack is fully established: React 19, Tailwind v4, Framer Motion 12, Zustand 5. No new dependencies are needed. The key technical challenges are: (1) preloading all 9 cast images before showing the board so there is no pop-in, (2) a responsive CSS grid that adapts across mobile/tablet/desktop for the medium 4x4 layout, (3) a basic card flip effect (CSS-only or simple Framer Motion — NOT the 3D polished flip from Phase 7), and (4) a timer that reads `startTime` from the store and ticks via `setInterval`.

**Primary recommendation:** Build a `GameBoard`, `Card`, `VictoryScreen`, and `Timer` component set. Use a Promise.all + `new Image()` preloader before rendering the board. Use CSS `perspective` + `backface-visibility` for the basic flip. Use Tailwind responsive grid classes for layout. Hardcode medium difficulty for now.

<phase_requirements>
## Phase Requirements

| ID | Description | Research Support |
|----|-------------|-----------------|
| GAME-07 | Victory screen shows moves, time, and "Play Again" button on completion | Store already sets `phase: 'victory'` and records `endTime`. Build a `VictoryScreen` component that reads `moves`, `startTime`, `endTime` from store. Elapsed time = `endTime - startTime`. |
| GAME-08 | "Play Again" resets game without page reload | Store already has `resetGame()` which resets to `initialState`. After reset, re-call `initGame('medium')` to start a new game. No page reload needed. |
| VIS-02 | Card fronts use provided cast member photos (9 unique images) | Each `CardState` already has `imageUrl` populated from `CAST_MEMBERS` via `createDeck`. The `Card` component renders `<img src={card.imageUrl}>` on the front face. |
| VIS-03 | All card images preloaded before board renders (no pop-in) | Use a `preloadImages` utility with `Promise.all` + `new Image()` pattern. Show a loading state until all images are cached. Gate board rendering on preload completion. |
| VIS-05 | Responsive layout adapts to different screen sizes | Use Tailwind responsive grid: `grid-cols-2 sm:grid-cols-4` (mobile 2-col, tablet+ 4-col). Cards use `aspect-square` or `aspect-3/4` for consistent sizing. |
</phase_requirements>

## Standard Stack

### Core (already installed)
| Library | Version | Purpose | Why Standard |
|---------|---------|---------|--------------|
| React | ^19.2.0 | UI framework | Already in project |
| Zustand | ^5.0.11 | State management | Store already built with full game logic |
| Tailwind CSS | ^4.2.0 | Styling + responsive grid | Already configured via Vite plugin |
| Framer Motion | ^12.34.3 | Animation layer | Already installed; used for basic flip transition |
| Vite | ^7.3.1 | Build tool | Image imports resolve to hashed URLs at build time |

### Supporting (no new installs needed)
| Library | Version | Purpose | When to Use |
|---------|---------|---------|-------------|
| react-dom `preload` | 19.x | Native image preloading | Alternative to manual `new Image()` pattern |

### Alternatives Considered
| Instead of | Could Use | Tradeoff |
|------------|-----------|----------|
| CSS flip (perspective + backface-visibility) | Framer Motion rotateY | CSS-only is simpler for basic flip; FM better for Phase 7 polish |
| Manual `new Image()` preloading | `react-dom/preload` API | Manual approach gives explicit Promise-based "all loaded" signal; react-dom preload is fire-and-forget with no completion callback |

**Installation:** No new packages required.

## Architecture Patterns

### Recommended Component Structure
```
src/
├── components/
│   ├── GameBoard.tsx        # Grid container, preload gate, init logic
│   ├── Card.tsx             # Individual card with flip visual
│   ├── VictoryScreen.tsx    # Overlay with moves, time, play again
│   └── Timer.tsx            # Live elapsed time display
├── hooks/
│   └── useElapsedTime.ts    # setInterval-based timer hook
├── utils/
│   └── preloadImages.ts     # Promise.all image preloader
├── store/
│   └── gameStore.ts         # (exists) Zustand store
├── types/
│   └── game.ts              # (exists) Type definitions
├── data/
│   └── castMembers.ts       # (exists) Cast member data
└── App.tsx                  # Root — renders GameBoard
```

### Pattern 1: Image Preloading Gate
**What:** Preload all unique cast images before rendering the board. Show a loading indicator until complete.
**When to use:** Always — required by VIS-03.
**Example:**
```typescript
// src/utils/preloadImages.ts
export function preloadImages(urls: string[]): Promise<void[]> {
  return Promise.all(
    urls.map(
      (url) =>
        new Promise<void>((resolve, reject) => {
          const img = new Image()
          img.onload = () => resolve()
          img.onerror = () => reject(new Error(`Failed to load: ${url}`))
          img.src = url
        })
    )
  )
}

// In GameBoard.tsx
const [loaded, setLoaded] = useState(false)
const cards = useGameStore((s) => s.cards)

useEffect(() => {
  const uniqueUrls = [...new Set(cards.map((c) => c.imageUrl))]
  preloadImages(uniqueUrls).then(() => setLoaded(true))
}, [cards])

if (!loaded) return <LoadingSpinner />
```

### Pattern 2: Basic Card Flip with CSS
**What:** Pure CSS 3D flip using perspective, transform-style, and backface-visibility.
**When to use:** Phase 3 basic flip. Phase 7 replaces with polished Framer Motion version.
**Example:**
```typescript
// src/components/Card.tsx
import { cardBackImg } from '../assets'

interface CardProps {
  card: CardState
  onFlip: (id: string) => void
  disabled: boolean
}

export function Card({ card, onFlip, disabled }: CardProps) {
  const isRevealed = card.status === 'faceUp' || card.status === 'matched'

  return (
    <button
      onClick={() => !disabled && onFlip(card.id)}
      disabled={disabled}
      className="aspect-[3/4] [perspective:600px] cursor-pointer"
      aria-label={isRevealed ? `Card showing ${card.castMemberId}` : 'Face down card'}
    >
      <div
        className={`
          relative w-full h-full transition-transform duration-500
          [transform-style:preserve-3d]
          ${isRevealed ? '[transform:rotateY(180deg)]' : ''}
        `}
      >
        {/* Back face */}
        <div className="absolute inset-0 [backface-visibility:hidden] rounded-lg overflow-hidden">
          <img src={cardBackImg} alt="" className="w-full h-full object-cover" />
        </div>
        {/* Front face (pre-rotated 180deg so it shows when parent flips) */}
        <div className="absolute inset-0 [backface-visibility:hidden] [transform:rotateY(180deg)] rounded-lg overflow-hidden">
          <img src={card.imageUrl} alt={card.castMemberId} className="w-full h-full object-cover" />
        </div>
      </div>
    </button>
  )
}
```

### Pattern 3: Responsive Grid for Medium Difficulty (4x4)
**What:** Tailwind responsive grid that shows 2 columns on small screens, 4 columns on tablet+.
**When to use:** The board layout for 16 cards (medium = 4 rows x 4 cols).
**Example:**
```html
<div className="grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-3 lg:gap-4 max-w-2xl mx-auto p-4">
  {cards.map((card) => (
    <Card key={card.id} card={card} onFlip={flipCard} disabled={phase === 'checking'} />
  ))}
</div>
```
Breakpoint behavior:
- **Mobile (<640px):** 2 columns, 8 rows — cards are large enough to tap
- **Tablet (640px+):** 4 columns, 4 rows — natural 4x4 grid
- **Desktop (1024px+):** 4 columns with larger gaps and max-width constraint

### Pattern 4: Elapsed Time Hook
**What:** Custom hook that reads `startTime` from Zustand and ticks every second via `setInterval`.
**When to use:** Timer display during gameplay.
**Example:**
```typescript
// src/hooks/useElapsedTime.ts
import { useState, useEffect, useRef } from 'react'
import { useGameStore } from '../store/gameStore'

export function useElapsedTime(): number {
  const startTime = useGameStore((s) => s.startTime)
  const endTime = useGameStore((s) => s.endTime)
  const [elapsed, setElapsed] = useState(0)
  const intervalRef = useRef<ReturnType<typeof setInterval> | null>(null)

  useEffect(() => {
    if (endTime && startTime) {
      // Game over — show final time
      setElapsed(Math.floor((endTime - startTime) / 1000))
      return
    }
    if (!startTime) {
      setElapsed(0)
      return
    }
    // Game in progress — tick every second
    const tick = () => setElapsed(Math.floor((Date.now() - startTime) / 1000))
    tick() // immediate first tick
    intervalRef.current = setInterval(tick, 1000)
    return () => {
      if (intervalRef.current) clearInterval(intervalRef.current)
    }
  }, [startTime, endTime])

  return elapsed
}
```

### Pattern 5: Victory Screen
**What:** Overlay shown when `phase === 'victory'` with stats and Play Again.
**When to use:** GAME-07, GAME-08.
**Example:**
```typescript
// src/components/VictoryScreen.tsx
export function VictoryScreen() {
  const moves = useGameStore((s) => s.moves)
  const startTime = useGameStore((s) => s.startTime)
  const endTime = useGameStore((s) => s.endTime)
  const resetGame = useGameStore((s) => s.resetGame)
  const initGame = useGameStore((s) => s.initGame)

  const seconds = startTime && endTime
    ? Math.floor((endTime - startTime) / 1000)
    : 0
  const minutes = Math.floor(seconds / 60)
  const remainingSeconds = seconds % 60

  const handlePlayAgain = () => {
    resetGame()
    initGame('medium') // hardcoded for Phase 3
  }

  return (
    <div className="fixed inset-0 bg-black/60 flex items-center justify-center z-50">
      <div className="bg-white rounded-2xl p-8 text-center max-w-sm mx-4">
        <h2 className="text-2xl font-bold mb-4">You Win!</h2>
        <p>Moves: {moves}</p>
        <p>Time: {minutes}:{remainingSeconds.toString().padStart(2, '0')}</p>
        <button
          onClick={handlePlayAgain}
          className="mt-6 px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-colors"
        >
          Play Again
        </button>
      </div>
    </div>
  )
}
```

### Anti-Patterns to Avoid
- **Storing elapsed time in Zustand:** Do NOT put a ticking `elapsedSeconds` in the store. It causes unnecessary global re-renders every second. Keep the interval in a local hook; the store only stores `startTime` and `endTime`.
- **Preloading inside Card component:** Each card would trigger its own preload. Instead, preload once at the board level before rendering any cards.
- **Using `onClick` on `<div>` for cards:** Use `<button>` for accessibility — keyboard focus, enter/space activation, screen reader support.
- **Hardcoding image paths:** Always use the Vite-resolved URLs from the asset imports (already done via `card.imageUrl`).

## Don't Hand-Roll

| Problem | Don't Build | Use Instead | Why |
|---------|-------------|-------------|-----|
| Image preloading | Custom fetch + blob URLs | `new Image()` + `Promise.all` | Browser handles caching automatically; `new Image().src` triggers native preload |
| Responsive grid | Custom CSS media queries | Tailwind `grid-cols-2 sm:grid-cols-4` | Battle-tested responsive utilities, mobile-first |
| Card flip animation | Manual DOM transform manipulation | CSS `perspective` + `backface-visibility` + `transition` | Pure CSS, zero JS overhead, easy to replace in Phase 7 |
| Game state management | Custom useState + useReducer | Zustand store (already exists) | Store is already built and tested |
| Time formatting | Custom duration parser | Simple `Math.floor` arithmetic | Only need MM:SS format, no library needed |

**Key insight:** Almost everything is wired and ready. The Zustand store handles ALL game logic. Phase 3 components are purely presentational wrappers that call store actions and render store state.

## Common Pitfalls

### Pitfall 1: Image Pop-in After Flip
**What goes wrong:** Cards flip to reveal a blank/loading image because the browser hasn't cached the cast photo yet.
**Why it happens:** Vite asset imports produce hashed URLs (e.g., `/assets/dani-otil-a1b2c3.jpg`) that aren't fetched until an `<img>` tag with that `src` is in the DOM.
**How to avoid:** Preload ALL unique image URLs before rendering the board. Gate rendering on the preload Promise resolving.
**Warning signs:** Flash of broken image icon or blank space when first card is flipped.

### Pitfall 2: Timer Drift and Cleanup
**What goes wrong:** Timer continues ticking after game ends, or shows wrong time on reset.
**Why it happens:** `setInterval` not properly cleaned up when `endTime` is set or game resets.
**How to avoid:** Effect depends on `startTime` and `endTime`. When `endTime` is set, clear interval and compute final time. When `startTime` is null (after reset), set elapsed to 0.
**Warning signs:** Timer keeps counting after victory, or shows stale time on Play Again.

### Pitfall 3: Double-Click on Same Card
**What goes wrong:** User clicks the same card twice, it gets added to `flippedIds` twice.
**Why it happens:** Guard in `flipCard` only checks `status !== 'faceDown'` — but after first click, the card becomes `faceUp` before the second click handler fires. This is actually already handled correctly by the store.
**How to avoid:** Already handled — the store checks `card.status !== 'faceDown'` which catches this. Just ensure the UI also disables the button visually when card is face-up.

### Pitfall 4: Clicking During "Checking" Phase
**What goes wrong:** User clicks a third card while two mismatched cards are being shown (during the 800ms timeout).
**Why it happens:** Store correctly blocks this (`phase !== 'playing'` guard), but UI might not provide visual feedback.
**How to avoid:** Pass `disabled={phase === 'checking'}` to Card components. Add `pointer-events-none` or `cursor-not-allowed` styling.

### Pitfall 5: Card Back Image Not Imported
**What goes wrong:** Card back shows broken image.
**Why it happens:** Forgetting to import `cardBackImg` from assets barrel.
**How to avoid:** Import `cardBackImg` from `'../assets'` in the Card component. It is already exported from `src/assets/index.ts`.

### Pitfall 6: Matched Cards Remain Clickable
**What goes wrong:** User can click already-matched cards, causing confusion even though store ignores it.
**Why it happens:** No visual distinction or disabled state for matched cards.
**How to avoid:** Add `disabled` attribute and distinct visual styling (e.g., `opacity-60` or a ring/glow) for matched cards.

## Code Examples

### GameBoard Component (orchestrating everything)
```typescript
// src/components/GameBoard.tsx
import { useEffect, useState } from 'react'
import { useGameStore } from '../store/gameStore'
import { preloadImages } from '../utils/preloadImages'
import { Card } from './Card'
import { Timer } from './Timer'
import { VictoryScreen } from './VictoryScreen'

export function GameBoard() {
  const cards = useGameStore((s) => s.cards)
  const phase = useGameStore((s) => s.phase)
  const moves = useGameStore((s) => s.moves)
  const flipCard = useGameStore((s) => s.flipCard)
  const initGame = useGameStore((s) => s.initGame)
  const [imagesLoaded, setImagesLoaded] = useState(false)

  // Initialize game on mount (hardcoded medium for Phase 3)
  useEffect(() => {
    initGame('medium')
  }, [initGame])

  // Preload images when cards change
  useEffect(() => {
    if (cards.length === 0) return
    setImagesLoaded(false)
    const uniqueUrls = [...new Set(cards.map((c) => c.imageUrl))]
    preloadImages(uniqueUrls).then(() => setImagesLoaded(true))
  }, [cards])

  if (!imagesLoaded) {
    return <div className="flex items-center justify-center min-h-screen">Loading...</div>
  }

  return (
    <div className="min-h-screen flex flex-col items-center p-4">
      <header className="flex justify-between w-full max-w-2xl mb-4">
        <span>Moves: {moves}</span>
        <Timer />
      </header>
      <div className="grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-3 lg:gap-4 max-w-2xl w-full">
        {cards.map((card) => (
          <Card
            key={card.id}
            card={card}
            onFlip={flipCard}
            disabled={phase === 'checking'}
          />
        ))}
      </div>
      {phase === 'victory' && <VictoryScreen />}
    </div>
  )
}
```

### Preload Utility
```typescript
// src/utils/preloadImages.ts
export function preloadImages(urls: string[]): Promise<void[]> {
  return Promise.all(
    urls.map(
      (url) =>
        new Promise<void>((resolve, reject) => {
          const img = new Image()
          img.onload = () => resolve()
          img.onerror = () => reject(new Error(`Failed to preload image: ${url}`))
          img.src = url
        })
    )
  )
}
```

### Tailwind v4 Arbitrary Property Syntax for 3D CSS
Tailwind v4 supports arbitrary properties via square bracket notation:
```html
<!-- These work in Tailwind v4 -->
<div class="[perspective:600px]">
  <div class="[transform-style:preserve-3d] [backface-visibility:hidden] [transform:rotateY(180deg)]">
```
This avoids needing custom CSS for the 3D flip effect.

## State of the Art

| Old Approach | Current Approach | When Changed | Impact |
|--------------|------------------|--------------|--------|
| Tailwind config.js breakpoints | CSS `@theme { --breakpoint-* }` variables | Tailwind v4 (Jan 2025) | Config is CSS-first, no JS config file needed |
| `tailwind.config.js` theme extend | `@theme` directive in CSS | Tailwind v4 (Jan 2025) | Simpler customization |
| Framer Motion `AnimatePresence` for flip | CSS perspective + backface-visibility | Always available | CSS-only flip is simpler for basic needs |
| `componentDidMount` class method | `useEffect` with dependency array | React 16.8+ | Standard hooks pattern |
| `react-dom/preload` for images | Works but no completion callback | React 19 | Use manual `new Image()` pattern when you need to know "all loaded" |

**Deprecated/outdated:**
- `tailwind.config.js` is not needed in Tailwind v4 with the Vite plugin; theme customization is in CSS
- `framer-motion` package name is being replaced by `motion` on npm, but `framer-motion` still works and is what this project uses

## Open Questions

1. **Card aspect ratio for cast photos**
   - What we know: Cast photos are a mix of `.jpg`, `.jpeg`, and `.webp` formats. Actual dimensions unknown without checking the files.
   - What's unclear: Optimal aspect ratio for cards to avoid cropping important parts of photos.
   - Recommendation: Use `aspect-[3/4]` (portrait) with `object-cover` as a safe default. Adjust after visual testing.

2. **Card back image dimensions**
   - What we know: `card-back.png` exists in assets.
   - What's unclear: Its aspect ratio and whether it matches the chosen card aspect ratio.
   - Recommendation: Use `object-cover` to handle any mismatch. Can be refined visually.

3. **Loading state design**
   - What we know: Need a loading indicator while images preload.
   - What's unclear: No design spec for the loading state.
   - Recommendation: Simple centered text or spinner. Can be polished later.

## Sources

### Primary (HIGH confidence)
- Tailwind CSS v4 official docs — responsive design breakpoints, grid-template-columns, aspect-ratio utilities
  - https://tailwindcss.com/docs/responsive-design
  - https://tailwindcss.com/docs/grid-template-columns
  - https://tailwindcss.com/docs/aspect-ratio
- React official docs — `preload` API from react-dom
  - https://react.dev/reference/react-dom/preload
- W3Schools / desandro — CSS 3D flip card pattern (perspective, backface-visibility, transform-style)
  - https://www.w3schools.com/howto/howto_css_flip_card.asp
  - https://3dtransforms.desandro.com/card-flip
- Project source code — Zustand store, types, assets, cast members (read directly)

### Secondary (MEDIUM confidence)
- Dan Abramov / Overreacted — `setInterval` declarative hook pattern
  - https://overreacted.io/making-setinterval-declarative-with-react-hooks/
- Motion.dev docs — Framer Motion animation API
  - https://motion.dev/docs/react-animation

### Tertiary (LOW confidence)
- None — all findings verified against primary sources

## Metadata

**Confidence breakdown:**
- Standard stack: HIGH — all libraries already installed, versions confirmed from package.json
- Architecture: HIGH — component structure follows standard React patterns, store API verified from source
- Pitfalls: HIGH — based on well-known patterns (preloading, timer cleanup, accessibility)
- Responsive grid: HIGH — verified against Tailwind v4 official docs
- Card flip CSS: HIGH — well-documented CSS technique, confirmed Tailwind v4 arbitrary property syntax

**Research date:** 2026-02-20
**Valid until:** 2026-03-20 (stable technologies, no fast-moving concerns)
