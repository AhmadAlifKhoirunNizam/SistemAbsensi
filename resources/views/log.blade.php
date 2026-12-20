<?php
// login_process.php
session_start();
require 'config.php';

// Basic sanitization
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($username === '' || $password === '') {
    die('Input tidak lengkap.');
}

// Prepared statement untuk menghindari SQL injection
$stmt = $conn->prepare("SELECT id, username, password FROM admin WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows === 1) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password'])) {
        // Keamanan sesi: reset id sesi
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $row['username'];
        // redirect ke dashboard
        return redirect("/dashboard");
    }
}

// Jika gagal
$stmt->close();
$conn->close();
echo "Username atau password salah.";
?>
