<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Modern</title>
    <style>
        /* Reset dan Font Dasar */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #eef2f7; /* Warna latar belakang yang lembut */
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        /* Desain Kartu Container */
        .container {
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08); /* Bayangan halus */
            width: 100%;
            max-width: 450px; /* Lebar maksimal sedikit diperbesar */
            transition: transform 0.3s ease;
        }
        .container:hover {
            transform: translateY(-5px); /* Efek naik sedikit saat di-hover */
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
            font-weight: 600;
        }

        /* Styling Form Elements */
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }

        input[type="text"],
        input[type="date"],
        select {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 20px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
            background-color: #f9f9f9;
        }

        /* Efek saat input diklik (Fokus) */
        input:focus, select:focus {
            border-color: #4a90e2; /* Warna biru saat fokus */
            background-color: #fff;
            outline: none;
            box-shadow: 0 0 8px rgba(74, 144, 226, 0.2);
        }

        /* Styling Tombol dengan Gradient */
        button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%); /* Gradient Biru */
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: opacity 0.3s ease, transform 0.2s ease;
            box-shadow: 0 5px 15px rgba(74, 144, 226, 0.3);
        }

        button:hover {
            opacity: 0.9;
            transform: scale(1.02); /* Sedikit membesar saat di-hover */
        }
        button:active {
            transform: scale(0.98);
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Input Data Karyawan</h2>
    <form method="POST" action="hasil.php">
        <label for="nama">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" placeholder="Contoh: Bagus Sulistyo" required>

        <label for="tgl_lahir">Tanggal Lahir</label>
        <input type="date" id="tgl_lahir" name="tgl_lahir" required>

        <label for="pekerjaan">Jabatan</label>
        <select id="pekerjaan" name="pekerjaan" required>
            <option value="">-- Pilih Jabatan --</option>
            <option value="Manager">Manager</option>
            <option value="Programmer">Programmer</option>
            <option value="Desainer">Desainer Grafis</option>
            <option value="Admin">Staff Admin</option>
        </select>

        <button type="submit" name="submit">Hitung Gaji Sekarang</button>
    </form>
</div>

</body>
</html>