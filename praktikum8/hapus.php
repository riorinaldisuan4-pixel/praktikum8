
<?php
require "koneksi.php";

// Hanya menerima permintaan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Mengambil ID buku
$id = (int) ($_POST["id"] ?? 0);

// Menghapus buku berdasarkan ID
$st = $pdo->prepare(
    "DELETE FROM buku WHERE id = :id"
);

$st->execute(["id" => $id]);

// Kembali ke halaman utama
header("Location: index.php?pesan=hapus");
exit;
