
CREATE DATABASE IF NOT EXISTS crud_buku;

USE crud_buku;

CREATE TABLE IF NOT EXISTS buku (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    tahun INT NOT NULL,
    stok INT NOT NULL,
    PRIMARY KEY (id)
);

INSERT INTO buku (judul, penulis, tahun, stok)
SELECT 'Laskar Pelangi', 'Andrea Hirata', 2005, 5
WHERE NOT EXISTS (
    SELECT 1 FROM buku WHERE judul = 'Laskar Pelangi'
);

INSERT INTO buku (judul, penulis, tahun, stok)
SELECT 'Bumi Manusia', 'Pramoedya A. Toer', 1980, 3
WHERE NOT EXISTS (
    SELECT 1 FROM buku WHERE judul = 'Bumi Manusia'
);

INSERT INTO buku (judul, penulis, tahun, stok)
SELECT 'Filosofi Teras', 'Henry Manampiring', 2018, 4
WHERE NOT EXISTS (
    SELECT 1 FROM buku WHERE judul = 'Filosofi Teras'
);
