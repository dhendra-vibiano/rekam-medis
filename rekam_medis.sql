CREATE DATABASE rekam_medis;
USE rekam_medis;

CREATE TABLE roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_role VARCHAR(50) NOT NULL UNIQUE -- contoh: 'admin', 'dokter', 'petugas'
);

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- akan di-hash
    nama_lengkap VARCHAR(100) NOT NULL,
    id_role INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_role) REFERENCES roles(id) ON DELETE CASCADE
);

CREATE TABLE dokter (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    spesialisasi VARCHAR(100),
    no_telepon VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE obat (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_obat VARCHAR(100) NOT NULL,
    kategori VARCHAR(50),
    stok INT DEFAULT 0,
    harga DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pasien (
    id INT PRIMARY KEY AUTO_INCREMENT,
    no_rm VARCHAR(20) NOT NULL UNIQUE, -- Nomor Rekam Medis (otomatis)
    nama VARCHAR(100) NOT NULL,
    tempat_lahir VARCHAR(50),
    tanggal_lahir DATE,
    jenis_kelamin ENUM('L','P') NOT NULL,
    alamat TEXT,
    no_telepon VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pendaftaran (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_pasien INT NOT NULL,
    id_dokter INT NOT NULL,
    tanggal DATE NOT NULL,
    no_antrian INT NOT NULL,
    status ENUM('menunggu', 'diperiksa', 'selesai') DEFAULT 'menunggu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pasien) REFERENCES pasien(id) ON DELETE CASCADE,
    FOREIGN KEY (id_dokter) REFERENCES dokter(id) ON DELETE CASCADE
);

CREATE TABLE pemeriksaan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_pendaftaran INT NOT NULL,
    keluhan TEXT,
    diagnosa TEXT,
    tindakan TEXT,
    catatan_dokter TEXT,
    tanggal_pemeriksaan DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pendaftaran) REFERENCES pendaftaran(id) ON DELETE CASCADE
);

-- Role
INSERT INTO roles (nama_role) VALUES 
('admin'),
('dokter'),
('petugas');

-- User admin (password: admin123 → di-hash nanti)
INSERT INTO users (username, password, nama_lengkap, id_role) VALUES
('admin', '$2y$10$zYjFyflG8gPhvHBGqYzTHekH09f7hp.mF38Cky7tsGhekZwy5wimi', 'Admin Utama', 1);

-- Dokter contoh
INSERT INTO dokter (nama, spesialisasi, no_telepon) VALUES
('dr. Andi Saputra', 'Umum', '081234567890'),
('dr. Siti Rahayu', 'Gigi', '082345678901');

-- Obat contoh
INSERT INTO obat (nama_obat, kategori, stok, harga) VALUES
('Paracetamol 500mg', 'Obat Demam', 100, 2500.00),
('Amoxicillin 500mg', 'Antibiotik', 50, 5000.00);

-- Pasien contoh (no_rm akan di-generate otomatis nanti, tapi untuk demo kita isi manual)
INSERT INTO pasien (no_rm, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, no_telepon) VALUES
('RM00001', 'Budi Santoso', 'Jakarta', '1990-05-15', 'L', 'Jl. Merdeka No. 10, Jakarta', '081122334455');