# Requirements: Super Neatza Memory Match

**Defined:** 2026-02-20
**Core Value:** Card-matching gameplay must feel smooth and satisfying — flip animations, match detection, and visual feedback must work flawlessly

## v1 Requirements

### Gameplay

- [ ] **GAME-01**: Player can flip cards to reveal cast member photos by clicking
- [ ] **GAME-02**: Two flipped cards are compared — matching pair stays revealed, mismatch flips back after 800ms
- [ ] **GAME-03**: Board locks during match check — third click is ignored until check resolves
- [ ] **GAME-04**: Player selects difficulty before game starts: Easy (3x4, 6 pairs), Medium (4x4, 8 pairs), Hard (3x6, 9 pairs)
- [ ] **GAME-05**: Move counter increments on each pair attempt
- [ ] **GAME-06**: Timer starts on first card click and stops on game completion
- [ ] **GAME-07**: Victory screen shows moves, time, and "Play Again" button on completion
- [ ] **GAME-08**: "Play Again" resets game without page reload

### Visual & Assets

- [ ] **VIS-01**: Card back displays pixelated "Super Neatza" logo
- [ ] **VIS-02**: Card fronts use provided cast member photos (9 unique images)
- [ ] **VIS-03**: All card images preloaded before board renders (no pop-in)
- [ ] **VIS-04**: Playful, colorful visual design with the show's energy
- [ ] **VIS-05**: Responsive layout adapts to different screen sizes

### Animation

- [ ] **ANIM-01**: 3D card flip animation using Framer Motion with perspective transform
- [ ] **ANIM-02**: Staggered card deal animation when game board appears
- [ ] **ANIM-03**: Matched pair visual feedback (glow, scale, or opacity change)
- [ ] **ANIM-04**: Victory celebration animation (confetti/particles) on game completion

### Sound

- [ ] **SND-01**: Card flip sound effect on each card click
- [ ] **SND-02**: Match sound (chime) when pair found
- [ ] **SND-03**: Mismatch sound (soft error) when pair doesn't match
- [ ] **SND-04**: Victory jingle on game completion
- [ ] **SND-05**: Mute toggle accessible from game screen
- [ ] **SND-06**: AudioContext initialized lazily on first user gesture

### Persistence

- [ ] **PERS-01**: Best score (time + moves) saved per difficulty in localStorage
- [ ] **PERS-02**: Top 5 named leaderboard per difficulty in localStorage
- [ ] **PERS-03**: Player name prompt on high score entry
- [ ] **PERS-04**: Leaderboard viewable from game screen
- [ ] **PERS-05**: Graceful handling of corrupted localStorage data

### Infrastructure

- [ ] **INFRA-01**: Served on localhost:20000
- [ ] **INFRA-02**: React + Vite + Tailwind CSS + Framer Motion + Zustand stack
- [ ] **INFRA-03**: Playwright browser tests for core game flow

## v2 Requirements

### Polish

- **POL-01**: Combo streak counter with visual feedback for consecutive matches
- **POL-02**: Hint system (briefly reveal a card)
- **POL-03**: Flip speed setting
- **POL-04**: Share result as text/image
- **POL-05**: Keyboard navigation support

### Accessibility

- **A11Y-01**: prefers-reduced-motion support
- **A11Y-02**: ARIA labels on cards
- **A11Y-03**: Screen reader announcements for match/mismatch

## Out of Scope

| Feature | Reason |
|---------|--------|
| Backend / database | Pure client-side game with localStorage |
| Multiplayer | Single-player only for v1 |
| User accounts / auth | Anonymous play with optional name for leaderboard |
| Mobile app | Web-only, responsive design |
| Online leaderboard | Requires backend, auth, anti-cheat — overkill for branded game |
| Additional card themes | Cast photos are the product identity |

## Traceability

| Requirement | Phase | Status |
|-------------|-------|--------|
| GAME-01 | — | Pending |
| GAME-02 | — | Pending |
| GAME-03 | — | Pending |
| GAME-04 | — | Pending |
| GAME-05 | — | Pending |
| GAME-06 | — | Pending |
| GAME-07 | — | Pending |
| GAME-08 | — | Pending |
| VIS-01 | — | Pending |
| VIS-02 | — | Pending |
| VIS-03 | — | Pending |
| VIS-04 | — | Pending |
| VIS-05 | — | Pending |
| ANIM-01 | — | Pending |
| ANIM-02 | — | Pending |
| ANIM-03 | — | Pending |
| ANIM-04 | — | Pending |
| SND-01 | — | Pending |
| SND-02 | — | Pending |
| SND-03 | — | Pending |
| SND-04 | — | Pending |
| SND-05 | — | Pending |
| SND-06 | — | Pending |
| PERS-01 | — | Pending |
| PERS-02 | — | Pending |
| PERS-03 | — | Pending |
| PERS-04 | — | Pending |
| PERS-05 | — | Pending |
| INFRA-01 | — | Pending |
| INFRA-02 | — | Pending |
| INFRA-03 | — | Pending |

**Coverage:**
- v1 requirements: 31 total
- Mapped to phases: 0
- Unmapped: 31

---
*Requirements defined: 2026-02-20*
*Last updated: 2026-02-20 after initial definition*
