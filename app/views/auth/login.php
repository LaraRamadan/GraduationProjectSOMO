<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login</title>
</head>
<body>

    <h1>Login</h1>

    <form
        method="POST"
        action="/SOMO/public/index.php?action=login"
    >
        <div>
            <label for="email">Email</label>

            <br>

            <input
                type="email"
                id="email"
                name="email"
                required
            >
        </div>

        <br>

        <div>
            <label for="password">Password</label>

            <br>

            <input
                type="password"
                id="password"
                name="password"
                required
            >
        </div>

        <br>

        <button type="submit">
            Login
        </button>
    </form>

    <br>

    <a href="/SOMO/public/index.php?action=register">
        Create a new account
    </a>

</body>
</html>