<?php
/**
 * Base Controller
 * PHP 7.4 compatible
 */

class BaseController
{
    /** @var PDO */
    protected $db;

    /** @var array */
    protected $config;

    /** @var AuthService */
    protected $auth;

    /** @var CsrfProtection */
    protected $csrf;

    /** @var array|null */
    protected $currentUser;

    /**
     * Constructor.
     */
    public function __construct()
    {
        $bootstrap = require __DIR__ . '/../../bootstrap.php';
        $this->db = $bootstrap['db'];
        $this->config = $bootstrap['config'];
        $this->auth = new AuthService($this->db, $this->config);
        $this->csrf = new CsrfProtection($this->config['csrf_token_name']);
        $this->currentUser = $this->auth->currentUser();
    }

    /**
     * Render a view.
     *
     * @param string $view
     * @param array $data
     * @return void
     */
    protected function render($view, array $data = array())
    {
        extract($data);
        $viewPath = __DIR__ . '/../Views/' . $view . '.php';

        if (!file_exists($viewPath)) {
            http_response_code(500);
            echo 'View not found: ' . $view;
            return;
        }

        require $viewPath;
    }

    /**
     * Redirect to a URL.
     *
     * @param string $url
     * @return void
     */
    protected function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }

    /**
     * Return JSON response.
     *
     * @param array $data
     * @param int $statusCode
     * @return void
     */
    protected function json(array $data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Get POST data.
     *
     * @param string|null $key
     * @return mixed
     */
    protected function post($key = null)
    {
        if ($key === null) {
            return $_POST;
        }
        return isset($_POST[$key]) ? $_POST[$key] : null;
    }

    /**
     * Get GET data.
     *
     * @param string|null $key
     * @return mixed
     */
    protected function get($key = null)
    {
        if ($key === null) {
            return $_GET;
        }
        return isset($_GET[$key]) ? $_GET[$key] : null;
    }

    /**
     * Flash a message to session.
     *
     * @param string $type
     * @param string $message
     * @return void
     */
    protected function flash($type, $message)
    {
        $_SESSION['flash'] = array('type' => $type, 'message' => $message);
    }

    /**
     * Get and clear flash message.
     *
     * @return array|null
     */
    protected function getFlash()
    {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
}
