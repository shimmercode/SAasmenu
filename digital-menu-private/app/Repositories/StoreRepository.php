<?php
/**
 * Store Repository
 * PHP 7.4 compatible
 */

class StoreRepository
{
    /** @var PDO */
    private $db;

    /**
     * @param PDO $db
     */
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Find store by ID and user ID (ownership check).
     *
     * @param int $storeId
     * @param int $userId
     * @return array|null
     */
    public function findByIdAndUserId($storeId, $userId)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM stores WHERE id = :id AND user_id = :user_id LIMIT 1"
        );
        $stmt->execute(array(':id' => $storeId, ':user_id' => $userId));
        $store = $stmt->fetch();

        return $store ?: null;
    }

    /**
     * Find store by slug (public access).
     *
     * @param string $slug
     * @return array|null
     */
    public function findBySlug($slug)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM stores WHERE slug = :slug AND is_published = 1 LIMIT 1"
        );
        $stmt->execute(array(':slug' => $slug));
        $store = $stmt->fetch();

        return $store ?: null;
    }

    /**
     * Find all stores for a user.
     *
     * @param int $userId
     * @return array
     */
    public function findByUserId($userId)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM stores WHERE user_id = :user_id ORDER BY created_at DESC"
        );
        $stmt->execute(array(':user_id' => $userId));
        return $stmt->fetchAll();
    }

    /**
     * Create a new store.
     *
     * @param array $data
     * @return int|false Store ID or false
     */
    public function create(array $data)
    {
        $sql = "INSERT INTO stores (
            user_id, slug, name, description, phone, email, address,
            social_media, business_hours, currency_code, currency_symbol,
            numeral_system, locale, direction, is_published, show_prices,
            show_unavailable, selected_theme_id, theme_settings
        ) VALUES (
            :user_id, :slug, :name, :description, :phone, :email, :address,
            :social_media, :business_hours, :currency_code, :currency_symbol,
            :numeral_system, :locale, :direction, :is_published, :show_prices,
            :show_unavailable, :selected_theme_id, :theme_settings
        )";

        $stmt = $this->db->prepare($sql);

        $success = $stmt->execute(array(
            ':user_id' => $data['user_id'],
            ':slug' => $data['slug'],
            ':name' => $data['name'],
            ':description' => isset($data['description']) ? $data['description'] : null,
            ':phone' => isset($data['phone']) ? $data['phone'] : null,
            ':email' => isset($data['email']) ? $data['email'] : null,
            ':address' => isset($data['address']) ? $data['address'] : null,
            ':social_media' => isset($data['social_media']) ? json_encode($data['social_media']) : null,
            ':business_hours' => isset($data['business_hours']) ? json_encode($data['business_hours']) : null,
            ':currency_code' => isset($data['currency_code']) ? $data['currency_code'] : 'IRR',
            ':currency_symbol' => isset($data['currency_symbol']) ? $data['currency_symbol'] : 'تومان',
            ':numeral_system' => isset($data['numeral_system']) ? $data['numeral_system'] : 'persian',
            ':locale' => isset($data['locale']) ? $data['locale'] : 'fa-IR',
            ':direction' => isset($data['direction']) ? $data['direction'] : 'rtl',
            ':is_published' => isset($data['is_published']) ? (int) $data['is_published'] : 0,
            ':show_prices' => isset($data['show_prices']) ? (int) $data['show_prices'] : 1,
            ':show_unavailable' => isset($data['show_unavailable']) ? (int) $data['show_unavailable'] : 0,
            ':selected_theme_id' => isset($data['selected_theme_id']) ? $data['selected_theme_id'] : null,
            ':theme_settings' => isset($data['theme_settings']) ? json_encode($data['theme_settings']) : null,
        ));

        return $success ? (int) $this->db->lastInsertId() : false;
    }

    /**
     * Update a store.
     *
     * @param int $storeId
     * @param int $userId Owner's user ID (tenant isolation)
     * @param array $data
     * @return bool
     */
    public function update($storeId, $userId, array $data)
    {
        $fields = array();
        $params = array(':id' => $storeId, ':user_id' => $userId);

        $allowedFields = array(
            'name', 'description', 'phone', 'email', 'address',
            'social_media', 'business_hours', 'currency_code', 'currency_symbol',
            'numeral_system', 'locale', 'direction', 'is_published', 'show_prices',
            'show_unavailable', 'selected_theme_id', 'theme_settings',
            'logo_path', 'cover_image_path', 'qr_code_path'
        );

        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[] = $field . ' = :' . $field;

                if (in_array($field, array('social_media', 'business_hours', 'theme_settings')) && is_array($data[$field])) {
                    $params[':' . $field] = json_encode($data[$field]);
                } else {
                    $params[':' . $field] = $data[$field];
                }
            }
        }

        if (empty($fields)) {
            return false;
        }

        $fields[] = "updated_at = NOW()";

        $sql = "UPDATE stores SET " . implode(', ', $fields) . " WHERE id = :id AND user_id = :user_id";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute($params);
    }

    /**
     * Delete a store.
     *
     * @param int $storeId
     * @param int $userId
     * @return bool
     */
    public function delete($storeId, $userId)
    {
        $stmt = $this->db->prepare(
            "DELETE FROM stores WHERE id = :id AND user_id = :user_id"
        );
        return $stmt->execute(array(':id' => $storeId, ':user_id' => $userId));
    }

    /**
     * Check if slug is unique (excluding a specific store ID).
     *
     * @param string $slug
     * @param int|null $excludeId
     * @return bool
     */
    public function isSlugUnique($slug, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) FROM stores WHERE slug = :slug";
        $params = array(':slug' => $slug);

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params[':exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() === 0;
    }

    /**
     * Generate a unique slug from a name.
     *
     * @param string $name
     * @return string
     */
    public function generateUniqueSlug($name)
    {
        $baseSlug = $this->slugify($name);
        $slug = $baseSlug;
        $counter = 1;

        while (!$this->isSlugUnique($slug)) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Convert a string to a URL-safe slug.
     * Handles Persian/Arabic text by generating a random suffix.
     *
     * @param string $text
     * @return string
     */
    private function slugify($text)
    {
        // First try to extract Latin characters
        $latinOnly = preg_replace('/[^a-zA-Z0-9\s-]/', '', $text);
        $latinOnly = trim($latinOnly);
        $latinOnly = preg_replace('/[\s-]+/', '-', $latinOnly);
        $latinOnly = strtolower($latinOnly);

        // If we have Latin characters, use them
        if (strlen($latinOnly) > 0) {
            return $latinOnly;
        }

        // For Persian/Arabic-only names, generate a random slug
        // since Persian characters in URLs cause encoding issues
        return 'store-' . bin2hex(random_bytes(4));
    }
}
