<?php
/**
 * MenuDataValidator — validates the normalized DTO before rendering.
 *
 * Provides safe fallbacks: invalid data is dropped or replaced, never rendered raw.
 * PHP 7.4 compatible.
 */
class MenuDataValidator
{
    /**
     * Validate a normalized menu DTO.
     *
     * @param array $menu
     * @return array{valid: bool, errors: string[], menu: array} Validated (possibly repaired) menu.
     */
    public static function validateMenu(array $menu)
    {
        $errors = array();
        $restaurant = isset($menu['restaurant']) && is_array($menu['restaurant']) ? $menu['restaurant'] : array();

        if (empty($restaurant['id'])) {
            $errors[] = 'restaurant.id is required';
            $restaurant['id'] = 'unknown';
        }
        if (empty($restaurant['name'])) {
            $errors[] = 'restaurant.name is required';
            $restaurant['name'] = 'رستوران';
        }
        if (!isset($restaurant['direction']) || !in_array($restaurant['direction'], array('rtl', 'ltr'), true)) {
            $restaurant['direction'] = 'rtl';
        }
        if (!isset($restaurant['locale']) || !is_string($restaurant['locale']) || $restaurant['locale'] === '') {
            $restaurant['locale'] = 'fa-IR';
        }
        if (!isset($restaurant['currency']) || !is_array($restaurant['currency'])) {
            $restaurant['currency'] = MenuDataNormalizer::normalizeCurrency(null);
        }
        foreach (array('logo', 'coverImage') as $imageKey) {
            if (isset($restaurant[$imageKey]) && $restaurant[$imageKey] !== null) {
                $restaurant[$imageKey] = MenuDataNormalizer::normalizeImage($restaurant[$imageKey]);
            }
        }

        $categories = isset($menu['categories']) && is_array($menu['categories']) ? $menu['categories'] : array();
        $cleanCategories = array();
        foreach ($categories as $category) {
            if (!is_array($category) || empty($category['id']) || empty($category['name'])) {
                $errors[] = 'category without id/name dropped';
                continue;
            }
            $products = isset($category['products']) && is_array($category['products']) ? $category['products'] : array();
            $cleanProducts = array();
            foreach ($products as $product) {
                if (!is_array($product) || empty($product['id']) || empty($product['name'])) {
                    $errors[] = 'product without id/name dropped';
                    continue;
                }
                if (!isset($product['price']) || !is_numeric($product['price']) || (float) $product['price'] < 0) {
                    $errors[] = 'product ' . $product['id'] . ' has invalid price; set to 0';
                    $product['price'] = 0;
                }
                if (isset($product['image']) && $product['image'] !== null) {
                    $product['image'] = MenuDataNormalizer::normalizeImage($product['image']);
                }
                $cleanProducts[] = $product;
            }
            $category['products'] = $cleanProducts;
            $cleanCategories[] = $category;
        }

        $menu['restaurant'] = $restaurant;
        $menu['categories'] = $cleanCategories;

        return array(
            'valid' => empty($errors),
            'errors' => $errors,
            'menu' => $menu,
        );
    }

    /**
     * Validate a theme id against the registry allowlist.
     *
     * @param mixed $themeId
     * @param ThemeRegistry $registry
     * @return bool
     */
    public static function isValidThemeId($themeId, ThemeRegistry $registry)
    {
        return is_string($themeId) && $registry->isActive($themeId);
    }
}
