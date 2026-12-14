CREATE DATABASE penilaian_db;

USE penilaian_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255)
);

CREATE TABLE pegawai (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    nip VARCHAR(50),
    jabatan VARCHAR(50)
);

CREATE TABLE kriteria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kriteria VARCHAR(50),
    bobot FLOAT
);

CREATE TABLE penilaian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pegawai_id INT,
    kriteria_id INT,
    nilai FLOAT,
    FOREIGN KEY (pegawai_id) REFERENCES pegawai(id),
    FOREIGN KEY (kriteria_id) REFERENCES kriteria(id)
);
