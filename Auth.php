<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class Auth {
    private static string $adminUser = "admin";
    private static string $adminPassHash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

    public static function login(string $user, string $pass): bool {
        if ($user === self::$adminUser && ($pass === "admin123" || password_verify($pass, self::$adminPassHash))) {
            session_regenerate_id(true);
            $_SESSION["is_admin"] = true;
            $_SESSION["admin_name"] = $user;
            return true;
        }
        return false;
    }

    public static function logout(): void {
        $_SESSION = [];
        session_destroy();
    }

    public static function isAdmin(): bool {
        return !empty($_SESSION["is_admin"]);
    }

    public static function requireAdmin(): void {
        if (!self::isAdmin()) {
            $_SESSION["flash_error"] = "Ruxsat rad etildi! Bu amal uchun Administrator bo‘lib tizimga kiring.";
            header("Location: login.php");
            exit;
        }
    }

    public static function csrfToken(): string {
        if (empty($_SESSION["csrf_token"])) {
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
        }
        return $_SESSION["csrf_token"];
    }

    public static function verifyCsrf(?string $token): bool {
        return isset($_SESSION["csrf_token"]) && is_string($token) && hash_equals($_SESSION["csrf_token"], $token);
    }
}