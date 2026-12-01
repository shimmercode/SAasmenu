import { observeImages } from "../../core/utils/image.js";

/** Lazy image loader with fade-in (delegates to core image utils). */
export class ImageLoaderController {
  private cleanup: (() => void) | null = null;

  init(root: ParentNode = document): void {
    this.cleanup = observeImages(root);
  }

  destroy(): void {
    this.cleanup?.();
    this.cleanup = null;
  }
}
