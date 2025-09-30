<?php include('server.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Respons Pesan</title>
</head>
<body>
    <h1>Daftar Pesan</h1>
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Pesan</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $pesanList = getPesan();
            if ($pesanList->num_rows > 0) {
                while ($row = $pesanList->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['nama']}</td>
                            <td>{$row['pesan']}</td>
                            <td>{$row['waktu']}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='3'>Belum ada pesan.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
