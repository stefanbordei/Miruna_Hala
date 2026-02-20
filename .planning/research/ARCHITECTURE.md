# Architecture Research

**Domain:** Browser-based React memory card game
**Researched:** 2026-02-20
**Confidence:** HIGH (core patterns), MEDIUM (sound/animation specifics)

## Standard Architecture

### System Overview

```
┌─────────────────────────────────────────────────────────────────┐
│                        UI Layer (React)                          │
├─────────────────────────────────────────────────────────────────┤
│  ┌──────────┐  ┌──────────┐  ┌────────────┐  ┌─────────────┐   │
│  │  Screen  │  │  Screen  │  │   Screen   │  │   Screen    │   │
│  │  Menu/   │  │   Game   │  │ GameOver/  │  │ Leaderboard │   │
│  │  Diff.   │  │  Board   │  │   Win      │  │             │   │
│  └────┬─────┘  └────┬─────┘  └─────┬──────┘  └──────┬──────┘   │
│       │             │              │                 │           │
├───────┴─────────────┴──────────────┴─────────────────┴──────────┤
│                   Shared Components                              │
│  ┌────────┐  ┌────────┐  ┌────────────┐  ┌──────────────────┐   │
│  │  Card  │  │ Timer  │  │ ScoreBoard │  │ DifficultyPicker │   │
│  └────────┘  └────────┘  └────────────┘  └──────────────────┘   │
├─────────────────────────────────────────────────────────────────┤
│                     Logic Layer (Custom Hooks)                   │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────────────┐   │
│  │  useGameState│  │  useSound    │  │   useLeaderboard     │   │
│  │  (reducer)   │  │  (howler)    │  │   (localStorage)     │   │
│  └──────────────┘  └──────────────┘  └──────────────────────┘   │
├─────────────────────────────────────────────────────────────────┤
│                     Persistence Layer                            │
│  ┌───────────────────────────────────────────────────────────┐   │
│  │                    localStorage                            │   │
│  │    leaderboard[]    |    settings    |    bestScores       │   │
│  └───────────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────────┘
```

### Component Responsibilities

| Component | Responsibility | Communicates With |
|-----------|----------------|-------------------|
| `App` | Route/screen switching; provides game context | All screens |
| `MenuScreen` | Difficulty selection, game start trigger | App (via callback) |
| `GameBoard` | Renders card grid; delegates logic to hook | `Card`, `useGameState`, `Timer`, `ScoreBoard` |
| `Card` | Single card rendering with flip animation; fires onClick | `GameBoard` (callback up) |
| `Timer` | Countdown/elapsed display; fires onExpire | `GameBoard` |
| `ScoreBoard` | Displays moves count, matches remaining | `GameBoard` (props down) |
| `DifficultyPicker` | 3-level selector (Easy/Medium/Hard); controls grid size | `MenuScreen` or `GameBoard` |
| `GameOverScreen` / `WinScreen` | End state UI; shows score, triggers restart or leaderboard save | App, `useLeaderboard` |
| `LeaderboardScreen` | Renders sorted entries from localStorage | `useLeaderboard` |
| `useGameState` | All game logic: shuffle, flip, match, win detection | `GameBoard` |
| `useSound` | Plays flip/match/win/fail SFX via `use-sound` + Howler | Any component needing audio |
| `useLeaderboard` | Read/write leaderboard array to localStorage | `WinScreen`, `LeaderboardScreen` |

## Recommended Project Structure

```
src/
├── components/
│   ├── Card/
│   │   ├── Card.tsx           # Card face + back + flip animation
│   │   └── Card.test.tsx
│   ├── GameBoard/
│   │   ├── GameBoard.tsx      # Grid layout, delegates to useGameState
│   │   └── GameBoard.test.tsx
│   ├── Timer/
│   │   └── Timer.tsx
│   ├── ScoreBoard/
│   │   └── ScoreBoard.tsx
│   ├── DifficultyPicker/
│   │   └── DifficultyPicker.tsx
│   └── Leaderboard/
│       └── Leaderboard.tsx
├── screens/
│   ├── MenuScreen.tsx          # Start screen with difficulty
│   ├── GameScreen.tsx          # Active game wrapper
│   ├── WinScreen.tsx           # Victory + score submission
│   └── LeaderboardScreen.tsx
├── hooks/
│   ├── useGameState.ts         # Core game reducer + actions
│   ├── useSound.ts             # SFX abstraction over use-sound
│   └── useLeaderboard.ts       # localStorage CRUD
├── data/
│   └── cards.ts                # 9 card definitions (id, image path, label)
├── assets/
│   ├── images/                 # 9 card face images + card back
│   └── sounds/                 # flip.mp3, match.mp3, win.mp3, fail.mp3
├── types/
│   └── game.ts                 # CardState, GamePhase, DifficultyLevel, ScoreEntry
├── utils/
│   └── shuffle.ts              # Fisher-Yates shuffle
└── App.tsx                     # Screen router
```

