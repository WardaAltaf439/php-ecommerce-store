<?php
class AuthController extends Controller
{
    public function register(): void
    {
        if (isLoggedIn()) {
            redirect('/');
        }

        $errors = [];
        $old = ['name' => '', 'email' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCsrf()) {
                die('Invalid request.');
            }

            $name     = trim($_POST['name'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm  = $_POST['confirm_password'] ?? '';

            $old = ['name' => $name, 'email' => $email];

            if (strlen($name) < 2) {
                $errors[] = 'Name must be at least 2 characters.';
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Please enter a valid email address.';
            }

            if (strlen($password) < 8) {
                $errors[] = 'Password must be at least 8 characters.';
            }

            if ($password !== $confirm) {
                $errors[] = 'Passwords do not match.';
            }

            $user = new User();

            if (!$errors && $user->findByEmail($email)) {
                $errors[] = 'This email is already registered.';
            }

            if (!$errors) {
                $user->create($name, $email, $password);
                setFlash('success', 'Account created. Please login.');
                redirect('/auth/login');
            }
        }

        $this->view('auth/register', [
            'title'  => 'Register',
            'errors' => $errors,
            'old'    => $old,
        ]);
    }

    public function login(): void
    {
        if (isLoggedIn()) {
            redirect('/');
        }

        $errors = [];
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCsrf()) {
                die('Invalid request.');
            }

            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = (new User())->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);

                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];

                setFlash('success', 'Welcome back, ' . $user['name'] . '!');
                redirect('/');
            }

            $errors[] = 'Invalid email or password.';
        }

        $this->view('auth/login', [
            'title'  => 'Login',
            'errors' => $errors,
            'email'  => $email,
        ]);
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
            redirect('/');
        }

        session_unset();
        session_destroy();
        session_start();

        setFlash('success', 'You have been logged out.');
        redirect('/auth/login');
    }
}