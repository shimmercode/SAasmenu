<?php
/**
 * Store Controller
 * PHP 7.4 compatible
 */

class StoreController extends BaseController
{
    /** @var StoreService */
    private $storeService;

    /** @var StoreRepository */
    private $storeRepo;

    /**
     * Constructor.
     */
    public function __construct()
    {
        parent::__construct();
        $this->storeRepo = new StoreRepository($this->db);
        $this->storeService = new StoreService($this->storeRepo);
    }

    /**
     * List all stores for the current user.
     *
     * @return void
     */
    public function index()
    {
        if (!$this->auth->isAuthenticated()) {
            $this->redirect('/app/login');
            return;
        }

        $stores = $this->storeService->getUserStores($this->currentUser['id']);

        $this->render('stores/index', array(
            'stores' => $stores,
            'csrf_token' => $this->csrf->generateToken(),
            'flash' => $this->getFlash(),
        ));
    }

    /**
     * Show create store form.
     *
     * @return void
     */
    public function create()
    {
        if (!$this->auth->isAuthenticated()) {
            $this->redirect('/app/login');
            return;
        }

        $this->render('stores/create', array(
            'csrf_token' => $this->csrf->generateToken(),
            'flash' => $this->getFlash(),
        ));
    }

    /**
     * Process store creation.
     *
     * @return void
     */
    public function store()
    {
        if (!$this->auth->isAuthenticated()) {
            $this->redirect('/app/login');
            return;
        }

        // Validate CSRF
        if (!$this->csrf->validateToken($this->post('_csrf_token'))) {
            $this->flash('error', 'درخواست نامعتبر است');
            $this->redirect('/app/stores/create');
            return;
        }

        $data = array(
            'user_id' => $this->currentUser['id'],
            'name' => trim($this->post('name')),
            'description' => trim($this->post('description')),
            'phone' => trim($this->post('phone')),
            'email' => trim($this->post('email')),
            'address' => trim($this->post('address')),
            'currency_code' => $this->post('currency_code') ?: 'IRR',
            'currency_symbol' => $this->post('currency_symbol') ?: 'تومان',
            'numeral_system' => $this->post('numeral_system') ?: 'persian',
            'locale' => $this->post('locale') ?: 'fa-IR',
            'direction' => $this->post('direction') ?: 'rtl',
            'is_published' => (int) $this->post('is_published'),
            'show_prices' => (int) $this->post('show_prices'),
            'show_unavailable' => (int) $this->post('show_unavailable'),
        );

        $storeId = $this->storeService->create($data);

        if ($storeId) {
            $this->flash('success', 'فروشگاه با موفقیت ایجاد شد');
            $this->redirect('/app/stores/' . $storeId . '/edit');
        } else {
            $this->flash('error', 'خطا در ایجاد فروشگاه');
            $this->redirect('/app/stores/create');
        }
    }

    /**
     * Show edit store form.
     *
     * @param array $params Route parameters
     * @return void
     */
    public function edit($params)
    {
        if (!$this->auth->isAuthenticated()) {
            $this->redirect('/app/login');
            return;
        }

        $storeId = (int) $params['id'];
        $store = $this->storeService->getStore($storeId, $this->currentUser['id']);

        if (!$store) {
            $this->flash('error', 'فروشگاه یافت نشد');
            $this->redirect('/app/stores');
            return;
        }

        $this->render('stores/edit', array(
            'store' => $store,
            'csrf_token' => $this->csrf->generateToken(),
            'flash' => $this->getFlash(),
        ));
    }

    /**
     * Process store update.
     *
     * @param array $params Route parameters
     * @return void
     */
    public function update($params)
    {
        if (!$this->auth->isAuthenticated()) {
            $this->redirect('/app/login');
            return;
        }

        // Validate CSRF
        if (!$this->csrf->validateToken($this->post('_csrf_token'))) {
            $this->flash('error', 'درخواست نامعتبر است');
            $this->redirect('/app/stores/' . $params['id'] . '/edit');
            return;
        }

        $storeId = (int) $params['id'];

        $data = array(
            'name' => trim($this->post('name')),
            'description' => trim($this->post('description')),
            'phone' => trim($this->post('phone')),
            'email' => trim($this->post('email')),
            'address' => trim($this->post('address')),
            'currency_code' => $this->post('currency_code') ?: 'IRR',
            'currency_symbol' => $this->post('currency_symbol') ?: 'تومان',
            'numeral_system' => $this->post('numeral_system') ?: 'persian',
            'locale' => $this->post('locale') ?: 'fa-IR',
            'direction' => $this->post('direction') ?: 'rtl',
            'is_published' => (int) $this->post('is_published'),
            'show_prices' => (int) $this->post('show_prices'),
            'show_unavailable' => (int) $this->post('show_unavailable'),
        );

        $result = $this->storeService->update($storeId, $this->currentUser['id'], $data);

        if ($result === true) {
            $this->flash('success', 'فروشگاه با موفقیت به‌روزرسانی شد');
            $this->redirect('/app/stores/' . $storeId . '/edit');
        } else {
            $this->flash('error', is_array($result) ? implode('، ', $result) : 'خطا در به‌روزرسانی');
            $this->redirect('/app/stores/' . $storeId . '/edit');
        }
    }

    /**
     * Process store deletion.
     *
     * @param array $params Route parameters
     * @return void
     */
    public function delete($params)
    {
        if (!$this->auth->isAuthenticated()) {
            $this->redirect('/app/login');
            return;
        }

        // Validate CSRF
        if (!$this->csrf->validateToken($this->post('_csrf_token'))) {
            $this->flash('error', 'درخواست نامعتبر است');
            $this->redirect('/app/stores');
            return;
        }

        $storeId = (int) $params['id'];

        if ($this->storeService->delete($storeId, $this->currentUser['id'])) {
            $this->flash('success', 'فروشگاه با موفقیت حذف شد');
        } else {
            $this->flash('error', 'خطا در حذف فروشگاه');
        }

        $this->redirect('/app/stores');
    }
}
