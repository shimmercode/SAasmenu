<?php
/**
 * ThemeRegistry — discovery and metadata for available themes.
 *
 * Scans <themesRoot>/<theme-id>/theme.json. Never executes theme code.
 * PHP 7.4 compatible.
 */
class ThemeRegistry
{
    /** @var string */
    private $themesRoot;

    /** @var ThemeManifest[]|null */
    private $manifests;

    /**
     * @param string $themesRoot Absolute path to src/themes.
     */
    public function __construct($themesRoot)
    {
        $this->themesRoot = rtrim($themesRoot, '/\\');
        $this->manifests = null;
    }

    /**
     * Load all manifests (cached per instance).
     *
     * @return ThemeManifest[] Keyed by theme id.
     */
    public function all()
    {
        if ($this->manifests !== null) {
            return $this->manifests;
        }
        $this->manifests = array();
        if (!is_dir($this->themesRoot)) {
            return $this->manifests;
        }
        $entries = scandir($this->themesRoot);
        if ($entries === false) {
            return $this->manifests;
        }
        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            $dir = $this->themesRoot . DIRECTORY_SEPARATOR . $entry;
            if (!is_dir($dir)) {
                continue;
            }
            $manifest = ThemeManifest::fromDirectory($dir);
            if ($manifest !== null) {
                $this->manifests[$manifest->id()] = $manifest;
            }
        }
        return $this->manifests;
    }

    /**
     * @param string $themeId
     * @return ThemeManifest|null
     */
    public function get($themeId)
    {
        $all = $this->all();
        return isset($all[$themeId]) ? $all[$themeId] : null;
    }

    /**
     * @param string $themeId
     * @return bool
     */
    public function has($themeId)
    {
        return $this->get($themeId) !== null;
    }

    /**
     * @param string $themeId
     * @return bool True only when the theme exists AND is active.
     */
    public function isActive($themeId)
    {
        $manifest = $this->get($themeId);
        return $manifest !== null && $manifest->isActive();
    }

    /**
     * @return ThemeManifest[] Only active themes.
     */
    public function activeThemes()
    {
        $active = array();
        foreach ($this->all() as $id => $manifest) {
            if ($manifest->isActive()) {
                $active[$id] = $manifest;
            }
        }
        return $active;
    }

    /**
     * @return string[] Allowlisted theme ids (active only).
     */
    public function activeIds()
    {
        return array_keys($this->activeThemes());
    }
}
