# Phase 2: Core Game Logic - Research

**Researched:** 2026-02-20
**Domain:** React state management (Zustand), game loop logic, testable hooks
**Confidence:** HIGH

## Summary

Phase 2 implements the complete memory-match game loop as a Zustand store, fully testable without browser UI. The existing `game.ts` types already define the state machine phases (`menu`, `dealing`, `playing`, `checking`, `victory`) and card statuses (`faceDown`, `faceUp`, `matched`), providing a solid foundation.

The core challenge is implementing a state machine with precise transition rules: card flipping, match detection with 800ms mismatch delay, board locking during the check phase, move counting per pair attempt (not per click), and a timer that starts on first interaction and stops on victory. All of this must be pure logic in a Zustand store, testable with Vitest without rendering any components.

**Primary recommendation:** Implement a single Zustand store (`useGameStore`) with clearly separated state and actions. Use `vi.useFakeTimers()` for deterministic testing of the 800ms delay and timer logic. Do NOT use immer -- the state shape is flat enough that spread-based updates are cleaner and avoid an extra dependency.

<phase_requirements>
## Phase Requirements

| ID | Description | Research Support |
|----|-------------|-----------------|
| GAME-01 | Player can flip cards to reveal cast member photos by clicking | `flipCard(cardId)` action transitions card from `faceDown` to `faceUp`; only acts when `GamePhase` is `playing` |
| GAME-02 | Two flipped cards compared -- match stays revealed, mismatch flips back after 800ms | `checkMatch()` logic compares `castMemberId` of two `faceUp` cards; uses `setTimeout` for mismatch delay; transitions to `matched` or back to `faceDown` |
| GAME-03 | Board locks during match check -- third click ignored | `GamePhase` transitions to `checking` during comparison; `flipCard` is a no-op when phase is not `playing` |
| GAME-05 | Move counter increments on each pair attempt | Counter increments in `flipCard` when the second card is flipped (entering `checking` phase), not on every click |
| GAME-06 | Timer starts on first card click, stops on game completion | `startTime` captured on first `flipCard` call; elapsed time computed on each tick or on victory; timer stops when phase becomes `victory` |
</phase_requirements>

## Standard Stack

### Core
| Library | Version | Purpose | Why Standard |
|---------|---------|---------|--------------|
| zustand | ^5.0.11 | Game state store | Already in project; lightweight, testable outside React |
| react | ^19.2.0 | UI framework | Already in project |
| vitest | latest | Unit testing | Pairs with Vite natively; already has vite.config.ts |
| @testing-library/react | latest | Hook testing | Standard for testing React hooks with Vitest |

### Supporting
| Library | Version | Purpose | When to Use |
|---------|---------|---------|-------------|
| @testing-library/jest-dom | latest | DOM matchers for Vitest | Assertion helpers (toBeInTheDocument etc.) |
| jsdom | latest | DOM environment for Vitest | Required for hook tests that need React rendering |

### Alternatives Considered
| Instead of | Could Use | Tradeoff |
|------------|-----------|----------|
| Zustand (plain set) | Zustand + immer middleware | Immer adds dependency; state is flat enough that spread works fine |
| setTimeout in actions | External timer service | Unnecessary complexity; setTimeout is testable with fake timers |
| Separate useGameState hook | Direct Zustand store | Zustand store IS the hook; no wrapper needed |

**Installation (new dev dependencies for testing):**
```bash
npm install -D vitest @testing-library/react @testing-library/jest-dom jsdom
```

## Architecture Patterns

### Recommended Project Structure
```
src/
  store/
    gameStore.ts          # Zustand store: state + actions
    gameStore.test.ts     # Pure store tests (no React rendering needed)
  utils/
    shuffle.ts            # Fisher-Yates shuffle, pure function
    shuffle.test.ts       # Shuffle tests
    createDeck.ts         # Deck generation from difficulty config
    createDeck.test.ts    # Deck creation tests
  types/
    game.ts               # Existing types (CardState, GamePhase, etc.)
```

### Pattern 1: Zustand Store with Typed Actions (v5 syntax)

