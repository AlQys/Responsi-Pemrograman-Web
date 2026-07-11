<?php

$fileTraffic = "traffic.txt";

if (!file_exists($fileTraffic)) {
    file_put_contents($fileTraffic, "0");
}

$hit = (int)file_get_contents($fileTraffic);
$hit++;
file_put_contents($fileTraffic, $hit);


$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $namaTim = trim($_POST['namaTim']);
    $kapten = trim($_POST['kapten']);
    $game = trim($_POST['game']);
    $link = trim($_POST['link']);

    $data = $namaTim . " | " .
            $kapten . " | " .
            $game . " | " .
            $link . PHP_EOL;

    file_put_contents("pendaftar.txt", $data, FILE_APPEND);

    $pesan = "Pendaftaran berhasil!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>UAD E-Sports Arena</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<header>

<h1>UAD E-Sports Arena</h1>

<p>
Website ini telah dikunjungi sebanyak
<b><?php echo $hit; ?></b>
kali.
</p>

</header>

<main>

<section>

<h2>Turnamen Aktif</h2>

<div class="container">

<div class="card">

<img src="Gambar/valorant.jpeg" alt="Valorant">

<h3>Valorant Championship</h3>

<p><b>Tanggal :</b> 20 Juli 2026</p>

<p><b>Slot :</b> 12 Tim</p>

<p><b>Prize Pool :</b> Rp5.000.000</p>

</div>

<div class="card">

<img src="Gambar/mlbb.png" alt="Mobile Legends">

<h3>Mobile Legends Cup</h3>

<p><b>Tanggal :</b> 25 Juli 2026</p>

<p><b>Slot :</b> 20 Tim</p>

<p><b>Prize Pool :</b> Rp3.000.000</p>

</div>

<div class="card">

<img src="Gambar/pubg.webp" alt="PUBG Mobile">

<h3>PUBG Mobile Arena</h3>

<p><b>Tanggal :</b> 30 Juli 2026</p>

<p><b>Slot :</b> 20 Tim</p>

<p><b>Prize Pool :</b> Rp4.000.000</p>

</div>

</div>

</section>

<section>

<h2>Form Registrasi Tim</h2>

<?php
if($pesan!=""){
echo "<p class='sukses'>$pesan</p>";
}
?>

<form
method="POST"
onsubmit="return validasiForm()">

<label>Nama Tim</label>

<input
type="text"
id="namaTim"
name="namaTim">

<span id="errorTim"></span>

<label>Nama Kapten</label>

<input
type="text"
id="kapten"
name="kapten">

<span id="errorKapten"></span>

<label>Pilih Game</label>

<select
name="game">

<option>Valorant</option>

<option>Mobile Legends</option>

<option>PUBG Mobile</option>

</select>

<label>Link ID Game / Discord</label>

<input
type="text"
name="link">

<input
type="submit"
value="Daftar">

</form>

</section>

</main>

<footer>

<p>
© 2026 UAD E-Sports Arena
</p>

</footer>

<script src="script.js"></script>

</body>
</html>