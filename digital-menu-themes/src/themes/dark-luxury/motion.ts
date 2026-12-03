import gsap from "gsap";
import { prefersReducedMotion } from "../../core/accessibility/reduced-motion.js";

/**
 * Dark Luxury V2 motion: GSAP hero entrance (rule draw, title rise, image
 * settle) + IntersectionObserver clip reveals on category bands.
 * No loops, no ScrollTrigger, no layout-property animation.
 */
export function initDarkLuxuryMotion(): void {
  const root = document.querySelector(".theme-dark-luxury");
  if (!root) return;

  if (prefersReducedMotion()) {
    root.querySelectorAll("[data-reveal]").forEach((el) => el.classList.add("is-revealed"));
    root.classList.add("is-intro-done");
    return;
  }

  const title = root.querySelector(".dl-hero__title");
  const rule = root.querySelector(".dl-hero__rule");
  const heroImg = root.querySelector(".dl-hero__image img");
  const meta = root.querySelector(".dl-hero__meta");

  const timeline = gsap.timeline({ defaults: { ease: "power3.out" } });
  if (heroImg) timeline.fromTo(heroImg, { scale: 1.12 }, { scale: 1, duration: 1.4, ease: "power3.out" }, 0);
  if (rule) timeline.fromTo(rule, { scaleX: 0 }, { scaleX: 1, duration: 0.7 }, 0.2);
  if (title) timeline.fromTo(title, { opacity: 0, y: 24 }, { opacity: 1, y: 0, duration: 0.9 }, 0.35);
  if (meta) timeline.fromTo(meta, { opacity: 0, y: 12 }, { opacity: 1, y: 0, duration: 0.6 }, 0.8);
  timeline.add(() => root.classList.add("is-intro-done"));

  // Band clip reveals + dish reveals (unobserve after reveal).
  const observer = new IntersectionObserver(
    (entries) => {
      for (const entry of entries) {
        if (!entry.isIntersecting) continue;
        observer.unobserve(entry.target);
        (entry.target as HTMLElement).classList.add("is-revealed");
      }
    },
    { rootMargin: "0px 0px -10% 0px", threshold: 0.1 }
  );
  root.querySelectorAll("[data-reveal]").forEach((el) => observer.observe(el));
}
