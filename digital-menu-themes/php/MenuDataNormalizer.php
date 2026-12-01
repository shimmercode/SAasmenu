<?php
/**
 * MenuDataNormalizer — converts raw SaaS data into the public menu DTO.
 *
 * This is the single mapping point between the (future) SaaS core and themes.
 * Uses an explicit allowlist: sensitive/internal fields never reach templates.
 * Accepts snake_case or camelCase raw keys. PHP 7.4 compatible.
 */
class MenuDataNormalizer
{
    /**
     * Normalize a full menu.
     *
     * @param array $rawRestaurant Raw restaurant array/object-as-array.
     * @param array $rawCategories Raw categories (products may be nested).
     * @param array $rawProducts Optional flat product list (grouped by categoryId).
     * @param array $menuSettings Menu settings (themeId, orderingEnabled, ...).
     * @return array Canonical DTO (see contracts/menu-data.schema.json).
     */
    public static function normalizeMenu(array $rawRestaurant, array $rawCategories, array $rawProducts, array $menuSettings)
    {
        $restaurant = self::normalizeRestaurant($rawRestaurant);
        $categories = self::normalizeCategories($rawCategories, $rawProducts);

        $featured = array();
        foreach ($categories as $category) {
            foreach ($category['products'] as $product) {
                if (!empty($product['isFeatured'])) {
                    $featured[] = $product;
                }
            }
        }

        return array(
            'id' => $restaurant['id'] . '-menu',
            'restaurant' => $restaurant,
            'categories' => $categories,
            'featuredProducts' => $featured,
            'settings' => self::normalizeSettings($menuSettings),
        );
    }

    /**
     * @param array $raw
     * @return array
     */
    public static function normalizeRestaurant(array $raw)
    {
        $currency = self::normalizeCurrency(self::pick($raw, array('currency')));
        return array(
            'id' => (string) self::pick($raw, array('id', 'restaurant_id', 'uuid'), ''),
            'name' => (string) self::pick($raw, array('name', 'title'), ''),
            'slug' => self::pickString($raw, array('slug')),
            'logo' => self::normalizeImage(self::pick($raw, array('logo', 'logo_url', 'logo_path'))),
            'coverImage' => self::normalizeImage(self::pick($raw, array('cover_image', 'cover', 'banner'))),
            'description' => self::pickString($raw, array('description', 'bio')),
            'address' => self::pickString($raw, array('address', 'location')),
            'phone' => self::pickString($raw, array('phone', 'tel', 'mobile')),
            'openingHours' => self::normalizeOpeningHours(self::pick($raw, array('opening_hours', 'work_hours'))),
            'socialLinks' => self::normalizeSocialLinks(self::pick($raw, array('social_links', 'socials'))),
            'currency' => $currency,
            'locale' => (string) self::pick($raw, array('locale', 'lang'), 'fa-IR'),
            'direction' => self::pick($raw, array('direction', 'dir'), 'rtl') === 'ltr' ? 'ltr' : 'rtl',
        );
    }

    /**
     * @param array $rawCategories
     * @param array $rawProducts
     * @return array
     */
    public static function normalizeCategories(array $rawCategories, array $rawProducts)
    {
        // Index flat products by category id (when provided separately).
        $productsByCategory = array();
        foreach ($rawProducts as $rawProduct) {
            if (!is_array($rawProduct)) {
                continue;
            }
            $categoryId = (string) self::pick($rawProduct, array('category_id', 'categoryId'), '');
            if ($categoryId !== '') {
                $productsByCategory[$categoryId][] = $rawProduct;
            }
        }

        $categories = array();
        foreach ($rawCategories as $rawCategory) {
            if (!is_array($rawCategory)) {
                continue;
            }
            $id = (string) self::pick($rawCategory, array('id', 'category_id'), '');
            if ($id === '') {
                continue;
            }
            $nested = self::pick($rawCategory, array('products', 'items'));
            $rawProductList = is_array($nested) ? $nested : array();
            if (isset($productsByCategory[$id])) {
                $rawProductList = array_merge($rawProductList, $productsByCategory[$id]);
            }

            $products = array();
            foreach ($rawProductList as $rawProduct) {
                if (!is_array($rawProduct)) {
                    continue;
                }
                $product = self::normalizeProduct($rawProduct, $id);
                if ($product !== null) {
                    $products[] = $product;
                }
            }
            self::sortByOrder($products);

            $categories[] = array(
                'id' => $id,
                'name' => (string) self::pick($rawCategory, array('name', 'title'), ''),
                'description' => self::pickString($rawCategory, array('description')),
                'image' => self::normalizeImage(self::pick($rawCategory, array('image', 'image_url'))),
                'sortOrder' => (int) self::pick($rawCategory, array('sort_order', 'sortOrder', 'order'), 0),
                'isVisible' => (bool) self::pick($rawCategory, array('is_visible', 'isVisible', 'visible'), true),
                'products' => $products,
            );
        }
        self::sortByOrder($categories);
        return $categories;
    }

