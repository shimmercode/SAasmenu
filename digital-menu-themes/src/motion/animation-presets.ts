/** Shared motion presets (durations/easings mirror design/MOTION-DESIGN-SYSTEM.md). */

export const MOTION = {
  duration: {
    micro: 140,
    fast: 180,
    normal: 260,
    slow: 420,
    editorial: 640
  },
  easing: {
    standard: "cubic-bezier(0.22, 1, 0.36, 1)",
    emphasized: "cubic-bezier(0.16, 1, 0.3, 1)",
    decelerate: "cubic-bezier(0, 0, 0.2, 1)"
  }
} as const;

/** Apply a CSS transition preset to an element (transform/opacity only). */
export function applyPreset(element: HTMLElement, preset: "micro" | "fast" | "normal" | "slow" | "editorial"): void {
  element.style.transitionDuration = `${MOTION.duration[preset]}ms`;
  element.style.transitionTimingFunction = MOTION.easing.standard;
}
