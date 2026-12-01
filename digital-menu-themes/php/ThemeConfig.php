<?php
/**
 * ThemeConfig — validates per-restaurant theme configuration.
 *
 * Only keys declared in the theme's configSchema are kept; unknown keys are
 * dropped. Values are type-checked against the schema's declared type.
 * PHP 7.4 compatible.
 */
class ThemeConfig
{
    /**
     * Merge defaults with user config, keeping only schema-declared keys.
     *
     * @param ThemeManifest $manifest
     * @param array $userConfig Raw per-restaurant config (untrusted).
     * @return array Validated config.
     */
    public static function resolve(ThemeManifest $manifest, array $userConfig)
    {
        $schema = $manifest->configSchema();
        $defaults = $manifest->defaultConfig();
        $resolved = array();

        // Start from defaults (only schema-declared keys).
        foreach ($defaults as $key => $value) {
            if (isset($schema[$key])) {
                $resolved[$key] = $value;
            }
        }

        // Overlay user values that are declared and type-correct.
        foreach ($userConfig as $key => $value) {
            if (!isset($schema[$key])) {
                continue; // Unknown key: drop.
            }
            $rule = $schema[$key];
            if (self::valueMatchesRule($value, $rule)) {
                $resolved[$key] = $value;
            }
        }

        return $resolved;
    }

    /**
     * @param mixed $value
     * @param array $rule Schema rule for the key (type/enum/pattern).
     * @return bool
     */
    private static function valueMatchesRule($value, array $rule)
    {
        $type = isset($rule['type']) ? (string) $rule['type'] : 'string';
        if ($type === 'boolean' && !is_bool($value)) {
            return false;
        }
        if ($type === 'string' && !is_string($value)) {
            return false;
        }
        if ($type === 'number' && !is_numeric($value)) {
            return false;
        }
        if ($type === 'integer' && !is_int($value)) {
            return false;
        }
        if (isset($rule['enum']) && is_array($rule['enum']) && !in_array($value, $rule['enum'], true)) {
            return false;
        }
        if (isset($rule['pattern']) && is_string($value)) {
            if (preg_match('/' . $rule['pattern'] . '/', $value) !== 1) {
                return false;
            }
        }
        return true;
    }
}
