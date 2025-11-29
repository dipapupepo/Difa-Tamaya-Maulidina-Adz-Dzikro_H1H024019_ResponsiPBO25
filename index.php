<?php
require_once "classes/Pokemon.php";
require_once "classes/Clefairy.php";
require_once "classes/RiwayatLatihan.php";

session_start();

// Reset session lama agar property list lama hilang
if (!isset($_SESSION['initialized'])) {
    $_SESSION = [];
    $_SESSION['initialized'] = true;
}

if (!isset($_SESSION["poke"])) {
    $_SESSION["poke"] = new Clefairy("Clefairy", "Fairy", 1, 50);
}

$p = $_SESSION["poke"];
$info = $p->getInfo();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>PokéCare – Clefairy Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
@keyframes shineSweep {
    0% { transform: translateX(-150%) rotate(25deg); opacity: 0; }
    50% { opacity: 0.6; }
    100% { transform: translateX(150%) rotate(25deg); opacity: 0; }
}
</style>
</head>
<body class="bg-pink-100 min-h-screen p-8 flex flex-col items-center">

<h1 class="text-4xl font-bold text-pink-700 mb-10">✨ Clefairy Dashboard ✨</h1>

<div class="grid grid-cols-3 gap-8 max-w-6xl w-full">
    <!-- Jenis Latihan -->
    <div class="bg-white border border-pink-300 rounded-2xl p-6 shadow-md">
        <h2 class="text-xl font-bold text-pink-700 mb-4">Jenis Latihan</h2>
        <div class="space-y-4 text-pink-800 text-sm">
            <div class="bg-pink-50 p-3 rounded-xl border border-pink-200">
                <strong>Attack Training</strong><br>• Meningkatkan kekuatan<br>• Menambah Level + HP
            </div>
            <div class="bg-pink-50 p-3 rounded-xl border border-pink-200">
                <strong>Defense Training</strong><br>• Fokus ketahanan tubuh<br>• HP bertambah lebih besar
            </div>
            <div class="bg-pink-50 p-3 rounded-xl border border-pink-200">
                <strong>Magic Training</strong><br>• Paling cocok untuk tipe Fairy<br>• Level naik lebih cepat
            </div>
        </div>
    </div>

    <!-- Image + Border + Shine -->
    <div class="flex flex-col items-center justify-center">
        <div class="relative flex items-center justify-center mb-6">
            <div class="absolute inset-0 
                        bg-gradient-to-br from-white/40 via-transparent to-transparent
                        pointer-events-none
                        animate-[shineSweep_2.8s_ease-in-out_infinite]"></div>
            <img src="assets/clefairy.png"
                 class="relative w-56 h-56 rounded-full object-cover shadow border-4 border-pink-700">
        </div>
    </div>

    <!-- Informasi Dasar -->
    <div class="bg-white border border-pink-300 rounded-2xl p-6 shadow-md">
        <h2 class="text-xl font-bold text-pink-700 mb-4">Informasi Dasar</h2>
        <p><strong>Nama:</strong> <?= $info["name"] ?></p>
        <p><strong>Tipe:</strong> <?= $info["type"] ?></p>
        <p><strong>Level:</strong> <?= $info["level"] ?></p>
        <p><strong>HP:</strong> <?= $info["hp"] ?></p>
        <div class="mt-4 bg-pink-50 p-3 rounded-xl border border-pink-200">
            <strong>Kemampuan Khusus:</strong><br><?= $p->specialMove() ?>
        </div>
    </div>
</div>

<!-- Pengaruh Tipe Fairy -->
<div class="bg-white mt-10 max-w-4xl w-full border border-pink-300 rounded-2xl p-6 shadow-md">
    <h2 class="text-xl font-bold text-pink-700 mb-4">Pengaruh Tipe Fairy</h2>
    <p class="text-pink-800 text-sm leading-relaxed">
        Tipe Fairy dikenal memiliki kekuatan sihir dan efek pendukung. Pokémon tipe ini sangat efektif melakukan Magic Training, karena latihan tersebut meningkatkan Level lebih cepat dibandingkan latihan fisik. Clefairy memiliki kemampuan khusus yang mengarah pada healing dan buff, sehingga gaya latihannya akan berbeda dengan tipe Fire, Electric, atau Fighting.
    </p>
</div>

<!-- Tombol -->
<div class="flex gap-4 mt-10">
    <a href="latihan.php" class="px-6 py-3 bg-pink-500 text-white font-semibold rounded-xl shadow">Mulai Latihan</a>
    <a href="riwayat.php" class="px-6 py-3 bg-pink-400 text-white font-semibold rounded-xl shadow">Riwayat Latihan</a>
</div>

</body>
</html>