**What:** Single store combining game state and actions, using Zustand v5's `create<T>()()` pattern.
**When to use:** This is the core pattern for the entire phase.

```typescript
// src/store/gameStore.ts
import { create } from 'zustand'
import type { CardState, GamePhase, DifficultyLevel } from '../types/game'

interface GameState {
  // State
  cards: CardState[]
  phase: GamePhase
  moves: number
  startTime: number | null    // Date.now() on first flip
  endTime: number | null      // Date.now() on victory
  difficulty: DifficultyLevel | null
  flippedIds: string[]        // tracks the 0-2 currently faceUp (non-matched) card IDs

  // Actions
  initGame: (difficulty: DifficultyLevel) => void
  flipCard: (cardId: string) => void
  resetGame: () => void
}

const initialState = {
  cards: [],
  phase: 'menu' as GamePhase,
  moves: 0,
  startTime: null,
  endTime: null,
  difficulty: null,
  flippedIds: [],
}

export const useGameStore = create<GameState>()((set, get) => ({
  ...initialState,

  initGame: (difficulty) => {
    // Build deck, shuffle, set phase to 'playing' (or 'dealing')
    // ...
    set({ /* new state */ })
  },

  flipCard: (cardId) => {
    const state = get()

    // Guard: only allow flips during 'playing' phase
    if (state.phase !== 'playing') return

    // Guard: card already faceUp or matched
    const card = state.cards.find(c => c.id === cardId)
    if (!card || card.status !== 'faceDown') return

    // Record startTime on very first flip of the game
    const startTime = state.startTime ?? Date.now()

    // Flip the card
    const updatedCards = state.cards.map(c =>
      c.id === cardId ? { ...c, status: 'faceUp' as const } : c
    )
    const newFlipped = [...state.flippedIds, cardId]

    if (newFlipped.length === 2) {
      // Two cards flipped -> enter checking phase, increment moves
      set({
        cards: updatedCards,
        flippedIds: newFlipped,
        phase: 'checking',
        moves: state.moves + 1,
        startTime,
      })
      // Trigger match check (see Pattern 2)
    } else {
      // First card flipped
      set({
        cards: updatedCards,
        flippedIds: newFlipped,
        startTime,
      })
    }
  },

  resetGame: () => set(initialState),
}))
```

### Pattern 2: Match Check with setTimeout

**What:** After two cards are flipped, compare their `castMemberId`. Match -> mark as `matched`; mismatch -> flip back after 800ms.
**When to use:** Called when `flippedIds.length === 2`.

```typescript
// Inside the flipCard action, after setting phase to 'checking':
const checkMatch = () => {
  const { cards, flippedIds } = get()
  const [id1, id2] = flippedIds
  const card1 = cards.find(c => c.id === id1)!
  const card2 = cards.find(c => c.id === id2)!

  if (card1.castMemberId === card2.castMemberId) {
    // Match!
    const updatedCards = cards.map(c =>
      c.id === id1 || c.id === id2
        ? { ...c, status: 'matched' as const }
        : c
    )
    const allMatched = updatedCards.every(c => c.status === 'matched')
    set({
      cards: updatedCards,
      flippedIds: [],
      phase: allMatched ? 'victory' : 'playing',
      endTime: allMatched ? Date.now() : null,
    })
  } else {
    // Mismatch -> flip back after 800ms
    setTimeout(() => {
      set(state => ({
        cards: state.cards.map(c =>
          c.id === id1 || c.id === id2
            ? { ...c, status: 'faceDown' as const }
            : c
        ),
        flippedIds: [],
        phase: 'playing',
      }))
    }, 800)
  }
}
```

### Pattern 3: Pure Deck Generation

**What:** Deterministic function that builds a shuffled deck from difficulty config.
**When to use:** Called by `initGame`.

```typescript
// src/utils/createDeck.ts
import type { CardState, DifficultyConfig } from '../types/game'

// castMembers: array of { id: string, imageUrl: string }
export function createDeck(
  config: DifficultyConfig,
  castMembers: { id: string; imageUrl: string }[],
  shuffleFn: <T>(arr: T[]) => T[] = fisherYatesShuffle,
): CardState[] {
  const selected = castMembers.slice(0, config.pairs)
  const pairs = selected.flatMap(member => [
    { id: `${member.id}-0`, castMemberId: member.id, status: 'faceDown' as const, imageUrl: member.imageUrl },
    { id: `${member.id}-1`, castMemberId: member.id, status: 'faceDown' as const, imageUrl: member.imageUrl },
  ])
  return shuffleFn(pairs)
}
```

