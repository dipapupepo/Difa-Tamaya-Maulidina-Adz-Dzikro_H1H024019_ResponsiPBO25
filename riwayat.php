<?php
require_once "classes/Pokemon.php";
require_once "classes/Clefairy.php";
require_once "classes/RiwayatLatihan.php";

session_start();

if (!isset($_SESSION["riwayat"])) {
    $_SESSION["riwayat"] = new RiwayatLatihan();
}

$riwayat = $_SESSION["riwayat"]->all();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Latihan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-pink-100 min-h-screen p-8 flex flex-col items-center">

    <h2 class="text-3xl font-bold text-pink-700 mb-6">📜 Riwayat Latihan Clefairy</h2>

    <div class="bg-white p-6 rounded-2xl border-2 border-pink-300 shadow-lg w-[850px]">

        <table class="table-auto border-collapse w-full text-center">
            <thead>
                <tr class="bg-pink-600 text-white text-sm">
                    <th class="p-3">Jenis</th>
                    <th class="p-3">Intensitas</th>
                    <th class="p-3">Lv Before</th>
                    <th class="p-3">Lv After</th>
                    <th class="p-3">HP Before</th>
                    <th class="p-3">HP After</th>
                    <th class="p-3">Waktu</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($riwayat as $r): ?>
                <tr class="bg-pink-50 border-b border-pink-200 text-sm">
                    <td class="py-2"><?= $r["jenis"] ?></td>
                    <td><?= $r["intensitas"] ?></td>
                    <td><?= $r["beforeLevel"] ?></td>
                    <td><?= $r["afterLevel"] ?></td>
                    <td><?= $r["beforeHP"] ?></td>
                    <td><?= $r["afterHP"] ?></td>
                    <td><?= $r["waktu"] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>

    <a href="index.php" class="mt-6 text-pink-700 font-semibold">← Kembali</a>

</body>
</html>
