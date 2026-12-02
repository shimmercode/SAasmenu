<?php
/**
 * Category Controller
 * PHP 7.4 compatible
 */

class CategoryController extends BaseController
{
    /** @var CategoryService */
    private $categoryService;
    /** @var CategoryRepository */
    private $categoryRepo;
    /** @var StoreService */
    private $storeService;

    public function __construct()
    {
        parent::__construct();
        $this->categoryRepo = new CategoryRepository($this->db);
        $this->categoryService = new CategoryService($this->categoryRepo);
        $this->storeService = new StoreService(new StoreRepository($this->db));
    }

    /**
     * List categories for a store.
     */
    public function index($params)
    {
        if (!$this->auth->isAuthenticated()) {
            $this->redirect('/app/login');
            return;
        }

        $storeId = (int) $params['storeId'];
        $store = $this->storeService->getStore($storeId, $this->currentUser['id']);

        if (!$store) {
            $this->flash('error', 'فروشگاه یافت نشد');
            $this->redirect('/app/stores');
            return;
        }

        $categories = $this->categoryService->getStoreCategories($storeId);

        $this->render('categories/index', array(
            'store' => $store,
            'categories' => $categories,
            'csrf_token' => $this->csrf->generateToken(),
            'flash' => $this->getFlash(),
        ));
    }

    /**
     * Create a category.
     */
    public function store($params)
    {
        if (!$this->auth->isAuthenticated()) {
            $this->redirect('/app/login');
            return;
        }

        if (!$this->csrf->validateToken($this->post('_csrf_token'))) {
            $this->flash('error', 'درخواست نامعتبر است');
            $this->redirect('/app/stores/' . $params['storeId'] . '/categories');
            return;
        }

        $storeId = (int) $params['storeId'];
        $store = $this->storeService->getStore($storeId, $this->currentUser['id']);

        if (!$store) {
            $this->flash('error', 'فروشگاه یافت نشد');
            $this->redirect('/app/stores');
            return;
        }

        $data = array(
            'store_id' => $storeId,
            'name' => trim($this->post('name')),
            'description' => trim($this->post('description')),
            'sort_order' => (int) $this->post('sort_order'),
            'is_visible' => (int) $this->post('is_visible'),
        );

        $categoryId = $this->categoryService->create($data);

        if ($categoryId) {
            $this->flash('success', 'دسته‌بندی با موفقیت ایجاد شد');
        } else {
            $this->flash('error', 'خطا در ایجاد دسته‌بندی');
        }

        $this->redirect('/app/stores/' . $storeId . '/categories');
    }

    /**
     * Update a category.
     */
    public function update($params)
    {
        if (!$this->auth->isAuthenticated()) {
            $this->redirect('/app/login');
            return;
        }

        if (!$this->csrf->validateToken($this->post('_csrf_token'))) {
            $this->flash('error', 'درخواست نامعتبر است');
            $this->redirect('/app/stores/' . $params['storeId'] . '/categories');
            return;
        }

        $storeId = (int) $params['storeId'];

        // Verify store ownership before any operation
        $store = $this->storeService->getStore($storeId, $this->currentUser['id']);
        if (!$store) {
            $this->flash('error', 'فروشگاه یافت نشد');
            $this->redirect('/app/stores');
            return;
        }

        $categoryId = (int) $params['id'];

        $data = array(
            'name' => trim($this->post('name')),
            'description' => trim($this->post('description')),
            'sort_order' => (int) $this->post('sort_order'),
            'is_visible' => (int) $this->post('is_visible'),
        );

        $result = $this->categoryService->update($categoryId, $storeId, $data);

        if ($result === true) {
            $this->flash('success', 'دسته‌بندی با موفقیت به‌روزرسانی شد');
        } else {
            $this->flash('error', is_array($result) ? implode('، ', $result) : 'خطا در به‌روزرسانی');
        }

        $this->redirect('/app/stores/' . $storeId . '/categories');
    }

    /**
     * Delete a category.
     */
    public function delete($params)
    {
        if (!$this->auth->isAuthenticated()) {
            $this->redirect('/app/login');
            return;
        }

        if (!$this->csrf->validateToken($this->post('_csrf_token'))) {
            $this->flash('error', 'درخواست نامعتبر است');
            $this->redirect('/app/stores/' . $params['storeId'] . '/categories');
            return;
        }

        $storeId = (int) $params['storeId'];

        // Verify store ownership before any operation
        $store = $this->storeService->getStore($storeId, $this->currentUser['id']);
        if (!$store) {
            $this->flash('error', 'فروشگاه یافت نشد');
            $this->redirect('/app/stores');
            return;
        }

        $categoryId = (int) $params['id'];

        if ($this->categoryService->delete($categoryId, $storeId)) {
            $this->flash('success', 'دسته‌بندی با موفقیت حذف شد');
        } else {
            $this->flash('error', 'خطا در حذف دسته‌بندی');
        }

        $this->redirect('/app/stores/' . $storeId . '/categories');
    }

    /**
     * Reorder categories.
     */
    public function reorder($params)
    {
        if (!$this->auth->isAuthenticated()) {
            $this->json(array('error' => 'Unauthorized'), 401);
            return;
        }

        if (!$this->csrf->validateToken($this->post('_csrf_token'))) {
            $this->json(array('error' => 'Invalid CSRF token'), 403);
            return;
        }

        $storeId = (int) $params['storeId'];

        // Verify store ownership
        $store = $this->storeService->getStore($storeId, $this->currentUser['id']);
        if (!$store) {
            $this->json(array('error' => 'فروشگاه یافت نشد'), 404);
            return;
        }

        $categoryIds = json_decode($this->post('category_ids'), true);

        if (!is_array($categoryIds)) {
            $this->json(array('error' => 'Invalid data'), 400);
            return;
        }

        if ($this->categoryService->reorder($storeId, $categoryIds)) {
            $this->json(array('success' => true));
        } else {
            $this->json(array('error' => 'Reorder failed'), 500);
        }
    }
}
