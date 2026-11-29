<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../core/Session.php';

class AuthController
{
    public function showRegister()
    {
        require_once __DIR__ . '/../views/auth/register.php';
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /SOMO/public/index.php?action=register');
            exit;
        }

        $fullName = trim($_POST['fullname'] ?? $_POST['full_name'] ?? '');
        $nationalId = trim($_POST['nationalId'] ?? $_POST['national_id'] ?? '');
        $roleInput = strtolower(trim($_POST['role'] ?? 'patient'));
        $gender = strtolower(trim($_POST['gender'] ?? ''));
        $age = trim($_POST['age'] ?? '');
        $phoneNumber = trim($_POST['phone'] ?? $_POST['phone_number'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $username = trim($_POST['username'] ?? '');

        $allowedRoles = ['patient', 'doctor', 'secretary'];
        $role = in_array($roleInput, $allowedRoles, true) ? $roleInput : 'patient';
        var_dump($_POST['role'], $role); exit;
        if (
            $fullName === '' ||
            $nationalId === '' ||
            $phoneNumber === '' ||
            $email === '' ||
            $password === ''
        ) {
            echo "Please fill in all required fields.";
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "Please enter a valid email.";
            return;
        }

        if (strlen($password) < 6) {
            echo "Password must be at least 6 characters.";
            return;
        }

        if ($username === '') {
            $emailPrefix = preg_replace('/[^a-zA-Z0-9._]/', '', strstr($email, '@', true) ?: 'user');
            $username = strtolower($emailPrefix) . '_' . random_int(100, 999);
        }

        $userModel = new User();

        if ($userModel->emailExists($email)) {
            echo "This email is already registered.";
            return;
        }

        $data = [
            'username' => $username,
            'full_name' => $fullName,
            'email' => $email,
            'password' => $password,
            'role' => $role,
            'national_id' => $nationalId,
            'phone_number' => $phoneNumber,
            'gender' => $gender,
            'age' => $age !== '' ? (int) $age : null,
            'location' => $location,
        ];

        if ($userModel->create($data)) {
            echo "Account created successfully.";
        } else {
            echo "Failed to create account.";
        }
    }

    public function showLogin()
    {
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function login()
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            echo "Please enter email and password.";
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "Please enter a valid email.";
            return;
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user) {
            echo "Email or password is incorrect.";
            return;
        }

        if (!password_verify($password, $user['password_hash'])) {
            echo "Email or password is incorrect.";
            return;
        }

        Session::start();
        session_regenerate_id(true);

        Session::set('user_id', $user['user_id']);
        Session::set('username', $user['user_name']);
        Session::set('full_name', $user['full_name']);
        Session::set('email', $user['email']);
        Session::set('role', $user['role']);

        header('Location: /SOMO/public/index.php?action=dashboard');
        exit;
    }
}
