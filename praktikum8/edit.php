
<?php
require "koneksi.php";

// Mengambil ID buku
$id = (int) ($_POST["id"] ?? $_GET["id"] ?? 0);

// Mengambil data lama
$st = $pdo->prepare(
    "SELECT * FROM buku WHERE id = :id"
);

$st->execute(["id" => $id]);
$buku = $st->fetch();

if ($buku === false) {
    header("Location: index.php");
    exit;
}

// Mengisi form dengan data lama
$judul = $buku["judul"];
$penulis = $buku["penulis"];
$tahun = $buku["tahun"];
$stok = $buku["stok"];
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $judul = trim($_POST["judul"] ?? "");
    $penulis = trim($_POST["penulis"] ?? "");
    $tahun = trim($_POST["tahun"] ?? "");
    $stok = trim($_POST["stok"] ?? "");

    if ($judul === "" || $penulis === "" ||
        $tahun === "" || $stok === "") {

        $error = "Semua isian wajib diisi.";

    } elseif (
        !ctype_digit($tahun) ||
        $tahun < 1000 ||
        $tahun > date("Y")
    ) {

        $error = "Tahun tidak valid.";

    } elseif (!ctype_digit($stok) || $stok > 10000) {

        $error = "Stok harus angka 0 sampai 10000.";

    } else {

        $st = $pdo->prepare(
            "UPDATE buku
             SET judul = :judul,
                 penulis = :penulis,
                 tahun = :tahun,
                 stok = :stok
             WHERE id = :id"
        );

        $st->execute([
            "judul" => $judul,
            "penulis" => $penulis,
            "tahun" => $tahun,
            "stok" => $stok,
            "id" => $id,
        ]);

        header("Location: index.php?pesan=edit");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Edit Buku</h1>

<?php if ($error !== ""): ?>
    <p class="error"><?= e($error) ?></p>
<?php endif; ?>

<form method="post" action="edit.php">

    <input type="hidden" name="id" value="<?= $id ?>">

    <label>Judul</label>
    <input type="text"
           name="judul"
           maxlength="150"
           value="<?= e($judul) ?>">

    <label>Penulis</label>
    <input type="text"
           name="penulis"
           maxlength="100"
           value="<?= e($penulis) ?>">

    <label>Tahun Terbit</label>
    <input type="number"
           name="tahun"
           value="<?= e($tahun) ?>">

    <label>Stok</label>
    <input type="number"
           name="stok"
           value="<?= e($stok) ?>">

    <p>
        <button type="submit">Simpan Perubahan</button>
        <a href="index.php">Batal</a>
    </p>

</form>

</body>
</html>
