<?php
/**
 * Category Repository
 * PHP 7.4 compatible
 */

class CategoryRepository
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
     * Find category by ID with store ownership check.
     *
     * @param int $categoryId
     * @param int $storeId
     * @return array|null
     */
    public function findByIdAndStoreId($categoryId, $storeId)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM categories WHERE id = :id AND store_id = :store_id LIMIT 1"
        );
        $stmt->execute(array(':id' => $categoryId, ':store_id' => $storeId));
        $category = $stmt->fetch();

        return $category ?: null;
    }

    /**
     * Find all categories for a store.
     *
     * @param int $storeId
     * @return array
     */
    public function findByStoreId($storeId)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM categories WHERE store_id = :store_id ORDER BY sort_order ASC, id ASC"
        );
        $stmt->execute(array(':store_id' => $storeId));
        return $stmt->fetchAll();
    }

    /**
     * Create a new category.
     *
     * @param array $data
     * @return int|false Category ID or false
     */
    public function create(array $data)
    {
        $sql = "INSERT INTO categories (store_id, name, description, image_path, sort_order, is_visible)
                VALUES (:store_id, :name, :description, :image_path, :sort_order, :is_visible)";

        $stmt = $this->db->prepare($sql);

        $success = $stmt->execute(array(
            ':store_id' => $data['store_id'],
            ':name' => $data['name'],
            ':description' => isset($data['description']) ? $data['description'] : null,
            ':image_path' => isset($data['image_path']) ? $data['image_path'] : null,
            ':sort_order' => isset($data['sort_order']) ? (int) $data['sort_order'] : 0,
            ':is_visible' => isset($data['is_visible']) ? (int) $data['is_visible'] : 1,
        ));

        return $success ? (int) $this->db->lastInsertId() : false;
    }

    /**
     * Update a category.
     *
     * @param int $categoryId
     * @param int $storeId Store ID (tenant isolation)
     * @param array $data
     * @return bool
     */
    public function update($categoryId, $storeId, array $data)
    {
        $fields = array();
        $params = array(':id' => $categoryId, ':store_id' => $storeId);

        $allowedFields = array('name', 'description', 'image_path', 'sort_order', 'is_visible');

        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[] = $field . ' = :' . $field;
                $params[':' . $field] = $data[$field];
            }
        }

        if (empty($fields)) {
            return false;
        }

        $fields[] = "updated_at = NOW()";

        $sql = "UPDATE categories SET " . implode(', ', $fields) . " WHERE id = :id AND store_id = :store_id";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute($params);
    }

    /**
     * Delete a category.
     *
     * @param int $categoryId
     * @param int $storeId
     * @return bool
     */
    public function delete($categoryId, $storeId)
    {
        $stmt = $this->db->prepare(
            "DELETE FROM categories WHERE id = :id AND store_id = :store_id"
        );
        return $stmt->execute(array(':id' => $categoryId, ':store_id' => $storeId));
    }

    /**
     * Reorder categories (update sort_order for all categories in a store).
     *
     * @param int $storeId
     * @param array $categoryIds Ordered array of category IDs
     * @return bool
     */
    public function reorder($storeId, array $categoryIds)
    {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare(
                "UPDATE categories SET sort_order = :sort_order WHERE id = :id AND store_id = :store_id"
            );

            foreach ($categoryIds as $index => $categoryId) {
                $stmt->execute(array(
                    ':sort_order' => $index,
                    ':id' => $categoryId,
                    ':store_id' => $storeId,
                ));
            }

            $this->db->commit();
            return true;
        } catch (PDOException $e) {
            $this->db->rollBack();
            return false;
        }
    }
}
