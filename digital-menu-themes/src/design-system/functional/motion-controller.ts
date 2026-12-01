import { MotionEngine } from "../../motion/motion-engine.js";
import { prefersReducedMotion } from "../../core/accessibility/reduced-motion.js";

/** Shared motion controller for themes using native CSS reveals. */
export class MotionController {
  private readonly engine = new MotionEngine();

  init(root: ParentNode = document): void {
    if (prefersReducedMotion()) {
      root.querySelectorAll("[data-reveal]").forEach((el) => el.classList.add("is-revealed"));
      return;
    }
    this.engine.start(root);
  }

  destroy(): void {
    this.engine.stop();
  }
}
