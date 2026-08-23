SKENARIO 3 BNSP - PHP + MySQL
==============================

Judul: Aplikasi Data Mahasiswa
Fitur: Login, Session, CRUD, Prepared Statement, MySQL, PHP Native.

CARA MENJALANKAN:
1. Install/jalankan XAMPP.
2. Nyalakan Apache dan MySQL.
3. Extract folder "skenario3_bnsp" ke C:\xampp\htdocs\
4. Buka phpMyAdmin: http://localhost/phpmyadmin
5. Import file database/skenario3_bnsp.sql
6. Karena hash password pada SQL bisa berbeda lingkungan, buka:
   http://localhost/skenario3_bnsp/setup_admin.php
   Ini memastikan akun admin dibuat dengan password_hash() pada PHP lokal.
7. Buka:
   http://localhost/skenario3_bnsp/
8. Login:
   Username: admin
   Password: admin123

POIN DEMONSTRASI:
- Koneksi database: config/koneksi.php
- Fungsi: config/fungsi.php
- Security: password_hash/password_verify, session, prepared statement, output escaping
- Array/superglobal PHP: $_POST, $_GET, $_SESSION
- CREATE: tambah.php
- READ: dashboard.php
- UPDATE: edit.php
- DELETE: hapus.php

Catatan:
Setelah setup berhasil, setup_admin.php boleh dihapus untuk praktik yang lebih rapi.
