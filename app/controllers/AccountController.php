<?php
// Customer ka profile, saved address aur password
class AccountController extends Controller
{
    private User $users;

    public function __construct()
    {
        if (!isLoggedIn()) {
            setFlash('error', 'Please login to see your account.');
            redirect('/auth/login');
        }

        $this->users = new User();
    }

    public function index(): void
    {
        $user = $this->users->find((int) $_SESSION['user_id']);

        if (!$user) {
            redirect('/auth/login');
        }

        $this->view('account/index', [
            'title' => 'My Account',
            'user'  => $user,
        ]);
    }

    public function updateProfile(): void
    {
        $this->guardPost();

        $name    = trim((string) ($_POST['name'] ?? ''));
        $phone   = trim((string) ($_POST['phone'] ?? ''));
        $city    = trim((string) ($_POST['city'] ?? ''));
        $address = trim((string) ($_POST['address'] ?? ''));

        if (strlen($name) < 2) {
            setFlash('error', 'Please enter your name.');
        } elseif ($phone !== '' && !preg_match('/^[0-9+\-\s]{7,20}$/', $phone)) {
            setFlash('error', 'Please enter a valid phone number.');
        } else {
            $this->users->updateProfile((int) $_SESSION['user_id'], $name, $phone, $address, $city);
            $_SESSION['user_name'] = $name;
            setFlash('success', 'Profile updated.');
        }

        redirect('/account');
    }

    public function updatePassword(): void
    {
        $this->guardPost();

        $current = (string) ($_POST['current_password'] ?? '');
        $new     = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');

        $user = $this->users->find((int) $_SESSION['user_id']);

        if (!$user || !password_verify($current, $user['password'])) {
            setFlash('error', 'Your current password is incorrect.');
        } elseif (strlen($new) < 8) {
            setFlash('error', 'New password must be at least 8 characters.');
        } elseif ($new !== $confirm) {
            setFlash('error', 'New passwords do not match.');
        } else {
            $this->users->updatePassword((int) $user['id'], $new);
            session_regenerate_id(true);
            setFlash('success', 'Password changed.');
        }

        redirect('/account');
    }

    private function guardPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
            redirect('/account');
        }
    }
}
