<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <main>
        <div class="title-box">
            <h2>Welcome to my website</h2>
            <p>Please login to continue</p>
        </div>

        <form action="/jualbaju/auth/login.php" method="post">
            <div class="input-box">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="input-box">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <input class="btn" type="submit" value="Login">
        </form>

        <div class="register-box">
            <p>Belum punya akun?  
                <a href="/jualbaju/auth/register_form.php">Register</a>
            </p>
        </div>
    </main>
</body>
</html>