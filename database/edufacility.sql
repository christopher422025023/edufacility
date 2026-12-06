-- =====================================================
-- EduFacility - Sistem Reservasi Fasilitas Kampus
-- Database untuk phpMyAdmin (MySQL / MariaDB)
-- Cara pakai: phpMyAdmin > tab "Import" > pilih file ini > Go
-- (atau tab "SQL" > tempel seluruh isi file > Go)
-- =====================================================

DROP DATABASE IF EXISTS edufacility;

CREATE DATABASE edufacility CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE edufacility;

-- 1. users: akun peminjam (mahasiswa/staff/dosen) dan admin
CREATE TABLE users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    identity_number VARCHAR(30) NOT NULL COMMENT 'NIM atau NIP',
    password VARCHAR(255) NOT NULL COMMENT 'hash dari password_hash()',
    role ENUM('peminjam', 'admin') NOT NULL DEFAULT 'peminjam',
    user_type ENUM('mahasiswa', 'staff', 'dosen') NULL COMMENT 'kosong untuk admin',
    unit VARCHAR(100) NULL COMMENT 'jurusan / unit kerja',
    phone VARCHAR(20) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email),
    UNIQUE KEY uq_users_identity (identity_number)
) ENGINE = InnoDB;

-- 2. categories: kategori fasilitas
CREATE TABLE categories (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_categories_name (name)
) ENGINE = InnoDB;

