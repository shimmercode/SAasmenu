import { readEmbeddedMenu, MenuService } from "./services/menu-service.js";
import { readThemeConfig, readThemeId } from "./theme-config.js";
import { createThemeContext, type ThemeContext } from "./theme-context.js";
import { wireGlobalEvents } from "./theme-events.js";
import { hydrateIcons } from "./utils/icons.js";
import { observeImages } from "./utils/image.js";
import { isSafeThemeId } from "./utils/validation.js";

export interface ThemeModule {
  init: (context: ThemeContext) => void | Promise<void>;
  destroy?: () => void;
}

/**
 * Runtime bootstrap: reads the active theme + embedded menu, builds the shared
 * context, hydrates icons/images, and initializes the theme entry.
 * Fails gracefully — the server-rendered menu remains readable without JS.
 */
export async function bootstrap(doc: Document = document, directInit?: ThemeModule["init"]): Promise<ThemeContext | null> {
  const themeId = readThemeId(doc);
  const menu = readEmbeddedMenu(doc);
  if (!isSafeThemeId(themeId) || !menu) return null;

  const context = createThemeContext(themeId, readThemeConfig(doc), new MenuService(menu));
  wireGlobalEvents(context.events, context.analytics, context.announcer);
  hydrateIcons(doc);
  observeImages(doc);

  if (!directInit) {
    // Per-theme bundles always pass directInit. Without it, leave the
    // server-rendered menu untouched (graceful degradation).
    return context;
  }
  try {
    await directInit(context);
    context.events.emit({ type: "theme:ready", themeId });
  } catch {
    // Theme JS failed: menu is still server-rendered and readable.
  }
  return context;
}
