<?php
/** @var array $profile */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Health Profile</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
   
    
</head>
<body>

<h1>My Health Profile</h1>

<p>
    <strong>Date of Birth:</strong>
    <?= htmlspecialchars((string) $profile['date_of_birth']) ?>
</p>

<p>
    <strong>Gender:</strong>
    <?= htmlspecialchars((string) $profile['gender']) ?>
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

<br>

<a href="/SOMO/public/index.php?action=edit-health-profile">
    Edit Health Profile
</a>

<br><br>

<a href="/SOMO/public/index.php?action=dashboard">
    Back to Dashboard
</a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  
    
</body>
</html>
