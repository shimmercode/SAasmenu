/** Screen-reader announcements via a polite live region. */
export class Announcer {
  private region: HTMLElement | null = null;

  announce(message: string): void {
    if (!this.region) {
      this.region = document.createElement("div");
      this.region.setAttribute("role", "status");
      this.region.setAttribute("aria-live", "polite");
      this.region.className = "dm-visually-hidden";
      document.body.appendChild(this.region);
    }
    this.region.textContent = "";
    // Re-set on next frame so repeated messages are announced.
    requestAnimationFrame(() => {
      if (this.region) this.region.textContent = message;
    });
  }
}
