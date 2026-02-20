---
phase: 05-sound
plan: 02
subsystem: sound-ui
tags: [sound, mute, ui, gameboard]
dependency_graph:
  requires: ["05-01"]
  provides: ["sound-ui-complete"]
  affects: ["src/components/GameBoard.tsx", "src/components/MuteButton.tsx"]
tech_stack:
  added: []
  patterns: ["Zustand selector subscription", "SVG inline icons", "React hook at component top level"]
key_files:
  created:
    - src/components/MuteButton.tsx
  modified:
    - src/components/GameBoard.tsx
decisions:
  - "Used inline SVG icons (not emoji) for mute/unmute states to avoid rendering inconsistencies across platforms"
  - "useSoundEffects() placed before useState hooks to follow React rules of hooks (all hooks before conditional returns)"
metrics:
  duration: "~5 minutes"
  completed: "2026-02-20T19:49:53Z"
  tasks_completed: 1
  tasks_total: 2
---

# Phase 05 Plan 02: Sound UI Wiring Summary

**One-liner:** MuteButton with inline SVG speaker icons wired into GameBoard header, useSoundEffects activated on game screen mount.

## What Was Built

### MuteButton.tsx (NEW)
A toggle button component that reads `muted` and `toggleMute` from `useSoundStore`. Renders two distinct SVG states:
- Unmuted: speaker polygon with two arc waves
- Muted: speaker polygon with an X cross

Styled with `text-white hover:text-neatza-yellow transition-colors p-2 rounded-lg`. Includes `aria-label` that reflects current state for accessibility.

### GameBoard.tsx (MODIFIED)
Two targeted changes:
1. Added `useSoundEffects()` call immediately after the existing store selectors — activates all sound event subscriptions for the lifetime of the game screen.
2. Updated header bar to wrap `<Timer />` and `<MuteButton />` in a flex container with `gap-3`.

## Verification

- `npx tsc --noEmit` — passed, no errors
- `npm run build` — passed, 459 modules transformed, built in 510ms

## Deviations from Plan

None — plan executed exactly as written.

## Checkpoint Pending

Task 2 (browser verification) requires human verification in a live browser session. The dev server must be started and the following steps verified:
1. Flip sound plays on first card click in fresh incognito session
2. Match/mismatch sounds play correctly
3. Mute button icon toggles and silences all sounds
4. Mute state persists across Play Again and Back to Menu
5. Victory jingle plays on game completion

## Self-Check

- [x] `src/components/MuteButton.tsx` created (57 lines)
- [x] `src/components/GameBoard.tsx` modified with `useSoundEffects()` and `<MuteButton />`
- [x] Commit `1b96b79` exists
- [x] Build passes
