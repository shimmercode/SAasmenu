/** Runtime validation helpers for embedded menu data. */

export function isRecord(value: unknown): value is Record<string, unknown> {
  return typeof value === "object" && value !== null && !Array.isArray(value);
}

export function isSafeThemeId(value: unknown): value is string {
  return typeof value === "string" && /^[a-z0-9]+(-[a-z0-9]+)*$/.test(value);
}

export function isSafeImageUrl(value: unknown): value is string {
  if (typeof value !== "string") return false;
  const trimmed = value.trim();
  if (trimmed === "") return false;
  if (trimmed.startsWith("/") || trimmed.startsWith("./") || trimmed.startsWith("../")) return true;
  const colon = trimmed.indexOf(":");
  const slash = trimmed.indexOf("/");
  if (colon === -1 || (slash !== -1 && slash < colon)) return true;
  const scheme = trimmed.slice(0, colon).toLowerCase();
  return scheme === "http" || scheme === "https";
}
