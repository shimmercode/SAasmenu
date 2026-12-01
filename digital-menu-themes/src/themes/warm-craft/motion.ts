import { MotionEngine } from "../../motion/motion-engine.js";

/**
 * Warm Craft motion: soft rises + gentle image settles via native CSS.
 * No GSAP, no loops. Reduced motion handled by MotionEngine.
 */
export function initWarmCraftMotion(): void {
  new MotionEngine().start(document);
}
