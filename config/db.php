<?php
/**
 * Database Configuration & Connection Manager
 * Supports both cloud environment variables (Render/Aiven) and local XAMPP fallback.
 */

define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'anila_portfolio');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');

/**
 * Returns a singleton PDO database connection instance.
 */
function getDBConnection(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_TIMEOUT            => 5,
        ];

        // Enable SSL when connecting to cloud providers (e.g. Aiven)
        if (defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT') && strpos(DB_HOST, 'aivencloud.com') !== false) {
            $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
        }

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log("Database connection error: " . $e->getMessage());
            die('<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Database Notice</title>
    <style>body { font-family: sans-serif; background: #0f172a; color: #f8fafc; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin:0; }</style>
</head>
<body>
    <div style="background:#1e293b;padding:2.5rem;border-radius:16px;border:1px solid #334155;max-width:500px;text-align:center;">
        <h2 style="color:#ef4444;margin-top:0;">Database Unavailable</h2>
        <p style="color:#94a3b8;line-height:1.6;">The database is currently connecting or initializing. Please refresh in a moment.</p>
    </div>
</body>
</html>');
        }
    }

    return $pdo;
}