### Structure Rationale

- **components/ vs screens/:** Components are reusable atoms/molecules; screens are full-page compositions. Keeps "what" (components) separate from "where" (screens).
- **hooks/:** All stateful game logic lives here, not in components. Components become pure rendering with event callbacks. This is the most important architectural choice — it makes Playwright testing of game logic possible without a browser.
- **data/cards.ts:** Card definitions are static data, not component state. Centralizing them means difficulty levels can slice the same array by count.
- **types/game.ts:** Shared TypeScript interfaces prevent prop-drilling type mismatches across all layers.

## Architectural Patterns

### Pattern 1: Centralized Game State via useReducer

**What:** All mutable game state lives in a single `useGameState` hook backed by `useReducer`. Components receive state slices and dispatch actions — they own no game logic.

**When to use:** Any time 3+ state variables must change atomically (flip a card, check for match, increment moves counter — all one action dispatch).

**Trade-offs:** Slight boilerplate; eliminates impossible states (e.g., 3 cards flipped simultaneously).

**Example:**
```typescript
// types/game.ts
type GamePhase = 'idle' | 'playing' | 'checking' | 'won' | 'lost';

interface CardState {
  id: string;          // unique instance id (card def id + '-0' or '-1')
  defId: string;       // matches the pair partner
  image: string;
  isFlipped: boolean;
  isMatched: boolean;
}

interface GameState {
  phase: GamePhase;
  cards: CardState[];
  flippedIds: string[];   // max 2 at a time
  moves: number;
  matchedCount: number;
  elapsedSeconds: number;
}

// hooks/useGameState.ts
type Action =
  | { type: 'START_GAME'; difficulty: DifficultyLevel }
  | { type: 'FLIP_CARD'; id: string }
  | { type: 'CHECK_MATCH' }
  | { type: 'RESET_FLIP' }
  | { type: 'TICK' };

function gameReducer(state: GameState, action: Action): GameState { ... }
```

### Pattern 2: 3D Card Flip via Framer Motion

**What:** Each `Card` component renders two `motion.div` faces (front/back) nested inside a container with `style={{ perspective: 1000 }}`. The outer wrapper animates `rotateY`; each face uses `backfaceVisibility: "hidden"`. The back face is pre-rotated 180°.

**When to use:** Always — CSS-only approach requires careful z-index management; Framer Motion handles the spring physics and React state sync cleanly.

**Trade-offs:** ~50kb Framer Motion bundle addition. Worth it given Framer Motion is already chosen for the project.

**Example:**
```typescript
// components/Card/Card.tsx
import { motion } from 'framer-motion';

export function Card({ isFlipped, isMatched, image, onClick }: CardProps) {
  return (
    <div style={{ perspective: 1000 }} onClick={onClick}>
      <motion.div
        style={{ transformStyle: 'preserve-3d', position: 'relative' }}
        animate={{ rotateY: isFlipped || isMatched ? 180 : 0 }}
        transition={{ type: 'spring', stiffness: 300, damping: 40 }}
      >
        {/* Back face (card back image) */}
        <div style={{ backfaceVisibility: 'hidden', position: 'absolute', inset: 0 }}>
          <img src="/images/card-back.png" alt="card back" />
        </div>
        {/* Front face */}
        <div style={{ backfaceVisibility: 'hidden', transform: 'rotateY(180deg)' }}>
          <img src={image} alt="card face" />
        </div>
      </motion.div>
    </div>
  );
}
```

### Pattern 3: Sound as a Side Effect Hook

**What:** Sound effects are triggered in `useEffect` blocks that react to game state changes, not in event handlers. This keeps the Card component unaware of audio.

**When to use:** Always — avoids threading audio calls through every callback chain. The `GameBoard` (or `useGameState` hook) watches state and fires sounds.

**Trade-offs:** Slightly indirect causality; greatly reduces coupling.

**Example:**
```typescript
// hooks/useSound.ts — thin wrapper over use-sound
import useSound from 'use-sound';
import flipSfx from '../assets/sounds/flip.mp3';
import matchSfx from '../assets/sounds/match.mp3';

export function useGameSounds() {
  const [playFlip] = useSound(flipSfx, { volume: 0.5 });
  const [playMatch] = useSound(matchSfx, { volume: 0.7 });
  return { playFlip, playMatch };
}

// In GameBoard or useGameState effect:
useEffect(() => {
  if (gameState.phase === 'checking') {
    const isMatch = /* check */;
    isMatch ? playMatch() : playFlip();
  }
}, [gameState.phase]);
```

### Pattern 4: Difficulty as Grid Size Multiplier

