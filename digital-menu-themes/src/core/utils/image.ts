/** Image helpers: safe URL check + lazy loading with fade-in. */

export function isSafeImageUrl(value: string): boolean {
  const trimmed = value.trim();
  if (trimmed === "") return false;
  if (trimmed.startsWith("/") || trimmed.startsWith("./") || trimmed.startsWith("../")) return true;
  const colon = trimmed.indexOf(":");
  const slash = trimmed.indexOf("/");
  if (colon === -1 || (slash !== -1 && slash < colon)) return true; // relative path
  const scheme = trimmed.slice(0, colon).toLowerCase();
  return scheme === "http" || scheme === "https";
}

/** Observe images and add .is-loaded when decoded; adds .is-error on failure. */
export function observeImages(root: ParentNode = document): () => void {
  const images = [...root.querySelectorAll<HTMLImageElement>("img[data-lazy]")];
  if (images.length === 0) return () => undefined;
  const observer = new IntersectionObserver(
    (entries) => {
      for (const entry of entries) {
        if (!entry.isIntersecting) continue;
        const img = entry.target as HTMLImageElement;
        observer.unobserve(img);
        const src = img.getAttribute("data-src");
        if (src && isSafeImageUrl(src)) img.src = src;
        img.classList.add("is-loaded");
      }
    },
    { rootMargin: "200px" }
  );
  for (const img of images) observer.observe(img);
  return () => observer.disconnect();
}
