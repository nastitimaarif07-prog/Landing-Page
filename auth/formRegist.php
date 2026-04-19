<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="box-login">
        <h2>Register</h2>
        <form action="register.php" method="POST">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required><br>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required><br>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required><br>

            <p>Role</p>
            <label for="role">
            <input type="radio" id="role" name="role" value="admin" required>
            Penjual
            </label></br>

            <label for="role">
            <input type="radio" id="role" name="role" value="user" required>
            Pembeli
            </label></br>

            <button type="submit" name="register">Submit</button>
        </form>
    </div>
</body>
</html>