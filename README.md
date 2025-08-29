# Login Form

Modern login form + PHP + MySQL authentication.

## 📦 Fitur

- Form responsif & tampilan modern
- PDO + prepared statements
- CSRF token
- Auto upgrade password plaintext -> hash (`password_hash`)
- Auto create tabel `users` jika belum ada
- Skrip seeding akun awal

## 🚀 Versi Statis

Buka langsung `index.html` (tanpa backend, tidak bisa login real).

## 🔐 Versi Dinamis (PHP)

Akses lewat server XAMPP Anda:

```
http://localhost[:PORT]/login-form/login.php
```

Ganti `:PORT` jika Apache Anda memakai port selain 80 (misal 8080 ⇒ `http://localhost:8080/login-form/login.php`).

## 1. Database

Jika belum ada, biarkan aplikasi membuat tabel otomatis saat pertama diakses. Atau manual import `schema.sql` (opsional).

Struktur otomatis:

```
users(id, username, password, password_hash, description, created_at)
```

## 2. Environment (.env) (opsional)

File `.env` di folder `login-form`:

```
DB_HOST=127.0.0.1
DB_NAME=ssdlc
DB_USER=root
DB_PASS=
```

Tanpa `.env`, nilai default sama seperti di atas.

## 3. Seeding Akun Awal

Jalankan sekali untuk menambahkan daftar user contoh (langsung ter-hash):

```
http://localhost[:PORT]/login-form/seed_users.php
```

Output akan menampilkan jumlah akun ditambahkan / dilewati (jika sudah ada).

Daftar akun (password sesuai sebelum hashing):

```
admin_ssdlc / A5j!K9@Lp$3q
dev_lead / s#D8fG!zX2vP
data_analyst / 7*cVbN@mK4hJ
report_user / R#9pT!qW3eY&
backup_op / Z@x1C2v$bN*m
guest_access / password123
test_user1 / ssdlc_pass
viewer_01 / lihatsaja
dev_junior / dev12345
marketing_user / marketing
```

## 4. Alur Upgrade Password

1. Jika user masih pakai kolom `password` plaintext dan login sukses.
2. Sistem buat hash baru (`password_hash`).
3. Login berikutnya gunakan hash.

## 5. Tambah User Baru (langsung hash)

```php
$hash = password_hash('PasswordBaru', PASSWORD_DEFAULT);
$pdo->prepare('INSERT INTO users (username,password_hash,description) VALUES (?,?,?)')
     ->execute(['user_baru', $hash, 'User baru']);
```

## 6. Membersihkan Kolom Plaintext (opsional setelah semua migrate)

```sql
UPDATE users SET password = NULL WHERE password_hash IS NOT NULL;
```

## 7. Struktur File Penting

- `config.php` koneksi DB + loader .env
- `login.php` logika autentikasi
- `index.php` form login (frontend + CSRF)
- `protected.php` halaman setelah login
- `logout.php` keluar sesi
- `seed_users.php` seeding akun contoh
- `schema.sql` contoh schema manual

## 8. Troubleshooting Cepat

| Masalah                        | Penyebab                    | Solusi                                                         |
| ------------------------------ | --------------------------- | -------------------------------------------------------------- |
| "Username atau password salah" | Akun belum di-seed / typo   | Jalankan `seed_users.php`, cek huruf besar kecil               |
| Error tabel tidak ada          | DB kosong                   | Akses ulang `login.php` (auto-create) atau import `schema.sql` |
| CSRF error                     | Token hilang / refresh lama | Reload halaman login (`index.php`) dan kirim ulang             |

## 9. Keamanan (Lanjut)

- Ganti semua password contoh sebelum produksi.
- Aktifkan HTTPS bila deploy publik.
- Batasi percobaan login (rate limit / lockout) – belum diterapkan.
- Tambah reCAPTCHA / hCaptcha untuk mitigasi brute-force (belum diterapkan).

---

Dikembangkan lanjutan dari desain asli Giovanna Moeller ♥️
