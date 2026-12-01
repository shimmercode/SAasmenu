import { prefersReducedMotion, onReducedMotionChange } from "../core/accessibility/reduced-motion.js";

/** Motion preference facade for themes (JS must respect reduced motion). */
export const motionPreferences = {
  get reduced(): boolean {
    return prefersReducedMotion();
  },
  onChange(listener: (reduced: boolean) => void): () => void {
    return onReducedMotionChange(listener);
  }
};
