<?php
/**
 * Product Service
 * PHP 7.4 compatible
 */

class ProductService
{
    /** @var ProductRepository */
    private $repo;

    /**
     * @param ProductRepository $repo
     */
    public function __construct(ProductRepository $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Validate product data.
     *
     * @param array $data
     * @return array|true
     */
    public function validate(array $data)
    {
        $errors = array();

        if (empty($data['name'])) {
            $errors[] = 'نام محصول الزامی است';
        }

        if (strlen($data['name']) > 200) {
            $errors[] = 'نام محصول نباید بیشتر از ۲۰۰ کاراکتر باشد';
        }

        if (!isset($data['price']) || !is_numeric($data['price']) || (int) $data['price'] < 0) {
            $errors[] = 'قیمت نامعتبر است';
        }

        if (isset($data['compare_at_price']) && (int) $data['compare_at_price'] < (int) $data['price']) {
            $errors[] = 'قیمت مقایسه‌ای باید بیشتر از قیمت فعلی باشد';
        }

        return empty($errors) ? true : $errors;
    }

    /**
     * Create a product.
     *
     * @param array $data
     * @return int|false
     */
    public function create(array $data)
    {
        $validation = $this->validate($data);

        if ($validation !== true) {
            return false;
        }

        return $this->repo->create($data);
    }

    /**
     * Update a product.
     *
     * @param int $productId
     * @param int $storeId
     * @param array $data
     * @return bool|array
     */
    public function update($productId, $storeId, array $data)
    {
        $product = $this->repo->findByIdAndStoreId($productId, $storeId);

        if (!$product) {
            return array('محصول یافت نشد');
        }

        $validation = $this->validate($data);

        if ($validation !== true) {
            return $validation;
        }

        return $this->repo->update($productId, $storeId, $data);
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
        return $this->repo->delete($productId, $storeId);
    }

    /**
     * Get product by ID.
     *
     * @param int $productId
     * @param int $storeId
     * @return array|null
     */
    public function getProduct($productId, $storeId)
    {
        return $this->repo->findByIdAndStoreId($productId, $storeId);
    }

    /**
     * Get all products for a category.
     *
     * @param int $categoryId
     * @param int $storeId
     * @return array
     */
    public function getCategoryProducts($categoryId, $storeId)
    {
        return $this->repo->findByCategoryId($categoryId, $storeId);
    }

    /**
     * Get all products for a store.
     *
     * @param int $storeId
     * @return array
     */
    public function getStoreProducts($storeId)
    {
        return $this->repo->findByStoreId($storeId);
    }

    /**
     * Get product images.
     *
     * @param int $productId
     * @return array
     */
    public function getProductImages($productId)
    {
        return $this->repo->getImages($productId);
    }

    /**
     * Add product image.
     *
     * @param array $data
     * @return int|false
     */
    public function addProductImage(array $data)
    {
        return $this->repo->addImage($data);
    }

    /**
     * Delete product image.
     *
     * @param int $imageId
     * @param int $productId
     * @return bool
     */
    public function deleteProductImage($imageId, $productId)
    {
        return $this->repo->deleteImage($imageId, $productId);
    }
}
