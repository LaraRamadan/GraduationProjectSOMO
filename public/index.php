<?php

require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/middleware/AuthMiddleware.php';

$action = $_GET['action'] ?? 'home';

$authController = new AuthController();

if ($action === 'register' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $authController->showRegister();
    exit;
}

if ($action === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $authController->register();
    exit;
}
if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $authController->showLogin();
    exit;
}

if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $authController->login();
    exit;
}
if ($action === 'dashboard') {
    AuthMiddleware::handle();

    echo 'Welcome, ' .
        htmlspecialchars(Session::get('full_name'));

    echo '<br>';

    echo 'Your role is: ' .
        htmlspecialchars(Session::get('role'));

    echo '<br><br>';

    echo '<a href="/SOMO/public/index.php?action=logout">
            Logout
          </a>';

    exit;
}

// if ($action === 'logout') {
//     session_start();

//     $_SESSION = [];
//     session_destroy();

//     header('Location: /SOMO/public/index.php?action=login');
//     exit;
// }
if ($action === 'logout') {
    require_once __DIR__ . '/../app/core/Session.php';

    Session::destroy();

    header('Location: /SOMO/public/index.php?action=login');
    exit;
}

echo "Somo project is working!";
?>