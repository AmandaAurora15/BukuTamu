<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ebook Guest SMK AK NB</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f4f4f4;
        }

        .navbar {
            background: linear-gradient(135deg, #28a745, #ffc107); 
            color: #333;
            padding: 25px;
            display: flex;
            flex-direction: column;
            align-items: center; 
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .navbar .title {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 15px;
        }

        .navbar img {
            max-width: 80px;
            height: auto;
            margin-right: 0;
            margin-bottom: 15px;
        }

        .navbar h1 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }

        .navbar ul {
            list-style: none;
            margin: 10px 0 0 0;
            padding: 0;
            display: flex;
            flex-direction: row;
            justify-content: center;
        }

        .navbar li {
            margin: 0 10px;
        }

        .navbar a {
            color: #333;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 4px;
            transition: background 0.3s;
            font-weight: bold;
        }

        .navbar a:hover {
            background: #32CD32;
        }

        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 15px;
        }

        .dashboard {
            text-align: center;
            padding: 50px;
            background: linear-gradient(135deg, #f0f8e4, #fffacd);
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            color: #333;
        }

        .dashboard h2 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .dashboard p {
            font-size: 18px;
        }

        .card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .card-header {
            background: linear-gradient(135deg, #28a745, #ffc107);
            color: #333;
            padding: 20px 25px;
            text-align: center;
        }

        .card-header h4 {
            margin: 0;
            font-weight: 600;
        }

        .card-body {
            padding: 10px;
        }

        .btn {
            display: inline-block;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            color: white;
            font-size: 14px;
            cursor: pointer;
            margin-top: 10px;
            margin-bottom: 10px;
            transition: background 0.3s;
        }

        .btn-success {
            background-color: #28a745;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        .btn-primary {
            background-color: #ffc107;
            color: #333;
        }

        .btn-primary:hover {
            background-color: #e0a800;
        }

        .btn-danger {
            background-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .btn-sm {
            padding: 4px 10px;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th, table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        table th {
            background-color: #f0e68c;
            font-weight: bold;
            color: #333;
        }

        table tbody tr:hover {
            background-color: #f5f5dc;
        }

        table tbody tr:nth-child(even) {
            background-color: #faf0e6;
        }

        .print-btn {
            margin-top: 10px;
        }

        @media print {
            .navbar, .btn, .print-btn {
                display: none;
            }
            body {
                background: white;
            }
            .container {
                margin: 0;
                padding: 0;
            }
            .card {
                box-shadow: none;
                border: 1px solid #000;
            }
        }
    </style>
</head>
<body>

<div class="navbar">
    <div class="title">
        <img src="logo smk.png" alt="Logo SMK AK NB">
        <h1>E-Guest Book SMK AK Nusa Bangsa</h1>
    </div>
    <ul>
        <li><a href="?page=home">Beranda</a></li>
        <li><a href="?page=guestbook">Buku Tamu</a></li>
        <li><a href="?page=report">Laporan</a></li>
    </ul>
</div>

<div class="container">
    <?php

    $page = isset($_GET['page']) ? $_GET['page'] : 'home';

    switch ($page) {
        case 'home':
            echo '<div class="dashboard">
                      <h2>Selamat Datang</h2>
                      <p>di Sistem Buku Tamu Digital SMK AK Nusa Bangsa untuk resepsionis</p>
                    </div>';
            break;

        case 'guestbook':
            echo '<div class="card">
                      <div class="card-header">
                          <h4>DATA BUKU TAMU</h4>
                      </div>
                      <div class="card-body">
                          <a href="tambah.php" class="btn btn-success">TAMBAH DATA</a>
                          <table>
                              <thead>
                                  <tr>
                                      <th>No.</th>
                                      <th>Nama</th>
                                      <th>Asal Instansi / Orang Tua</th>
                                      <th>Tujuan Bertemu</th>
                                      <th>Jam Masuk</th>
                                      <th>Tanggal Kunjungan</th>
                                      <th>Keperluan</th>
                                      <th>Aksi</th>
                                  </tr>
                              </thead>
                              <tbody>';
            $no = 1;

            if (isset($connection)) {
                $data = mysqli_query($connection, "SELECT * FROM tbl_bukutamu ORDER BY id_tamu DESC");
                while ($row = mysqli_fetch_array($data)) {
                    echo '<tr>
                              <td>' . $no++ . '</td>
                              <td>' . $row['nama'] . '</td>
                              <td>' . $row['instansi'] . '</td>
                              <td>' . $row['tujuan'] . '</td>
                              <td>' . $row['jam_masuk'] . '</td>
                              <td>' . $row['tanggal_kunjungan'] . '</td>
                              <td>' . $row['keperluan'] . '</td>
                              <td>
                                  <a href="edit.php?id=' . $row['id_tamu'] . '" class="btn btn-primary btn-sm">Edit</a>
                                  <a href="hapus.php?id=' . $row['id_tamu'] . '" onclick="return confirm(\'Yakin hapus?\');" class="btn btn-danger btn-sm">Hapus</a>
                              </td>
                          </tr>';
                }
            } else {
                 echo '<tr><td colspan="8">Koneksi database gagal. Pastikan koneksi.php sudah benar.</td></tr>';
            }
            echo '</tbody></table></div></div>';
            break;

        case 'report':
            echo '<div class="card">
                      <div class="card-header">
                          <h4>LAPORAN BUKU TAMU</h4>
                      </div>
                      <div class="card-body">
                          <button onclick="window.print()" class="btn btn-primary print-btn">Cetak Laporan</button>
                          <table>
                              <thead>
                                  <tr>
                                      <th>No.</th>
                                      <th>Nama</th>
                                      <th>Asal Instansi / Orang Tua</th>
                                      <th>Tujuan Bertemu</th>
                                      <th>Jam Masuk</th>
                                      <th>Tanggal Kunjungan</th>
                                      <th>Keperluan</th>
                                  </tr>
                              </thead>
                              <tbody>';
            $no = 1;
            if (isset($connection)) {
                $data = mysqli_query($connection, "SELECT * FROM tbl_bukutamu ORDER BY id_tamu DESC");
                while ($row = mysqli_fetch_array($data)) {
                    echo '<tr>
                              <td>' . $no++ . '</td>
                              <td>' . $row['nama'] . '</td>
                              <td>' . $row['instansi'] . '</td>
                              <td>' . $row['tujuan'] . '</td>
                              <td>' . $row['jam_masuk'] . '</td>
                              <td>' . $row['tanggal_kunjungan'] . '</td>
                              <td>' . $row['keperluan'] . '</td>
                          </tr>';
                }
            } else {
                 echo '<tr><td colspan="7">Koneksi database gagal. Pastikan koneksi.php sudah benar.</td></tr>';
            }
            echo '</tbody></table></div></div>';
            break;

        default:
            echo '<div class="dashboard"><h2>Halaman tidak ditemukan</h2></div>';
            break;
    }
    ?>
</div>

</body>
</html>