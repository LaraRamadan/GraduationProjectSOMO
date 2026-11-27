<?php

class Session
{
    #Start Method : بقدر استدعيها من غير obj لانها static
    #(::)هاد بستخدموا للاستدعاء
    #هاي الميثود فقط لتنفيذ الامر مالها لا استقبال بيانات ولا بعت 
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    #هاي الميثود لتخزين القيم داخل ال session
    # string $key: مثل  يعني أن أول قيمة يجب أن تكون نصًا.
    #user_id'
    #full_name'
    #'role'

    public static function set(string $key, mixed $value): void
    {
        self::start(); #نستخدمها قبل التعامل مع $_SESSION حتى نضمن أن Session بدأت

        $_SESSION[$key] = $value;#هون يتم تخزين القيمه 
    }

    public static function get(string $key): mixed
    {
        self::start();

        return $_SESSION[$key] ?? null;
    }

    #هاي الميثود بترجع يا true ,fales
    public static function has(string $key): bool
    {
        self::start();

        return isset($_SESSION[$key]);
    }

    public static function remove(string $key): void
    {
        self::start();

        unset($_SESSION[$key]);
    }

    public static function destroy(): void
    {
        self::start();

        $_SESSION = [];

        session_destroy();
    }
}
?>