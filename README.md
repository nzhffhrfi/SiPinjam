# SiPinjam

SiPinjam is a responsive campus room and inventory borrowing system built with CodeIgniter 4, PHP, Bootstrap 5, jQuery AJAX, session authentication, and SQLite. Bootstrap and jQuery assets are included locally so the app's core UI does not depend on a CDN connection.

## Requirements

- PHP 8.2+ with `intl`, `mbstring`, `sqlite3`, and `pdo_sqlite`
- Composer

## Run locally

```bash
composer install
cp env .env
php spark migrate
php spark db:seed DatabaseSeeder
php spark serve
```

Open `http://localhost:8080`. SQLite creates the database at `writable/sipinjam.sqlite`.

Demo accounts:

| Role | Username | Password |
| --- | --- | --- |
| Administrator | `admin` | `sipinjam123` |
| Mahasiswa | `mahasiswa` | `mahasiswa123` |

Change the demo passwords before using this application outside a local assignment/demo.

## Fitur

- Login/logout dengan session dan kata sandi yang di-hash.
- Dashboard statistik serta katalog fasilitas yang dapat difilter.
- CRUD ruang/inventaris khusus administrator.
- Pengajuan, pemantauan, persetujuan/penolakan, dan pembatalan peminjaman.
- REST API JSON yang dipanggil menggunakan jQuery AJAX.
- Validasi form, perlindungan CSRF, otorisasi per peran, dan pemeriksaan bentrok tanggal/stok.

## API

Semua endpoint API memerlukan session login dan perlindungan CSRF.

| Method | Endpoint | Fungsi |
| --- | --- | --- |
| `GET` | `/api/dashboard` | Statistik dashboard |
| `GET` | `/api/resources` | Daftar ruang dan inventaris |
| `POST` | `/api/resources` | Tambah fasilitas (admin) |
| `PUT` | `/api/resources/{id}` | Ubah fasilitas (admin) |
| `DELETE` | `/api/resources/{id}` | Hapus fasilitas yang belum dipinjam (admin) |
| `GET` | `/api/bookings` | Daftar peminjaman |
| `POST` | `/api/bookings` | Ajukan peminjaman |
| `PUT` | `/api/bookings/{id}` | Ubah status peminjaman (admin) |
| `DELETE` | `/api/bookings/{id}` | Batalkan permintaan yang masih menunggu |

Contoh payload untuk `POST /api/bookings`:

```json
{
  "resource_id": 3,
  "purpose": "Peminjaman untuk seminar mahasiswa",
  "start_date": "2027-01-10",
  "end_date": "2027-01-10",
  "quantity": 2
}
```
