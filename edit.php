<?php
    include 'koneksi.php';

    $id = $_GET['id_inventaris'];
    $query = "SELECT * FROM inventaris WHERE id_inventaris = '$id'";
    $result = mysqli_query($connect, $query);
    $data = mysqli_fetch_assoc($result);

    if(isset($_POST['update'])) {
        $id_inventaris  = $_POST['id_inventaris'];
        $nama_barang    = $_POST['nama_barang'];
        $kondisi        = $_POST['kondisi'];
        $stok           = $_POST['stok'];
        $tanggal        = $_POST['tanggal'];

        $foto_lama     = $_POST['foto_lama'];

        // default: pakai foto lama
        $foto_final = $foto_lama;

        // kalau upload foto baru
        if (!empty($_FILES['foto']['name'])) {

            $namaAsli = $_FILES['foto']['name'];
            $tmp      = $_FILES['foto']['tmp_name'];

            $ext = strtolower(pathinfo($namaAsli, PATHINFO_EXTENSION));
            $allow = ['jpg', 'jpeg', 'png'];

            if (!in_array($ext, $allow)) {
                die("Format foto tidak diizinkan");
            }

            $foto_baru = time() . "_" . $namaAsli;
            $folder = "uploads/";

            if (!is_dir($folder)) {
                mkdir($folder, 0777, true);
            }
            if (move_uploaded_file($tmp, $folder . $foto_baru)) {

            // hapus foto lama
            if (!empty($foto_lama) && file_exists($folder . $foto_lama)) {
                unlink($folder . $foto_lama);
            }

            $foto_final = $foto_baru;
        }
    }

        $sql = "UPDATE inventaris SET
                  id_inventaris = '$id_inventaris',
                  nama_barang   = '$nama_barang',
                  kondisi       = '$kondisi',
                  stok          = '$stok',
                  tanggal       = '$tanggal',
                  foto          = '$foto_final'
                  WHERE id_inventaris = '$id'";

        if(mysqli_query($connect, $sql)){
            header('Location: admin.php');
        } else {
            echo "Error: " . mysqli_error ($connect);
        }
    }     
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>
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
    <h1>Edit Data</h1><br>

    <form action="" method="POST" enctype="multipart/form-data">
            
    <label for="id_inventaris">ID:</label><br>
    <input type="text" name="id_inventaris" value="<?= $data['id_inventaris'] ?>" required><br><br>

    <label for="nama_barang">Nama Barang:</label><br>
    <input type="text" name="nama_barang" value="<?= $data['nama_barang'] ?>" required><br><br>

    <label for="kondisi">Kondisi:</label><br>
    <input type="text" name="kondisi" value="<?= $data['kondisi'] ?>" required><br><br>

    <label for="stok">Stok:</label><br>
    <input type="text" name="stok" value="<?= $data['stok'] ?>" required><br><br>

    <label for="tanggal">Tanggal:</label><br>
    <input type="date" name="tanggal" value="<?= $data['tanggal'] ?>" required><br><br>

    <input type="hidden" name="foto_lama" value="<?= $data['foto'] ?>">

    <label>Foto Lama:</label><br>
    <?php if (!empty($data['foto'])): ?>
        <img src="uploads/<?= htmlspecialchars($data['foto']) ?>" width="120"><br><br>
    <?php endif; ?>

    <label>Ganti Foto (opsional):</label><br>
    <input type="file" name="foto"><br><br>
    
    <button type="submit" name="update" value="update">Edit Data</button>
    </form>


</body>
</html>