<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Perhitungan Modern</title>
    <style>
        /* Reset dan Font Dasar (Sama dengan input.php agar konsisten) */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #eef2f7;
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        /* Desain Kartu Hasil */
        .result-box {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            overflow: hidden; /* Agar header rounded cornernya pas */
            animation: slideIn 0.5s ease-out; /* Animasi masuk */
        }

        /* Header Kartu */
        .result-header {
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%); /* Gradient Hijau */
            color: white;
            padding: 25px;
            text-align: center;
        }
        .result-header h2 {
            margin: 0;
            font-size: 24px;
        }

        /* Konten Data */
        .result-content {
            padding: 30px;
        }

        /* Styling Baris Data */
        .data-row {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        .data-row:last-child {
            border-bottom: none; /* Hilangkan garis di data terakhir */
        }
        .data-label {
            font-weight: 600;
            color: #666;
        }
        .data-value {
            font-weight: 700;
            color: #2c3e50;
            text-align: right;
        }
        /* Highlight khusus untuk Gaji */
        .highlight-gaji {
            color: #27ae60; /* Warna hijau untuk uang */
            font-size: 1.2em;
        }

        /* Styling Tombol Kembali */
        .btn-back-container {
            padding: 0 30px 30px 30px;
        }
        .btn-back {
            display: block;
            width: 100%;
            text-align: center;
            background: #95a5a6;
            color: white;
            padding: 15px;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            transition: background 0.3s ease;
        }
        .btn-back:hover {
            background: #7f8c8d;
        }

        /* Styling Pesan Error */
        .error-box {
            text-align: center; padding: 40px; color: #e74c3c;
        }

        /* Keyframe Animasi */
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="result-box">
    <?php
    if (isset($_POST['submit'])) {
        $nama = htmlspecialchars($_POST['nama']);
        $tgl_lahir = $_POST['tgl_lahir'];
        $pekerjaan = $_POST['pekerjaan'];
        
        // Hitung Umur
        $lahir = new DateTime($tgl_lahir);
        $hari_ini = new DateTime();
        $umur = $hari_ini->diff($lahir)->y;

        // Hitung Gaji
        $gaji = 0;
        switch ($pekerjaan) {
            case 'Manager': $gaji = 15000000; break;
            case 'Programmer': $gaji = 10000000; break;
            case 'Desainer': $gaji = 8000000; break;
            case 'Admin': $gaji = 5000000; break;
        }
        
        // TAMPILAN OUTPUT MODERN
        ?>
        <div class="result-header">
            <h2>Detail Karyawan</h2>
        </div>
        
        <div class="result-content">
            <div class="data-row">
                <span class="data-label">Nama Lengkap</span>
                <span class="data-value"><?php echo $nama; ?></span>
            </div>
            <div class="data-row">
                <span class="data-label">Tanggal Lahir</span>
                <span class="data-value"><?php echo date('d F Y', strtotime($tgl_lahir)); ?></span>
            </div>
            <div class="data-row">
                <span class="data-label">Umur Saat Ini</span>
                <span class="data-value"><?php echo $umur; ?> Tahun</span>
            </div>
            <div class="data-row">
                <span class="data-label">Jabatan</span>
                <span class="data-value"><?php echo $pekerjaan; ?></span>
            </div>
            <div class="data-row" style="background-color: #f0fff4; border-radius: 8px; padding: 15px;">
                <span class="data-label" style="align-self: center;">Gaji Pokok</span>
                <span class="data-value highlight-gaji">Rp <?php echo number_format($gaji, 0, ',', '.'); ?></span>
            </div>
        </div>

        <div class="btn-back-container">
            <a href="input.php" class="btn-back">← Hitung Karyawan Lain</a>
        </div>
        <?php
        
    } else {
        // Jika akses langsung tanpa form
        echo "<div class='error-box'>";
        echo "<h3>Akses Ditolak!</h3>";
        echo "<p>Silakan isi formulir terlebih dahulu.</p>";
        echo "<br><a href='input.php' class='btn-back' style='background:#e74c3c;'>Ke Halaman Form</a>";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>