-- 3. facilities: data fasilitas (relasi N:1 ke categories)
CREATE TABLE facilities (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    location VARCHAR(100) NULL,
    capacity INT UNSIGNED NOT NULL DEFAULT 1,
    description TEXT NULL,
    photo VARCHAR(255) NULL,
    status ENUM('tersedia', 'tidak_tersedia') NOT NULL DEFAULT 'tersedia',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_facilities_category (category_id),
    CONSTRAINT fk_facilities_category FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB;

-- 4. borrowings: header pengajuan peminjaman (relasi N:1 ke users)
CREATE TABLE borrowings (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    borrow_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    participants INT UNSIGNED NULL,
    purpose TEXT NOT NULL,
    organization VARCHAR(100) NULL COMMENT 'organisasi / UKM (opsional)',
    advisor_name VARCHAR(100) NULL COMMENT 'dosen pembina (opsional)',
    attachment VARCHAR(255) NULL COMMENT 'nomor surat / lampiran (opsional)',
    status ENUM(
        'pending',
        'approved',
        'rejected',
        'returned',
        'cancelled'
    ) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_borrowings_user (user_id),
    KEY idx_borrowings_schedule (borrow_date, status),
    CONSTRAINT fk_borrowings_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT chk_borrowings_time CHECK (end_time > start_time)
) ENGINE = InnoDB;

-- 5. borrowing_details: fasilitas pada tiap pengajuan (memecah relasi M:N borrowings - facilities)
CREATE TABLE borrowing_details (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    borrowing_id INT UNSIGNED NOT NULL,
    facility_id INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    note VARCHAR(255) NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_detail (borrowing_id, facility_id),
    KEY idx_details_facility (facility_id),
    CONSTRAINT fk_details_borrowing FOREIGN KEY (borrowing_id) REFERENCES borrowings (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_details_facility FOREIGN KEY (facility_id) REFERENCES facilities (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB;

-- 6. approvals: keputusan admin (1 pengajuan : 0..1 keputusan)
CREATE TABLE approvals (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    borrowing_id INT UNSIGNED NOT NULL,
    admin_id INT UNSIGNED NOT NULL,
    decision ENUM('approved', 'rejected') NOT NULL,
    note TEXT NULL COMMENT 'wajib diisi jika ditolak (validasi di aplikasi)',
    decided_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_approvals_borrowing (borrowing_id),
    KEY idx_approvals_admin (admin_id),
    CONSTRAINT fk_approvals_borrowing FOREIGN KEY (borrowing_id) REFERENCES borrowings (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_approvals_admin FOREIGN KEY (admin_id) REFERENCES users (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB;

-- 7. returns: pencatatan pengembalian (1 pengajuan : 0..1 pengembalian)
CREATE TABLE `returns` (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    borrowing_id INT UNSIGNED NOT NULL,
    admin_id INT UNSIGNED NOT NULL,
    returned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    condition_status ENUM(
        'baik',
        'rusak_ringan',
        'rusak_berat'
    ) NOT NULL DEFAULT 'baik',
    note TEXT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_returns_borrowing (borrowing_id),
    KEY idx_returns_admin (admin_id),
    CONSTRAINT fk_returns_borrowing FOREIGN KEY (borrowing_id) REFERENCES borrowings (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_returns_admin FOREIGN KEY (admin_id) REFERENCES users (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB;

-- =====================================================
-- DATA AWAL (seed) untuk testing
-- Login admin     : admin@edufacility.test      / admin123
-- Login peminjam  : mahasiswa@edufacility.test  / peminjam123
-- Ganti password ini sebelum dipakai sungguhan.
-- =====================================================
INSERT INTO
    users (
        name,
        email,
        identity_number,
        password,
        role,
        user_type,
        unit,
        phone
    )
VALUES (
        'Admin Sarpras',
        'admin@edufacility.test',
        'ADM001',
        '$2y$12$M0mhVD5eZBVJH4AdEBT4t..aRw97njT5/czCvtk7/aKsN3cm7CO4.',
        'admin',
        NULL,
        'Sarana dan Prasarana',
        NULL
    ),
    (
        'Mahasiswa Contoh',
        'mahasiswa@edufacility.test',
        '2025000001',
        '$2y$12$M85QxIx6hoDjVlrMY8MTTuKB2HCrfwM63s8.ufQ9coKz/Z1gItPyK',
        'peminjam',
        'mahasiswa',
        'Sistem Informasi',
        NULL
    );

INSERT INTO
    categories (name, description)
VALUES (
        'Ruangan',
        'Auditorium, aula, dan ruang kelas'
    ),
    (
        'Laboratorium',
        'Laboratorium komputer dan penelitian'
    ),
    (
        'Peralatan',
        'Proyektor, mic, sound system, dan perlengkapan lain'
    ),
    (
        'Lapangan',
        'Lapangan olahraga dan area terbuka'
    );

INSERT INTO
    facilities (
        category_id,
        name,
        location,
        capacity,
        description,
        status
    )
VALUES (
        1,
        'Auditorium / Aula',
        'Gedung A lantai 1',
        200,
        'Aula serbaguna untuk seminar, wisuda, dan acara besar',
        'tersedia'
    ),
    (
        1,
        'Ruang Kelas',
        'Gedung B lantai 2',
        40,
        'Ruang kelas dengan papan tulis dan AC',
        'tersedia'
    ),
    (
        2,
        'Lab Komputer',
        'Gedung C lantai 3',
        40,
        'Laboratorium dengan 40 PC',
        'tersedia'
    ),
    (
        2,
        'Lab Penelitian',
        'Gedung C lantai 4',
        20,
        'Laboratorium untuk kegiatan penelitian',
        'tersedia'
    ),
    (
        3,
        'Proyektor',
        'Ruang Sarpras',
        1,
        'Proyektor portabel',
        'tersedia'
    ),
    (
        3,
        'Mic dan Sound System',
        'Ruang Sarpras',
        1,
        'Satu set mic wireless dan sound system',
        'tersedia'
    ),
    (
        4,
        'Lapangan',
        'Area luar kampus',
        100,
        'Lapangan olahraga outdoor',
        'tersedia'
    ),
    (
        4,
        'Lapangan Parkir',
        'Area parkir kampus',
        300,
        'Area parkir terbuka, bisa dipakai untuk kegiatan outdoor',
        'tersedia'
    );

-- =====================================================
-- CONTOH QUERY CEK JADWAL BENTROK (dipakai di aplikasi PHP dengan prepared statement)
-- Hasil > 0 berarti jadwal bentrok:
--   SELECT COUNT(*) FROM borrowings b
--   JOIN borrowing_details d ON d.borrowing_id = b.id
--   WHERE d.facility_id = ? AND b.borrow_date = ?
--     AND b.status IN ('pending','approved')
--     AND b.start_time < ? AND b.end_time > ?;   -- ? = jam_selesai baru, jam_mulai baru
-- =====================================================