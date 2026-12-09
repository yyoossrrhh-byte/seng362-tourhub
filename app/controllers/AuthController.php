<?php
// AuthController: register, login, logout.

class AuthController
{
    public static function login(): void
    {
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = User::findByEmail($email);
            if ($user && User::verify($user, $password)) {
                $_SESSION['user_id'] = (int) $user['id'];
                header('Location: index.php?r=bookings');
                exit;
            }
            $errors[] = 'Wrong email or password.';
        }
        view('auth/login', ['errors' => $errors]);
    }

    public static function register(): void
    {
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($name === '') {
                $errors[] = 'Please enter your name.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Please enter a valid email.';
            }
            if (strlen($password) < 6) {
                $errors[] = 'Password must be at least 6 characters.';
            }
            if (!$errors && User::findByEmail($email)) {
                $errors[] = 'This email is already registered.';
            }

            if (!$errors) {
                $id = User::create($name, $email, $password);
                $_SESSION['user_id'] = $id;
                header('Location: index.php?r=bookings');
                exit;
            }
        }
        view('auth/register', ['errors' => $errors]);
    }

    public static function logout(): void
    {
        session_destroy();
        header('Location: index.php?r=login');
        exit;
    }
}
