<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Health Profile</title>
    <h1>Create Your Health Profile</h1>
    <?php if (!empty($profile)): ?>

    <h2>Your Health Profile</h2>

    <p>
        <strong>Date of Birth:</strong>
        <?= htmlspecialchars($profile['date_of_birth']) ?>
    </p>

    <p>
        <strong>Gender:</strong>
        <?= htmlspecialchars($profile['gender']) ?>
    </p>

    <p>
        <strong>Height:</strong>
        <?= htmlspecialchars((string) $profile['height']) ?> cm
    </p>

    <p>
        <strong>Weight:</strong>
        <?= htmlspecialchars((string) $profile['weight']) ?> kg
    </p>

    <p>
        <strong>Allergies:</strong>
        <?= htmlspecialchars($profile['allergies'] ?? 'None') ?>
    </p>

    <p>
        <strong>Chronic Diseases:</strong>
        <?= htmlspecialchars($profile['chronic_diseases'] ?? 'None') ?>
    </p>

    <p>
        <strong>Address:</strong>
        <?= htmlspecialchars($profile['address'] ?? 'Not provided') ?>
    </p>

    <p>
        <strong>Senior Mode:</strong>
        <?= !empty($profile['is_senior_mode']) ? 'Enabled' : 'Disabled' ?>
    </p>

    <hr>

<?php endif; ?>
</head>
<body>

<h1>Create Your Health Profile</h1>

<form
    method="POST"
    action="/SOMO/public/index.php?action=health-profile"
>

    <div>
        <label for="date_of_birth">Date of Birth</label>
        <br>

        <input
            type="date"
            id="date_of_birth"
            name="date_of_birth"
            required
        >
    </div>

    <br>

    <div>
        <label for="gender">Gender</label>
        <br>

        <select id="gender" name="gender" required>
            <option value="">Select gender</option>
            <option value="male">Male</option>
            <option value="female">Female</option>
        </select>
    </div>

    <br>

    <div>
        <label for="height">Height in centimeters</label>
        <br>

        <input
            type="number"
            id="height"
            name="height"
            step="0.01"
            min="1"
            required
        >
    </div>

    <br>

    <div>
        <label for="weight">Weight in kilograms</label>
        <br>

        <input
            type="number"
            id="weight"
            name="weight"
            step="0.01"
            min="1"
            required
        >
    </div>

    <br>

    <div>
        <label for="allergies">Allergies</label>
        <br>

        <textarea
            id="allergies"
            name="allergies"
            rows="4"
            placeholder="Write any allergies, or write None"
        ></textarea>
    </div>

    <br>

    <div>
        <label for="chronic_diseases">Chronic Diseases</label>
        <br>

        <textarea
            id="chronic_diseases"
            name="chronic_diseases"
            rows="4"
            placeholder="Write any chronic diseases, or write None"
        ></textarea>
    </div>

    <br>

    <div>
        <label for="address">Address</label>
        <br>

        <textarea
            id="address"
            name="address"
            rows="3"
        ></textarea>
    </div>

    <br>

    <div>
        <input
            type="checkbox"
            id="is_senior_mode"
            name="is_senior_mode"
            value="1"
        >

        <label for="is_senior_mode">
            Enable senior citizen mode
        </label>
    </div>

    <br>

    <button type="submit">
        Save Health Profile
    </button>

</form>

<br>

<a href="/SOMO/public/index.php?action=dashboard">
    Back to Dashboard
</a>

</body>
</html>