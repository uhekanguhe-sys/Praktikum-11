USE latihan_oop;

-- Jalankan bagian ini HANYA jika tabel users Praktikum 10 sudah ada
-- dan masih memiliki kolom id, nama, email tetapi belum memiliki
-- password_hash dan role.
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Setelah akun lama diberi password hash melalui proses migrasi yang aman,
-- ubah password_hash menjadi NOT NULL:
-- ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;

-- Pastikan email unik. Jika perintah gagal, periksa dan rapikan email duplikat.
-- ALTER TABLE users ADD UNIQUE KEY uq_users_email (email);
