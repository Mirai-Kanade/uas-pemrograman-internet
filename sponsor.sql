-- =========================================================
-- UAS Pemrograman Internet
-- Database  : sponsor
-- Tabel     : profil
-- Deskripsi : Struktur tabel untuk menyimpan data
--             Formulir Pengajuan Sponsor
-- =========================================================

-- 1. Membuat database
CREATE DATABASE IF NOT EXISTS sponsor;
USE sponsor;

-- 2. Membuat tabel profil
CREATE TABLE IF NOT EXISTS profil (
    id              INT(11) NOT NULL AUTO_INCREMENT,
    nama_bisnis     VARCHAR(100) NOT NULL,
    nama_depan      VARCHAR(50)  NOT NULL,
    nama_belakang   VARCHAR(50)  NOT NULL,
    email           VARCHAR(100) NOT NULL,
    kode_area       VARCHAR(5)   NOT NULL,
    nomor_telepon   VARCHAR(15)  NOT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. (Opsional) Contoh data dummy untuk pengujian
INSERT INTO profil (nama_bisnis, nama_depan, nama_belakang, email, kode_area, nomor_telepon)
VALUES
('PT Maju Bersama', 'Khalfy', 'KhalfyRamadhan', 'khalfy@contoh.com', '0354', '391977'),
('CV Sukses Mandiri', 'Kipli', 'Giovanni', 'kipli@contoh.com', '0341', '7654321');
