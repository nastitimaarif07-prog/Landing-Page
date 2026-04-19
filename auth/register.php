<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once('../include/connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // CEK PREPARE
    $stmt = $conn->prepare("INSERT INTO users (email, username, password, roles) VALUES (?, ?, ?, ?)");

    if (!$stmt) {
        die("Prepare gagal: " . $conn->error);
    }

    $stmt->bind_param("ssss", $email, $username, $password_hash, $role);

    if ($stmt->execute()) {
        echo "Register berhasil";
        header("location: formLogin.php");
    } else {
        echo "Execute error: " . $stmt->error;
    }

    $stmt->close();
}
?>