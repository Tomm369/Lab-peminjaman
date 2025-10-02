<?php
// Database connection parameters
$host = 'localhost';
$dbuser = 'root';
$dbpass = '';
$dbname = 'asiaap';

// Connect to database
$conn = new mysqli($host, $dbuser, $dbpass, $dbname);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

session_start();

$message = "";

// Jika form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $new_pass = mysqli_real_escape_string($conn, $_POST['new_pass']);
    $confirm_pass = mysqli_real_escape_string($conn, $_POST['confirm_pass']);

    // Cek apakah username ada
    $check = mysqli_query($conn, "SELECT * FROM tb_akun WHERE username='$username'");
    if (mysqli_num_rows($check) == 0) {
        $message = "<div class='alert error'>Username tidak ditemukan!</div>";
    } elseif ($new_pass !== $confirm_pass) {
        $message = "<div class='alert error'>Password baru dan konfirmasi tidak cocok!</div>";
    } else {
        // Simpan password baru tanpa hash
        $update = "UPDATE tb_akun SET password='$new_pass' WHERE username='$username'";
        if (mysqli_query($conn, $update)) {
            $message = "<div class='alert success'>Password berhasil direset! Silakan login.</div>";
        } else {
            $message = "<div class='alert error'>Terjadi kesalahan, coba lagi!</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Lupa Password</title>
    <link rel="stylesheet" href="UI/custom.css">
</head>

<body>
    <div class="reset-box">
        <h2>Lupa Password</h2>
        <?= $message; ?>
        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password Baru</label>
            <input type="password" name="new_pass" required>

            <label>Konfirmasi Password</label>
            <input type="password" name="confirm_pass" required>

            <button type="submit">Reset Password</button>
        </form>
        <p style="text-align:center; margin-top:10px;">
            <a href="login.php">Kembali ke Login</a>
        </p>
    </div>
</body>

</html>