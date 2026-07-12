<?php

$file = "views_klinik.txt";

if (!file_exists($file)) {
    file_put_contents($file, "0");
}

$jumlah = (int) file_get_contents($file);
$jumlah++;

file_put_contents($file, $jumlah);

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PawDocs | Reservasi Klinik Hewan</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>
 <header>
    <div class="container">

        <h2 class="logo">🐾 PawDocs</h2>

        <nav>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#layanan">Layanan</a></li>
                <li><a href="#reservasi">Reservasi</a></li>
            </ul>
        </nav>

    </div>
 </header>

 <section class="hero">

    <div class="hero-text">

        <h1>Reservasi Klinik Hewan</h1>

        <p>
            Memberikan pelayanan kesehatan terbaik untuk hewan
            kesayangan Anda dengan dokter berpengalaman,
            fasilitas modern, dan pelayanan yang ramah.
        </p>

        <a href="#reservasi" class="btn">
            Reservasi Sekarang
        </a>

    </div>

</section>

<section id="layanan">

    <h2>Layanan Kami</h2>

    <div class="cards">

        <div class="card">

            <img src="pemeriksaan.jpg" alt="Pemeriksaan">

            <h3>Pemeriksaan Umum</h3>

            <p>
                Konsultasi dokter, pemeriksaan kesehatan,
                suhu tubuh, dan berat badan.
            </p>

            <h4>Rp75.000</h4>

        </div>

        <div class="card">

            <img src="vaksin.jpg" alt="Vaksin">

            <h3>Vaksinasi</h3>

            <p>
                Vaksin anjing dan kucing lengkap
                beserta pemeriksaan awal.
            </p>

            <h4>Rp150.000</h4>

        </div>

        <div class="card">

            <img src="grooming.jpg" alt="Grooming">

            <h3>Grooming</h3>

            <p>
                Mandi, potong bulu,
                membersihkan telinga dan kuku.
            </p>

            <h4>Rp100.000</h4>

        </div>

    </div>

</section>

<section id="reservasi">

    <h2>Form Reservasi Klinik</h2>

    <form id="formReservasi" action="proses.php" method="POST">

        <div class="input-group">
            <label>Nama Pemilik</label>
            <input type="text" name="pemilik" id="pemilik">
            <small id="errPemilik"></small>
        </div>

        <div class="input-group">
            <label>Nama Hewan</label>
            <input type="text" name="hewan" id="hewan">
            <small id="errHewan"></small>
        </div>

        <div class="input-group">
            <label>Jenis Hewan</label>
            <select name="jenis" id="jenis">
                <option value="">-- Pilih Jenis Hewan --</option>
                <option>Kucing</option>
                <option>Anjing</option>
                <option>Kelinci</option>
                <option>Burung</option>
            </select>
        </div>

        <div class="input-group">
            <label>Tanggal Booking</label>
            <input type="date" name="tanggal" id="tanggal">
            <small id="errTanggal"></small>
        </div>

        <button type="submit">Reservasi</button>

    </form>

</section>

<section class="counter">

    <h3>Total Kunjungan</h3>

    <p>
        👥 <?php echo $jumlah; ?> Pengunjung
    </p>

</section>

<footer>

    <p>
        © 2026 PawDocs | Reservasi Klinik Hewan
    </p>

</footer>

<script src="script.js"></script>

</body>



</html>