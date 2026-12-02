<?php
/**
 * Store Service
 * PHP 7.4 compatible
 */

class StoreService
{
    /** @var StoreRepository */
    private $repo;

    /**
     * @param StoreRepository $repo
     */
    public function __construct(StoreRepository $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Validate store creation data.
     *
     * @param array $data
     * @return array|true True if valid, array of errors if invalid
     */
    public function validate(array $data)
    {
        $errors = array();

        if (empty($data['name'])) {
            $errors[] = 'نام فروشگاه الزامی است';
        }

        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'ایمیل نامعتبر است';
        }

        if (!empty($data['phone']) && !preg_match('/^[0-9+\-\s()]{10,20}$/', $data['phone'])) {
            $errors[] = 'شماره تلفن نامعتبر است';
        }

        $validDirections = array('rtl', 'ltr');
        if (!empty($data['direction']) && !in_array($data['direction'], $validDirections)) {
            $errors[] = 'جهت نمایش نامعتبر است';
        }

        $validNumeralSystems = array('persian', 'latin');
        if (!empty($data['numeral_system']) && !in_array($data['numeral_system'], $validNumeralSystems)) {
            $errors[] = 'سیستم اعداد نامعتبر است';
        }

        return empty($errors) ? true : $errors;
    }

    /**
     * Create a new store.
     *
     * @param array $data
     * @return int|false Store ID or false
     */
    public function create(array $data)
    {
        $validation = $this->validate($data);

        if ($validation !== true) {
            return false;
        }

        // Generate unique slug
        $data['slug'] = $this->repo->generateUniqueSlug($data['name']);

        return $this->repo->create($data);
    }

    /**
     * Update a store.
     *
     * @param int $storeId
     * @param int $userId
     * @param array $data
     * @return bool|array True on success, array of errors on failure
     */
    public function update($storeId, $userId, array $data)
    {
        // Verify ownership
        $store = $this->repo->findByIdAndUserId($storeId, $userId);

        if (!$store) {
            return array('فروشگاه یافت نشد یا دسترسی ندارید');
        }

        $validation = $this->validate($data);

        if ($validation !== true) {
            return $validation;
        }

        return $this->repo->update($storeId, $userId, $data);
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
        return $this->repo->delete($storeId, $userId);
    }

    /**
     * Get store by ID with ownership check.
     *
     * @param int $storeId
     * @param int $userId
     * @return array|null
     */
    public function getStore($storeId, $userId)
    {
        return $this->repo->findByIdAndUserId($storeId, $userId);
    }

    /**
     * Get all stores for a user.
     *
     * @param int $userId
     * @return array
     */
    public function getUserStores($userId)
    {
        return $this->repo->findByUserId($userId);
    }

    /**
     * Get store by slug (public access).
     *
     * @param string $slug
     * @return array|null
     */
    public function getStoreBySlug($slug)
    {
        return $this->repo->findBySlug($slug);
    }
}
