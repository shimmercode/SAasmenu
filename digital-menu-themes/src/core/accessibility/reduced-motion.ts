const QUERY = "(prefers-reduced-motion: reduce)";

/** True when the user prefers reduced motion. JS must respect this (not only CSS). */
export function prefersReducedMotion(): boolean {
  return typeof window !== "undefined" && window.matchMedia(QUERY).matches;
}

/** Subscribe to changes; returns an unsubscribe function. */
export function onReducedMotionChange(listener: (reduced: boolean) => void): () => void {
  const mq = window.matchMedia(QUERY);
  const handler = (event: MediaQueryListEvent): void => listener(event.matches);
  mq.addEventListener("change", handler);
  return () => mq.removeEventListener("change", handler);
}
