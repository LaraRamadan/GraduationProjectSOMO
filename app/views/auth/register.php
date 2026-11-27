<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Account</title>
</head>
<body>

<h1>Create Account</h1>

<form method="POST" action="/SOMO/public/index.php?action=register">

    <label for="username">Username</label>
    <input type="text" id="username" name="username" required>

    <br><br>

    <label for="full_name">Full Name</label>
    <input type="text" id="full_name" name="full_name" required>

    <br><br>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>

    <br><br>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <br><br>

    <label for="national_id">National ID</label>
    <input type="text" id="national_id" name="national_id" required>

    <br><br>

    <label for="phone_number">Phone Number</label>
    <input type="text" id="phone_number" name="phone_number" required>

    <br><br>

    <button type="submit">Create Account</button>

</form>

</body>
</html>
