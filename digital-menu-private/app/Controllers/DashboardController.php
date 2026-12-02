<?php
/**
 * Dashboard Controller
 * PHP 7.4 compatible
 */

class DashboardController extends BaseController
{
    /**
     * Dashboard home.
     *
     * @return void
     */
    public function index()
    {
        if (!$this->auth->isAuthenticated()) {
            $this->redirect('/app/login');
            return;
        }

        $user = $this->currentUser;

        // Get user's stores
        $stmt = $this->db->prepare(
            "SELECT * FROM stores WHERE user_id = :user_id ORDER BY created_at DESC"
        );
        $stmt->execute(array(':user_id' => $user['id']));
        $stores = $stmt->fetchAll();

        $this->render('dashboard/index', array(
            'user' => $user,
            'stores' => $stores,
            'csrf_token' => $this->csrf->generateToken(),
            'flash' => $this->getFlash(),
        ));
    }
}
