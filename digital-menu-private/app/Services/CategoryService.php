<?php
/**
 * Category Service
 * PHP 7.4 compatible
 */

class CategoryService
{
    /** @var CategoryRepository */
    private $repo;

    /**
     * @param CategoryRepository $repo
     */
    public function __construct(CategoryRepository $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Validate category data.
     *
     * @param array $data
     * @return array|true
     */
    public function validate(array $data)
    {
        $errors = array();

        if (empty($data['name'])) {
            $errors[] = 'نام دسته‌بندی الزامی است';
        }

        if (strlen($data['name']) > 200) {
            $errors[] = 'نام دسته‌بندی نباید بیشتر از ۲۰۰ کاراکتر باشد';
        }

        return empty($errors) ? true : $errors;
    }

    /**
     * Create a category.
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
     * Update a category.
     *
     * @param int $categoryId
     * @param int $storeId
     * @param array $data
     * @return bool|array
     */
    public function update($categoryId, $storeId, array $data)
    {
        $category = $this->repo->findByIdAndStoreId($categoryId, $storeId);

        if (!$category) {
            return array('دسته‌بندی یافت نشد');
        }

        $validation = $this->validate($data);

        if ($validation !== true) {
            return $validation;
        }

        return $this->repo->update($categoryId, $storeId, $data);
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
        return $this->repo->delete($categoryId, $storeId);
    }

    /**
     * Get category by ID.
     *
     * @param int $categoryId
     * @param int $storeId
     * @return array|null
     */
    public function getCategory($categoryId, $storeId)
    {
        return $this->repo->findByIdAndStoreId($categoryId, $storeId);
    }

    /**
     * Get all categories for a store.
     *
     * @param int $storeId
     * @return array
     */
    public function getStoreCategories($storeId)
    {
        return $this->repo->findByStoreId($storeId);
    }

    /**
     * Reorder categories.
     *
     * @param int $storeId
     * @param array $categoryIds
     * @return bool
     */
    public function reorder($storeId, array $categoryIds)
    {
        return $this->repo->reorder($storeId, $categoryIds);
    }
}
