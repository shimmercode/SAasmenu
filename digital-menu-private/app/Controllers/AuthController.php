<?php
/**
 * Authentication Controller
 * PHP 7.4 compatible
 */

class AuthController extends BaseController
{
    /**
     * Show login form.
     *
     * @return void
     */
    public function showLogin()
    {
        if ($this->auth->isAuthenticated()) {
            $this->redirect('/app/dashboard');
            return;
        }

        $this->render('auth/login', array(
            'csrf_token' => $this->csrf->generateToken(),
            'flash' => $this->getFlash(),
        ));
    }

    /**
     * Process login.
     *
     * @return void
     */
    public function login()
    {
        // Validate CSRF
        if (!$this->csrf->validateToken($this->post('_csrf_token'))) {
            $this->flash('error', 'Invalid request.');
            $this->redirect('/app/login');
            return;
        }

        $email = trim($this->post('email'));
        $password = $this->post('password');

        if (empty($email) || empty($password)) {
            $this->flash('error', 'Please fill in all fields.');
            $this->redirect('/app/login');
            return;
        }

        $user = $this->auth->login($email, $password);

        if ($user) {
            $this->redirect('/app/dashboard');
        } else {
            $this->flash('error', 'Invalid email or password.');
            $this->redirect('/app/login');
        }
    }

    /**
     * Show registration form.
     *
     * @return void
     */
    public function showRegister()
    {
        if ($this->auth->isAuthenticated()) {
            $this->redirect('/app/dashboard');
            return;
        }

        $this->render('auth/register', array(
            'csrf_token' => $this->csrf->generateToken(),
            'flash' => $this->getFlash(),
        ));
    }

    /**
     * Process registration.
     *
     * @return void
     */
    public function register()
    {
        // Validate CSRF
        if (!$this->csrf->validateToken($this->post('_csrf_token'))) {
            $this->flash('error', 'Invalid request.');
            $this->redirect('/app/register');
            return;
        }

        $email = trim($this->post('email'));
        $password = $this->post('password');
        $passwordConfirm = $this->post('password_confirm');
        $name = trim($this->post('name'));

        // Validation
        if (empty($email) || empty($password) || empty($name)) {
            $this->flash('error', 'Please fill in all fields.');
            $this->redirect('/app/register');
            return;
        }

        if ($password !== $passwordConfirm) {
            $this->flash('error', 'Passwords do not match.');
            $this->redirect('/app/register');
            return;
        }

        if (strlen($password) < $this->config['password_min_length']) {
            $this->flash('error', 'Password must be at least ' . $this->config['password_min_length'] . ' characters.');
            $this->redirect('/app/register');
            return;
        }

        $user = $this->auth->register($email, $password, $name);

        if ($user) {
            // Auto-login after registration
            $this->auth->login($email, $password);
            $this->redirect('/app/dashboard');
        } else {
            $this->flash('error', 'Registration failed. Email may already be registered.');
            $this->redirect('/app/register');
        }
    }

    /**
     * Logout.
     *
     * @return void
     */
    public function logout()
    {
        $this->auth->logout();
        $this->redirect('/app/login');
    }
}