    /**
     * @param array $raw
     * @param string $categoryId
     * @return array|null Null when the product has no usable id/name.
     */
    public static function normalizeProduct(array $raw, $categoryId)
    {
        $id = (string) self::pick($raw, array('id', 'product_id'), '');
        $name = (string) self::pick($raw, array('name', 'title'), '');
        if ($id === '' || $name === '') {
            return null;
        }
        $price = (float) self::pick($raw, array('price', 'amount'), 0);
        $compareAt = self::pick($raw, array('compare_at_price', 'compareAtPrice', 'old_price', 'discount_price'));
        $image = self::normalizeImage(self::pick($raw, array('image', 'image_url', 'photo')));
        $description = self::pickString($raw, array('description'));
        $options = self::pick($raw, array('options', 'variants'));
        $allergens = self::pick($raw, array('allergens'));

        return array(
            'id' => $id,
            'categoryId' => (string) self::pick($raw, array('category_id', 'categoryId'), $categoryId),
            'name' => $name,
            'description' => $description === null ? '' : $description,
            'image' => $image,
            'price' => $price,
            'compareAtPrice' => $compareAt === null ? null : (float) $compareAt,
            'isAvailable' => (bool) self::pick($raw, array('is_available', 'isAvailable', 'available', 'in_stock'), true),
            'isFeatured' => (bool) self::pick($raw, array('is_featured', 'isFeatured', 'featured'), false),
            'isNew' => (bool) self::pick($raw, array('is_new', 'isNew', 'new'), false),
            'allergens' => is_array($allergens) ? array_values(array_filter(array_map('strval', $allergens))) : array(),
            'options' => is_array($options) ? $options : array(),
            'sortOrder' => (int) self::pick($raw, array('sort_order', 'sortOrder', 'order'), 0),
        );
    }

    /**
     * @param mixed $raw
     * @return array
     */
    public static function normalizeCurrency($raw)
    {
        $default = array(
            'code' => 'IRR',
            'symbol' => 'تومان',
            'displayName' => 'تومان',
            'minorUnit' => 0,
            'numeralSystem' => 'persian',
        );
        if (is_string($raw) && $raw !== '') {
            $default['code'] = $raw;
            return $default;
        }
        if (!is_array($raw)) {
            return $default;
        }
        return array(
            'code' => (string) self::pick($raw, array('code'), $default['code']),
            'symbol' => (string) self::pick($raw, array('symbol'), $default['symbol']),
            'displayName' => self::pickString($raw, array('displayName', 'display_name')),
            'minorUnit' => (int) self::pick($raw, array('minorUnit', 'minor_unit'), 0),
            'numeralSystem' => self::pick($raw, array('numeralSystem', 'numeral_system'), 'persian') === 'latin' ? 'latin' : 'persian',
        );
    }

