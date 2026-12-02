<?php
/**
 * ThemeAssetManager — resolves built CSS/JS URLs for a theme.
 *
 * Production serves prebuilt files from public/themes/<id>/. Node/Vite are
 * dev/CI-only. Templates never hardcode build filenames.
 * PHP 7.4 compatible.
 */
class ThemeAssetManager
{
    /** @var string Absolute filesystem path to public/themes. */
    private $publicThemesDir;

    /** @var string URL prefix for built assets, e.g. '/themes'. */
    private $publicBaseUrl;

    /**
     * @param string $publicThemesDir
     * @param string $publicBaseUrl
     */
    public function __construct($publicThemesDir, $publicBaseUrl)
    {
        $this->publicThemesDir = rtrim($publicThemesDir, '/\\');
        $this->publicBaseUrl = rtrim($publicBaseUrl, '/');
    }

    /**
     * @param ThemeManifest $manifest
     * @return string Absolute URL for the theme CSS.
     */
    public function cssUrl(ThemeManifest $manifest)
    {
        $assets = $manifest->assets();
        $file = isset($assets['css']) ? (string) $assets['css'] : 'index.css';
        return $this->buildUrl($manifest->id(), $file, $manifest->version());
    }

    /**
     * @param ThemeManifest $manifest
     * @return string Absolute URL for the theme JS.
     */
    public function jsUrl(ThemeManifest $manifest)
    {
        $assets = $manifest->assets();
        $file = isset($assets['js']) ? (string) $assets['js'] : 'index.js';
        return $this->buildUrl($manifest->id(), $file, $manifest->version());
    }

    /**
     * Check whether the built assets exist on disk (useful for health checks).
     *
     * @param ThemeManifest $manifest
     * @return bool
     */
    public function assetsExist(ThemeManifest $manifest)
    {
        $assets = $manifest->assets();
        $css = $this->publicThemesDir . DIRECTORY_SEPARATOR . $manifest->id()
            . DIRECTORY_SEPARATOR . (isset($assets['css']) ? (string) $assets['css'] : 'index.css');
        $js = $this->publicThemesDir . DIRECTORY_SEPARATOR . $manifest->id()
            . DIRECTORY_SEPARATOR . (isset($assets['js']) ? (string) $assets['js'] : 'index.js');
        return is_file($css) && is_file($js);
    }

    /**
     * @param string $themeId Already allowlisted by the resolver.
     * @param string $file
     * @param string $version
     * @return string
     */
    private function buildUrl($themeId, $file, $version)
    {
        // Defensive: only allow plain filenames, never paths.
        $file = basename($file);
        $url = $this->publicBaseUrl . '/' . rawurlencode($themeId) . '/' . rawurlencode($file);
        if ($version !== '') {
            $url .= '?v=' . rawurlencode($version);
        }
        return $url;
    }
}