**What:** Difficulty level maps to a card count. The same 9 card images are sliced and doubled for pairs. Easy = 8 cards (4 pairs), Medium = 16 cards (8 pairs), Hard = 18 cards (9 pairs).

**When to use:** Always — avoids separate "levels" with hardcoded card sets.

**Example:**
```typescript
// data/cards.ts
const DIFFICULTY_CONFIG = {
  easy:   { pairs: 4,  cols: 4 },
  medium: { pairs: 8,  cols: 4 },
  hard:   { pairs: 9,  cols: 6 },
} as const;
```

## Data Flow

### Card Flip Flow

```
User clicks Card
    ↓
Card.onClick fires (Card has no state)
    ↓
GameBoard receives onClick → dispatches FLIP_CARD action
    ↓
useReducer (gameReducer) updates: card.isFlipped = true, flippedIds.push(id)
    ↓
If flippedIds.length === 2 → phase transitions to 'checking'
    ↓
useEffect in GameBoard detects phase === 'checking'
    → dispatches CHECK_MATCH after 600ms delay
    → fires playFlip() or playMatch() sound
    ↓
CHECK_MATCH: if defIds match → isMatched = true, matchedCount++
             else → RESET_FLIP after 800ms (cards flip back)
    ↓
If matchedCount === totalPairs → phase = 'won'
    ↓
WinScreen appears → useLeaderboard.saveScore(entry)
```

### State Management

```
[useGameState — useReducer]
    ↓ (state slice via props)
GameBoard → Card[]
         → Timer
         → ScoreBoard
    ↑ (dispatch via callbacks)
Card (onClick)
Timer (onTick, onExpire)
```

### Leaderboard Flow

```
WinScreen
    ↓ calls useLeaderboard.saveScore({ name, moves, time, difficulty })
useLeaderboard
    ↓ reads existing array from localStorage
    ↓ appends + sorts (fewer moves = better)
    ↓ trims to top 10
    ↓ writes back to localStorage
LeaderboardScreen
    ↓ calls useLeaderboard.getScores()
    ↓ renders sorted list
```

### Key Data Flows Summary

1. **Game initialization:** `MenuScreen` → difficulty selection → `App` state → `GameBoard` mounts with `useGameState(difficulty)` which shuffles cards.
2. **Card interaction:** User click → `Card` → `GameBoard` callback → `useGameState` dispatch → reducer produces new state → React re-renders.
3. **Sound triggers:** `useEffect` watching `gameState.phase` → calls `useGameSounds()` methods — never in raw event handlers.
4. **Persistence:** Only `useLeaderboard` reads/writes localStorage. No other hook or component touches it directly.
5. **Animation:** Framer Motion reads `isFlipped`/`isMatched` booleans from props. Card component is fully controlled — animation state derives from game state, not internal component state.

## Scaling Considerations

| Scale | Architecture Adjustments |
|-------|--------------------------|
| Single-player local | Current architecture is correct. localStorage is sufficient. No backend needed. |
| Multi-player same device | Add player profiles in localStorage. Extend leaderboard with player name field (already in plan). |
| Online leaderboard | Replace `useLeaderboard` implementation with API calls (Supabase/Firebase). Hook interface stays identical — only internals change. |

### Scaling Priorities

1. **First bottleneck:** Re-renders during card flip cascade. Fix with `React.memo` on `Card` and `useCallback` on flip handler passed down from `GameBoard`.
2. **Second bottleneck:** Sound file loading on first interaction. Fix with `preload: 'auto'` option in `use-sound` config.

## Anti-Patterns

### Anti-Pattern 1: Game Logic Inside Card Component

**What people do:** Put match-checking logic (`useState`, `useEffect`) inside the `Card` component itself.

**Why it's wrong:** Makes Card stateful — it becomes impossible to reset game state, test matching logic, or animate from outside. Two Card components can't coordinate their own matching.

**Do this instead:** Card is a pure presentational component. It receives `isFlipped`, `isMatched`, and `onClick`. All logic lives in `useGameState`.

### Anti-Pattern 2: Allowing 3rd Card Flip Before Match Check Completes

**What people do:** No guard in the flip handler, so users can click a third card while two are showing.

**Why it's wrong:** Corrupts `flippedIds` array; produces impossible states where 3 cards appear face-up.

**Do this instead:** In `gameReducer`, guard `FLIP_CARD` action: if `phase === 'checking'` or `flippedIds.length >= 2`, return state unchanged (no-op). The `phase` field is the single source of truth for what interactions are legal.

```typescript
case 'FLIP_CARD': {
  if (state.phase !== 'playing') return state;       // block during check
  if (state.flippedIds.length >= 2) return state;    // block 3rd flip
  if (state.flippedIds.includes(action.id)) return state; // block same card
  ...
}
```

