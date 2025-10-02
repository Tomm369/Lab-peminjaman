<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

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

$message = "";

// Fungsi untuk generate ID baru (khusus Petugas -> Pxxx)
function generateID($conn)
{
    $sql = "SELECT id_akun FROM tb_akun WHERE id_akun LIKE 'P%' ORDER BY id_akun DESC LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $lastID = $row['id_akun']; // contoh: P005
        $num = (int) substr($lastID, 1); // ambil angka -> 5
        $newNum = $num + 1;
        return "P" . str_pad($newNum, 3, "0", STR_PAD_LEFT); // hasil -> P006
    } else {
        return "P001"; // default kalau belum ada Petugas
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_akun = generateID($conn);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_akun']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $institusi = mysqli_real_escape_string($conn, $_POST['institusi']);
    $nomor_wa = mysqli_real_escape_string($conn, $_POST['nomor_wa']);

    $status = "Petugas";

    $sql = "INSERT INTO tb_akun (id_akun, nama_akun, username, password, institusi, nomor_wa_akun, status_akun, foto_akun) 
            VALUES (?, ?, ?, ?, ?, ?, ?, NULL)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $id_akun, $nama, $username, $password, $institusi, $nomor_wa, $status);

    if ($stmt->execute()) {
        echo "<script>
                alert('Registrasi berhasil! Silakan login.');
                window.location.href = 'login.php';
              </script>";
        exit;
    } else {
        $message = "<div class='error-message'>Registrasi gagal: " . htmlspecialchars($conn->error) . "</div>";
    }
    $stmt->close();
}
$conn->close();
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASIAAP || Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Warna utama */
            --clr-success: rgba(20, 101, 28, 0.85);
            --clr-error: rgba(101, 20, 28, 0.85);
            --clr-text: #fff;
            --clr-input-bg: rgba(255, 255, 255, 0.12);
            --clr-input-focus: rgba(255, 255, 255, 0.2);
        }

        /* Reset & global */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: url('/asiaap/images/UBGR-4.jpg') no-repeat center/cover;
            color: var(--clr-text);
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.35);
            z-index: 1;
        }

        /* Container */
        .login-container {
            position: relative;
            z-index: 2;
            width: 700px;
            /* diperlebar */
            padding: 2.5rem;
            border-radius: 1.2rem;
            text-align: center;

            /* Glassmorphism */
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(14px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
        }

        .login-container h2 {
            margin-bottom: 1.5rem;
            font-weight: 600;
            font-size: 1.7rem;
        }

        /* Grid */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem 1.5rem;
        }

        .form-grid .full-width {
            grid-column: span 2;
        }

        @media (max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-grid .full-width {
                grid-column: span 1;
            }
        }

        /* Input */
        .input-group {
            text-align: left;
        }

        .input-group label {
            display: block;
            font-size: 0.9rem;
            margin-bottom: 0.4rem;
            font-weight: 500;
        }

        .input-group input {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 0.6rem;
            outline: none;
            font-size: 0.95rem;
            background: var(--clr-input-bg);
            color: var(--clr-text);
            transition: 0.3s;
        }

        .input-group input:focus {
            border-color: #ffffffcc;
            background: var(--clr-input-focus);
            box-shadow: 0 0 6px rgba(255, 255, 255, 0.4);
        }

        .input-group input::placeholder {
            color: rgba(255, 255, 255, 0.65);
        }

        /* Tombol */
        .login-btn {
            width: 100%;
            padding: 0.8rem;
            border: none;
            border-radius: 2rem;
            font-size: 1rem;
            font-weight: 600;
            background: linear-gradient(135deg, #fff, #dcdcdc);
            color: #1a1a1a;
            cursor: pointer;
            margin-top: 1rem;
            transition: 0.3s;
        }

        .login-btn:hover {
            background: linear-gradient(135deg, #eaeaea, #fff);
            transform: scale(1.03);
        }

        /* Notifikasi */
        .alert {
            text-align: center;
            margin-bottom: 1rem;
            padding: 0.7rem 1rem;
            border-radius: 0.6rem;
            font-weight: 500;
            font-size: 0.95rem;
            color: var(--clr-text);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
            animation: fadeIn 0.4s ease;
        }

        .alert.success {
            background: var(--clr-success);
        }

        .alert.error {
            background: var(--clr-error);
        }

        /* Register link */
        .register {
            margin-top: 1.2rem;
            font-size: 0.9rem;
        }

        .register a {
            color: var(--clr-text);
            text-decoration: none;
            font-weight: 500;
        }

        .register a:hover {
            text-decoration: underline;
        }

        /* Animasi */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes shake {
            25% {
                transform: translateX(-5px);
            }

            50% {
                transform: translateX(5px);
            }

            75% {
                transform: translateX(-5px);
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <h2>Registrasi Akun</h2>

        <?= $message ?>

        <form action="" method="post" class="form-grid">
            <!-- Nama Lengkap (span 2 kolom) -->
            <div class="input-group full-width">
                <label for="nama_akun">Nama Lengkap</label>
                <input type="text" name="nama_akun" id="nama_akun" placeholder="Masukkan Nama" required>
            </div>

            <!-- Kolom A (kiri) -->
            <div class="input-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" placeholder="Masukkan Username" required>
            </div>

            <!-- Kolom B (kanan) -->
            <div class="input-group">
                <label for="nomor_wa">Nomor WhatsApp</label>
                <input type="text" name="nomor_wa" id="nomor_wa" placeholder="08xxxxxx" required>
            </div>

            <!-- Kolom A (kiri) -->
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="Masukkan Password" required>
            </div>

            <!-- Kolom B (kanan) -->
            <div class="input-group">
                <label for="institusi">Institusi</label>
                <input type="text" name="institusi" id="institusi" placeholder="Masukkan Institusi" required>
            </div>

            <!-- Full width -->
            <div class="full-width">
                <button type="submit" class="login-btn">Daftar</button>
                <div class="register">
                    Sudah punya akun? <a href="login.php">Login</a>
                </div>
            </div>
        </form>
    </div>
</body>

</html>