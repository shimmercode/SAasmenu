import { focusFirst, restoreFocus, trapFocus } from "./focus-management.js";

/**
 * Accessible dialog behavior for native <dialog> with a JS fallback.
 * Handles: open/close, Escape, backdrop click, focus trap, focus restore,
 * body scroll lock.
 */
export class DialogAccessibility {
  private lastFocused: HTMLElement | null = null;
  private readonly onKeyDown = (event: KeyboardEvent): void => {
    if (event.key === "Escape") this.close();
    trapFocus(this.dialog, event);
  };
  private readonly onBackdropClick = (event: MouseEvent): void => {
    if (event.target === this.dialog) this.close();
  };

  constructor(private readonly dialog: HTMLDialogElement) {}

  open(): void {
    this.lastFocused = document.activeElement as HTMLElement | null;
    if (typeof this.dialog.showModal === "function") {
      if (!this.dialog.open) this.dialog.showModal();
    } else {
      this.dialog.setAttribute("open", "");
      this.dialog.classList.add("is-open");
    }
    document.body.classList.add("dm-scroll-locked");
    this.dialog.addEventListener("keydown", this.onKeyDown);
    this.dialog.addEventListener("click", this.onBackdropClick);
    focusFirst(this.dialog);
  }

  close(): void {
    if (typeof this.dialog.close === "function" && this.dialog.open) {
      this.dialog.close();
    } else {
      this.dialog.removeAttribute("open");
      this.dialog.classList.remove("is-open");
    }
    document.body.classList.remove("dm-scroll-locked");
    this.dialog.removeEventListener("keydown", this.onKeyDown);
    this.dialog.removeEventListener("click", this.onBackdropClick);
    restoreFocus(this.lastFocused);
  }

  get isOpen(): boolean {
    return this.dialog.open || this.dialog.hasAttribute("open");
  }
}
