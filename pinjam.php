<?php
    include 'koneksi.php';

    $sql = "SELECT * FROM peminjaman";
    $query = mysqli_query($connect, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman</title>
</head>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e3f2fd;
            padding: 20px;
        }
        
        h1 {
            color: #1565c0;
        }
        
        a {
            color: #1976d2;
            text-decoration: none;
            font-weight: bold;
        }
        
        a:hover {
            text-decoration: underline;
        }
        
        form {
            margin: 20px 0;
        }
        
        input[type="text"] {
            padding: 8px;
            border: 2px solid #1976d2;
            border-radius: 4px;
            width: 250px;
        }
        
        button {
            padding: 8px 20px;
            background-color: #1976d2;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        
        button:hover {
            background-color: #1565c0;
        }
        
        table {
            width: 100%;
            background-color: white;
            border-collapse: collapse;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        th {
            background-color: #1976d2;
            color: white;
            padding: 12px;
            text-align: left;
        }
        
        td {
            padding: 10px;
            border-bottom: 1px solid #bbdefb;
        }
        
        tr:hover {
            background-color: #f5f5f5;
        }
        
        img {
            border-radius: 4px;
        }
    </style>
<body>
    <h1>Halaman Pinjam Barang</h1>
    <br><br>
    <a href="tambah.php">Tambah Data Peminjaman</a> |
    <a href="admin.php">Kembali ke Admin</a>
    <br><br>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID Inventaris</th>
            <th>Nama Peminjam</th>
            <th>Nama Barang</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
            <th>Petugas</th>
        </tr>
        <tr>
            <?php
                if(mysqli_num_rows($query) > 0){
                    while($data = mysqli_fetch_array($query)){
            ?>
            <td><?= htmlspecialchars($data['id_inventaris'])?></td>
            <td><?= htmlspecialchars($data['nama_peminjam']) ?></td>
            <td><?= htmlspecialchars($data['nama_barang']) ?></td>
            <td><?= htmlspecialchars($data['tanggal_pinjam']) ?></td>
            <td><?= htmlspecialchars($data['tanggal_kembali']) ?></td>
            <td><?= htmlspecialchars($data['status'] ?? '') ?></td>
            <td><?= htmlspecialchars($data['petugas']) ?></td>
        </tr>
        <?php
                    }
                } else {
                    echo "<tr><td colspan='7'>Data tidak ditemukan</td></tr>";
                }
            ?>
</body>
</html>