<?php
/**
 * ThemeResolver — resolves the selected theme for a restaurant.
 *
 * Security: theme ids are allowlisted against the registry. Include paths are
 * never constructed from untrusted input.
 * PHP 7.4 compatible.
 */
class ThemeResolver
{
    /** @var ThemeRegistry */
    private $registry;

    /** @var string */
    private $defaultThemeId;

    /**
     * @param ThemeRegistry $registry
     * @param string $defaultThemeId Fallback when the requested theme is missing/inactive.
     */
    public function __construct(ThemeRegistry $registry, $defaultThemeId)
    {
        $this->registry = $registry;
        $this->defaultThemeId = (string) $defaultThemeId;
    }

    /**
     * Resolve a requested theme id to an active manifest, falling back safely.
     *
     * @param mixed $requestedThemeId Untrusted input (validated here).
     * @return ThemeManifest|null Null only when no active theme exists at all.
     */
    public function resolve($requestedThemeId)
    {
        $requested = is_string($requestedThemeId) ? trim($requestedThemeId) : '';
        if ($requested !== '' && $this->registry->isActive($requested)) {
            return $this->registry->get($requested);
        }
        if ($this->registry->isActive($this->defaultThemeId)) {
            return $this->registry->get($this->defaultThemeId);
        }
        $active = $this->registry->activeThemes();
        if (!empty($active)) {
            $first = reset($active);
            return $first;
        }
        return null;
    }

    /**
     * Validate a theme id without resolving (e.g. for admin UIs).
     *
     * @param mixed $themeId
     * @return bool
     */
    public function isAllowed($themeId)
    {
        return is_string($themeId) && $this->registry->isActive($themeId);
    }
}
