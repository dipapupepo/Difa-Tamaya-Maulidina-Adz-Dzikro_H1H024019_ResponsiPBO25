<?php
require_once "classes/Pokemon.php";
require_once "classes/Clefairy.php";
require_once "classes/RiwayatLatihan.php";

session_start();

if (!isset($_SESSION["riwayat"])) {
    $_SESSION["riwayat"] = new RiwayatLatihan();
}

$p = $_SESSION["poke"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $jenis = $_POST["jenis"];
    $intensitas = $_POST["intensitas"];

    $hasil = $p->train($jenis, $intensitas);

    $_SESSION["riwayat"]->add([
        "jenis" => $jenis,
        "intensitas" => $intensitas,
        "beforeLevel" => $hasil["beforeLevel"],
        "afterLevel" => $hasil["afterLevel"],
        "beforeHP" => $hasil["beforeHP"],
        "afterHP" => $hasil["afterHP"]
    ]);

    $_SESSION["poke"] = $p;

    header("Location: riwayat.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Latihan Clefairy</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-pink-100 min-h-screen flex flex-col items-center p-8">

    <h2 class="text-3xl font-bold text-pink-700 mb-6">💪 Latihan Clefairy</h2>

    <form method="post" 
          class="bg-white shadow-lg rounded-2xl p-8 w-[380px] border-2 border-pink-300">

        <label class="font-semibold text-pink-700">Jenis Latihan</label>
        <select name="jenis" 
                class="w-full border border-pink-300 p-2 rounded-lg mb-4 bg-pink-50">
            <option>Attack</option>
            <option>Defense</option>
            <option>Magic</option>
        </select>

        <label class="font-semibold text-pink-700">Intensitas</label>
        <input type="number" name="intensitas" required
               class="w-full border border-pink-300 p-2 rounded-lg mb-6 bg-pink-50">

        <button class="w-full bg-pink-600 text-white py-2 rounded-xl font-semibold shadow">
            Latih Sekarang
        </button>

        <a href="index.php" 
           class="block mt-4 text-center text-pink-600 font-medium">
            ← Kembali
        </a>
    </form>

</body>
</html>
