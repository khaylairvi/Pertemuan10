<?php
session_start();
require_once 'koneksi.php';

// Jika sudah login, langsung ke index
if (isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

$error = "";

// Proses login
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Cari akun admin
    $username_aman = mysqli_real_escape_string(
        $koneksi,
        $username
    );

    $query = mysqli_query(
        $koneksi,
        "SELECT * FROM admin
         WHERE username = '$username_aman'
         LIMIT 1"
    );

    if ($query && mysqli_num_rows($query) == 1) {

        $admin = mysqli_fetch_assoc($query);

        // Cek password hash atau password biasa
        $password_benar = password_verify(
            $password,
            $admin['password']
        );

        // Mendukung password lama admin123
        if (
            !$password_benar &&
            hash_equals((string)$admin['password'], $password)
        ) {
            $password_benar = true;

            // Ubah password biasa menjadi hash
            $hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $update = mysqli_prepare(
                $koneksi,
                "UPDATE admin
                 SET password = ?
                 WHERE id_admin = ?"
            );

            mysqli_stmt_bind_param(
                $update,
                "si",
                $hash,
                $admin['id_admin']
            );

            mysqli_stmt_execute($update);
            mysqli_stmt_close($update);
        }

        if ($password_benar) {

            session_regenerate_id(true);

            // Session harus sama dengan index.php
            $_SESSION['admin'] = $admin['username'];

            header("Location: index.php");
            exit;

        } else {
            $error = "Password salah!";
        }

    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Admin</title>

<style>

* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    margin: 0;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #87CEEB, #0284C7);
}

.login-box {
    width: 380px;
    background: white;
    padding: 35px;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.15);
}

h2 {
    text-align: center;
    color: #0369A1;
    font-size: 28px;
    margin-bottom: 10px;
}

.subtitle {
    text-align: center;
    color: #666;
    margin-bottom: 30px;
}

label {
    display: block;
    margin-bottom: 8px;
    color: #333;
}

input {
    width: 100%;
    padding: 13px;
    border: 1px solid #BAE6FD;
    border-radius: 7px;
    margin-bottom: 20px;
    font-size: 15px;
}

input:focus {
    outline: none;
    border-color: #0284C7;
}

button {
    width: 100%;
    padding: 14px;
    background: #0284C7;
    color: white;
    border: none;
    border-radius: 7px;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background: #0369A1;
}

.error {
    background: #FCE7F3;
    color: #BE185D;
    padding: 12px;
    border-radius: 7px;
    text-align: center;
    margin-bottom: 20px;
}

</style>

</head>

<body>

<div class="login-box">

    <h2>LOGIN ADMIN</h2>

    <p class="subtitle">
        Sistem Informasi Daftar Produk
    </p>

    <?php if ($error != ""): ?>

        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>

    <form method="POST" action="login.php">

        <label>Username</label>

        <input
            type="text"
            name="username"
            placeholder="Masukkan username"
            required
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            placeholder="Masukkan password"
            required
        >

        <button type="submit">
            LOGIN
        </button>

    </form>

</div>

</body>
</html>