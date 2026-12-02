<?php
/**
 * formatPrice — Shared price formatter (PHP 7.4)
 * Identical output to JS formatPrice() in shared/components/format.js
 *
 * Input: integer price in Iranian Toman
 * Output: Persian-formatted string with thousands separator + "تومان"
 */
function formatPrice($price) {
    if (!is_numeric($price)) return '—';
    $price = (int) $price;
    // Persian digits mapping
    $persianDigits = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
    // Format with thousands separator
    $formatted = number_format($price, 0, '.', ',');
    // Replace Latin digits with Persian
    $result = '';
    for ($i = 0; $i < strlen($formatted); $i++) {
        $ch = $formatted[$i];
        if ($ch >= '0' && $ch <= '9') {
            $result .= $persianDigits[(int)$ch];
        } elseif ($ch === ',') {
            $result .= '٬'; // Persian thousands separator
        } else {
            $result .= $ch;
        }
    }
    return $result . ' تومان';
}

/**
 * formatPriceLatin — Latin-digit variant
 */
function formatPriceLatin($price) {
    if (!is_numeric($price)) return '—';
    return number_format((int)$price) . ' Toman';
}

/**
 * toPersianDigits — Convert Latin digits to Persian
 */
function toPersianDigits($str) {
    $map = ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴',
            '5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹'];
    return strtr((string)$str, $map);
}

/**
 * toLatinDigits — Convert Persian digits to Latin
 */
function toLatinDigits($str) {
    $map = ['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4',
            '۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9'];
    return strtr((string)$str, $map);
}
