# Feature Research

**Domain:** Browser-based memory/matching card game (themed, single-player + leaderboard)
**Researched:** 2026-02-20
**Confidence:** HIGH (core mechanics well-established; HIGH confidence from multiple sources; leaderboard persistence strategy is MEDIUM — depends on scope decision)

---

## Feature Landscape

### Table Stakes (Users Expect These)

Features users assume exist. Missing these = product feels incomplete or broken.

| Feature | Why Expected | Complexity | Notes |
|---------|--------------|------------|-------|
| Card flip animation (CSS 3D) | Every polished memory game has it; flat swap feels broken | LOW | CSS `transform`, `perspective`, `backface-visibility`; ~0.3–0.5s ease-out is the standard feel |
| Card shuffle / randomization | Without it, game is trivially solvable after one play | LOW | Fisher-Yates shuffle on card pair array at game start |
| Match detection & lock | Matched cards stay face-up; mismatched cards flip back after delay | LOW | ~0.8–1.2s delay before flip-back; lock prevents triple-flip cheating |
| Move counter | Players track their performance; absence feels unfinished | LOW | Increment on each pair flip attempt |
| Timer | Creates tension and is the primary leaderboard metric | LOW | Count-up (friendlier) or count-down per difficulty; display MM:SS |
| Win state / game over screen | Without explicit end state, players don't know they're done | LOW | Show time, moves, and a replay button |
| New game / restart button | Players must be able to reset without page refresh | LOW | Re-shuffle and reset all state |
| Responsive layout | Games are played on phones, tablets, and desktops equally | MEDIUM | Grid must reflow; card size must scale; portrait/landscape handled |
| Visual feedback on match | Color change, glow, or lock-in effect confirms the match | LOW | Green highlight or themed accent color on matched pairs |
| Visual feedback on mismatch | Brief shake or red flash before flip-back signals failure | LOW | CSS `@keyframes` shake animation, ~0.3s |
| Distinct card back design | Players need a face-down state; themed back = brand identity | LOW | Project already has pixelated logo card back — use it |
| Difficulty levels (at minimum: Easy / Hard) | Users of different skill levels expect to be accommodated | MEDIUM | Typically implemented as different grid sizes (e.g., 4×3, 4×4, 6×6) or card count |
| Sound effects (flip, match, mismatch, win) | Modern games are expected to have audio feedback | MEDIUM | Web Audio API or `<audio>` elements; requires mute toggle |
| Mute / sound toggle | Many users play in silent environments; no toggle = user leaves | LOW | Persist preference in `localStorage` |
| Score / best score display | Players return to beat their own record; leaderboard without personal best is incomplete | LOW | Store best time + best moves per difficulty in `localStorage` |

---

### Differentiators (Competitive Advantage)

Features that set this product apart. Not universally expected, but valued.

| Feature | Value Proposition | Complexity | Notes |
|---------|-------------------|------------|-------|
| Themed cast photo cards | Core brand identity — this game is *about* the show; generic games cannot replicate this | LOW | 9 unique images already available; pairs = same cast member ×2 |
| Pixelated logo card back | Distinctive visual identity; signals craft and intentionality | LOW | Asset already defined; just needs CSS rendering (image-rendering: pixelated) |
| Leaderboard (localStorage, per-device) | Competitive motivation; players revisit to beat scores | MEDIUM | Per-difficulty top-N scores with player name input; no backend needed |
| Win celebration animation | "Game juice" — confetti/particle burst on win creates emotional payoff and shareability | MEDIUM | CSS keyframes or lightweight library (e.g., canvas-confetti ~3KB); tied to win state |
| Combo streak indicator | Consecutive match bonus rewards skilled play and adds excitement | MEDIUM | Track unbroken match chain; visual counter + sound escalation |
| Card flip speed setting | Some users want challenge (faster flip-back), others want accessibility (slower) | LOW | 3 settings: Slow / Normal / Fast; stored in `localStorage` |
| Themed sound design | Sounds matched to show's aesthetic create immersion generic games lack | MEDIUM | Custom SFX or royalty-free sounds curated to fit the show's mood |
| Animated intro / card deal animation | Cards "dealt" onto screen at game start signals polish and brand quality | MEDIUM | Staggered CSS animation on initial card render; ~0.5s stagger per card |
| Hint system (one-time reveal) | Lowers frustration for casual players; can be limited per game to preserve challenge | MEDIUM | Flash all cards briefly (1–2s) once per game; disabled in Hard mode |
| Share result / score | Viral loop — players share wins on social, expanding organic reach | HIGH | Screenshot + text generation, or Web Share API; requires careful UX to not feel forced |

---

### Anti-Features (Commonly Requested, Often Problematic)

Features that seem like good ideas but create disproportionate cost or harm the experience.

