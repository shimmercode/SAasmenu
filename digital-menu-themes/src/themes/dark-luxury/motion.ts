import gsap from "gsap";
import { prefersReducedMotion } from "../../core/accessibility/reduced-motion.js";

/**
 * Dark Luxury motion: one orchestrated GSAP intro (brand line, title, cover
 * clip-reveal), then IntersectionObserver reveals for categories.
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

  const title = root.querySelector(".dl-intro__title");
  const rule = root.querySelector(".dl-intro__rule");
  const cover = root.querySelector(".dl-intro__cover");
  const meta = root.querySelector(".dl-intro__meta");

  const timeline = gsap.timeline({ defaults: { ease: "power3.out" } });
  if (rule) timeline.fromTo(rule, { scaleX: 0 }, { scaleX: 1, duration: 0.7 }, 0.1);
  if (title) timeline.fromTo(title, { opacity: 0, y: 18 }, { opacity: 1, y: 0, duration: 0.8 }, 0.25);
  if (cover) {
    timeline.fromTo(
      cover,
      { clipPath: "inset(0 0 100% 0)" },
      { clipPath: "inset(0 0 0% 0)", duration: 1.0, ease: "power4.out" },
      0.35
    );
    const coverImg = cover.querySelector("img");
    if (coverImg) timeline.fromTo(coverImg, { scale: 1.12 }, { scale: 1, duration: 1.2, ease: "power3.out" }, 0.35);
  }
  if (meta) timeline.fromTo(meta, { opacity: 0, y: 10 }, { opacity: 1, y: 0, duration: 0.6 }, 0.7);
  timeline.add(() => root.classList.add("is-intro-done"));

  // Category reveals (unobserve after reveal; never animate every product).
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
