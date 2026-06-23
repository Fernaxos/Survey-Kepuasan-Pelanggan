=========================================================
🚀 SPACE MART SURVEY SYSTEM
Your Friendly Space to Shop & Hangout
=========================================================

DESKRIPSI APLIKASI
---------------------------------------------------------

Space Mart Survey System adalah aplikasi berbasis web yang
dibangun menggunakan Framework Laravel 13 untuk membantu
Space Mart dalam mengelola survei kepuasan pelanggan.

Aplikasi ini menyediakan dua jenis pengguna yaitu Admin
dan Customer.

Customer dapat melakukan registrasi akun, login, mengisi
profil, dan mengisi survei kepuasan pelanggan.

Admin dapat mengelola data customer dan hasil survei yang
telah dikirimkan melalui dashboard admin.

Aplikasi menerapkan konsep Authentication, CRUD,
Migration, Seeder, Relasi Database, dan Dashboard
Management.

=========================================================
STUDI KASUS
---------------------------------------------------------

Survey Kepuasan Pelanggan Minimarket Space Mart.

Space Mart ingin mengetahui tingkat kepuasan pelanggan
terhadap pelayanan, promo, kebersihan, dan pengalaman
berbelanja.

Untuk itu dibuat sistem survei yang memungkinkan customer
memberikan penilaian dan masukan secara langsung melalui
website.

=========================================================
TEKNOLOGI YANG DIGUNAKAN
---------------------------------------------------------

Backend :
- Laravel 13

Frontend :
- HTML5
- CSS3
- Bootstrap 5
- Font Awesome

Database :
- MySQL

Server :
- Laragon

Bahasa Pemrograman :
- PHP 8

=========================================================
FITUR APLIKASI
---------------------------------------------------------

AUTHENTICATION

Admin:
- Login
- Logout

Customer:
- Register
- Login
- Logout

---------------------------------------------------------

DASHBOARD ADMIN

Admin dapat:

- Melihat total customer
- Melihat total survey
- Mengakses data customer
- Mengakses hasil survey
- Mengelola seluruh data sistem

---------------------------------------------------------

MANAJEMEN DATA CUSTOMER

Admin dapat:

CREATE
- Data customer dibuat melalui registrasi

READ
- Melihat seluruh customer

UPDATE
- Mengubah data customer

DELETE
- Menghapus data customer

---------------------------------------------------------

MANAJEMEN HASIL SURVEY

Admin dapat:

CREATE
- Survey dibuat oleh customer

READ
- Melihat seluruh hasil survey

UPDATE
- Mengubah hasil survey

DELETE
- Menghapus hasil survey

---------------------------------------------------------

FITUR CUSTOMER

Customer dapat:

- Login
- Logout
- Mengisi profil
- Mengisi survey
- Melihat halaman sukses survey

Customer tidak dapat mengakses menu admin.

=========================================================
STRUKTUR DATABASE
---------------------------------------------------------

TABEL USERS

Digunakan untuk menyimpan akun pengguna.

Field:

- id
- name
- email
- password
- role
- created_at
- updated_at

Role:

- admin
- customer

---------------------------------------------------------

TABEL CUSTOMER_PROFILES

Digunakan untuk menyimpan data profil customer.

Field:

- id
- user_id
- phone
- address
- created_at
- updated_at

Relasi:

User
|
└── CustomerProfile

Satu user memiliki satu profile.

---------------------------------------------------------

TABEL SURVEYS

Digunakan untuk menyimpan hasil survey customer.

Field:

- id
- user_id
- promo
- pelayanan
- kebersihan
- ketersediaan_barang
- pengalaman_belanja
- kritik_saran
- created_at
- updated_at

Relasi:

User
|
└── Survey

=========================================================
MIGRATION
---------------------------------------------------------

Migration yang digunakan:

- create_users_table
- create_customer_profiles_table
- create_surveys_table

=========================================================
SEEDER
---------------------------------------------------------

Seeder yang digunakan:

- AdminSeeder

=========================================================
AKUN ADMIN DEFAULT
---------------------------------------------------------

Email:

admin@spacemart.com

Password:

admin123

=========================================================
ALUR CUSTOMER
---------------------------------------------------------

1. Customer melakukan registrasi akun.

2. Customer login menggunakan akun yang telah dibuat.

3. Customer masuk ke Dashboard Customer.

4. Customer mengisi data profil.

5. Sistem menampilkan pesan:

"Selamat! Profil Anda telah berhasil diisi."

6. Customer mengisi survey kepuasan pelanggan.

7. Sistem menampilkan halaman sukses survey.

8. Customer logout dari sistem.

=========================================================
ALUR ADMIN
---------------------------------------------------------

1. Admin login menggunakan akun admin.

2. Admin masuk ke Dashboard Admin.

3. Admin melihat jumlah customer dan survey.

4. Admin mengakses Data Customer.

5. Admin dapat mengedit customer.

6. Admin dapat menghapus customer.

7. Admin mengakses Hasil Survey.

8. Admin dapat mengedit survey.

9. Admin dapat menghapus survey.

10. Admin logout dari sistem.

=========================================================
PERTANYAAN SURVEY
---------------------------------------------------------

Customer memberikan penilaian terhadap:

1. Promo yang diberikan Space Mart

2. Pelayanan karyawan

3. Kebersihan minimarket

4. Ketersediaan barang

5. Pengalaman berbelanja

6. Kritik dan saran pelanggan

=========================================================
TAMPILAN SISTEM
---------------------------------------------------------

ADMIN

Tema:
Dark Blue Galaxy Dashboard

Fitur:

- Sidebar Navigation
- Dashboard Modern
- CRUD Customer
- CRUD Survey
- Statistik Sistem

---------------------------------------------------------

CUSTOMER

Tema:
Customer Landing Page

Fitur:

- Dashboard Customer
- Isi Profil
- Isi Survey
- Halaman Terima Kasih
- Tampilan Modern dan User Friendly

=========================================================
KONSEP CRUD YANG DIGUNAKAN
---------------------------------------------------------

CUSTOMER

Create  : Registrasi Customer
Read    : Melihat Data Customer
Update  : Edit Customer
Delete  : Hapus Customer

---------------------------------------------------------

SURVEY

Create  : Mengisi Survey
Read    : Melihat Hasil Survey
Update  : Edit Survey
Delete  : Hapus Survey

=========================================================
KESIMPULAN
---------------------------------------------------------

Space Mart Survey System berhasil dibangun menggunakan
Framework Laravel 13 dengan menerapkan fitur
Authentication, CRUD, Migration, Seeder, Relasi Database,
Dashboard Admin, Dashboard Customer, dan Sistem Survey
Kepuasan Pelanggan.

Aplikasi ini dapat membantu Space Mart dalam mengumpulkan,
mengelola, dan menganalisis data kepuasan pelanggan secara
lebih efektif, cepat, dan terstruktur.

=========================================================
IDENTITAS PROJECT
---------------------------------------------------------

Nama Project :
SPACE MART SURVEY SYSTEM

Tagline :
Your Friendly Space to Shop & Hangout

Framework :
Laravel 13

Database :
MySQL

Bahasa :
PHP 8

Tahun :
2026

Creator :
Surya Siswanto

=========================================================
END OF DOCUMENT
=========================================================