import type { ThemeContext } from "../../core/theme-context.js";
import { $all } from "../../core/utils/dom.js";

/**
 * Category navigation controller: click-to-scroll + active-state tracking.
 * Binds to [data-category-link="<id>"] buttons and [data-category-id] sections.
 * Uses IntersectionObserver (no scroll listeners). RTL-safe.
 */
export class CategoryNavigationController {
  private observer: IntersectionObserver | null = null;

  constructor(private readonly context: ThemeContext) {}

  init(): void {
    const links = $all("[data-category-link]");
    const sections = $all("[data-category-id]");
    if (links.length === 0 || sections.length === 0) return;

    for (const link of links) {
      link.addEventListener("click", () => {
        const categoryId = link.getAttribute("data-category-link");
        if (!categoryId) return;
        this.context.categoryService.scrollToCategory(categoryId);
        this.context.events.emit({ type: "category:select", categoryId });
        this.setActive(categoryId);
      });
    }

    this.observer = new IntersectionObserver(
      (entries) => {
        for (const entry of entries) {
          if (!entry.isIntersecting) continue;
          const categoryId = (entry.target as HTMLElement).getAttribute("data-category-id");
          if (categoryId) this.setActive(categoryId);
        }
      },
      { rootMargin: "-30% 0px -55% 0px", threshold: 0 }
    );
    for (const section of sections) this.observer.observe(section);
  }

  destroy(): void {
    this.observer?.disconnect();
    this.observer = null;
  }

  private setActive(categoryId: string): void {
    for (const link of $all("[data-category-link]")) {
      const isActive = link.getAttribute("data-category-link") === categoryId;
      link.classList.toggle("is-active", isActive);
      link.setAttribute("aria-current", isActive ? "true" : "false");
    }
  }
}
