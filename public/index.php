<?php

require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/middleware/AuthMiddleware.php';
require_once __DIR__ . '/../app/core/Session.php';
require_once __DIR__ . '/../app/controllers/PatientProfileController.php';

$action = $_GET['action'] ?? 'home';

$authController = new AuthController();
$patientProfileController = new PatientProfileController();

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

if (
    $action === 'health-profile' &&
    $_SERVER['REQUEST_METHOD'] === 'GET'
) {
    AuthMiddleware::handle();

    $patientProfileController->showForm();
    exit;
}

if (
    $action === 'health-profile' &&
    $_SERVER['REQUEST_METHOD'] === 'POST'
) {
    AuthMiddleware::handle();

    $patientProfileController->save();
    exit;
}


if (
    $action === 'profile' &&
    $_SERVER['REQUEST_METHOD'] === 'GET'
) {
    AuthMiddleware::handle();

    $patientProfileController->showProfile();
    exit;
}

if ($action === 'dashboard') {
    AuthMiddleware::handle();

    $fullName = Session::get('full_name');
    $role = Session::get('role');

    echo 'Welcome, ' . htmlspecialchars((string) $fullName);
    echo '<br>';
    echo 'Your role is: ' . htmlspecialchars((string) $role);
    echo '<br><br>';
    
    echo '<a href="/SOMO/public/index.php?action=profile">
        View Health Profile
      </a>';

    echo '<br><br>';

    echo '<a href="/SOMO/public/index.php?action=logout">
            Logout
          </a>';

    exit;
}

if ($action === 'logout') {
    Session::destroy();

    header('Location: /SOMO/public/index.php?action=login');
    exit;
}

header('Location: /SOMO/public/index.php?action=login');
exit;
?>