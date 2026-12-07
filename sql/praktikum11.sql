USE latihan_oop;

ALTER TABLE users
  ADD COLUMN password_hash VARCHAR(255) NOT NULL,
  ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- email sudah UNIQUE dari database.sql Praktikum 10, jadi tidak perlu indeks baru

-- jalankan setelah akun admin didaftarkan lewat form registrasi
UPDATE users SET role = 'admin'
WHERE email = 'admin@example.com';