| Feature | Why Requested | Why Problematic | Alternative |
|--------------|---------------|-----------------|-------------|
| Backend / server-side leaderboard | "Global competition" sounds exciting | Requires auth, database, API, hosting, moderation, cheating prevention — massive scope expansion for a single-player browser game | Use `localStorage` leaderboard; it's per-device and sufficient for the audience; revisit if analytics show demand |
| User accounts / login | Persistent progress across devices sounds useful | Adds auth complexity, GDPR/privacy concerns, password reset flows, email infrastructure; overkill for a casual branded game | Anonymous play with localStorage; no sign-up friction |
| Multiplayer / real-time mode | Competitive play sounds engaging | WebSocket infrastructure, matchmaking, latency handling, connection drops — transforms the project entirely | Leaderboard + social sharing provides competition without real-time infrastructure |
| Infinite procedurally generated card sets | Endless variety sounds appealing | The game has 9 specific cast images — the theme IS the product; generic cards dilute identity | Stick to the 9 cast members; difficulty comes from grid size, not card variety |
| AI / computer opponent | Head-to-head vs AI sounds engaging | Requires implementing memory game AI (non-trivial strategy), significant added complexity | Timer-based self-competition and leaderboard already create challenge |
| Tutorial / onboarding flow | First-time users need guidance | Memory card games are universally understood; a tutorial adds friction before fun | Brief rule tooltip on first load (dismissable, one-time); no multi-step onboarding |
| Dark mode toggle | Common UI feature request | Doubles CSS design burden; the playful colorful style is intentional brand identity, not an accessibility need | If accessibility is needed, use `prefers-color-scheme` media query passively, not a manual toggle |
| Undo button | Players want to reverse a bad flip | Fundamentally breaks memory game mechanics — memory is the challenge | Clear mismatch animation + quick flip-back is the "undo" equivalent |

---

## Feature Dependencies

```
[Card Shuffle]
    └──required-by──> [Game Board Render]
                          └──required-by──> [Card Flip Animation]
                                                └──required-by──> [Match Detection]
                                                                      └──required-by──> [Win State]
                                                                                            └──required-by──> [Leaderboard Entry]

[Timer]
    └──feeds──> [Win State]
    └──feeds──> [Leaderboard Score]

[Sound Effects]
    └──requires──> [Mute Toggle]

[Difficulty Levels]
    └──controls──> [Grid Size / Card Count]
    └──controls──> [Timer mode (count-up vs countdown)]
    └──controls──> [Hint availability]

[Win Celebration Animation]
    └──requires──> [Win State]
    └──enhances──> [Leaderboard Entry] (celebration plays BEFORE score entry prompt)

[Leaderboard]
    └──requires──> [Timer]
    └──requires──> [Move Counter]
    └──requires──> [Win State]
    └──uses──> [localStorage]

[Best Score Display]
    └──requires──> [localStorage]
    └──is-subset-of──> [Leaderboard]

[Combo Streak]
    └──requires──> [Match Detection]
    └──enhances──> [Sound Effects] (escalating pitch/tone on streak)
```

### Dependency Notes

- **Win State requires Match Detection:** The win condition is simply "all pairs matched" — detection must be complete before win can trigger.
- **Leaderboard requires Timer + Move Counter:** Both metrics needed for a meaningful score entry.
- **Mute Toggle required by Sound Effects:** Never ship sound without a mute toggle; players in silent environments will bounce immediately.
- **Difficulty Levels controls multiple downstream features:** Implement difficulty selection early — it affects grid layout, card count, and timer behavior throughout.
- **Win Celebration should precede leaderboard prompt:** Showing score entry before the celebration deflates the payoff moment.

---

## MVP Definition

### Launch With (v1)

Minimum viable product that delivers the Super Neatza Memory Match experience.

- [ ] Card board with all 9 cast member pairs (18 cards), shuffled — the themed identity IS the product
- [ ] CSS 3D card flip animation with card back (pixelated logo) and card front (cast photo)
- [ ] Match detection, lock-in (matched pairs stay face-up), mismatch flip-back with brief delay
- [ ] Move counter and count-up timer (visible during play)
- [ ] Three difficulty levels: Easy (4×3, 12 cards / 6 pairs), Medium (4×4, 16 cards / 8 pairs), Hard (6×6, 36 cards / 18 cards — requires expanding to 18 distinct cards OR repeating pairs with time pressure)
- [ ] Win state screen showing time, moves, and replay button
- [ ] Sound effects for flip, match, mismatch, and win — with mute toggle
- [ ] Visual match feedback (glow/highlight) and mismatch feedback (shake)
- [ ] Best score (per difficulty) persisted in localStorage
- [ ] Responsive layout working on mobile, tablet, and desktop

### Add After Validation (v1.x)

Add once core loop is confirmed fun and stable.

- [ ] Leaderboard (per-device, localStorage) with player name entry — trigger: players express desire to track scores beyond single session
- [ ] Win celebration animation (confetti/particle burst) — trigger: game feels flat without emotional payoff
- [ ] Animated card deal on game start — trigger: intro feels abrupt

### Future Consideration (v2+)

Defer until product-market fit and audience behavior is understood.

