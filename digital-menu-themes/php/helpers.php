<?php
/**
 * helpers.php — escaping and formatting helpers for theme templates.
 *
 * PHP 7.4 compatible. No framework dependency.
 * All dynamic output in theme templates MUST go through e() / attr() / url().
 */

if (!function_exists('e')) {
    /**
     * Escape a value for HTML text/attribute context.
     *
     * @param mixed $value
     * @return string
     */
    function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('attr')) {
    /**
     * Escape a value for a double-quoted HTML attribute.
     *
     * @param mixed $value
     * @return string
     */
    function attr($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('url')) {
    /**
     * Validate and escape a URL. Only http(s), tel:, mailto: and relative URLs pass.
     * Anything else (javascript:, data:, vbscript:, protocol-relative to unknown host
     * is allowed only when relative) returns '#'.
     *
     * @param mixed $value
     * @return string
     */
    function url($value)
    {
        $raw = trim((string) $value);
        if ($raw === '') {
            return '#';
        }
        // Relative URLs (no scheme) are safe.
        if (strpos($raw, '/') === 0 || strpos($raw, '#') === 0 || strpos($raw, '?') === 0) {
            return htmlspecialchars($raw, ENT_QUOTES, 'UTF-8');
        }
        $scheme = strtolower((string) parse_url($raw, PHP_URL_SCHEME));
        $allowed = array('http', 'https', 'tel', 'mailto');
        if (!in_array($scheme, $allowed, true)) {
            return '#';
        }
        return htmlspecialchars($raw, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('is_safe_image_url')) {
    /**
     * Check whether a value is a safe image URL/path (http(s) or relative, no data:).
     *
     * @param mixed $value
     * @return bool
     */
    function is_safe_image_url($value)
    {
        $raw = trim((string) $value);
        if ($raw === '') {
            return false;
        }
        if (strpos($raw, '/') === 0 || strpos($raw, './') === 0 || strpos($raw, '../') === 0) {
            return true;
        }
        // Bare relative paths (no scheme, no colon before first slash).
        $colon = strpos($raw, ':');
        $slash = strpos($raw, '/');
        if ($colon === false || ($slash !== false && $slash < $colon)) {
            return true;
        }
        $scheme = strtolower((string) parse_url($raw, PHP_URL_SCHEME));
        return in_array($scheme, array('http', 'https'), true);
    }
}

if (!function_exists('format_price')) {
    /**
     * Format a price for display. Persian numerals + currency symbol when configured.
     *
     * @param float|int $amount
     * @param array $currency CurrencyConfig DTO
     * @return string
     */
    function format_price($amount, array $currency)
    {
        $symbol = isset($currency['symbol']) ? (string) $currency['symbol'] : '';
        $numeralSystem = isset($currency['numeralSystem']) ? (string) $currency['numeralSystem'] : 'persian';
        $number = number_format((float) $amount, 0, '.', ',');
        if ($numeralSystem === 'persian') {
            $number = strtr($number, array(
                '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
                '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹',
                ',' => '٬',
            ));
        }
        return trim($number . ' ' . $symbol);
    }
}

if (!function_exists('to_persian_digits')) {
    /**
     * Convert Latin digits to Persian digits.
     *
     * @param string $value
     * @return string
     */
    function to_persian_digits($value)
    {
        return strtr((string) $value, array(
            '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
            '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹',
        ));
    }
}

if (!function_exists('theme_data_attr')) {
    /**
     * Render a data-* attribute safely (JSON-encoded, attribute-escaped).
     *
     * @param string $name
     * @param mixed $value
     * @return string
     */
    function theme_data_attr($name, $value)
    {
        $json = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json === false) {
            $json = 'null';
        }
        return 'data-' . $name . '="' . htmlspecialchars($json, ENT_QUOTES, 'UTF-8') . '"';
    }
}
