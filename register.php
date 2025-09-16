<?php
// Hubungkan ke database
include 'koneksi.php';

// Proses form saat dikirim dengan metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form input
    $username = $_POST['username'];
    $password_plain = $_POST['password'];

    // Enkripsi password menggunakan hash bawaan PHP
    $password = password_hash($password_plain, PASSWORD_DEFAULT);

    // Default role untuk user yang mendaftar adalah 'user'
    $role = 'user';

    // Cek apakah username sudah dipakai oleh pengguna lain
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        // Jika username sudah terdaftar, beri pesan kesalahan
        $error = "Username sudah digunakan. Silakan pilih yang lain.";
    } else {
        // Simpan data pengguna baru ke database
        $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
        if (mysqli_query($conn, $query)) {
            // Jika berhasil, redirect ke login dengan notifikasi sukses
            header("Location: login.php?pesan=register_berhasil");
            exit();
        } else {
            // Jika gagal simpan, tampilkan pesan kesalahan
            $error = "Registrasi gagal: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Perpustakaan</title>
    <style>
        /* Gaya untuk seluruh halaman */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                        url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #333;
        }

        /* Kontainer form register */
        .form-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            width: 380px;
            max-width: 90%;
            text-align: center;
        }

        /* Judul form */
        .form-container h2 {
            color: #2c3e50;
            margin-bottom: 25px;
            font-weight: 600;
        }

        /* Input text dan password */
        .form-container input {
            width: 100%;
            padding: 12px 15px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
            transition: border 0.3s;
        }

        /* Efek fokus input */
        .form-container input:focus {
            border-color: #3498db;
            outline: none;
        }

        /* Tombol submit */
        .form-container button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 12px;
            margin-top: 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            transition: background-color 0.3s;
        }

        /* Hover tombol */
        .form-container button:hover {
            background-color: #2980b9;
        }

        /* Pesan error saat username sudah digunakan atau gagal insert */
        .error {
            color: #e74c3c;
            margin: 15px 0;
            text-align: center;
            font-size: 14px;
        }

        /* Link ke halaman login */
        .login-link {
            margin-top: 20px;
            font-size: 14px;
            color: #7f8c8d;
        }

        /* Gaya link login */
        .login-link a {
            color: #3498db;
            text-decoration: none;
        }

        /* Hover link login */
        .login-link a:hover {
            text-decoration: underline;
        }

        /* Logo atau judul atas form */
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<!-- Kontainer utama form pendaftaran -->
<div class="form-container">
    <!-- Logo atau branding aplikasi -->
    <div class="logo">Perpustakaan Digital</div>
    
    <!-- Judul halaman -->
    <h2>Buat Akun Baru</h2>

    <!-- Form register -->
    <form method="POST" action="">
        <!-- Input username -->
        <input type="text" name="username" placeholder="Username" required>

        <!-- Input password -->
        <input type="password" name="password" placeholder="Password" required>

        <!-- Tombol daftar -->
        <button type="submit">Daftar Sekarang</button>
    </form>

    <!-- Tampilkan error jika ada -->
    <?php if (isset($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <!-- Link ke halaman login jika sudah punya akun -->
    <div class="login-link">
        Sudah punya akun? <a href="login.php">Masuk di sini</a>
    </div>
</div>

</body>
</html>
