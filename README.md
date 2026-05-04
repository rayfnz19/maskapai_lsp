# Maskapai LSP

Aplikasi pemesanan tiket pesawat dengan role multi-user:
- `user`: cari jadwal, booking, bayar tiket via Midtrans
- `staff`: kelola maskapai, jadwal penerbangan, monitor transaksi Midtrans
- `hrd`: lihat data akun/pegawai
- `manager`: akses semua laporan operasional & penjualan

## 1) Setup Lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Jika memakai Vite untuk aset frontend:

```bash
npm install
npm run dev
```

## 2) Akun Default Seeder

Password semua akun default: `password`

- `user@lsp.com` (role `user`)
- `staff@lsp.com` (role `staff`)
- `hrd@lsp.com` (role `hrd`)
- `manager@lsp.com` (role `manager`)

## Data Demo Otomatis

Saat php artisan migrate --seed dijalankan, sistem otomatis membuat:
- 5 maskapai demo
- 8 jadwal penerbangan demo
- 4 akun default role

## 3) Konfigurasi Midtrans (Sandbox)

Isi di `.env`:

```env
MIDTRANS_CLIENT_KEY=your_client_key
MIDTRANS_SERVER_KEY=your_server_key
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_VERIFY_SSL=true
MIDTRANS_OVERRIDE_NOTIFICATION_URL=
```

Catatan lokal:
- Untuk `php artisan serve` (localhost), callback HTTP Midtrans sering tidak bisa diakses publik.
- Aplikasi ini tetap bisa dipakai karena status transaksi bisa disinkronkan lewat tombol `Cek Status` di halaman `Tiket Saya`.
- Jika ingin callback otomatis realtime, gunakan URL publik (misal tunnel) di `MIDTRANS_OVERRIDE_NOTIFICATION_URL`.

## 4) Menu per Role Setelah Login

- User: `Dashboard`, `Tiket Saya`
- Staff: `Dashboard`, `Maskapai`, `Jadwal`, `Midtrans`
- HRD: `Dashboard`, `Data Pegawai`
- Manager: `Dashboard`, `Maskapai`, `Jadwal`, `Midtrans`, `Data Pegawai`, `Laporan`

## 5) Fitur Inti

- Booking tiket + pengurangan stok otomatis
- Pembayaran Midtrans Snap
- Sinkronisasi status transaksi (notif + cek manual)
- CRUD maskapai
- CRUD jadwal penerbangan
- Dashboard berbeda sesuai role
- Laporan manager dan data pegawai HRD