### Pattern 4: Timer as Derived State

**What:** Elapsed time is NOT ticked in the store. It is derived from `startTime` and `Date.now()` (or `endTime` when in victory).
**When to use:** Timer display component will compute elapsed = `(endTime ?? Date.now()) - startTime`. A `useEffect` with `setInterval` in the UI component drives re-renders; the store only holds `startTime` and `endTime`.

This keeps the store pure and avoids storing `elapsedSeconds` that ticks every second (which would cause unnecessary store updates).

### Anti-Patterns to Avoid
- **Storing elapsed time in the store:** Causes a store update every second; derive it instead.
- **Using `useReducer` alongside Zustand:** Zustand IS the state manager; don't add a parallel system.
- **Mutating card arrays in place:** Always produce new arrays via `.map()`. Zustand uses referential equality.
- **Putting UI concerns in the store:** No animation states, no CSS classes. The store is pure game logic.

## Don't Hand-Roll

| Problem | Don't Build | Use Instead | Why |
|---------|-------------|-------------|-----|
| Array shuffling | Custom random logic | Fisher-Yates (implement once, 6 lines) | Only correct O(n) uniform shuffle; trivial to implement correctly |
| Fake timers in tests | Manual timer mocking | `vi.useFakeTimers()` / `vi.advanceTimersByTime()` | Vitest has first-class support; handles setTimeout, setInterval, Date.now |
| Store reset between tests | Manual cleanup | Zustand `__mocks__` pattern (see Testing section) | Official pattern; handles all edge cases |
| ID generation | UUID library | Template literal `${castMemberId}-${index}` | IDs are deterministic from cast member + position; no randomness needed |

**Key insight:** The game logic is simple enough that no external game-engine or state-machine library is needed. The existing `GamePhase` type already defines the state machine; Zustand actions enforce valid transitions.

## Common Pitfalls

### Pitfall 1: setTimeout Leaks in Tests
**What goes wrong:** Tests pass individually but fail in batch because `setTimeout` from one test fires during another.
**Why it happens:** Real timers are non-deterministic and leak across tests.
**How to avoid:** Use `vi.useFakeTimers()` in `beforeEach` and `vi.useRealTimers()` in `afterEach`. Advance time explicitly with `vi.advanceTimersByTime(800)`.
**Warning signs:** Flaky tests, tests that pass alone but fail together.

### Pitfall 2: Stale Closure in setTimeout Callback
**What goes wrong:** The `setTimeout` callback inside the mismatch handler captures stale `flippedIds` or `cards`.
**Why it happens:** JavaScript closures capture variables at creation time; if more state changes happen during the 800ms, the closure has old data.
**How to avoid:** Use Zustand's updater form: `set(state => ({ ... }))` inside the setTimeout callback, reading from the `state` parameter rather than closed-over variables. Also read `flippedIds` for the specific pair BEFORE the timeout and pass them as closure variables.
**Warning signs:** Cards that should flip back don't, or wrong cards flip back.

### Pitfall 3: Move Counter Incrementing on Every Click
**What goes wrong:** Moves count as 12 after 6 pair attempts instead of 6.
**Why it happens:** Incrementing on every `flipCard` call instead of only when the second card is flipped.
**How to avoid:** Only increment `moves` when `newFlipped.length === 2` (entering the checking phase).
**Warning signs:** Move count is double what it should be.

### Pitfall 4: Clicking the Same Card Twice
**What goes wrong:** Player clicks the same card twice and it counts as a pair attempt.
**Why it happens:** No guard against clicking an already-faceUp card.
**How to avoid:** Guard in `flipCard`: `if (card.status !== 'faceDown') return`.
**Warning signs:** Clicking one card twice triggers match check.

