<?php
/**
 * config/env.php — Simple .env Loader (zero dependencies)
 *
 * Reads .env from project root and loads into:
 *   1. getenv() / $_ENV
 *   2. Defined constants (if not already defined)
 *
 * Usage: include_once __DIR__ . '/env.php';
 * Then:  getenv('DB_HOST') or DB_HOST constant
 */

if (!defined('ENV_LOADED')) {
    define('ENV_LOADED', true);

    $envFile = __DIR__ . '/../.env';

    if (file_exists($envFile)) {
        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            $line = trim($line);

            // Skip comments
            if ($line === '' || strpos($line, '#') === 0 || strpos($line, '//') === 0) {
                continue;
            }

            // Parse KEY=VALUE (handle values with = inside them)
            $eqPos = strpos($line, '=');
            if ($eqPos === false) {
                continue;
            }

            $key   = trim(substr($line, 0, $eqPos));
            $value = trim(substr($line, $eqPos + 1));

            // Remove surrounding quotes if present
            if ((strpos($value, '"') === 0 && strrpos($value, '"') === strlen($value) - 1) ||
                (strpos($value, "'") === 0 && strrpos($value, "'") === strlen($value) - 1)) {
                $value = substr($value, 1, -1);
            }

            // Set into environment
            if (!getenv($key, true)) {
                putenv("$key=$value");
            }
            $_ENV[$key] = $value;

            // Define as constant if not already defined
            if (!defined($key)) {
                define($key, $value);
            }
        }
    } else {
        // Fallback — die gracefully
        error_log('CRITICAL: .env file not found at ' . $envFile);
        die('Configuration error: Environment file missing. Please contact the administrator.');
    }
}
