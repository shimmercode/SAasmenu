const STORAGE_KEY = 'saasmenu_pending_theme_slug'

export function savePendingTheme(slug: string | null | undefined): void {
  const clean = String(slug || '').trim()
  if (!clean || !/^[a-zA-Z0-9_-]+$/.test(clean)) return
  try {
    localStorage.setItem(STORAGE_KEY, clean)
    sessionStorage.setItem(STORAGE_KEY, clean)
  } catch {
    // Ignore storage quota issues
  }
}

export function getPendingTheme(routeQueryTheme?: unknown): string {
  const fromQuery = typeof routeQueryTheme === 'string' ? routeQueryTheme.trim() : ''
  if (fromQuery && /^[a-zA-Z0-9_-]+$/.test(fromQuery)) {
    savePendingTheme(fromQuery)
    return fromQuery
  }
  try {
    return sessionStorage.getItem(STORAGE_KEY) || localStorage.getItem(STORAGE_KEY) || ''
  } catch {
    return ''
  }
}

export function clearPendingTheme(): void {
  try {
    localStorage.removeItem(STORAGE_KEY)
    sessionStorage.removeItem(STORAGE_KEY)
  } catch {
    // Ignore
  }
}
