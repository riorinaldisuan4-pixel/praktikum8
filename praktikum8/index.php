
<?php
require "koneksi.php";

$cari = trim($_GET["cari"] ?? "");
$halaman = max(1, (int) ($_GET["halaman"] ?? 1));
$perHalaman = 5;

$parameter = [
    "judul" => "%$cari%",
    "penulis" => "%$cari%"
];

// Hitung jumlah data
$st = $pdo->prepare(
    "SELECT COUNT(*) FROM buku
     WHERE judul LIKE :judul OR penulis LIKE :penulis"
);

$st->execute($parameter);
$totalData = (int) $st->fetchColumn();

// Hitung jumlah halaman
$totalHalaman = max(
    1,
    (int) ceil($totalData / $perHalaman)
);

$halaman = min($halaman, $totalHalaman);
$offset = ($halaman - 1) * $perHalaman;

// Ambil data sesuai halaman
$st = $pdo->prepare(
    "SELECT * FROM buku
     WHERE judul LIKE :judul OR penulis LIKE :penulis
     ORDER BY id
     LIMIT $perHalaman OFFSET $offset"
);

$st->execute($parameter);
$buku = $st->fetchAll();

$daftarPesan = [
    "tambah" => "Buku berhasil ditambahkan.",
    "edit" => "Buku berhasil diubah.",
    "hapus" => "Buku berhasil dihapus.",
];

$pesan = $daftarPesan[$_GET["pesan"] ?? ""] ?? "";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Buku</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Daftar Buku</h1>

<?php if ($pesan !== ""): ?>
<p class="sukses"><?= $pesan ?></p>
<?php endif; ?>

<p><a class="tombol" href="tambah.php">+ Tambah Buku</a></p>

<form class="cari" method="get">
    <input type="search"
           name="cari"
           placeholder="Cari judul atau penulis..."
           value="<?= e($cari) ?>">
    <button type="submit">Cari</button>
</form>

<table>
    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Tahun</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($buku as $no => $b): ?>
    <tr>
        <td><?= $offset + $no + 1 ?></td>
        <td><?= e($b["judul"]) ?></td>
        <td><?= e($b["penulis"]) ?></td>
        <td><?= e($b["tahun"]) ?></td>
        <td><?= e($b["stok"]) ?></td>
        <td>
            <a href="edit.php?id=<?= $b["id"] ?>">Edit</a>

            <form action="hapus.php" method="post" class="inline"
                  onsubmit="return confirm('Yakin menghapus buku ini?')">
                <input type="hidden" name="id" value="<?= $b["id"] ?>">
                <button type="submit" class="hapus">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>

    <?php if (count($buku) === 0): ?>
    <tr><td colspan="6">Data tidak ditemukan.</td></tr>
    <?php endif; ?>
</table>

<p>
    <?= $totalData ?> buku. Halaman:

    <?php for ($i = 1; $i <= $totalHalaman; $i++): ?>

        <?php if ($i === $halaman): ?>
            <strong><?= $i ?></strong>
        <?php else: ?>
            <a href="index.php?<?= e(http_build_query([
                "cari" => $cari,
                "halaman" => $i
            ])) ?>">
                <?= $i ?>
            </a>
        <?php endif; ?>

    <?php endfor; ?>
</p>

</body>
</html>
