<?php
/**
 * ThemeEngine — the single integration entry point for the SaaS core.
 *
 * Pipeline: resolve theme (allowlisted) → normalize data → validate → validate
 * config → render. Pure function of its inputs; no DB, no globals, no routing.
 * PHP 7.4 compatible.
 */
class ThemeEngine
{
    /** @var ThemeRegistry */
    private $registry;

    /** @var ThemeResolver */
    private $resolver;

    /** @var ThemeRenderer */
    private $renderer;

    /** @var ThemeAssetManager */
    private $assets;

    /**
     * @param string $themesRoot Absolute path to src/themes.
     * @param string $publicThemesDir Absolute path to public/themes (built assets).
     * @param string $publicBaseUrl URL prefix for built assets, e.g. '/themes'.
     * @param string $defaultThemeId Fallback theme id.
     */
    public function __construct($themesRoot, $publicThemesDir, $publicBaseUrl, $defaultThemeId)
    {
        $this->registry = new ThemeRegistry($themesRoot);
        $this->resolver = new ThemeResolver($this->registry, $defaultThemeId);
        $this->assets = new ThemeAssetManager($publicThemesDir, $publicBaseUrl);
        $this->renderer = new ThemeRenderer($themesRoot, $this->assets);
    }

    /**
     * Render a public menu.
     *
     * @param array $rawRestaurant Raw restaurant data from the SaaS core.
     * @param array $rawCategories Raw categories (products nested or flat via $rawProducts).
     * @param array $rawProducts Optional flat product list.
     * @param mixed $themeId Selected theme id (untrusted; allowlisted here).
     * @param array $themeConfig Per-restaurant theme config (validated).
     * @param array $menuSettings Menu settings.
     * @return string Full HTML document.
     */
    public function render(array $rawRestaurant, array $rawCategories, array $rawProducts, $themeId, array $themeConfig, array $menuSettings)
    {
        $manifest = $this->resolver->resolve($themeId);
        if ($manifest === null) {
            // No active theme at all: minimal safe page.
            $name = isset($rawRestaurant['name']) ? (string) $rawRestaurant['name'] : 'Menu';
            return '<!DOCTYPE html><html lang="fa" dir="rtl"><head><meta charset="utf-8">'
                . '<meta name="viewport" content="width=device-width, initial-scale=1">'
                . '<title>' . e($name) . '</title></head><body><main><h1>' . e($name)
                . '</h1><p>Menu unavailable.</p></main></body></html>';
        }

        $menuSettings['themeId'] = $manifest->id();
        $menu = MenuDataNormalizer::normalizeMenu($rawRestaurant, $rawCategories, $rawProducts, $menuSettings);
        $validation = MenuDataValidator::validateMenu($menu);
        $menu = $validation['menu'];

        $config = ThemeConfig::resolve($manifest, $themeConfig);
        $menu['settings']['themeConfig'] = $config;

        return $this->renderer->renderMenu($manifest, $menu, $config);
    }

    /** @return ThemeRegistry */
    public function registry()
    {
        return $this->registry;
    }

    /** @return ThemeAssetManager */
    public function assets()
    {
        return $this->assets;
    }
}
