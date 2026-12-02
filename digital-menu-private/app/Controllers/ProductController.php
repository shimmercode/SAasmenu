<?php
/**
 * Product Controller
 * PHP 7.4 compatible
 */

class ProductController extends BaseController
{
    /** @var ProductService */
    private $productService;
    /** @var ProductRepository */
    private $productRepo;
    /** @var StoreService */
    private $storeService;
    /** @var CategoryService */
    private $categoryService;

    public function __construct()
    {
        parent::__construct();
        $this->productRepo = new ProductRepository($this->db);
        $this->productService = new ProductService($this->productRepo);
        $this->storeService = new StoreService(new StoreRepository($this->db));
        $this->categoryService = new CategoryService(new CategoryRepository($this->db));
    }

    /**
     * List products for a category.
     */
    public function index($params)
    {
        if (!$this->auth->isAuthenticated()) {
            $this->redirect('/app/login');
            return;
        }

        $storeId = (int) $params['storeId'];
        $categoryId = (int) $params['categoryId'];

        $store = $this->storeService->getStore($storeId, $this->currentUser['id']);
        $category = $this->categoryService->getCategory($categoryId, $storeId);

        if (!$store || !$category) {
            $this->flash('error', 'یافت نشد');
            $this->redirect('/app/stores');
            return;
        }

        $products = $this->productService->getCategoryProducts($categoryId, $storeId);

        $this->render('products/index', array(
            'store' => $store,
            'category' => $category,
            'products' => $products,
            'csrf_token' => $this->csrf->generateToken(),
            'flash' => $this->getFlash(),
        ));
    }

    /**
     * Create a product.
     */
    public function store($params)
    {
        if (!$this->auth->isAuthenticated()) {
            $this->redirect('/app/login');
            return;
        }

        if (!$this->csrf->validateToken($this->post('_csrf_token'))) {
            $this->flash('error', 'درخواست نامعتبر است');
            $this->redirect('/app/stores/' . $params['storeId'] . '/categories/' . $params['categoryId'] . '/products');
            return;
        }

        $storeId = (int) $params['storeId'];
        $categoryId = (int) $params['categoryId'];

        $store = $this->storeService->getStore($storeId, $this->currentUser['id']);
        $category = $this->categoryService->getCategory($categoryId, $storeId);

        if (!$store || !$category) {
            $this->flash('error', 'یافت نشد');
            $this->redirect('/app/stores');
            return;
        }

        // Parse ingredients and allergens from comma-separated strings
        $ingredients = array_filter(array_map('trim', explode(',', $this->post('ingredients'))));
        $allergens = array_filter(array_map('trim', explode(',', $this->post('allergens'))));

        $data = array(
            'store_id' => $storeId,
            'category_id' => $categoryId,
            'name' => trim($this->post('name')),
            'description' => trim($this->post('description')),
            'price' => (int) $this->post('price'),
            'compare_at_price' => $this->post('compare_at_price') ? (int) $this->post('compare_at_price') : null,
            'ingredients' => $ingredients,
            'allergens' => $allergens,
            'is_available' => (int) $this->post('is_available'),
            'is_featured' => (int) $this->post('is_featured'),
            'is_new' => (int) $this->post('is_new'),
            'sort_order' => (int) $this->post('sort_order'),
        );

        $productId = $this->productService->create($data);

        if ($productId) {
            // Handle image uploads
            if (isset($_FILES['images']) && is_array($_FILES['images']['name'])) {
                $mediaService = new MediaService($this->db, $this->config);
                foreach ($_FILES['images']['name'] as $idx => $name) {
                    if (empty($name) || $_FILES['images']['error'][$idx] !== UPLOAD_ERR_OK) {
                        continue;
                    }
                    $singleFile = array(
                        'name' => $name,
                        'type' => $_FILES['images']['type'][$idx],
                        'tmp_name' => $_FILES['images']['tmp_name'][$idx],
                        'error' => $_FILES['images']['error'][$idx],
                        'size' => $_FILES['images']['size'][$idx],
                    );
                    $result = $mediaService->upload($singleFile, $storeId);
                    if ($result) {
                        $this->productService->addProductImage(array(
                            'product_id' => $productId,
                            'image_path' => $result['url'],
                            'sort_order' => $idx,
                        ));
                    }
                }
            }
            $this->flash('success', 'محصول با موفقیت ایجاد شد');
        } else {
            $this->flash('error', 'خطا در ایجاد محصول');
        }

        $this->redirect('/app/stores/' . $storeId . '/categories/' . $categoryId . '/products');
    }

    /**
     * Update a product.
     */
    public function update($params)
    {
        if (!$this->auth->isAuthenticated()) {
            $this->redirect('/app/login');
            return;
        }

        if (!$this->csrf->validateToken($this->post('_csrf_token'))) {
            $this->flash('error', 'درخواست نامعتبر است');
            $this->redirect('/app/stores/' . $params['storeId'] . '/categories/' . $params['categoryId'] . '/products');
            return;
        }

        $storeId = (int) $params['storeId'];

        // Verify store ownership before any operation
        $store = $this->storeService->getStore($storeId, $this->currentUser['id']);
        if (!$store) {
            $this->flash('error', 'یافت نشد');
            $this->redirect('/app/stores');
            return;
        }

        $categoryId = (int) $params['categoryId'];
        $productId = (int) $params['id'];

        $ingredients = array_filter(array_map('trim', explode(',', $this->post('ingredients'))));
        $allergens = array_filter(array_map('trim', explode(',', $this->post('allergens'))));

        $data = array(
            'name' => trim($this->post('name')),
            'description' => trim($this->post('description')),
            'price' => (int) $this->post('price'),
            'compare_at_price' => $this->post('compare_at_price') ? (int) $this->post('compare_at_price') : null,
            'ingredients' => $ingredients,
            'allergens' => $allergens,
            'is_available' => (int) $this->post('is_available'),
            'is_featured' => (int) $this->post('is_featured'),
            'is_new' => (int) $this->post('is_new'),
            'sort_order' => (int) $this->post('sort_order'),
        );

        $result = $this->productService->update($productId, $storeId, $data);

        if ($result === true) {
            $this->flash('success', 'محصول با موفقیت به‌روزرسانی شد');
        } else {
            $this->flash('error', is_array($result) ? implode('، ', $result) : 'خطا در به‌روزرسانی');
        }

        $this->redirect('/app/stores/' . $storeId . '/categories/' . $categoryId . '/products');
    }

    /**
     * Delete a product.
     */
    public function delete($params)
    {
        if (!$this->auth->isAuthenticated()) {
            $this->redirect('/app/login');
            return;
        }

        if (!$this->csrf->validateToken($this->post('_csrf_token'))) {
            $this->flash('error', 'درخواست نامعتبر است');
            $this->redirect('/app/stores/' . $params['storeId'] . '/categories/' . $params['categoryId'] . '/products');
            return;
        }

        $storeId = (int) $params['storeId'];

        // Verify store ownership before any operation
        $store = $this->storeService->getStore($storeId, $this->currentUser['id']);
        if (!$store) {
            $this->flash('error', 'یافت نشد');
            $this->redirect('/app/stores');
            return;
        }

        $categoryId = (int) $params['categoryId'];
        $productId = (int) $params['id'];

        if ($this->productService->delete($productId, $storeId)) {
            $this->flash('success', 'محصول با موفقیت حذف شد');
        } else {
            $this->flash('error', 'خطا در حذف محصول');
        }

        $this->redirect('/app/stores/' . $storeId . '/categories/' . $categoryId . '/products');
    }
}
