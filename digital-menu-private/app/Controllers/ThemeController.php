<?php
/**
 * Theme Controller
 * PHP 7.4 compatible
 */

class ThemeController extends BaseController
{
    /** @var StoreService */
    private $storeService;

    public function __construct()
    {
        parent::__construct();
        $this->storeService = new StoreService(new StoreRepository($this->db));
    }

    /**
     * List available themes.
     */
    public function index()
    {
        if (!$this->auth->isAuthenticated()) {
            $this->redirect('/app/login');
            return;
        }

        // Get available themes from database
        $stmt = $this->db->prepare("SELECT * FROM themes WHERE is_active = 1 ORDER BY id ASC");
        $stmt->execute();
        $themes = $stmt->fetchAll();

        $stores = $this->storeService->getUserStores($this->currentUser['id']);

        $this->render('themes/index', array(
            'themes' => $themes,
            'stores' => $stores,
            'csrf_token' => $this->csrf->generateToken(),
            'flash' => $this->getFlash(),
        ));
    }

    /**
     * Select a theme for a store.
     */
    public function select()
    {
        if (!$this->auth->isAuthenticated()) {
            $this->redirect('/app/login');
            return;
        }

        if (!$this->csrf->validateToken($this->post('_csrf_token'))) {
            $this->flash('error', 'درخواست نامعتبر است');
            $this->redirect('/app/themes');
            return;
        }

        $storeId = (int) $this->post('store_id');
        $themeId = $this->post('theme_id');

        $store = $this->storeService->getStore($storeId, $this->currentUser['id']);

        if (!$store) {
            $this->flash('error', 'فروشگاه یافت نشد');
            $this->redirect('/app/themes');
            return;
        }

        // Verify theme exists
        $stmt = $this->db->prepare("SELECT id FROM themes WHERE id = :id AND is_active = 1 LIMIT 1");
        $stmt->execute(array(':id' => $themeId));

        if (!$stmt->fetch()) {
            $this->flash('error', 'قالب نامعتبر است');
            $this->redirect('/app/themes');
            return;
        }

        // Update store's selected theme
        $this->storeService->update($storeId, $this->currentUser['id'], array(
            'selected_theme_id' => $themeId,
        ));

        $this->flash('success', 'قالب با موفقیت انتخاب شد');
        $this->redirect('/app/themes');
    }
}
