<?php
// Mulai sesi agar kita bisa akses data session seperti username dan role
session_start();

// Cek dulu, kalau belum login atau bukan admin, langsung alihkan ke halaman login
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin - Perpusku</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Reset margin bawaan dan set font utama */
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            background-attachment: fixed;
            color: #2c3e50;
            min-height: 100vh;
            position: relative;
        }

        /* Background pattern untuk tema perpustakaan */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(255,255,255,0.05) 0%, transparent 50%);
            background-size: 100px 100px;
            pointer-events: none;
            z-index: -1;
        }

        /* Styling bagian header */
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            color: #2c3e50;
            padding: 25px 30px;
            text-align: center;
            position: relative;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }

        /* Judul utama di header */
        header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        header h1 i {
            color: #3498db;
            font-size: 32px;
        }

        /* Deskripsi atau sapaan di bawah judul */
        header p {
            margin: 8px 0 0;
            font-size: 16px;
            color: #7f8c8d;
            font-weight: 500;
        }

        /* Tombol logout di pojok kanan atas */
        .logout {
            position: absolute;
            top: 50%;
            right: 30px;
            transform: translateY(-50%);
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            padding: 12px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Efek hover untuk tombol logout */
        .logout:hover {
            transform: translateY(-50%) translateY(-2px);
            box-shadow: 0 6px 20px rgba(231, 76, 60, 0.4);
        }

        /* Container untuk semua kartu di dashboard */
        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            padding: 40px 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Styling kartu di dashboard */
        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 35px 25px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        /* Gradient subtle di background kartu */
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #3498db, #2ecc71, #e74c3c);
        }

        /* Animasi saat hover di kartu */
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        /* Judul dalam kartu */
        .card h3 {
            margin: 20px 0 15px;
            font-size: 22px;
            font-weight: 600;
            color: #2c3e50;
        }

        /* Deskripsi dalam kartu */
        .card p {
            font-size: 15px;
            color: #7f8c8d;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        /* Styling tombol di dalam kartu */
        a.button {
            text-decoration: none;
            color: white;
            background: linear-gradient(135deg, #3498db, #2980b9);
            padding: 14px 28px;
            border-radius: 25px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
            transition: all 0.3s ease;
        }

        /* Efek hover untuk tombol */
        a.button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
        }

        /* Ikon di atas judul setiap kartu */
        .icon {
            font-size: 48px;
            margin-bottom: 15px;
            color: #3498db;
        }

        /* Container statistik */
        .statistics-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            margin: 20px 30px 40px;
            padding: 40px 30px;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }

        .statistics-title {
            text-align: center;
            margin-bottom: 40px;
            font-size: 24px;
            font-weight: 600;
            color: #2c3e50;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .statistics-title i {
            color: #3498db;
            font-size: 28px;
        }

        .charts-container {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
        }

        .chart-wrapper {
            flex: 1;
            max-width: 500px;
            min-width: 300px;
            background: rgba(255, 255, 255, 0.8);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .chart-title {
            text-align: center;
            margin-bottom: 20px;
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .chart-title i {
            color: #3498db;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .dashboard {
                grid-template-columns: 1fr;
                padding: 30px 20px;
            }
            
            header {
                padding: 20px 15px;
                text-align: left;
            }
            
            header h1 {
                font-size: 24px;
                justify-content: flex-start;
            }
            
            .logout {
                position: relative;
                top: auto;
                right: auto;
                transform: none;
                margin-top: 15px;
                align-self: flex-start;
            }
            
            .statistics-container {
                margin: 20px 15px;
                padding: 25px 20px;
            }
            
            .charts-container {
                flex-direction: column;
                gap: 30px;
            }
        }
    </style>
</head>
<body>

<header>
    <!-- Bagian atas halaman dengan sapaan dan tombol logout -->
    <h1><i class="fas fa-book-open"></i>Dashboard Admin - Perpusku</h1>
    <p>Selamat datang, <?= htmlspecialchars($_SESSION['username']) ?>!</p>
    <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i>Logout</a>
</header>

<!-- Isi utama dashboard berupa 3 fitur admin -->
<div class="dashboard">
    <div class="card">
        <div class="icon"><i class="fas fa-book"></i></div>
        <h3>Manajemen Buku</h3>
        <p>Tambah, edit, dan hapus koleksi buku perpustakaan</p>
        <a href="kelola_buku.php" class="button"><i class="fas fa-cogs"></i>Kelola Buku</a>
    </div>
    <div class="card">
        <div class="icon"><i class="fas fa-exchange-alt"></i></div>
        <h3>Data Transaksi</h3>
        <p>Kelola riwayat peminjaman dan pengembalian buku</p>
        <a href="transactions.php" class="button"><i class="fas fa-eye"></i>Lihat Transaksi</a>
    </div>
    <div class="card">
        <div class="icon"><i class="fas fa-users"></i></div>
        <h3>Manajemen Pengguna</h3>
        <p>Lihat semua akun pengguna yang terdaftar</p>
        <a href="kelola_user.php" class="button"><i class="fas fa-user-friends"></i>Lihat User</a>
    </div>
</div>

<div class="statistics-container">
    <h2 class="statistics-title"><i class="fas fa-chart-bar"></i>Statistik Peminjaman</h2>
    <div class="charts-container">
        <div class="chart-wrapper">
            <h3 class="chart-title"><i class="fas fa-trophy"></i>Buku Terpopuler</h3>
            <canvas id="chartBuku" height="250"></canvas>
        </div>
        <div class="chart-wrapper">
            <h3 class="chart-title"><i class="fas fa-calendar-alt"></i>Jumlah Peminjam per Bulan</h3>
            <canvas id="chartBulan" height="250"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
fetch('data_statistik.php')
    .then(res => res.json())
    .then(data => {
        const ctxBuku = document.getElementById('chartBuku').getContext('2d');
        const ctxBulan = document.getElementById('chartBulan').getContext('2d');

        new Chart(ctxBuku, {
            type: 'bar',
            data: {
                labels: data.top_buku.map(d => d.judul_buku),
                datasets: [{
                    label: 'Jumlah Dipinjam',
                    data: data.top_buku.map(d => d.total),
                    backgroundColor: 'rgba(52, 152, 219, 0.7)'
                }]
            }
        });

        new Chart(ctxBulan, {
            type: 'bar',
            data: {
                labels: data.peminjam_bulanan.map(d => d.bulan),
                datasets: [{
                    label: 'Jumlah Peminjam',
                    data: data.peminjam_bulanan.map(d => d.total),
                    backgroundColor: 'rgba(46, 204, 113, 0.7)',
                    borderColor: 'rgba(46, 204, 113, 1)',
                    fill: true,
                    tension: 0.3
                }]
            }
        });
    });
</script>
</body>
</html>