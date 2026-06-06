USE db_office_smart;

-- 1. Tabel m_ruangan
CREATE TABLE IF NOT EXISTS m_ruangan (
    id_ruangan INT AUTO_INCREMENT PRIMARY KEY,
    nama_ruangan VARCHAR(50) NOT NULL UNIQUE,
    kapasitas INT NOT NULL,
    fasilitas TEXT
);

-- 2. Tabel m_karyawan
CREATE TABLE IF NOT EXISTS m_karyawan (
    id_karyawan INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(20) UNIQUE NOT NULL,
    nama_karyawan VARCHAR(100) NOT NULL,
    divisi VARCHAR(50) NOT NULL
);

-- 3. Tabel t_booking
CREATE TABLE IF NOT EXISTS t_booking (
    id_booking INT AUTO_INCREMENT PRIMARY KEY,
    id_karyawan INT NOT NULL,
    id_ruang INT NOT NULL,
    tanggal_rapat DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    agenda VARCHAR(255) NOT NULL,
    status VARCHAR(50) NOT NULL,
    FOREIGN KEY (id_karyawan) REFERENCES m_karyawan(id_karyawan) ON DELETE CASCADE,
    FOREIGN KEY (id_ruang) REFERENCES m_ruangan(id_ruangan) ON DELETE CASCADE
);

-- 4. Tabel t_log_aktivitas
CREATE TABLE IF NOT EXISTS t_log_aktivitas (
    id_log INT AUTO_INCREMENT PRIMARY KEY,
    keterangan TEXT NOT NULL,
    waktu_log TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- DATA DUMMY / CONTOH UNTUK DEMO UTS
INSERT INTO m_ruangan (nama_ruangan, kapasitas, fasilitas) VALUES 
('Ruang Kreatif Gen-Z', 10, 'Smart TV, Whiteboard, AC'),
('Ruang Direksi Grand', 6, 'Proyektor, Sound System, AC');

INSERT INTO m_karyawan (nik, nama_karyawan, divisi) VALUES 
('20260101', 'Maulana Rachman', 'Developer'),
('20260102', 'Siti Amalia', 'Marketing');USE db_office_smart;

-- 1. Tabel m_ruangan
CREATE TABLE IF NOT EXISTS m_ruangan (
    id_ruangan INT AUTO_INCREMENT PRIMARY KEY,
    nama_ruangan VARCHAR(50) NOT NULL UNIQUE,
    kapasitas INT NOT NULL,
    fasilitas TEXT
);

-- 2. Tabel m_karyawan
CREATE TABLE IF NOT EXISTS m_karyawan (
    id_karyawan INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(20) UNIQUE NOT NULL,
    nama_karyawan VARCHAR(100) NOT NULL,
    divisi VARCHAR(50) NOT NULL
);

-- 3. Tabel t_booking
CREATE TABLE IF NOT EXISTS t_booking (
    id_booking INT AUTO_INCREMENT PRIMARY KEY,
    id_karyawan INT NOT NULL,
    id_ruang INT NOT NULL,
    tanggal_rapat DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    agenda VARCHAR(255) NOT NULL,
    status VARCHAR(50) NOT NULL,
    FOREIGN KEY (id_karyawan) REFERENCES m_karyawan(id_karyawan) ON DELETE CASCADE,
    FOREIGN KEY (id_ruang) REFERENCES m_ruangan(id_ruangan) ON DELETE CASCADE
);

-- 4. Tabel t_log_aktivitas
CREATE TABLE IF NOT EXISTS t_log_aktivitas (
    id_log INT AUTO_INCREMENT PRIMARY KEY,
    keterangan TEXT NOT NULL,
    waktu_log TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- DATA DUMMY / CONTOH UNTUK DEMO UTS
INSERT INTO m_ruangan (nama_ruangan, kapasitas, fasilitas) VALUES 
('Ruang Kreatif Gen-Z', 10, 'Smart TV, Whiteboard, AC'),
('Ruang Direksi Grand', 6, 'Proyektor, Sound System, AC');

INSERT INTO m_karyawan (nik, nama_karyawan, divisi) VALUES 
('20260101', 'Maulana Rachman', 'Developer'),
('20260102', 'Siti Amalia', 'Marketing');