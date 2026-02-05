<?php
    include 'koneksi.php';

    if(isset($_POST['submit'])) {
        $id_inventaris  = $_POST['id_inventaris'];
        $nama_barang    = $_POST['nama_barang'];
        $kondisi        = $_POST['kondisi'];
        $stok           = $_POST['stok'];
        $tanggal        = $_POST['tanggal'];
       
        // ==== HANDLE FOTO ====
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {

        $namaAsli = $_FILES['foto']['name'];
        $tmp      = $_FILES['foto']['tmp_name'];

        $ext = strtolower(pathinfo($namaAsli, PATHINFO_EXTENSION));
        $allow = ['jpg','jpeg','png'];

        if (!in_array($ext, $allow)) {
            die("Format foto tidak valid");
        }

        $namaFoto = time() . "_" . $namaAsli;
        $folder   = "uploads/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        if (move_uploaded_file($tmp, $folder . $namaFoto)) {
    // INSERT ke DB
                $query = "INSERT INTO inventaris 
                    (id_inventaris, nama_barang, kondisi, stok, tanggal, foto)
                    VALUES 
                    ('$id_inventaris', '$nama_barang', '$kondisi', $stok, '$tanggal', '$namaFoto')";

                mysqli_query($connect, $query);
                header("Location: admin.php");
                exit;

            } else {
                echo "Gagal memindahkan file";
            }

        } else {
            echo "File tidak terupload";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e3f2fd;
            padding: 20px;
        }
        
        h1 {
            color: #1565c0;
        }
        
        form {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            max-width: 500px;
        }
        
        label {
            color: #1565c0;
            font-weight: bold;
        }
        
        input[type="text"],
        input[type="number"],
        input[type="date"],
        input[type="file"],
        select {
            width: 100%;
            padding: 10px;
            border: 2px solid #1976d2;
            border-radius: 4px;
            box-sizing: border-box;
            margin-top: 5px;
        }
        
        select {
            cursor: pointer;
        }
        
        input[type="submit"] {
            background-color: #1976d2;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
        }
        
        input[type="submit"]:hover {
            background-color: #1565c0;
        }
    </style>
</head>
<body>
    <h1>Tambah Data Inventaris</h1>
    <br>
    <form action="" method="POST" enctype="multipart/form-data">
        <label for="id_inventaris">ID:</label><br>
        <input type="text" name="id_inventaris" required><br><br>

        <label for="nama_barang">Nama Barang:</label><br>
        <input type="text" name="nama_barang" required><br><br>

        <label for="kondisi">Kondisi:</label><br>
        <select name="kondisi" id="kondisi" required>
            <option value="">Pilih Kondisi</option>
            <option value="baik">Baik</option>
            <option value="perbaikan">Perbaikan</option>
        </select>
        
        <br><br>

        <label for="stok">Stok:</label><br>
        <input type="number" name="stok" required><br><br>

        <label for="tanggal">Tanggal Register:</label><br>
        <input type="date" name="tanggal" required><br><br>

        <label for="foto">Foto:</label><br>
        <input type="file" name="foto" required><br><br>

        <input type="submit" name="submit" value="Tambah Data">

    </form>
</body>
</html>