<?php
// Debugging on
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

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

// Init variables
$error = '';
$username = '';
$password = '';
$rememberChecked = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username']);
  $password = trim($_POST['password']);

  // Query cek username
  $sql = "SELECT * FROM tb_akun WHERE username = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();

    // Cek password biasa (tanpa hash)
    if ($password === $row['password']) {
      // Set session
      $_SESSION['id_akun'] = $row['id_akun'];
      $_SESSION['username'] = $row['username'];
      $_SESSION['nama_akun'] = $row['nama_akun'];
      $_SESSION['status'] = $row['status_akun'];

      // Redirect ke halaman utama
      header("Location: /asiaap/index.html");
      exit;
    } else {
      $error = "Password salah!";
    }
  } else {
    $error = "Username tidak ditemukan!";
  }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ASIAAP || Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="UI/custom.css">
</head>

<body>
  <div class="login-container">
    <h2>Login ASIAAP</h2>

    <?php if ($error): ?>
      <p class="error-message" style="color:red;">
        <?= htmlspecialchars($error) ?>
      </p>
    <?php endif; ?>

    <form action="" method="post">
      <div class="input-group">
        <label for="username">Username</label><br>
        <input type="text" id="username" name="username" placeholder="Masukkan Username"
          value="<?= htmlspecialchars($username) ?>" required autofocus />
      </div>

      <div class="input-group">
        <label for="password">Password atau Sandi</label><br>
        <input type="password" id="password" name="password" placeholder="Masukkan Sandi" required />
      </div>

      <div class="remember-forgot">
        <label>
          <input type="checkbox" name="remember" <?= $rememberChecked ? 'checked' : '' ?> />
          Ingat Saya
        </label>
        <a href="/asiaap/ganti_sandi.php">Lupa Sandi?</a>
      </div>

      <button class="login-btn" type="submit">Login</button>

      <div class="register">
        Belum punya akun? <a href="/asiaap/register.php">Register Sekarang!!!</a>
      </div>
    </form>
  </div>
</body>

</html>