<?php
/**
 * CSRF Protection
 * PHP 7.4 compatible
 */

class CsrfProtection
{
    /** @var string */
    private $tokenName;

    /**
     * @param string $tokenName
     */
    public function __construct($tokenName = '_csrf_token')
    {
        $this->tokenName = $tokenName;
    }

    /**
     * Generate a CSRF token and store in session.
     *
     * @return string
     */
    public function generateToken()
    {
        if (empty($_SESSION[$this->tokenName])) {
            $_SESSION[$this->tokenName] = bin2hex(random_bytes(32));
        }
        return $_SESSION[$this->tokenName];
    }

    /**
     * Validate a CSRF token.
     *
     * @param string $token
     * @return bool
     */
    public function validateToken($token)
    {
        if (empty($_SESSION[$this->tokenName])) {
            return false;
        }

        return hash_equals($_SESSION[$this->tokenName], $token);
    }

    /**
     * Get the token name.
     *
     * @return string
     */
    public function getTokenName()
    {
        return $this->tokenName;
    }

    /**
     * Regenerate token (after use).
     *
     * @return string
     */
    public function regenerateToken()
    {
        $_SESSION[$this->tokenName] = bin2hex(random_bytes(32));
        return $_SESSION[$this->tokenName];
    }
}
