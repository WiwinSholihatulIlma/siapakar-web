CREATE DATABASE IF NOT EXISTS sipakar;
USE sipakar;

-- Tabel pengguna
CREATE TABLE pengguna (
    id_pengguna INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    NIK VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('masyarakat', 'perangkat_desa') NOT NULL
);

-- Tabel pelayanan
CREATE TABLE pelayanan (
    id_pelayanan INT AUTO_INCREMENT PRIMARY KEY,
    nama_pelayanan VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    persyaratan TEXT
);

-- Tabel pengajuan
CREATE TABLE pengajuan (
    id_pengajuan INT AUTO_INCREMENT PRIMARY KEY,
    id_pengguna INT NOT NULL,
    id_pelayanan INT NOT NULL,
    tanggal_pengajuan DATE NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'Diajukan',
    catatan TEXT,

    FOREIGN KEY (id_pengguna)
        REFERENCES pengguna(id_pengguna)
        ON DELETE CASCADE,

    FOREIGN KEY (id_pelayanan)
        REFERENCES pelayanan(id_pelayanan)
        ON DELETE CASCADE
);

-- Tabel dokumen
CREATE TABLE dokumen (
    id_dokumen INT AUTO_INCREMENT PRIMARY KEY,
    id_pengajuan INT NOT NULL,
    nama_file VARCHAR(255) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    keterangan TEXT,

    FOREIGN KEY (id_pengajuan)
        REFERENCES pengajuan(id_pengajuan)
        ON DELETE CASCADE
);

-- Tabel riwayat
CREATE TABLE riwayat (
    id_riwayat INT AUTO_INCREMENT PRIMARY KEY,
    id_pengajuan INT NOT NULL,
    status VARCHAR(50) NOT NULL,
    tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    catatan TEXT,

    FOREIGN KEY (id_pengajuan)
        REFERENCES pengajuan(id_pengajuan)
        ON DELETE CASCADE
);