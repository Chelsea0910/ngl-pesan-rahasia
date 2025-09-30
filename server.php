<?php
include('koneksi.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Pesan</title>
    <style>
        body {
            background: linear-gradient(135deg, #ff88a6, #ffccd5);
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .box {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 350px;
            width: 100%;
        }
        h1 {
            font-size: 22px;
            margin-bottom: 15px;
            color: #ff88a6;
        }
        .error {
            color: red;
            font-size: 18px;
            margin-bottom: 15px;
        }
        a {
            display: inline-block;
            margin: 8px;
            background: #ff88a6;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }
        a:hover {
            background: #ff6e94;
        }
    </style>
</head>
<body>

<div class="box">
<?php
// Fungsi untuk menyimpan pesan
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $pesan = $_POST['pesan'];
    $waktu = date('Y-m-d H:i:s'); // Waktu otomatis diambil dari server

    $sql = "INSERT INTO pesan (nama, pesan, waktu) VALUES ('$nama', '$pesan', '$waktu')";
    if ($conn->query($sql) === TRUE) {
        echo '<h1>✅ Makasih udah kirim pesan ❤️</h1>';
        echo '<a href="dashboard.php">Kirim Lagi</a>';
        echo '<a href="respon.php">Lihat Pesan</a>';
    } else {
        echo '<div class="error">❌ Error: ' . $conn->error . '</div>';
        echo '<a href="dashboard.php">Coba Lagi</a>';
    }
}

// Fungsi untuk menampilkan data pesan
function getPesan() {
    global $conn;
    $sql = "SELECT * FROM pesan ORDER BY waktu DESC";
    $result = $conn->query($sql);
    return $result;
}
?>
</div>

</body>
</html>
