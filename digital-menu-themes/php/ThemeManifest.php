<?php
/**
 * ThemeManifest — typed view over a theme's theme.json manifest.
 *
 * PHP 7.4 compatible.
 */
class ThemeManifest
{
    /** @var array */
    private $data;

    /**
     * @param array $data Decoded theme.json contents.
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Load a manifest from disk.
     *
     * @param string $themeDir Absolute path to the theme directory.
     * @return ThemeManifest|null Null when missing/invalid.
     */
    public static function fromDirectory($themeDir)
    {
        $file = rtrim($themeDir, '/\\') . DIRECTORY_SEPARATOR . 'theme.json';
        if (!is_file($file)) {
            return null;
        }
        $raw = file_get_contents($file);
        if ($raw === false) {
            return null;
        }
        $decoded = json_decode($raw, true);
        if (!is_array($decoded) || empty($decoded['id'])) {
            return null;
        }
        return new self($decoded);
    }

    /** @return string */
    public function id()
    {
        return (string) $this->data['id'];
    }

    /** @return string */
    public function name()
    {
        return isset($this->data['name']) ? (string) $this->data['name'] : $this->id();
    }

    /** @return string */
    public function description()
    {
        return isset($this->data['description']) ? (string) $this->data['description'] : '';
    }

    /** @return string */
    public function version()
    {
        return isset($this->data['version']) ? (string) $this->data['version'] : '0.0.0';
    }

    /** @return string */
    public function status()
    {
        return isset($this->data['status']) ? (string) $this->data['status'] : 'draft';
    }

    /** @return bool */
    public function isActive()
    {
        return $this->status() === 'active';
    }

    /** @return string */
    public function direction()
    {
        return isset($this->data['direction']) ? (string) $this->data['direction'] : 'rtl';
    }

    /** @return array */
    public function supports()
    {
        return isset($this->data['supports']) && is_array($this->data['supports'])
            ? $this->data['supports']
            : array();
    }

    /** @return bool */
    public function supportsFeature($feature)
    {
        $supports = $this->supports();
        return !empty($supports[$feature]);
    }

    /** @return array */
    public function assets()
    {
        return isset($this->data['assets']) && is_array($this->data['assets'])
            ? $this->data['assets']
            : array('css' => 'index.css', 'js' => 'index.js');
    }

    /** @return array */
    public function configSchema()
    {
        return isset($this->data['configSchema']) && is_array($this->data['configSchema'])
            ? $this->data['configSchema']
            : array();
    }

    /** @return array */
    public function defaultConfig()
    {
        return isset($this->data['defaultConfig']) && is_array($this->data['defaultConfig'])
            ? $this->data['defaultConfig']
            : array();
    }

    /** @return array Full raw manifest data. */
    public function toArray()
    {
        return $this->data;
    }
}
