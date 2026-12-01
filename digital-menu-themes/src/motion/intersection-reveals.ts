import { prefersReducedMotion } from "../core/accessibility/reduced-motion.js";

/**
 * IntersectionObserver-based reveal system.
 * - Adds .is-revealed when an element enters the viewport, then unobserves it.
 * - Reduced motion: everything is revealed immediately, no observation.
 * - Never animates every product on long menus: themes choose what to observe.
 */
export interface RevealOptions {
  rootMargin?: string;
  threshold?: number;
  staggerSelector?: string;
  staggerStepMs?: number;
}

export function initReveals(root: ParentNode = document, options: RevealOptions = {}): () => void {
  const targets = [...root.querySelectorAll<HTMLElement>("[data-reveal]")];
  if (targets.length === 0) return () => undefined;

  if (prefersReducedMotion()) {
    for (const target of targets) target.classList.add("is-revealed");
    return () => undefined;
  }

  const observer = new IntersectionObserver(
    (entries) => {
      for (const entry of entries) {
        if (!entry.isIntersecting) continue;
        const target = entry.target as HTMLElement;
        observer.unobserve(target);
        const delay = Number(target.getAttribute("data-reveal-delay") ?? "0");
        if (delay > 0) target.style.transitionDelay = `${delay}ms`;
        target.classList.add("is-revealed");
      }
    },
    { rootMargin: options.rootMargin ?? "0px 0px -8% 0px", threshold: options.threshold ?? 0.12 }
  );

  // Optional stagger for siblings sharing a stagger group.
  const staggerSelector = options.staggerSelector;
  const staggerStepMs = options.staggerStepMs;
  if (staggerSelector && staggerStepMs) {
    const groups = new Map<ParentNode, HTMLElement[]>();
    for (const target of targets) {
      const group = target.closest(staggerSelector) ?? target.parentElement ?? document.body;
      const list = groups.get(group) ?? [];
      list.push(target);
      groups.set(group, list);
    }
    for (const list of groups.values()) {
      list.forEach((target, index) => {
        if (!target.hasAttribute("data-reveal-delay")) {
          target.setAttribute("data-reveal-delay", String(index * staggerStepMs));
        }
      });
    }
  }

  for (const target of targets) observer.observe(target);
  return () => observer.disconnect();
}
