<?php
/**
 * auth/csrf.php — Shared CSRF Token Helper
 *
 * Usage:
 *   In form HTML : <?= csrf_field() ?>
 *   On POST      : csrf_verify();   // dies with 403 if invalid
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Generate (if not exists) and return hidden CSRF input field HTML.
 */
function csrf_field(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    $token = htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8');
    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

/**
 * Verify CSRF token on POST. If invalid → 403 and halt.
 * Only validates when request method is POST.
 */
function csrf_verify(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }
    $submitted = $_POST['csrf_token'] ?? '';
    $expected  = $_SESSION['csrf_token'] ?? '';
    if (empty($expected) || !hash_equals($expected, $submitted)) {
        http_response_code(403);
        exit('403 Forbidden — Invalid security token. Please go back and try again.');
    }
    // Rotate token after successful verify to prevent re-use
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
