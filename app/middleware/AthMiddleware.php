<?php

require_once __DIR__ . '/../core/Session.php';

class AuthMiddleware
{
    public static function handle(): void
    {
        Session::start();

        if (!Session::has('user_id')) {
            header('Location: /SOMO/public/index.php?action=login');
            exit;
        }
    }
}
?>