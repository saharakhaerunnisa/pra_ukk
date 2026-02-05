<?php
    include 'koneksi.php';

    $sql = "SELECT * FROM inventaris";
    $query = mysqli_query($connect, $sql);

    $sqlPinjam = "SELECT * FROM peminjaman";
    $queryPinjam = mysqli_query($connect, $sqlPinjam);

     if(isset($_GET['id'])) {
        $id = mysqli_real_escape_string($connect, $_GET['id']);
        $sqlHapus = "DELETE FROM inventaris WHERE id_inventaris = '$id'";
        mysqli_query($connect, $sqlHapus);
        header("Location: admin.php");
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
    <h1>Halaman Admin</h1>
    <br><br>
    <a href="add.php">Tambah Data</a>
    |
    <a href="pinjam.php">Lihat Peminjaman</a>
    <br><br>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID Inventaris</th>
            <th>Nama Barang</th>
            <th>Kondisi</th>
            <th>stok</th>
            <th>Tanggal Register</th>
            <th>Foto</th>
            <th>Aksi</th>
        </tr>
        <tr>
            <?php
                if(mysqli_num_rows($query) > 0){
                    while($data = mysqli_fetch_array($query)){
            ?>
            <td><?= htmlspecialchars($data['id_inventaris']) ?></td>
            <td><?= htmlspecialchars($data['nama_barang']) ?></td>
            <td><?= htmlspecialchars($data['kondisi']) ?></td>
            <td><?= htmlspecialchars($data['stok']) ?></td>
            <td><?= htmlspecialchars($data['tanggal']) ?></td>
            <td><img src="uploads/<?= htmlspecialchars($data['foto']) ?>" width="100"></td>
            <td>
                <a href="edit.php?id_inventaris=<?= $data['id_inventaris']?>">Edit</a>
                <a href="admin.php?id=<?= $data['id_inventaris'] ?>" onclick=" return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php
                    }
                } else {
                    echo "<tr><td colspan='6'>Data tidak ditemukan</td></tr>";
                }
            ?>
    </table>
</body>
</html>