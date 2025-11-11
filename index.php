<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pengguna</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f2f5f9;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        a.btn {
            display: inline-block;
            padding: 10px 18px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
        }
        a.btn:hover { background: #0056b3; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th, table td {
            border-bottom: 1px solid #ddd;
            text-align: center;
            padding: 12px;
        }
        table th {
            background: #007bff;
            color: white;
        }
        a.edit {
            background: #ffc107;
            color: #000;
            padding: 6px 10px;
            border-radius: 6px;
            text-decoration: none;
        }
        a.delete {
            background: #dc3545;
            color: white;
            padding: 6px 10px;
            border-radius: 6px;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>📋 Data Pengguna</h2>
    <a href="add.php" class="btn">+ Tambah Data</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Pekerjaan</th>
            <th>Aksi</th>
        </tr>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['nama']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['pekerjaan']}</td>
                    <td>
                        <a href='edit.php?id={$row['id']}' class='edit'>Edit</a>
                        <a href='delete.php?id={$row['id']}' class='delete' onclick='return confirm(\"Yakin hapus data ini?\")'>Hapus</a>
                    </td>
                 </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