### Anti-Pattern 3: Direct localStorage Reads in Multiple Components

**What people do:** Call `localStorage.getItem('leaderboard')` inside `LeaderboardScreen`, `WinScreen`, and `GameBoard`.

**Why it's wrong:** Scattered reads mean inconsistent parsing, key-name drift, and no single place to update the schema.

**Do this instead:** All localStorage access goes through `useLeaderboard`. It is the only module that knows the key name or data shape. Every consumer calls the hook.

### Anti-Pattern 4: Hardcoding Timeout Delays as Magic Numbers

**What people do:** `setTimeout(() => dispatch({ type: 'RESET_FLIP' }), 800)` scattered through components.

**Why it's wrong:** Playwright tests time out waiting for arbitrary delays; delays are invisible in component logic.

**Do this instead:** Export delay constants from a config file:
```typescript
// utils/gameConfig.ts
export const FLIP_PEEK_MS = 800;   // how long non-matching cards stay visible
export const CHECK_DELAY_MS = 200; // pause before evaluating match
```

## Integration Points

### External Services

| Service | Integration Pattern | Notes |
|---------|---------------------|-------|
| None (v1) | All local | localStorage is the only persistence |

### Internal Boundaries

| Boundary | Communication | Notes |
|----------|---------------|-------|
| `GameBoard` ↔ `Card` | Props down, callbacks up | Card never touches game state directly |
| `GameBoard` ↔ `useGameState` | Hook return value (state + dispatch) | All game mutations go through dispatch |
| `WinScreen` ↔ `useLeaderboard` | Hook return value (saveScore) | Only write path to localStorage |
| `LeaderboardScreen` ↔ `useLeaderboard` | Hook return value (getScores) | Only read path from localStorage |
| `GameBoard` ↔ `useGameSounds` | Hook return value (playX functions) | Sounds triggered by state effects, not event handlers |

## Suggested Build Order

Build in this order — each step has no unmet dependencies:

1. **Types and data** (`types/game.ts`, `data/cards.ts`, `utils/shuffle.ts`) — zero dependencies, establishes contracts.
2. **`useGameState` hook** — pure logic, testable in isolation with Jest before any UI exists.
3. **`Card` component** — pure presentational, no hook dependencies. Write Playwright visual test.
4. **`GameBoard` component** — wires `useGameState` to `Card[]`. Core loop is playable here.
5. **`DifficultyPicker` + `MenuScreen`** — selects difficulty, passes to `GameBoard` via `App`.
6. **`Timer` + `ScoreBoard`** — observational UI; wires to `GameBoard` props.
7. **`useLeaderboard` + `LeaderboardScreen`** — localStorage persistence. Independent of game logic.
8. **`WinScreen` / `GameOverScreen`** — depends on game phase detection + `useLeaderboard.saveScore`.
9. **`useGameSounds`** — add as enhancement; game is fully playable without it.
10. **Framer Motion polish** — upgrade Card flip to 3D spring, add `AnimatePresence` for screen transitions.

## Sources

- [FreeCodeCamp: How to Build a Memory Card Game Using React](https://www.freecodecamp.org/news/how-to-build-a-memory-card-game-using-react/) — Component structure, state variables pattern (HIGH confidence — detailed tutorial)
- [Code Boost: React Memory Game](https://code-boost.com/react-memory-game/) — Build order, GameBoard/Card split, data flow (HIGH confidence — code walkthrough)
- [Mihail Gaberov: React Memory Card Game](https://www.mihailgaberov.com/how-to-build-a-memory-card-game-using-react) — useLocalStorage pattern, custom hooks architecture (HIGH confidence)
- [GitHub: doragrishaeva/react-memory-game](https://github.com/doragrishaeva/react-memory-game) — React + Vite + Tailwind + difficulty levels reference (MEDIUM confidence — inspected via GitHub)
- [Josh W. Comeau: use-sound React Hook](https://www.joshwcomeau.com/react/announcing-use-sound-react-hook/) — Sound effects hook pattern for React games (HIGH confidence — official library author)
- [Flip Card Framer Motion CodeSandbox](https://codesandbox.io/s/flip-card-framer-motion-or7kv) — 3D flip animation implementation (MEDIUM confidence — community example)
- [Syncfusion: Framer Motion Guide](https://www.syncfusion.com/blogs/post/react-animations-framer-motion-guide) — backfaceVisibility, preserve-3d pattern confirmation (MEDIUM confidence)
- [Gamedev.js: Using localStorage for high scores](https://gamedevjs.com/articles/using-local-storage-for-high-scores-and-game-progress/) — localStorage pattern for game persistence (MEDIUM confidence)

---
*Architecture research for: Browser-based React memory card game (Super Neatza Memory Match)*
*Researched: 2026-02-20*
