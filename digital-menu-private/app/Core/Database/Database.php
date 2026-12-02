<?php
/**
 * PDO Database Connection
 * PHP 7.4 compatible
 */

class Database
{
    /** @var PDO|null */
    private static $instance = null;

    /** @var array */
    private $config;

    /**
     * @param array $config
     */
    private function __construct(array $config)
    {
        $this->config = $config;
    }

    /**
     * Get singleton PDO instance.
     *
     * @param array $config
     * @return PDO
     * @throws PDOException
     */
    public static function getInstance(array $config)
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                $config['db_host'],
                $config['db_port'],
                $config['db_name'],
                $config['db_charset']
            );

            $options = array(
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
            );

            self::$instance = new PDO($dsn, $config['db_user'], $config['db_pass'], $options);
        }

        return self::$instance;
    }

    /**
     * Reset instance (for testing).
     *
     * @return void
     */
    public static function reset()
    {
        self::$instance = null;
    }
}
