<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $pemilik = htmlspecialchars($_POST['pemilik']);
    $hewan   = htmlspecialchars($_POST['hewan']);
    $jenis   = htmlspecialchars($_POST['jenis']);
    $tanggal = htmlspecialchars($_POST['tanggal']);

    // Format data yang akan disimpan
    $data = $pemilik . " | " .
            $hewan . " | " .
            $jenis . " | " .
            $tanggal . PHP_EOL;

    // Simpan ke file booking_klinik.txt
    file_put_contents("booking_klinik.txt", $data, FILE_APPEND);

} else {
    header("Location: index.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reservasi Berhasil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div style="max-width:600px;margin:80px auto;padding:30px;background:white;border-radius:15px;text-align:center;box-shadow:0 5px 15px rgba(0,0,0,.1);">

    <h1 style="color:#2b7cff;">Reservasi Berhasil!</h1>

    <p>Terima kasih, data reservasi Anda telah berhasil disimpan.</p>

    <br>

    <a href="index.php" class="btn">Kembali ke Beranda</a>

</div>

</body>
</html>