- [ ] Combo streak indicator with sound escalation — defer: adds complexity, validate core loop first
- [ ] Hint system — defer: validate whether casual users are frustrated or engaged without it
- [ ] Card flip speed setting — defer: validate whether default speed serves the audience
- [ ] Share result via Web Share API — defer: only valuable if players want to share; validate first

---

## Feature Prioritization Matrix

| Feature | User Value | Implementation Cost | Priority |
|---------|------------|---------------------|----------|
| Card flip animation (CSS 3D) | HIGH | LOW | P1 |
| Match detection + lock | HIGH | LOW | P1 |
| Move counter + timer | HIGH | LOW | P1 |
| Sound effects + mute toggle | HIGH | MEDIUM | P1 |
| Difficulty levels (grid size) | HIGH | MEDIUM | P1 |
| Win state screen | HIGH | LOW | P1 |
| Responsive layout | HIGH | MEDIUM | P1 |
| Visual match/mismatch feedback | HIGH | LOW | P1 |
| Themed cast photo cards | HIGH | LOW | P1 — assets already exist |
| Best score (localStorage) | MEDIUM | LOW | P1 |
| Leaderboard (localStorage) | MEDIUM | MEDIUM | P2 |
| Win celebration animation | MEDIUM | MEDIUM | P2 |
| Animated card deal intro | LOW | MEDIUM | P2 |
| Combo streak indicator | MEDIUM | MEDIUM | P2 |
| Card flip speed setting | LOW | LOW | P3 |
| Hint system | LOW | MEDIUM | P3 |
| Share result | LOW | HIGH | P3 |
| Backend leaderboard | LOW | HIGH | Anti-feature |
| User accounts | LOW | HIGH | Anti-feature |

**Priority key:**
- P1: Must have for launch
- P2: Should have, add when possible
- P3: Nice to have, future consideration

---

## Competitor Feature Analysis

| Feature | Helpful Games (memory.html) | Memozor | Match the Memory | Our Approach |
|---------|--------------|---------|------------------|--------------|
| Card themes | Generic symbols | Broad categories (animals, food, etc.) | User-uploaded custom photos | Fixed themed cast photos — no generic fallback |
| Difficulty levels | 30 levels via card count | Multiple per game type | None noted | 3 levels via grid size (Easy/Medium/Hard) |
| Timer | Yes (adjustable speed) | Per game | Not documented | Count-up timer, visible during play |
| Move counter | Yes (misses + moves tracked) | Not noted | Not noted | Move counter (pair attempts) |
| Sound | Optional (visual OR sound feedback) | Not noted | Not noted | Sound on by default, mute toggle |
| Leaderboard | Recent activity log | Star ratings (site-wide) | Not noted | localStorage per-device leaderboard |
| Best score | Per difficulty | Not noted | Not noted | Best time + best moves per difficulty |
| Mobile responsive | Not confirmed | Yes (all devices) | Yes | Yes — mobile-first grid |
| Win celebration | Not noted | Not noted | Not noted | Confetti burst (differentiator) |
| Multiplayer | Not noted | 2-player versions | Not noted | Deliberately excluded |
| Account required | No | No | No | No — frictionless play |

---

## Sources

- [Helpful Games Memory](https://www.helpfulgames.com/subjects/brain-training/memory.html) — Feature inventory from a mature polished implementation (30 levels, adjustable timer speed, medal system) — HIGH confidence
- [Memozor Memory Games](https://www.memozor.com/) — Broad feature set of a memory game platform (difficulty, themes, multi-device) — HIGH confidence
- [GitHub: memory-matching-game topic](https://github.com/topics/memory-matching-game) — Community implementations showing common features (timer, moves, sound toggle, leaderboard in localStorage) — HIGH confidence
- [GameAnalytics: Game Juice](https://www.gameanalytics.com/blog/squeezing-more-juice-out-of-your-game-design) — Game feel / juice design principles (particle effects, audio feedback, celebratory animations) — HIGH confidence
- [Game Accessibility Guidelines](https://gameaccessibilityguidelines.com/) — Keyboard navigation, ARIA, prefers-reduced-motion — HIGH confidence (W3C-adjacent)
- [Building Sync'd Memory Game (Medium, 2025)](https://thewilfulyouth.medium.com/building-syncd-a-feature-rich-memory-game-powered-by-modern-web-tech-c77503dc78b2) — Feature-rich modern implementation: difficulty levels, localStorage scores, sound toggle, dark mode — MEDIUM confidence (single source, access limited)
- [Ubiquiti Memory Game](https://ui-game.com/) — Global leaderboard + difficulty levels in a branded memory game — MEDIUM confidence (referenced in search results)
- [Khan Academy: Memory Game Scoring](https://www.khanacademy.org/computing/computer-programming/programming-games-visualizations/memory-game/a/memory-game-scoring-and-winning) — Scoring and win condition mechanics — HIGH confidence

---
*Feature research for: Browser-based memory/matching card game (Super Neatza Memory Match)*
*Researched: 2026-02-20*
