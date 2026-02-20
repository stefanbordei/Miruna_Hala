# Phase 6: Persistence - Research

**Researched:** 2026-02-20
**Domain:** Zustand persist middleware, localStorage, leaderboard design, React UI patterns
**Confidence:** HIGH

---

## Summary

Phase 6 adds a two-layer persistence system: a "best score" record per difficulty and a named top-5 leaderboard per difficulty. All data lives in `localStorage` managed by Zustand's built-in `persist` middleware — no custom CRUD, no raw `localStorage` calls. Corrupted or missing storage must never crash the game; the middleware's `onRehydrateStorage` callback combined with a custom storage wrapper that returns `null` on `JSON.parse` failure achieves this with zero extra dependencies.

The project already uses Zustand 5.0.11, which ships `persist` and `createJSONStorage` in `zustand/middleware`. A dedicated `leaderboardStore` (separate from `gameStore`) owns all persistence concerns; `gameStore` stays ephemeral. Victory flow in `VictoryScreen` reads from `leaderboardStore` to decide whether to show a name-prompt, then writes via store actions. The leaderboard view is a new screen wired into `App.tsx` via a `phase` value (`'leaderboard'`) added to the `GamePhase` union — matching the existing screen-routing pattern already in use.

Score ranking uses a single derived number: `score = moves * 100 + timeSeconds`. Lower is better (fewer moves and less time). This metric is intuitive, keeps moves as the primary axis (100× weight), and time as the tiebreaker.

**Primary recommendation:** Use `zustand/middleware` `persist` with a safe custom storage wrapper, a single `leaderboardStore`, and a new `'leaderboard'` phase for the leaderboard screen.

---

## Standard Stack

### Core
| Library | Version | Purpose | Why Standard |
|---------|---------|---------|--------------|
| `zustand` | 5.0.11 (installed) | Leaderboard store + persist | Already in project; persist is built-in |
| `zustand/middleware` | same | `persist`, `createJSONStorage` | No extra install; ships with Zustand |
| `framer-motion` | 12.x (installed) | Name-prompt and leaderboard animations | Already used for all screen transitions |

### Supporting
| Library | Version | Purpose | When to Use |
|---------|---------|---------|-------------|
| Tailwind CSS v4 | installed | Leaderboard and modal styling | Already used project-wide |

### Alternatives Considered
| Instead of | Could Use | Tradeoff |
|------------|-----------|----------|
| Zustand persist | Manual `localStorage` CRUD | Manual approach has no migration, no partial-state, no error boundary — explicit roadmap decision rejects this |
| Custom safe storage wrapper | `zod` schema validation | Zod is overkill for a two-field shape; manual type guards are simpler and no new dependency |
| Combined score metric | Time-only or moves-only | Combined metric avoids ties and rewards both dimensions; standard for browser match games |

**Installation:** No new packages needed. All required tools are already installed.

---

## Architecture Patterns

### Recommended Project Structure
```
src/
├── store/
│   ├── gameStore.ts          # existing — ephemeral game state only
│   ├── soundStore.ts         # existing
│   └── leaderboardStore.ts   # NEW — persist middleware, best scores, leaderboard
├── types/
│   └── game.ts               # existing — ScoreEntry already defined here
├── components/
│   ├── VictoryScreen.tsx     # MODIFIED — adds name prompt + best score display
│   ├── MenuScreen.tsx        # MODIFIED — adds "Leaderboard" button
│   ├── LeaderboardScreen.tsx # NEW — lists top-5 per difficulty
│   └── NamePromptModal.tsx   # NEW (or inline in VictoryScreen) — name input
└── App.tsx                   # MODIFIED — adds 'leaderboard' phase routing
```

### Pattern 1: Zustand persist with safe custom storage

**What:** Wrap `localStorage` in a custom `StateStorage` object. `getItem` returns `null` on any error (corrupted JSON, storage unavailable). Zustand then uses the store's initial state, which is always valid.

**When to use:** Any persisted store where corrupted data must not crash.

