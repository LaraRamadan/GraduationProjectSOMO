<?php

require_once __DIR__ . '/../../config/database.php';

class User
{
    private mysqli $conn;

    public function __construct()
    {
        global $conn;

        $this->conn = $conn;
    }

    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT *
                FROM users
                WHERE email = ?
                LIMIT 1";

        $stmt = mysqli_prepare($this->conn, $sql);

        if (!$stmt) {
            die("Failed to prepare query: " . mysqli_error($this->conn));
        }

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return $user ?: null;
    }

    public function emailExists(string $email): bool
    {
        $sql = "SELECT user_id
                FROM users
                WHERE email = ?
                LIMIT 1";

        $stmt = mysqli_prepare($this->conn, $sql);

        if (!$stmt) {
            die("Failed to prepare query: " . mysqli_error($this->conn));
        }

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $exists = mysqli_num_rows($result) > 0;

        mysqli_stmt_close($stmt);

        return $exists;
    }

public function create(array $data): bool
{
    $sql = "INSERT INTO users
            (
                user_name,
                full_name,
                email,
                password_hash,
                role,
                national_id,
                phone_number
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($this->conn, $sql);

    if (!$stmt) {
        die("Failed to prepare query: " . mysqli_error($this->conn));
    }

    $username = $data['username'];
    $fullName = $data['full_name'];
    $email = $data['email'];

    $passwordHash = password_hash(
        $data['password'],
        PASSWORD_DEFAULT
    );

    $role = $data['role'] ?? 'patient';
    $nationalId = $data['national_id'];
    $phoneNumber = $data['phone_number'];

    mysqli_stmt_bind_param(
        $stmt,
        "sssssss",
        $username,
        $fullName,
        $email,
        $passwordHash,
        $role,
        $nationalId,
        $phoneNumber
    );

    $success = mysqli_stmt_execute($stmt);

    if (!$success) {
        die("Failed to create user: " . mysqli_stmt_error($stmt));
    }

    mysqli_stmt_close($stmt);

    return true;
}
}