import type { ThemeManifest } from "../contracts/theme.js";
import { loadThemeManifest } from "./theme-manifest.js";

/**
 * Client-side registry of available themes (metadata only — no visual details).
 * The server (PHP ThemeRegistry) is authoritative; this mirrors it for the runtime.
 */
export class ThemeRegistry {
  private readonly manifests = new Map<string, ThemeManifest>();

  register(manifest: ThemeManifest): void {
    this.manifests.set(manifest.id, manifest);
  }

  get(themeId: string): ThemeManifest | undefined {
    return this.manifests.get(themeId);
  }

  has(themeId: string): boolean {
    return this.manifests.has(themeId);
  }

  isActive(themeId: string): boolean {
    return this.manifests.get(themeId)?.status === "active";
  }

  list(): ThemeManifest[] {
    return [...this.manifests.values()];
  }

  async load(themeId: string): Promise<ThemeManifest | null> {
    const manifest = await loadThemeManifest(themeId);
    if (manifest) this.register(manifest);
    return manifest;
  }
}
