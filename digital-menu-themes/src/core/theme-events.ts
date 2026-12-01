import type { MenuEvent } from "./contracts/events.js";
import type { EventBus } from "./utils/events.js";

/** Wire the event bus to analytics + announcer (shared behavior, theme-agnostic). */
export function wireGlobalEvents(events: EventBus, analytics: { track: (e: MenuEvent) => void }, announcer: { announce: (m: string) => void }): void {
  events.on("cart:add", (event) => {
    analytics.track(event);
    announcer.announce("به سبد خرید اضافه شد");
  });
  events.on("cart:update", (event) => analytics.track(event));
  events.on("cart:remove", (event) => analytics.track(event));
  events.on("product:open", (event) => analytics.track(event));
  events.on("category:select", (event) => analytics.track(event));
}