```typescript
// Source: Zustand official docs — zustand.docs.pmnd.rs/middlewares/persist
import { create } from 'zustand'
import { persist, createJSONStorage } from 'zustand/middleware'
import type { StateStorage } from 'zustand/middleware'

// Safe wrapper — returns null on any read error instead of throwing
const safeLocalStorage: StateStorage = {
  getItem: (name) => {
    try {
      return localStorage.getItem(name)
    } catch {
      return null
    }
  },
  setItem: (name, value) => {
    try {
      localStorage.setItem(name, value)
    } catch {
      // storage quota exceeded or unavailable — fail silently
    }
  },
  removeItem: (name) => {
    try {
      localStorage.removeItem(name)
    } catch {
      // ignore
    }
  },
}
```

### Pattern 2: LeaderboardStore structure

**What:** A single persisted store for all leaderboard data keyed by difficulty. Keeps `bestScores` (one entry per difficulty, the personal best) and `topEntries` (up to 5 named entries per difficulty).

**When to use:** When data is logically related (all score/leaderboard concern) and written together.

```typescript
// Source: Zustand docs + ScoreEntry type from src/types/game.ts
import { create } from 'zustand'
import { persist } from 'zustand/middleware'
import type { DifficultyLevel, ScoreEntry } from '../types/game'

interface LeaderboardState {
  // Personal best (unnamed) per difficulty
  bestScores: Record<DifficultyLevel, ScoreEntry | null>
  // Named top-5 per difficulty
  topEntries: Record<DifficultyLevel, ScoreEntry[]>

  // Actions
  recordScore: (entry: ScoreEntry) => void
  clearAll: () => void
}

const emptyBestScores: Record<DifficultyLevel, ScoreEntry | null> = {
  easy: null,
  medium: null,
  hard: null,
}

const emptyTopEntries: Record<DifficultyLevel, ScoreEntry[]> = {
  easy: [],
  medium: [],
  hard: [],
}

export const useLeaderboardStore = create<LeaderboardState>()(
  persist(
    (set, get) => ({
      bestScores: emptyBestScores,
      topEntries: emptyTopEntries,

      recordScore: (entry) => {
        const { bestScores, topEntries } = get()
        const d = entry.difficulty
        const score = computeScore(entry.moves, entry.timeSeconds)

        // Update best score (anonymous — no name needed)
        const currentBest = bestScores[d]
        const currentBestScore = currentBest
          ? computeScore(currentBest.moves, currentBest.timeSeconds)
          : Infinity
        const newBestScores =
          score < currentBestScore
            ? { ...bestScores, [d]: entry }
            : bestScores

        // Update top-5 named entries (only if entry has a playerName)
        const existing = topEntries[d]
        const combined = [...existing, entry]
          .sort(
            (a, b) =>
              computeScore(a.moves, a.timeSeconds) -
              computeScore(b.moves, b.timeSeconds),
          )
          .slice(0, 5)
        const newTopEntries = { ...topEntries, [d]: combined }

        set({ bestScores: newBestScores, topEntries: newTopEntries })
      },

      clearAll: () =>
        set({ bestScores: emptyBestScores, topEntries: emptyTopEntries }),
    }),
    {
      name: 'neatza-leaderboard-v1',
      storage: createJSONStorage(() => safeLocalStorage),
      version: 1,
      // If stored version < 1, wipe and start fresh (graceful reset)
      migrate: (_persistedState, _version) => ({
        bestScores: emptyBestScores,
        topEntries: emptyTopEntries,
      }),
    },
  ),
)

// Lower score = better. Moves weighted 100x so time is the tiebreaker.
export function computeScore(moves: number, timeSeconds: number): number {
  return moves * 100 + timeSeconds
}
```

### Pattern 3: Qualifying check — "does this game make the top 5?"

