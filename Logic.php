<?php
session_start();

// Jika ada data dari form, simpan ke session
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = [
        'nama'   => $_POST['nm'],
        'alias'  => $_POST['Als'],
        'tgl'    => $_POST['tgl'],
        'jk'     => $_POST['jk'],
        'alamat' => $_POST['alm']
    ];
    $_SESSION['data'][] = $data;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Tersimpan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

    <h2 style="text-align: center;">Data Tersimpan</h2>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Alias</th>
                <th>Tgl. Lahir</th>
                <th>Status</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($_SESSION['data'])) {
                $no = 1;
                foreach ($_SESSION['data'] as $row) {
                    
                    // Hitung umur
                    $lahir = new DateTime($row['tgl']);
                    $sekarang = new DateTime();
                    $umur = $sekarang->diff($lahir)->y; // umur dalam tahun

                    // Tentukan status
                    if ($umur <= 5) {
                        $status = "Balita";
                    } elseif ($umur <= 17) {
                        $status = "Anak-anak";
                    } else {
                        $status = "Dewasa";
                    }

                    echo "<tr>
                        <td>".$no++."</td>
                        <td>".$row['nama']."</td>
                        <td>".$row['alias']."</td>
                        <td>".$row['tgl']."</td>
                        <td>".$status." (".$umur." th)</td>
                        <td>".$row['jk']."</td>
                        <td>".$row['alamat']."</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='7' class='text-center'>Belum ada data</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
