<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f2f5f9;
        }
        .form-box {
            width: 400px;
            margin: 80px auto;
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; margin-bottom: 20px; }
        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 14px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        button:hover { background: #0056b3; }
        a { text-decoration: none; display: block; text-align: center; margin-top: 10px; color: #007bff; }
    </style>
</head>
<body>
<div class="form-box">
    <h2>Tambah Data</h2>
    <form action="" method="post">
        <input type="text" name="nama" placeholder="Nama" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="pekerjaan" placeholder="Pekerjaan">
        <button type="submit" name="simpan">Simpan</button>
    </form>
    <a href="index.php">← Kembali</a>
</div>

<?php
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $pekerjaan = $_POST['pekerjaan'];

    $query = "INSERT INTO users (nama, email, pekerjaan) VALUES ('$nama', '$email', '$pekerjaan')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil disimpan!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data');</script>";
    }
}
?>
</body>
</html>
