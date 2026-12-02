<?php
/**
 * Global Helper Functions
 * PHP 7.4 compatible
 */

/**
 * Escape HTML output.
 *
 * @param string|null $value
 * @return string
 */
function e($value)
{
    if ($value === null) {
        return '';
    }
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Format price with Persian numerals.
 *
 * @param int $price
 * @param string $symbol Currency symbol (default: تومان)
 * @param string $numeralSystem 'persian' or 'latin'
 * @return string
 */
function format_price($price, $symbol = 'تومان', $numeralSystem = 'persian')
{
    $formatted = number_format((int) $price, 0, '.', ',');

    if ($numeralSystem === 'persian') {
        $formatted = to_persian_digits($formatted);
    }

    return $formatted . ' ' . $symbol;
}

/**
 * Convert Latin digits to Persian digits.
 *
 * @param string $text
 * @return string
 */
function to_persian_digits($text)
{
    $persianDigits = array('۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹');
    return str_replace(range(0, 9), $persianDigits, (string) $text);
}

/**
 * Generate a CSRF token input field.
 *
 * @param string $token
 * @return string
 */
function csrf_field($token)
{
    return '<input type="hidden" name="_csrf_token" value="' . e($token) . '">';
}

/**
 * Get a flash message from session.
 *
 * @return array|null
 */
function get_flash()
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Check if current user is authenticated.
 *
 * @return bool
 */
function is_authenticated()
{
    return isset($_SESSION['user_id']);
}

/**
 * Get current user data from session.
 *
 * @return array|null
 */
function current_user()
{
    if (!is_authenticated()) {
        return null;
    }

    return array(
        'id' => $_SESSION['user_id'],
        'email' => $_SESSION['user_email'],
        'name' => $_SESSION['user_name'],
        'role' => $_SESSION['user_role'],
    );
}

/**
 * Generate a URL path.
 *
 * @param string $path
 * @return string
 */
function url($path)
{
    $config = require __DIR__ . '/../../config/config.php';
    return rtrim($config['app_url'], '/') . '/' . ltrim($path, '/');
}

/**
 * Get asset URL.
 *
 * @param string $path
 * @return string
 */
function asset($path)
{
    return '/app/assets/' . ltrim($path, '/');
}

/**
 * Truncate text with ellipsis.
 *
 * @param string $text
 * @param int $length
 * @return string
 */
function str_truncate($text, $length = 100)
{
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    return mb_substr($text, 0, $length) . '...';
}

/**
 * Check if a string is valid JSON.
 *
 * @param string $string
 * @return bool
 */
function is_valid_json($string)
{
    json_decode($string);
    return json_last_error() === JSON_ERROR_NONE;
}

/**
 * Get a value from a JSON string.
 *
 * @param string $json
 * @param string $key
 * @param mixed $default
 * @return mixed
 */
function json_get($json, $key, $default = null)
{
    $data = json_decode($json, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        return $default;
    }
    return isset($data[$key]) ? $data[$key] : $default;
}

/**
 * Format a date in Persian calendar (simplified).
 *
 * @param string $datetime
 * @return string
 */
function format_date($datetime)
{
    if (empty($datetime)) {
        return '';
    }

    $timestamp = strtotime($datetime);
    if ($timestamp === false) {
        return $datetime;
    }

    // For now, use Gregorian with Persian digits
    // A full implementation would use a Persian calendar library
    $date = date('Y/m/d', $timestamp);
    return to_persian_digits($date);
}

/**
 * Generate a random string.
 *
 * @param int $length
 * @return string
 */
function random_string($length = 32)
{
    return bin2hex(random_bytes($length / 2));
}

/**
 * Check if request is POST.
 *
 * @return bool
 */
function is_post()
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Get POST value with default.
 *
 * @param string $key
 * @param mixed $default
 * @return mixed
 */
function post($key, $default = null)
{
    return isset($_POST[$key]) ? $_POST[$key] : $default;
}

/**
 * Get GET value with default.
 *
 * @param string $key
 * @param mixed $default
 * @return mixed
 */
function get($key, $default = null)
{
    return isset($_GET[$key]) ? $_GET[$key] : $default;
}

/**
 * Redirect to URL.
 *
 * @param string $url
 * @return void
 */
function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

/**
 * Dump and die (development only).
 *
 * @param mixed $data
 * @return void
 */
function dd($data)
{
    echo '<pre>';
    var_dump($data);
    echo '</pre>';
    exit;
}
