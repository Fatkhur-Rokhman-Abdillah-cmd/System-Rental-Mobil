CREATE DATABASE db_rental_mobil
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_rental_mobil;

CREATE TABLE users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(30) NOT NULL,
  nik VARCHAR(16) NOT NULL UNIQUE,
  foto_ktp VARCHAR(255) NULL,
  alamat TEXT NOT NULL,
  email VARCHAR(30) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(15) NOT NULL,
  role ENUM('pelanggan', 'admin', 'pemilik') NOT NULL DEFAULT 'pelanggan'
) ENGINE=InnoDB;

CREATE TABLE mobil (
  id_mobil INT AUTO_INCREMENT PRIMARY KEY,
  plat VARCHAR(10) NOT NULL UNIQUE,
  merk VARCHAR(20) NOT NULL,
  gambar VARCHAR(255) NULL,
  status ENUM('tersedia', 'tidak tersedia') NOT NULL DEFAULT 'tersedia',
  tahun YEAR NOT NULL,
  harga_per_hari INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE sewa (
  id_sewa INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT NOT NULL,
  tgl_sewa DATE NOT NULL,
  tgl_kembali DATE NOT NULL,
  status_sewa ENUM('pending', 'aktif', 'selesai', 'dibatalkan') NOT NULL DEFAULT 'pending',
  CONSTRAINT fk_sewa_user
    FOREIGN KEY (id_user) REFERENCES users(id_user)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE detail_sewa (
  id_detail_sewa INT AUTO_INCREMENT PRIMARY KEY,
  id_sewa INT NOT NULL,
  id_mobil INT NOT NULL,
  harga_sewa DECIMAL(15, 2) NOT NULL,
  lama_sewa INT NOT NULL,
  jam_sewa TIME NOT NULL,
  jam_kembali TIME NOT NULL,
  CONSTRAINT fk_detail_sewa
    FOREIGN KEY (id_sewa) REFERENCES sewa(id_sewa)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  CONSTRAINT fk_detail_mobil
    FOREIGN KEY (id_mobil) REFERENCES mobil(id_mobil)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE pembayaran (
  id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
  id_sewa INT NOT NULL,
  metode ENUM('transfer', 'tunai') NOT NULL,
  tanggal DATE NOT NULL,
  jumlah INT NOT NULL,
  status ENUM('pending', 'lunas', 'gagal') NOT NULL DEFAULT 'pending',
  upload_bukti VARCHAR(255) NULL,
  batas_pembayaran DATETIME NULL,
  tanggal_bayar TIMESTAMP NULL,
  keterangan VARCHAR(255) NULL,
  CONSTRAINT fk_pembayaran_sewa
    FOREIGN KEY (id_sewa) REFERENCES sewa(id_sewa)
    ON UPDATE CASCADE
    ON DELETE CASCADE
) ENGINE=InnoDB;
