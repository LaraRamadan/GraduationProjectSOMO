<?php

require_once __DIR__ . '/../models/PatientProfile.php';
require_once __DIR__ . '/../core/Session.php';

class PatientProfileController
{
    public function showProfile(): void
{
    Session::start();

    $userId = Session::get('user_id');

    if (!$userId) {
        header('Location: /SOMO/public/index.php?action=login');
        exit;
    }

    $profileModel = new PatientProfile();

    $profile = $profileModel->findByUserId((int) $userId);
    if (!$profile) {
        header(
            'Location: /SOMO/public/index.php?action=health-profile'
        );
        exit;
    }

    require_once __DIR__ . '/../views/patient/profile.php';
}

    public function showForm(): void
    {
        Session::start();

        $userId = Session::get('user_id');

        if (!$userId) {
            header('Location: /SOMO/public/index.php?action=login');
            exit;
        }

        $profileModel = new PatientProfile();
        $profile = $profileModel->findByUserId((int) $userId);

        require_once __DIR__ . '/../views/patient/health-profile.php';
    }

    public function save(): void
    {
        Session::start();

        $userId = Session::get('user_id');

        if (!$userId) {
            header('Location: /SOMO/public/index.php?action=login');
            exit;
        }

        $dateOfBirth = trim($_POST['date_of_birth'] ?? '');
        $gender = $_POST['gender'] ?? '';
        $height = trim($_POST['height'] ?? '');
        $weight = trim($_POST['weight'] ?? '');
        $allergies = trim($_POST['allergies'] ?? '');
        $chronicDiseases = trim($_POST['chronic_diseases'] ?? '');
        $address = trim($_POST['address'] ?? '');

        $isSeniorMode = isset($_POST['is_senior_mode']) ? 1 : 0;

        if (
            $dateOfBirth === '' ||
            $gender === '' ||
            $height === '' ||
            $weight === ''
        ) {
            echo "Please fill in all required health information.";
            return;
        }

        if (!in_array($gender, ['male', 'female'], true)) {
            echo "Invalid gender value.";
            return;
        }

        if (!is_numeric($height) || !is_numeric($weight)) {
            echo "Height and weight must be numeric.";
            return;
        }

        $birthDate = DateTime::createFromFormat(
            'Y-m-d',
            $dateOfBirth
        );

        if (
            !$birthDate ||
            $birthDate->format('Y-m-d') !== $dateOfBirth
        ) {
            echo "Invalid date of birth.";
            return;
        }

        $today = new DateTime();

        if ($birthDate > $today) {
            echo "Date of birth cannot be in the future.";
            return;
        }

        $profileModel = new PatientProfile();

        $existingProfile = $profileModel->findByUserId(
            (int) $userId
        );

        if ($existingProfile) {
            echo "Your health profile already exists.";
            return;
        }

        $data = [
            'user_id' => (int) $userId,
            'date_of_birth' => $dateOfBirth,
            'gender' => $gender,
            'height' => (float) $height,
            'weight' => (float) $weight,
            'allergies' => $allergies,
            'chronic_diseases' => $chronicDiseases,
            'is_senior_mode' => $isSeniorMode,
            'address' => $address
        ];

        if ($profileModel->create($data)) {
            echo "Health profile created successfully.";
        } else {
            echo "Failed to create health profile.";
        }
    }
    public function edit(): void
{
    Session::start();

    $userId = Session::get('user_id');

    if (!$userId) {
        header('Location: /SOMO/public/index.php?action=login');
        exit;
    }

    $profileModel = new PatientProfile();

    $profile = $profileModel->findByUserId((int) $userId);

    if (!$profile) {
        header(
            'Location: /SOMO/public/index.php?action=health-profile'
        );
        exit;
    }

    require_once __DIR__ . '/../views/patient/edit-health-profile.php';
}

public function update(): void
{
    Session::start();

    $userId = Session::get('user_id');

    if (!$userId) {
        header('Location: /SOMO/public/index.php?action=login');
        exit;
    }

    $dateOfBirth = trim($_POST['date_of_birth'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $height = trim($_POST['height'] ?? '');
    $weight = trim($_POST['weight'] ?? '');
    $allergies = trim($_POST['allergies'] ?? '');
    $chronicDiseases = trim($_POST['chronic_diseases'] ?? '');
    $address = trim($_POST['address'] ?? '');

    $isSeniorMode = isset($_POST['is_senior_mode']) ? 1 : 0;

    if (
        $dateOfBirth === '' ||
        $gender === '' ||
        $height === '' ||
        $weight === ''
    ) {
        echo "Please fill in all required health information.";
        return;
    }

    if (!in_array($gender, ['male', 'female'], true)) {
        echo "Invalid gender value.";
        return;
    }

    if (!is_numeric($height) || !is_numeric($weight)) {
        echo "Height and weight must be numeric.";
        return;
    }

    $birthDate = DateTime::createFromFormat(
        'Y-m-d',
        $dateOfBirth
    );

    if (
        !$birthDate ||
        $birthDate->format('Y-m-d') !== $dateOfBirth
    ) {
        echo "Invalid date of birth.";
        return;
    }

    if ($birthDate > new DateTime()) {
        echo "Date of birth cannot be in the future.";
        return;
    }

    $profileModel = new PatientProfile();

    $data = [
        'date_of_birth' => $dateOfBirth,
        'gender' => $gender,
        'height' => (float) $height,
        'weight' => (float) $weight,
        'allergies' => $allergies,
        'chronic_diseases' => $chronicDiseases,
        'is_senior_mode' => $isSeniorMode,
        'address' => $address
    ];

    if ($profileModel->update((int) $userId, $data)) {
        header('Location: /SOMO/public/index.php?action=profile');
        exit;
    }

    echo "Failed to update health profile.";
}



}
?>