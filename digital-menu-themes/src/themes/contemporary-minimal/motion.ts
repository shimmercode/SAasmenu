import { MotionEngine } from "../../motion/motion-engine.js";

/**
 * Contemporary Minimal motion: quiet fades + gentle rises via native CSS.
 * No GSAP, no timelines, no loops. Reduced motion handled by MotionEngine.
 */
export function initContemporaryMotion(): void {
  new MotionEngine().start(document);
}
