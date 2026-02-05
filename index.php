<?php
    include 'koneksi.php';

    $keyword = "";
    if(isset($_GET['keyword'])){
        $keyword = $_GET['keyword'];
    }

    $sql = "SELECT * FROM inventaris
            WHERE nama_barang LIKE '%$keyword%'";
    $query = mysqli_query($connect, $sql);
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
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
    <h1>Halaman Home</h1>
    <br>
    <a href="admin.php">Halaman Admin</a>
    <br><br><br>
    <form method="GET" action="index.php">
        <input type="text" name="keyword" placeholder="Cari nama barang..." value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit">Cari</button>
    </form><br>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID Inventaris</th>
            <th>Nama Barang</th>
            <th>Kondisi</th>
            <th>Stok</th>
            <th>Tanggal Register</th>
            <th>Foto</th>
        </tr>
        <?php
            if(mysqli_num_rows($query) > 0){
                while($data = mysqli_fetch_array($query)){
        ?>
        <tr>
            <td><?= htmlspecialchars($data['id_inventaris']) ?></td>
            <td><?= htmlspecialchars($data['nama_barang']) ?></td>
            <td><?= htmlspecialchars($data['kondisi']) ?></td>
            <td><?= htmlspecialchars($data['stok']) ?></td>
            <td><?= htmlspecialchars($data['tanggal']) ?></td>
            <td><img src="uploads/<?= htmlspecialchars($data['foto']) ?>" width="100"></td>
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