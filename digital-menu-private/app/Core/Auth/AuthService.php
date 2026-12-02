<?php
/**
 * Authentication Service
 * PHP 7.4 compatible
 */

class AuthService
{
    /** @var PDO */
    private $db;

    /** @var array */
    private $config;

    /** @var array|null */
    private $currentUser = null;

    /**
     * @param PDO $db
     * @param array $config
     */
    public function __construct(PDO $db, array $config)
    {
        $this->db = $db;
        $this->config = $config;
    }

    /**
     * Register a new user.
     *
     * @param string $email
     * @param string $password
     * @param string $name
     * @return array|false User data or false on failure
     */
    public function register($email, $password, $name)
    {
        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        // Validate password length
        if (strlen($password) < $this->config['password_min_length']) {
            return false;
        }

        // Check if email exists
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute(array(':email' => $email));

        if ($stmt->fetch()) {
            return false; // Email already registered
        }

        // Hash password
        $hash = password_hash($password, PASSWORD_DEFAULT);

        // Insert user
        $stmt = $this->db->prepare(
            "INSERT INTO users (email, password_hash, name, role) VALUES (:email, :hash, :name, 'store_owner')"
        );

        $stmt->execute(array(
            ':email' => $email,
            ':hash' => $hash,
            ':name' => $name,
        ));

        $userId = (int) $this->db->lastInsertId();

        return $this->findById($userId);
    }

    /**
     * Authenticate a user.
     *
     * @param string $email
     * @param string $password
     * @return array|false User data or false
     */
    public function login($email, $password)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(array(':email' => $email));

        $user = $stmt->fetch();

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password_hash'])) {
            return false;
        }

        // Update last login
        $stmt = $this->db->prepare("UPDATE users SET last_login_at = NOW() WHERE id = :id");
        $stmt->execute(array(':id' => $user['id']));

        // Store in session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        // Regenerate session ID for security
        session_regenerate_id(true);

        return $user;
    }

    /**
     * Logout the current user.
     *
     * @return void
     */
    public function logout()
    {
        $_SESSION = array();

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        session_destroy();
    }

    /**
     * Get the currently authenticated user.
     *
     * @return array|null
     */
    public function currentUser()
    {
        if ($this->currentUser !== null) {
            return $this->currentUser;
        }

        if (empty($_SESSION['user_id'])) {
            return null;
        }

        $this->currentUser = $this->findById((int) $_SESSION['user_id']);
        return $this->currentUser;
    }

    /**
     * Check if user is authenticated.
     *
     * @return bool
     */
    public function isAuthenticated()
    {
        return $this->currentUser() !== null;
    }

    /**
     * Find user by ID.
     *
     * @param int $id
     * @return array|null
     */
    public function findById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute(array(':id' => $id));
        $user = $stmt->fetch();

        return $user ?: null;
    }

    /**
     * Update user password.
     *
     * @param int $userId
     * @param string $newPassword
     * @return bool
     */
    public function updatePassword($userId, $newPassword)
    {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare("UPDATE users SET password_hash = :hash WHERE id = :id");
        return $stmt->execute(array(':hash' => $hash, ':id' => $userId));
    }
}
