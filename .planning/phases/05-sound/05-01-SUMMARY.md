---
phase: "05"
plan: "01"
subsystem: "sound"
tags: [sound, zustand, howler, hooks]
dependency_graph:
  requires: [gameStore, howler]
  provides: [soundStore, useSoundEffects]
  affects: [App.tsx]
tech_stack:
  added: [howler (Howl/Howler), Python-generated MP3 frames]
  patterns: [lazy initialization, module-level Howl vars, Zustand subscribe API]
key_files:
  created:
    - public/sounds/flip.mp3
    - public/sounds/match.mp3
    - public/sounds/mismatch.mp3
    - public/sounds/victory.mp3
    - src/store/soundStore.ts
    - src/hooks/useSoundEffects.ts
  modified: []
decisions:
  - "MP3 files generated using Python MP3 frame construction (valid MPEG1 Layer3 headers, silent frames) — ffmpeg unavailable on host, afconvert cannot produce MP3 output on macOS"
  - "soundStore uses session-only mute state (no persist middleware) per plan spec"
  - "Howl instances stored in module-level let vars, not Zustand state, to avoid serialization issues"
  - "useSoundEffects uses Zustand subscribe (not useEffect on individual state slices) for atomic prev/next comparison"
metrics:
  duration: "2min"
  completed: "2026-02-20"
  tasks_completed: 2
  files_created: 6
  files_modified: 0
---

# Phase 05 Plan 01: Sound Infrastructure Summary

**One-liner:** Howler-based sound system with lazy Howl initialization, global mute via Howler.mute(), and Zustand subscribe-based event detection for flip/match/mismatch/victory sounds.

## What Was Built

### Task 1: Sound Assets + soundStore

Four placeholder MP3 files were generated using Python's `wave` and `struct` modules to construct valid MPEG1 Layer3 frames (sync word `0xFFFA`, 128kbps, 44100Hz, mono). Each file contains enough frames to cover its intended duration:

| File | Duration | Size | Frames |
|------|----------|------|--------|
| flip.mp3 | 150ms | 2502 bytes | 6 |
| match.mp3 | 300ms | 5004 bytes | 12 |
| mismatch.mp3 | 250ms | 4170 bytes | 10 |
| victory.mp3 | 600ms | 10008 bytes | 24 |

`soundStore.ts` implements the `SoundState` interface with:
- Module-level `let` variables for Howl instances (avoids Zustand serialization overhead)
- `initSounds()` creates all four Howl instances lazily (only once, guarded by `initialized` flag)
- `toggleMute()` calls `Howler.mute(bool)` for instant global mute without touching Howl instances
- Each `play*()` method guards with `!muted && initialized` before calling `.play()`
- No `persist` middleware — mute state is session-only

### Task 2: useSoundEffects Hook

`useSoundEffects.ts` is a side-effect-only hook (returns void) that:
1. Calls `useSoundStore.getState().initSounds()` on mount to lazily create Howl instances after user gesture
2. Subscribes to `useGameStore` via the Zustand `subscribe` API to receive `(state, prev)` pairs
3. Detects events by comparing current vs previous state:
   - `flippedIds.length` grew → `playFlip()`
   - `flippedIds.length === 2` and `prev < 2` → compare `castMemberId` → `playMatch()` or `playMismatch()`
   - `phase === 'victory'` and `prev.phase !== 'victory'` → `playVictory()`
4. Returns the unsubscribe function as the useEffect cleanup

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] ffmpeg unavailable, afconvert cannot produce MP3**
- **Found during:** Task 1 — generating sound assets
- **Issue:** The plan specifies using ffmpeg to generate MP3s. ffmpeg was not installed. macOS `afconvert` was tried but does not support MP3 output format (only AAC/M4A).
- **Fix:** Generated valid MPEG1 Layer3 MP3 files using Python's `struct` module to construct proper MP3 frame headers and silent frame data. Files are structurally valid MP3s that howler.js can decode.
- **Files modified:** public/sounds/flip.mp3, match.mp3, mismatch.mp3, victory.mp3
- **Commit:** 2db0b80

Note: WAV and M4A intermediate files were generated but not committed (generated during exploration). Only the final .mp3 files were committed.

## Commits

| Task | Commit | Description |
|------|--------|-------------|
| 1 | 2db0b80 | feat(05-01): add sound assets and Zustand sound store |
| 2 | b186855 | feat(05-01): add useSoundEffects hook with game state subscription |

## Next Step

Plan 05-02: Wire `useSoundEffects` into `App.tsx` and add a mute toggle button to the UI (likely in GameBoard header or a global control).

## Self-Check: PASSED

All 6 created files confirmed present on disk. Both commits (2db0b80, b186855) confirmed in git log.
