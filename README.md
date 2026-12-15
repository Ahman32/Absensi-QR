# Absensi Online — QR Code Attendance

Sistem absensi sekolah berbasis **QR Code** dengan **notifikasi WhatsApp** ke orang tua.

## Fitur

- **3 peran pengguna**: Admin/Guru, Siswa, dan Orang Tua
- **QR Code dinamis per sesi**: Guru membuat sesi absensi, sistem membuat QR yang berlaku sementara (5–60 menit, default 15 menit), lalu otomatis kadaluwarsa
- **Absensi via scan**: Siswa memindai QR dengan kamera HP (library `html5-qrcode`) atau memasukkan token manual
- **Validasi keamanan**: token unik & acak, cek duplikasi per sesi, cek kedaluwarsa, rate-limit 5x/menit pada endpoint scan
- **Notifikasi WhatsApp**: setelah absen tercatat, sistem menghasilkan tautan `wa.me` berisi pesan siap kirim ke nomor orang tua
- **Laporan**: filter per kelas/mapel/siswa/status/tanggal, ekspor **PDF** dan **CSV**
- **Live QR page**: countdown berjalan + daftar siswa yang sudah absen (auto-refresh)

## Teknologi

- Laravel 13, PHP 8.3+
- Laravel Breeze (Blade + Tailwind CSS v3)
- `chillerlan/php-qrcode` (generasi QR sebagai inline SVG)
- `html5-qrcode` (pemindaian kamera di sisi siswa)
- `barryvdh/laravel-dompdf` (ekspor laporan PDF)
- Database SQLite

## Setup & Menjalankan

```bash
composer install
npm install
cp .env.example .env   # (jika belum ada)
php artisan key:generate
php artisan migrate --seed
npm run build          # atau: npm run dev (saat pengembangan)
php artisan serve      # http://127.0.0.1:8000
```

> **Catatan**: default database adalah SQLite (`database/database.sqlite`). Pastikan file tersebut ada (Laravel membuatnya otomatis saat migrate).

## Akun Demo (password: `password`)

| Peran      | Email                    | Keterangan                     |
|------------|--------------------------|--------------------------------|
| Guru       | `guru@absensi.test`      | Admin/guru — kelola & buat sesi |
| Guru 2     | `guru2@absensi.test`     | Guru kedua                      |
| Siswa      | `budi@absensi.test`      | Siswa (kelas X IPA 1)           |
| Siswa      | `siti@absensi.test`      | Siswa                           |
| Siswa      | `andi@absensi.test`      | Siswa                           |
| Orang Tua  | `ortu.budi@absensi.test` | Pantau riwayat Budi             |
| Orang Tua  | `ortu.siti@absensi.test` | Pantau riwayat Siti             |
| Orang Tua  | `ortu.andi@absensi.test` | Pantau riwayat Andi             |

## Alur Penggunaan

1. **Guru** login → menu **Sesi → Buat Sesi** → pilih kelas & mata pelajaran → pilih masa berlaku → **Generate QR**.
2. Layar menampilkan **QR besar + countdown** + daftar siswa yang sudah absen (update otomatis).
3. **Siswa** login → **Scan Absensi** → pemindai kamera membaca QR (atau ketik token manual) → absen tercatat.
4. Setelah sukses, siswa mendapat **tombol "Kirim Notifikasi WhatsApp ke Orang Tua"** yang membuka chat `wa.me` dengan pesan sudah terisi.
5. **Orang Tua** login → melihat **Dashboard** dan **Riwayat** anak, dengan tombol WhatsApp di tiap catatan.

## Alur Scan (di balik layar)

1. QR menunjuk ke `{APP_URL}/scan/{token}` (halaman scan siswa, token ter-pre-fill).
2. Halaman `scan.js` otomatis/ manual mengirim `POST /scan` dengan token.
3. Server memvalidasi: token valid → sesi aktif → belum kedaluwarsa → siswa anggota kelas → belum pernah scan sesi ini.
4. Rekor dibuat (`hadir`), `wa_link` di-generate & disimpan.
5. Respons JSON dikembalikan beserta tautan WhatsApp.

## Konfigurasi Opsional (`.env`)

- `QR_TTL_SECONDS` — durasi valid QR (detik), default `900` (15 menit)
- `SCAN_RATE_LIMIT` — percobaan scan per menit, default `5`

## Struktur Utama

- `app/Services/QrCodeService.php` — generasi QR (SVG) & token
- `app/Services/WhatsAppService.php` — normalisasi nomor & pembuatan tautan wa.me
- `app/Http/Middleware/EnsureRole.php` — middleware peran (`role:admin`, dst.)
- `app/Http/Controllers/Admin/`, `Siswa/`, `Ortu/`, `Api/` — controller per peran
- `app/Models/` — model domain (Kelas, Siswa, OrangTua, AttendanceSession, AttendanceRecord, MataPelajaran)
- `database/migrations/` — skema database
- `routes/web.php` — seluruh route dengan grup per peran

## Pengujian

```bash
php artisan test
```

Semua unit & feature test (54 test) harus lulus, mencakup alur scan, pencegahan duplikasi, kedaluwarsa, sesi tertutup, validasi peran, dan rendering seluruh halaman.
