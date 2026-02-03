<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/Auth.php';

class AuthController {
    private $db;

    public function __construct() {
        $this->db = (new Database())->connect();
    }

    // Show login page
    public function showLogin() {
        include __DIR__ . '/../../resources/views/auth/login.blade.php';
    }

    // Login user
    public function login() {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            Auth::login($user['id']);
            header('Location: index.php?action=appointments');
            exit;
        }

        header('Location: index.php?action=login&error=Invalid credentials');
        exit;
    }

    // Logout user
    public function logout() {
        Auth::logout();
        header('Location: index.php?action=login');
        exit;
    }

    // Create user automatically with hashed password
    public function createUser($name, $email, $password) {
        // Check if user already exists
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return false; // User exists
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $hashedPassword]);

        return true;
    }
}

