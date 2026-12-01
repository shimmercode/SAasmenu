import type { MenuEvent } from "../contracts/events.js";

/** Minimal typed event bus for menu interactions. */
export class EventBus {
  private readonly listeners = new Map<MenuEvent["type"], Set<(event: MenuEvent) => void>>();

  on<T extends MenuEvent["type"]>(type: T, listener: (event: Extract<MenuEvent, { type: T }>) => void): () => void {
    const set = this.listeners.get(type) ?? new Set();
    set.add(listener as (event: MenuEvent) => void);
    this.listeners.set(type, set);
    return () => set.delete(listener as (event: MenuEvent) => void);
  }

  emit(event: MenuEvent): void {
    const set = this.listeners.get(event.type);
    if (!set) return;
    for (const listener of set) {
      try {
        listener(event);
      } catch {
        // Listener errors must not break the menu.
      }
    }
  }
}
