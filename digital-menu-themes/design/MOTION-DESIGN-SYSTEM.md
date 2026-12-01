# MOTION-DESIGN-SYSTEM.md

## Principles

Motion communicates hierarchy, gives feedback, guides attention, and expresses
brand personality. It must never delay menu access, cause layout shift, distract
from prices, or harm touch scrolling.

## Scale

| Token | Duration | Use |
|-------|----------|-----|
| micro | 140ms | button feedback |
| fast | 180ms | hover/focus |
| normal | 260ms | nav indicators, cart |
| slow | 420ms | reveals, dialogs |
| editorial | 640ms | signature reveals (dark-luxury intro) |

Easings: standard `cubic-bezier(0.22,1,0.36,1)`, emphasized `(0.16,1,0.3,1)`,
decelerate `(0,0,0.2,1)`. Transform + opacity only (no layout properties).

## Patterns

- **Entrance:** subtle opacity + 10–16px rise; categories only (never every product).
- **Image reveal:** dark-luxury cover clip-path (GSAP); others fade.
- **Interaction:** add-to-cart pulse, active nav underline/pill, dialog open/close.
- **Scroll:** IntersectionObserver with unobserve-after-reveal; no scroll listeners.
- **Exits:** quick fades; no elaborate exit choreography.

## Reduced motion

`prefers-reduced-motion` disables non-essential motion in CSS **and** JS
(`MotionEngine` reveals everything immediately; GSAP intro is skipped).
No forced smooth scrolling anywhere (`scroll-behavior: auto`).

## GSAP rules

GSAP is used only by dark-luxury (intro timeline). No ScrollTrigger, no loops,
no permanent timelines. If GSAP fails to load, the menu remains fully usable.
