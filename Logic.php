<?php
session_start();

// Jika ada data dari form, simpan ke session
$host = "localhost";
$user = "root";        // ganti dengan user MySQL kamu
$pass = "";            // ganti dengan password MySQL kamu
$db   = "bebas";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$sql = "SELECT * FROM inforemaja ";

$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    var_dump($row);
}
die();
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
                <th>jk</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
        <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>".$row['id']."</td>
                        <td>".$row['nama']."</td>
                        <td>".$row['alias']."</td>
                        <td>".$row['lahir']."</td>
                        <td>".$row['jk']."</td>
                        <td>".$row['alamat']."</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='8' class='text-center'>Belum ada data</td></tr>";
            }
            ?>
            
        </tbody>
    </table>
</body>
</html>
