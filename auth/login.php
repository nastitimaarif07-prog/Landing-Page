<?php
require_once '../includes/connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['roles'] = $user['roles'];

            if ($user['roles'] === 'admin') {
                header("Location: /ukl/userPenjual/index.php");
            } else {
                header("Location: /ukl/userPembeli/index.php");
            }
            exit();

        } else {
            $_SESSION['error'] = "Password Salah!";
            header("Location: formLogin.php");
            exit();
        }

    } else {
        $_SESSION['error'] = "Username tidak ditemukan!";
        header("Location: formLogin.php");
        exit();
    }

    $stmt->close();
}
?>