### Pitfall 5: Race Condition -- Rapid Clicks During Transition
**What goes wrong:** Player clicks a third card while the `checking` phase is active, corrupting `flippedIds`.
**Why it happens:** No phase guard on the `flipCard` action.
**How to avoid:** First line of `flipCard` must be `if (state.phase !== 'playing') return`. The `checking` phase acts as a lock.
**Warning signs:** Three cards face-up simultaneously, or array index errors.

### Pitfall 6: Zustand Store Not Resetting Between Tests
**What goes wrong:** Test B sees state left over from test A.
**Why it happens:** Zustand stores are module-level singletons.
**How to avoid:** Use the official `__mocks__/zustand.ts` pattern OR call `useGameStore.setState(initialState)` in `beforeEach`.
**Warning signs:** Tests pass individually, fail when run together.

## Code Examples

### Fisher-Yates Shuffle (verified, standard algorithm)
```typescript
// src/utils/shuffle.ts
export function fisherYatesShuffle<T>(array: T[]): T[] {
  const result = [...array]
  for (let i = result.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [result[i], result[j]] = [result[j], result[i]]
  }
  return result
}
```

### Testing the Store Without React (pure Zustand)
```typescript
// src/store/gameStore.test.ts
import { describe, it, expect, beforeEach, vi } from 'vitest'
import { useGameStore } from './gameStore'

// For pure store tests, no React rendering needed.
// Access store directly via getState() and setState().

beforeEach(() => {
  vi.useFakeTimers()
  useGameStore.getState().resetGame()
})

afterEach(() => {
  vi.useRealTimers()
})

describe('flipCard', () => {
  it('flips a faceDown card to faceUp', () => {
    useGameStore.getState().initGame('easy')
    const firstCard = useGameStore.getState().cards[0]

    useGameStore.getState().flipCard(firstCard.id)

    const updated = useGameStore.getState().cards.find(c => c.id === firstCard.id)
    expect(updated?.status).toBe('faceUp')
  })

  it('locks board after two cards flipped', () => {
    useGameStore.getState().initGame('easy')
    const [card1, card2] = useGameStore.getState().cards

    useGameStore.getState().flipCard(card1.id)
    useGameStore.getState().flipCard(card2.id)

    expect(useGameStore.getState().phase).toBe('checking')
  })

  it('ignores clicks during checking phase', () => {
    useGameStore.getState().initGame('easy')
    const [c1, c2, c3] = useGameStore.getState().cards

    useGameStore.getState().flipCard(c1.id)
    useGameStore.getState().flipCard(c2.id)
    useGameStore.getState().flipCard(c3.id) // should be ignored

    const thirdCard = useGameStore.getState().cards.find(c => c.id === c3.id)
    expect(thirdCard?.status).toBe('faceDown')
  })

  it('mismatched pair flips back after 800ms', () => {
    // Set up a board with known non-matching first two cards
    // ...
    useGameStore.getState().flipCard(card1.id)
    useGameStore.getState().flipCard(card2.id) // different castMemberId

    // Still checking
    expect(useGameStore.getState().phase).toBe('checking')

    // Advance timer
    vi.advanceTimersByTime(800)

    expect(useGameStore.getState().phase).toBe('playing')
    expect(useGameStore.getState().cards.find(c => c.id === card1.id)?.status).toBe('faceDown')
  })
})

describe('move counter', () => {
  it('increments once per pair attempt, not per click', () => {
    useGameStore.getState().initGame('easy')
    const [c1, c2] = useGameStore.getState().cards

    useGameStore.getState().flipCard(c1.id)
    expect(useGameStore.getState().moves).toBe(0) // not yet

    useGameStore.getState().flipCard(c2.id)
    expect(useGameStore.getState().moves).toBe(1) // now
  })
})

describe('timer', () => {
  it('starts on first card click', () => {
    vi.setSystemTime(new Date('2026-01-01T00:00:00Z'))
    useGameStore.getState().initGame('easy')

    expect(useGameStore.getState().startTime).toBeNull()

    useGameStore.getState().flipCard(useGameStore.getState().cards[0].id)

    expect(useGameStore.getState().startTime).toBe(Date.now())
  })
})
```

