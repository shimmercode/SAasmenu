<?php
/**
 * QR Controller
 * PHP 7.4 compatible
 */

class QrController extends BaseController
{
    /** @var StoreService */
    private $storeService;

    public function __construct()
    {
        parent::__construct();
        $this->storeService = new StoreService(new StoreRepository($this->db));
    }

    /**
     * QR code management page.
     */
    public function index()
    {
        if (!$this->auth->isAuthenticated()) {
            $this->redirect('/app/login');
            return;
        }

        $stores = $this->storeService->getUserStores($this->currentUser['id']);

        // Get QR codes for stores
        $qrCodes = array();
        foreach ($stores as $store) {
            $stmt = $this->db->prepare("SELECT * FROM qr_codes WHERE store_id = :store_id LIMIT 1");
            $stmt->execute(array(':store_id' => $store['id']));
            $qrCodes[$store['id']] = $stmt->fetch();
        }

        $this->render('qr/index', array(
            'stores' => $stores,
            'qr_codes' => $qrCodes,
            'csrf_token' => $this->csrf->generateToken(),
            'flash' => $this->getFlash(),
        ));
    }

    /**
     * Generate QR code for a store.
     */
    public function generate()
    {
        if (!$this->auth->isAuthenticated()) {
            $this->redirect('/app/login');
            return;
        }

        if (!$this->csrf->validateToken($this->post('_csrf_token'))) {
            $this->flash('error', 'درخواست نامعتبر است');
            $this->redirect('/app/qr');
            return;
        }

        $storeId = (int) $this->post('store_id');
        $store = $this->storeService->getStore($storeId, $this->currentUser['id']);

        if (!$store) {
            $this->flash('error', 'فروشگاه یافت نشد');
            $this->redirect('/app/qr');
            return;
        }

        // Generate public URL
        $appUrl = rtrim($this->config['app_url'], '/');
        $publicUrl = $appUrl . '/menu/' . $store['slug'];

        // Check if QR already exists
        $stmt = $this->db->prepare("SELECT id FROM qr_codes WHERE store_id = :store_id LIMIT 1");
        $stmt->execute(array(':store_id' => $storeId));
        $existing = $stmt->fetch();

        if ($existing) {
            // Update existing QR
            $stmt = $this->db->prepare(
                "UPDATE qr_codes SET public_url = :public_url, qr_data = :qr_data, updated_at = NOW()
                 WHERE store_id = :store_id"
            );
            $stmt->execute(array(
                ':public_url' => $publicUrl,
                ':qr_data' => $publicUrl,
                ':store_id' => $storeId,
            ));
        } else {
            // Insert new QR
            $stmt = $this->db->prepare(
                "INSERT INTO qr_codes (store_id, public_url, qr_data, format, size)
                 VALUES (:store_id, :public_url, :qr_data, 'png', 300)"
            );
            $stmt->execute(array(
                ':store_id' => $storeId,
                ':public_url' => $publicUrl,
                ':qr_data' => $publicUrl,
            ));
        }

        $this->flash('success', 'QR Code با موفقیت ایجاد شد');
        $this->redirect('/app/qr');
    }

    /**
     * Download QR code for a store.
     */
    public function download($params)
    {
        if (!$this->auth->isAuthenticated()) {
            $this->redirect('/app/login');
            return;
        }

        $storeId = (int) $params['id'];

        // Verify ownership
        $store = $this->storeService->getStore($storeId, $this->currentUser['id']);
        if (!$store) {
            $this->flash('error', 'فروشگاه یافت نشد');
            $this->redirect('/app/qr');
            return;
        }

        $format = $this->get('format') ?: 'png';
        $size = (int) ($this->get('size') ?: 300);

        // Validate format
        if (!in_array($format, array('png', 'svg'))) {
            $format = 'png';
        }

        // Clamp size
        $size = max(100, min($size, 1200));

        // Generate QR code on-the-fly
        $appUrl = rtrim($this->config['app_url'], '/');
        $publicUrl = $appUrl . '/menu/' . $store['slug'];

        $qr = new QrGenerator();

        // Determine if this is a download (attachment) or inline display
        $download = $this->get('download') === '1';

        if ($format === 'svg') {
            $content = $qr->generateSvg($publicUrl, $size);
            header('Content-Type: image/svg+xml; charset=utf-8');
            if ($download) {
                header('Content-Disposition: attachment; filename="qr-' . $store['slug'] . '.svg"');
            }
            echo $content;
            exit;
        }

        // PNG
        $content = $qr->generatePng($publicUrl, $size);
        if ($content === false) {
            $this->flash('error', 'GD Library برای تولید QR PNG فعال نیست');
            $this->redirect('/app/qr');
            return;
        }

        header('Content-Type: image/png');
        if ($download) {
            header('Content-Disposition: attachment; filename="qr-' . $store['slug'] . '.png"');
        }
        header('Content-Length: ' . strlen($content));
        echo $content;
        exit;
    }
}
