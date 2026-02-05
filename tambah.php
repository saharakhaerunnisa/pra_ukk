<?php
    include 'koneksi.php';

    if (isset($_POST['submit'])) {

        $id             = (int) $_POST['id'];
        $id_inventaris  = $_POST['id_inventaris'];
        $nama_barang    = $_POST['nama_barang'];
        $nama_peminjam  = $_POST['nama_peminjam'];
        $tanggal_pinjam = $_POST['tanggal_pinjam'];
        $tanggal_kembali= $_POST['tanggal_kembali'];
        $status         = $_POST['status'];
        $petugas        = $_POST['petugas'];

        mysqli_begin_transaction($connect);

        try {
            $qStok = mysqli_query(
                $connect,
                "SELECT stok FROM inventaris WHERE id_inventaris = '$id_inventaris' FOR UPDATE"
            );
            $dataStok = mysqli_fetch_assoc($qStok);

            if (!$dataStok) {
                throw new Exception("Barang tidak ditemukan");
            }

            if ($dataStok['stok'] <= 0) {
                throw new Exception("Stok habis");
            }

            $queryPinjam = "INSERT INTO peminjaman 
                (id, id_inventaris, nama_barang, nama_peminjam, 
                tanggal_pinjam, tanggal_kembali, status, petugas)
                VALUES (
                    $id, '$id_inventaris', '$nama_barang', '$nama_peminjam',
                    '$tanggal_pinjam', '$tanggal_kembali', '$status', '$petugas'
                )";

            if (!mysqli_query($connect, $queryPinjam)) {
                throw new Exception("Gagal insert peminjaman");
            }

            if ($status == 'belum_kembali') {
                $queryUpdate = "UPDATE inventaris 
                                SET stok = stok - 1 
                                WHERE id_inventaris = '$id_inventaris' 
                                AND stok > 0";
                mysqli_query($connect, $queryUpdate);
            }

            mysqli_commit($connect); // ← WAJIB
            header('Location: pinjam.php');
            exit;


        } catch (Exception $e) {
            mysqli_rollback($connect);
            echo "Error: " . $e->getMessage();
        }
    }
?>
      


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peminjaman</title>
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
    <h1>Tambah Peminjaman</h1>

    <form action="" method="POST">
        <label for="id">ID:</label>
        <input type="number" name="id" required><br><br>

        <label for="id_inventaris">ID Inventaris:</label>
        <select name="id_inventaris" id="id_inventaris" required>
            <option value="">Pilih ID Inventaris</option>
            <?php
                $sql = "SELECT id_inventaris, nama_barang FROM inventaris";
                $result = mysqli_query($connect, $sql);
                while($row = mysqli_fetch_assoc($result)){
                    echo "<option value='" . htmlspecialchars($row['id_inventaris']) . "'>" . 
                         htmlspecialchars($row['id_inventaris']) ."</option>";
                }
            ?>
        </select><br><br>

        <label for="nama_barang">Nama Barang:</label>
        <select name="nama_barang" id="nama_barang" required>
            <option value="">Pilih Nama Barang</option>
            <?php
                $sql = "SELECT id_inventaris, nama_barang FROM inventaris";
                $result = mysqli_query($connect, $sql);
                while($row = mysqli_fetch_assoc($result)){
                    echo "<option value='" . htmlspecialchars($row['nama_barang']) . "'>" . 
                         htmlspecialchars($row['nama_barang']) ."</option>";
                }
            ?>
        </select><br><br>

        <label for="nama_peminjam">Nama Peminjam:</label>
        <input type="text" name="nama_peminjam" required><br><br>

        <label for="tanggal_pinjam">Tanggal Pinjam:</label>
        <input type="date" name="tanggal_pinjam" required><br><br>

        <label for="tanggal_kembali">Tanggal Kembali:</label>
        <input type="date" name="tanggal_kembali" required><br><br>

        <label for="status">Status:</label>
        <select name="status" id="status">
            <option value="">Pilih status</option>
            <option value="sudah_kembali">Sudah Kembali</option>
            <option value="belum_kembali">Belum Dikembalikan</option>  
            <option value="proses">Proses</option>
        </select><br><br>

        <label for="petugas">Petugas:</label>
        <input type="text" name="petugas" required><br><br>
        
        <button type="submit" name="submit" value="submit">Tambah Peminjaman</button>
    </form>
</body>
</html>