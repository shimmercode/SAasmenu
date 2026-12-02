<?php
/**
 * Product Repository
 * PHP 7.4 compatible
 */

class ProductRepository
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
     * Find product by ID with store ownership check.
     *
     * @param int $productId
     * @param int $storeId
     * @return array|null
     */
    public function findByIdAndStoreId($productId, $storeId)
    {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.name as category_name
             FROM products p
             INNER JOIN categories c ON p.category_id = c.id
             WHERE p.id = :id AND p.store_id = :store_id
             LIMIT 1"
        );
        $stmt->execute(array(':id' => $productId, ':store_id' => $storeId));
        $product = $stmt->fetch();

        return $product ?: null;
    }

    /**
     * Find all products for a category.
     *
     * @param int $categoryId
     * @param int $storeId
     * @return array
     */
    public function findByCategoryId($categoryId, $storeId)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM products
             WHERE category_id = :category_id AND store_id = :store_id
             ORDER BY sort_order ASC, id ASC"
        );
        $stmt->execute(array(':category_id' => $categoryId, ':store_id' => $storeId));
        return $stmt->fetchAll();
    }

    /**
     * Find all products for a store.
     *
     * @param int $storeId
     * @return array
     */
    public function findByStoreId($storeId)
    {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.name as category_name
             FROM products p
             INNER JOIN categories c ON p.category_id = c.id
             WHERE p.store_id = :store_id
             ORDER BY c.sort_order ASC, p.sort_order ASC, p.id ASC"
        );
        $stmt->execute(array(':store_id' => $storeId));
        return $stmt->fetchAll();
    }

    /**
     * Create a new product.
     *
     * @param array $data
     * @return int|false Product ID or false
     */
    public function create(array $data)
    {
        $sql = "INSERT INTO products (
            store_id, category_id, name, description, price, compare_at_price,
            image_path, ingredients, allergens, is_available, is_featured, is_new, sort_order
        ) VALUES (
            :store_id, :category_id, :name, :description, :price, :compare_at_price,
            :image_path, :ingredients, :allergens, :is_available, :is_featured, :is_new, :sort_order
        )";

        $stmt = $this->db->prepare($sql);

        $success = $stmt->execute(array(
            ':store_id' => $data['store_id'],
            ':category_id' => $data['category_id'],
            ':name' => $data['name'],
            ':description' => isset($data['description']) ? $data['description'] : null,
            ':price' => (int) $data['price'],
            ':compare_at_price' => isset($data['compare_at_price']) ? (int) $data['compare_at_price'] : null,
            ':image_path' => isset($data['image_path']) ? $data['image_path'] : null,
            ':ingredients' => isset($data['ingredients']) ? json_encode($data['ingredients']) : null,
            ':allergens' => isset($data['allergens']) ? json_encode($data['allergens']) : null,
            ':is_available' => isset($data['is_available']) ? (int) $data['is_available'] : 1,
            ':is_featured' => isset($data['is_featured']) ? (int) $data['is_featured'] : 0,
            ':is_new' => isset($data['is_new']) ? (int) $data['is_new'] : 0,
            ':sort_order' => isset($data['sort_order']) ? (int) $data['sort_order'] : 0,
        ));

        return $success ? (int) $this->db->lastInsertId() : false;
    }

    /**
     * Update a product.
     *
     * @param int $productId
     * @param int $storeId Store ID (tenant isolation)
     * @param array $data
     * @return bool
     */
    public function update($productId, $storeId, array $data)
    {
        $fields = array();
        $params = array(':id' => $productId, ':store_id' => $storeId);

        $allowedFields = array(
            'name', 'description', 'price', 'compare_at_price', 'image_path',
            'ingredients', 'allergens', 'is_available', 'is_featured', 'is_new', 'sort_order'
        );

        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[] = $field . ' = :' . $field;

                if (in_array($field, array('ingredients', 'allergens')) && is_array($data[$field])) {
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

        $sql = "UPDATE products SET " . implode(', ', $fields) . " WHERE id = :id AND store_id = :store_id";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute($params);
    }

    /**
     * Delete a product.
     *
     * @param int $productId
     * @param int $storeId
     * @return bool
     */
    public function delete($productId, $storeId)
    {
        $stmt = $this->db->prepare(
            "DELETE FROM products WHERE id = :id AND store_id = :store_id"
        );
        return $stmt->execute(array(':id' => $productId, ':store_id' => $storeId));
    }

    /**
     * Get product images (gallery).
     *
     * @param int $productId
     * @return array
     */
    public function getImages($productId)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM product_images WHERE product_id = :product_id ORDER BY sort_order ASC"
        );
        $stmt->execute(array(':product_id' => $productId));
        return $stmt->fetchAll();
    }

    /**
     * Add product image.
     *
     * @param array $data
     * @return int|false
     */
    public function addImage(array $data)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO product_images (product_id, image_path, alt_text, sort_order)
             VALUES (:product_id, :image_path, :alt_text, :sort_order)"
        );

        $success = $stmt->execute(array(
            ':product_id' => $data['product_id'],
            ':image_path' => $data['image_path'],
            ':alt_text' => isset($data['alt_text']) ? $data['alt_text'] : null,
            ':sort_order' => isset($data['sort_order']) ? (int) $data['sort_order'] : 0,
        ));

        return $success ? (int) $this->db->lastInsertId() : false;
    }

    /**
     * Delete product image.
     *
     * @param int $imageId
     * @param int $productId
     * @return bool
     */
    public function deleteImage($imageId, $productId)
    {
        $stmt = $this->db->prepare(
            "DELETE FROM product_images WHERE id = :id AND product_id = :product_id"
        );
        return $stmt->execute(array(':id' => $imageId, ':product_id' => $productId));
    }
}
