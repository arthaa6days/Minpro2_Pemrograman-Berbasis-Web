CREATE DATABASE IF NOT EXISTS portofolio;
USE portofolio;

-- Tabel Profil
CREATE TABLE IF NOT EXISTS profil (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(255),
    nama_panggilan VARCHAR(100),
    headline VARCHAR(255),
    foto_profil VARCHAR(255),
    tentang_saya TEXT
);

-- Tabel Keahlian (Skills)
CREATE TABLE IF NOT EXISTS keahlian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_keahlian VARCHAR(100),
    level INT
);

-- Tabel Pengalaman
CREATE TABLE IF NOT EXISTS pengalaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tahun VARCHAR(50),
    judul VARCHAR(255),
    perusahaan VARCHAR(255)
);

-- Tabel Sertifikat (Sudah ada di kodingan sebelumnya)
CREATE TABLE IF NOT EXISTS sertifikat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul_sertifikat VARCHAR(255),
    penerbit VARCHAR(255),
    deskripsi TEXT,
    gambar_sertifikat VARCHAR(255)
);

-- Contoh Data Awal (Opsional)
INSERT INTO profil (nama_lengkap, nama_panggilan, headline, foto_profil, tentang_saya) 
VALUES ('Muhammad Rifqi Jastiartha', 'Artha', 'Student at Mulawarman College', 'assets/Profile 2.jpeg', 'Saya Muhammad Rifqi Jastiartha, mahasiswa Fakultas Teknik Program Studi Sistem Informasi di Universitas Mulawarman...');

INSERT INTO keahlian (nama_keahlian, level) VALUES ('HTML & CSS', 50), ('JavaScript', 20);

INSERT INTO pengalaman (tahun, judul, perusahaan) VALUES ('2023 - Present', 'Junior Developer', '-'), ('2025', 'Koordinator Acara Upgrading Kepengurusan Inforsa', 'Inforsa');
