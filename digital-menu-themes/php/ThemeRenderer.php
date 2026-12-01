<?php
/**
 * ThemeRenderer — renders a theme's PHP views with the normalized context.
 *
 * Uses output buffering. Templates receive: $menu, $theme (manifest), $config,
 * $assets, $themeDir. No database access happens here.
 * PHP 7.4 compatible.
 */
class ThemeRenderer
{
    /** @var string Absolute path to src/themes. */
    private $themesRoot;

    /** @var ThemeAssetManager */
    private $assets;

    /**
     * @param string $themesRoot
     * @param ThemeAssetManager $assets
     */
    public function __construct($themesRoot, ThemeAssetManager $assets)
    {
        $this->themesRoot = rtrim($themesRoot, '/\\');
        $this->assets = $assets;
    }

    /**
     * Render the full menu page for a theme.
     *
     * @param ThemeManifest $manifest Already resolved + allowlisted.
     * @param array $menu Normalized + validated DTO.
     * @param array $config Validated theme config.
     * @return string Full HTML document.
     */
    public function renderMenu(ThemeManifest $manifest, array $menu, array $config)
    {
        $themeDir = $this->themesRoot . DIRECTORY_SEPARATOR . $manifest->id();
        $entry = $themeDir . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'menu.php';
        if (!is_file($entry)) {
            return $this->renderFallback($manifest, $menu, 'Theme view not found.');
        }

        $theme = $manifest;
        $assets = $this->assets;
        $themeDir = $themeDir;

        ob_start();
        try {
            include $entry;
            $html = (string) ob_get_clean();
        } catch (Exception $ex) {
            ob_end_clean();
            return $this->renderFallback($manifest, $menu, 'Theme rendering failed.');
        } catch (Throwable $ex) {
            ob_end_clean();
            return $this->renderFallback($manifest, $menu, 'Theme rendering failed.');
        }
        return $html;
    }

    /**
     * Render a partial view (used by themes for dialogs/cart fragments).
     *
     * @param ThemeManifest $manifest
     * @param string $viewName Plain filename, e.g. 'product-dialog.php'.
     * @param array $context Extra variables for the partial.
     * @return string
     */
    public function renderPartial(ThemeManifest $manifest, $viewName, array $context)
    {
        $themeDir = $this->themesRoot . DIRECTORY_SEPARATOR . $manifest->id();
        $file = $themeDir . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . basename($viewName);
        if (!is_file($file)) {
            return '';
        }
        $theme = $manifest;
        $assets = $this->assets;
        $menu = isset($context['menu']) ? $context['menu'] : array();
        $config = isset($context['config']) ? $context['config'] : array();
        extract($context, EXTR_SKIP);
        ob_start();
        try {
            include $file;
            return (string) ob_get_clean();
        } catch (Exception $ex) {
            ob_end_clean();
            return '';
        } catch (Throwable $ex) {
            ob_end_clean();
            return '';
        }
    }

    /**
     * Minimal safe fallback page (never leaks internals).
     *
     * @param ThemeManifest $manifest
     * @param array $menu
     * @param string $reason
     * @return string
     */
    private function renderFallback(ThemeManifest $manifest, array $menu, $reason)
    {
        $restaurant = isset($menu['restaurant']) ? $menu['restaurant'] : array();
        $name = isset($restaurant['name']) ? (string) $restaurant['name'] : 'Menu';
        $direction = isset($restaurant['direction']) ? (string) $restaurant['direction'] : 'rtl';
        $lang = isset($restaurant['locale']) ? (string) $restaurant['locale'] : 'fa-IR';
        $lang = str_replace('_', '-', $lang);
        return '<!DOCTYPE html><html lang="' . e($lang) . '" dir="' . e($direction) . '">'
            . '<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
            . '<title>' . e($name) . '</title></head><body>'
            . '<main><h1>' . e($name) . '</h1><p>' . e($reason) . '</p></main>'
            . '</body></html>';
    }
}
