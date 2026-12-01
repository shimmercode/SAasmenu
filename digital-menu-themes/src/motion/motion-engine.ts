import { initReveals } from "./intersection-reveals.js";
import { prefersReducedMotion } from "../core/accessibility/reduced-motion.js";

/**
 * Shared motion engine for themes that use native CSS + IntersectionObserver.
 * Themes needing timelines (dark-luxury) use GSAP in their own motion.ts instead.
 */
export class MotionEngine {
  private cleanup: (() => void) | null = null;

  start(root: ParentNode = document): void {
    if (prefersReducedMotion()) {
      root.querySelectorAll("[data-reveal]").forEach((el) => el.classList.add("is-revealed"));
      return;
    }
    this.cleanup = initReveals(root);
  }

  stop(): void {
    this.cleanup?.();
    this.cleanup = null;
  }
}
