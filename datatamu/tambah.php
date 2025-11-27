<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tamu</title>

    <style>
        body {
            background: #f7f7f7;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 0 15px;
        }

        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 100%;
        }

        .card-header {
            background: linear-gradient(135deg, #28a745, #ffc107);
            color: white;
            text-align: center;
            padding: 20px;
        }

        .card-header h4 {
            margin: 0;
            font-weight: 600;
        }

        .card-body {
            padding: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }

        input, textarea {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
            width: 100%;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
        }

        button, .btn {
            display: inline-block;
            padding: 10px;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            color: white;
            font-size: 14px;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
            box-sizing: border-box;
        }

        .btn-success {
            background-color: #28a745;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        .btn-secondary {
            background-color: #6c757d;
        }

        .btn-secondary:hover {
            background-color: #545b62;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>FORM TAMBAH TAMU</h4>
        </div>

        <div class="card-body">
            <form method="POST">

                <label>Nama</label>
                <input type="text" name="nama" required>

                <label>Asal Instansi / Orang Tua</label>
                <input type="text" name="instansi" required>

                <label>Tujuan Bertemu</label>
                <input type="text" name="tujuan" required>

                <label>Jam Masuk</label>
                <input type="time" name="jam_masuk" required>

                <label>Tanggal Kunjungan</label>
                <input type="date" name="tanggal_kunjungan" required>

                <label>Keperluan</label>
                <textarea name="keperluan" rows="4" required></textarea>

                <button class="btn btn-success" name="simpan">SIMPAN</button>
                <a href="index.php" class="btn btn-secondary">KEMBALI</a>
            </form>
        </div>
    </div>
</div>

<?php
if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $instansi = $_POST['instansi'];
    $tujuan = $_POST['tujuan'];
    $jam_masuk = $_POST['jam_masuk'];
    $keperluan = $_POST['keperluan'];
    $tanggal = $_POST['tanggal_kunjungan'];

    $query = "INSERT INTO tbl_bukutamu 
                (nama, instansi, tujuan, jam_masuk, keperluan, tanggal_kunjungan)
              VALUES
                ('$nama', '$instansi', '$tujuan', '$jam_masuk', '$keperluan', '$tanggal')";

    mysqli_query($connection, $query) or die(mysqli_error($connection));

    header("Location: index.php");
    exit;

    echo "<script>alert('Data berhasil ditambahkan');window.location='index.php';</script>";
}
?>
</body>
</html>