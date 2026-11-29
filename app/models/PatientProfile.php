<?php

require_once __DIR__ . '/../../config/database.php';

class PatientProfile
{
    private mysqli $conn;

    public function __construct()
    {
        global $conn;

        $this->conn = $conn;
    }

    #هذه الدالة تبحث عن الملف الصحي الخاص بمستخدم معيّن
    public function findByUserId(int $userId): ?array
    {
        $sql = "SELECT *
                FROM patient_profiles
                WHERE user_id = ?
                LIMIT 1";

        $stmt = mysqli_prepare($this->conn, $sql);

        if (!$stmt) {
            die("Failed to prepare query: " . mysqli_error($this->conn));
        }

        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $profile = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return $profile ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO patient_profiles
                (
                    user_id,
                    date_of_birth,
                    gender,
                    height,
                    weight,
                    allergies,
                    chronic_diseases,
                    is_senior_mode,
                    address
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($this->conn, $sql);

        if (!$stmt) {
            die("Failed to prepare query: " . mysqli_error($this->conn));
        }

        $userId = $data['user_id'];
        $dateOfBirth = $data['date_of_birth'];
        $gender = $data['gender'];
        $height = $data['height'];
        $weight = $data['weight'];
        $allergies = $data['allergies'];
        $chronicDiseases = $data['chronic_diseases'];
        $isSeniorMode = $data['is_senior_mode'];
        $address = $data['address'];

        mysqli_stmt_bind_param(
            $stmt,
            "issddssis",
            $userId,
            $dateOfBirth,
            $gender,
            $height,
            $weight,
            $allergies,
            $chronicDiseases,
            $isSeniorMode,
            $address
        );

        $success = mysqli_stmt_execute($stmt);

        if (!$success) {
            die(
                "Failed to create patient profile: " .
                mysqli_stmt_error($stmt)
            );
        }

        mysqli_stmt_close($stmt);

        return true;
    }
public function update(int $userId, array $data): bool
{
    $sql = "UPDATE patient_profiles
            SET
                date_of_birth = ?,
                gender = ?,
                height = ?,
                weight = ?,
                allergies = ?,
                chronic_diseases = ?,
                is_senior_mode = ?,
                address = ?
            WHERE user_id = ?";

    $stmt = mysqli_prepare($this->conn, $sql);

    if (!$stmt) {
        die("Failed to prepare update query: " . mysqli_error($this->conn));
    }

    $dateOfBirth = $data['date_of_birth'];
    $gender = $data['gender'];
    $height = $data['height'];
    $weight = $data['weight'];
    $allergies = $data['allergies'];
    $chronicDiseases = $data['chronic_diseases'];
    $isSeniorMode = $data['is_senior_mode'];
    $address = $data['address'];

    mysqli_stmt_bind_param(
        $stmt,
        "ssddssisi",
        $dateOfBirth,
        $gender,
        $height,
        $weight,
        $allergies,
        $chronicDiseases,
        $isSeniorMode,
        $address,
        $userId
    );

    $success = mysqli_stmt_execute($stmt);

    if (!$success) {
        die(
            "Failed to update patient profile: " .
            mysqli_stmt_error($stmt)
        );
    }

    mysqli_stmt_close($stmt);

    return true;
}



    }

?>