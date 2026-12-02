<?php
/**
 * Media Controller — Image Upload Handler
 * PHP 7.4 compatible
 */

class MediaController extends BaseController
{
    /** @var MediaService */
    private $mediaService;
    /** @var StoreService */
    private $storeService;

    public function __construct()
    {
        parent::__construct();
        $this->mediaService = new MediaService($this->db, $this->config);
        $this->storeService = new StoreService(new StoreRepository($this->db));
    }

    /**
     * Upload an image for a store.
     * Route: POST /app/stores/:storeId/media
     */
    public function upload($params)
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

        // Verify ownership
        $store = $this->storeService->getStore($storeId, $this->currentUser['id']);
        if (!$store) {
            $this->json(array('error' => 'فروشگاه یافت نشد'), 404);
            return;
        }

        // Check if file was uploaded
        if (!isset($_FILES['image']) || !is_array($_FILES['image'])) {
            $this->json(array('error' => 'فایلی ارسال نشده است'), 400);
            return;
        }

        $result = $this->mediaService->upload($_FILES['image'], $storeId);

        if ($result === false) {
            $this->json(array('error' => 'آپلود نامعتبر است. فقط فرمت‌های JPG، PNG و WebP تا حجم ۵ مگابایت مجاز هستند.'), 400);
            return;
        }

        $this->json(array(
            'success' => true,
            'id' => $result['id'],
            'url' => $result['url'],
            'width' => $result['width'],
            'height' => $result['height'],
        ));
    }

    /**
     * Delete a media file.
     * Route: POST /app/stores/:storeId/media/:id/delete
     */
    public function delete($params)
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
        $mediaId = (int) $params['id'];

        // Verify store ownership
        $store = $this->storeService->getStore($storeId, $this->currentUser['id']);
        if (!$store) {
            $this->json(array('error' => 'فروشگاه یافت نشد'), 404);
            return;
        }

        if ($this->mediaService->delete($mediaId, $storeId)) {
            $this->json(array('success' => true));
        } else {
            $this->json(array('error' => 'خطا در حذف فایل'), 500);
        }
    }
}
