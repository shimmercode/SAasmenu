import type { ThemeManifest } from "../../core/contracts/theme.js";
import manifestJson from "./theme.json" with { type: "json" };

export const manifest = manifestJson as unknown as ThemeManifest;
export const themeId = manifest.id;