    /**
     * @param mixed $raw
     * @return array|null ImageAsset DTO or null.
     */
    public static function normalizeImage($raw)
    {
        if ($raw === null || $raw === '') {
            return null;
        }
        if (is_string($raw)) {
            if (!is_safe_image_url($raw)) {
                return null;
            }
            return array('src' => $raw, 'alt' => '');
        }
        if (is_array($raw)) {
            $src = (string) self::pick($raw, array('src', 'url', 'path'), '');
            if ($src === '' || !is_safe_image_url($src)) {
                return null;
            }
            $image = array('src' => $src, 'alt' => (string) self::pick($raw, array('alt'), ''));
            $width = self::pick($raw, array('width'));
            $height = self::pick($raw, array('height'));
            if (is_numeric($width)) {
                $image['width'] = (int) $width;
            }
            if (is_numeric($height)) {
                $image['height'] = (int) $height;
            }
            return $image;
        }
        return null;
    }

    /**
     * @param mixed $raw
     * @return array
     */
    private static function normalizeOpeningHours($raw)
    {
        if (!is_array($raw)) {
            return array();
        }
        $hours = array();
        foreach ($raw as $entry) {
            if (!is_array($entry)) {
                continue;
            }
            $hours[] = array(
                'day' => (string) self::pick($entry, array('day'), ''),
                'open' => (string) self::pick($entry, array('open'), ''),
                'close' => (string) self::pick($entry, array('close'), ''),
            );
        }
        return $hours;
    }

    /**
     * @param mixed $raw
     * @return array Only http(s) links survive.
     */
    private static function normalizeSocialLinks($raw)
    {
        if (!is_array($raw)) {
            return array();
        }
        $links = array();
        foreach ($raw as $entry) {
            if (!is_array($entry)) {
                continue;
            }
            $urlValue = (string) self::pick($entry, array('url'), '');
            $scheme = strtolower((string) parse_url($urlValue, PHP_URL_SCHEME));
            if (!in_array($scheme, array('http', 'https'), true)) {
                continue;
            }
            $links[] = array(
                'label' => (string) self::pick($entry, array('label', 'name'), ''),
                'url' => $urlValue,
            );
        }
        return $links;
    }

    /**
     * @param array $raw
     * @return array
     */
    private static function normalizeSettings(array $raw)
    {
        return array(
            'themeId' => (string) self::pick($raw, array('themeId', 'theme_id'), ''),
            'themeConfig' => is_array(self::pick($raw, array('themeConfig', 'theme_config'))) ? self::pick($raw, array('themeConfig', 'theme_config')) : array(),
            'orderingEnabled' => (bool) self::pick($raw, array('orderingEnabled', 'ordering_enabled'), false),
            'showPrices' => (bool) self::pick($raw, array('showPrices', 'show_prices'), true),
            'showUnavailableProducts' => (bool) self::pick($raw, array('showUnavailableProducts', 'show_unavailable_products'), true),
        );
    }

    /**
     * Pick the first present key from a list.
     *
     * @param array $raw
     * @param string[] $keys
     * @param mixed $default
     * @return mixed
     */
    private static function pick(array $raw, array $keys, $default = null)
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $raw)) {
                return $raw[$key];
            }
        }
        return $default;
    }

    /**
     * @param array $raw
     * @param string[] $keys
     * @return string|null
     */
    private static function pickString(array $raw, array $keys)
    {
        $value = self::pick($raw, $keys);
        if ($value === null) {
            return null;
        }
        $value = trim((string) $value);
        return $value === '' ? null : $value;
    }

    /**
     * Sort a list of DTOs by sortOrder (stable for equal orders).
     *
     * @param array $list Passed by reference.
     */
    private static function sortByOrder(array &$list)
    {
        $decorated = array();
        foreach ($list as $index => $item) {
            $decorated[] = array(
                'order' => isset($item['sortOrder']) ? (int) $item['sortOrder'] : 0,
                'index' => $index,
                'item' => $item,
            );
        }
        usort($decorated, function ($a, $b) {
            if ($a['order'] === $b['order']) {
                return $a['index'] - $b['index'];
            }
            return $a['order'] - $b['order'];
        });
        $list = array();
        foreach ($decorated as $entry) {
            $list[] = $entry['item'];
        }
    }
}
