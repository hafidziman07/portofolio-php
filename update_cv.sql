-- =====================================================
-- UPDATE DATABASE SESUAI CV HAFIDZ IMAN A
-- Jalankan di tab SQL phpMyAdmin (pilih database portfolio_db dulu)
-- Atau: Import file ini lewat menu Import
-- =====================================================
USE `portfolio_db`;

-- 1. Update tahun skill: sebagian 2025, sebagian 2026
UPDATE tbl_skill SET tahun_mulai = 2026 WHERE nama_skill IN ('HTML', 'CSS');
UPDATE tbl_skill SET tahun_mulai = 2025 WHERE nama_skill IN ('JavaScript', 'PHP', 'MySQL');

-- 2. Update email dan kontak sesuai CV
UPDATE tbl_data_pribadi SET email = 'imanandes1@gmail.com' WHERE id = 1;

UPDATE tbl_kontak SET nilai = 'imanandes1@gmail.com' WHERE jenis = 'email';
UPDATE tbl_kontak SET nilai = '085286468672' WHERE jenis IN ('phone', 'whatsapp');
UPDATE tbl_kontak SET nilai = 'Pandan Valley, Bogor Regency, Indonesia' WHERE jenis = 'address';

-- 3. Ganti proyek portofolio sesuai CV
DELETE FROM tbl_portofolio;

INSERT INTO tbl_portofolio (nama_proyek, deskripsi, status, tahun, teknologi) VALUES
('Website Portofolio Pribadi', 'Website portofolio pribadi berbasis PHP dan MySQL dengan desain navy responsif', 'Completed', 2025, 'HTML, CSS, Bootstrap, PHP, MySQL'),
('UI/UX Design Figma', 'Perancangan layout UI/UX intuitif menggunakan Figma dan Adobe Creative Suite', 'Completed', 2024, 'Figma, Adobe Creative Suite'),
('Financial Data Visualization', 'Visualisasi data keuangan dan anggaran untuk perencanaan finansial', 'Completed', 2025, 'Financial Planning, Data Visualization'),
('Graphic Design & Content Management', 'Desain grafis dan manajemen konten menggabungkan visual communication dengan basic programming', 'Completed', 2024, 'Graphic Design, Content Management'),
('Culturerama Animation Studio Project', 'Proyek animasi bersama Culturerama Animation Studio', 'Completed', 2024, 'Animation, Multimedia'),
('IT Multimedia Competence Project', 'Proyek multimedia berbasis sertifikat kompetensi IT dari PT Gravicon Multinovative Plexindo', 'Completed', 2025, 'Multimedia, IT');

-- 4. Sinkronkan pendidikan dengan CV (SMK Pembangunan, Bogor City)
UPDATE tbl_pendidikan SET nama_sekolah = 'SMK Pembangunan, Bogor City', jenjang = 'SMK'
WHERE jenjang LIKE '%SMA%' OR nama_sekolah LIKE '%SMA%';