### Vitest Configuration
```typescript
// vitest.config.ts (or inline in vite.config.ts)
/// <reference types="vitest" />
import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'
import tailwindcss from '@tailwindcss/vite'

export default defineConfig({
  plugins: [react(), tailwindcss()],
  server: { port: 20000, strictPort: true },
  test: {
    globals: true,
    environment: 'jsdom',
    setupFiles: ['./src/test/setup.ts'],
  },
})
```

## State of the Art

| Old Approach | Current Approach | When Changed | Impact |
|--------------|------------------|--------------|--------|
| `create(fn)` (Zustand v4) | `create<T>()(fn)` (Zustand v5) | v5.0, 2024 | Extra `()` required for TypeScript type inference |
| `jest.useFakeTimers()` | `vi.useFakeTimers()` | Vitest adoption | Same API, different import |
| Manual localStorage | Zustand persist middleware | Project decision | Persist comes later (Phase 5); store is pure for now |
| useReducer + Context | Zustand store | Project decision | Store is testable via `getState()`/`setState()` without React rendering |

**Deprecated/outdated:**
- Zustand v4 `create(fn)` syntax without the extra `()` -- still works at runtime but loses TypeScript inference in v5.
- `@testing-library/react-hooks` package -- deprecated; `renderHook` is now in `@testing-library/react` directly.

## Open Questions

1. **Should `initGame` handle the dealing animation phase?**
   - What we know: `GamePhase` includes `dealing` for staggered card animation.
   - What's unclear: Whether Phase 2 should set phase to `dealing` then transition to `playing`, or if `dealing` is purely a UI concern for Phase 3.
   - Recommendation: Have `initGame` set phase to `playing` directly in Phase 2. Phase 3 can add `dealing` as an intermediate phase when the UI animation layer is implemented.

2. **Cast member data structure for deck creation**
   - What we know: `src/assets/index.ts` exports 9 images. `CardState.imageUrl` needs a resolved URL.
   - What's unclear: How to map the 9 asset imports to a structured `castMembers` array for `createDeck`.
   - Recommendation: Create a `CAST_MEMBERS` constant array in `src/data/castMembers.ts` that maps IDs to imported image URLs. This is consumed by `initGame`.

3. **Timer display precision**
   - What we know: `ScoreEntry.timeSeconds` stores seconds (number).
   - What's unclear: Whether in-game timer should show MM:SS or just seconds.
   - Recommendation: Store only `startTime` and `endTime` as timestamps. Let the UI format as needed. This is a Phase 3 concern.

## Sources

### Primary (HIGH confidence)
- Zustand official docs: [TypeScript guide](https://zustand.docs.pmnd.rs/guides/beginner-typescript) - v5 create pattern
- Zustand official docs: [Testing guide](https://github.com/pmndrs/zustand/blob/main/docs/guides/testing.md) - Vitest mock setup, store reset
- Zustand official docs: [Slices pattern](https://zustand.docs.pmnd.rs/guides/slices-pattern) - store organization
- Existing codebase: `src/types/game.ts` - CardState, GamePhase, DifficultyConfig types

### Secondary (MEDIUM confidence)
- Fisher-Yates shuffle: [Wikipedia](https://en.wikipedia.org/wiki/Fisher%E2%80%93Yates_shuffle), [freeCodeCamp](https://www.freecodecamp.org/news/how-to-shuffle-an-array-of-items-using-javascript-or-typescript/) - algorithm correctness
- Memory game patterns: [freeCodeCamp React tutorial](https://www.freecodecamp.org/news/how-to-build-a-memory-card-game-using-react/) - game loop structure

### Tertiary (LOW confidence)
- None. All findings verified with official sources or standard algorithms.

## Metadata

**Confidence breakdown:**
- Standard stack: HIGH - Zustand v5 already installed; Vitest pairs with Vite natively
- Architecture: HIGH - game state machine is well-defined by existing types; patterns are standard
- Pitfalls: HIGH - memory game pitfalls are well-documented across many implementations
- Testing: HIGH - Zustand official docs cover Vitest testing thoroughly

**Research date:** 2026-02-20
**Valid until:** 2026-03-20 (stable domain, no fast-moving dependencies)
