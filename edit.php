<?php include 'koneksi.php'; ?>
<?php
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$id"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f2f5f9; }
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
            background: #28a745;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        button:hover { background: #218838; }
        a { text-decoration: none; display: block; text-align: center; margin-top: 10px; color: #007bff; }
    </style>
</head>
<body>
<div class="form-box">
    <h2>Edit Data</h2>
    <form method="post">
        <input type="text" name="nama" value="<?= $data['nama'] ?>" required>
        <input type="email" name="email" value="<?= $data['email'] ?>" required>
        <input type="text" name="pekerjaan" value="<?= $data['pekerjaan'] ?>">
        <button type="submit" name="update">Update</button>
    </form>
    <a href="index.php">← Kembali</a>
</div>

<?php
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $pekerjaan = $_POST['pekerjaan'];

    $query = "UPDATE users SET nama='$nama', email='$email', pekerjaan='$pekerjaan' WHERE id=$id";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal update data');</script>";
    }
}
?>
</body>
</html>
