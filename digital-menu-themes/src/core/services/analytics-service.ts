import type { MenuEvent } from "../contracts/events.js";

/**
 * Analytics hook. No network calls by default; the host app can register a sink.
 * Never sends personal data — only menu interaction events.
 */
export class AnalyticsService {
  private sink: ((event: MenuEvent) => void) | null = null;

  setSink(sink: ((event: MenuEvent) => void) | null): void {
    this.sink = sink;
  }

  track(event: MenuEvent): void {
    try {
      this.sink?.(event);
    } catch {
      // Analytics must never break the menu.
    }
  }
}
