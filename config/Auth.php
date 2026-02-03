<?php
class Auth {
    public static function check() {
        return isset($_SESSION['user_id']);
    }

    public static function requireLogin() {
        if (!self::check()) {
            header('Location: index.php?action=login');
            exit;
        }

        // Prevent back-button from showing cached pages
        header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
        header("Pragma: no-cache"); // HTTP 1.0
        header("Expires: 0"); // Proxies
    }

    public static function login($userId) {
        $_SESSION['user_id'] = $userId;
    }

    public static function logout() {
        session_unset(); // clear session variables
        session_destroy(); // destroy session
        header('Location: index.php?action=login');
        exit;
    }
}