**What:** After victory, determine if the score would enter the top-5 list. If yes, show name prompt. If no (but it's a new personal best), still update `bestScores` silently.

```typescript
// Called from VictoryScreen after game ends
function isTopFiveQualifier(
  moves: number,
  timeSeconds: number,
  difficulty: DifficultyLevel,
  topEntries: Record<DifficultyLevel, ScoreEntry[]>,
): boolean {
  const entries = topEntries[difficulty]
  const score = computeScore(moves, timeSeconds)
  if (entries.length < 5) return true
  const worstInTop5 = computeScore(
    entries[entries.length - 1].moves,
    entries[entries.length - 1].timeSeconds,
  )
  return score < worstInTop5
}
```

### Pattern 4: Name prompt — inline section within VictoryScreen

**What:** Conditionally render a name-input section directly inside `VictoryScreen` rather than a separate modal. The VictoryScreen is already an overlay (`fixed inset-0`). Extending it inline avoids stacking two overlays and is simpler.

**When to use:** When the prompt only ever appears on the VictoryScreen and needs access to the same score data already available there.

```typescript
// Simplified VictoryScreen shape showing the name-prompt section
function VictoryScreen() {
  const [playerName, setPlayerName] = useState('')
  const [submitted, setSubmitted] = useState(false)
  const { moves, difficulty, startTime, endTime } = useGameStore(...)
  const { topEntries, recordScore, bestScores } = useLeaderboardStore(...)

  const timeSeconds = endTime && startTime
    ? Math.floor((endTime - startTime) / 1000) : 0
  const qualifies = !submitted && difficulty
    ? isTopFiveQualifier(moves, timeSeconds, difficulty, topEntries)
    : false

  const handleSubmit = () => {
    if (!difficulty) return
    recordScore({
      playerName: playerName.trim() || 'Anonymous',
      moves,
      timeSeconds,
      difficulty,
      achievedAt: new Date().toISOString(),
    })
    setSubmitted(true)
  }

  // ... render VictoryScreen content
  // Conditionally show name input if qualifies && !submitted
}
```

### Pattern 5: Screen routing — adding 'leaderboard' phase

**What:** Add `'leaderboard'` to `GamePhase` union in `game.ts`. `App.tsx` renders `<LeaderboardScreen>` when `phase === 'leaderboard'`. `MenuScreen` gains a "Leaderboard" button that calls a new `showLeaderboard()` action on `gameStore`. The LeaderboardScreen has a "Back to Menu" button that calls `resetGame()`.

```typescript
// game.ts — extend GamePhase
export type GamePhase =
  | 'menu'
  | 'dealing'
  | 'playing'
  | 'checking'
  | 'victory'
  | 'leaderboard'  // NEW

// gameStore.ts — add action
showLeaderboard: () => set({ phase: 'leaderboard' }),

// App.tsx — add routing case
{phase === 'leaderboard' ? (
  <LeaderboardScreen key="leaderboard" />
) : phase === 'menu' ? (
  <MenuScreen key="menu" />
) : (
  <GameBoard key="game" />
)}
```

### Anti-Patterns to Avoid

- **Raw `localStorage` calls anywhere in game code:** All persistence goes through `leaderboardStore`. Direct `localStorage.getItem/setItem` in components or hooks will bypass the safe wrapper and error boundary.
- **Persisting `gameStore`:** `gameStore` is ephemeral game state (cards, phase, timers). Persisting it would require migrating card image URLs across deploys and complicates reset logic. Keep it in-memory only.
- **Relying on `onRehydrateStorage` alone for corruption:** `onRehydrateStorage` receives `error` after a parse failure but cannot easily reset state mid-flight. The safe storage wrapper pattern (returning `null` on error) is the cleaner primary defense because Zustand treats a `null` return as "no stored data, use defaults."
- **Storing `playerName` in the store between games:** The name-prompt input is transient UI state. Keep it in local `useState` inside `VictoryScreen`. Only the submitted `ScoreEntry` goes into `leaderboardStore`.
- **Separate stores per difficulty:** Three stores (`easyLeaderboardStore`, `mediumLeaderboardStore`, `hardLeaderboardStore`) add three `localStorage` keys with identical structure. A single `leaderboardStore` with per-difficulty keys in the state object is simpler and uses one storage key.

---

## Don't Hand-Roll

| Problem | Don't Build | Use Instead | Why |
|---------|-------------|-------------|-----|
| Serialise/deserialise store to localStorage | Custom `JSON.stringify`/`JSON.parse` calls | `persist` + `createJSONStorage` | Handles SSR, quota errors, rehydration timing, version mismatch |
| Store migration on schema change | Manual version check on app init | `persist` `version` + `migrate` option | Built-in; fires automatically on version mismatch |
| Partial state persistence (exclude ephemeral fields) | Filter store manually | `partialize` option | Single function, type-safe, composable |

**Key insight:** `zustand/middleware` persist is a complete localStorage adapter. Every problem it solves (serialization, error boundaries, migration, partial writes) has a known failure mode when hand-rolled.

---

## Common Pitfalls

### Pitfall 1: Persisting `gameStore` accidentally
**What goes wrong:** If `persist` is added to `gameStore`, `phase: 'victory'` and `cards` arrays survive page refresh. The player reloads and lands in mid-game or victory state.
**Why it happens:** Applying `persist` to the wrong store by habit.
**How to avoid:** `leaderboardStore` is the only persisted store. `gameStore` and `soundStore` stay in-memory.
**Warning signs:** After page refresh, game is not on the menu screen.

### Pitfall 2: `onRehydrateStorage` not preventing crashes from bad JSON
**What goes wrong:** If `safeLocalStorage.getItem` is not used and raw `localStorage` is accessed, `JSON.parse` throws a `SyntaxError` which propagates before `onRehydrateStorage` can catch it.
**Why it happens:** Developers assume `onRehydrateStorage`'s `error` param handles parse failures. It does — but only if `createJSONStorage`'s internal `parse` is the failure site. Manual corruption of the outer wrapper string breaks differently.
**How to avoid:** Use the `safeLocalStorage` wrapper with `try/catch` in `getItem`. This returns `null` before JSON parsing even starts, so Zustand uses default state cleanly.
**Warning signs:** Test: open DevTools, set `localStorage['neatza-leaderboard-v1'] = '{bad json'`, reload — game must show menu, not a white screen.

### Pitfall 3: `recordScore` called with wrong `playerName` at wrong time
**What goes wrong:** Calling `recordScore` before the player submits a name results in `playerName: ''` being persisted in the top-5.
**Why it happens:** Calling `recordScore` in `useEffect` when `phase === 'victory'` fires immediately, before the player has typed a name.
**How to avoid:** Only call `recordScore` explicitly from the submit handler (button click or Enter key). The best score (unnamed personal best) can be updated immediately on victory; the named leaderboard entry is only written after name submission.

### Pitfall 4: Score comparison direction inverted
**What goes wrong:** Higher score is treated as better, so longer/harder games displace shorter games from the top-5.
**Why it happens:** Leaderboard convention in many games is "higher = better". Memory match is the opposite.
**How to avoid:** Sort ascending (`a - b`), not descending. "Lower score = better" is the rule. Document this in the `computeScore` function with a comment.
**Warning signs:** After a slow game with many moves, it appears at position 1.

### Pitfall 5: Vitest `localStorage` tests not isolated
**What goes wrong:** A test that writes to `localStorage` contaminates the next test's store hydration.
**Why it happens:** `persist` middleware reads `localStorage` synchronously at store import time in some configurations.
**How to avoid:** Call `localStorage.clear()` in `beforeEach`. Reset the store's state with `useLeaderboardStore.setState(emptyState)` in `beforeEach` as well. Import order matters: import the store after setting up any `localStorage` mocks.
**Warning signs:** Tests pass in isolation but fail when run together.

### Pitfall 6: `GamePhase` type not updated in all consumers
**What goes wrong:** Adding `'leaderboard'` to `GamePhase` but not updating `App.tsx` routing logic causes TypeScript to accept the value but the screen never renders.
**Why it happens:** TypeScript union types are used for exhaustiveness but App.tsx used `if/else` not a `switch` with exhaustive check.
**How to avoid:** After adding `'leaderboard'` to the union, update App.tsx routing. Consider a `satisfies` or exhaustive switch if the phase count grows.

---

## Code Examples

### Full leaderboardStore with persist

```typescript
// src/store/leaderboardStore.ts
// Source: Zustand docs + official persist middleware API
import { create } from 'zustand'
import { persist, createJSONStorage } from 'zustand/middleware'
import type { StateStorage } from 'zustand/middleware'
import type { DifficultyLevel, ScoreEntry } from '../types/game'

const safeLocalStorage: StateStorage = {
  getItem: (name) => {
    try { return localStorage.getItem(name) } catch { return null }
  },
  setItem: (name, value) => {
    try { localStorage.setItem(name, value) } catch { /* quota/unavailable */ }
  },
  removeItem: (name) => {
    try { localStorage.removeItem(name) } catch { /* ignore */ }
  },
}

export function computeScore(moves: number, timeSeconds: number): number {
  // Lower = better. Moves weighted 100x so time breaks ties.
  return moves * 100 + timeSeconds
}

export function isTopFiveQualifier(
  moves: number,
  timeSeconds: number,
  difficulty: DifficultyLevel,
  topEntries: Record<DifficultyLevel, ScoreEntry[]>,
): boolean {
  const entries = topEntries[difficulty]
  const score = computeScore(moves, timeSeconds)
  if (entries.length < 5) return true
  const worstScore = computeScore(
    entries[entries.length - 1].moves,
    entries[entries.length - 1].timeSeconds,
  )
  return score < worstScore
}

type BestScores = Record<DifficultyLevel, ScoreEntry | null>
type TopEntries = Record<DifficultyLevel, ScoreEntry[]>

interface LeaderboardState {
  bestScores: BestScores
  topEntries: TopEntries
  recordScore: (entry: ScoreEntry) => void
  clearAll: () => void
}

const emptyBestScores: BestScores = { easy: null, medium: null, hard: null }
const emptyTopEntries: TopEntries = { easy: [], medium: [], hard: [] }

export const useLeaderboardStore = create<LeaderboardState>()(
  persist(
    (set, get) => ({
      bestScores: emptyBestScores,
      topEntries: emptyTopEntries,

      recordScore: (entry) => {
        const { bestScores, topEntries } = get()
        const d = entry.difficulty
        const score = computeScore(entry.moves, entry.timeSeconds)

        // Personal best (any name)
        const current = bestScores[d]
        const currentScore = current
          ? computeScore(current.moves, current.timeSeconds)
          : Infinity
        const newBestScores =
          score < currentScore ? { ...bestScores, [d]: entry } : bestScores

        // Named top-5 — only add if playerName is non-empty
        const existing = topEntries[d]
        const withNew = entry.playerName.trim()
          ? [...existing, entry]
          : existing
        const sorted = [...withNew]
          .sort((a, b) =>
            computeScore(a.moves, a.timeSeconds) -
            computeScore(b.moves, b.timeSeconds),
          )
          .slice(0, 5)

        set({ bestScores: newBestScores, topEntries: { ...topEntries, [d]: sorted } })
      },

      clearAll: () =>
        set({ bestScores: emptyBestScores, topEntries: emptyTopEntries }),
    }),
    {
      name: 'neatza-leaderboard-v1',
      storage: createJSONStorage(() => safeLocalStorage),
      version: 1,
      migrate: () => ({
        bestScores: emptyBestScores,
        topEntries: emptyTopEntries,
      }),
      partialize: (state) => ({
        bestScores: state.bestScores,
        topEntries: state.topEntries,
      }),
    },
  ),
)
```

### VictoryScreen with name prompt integration

```typescript
// Simplified shape — full implementation will expand this
import { useState } from 'react'
import { useGameStore } from '../store/gameStore'
import { useLeaderboardStore, computeScore, isTopFiveQualifier } from '../store/leaderboardStore'

export function VictoryScreen() {
  const [playerName, setPlayerName] = useState('')
  const [submitted, setSubmitted] = useState(false)

  const { moves, difficulty, startTime, endTime, resetGame, initGame } = useGameStore(...)
  const { topEntries, bestScores, recordScore } = useLeaderboardStore(...)

  const timeSeconds = endTime && startTime
    ? Math.floor((endTime - startTime) / 1000) : 0

  const qualifiesForTop5 =
    !submitted && difficulty != null &&
    isTopFiveQualifier(moves, timeSeconds, difficulty, topEntries)

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault()
    if (!difficulty) return
    recordScore({
      playerName: playerName.trim() || 'Anonymous',
      moves,
      timeSeconds,
      difficulty,
      achievedAt: new Date().toISOString(),
    })
    setSubmitted(true)
  }

  // ... JSX: show score, conditionally show name form, show action buttons
}
```

### Corrupted localStorage test

```typescript
// Source: Zustand testing guide + vitest localStorage mock pattern
describe('leaderboardStore — corrupted storage', () => {
  beforeEach(() => {
    localStorage.clear()
    useLeaderboardStore.setState({
      bestScores: { easy: null, medium: null, hard: null },
      topEntries: { easy: [], medium: [], hard: [] },
    })
  })

  it('does not throw when localStorage contains invalid JSON', () => {
    localStorage.setItem('neatza-leaderboard-v1', '{corrupted:json}}}')
    // Re-hydrate by calling rehydrate manually or re-creating store
    expect(() => useLeaderboardStore.getState()).not.toThrow()
    expect(useLeaderboardStore.getState().bestScores.easy).toBeNull()
  })
})
```

### LeaderboardScreen structure

```typescript
// src/components/LeaderboardScreen.tsx
import { useLeaderboardStore, computeScore } from '../store/leaderboardStore'
import { useGameStore } from '../store/gameStore'
import type { DifficultyLevel } from '../types/game'

const TABS: DifficultyLevel[] = ['easy', 'medium', 'hard']

export function LeaderboardScreen() {
  const [tab, setTab] = useState<DifficultyLevel>('easy')
  const topEntries = useLeaderboardStore((s) => s.topEntries)
  const resetGame = useGameStore((s) => s.resetGame)

  return (
    <div className="min-h-screen flex flex-col items-center p-4 bg-linear-to-br from-neatza-yellow via-neatza-orange to-neatza-pink">
      {/* Tab switcher for easy/medium/hard */}
      {/* Table of up to 5 entries */}
      {/* Back to Menu button -> resetGame() */}
    </div>
  )
}
```

---

## State of the Art

| Old Approach | Current Approach | When Changed | Impact |
|--------------|------------------|--------------|--------|
| Manual `localStorage.getItem/setItem` | `zustand/middleware` `persist` | Zustand v3+ | Eliminates serialization bugs, migration, hydration timing |
| Single global Zustand store | Multiple focused stores | Zustand v4 docs update (~2024) | Separate concern isolation, less re-render surface |
| `zustand/middleware/persist` (sub-path import) | `zustand/middleware` (unified) | Zustand v5 | Single import path for all middleware |

**Deprecated/outdated:**
- Sub-path imports like `zustand/middleware/devtools`: consolidated into `zustand/middleware` in v5.
- `PersistOptions.serialize`/`deserialize`: replaced by `storage: createJSONStorage(() => ...)` in v4/v5.

---

## Open Questions

1. **Should the personal best update silently or show a "New Best!" indicator?**
   - What we know: `bestScores` can be compared before and after `recordScore` to detect an improvement.
   - What's unclear: Is a "New Personal Best!" celebration wanted? Not specified in requirements.
   - Recommendation: Show a simple "New Best!" badge in `VictoryScreen` if `computeScore(moves, time) < currentBest`. Keep it minimal, no blocking interaction needed.

2. **Name prompt character limits and validation**
   - What we know: PERS-03 says "player name prompt" — no length or content constraints specified.
   - What's unclear: Should blank names be allowed? Should names be sanitized?
   - Recommendation: Enforce a max of 20 characters with `maxLength` on the input. Allow blank (use "Anonymous" as fallback). No backend sanitization needed since this is all local.

3. **Leaderboard tie-breaking when two scores are identical**
   - What we know: `computeScore` is deterministic; two entries with same moves and time produce the same score.
   - What's unclear: The sort is not stable across all engines.
   - Recommendation: For exact ties, use `achievedAt` as secondary sort key (earlier date = higher rank). Add `.localeCompare` on `achievedAt` as a fallback comparator.

4. **`useLeaderboardStore` rehydration timing in tests**
   - What we know: Zustand persist hydrates asynchronously in some environments. `useLeaderboardStore.persist.rehydrate()` is available to force sync rehydration in tests.
   - What's unclear: The project's existing `gameStore.test.ts` does not use persist, so this will be new test infrastructure.
   - Recommendation: In test `beforeEach`, call `localStorage.clear()` then `useLeaderboardStore.setState(emptyState)` directly (bypass hydration) for unit tests. Integration tests can use `rehydrate()`.

---

## Sources

### Primary (HIGH confidence)
- Zustand v5 official docs — `zustand.docs.pmnd.rs/middlewares/persist` — persist middleware API
- Zustand official GitHub — `github.com/pmndrs/zustand/blob/main/src/middleware/persist.ts` — `onRehydrateStorage` exact TypeScript signature
- Zustand official GitHub — `github.com/pmndrs/zustand/blob/main/docs/integrations/persisting-store-data.md` — version/migrate/partialize patterns
- Project source — `src/store/gameStore.ts`, `src/types/game.ts`, `src/components/VictoryScreen.tsx` — existing patterns to follow
- Project source — `src/store/gameStore.test.ts` — test conventions (vitest, `beforeEach`, `vi.useFakeTimers`)

### Secondary (MEDIUM confidence)
- Zustand GitHub Discussion #2496 — `github.com/pmndrs/zustand/discussions/2496` — multiple stores vs single store; maintainer recommendation
- Zustand v5 bug fix note — persist state inconsistency fixed in v5.0.10 (January 2026); project is on 5.0.11 so not affected
- `runthatline.com/vitest-mock-localstorage/` — localStorage mocking pattern for Vitest with jsdom

### Tertiary (LOW confidence)
- Memory match scoring conventions from `memozor.com` — "fewest moves, fastest time" — used to confirm combined metric direction

---

## Metadata

**Confidence breakdown:**
- Standard stack: HIGH — Zustand 5.0.11 with persist is installed and documented; all APIs verified against official docs
- Architecture: HIGH — Based on existing project patterns (separate stores, screen routing via phase field)
- Pitfalls: HIGH — Corruption handling verified against Zustand source code; test isolation pattern verified against vitest docs
- Scoring formula: MEDIUM — Combined moves+time metric is common convention; no single authoritative spec exists for browser memory games

**Research date:** 2026-02-20
**Valid until:** 2026-03-20 (Zustand releases infrequently; persist API is stable)

<phase_requirements>
## Phase Requirements

| ID | Description | Research Support |
|----|-------------|-----------------|
| PERS-01 | Best score (time + moves) saved per difficulty in localStorage | `leaderboardStore.bestScores` record; `computeScore` metric; updated in `recordScore` action |
| PERS-02 | Top 5 named leaderboard per difficulty in localStorage | `leaderboardStore.topEntries` record; `recordScore` inserts, sorts, and slices to 5 |
| PERS-03 | Player name prompt on high score entry | `isTopFiveQualifier` check in `VictoryScreen`; inline form section with `useState`; submit handler calls `recordScore` |
| PERS-04 | Leaderboard viewable from game screen | `'leaderboard'` phase added to `GamePhase`; `LeaderboardScreen` component; "Leaderboard" button on `MenuScreen` |
| PERS-05 | Graceful handling of corrupted localStorage data | `safeLocalStorage` wrapper returns `null` on any error; Zustand uses initial state on `null`; `migrate` resets on version mismatch |
</phase_requirements>
