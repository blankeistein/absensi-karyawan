# Audit Proyek Absensi / HRIS

Dokumen ini dibuat dari audit source code repository pada 2 Agustus 2026. Temuan berdasarkan kode dan konfigurasi yang tersedia; status data produksi dan kredensial tidak diperiksa.

## Ringkasan

| Atribut | Nilai |
|---|---|
| Jenis aplikasi | HRIS, absensi, payroll, dan manajemen pegawai |
| Arsitektur | Laravel MVC monolith, Blade, JavaScript |
| Framework | Laravel `^8.75` |
| Dukungan PHP | `^7.3` atau `^8.0` |
| Database konfigurasi | MySQL |
| Hak akses | Pengguna biasa dan admin (`users.is_admin = 'admin'`) |
| Migrasi | 24 |
| Model | 19 |
| Controller | 25 |
| Route terdaftar | 169 |
| Blade view | 134 |
| Artisan command | 9 |

## Fitur

- Autentikasi login admin/pengguna, logout, profil, dan ganti kata sandi.
- Manajemen pegawai: tambah, ubah, hapus, detail, impor Excel, foto pegawai, jabatan, lokasi, rekening, dan komponen gaji.
- Face recognition: pendaftaran foto/deskriptor wajah dan halaman presensi dengan `face-api.js`.
- Presensi masuk/pulang: foto webcam, latitude/longitude, jarak dan radius lokasi, keterlambatan, pulang cepat, pengajuan koreksi, dan persetujuan.
- Shift: master shift, pemetaan shift harian, auto-shift berdasarkan jabatan, dan pembuatan shift bulanan.
- Dinas luar dengan presensi masuk/pulang.
- Lembur: presensi lembur, total lembur, dan approval.
- Cuti/izin: pengajuan, data cuti/sakit/izin/libur, serta reset kuota cuti.
- Lokasi kantor: koordinat, radius geofence, status, dan persetujuan lokasi.
- Payroll: rekap kehadiran, alpha, sakit, izin, lembur, bonus, tunjangan, pinjaman/kasbon, potongan/tambahan, dan slip PDF.
- Pajak: PTKP dan data PPh21.
- Tunjangan dan golongan.
- Kasbon/pinjaman.
- Dokumen/SIP dan unggah file pegawai.
- Notifikasi database dan real-time via Pusher, Laravel Echo, serta Push.js.
- Impor pegawai dan ekspor absensi Excel.
- Kalender hari libur nasional.
- API pengguna sederhana.

## Struktur Database

Kecuali dinyatakan berbeda, tabel memiliki primary key `id`, `created_at`, dan `updated_at`.

| Tabel | Kolom/domain utama |
|---|---|
| `users` | Identitas, foto pegawai/wajah, kredensial, role, jabatan, lokasi, rekening, komponen gaji, kuota dan akumulasi izin/sakit/alpha/pinjaman. |
| `shifts` | `nama_shift`, `jam_masuk`, `jam_keluar`. |
| `mapping_shifts` | Pegawai, shift, tanggal, presensi masuk/pulang, foto, koordinat, jarak, telat/pulang cepat, status, pengajuan, lampiran, komentar, approver. |
| `lemburs` | Pegawai, tanggal, presensi masuk/pulang lembur, koordinat, jarak, foto, total, status, catatan, approver. |
| `cutis` | Pegawai, jenis/tanggal/alasan cuti, lampiran, status, catatan. |
| `dinas_luars` | Pegawai, shift, tanggal, presensi dinas, foto, koordinat, keterlambatan/pulang cepat, status. |
| `lokasis` | Nama, latitude, longitude, radius, status, pembuat. |
| `jabatans` | Nama jabatan, manager. |
| `auto_shifts` | Jabatan dan shift. |
| `golongans` | Nama golongan. |
| `tunjangans` | Golongan, tunjangan makan dan transport. |
| `status_ptkps` | Nama dan nilai PTKP 2016, 2015, 2009–2012. |
| `pajaks` | Pegawai, status PTKP, bulan, tahun. |
| `payrolls` | Pegawai, periode, nomor gaji, komponen pendapatan/potongan, pinjaman, tambahan, dan total akhir. |
| `kasbons` | Pegawai, tanggal, nominal, keperluan, status. |
| `files` | Jenis file, pegawai, file unggahan. |
| `sips` | Pegawai, nama dokumen, tanggal berakhir, file. |
| `reset_cutis` | Batas izin cuti, dinas luar, sakit, kesehatan, keperluan pribadi, telat, pulang cepat, dan lainnya. |
| `counters` | Nama, teks, counter; digunakan untuk nomor gaji. |
| `event_kalenders` | Nama, tanggal, warna; **tanpa timestamps**. |
| `notifications` | UUID, tipe, polymorphic notifiable, data, waktu dibaca. |
| `personal_access_tokens` | Token API Sanctum. |
| `password_resets` | Email, token, waktu dibuat. |
| `failed_jobs` | Detail job antrean yang gagal. |

Relasi utama: pengguna memiliki banyak mapping shift, dinas luar, SIP, lembur, payroll, dan cuti; pengguna berada pada satu jabatan serta lokasi; shift memiliki mapping/dinas; jabatan memiliki auto-shift; golongan memiliki tunjangan.

## Package Backend

- `laravel/framework` — framework inti.
- `laravel/sanctum` — token/API.
- `maatwebsite/excel` — impor/ekspor Excel.
- `barryvdh/laravel-dompdf`, `dompdf/dompdf` — PDF slip gaji.
- `pusher/pusher-php-server` — broadcast real-time.
- `realrashid/sweet-alert` — SweetAlert untuk Laravel.
- `opcodesio/log-viewer` — viewer log.
- `voku/simple_html_dom` — scraping kalender nasional.
- `fruitcake/laravel-cors` — CORS.
- `guzzlehttp/guzzle` — HTTP client.
- `laravel/tinker` — REPL.

Dev package: Laravel Sail, PHPUnit, Faker, Mockery, Collision, dan Ignition.

## Package dan Plugin Frontend

- Build: Laravel Mix 6/Webpack, Axios, Lodash, PostCSS.
- Real-time: Laravel Echo, Pusher JS, Push.js.
- UI/vendor: AdminLTE, Bootstrap, DataTables beserta extension, Chart.js, Flot, Sparkline, uPlot, FullCalendar, Moment, DateRangePicker, Tempus Dominus, Clockpicker, Flatpickr, Select2, Summernote, Dropzone, Inputmask, jQuery Validation, jsGrid, SweetAlert2, Toastr, Pace, OverlayScrollbars, Leaflet, WebcamJS, dan Face API.
- Asset/template statis lain: `myhr`, `gc`, `html`, `clock`, dan `gacoan`.

Asset sumber dibangun dari `resources/js/app.js` dan `resources/css/app.css` ke `public/js` serta `public/css`.

## Otomasi

| Command | Kegunaan |
|---|---|
| `create:shift` | Membuat shift otomatis. |
| `mappingshift:insert` | Mengisi mapping shift per periode. |
| `mappingshift:view` | Melihat mapping shift. |
| `absensi:generate-mapping-shift` | Membuat data dummy mapping shift. |
| `reset:cuti` | Mereset kuota cuti. |
| `eventkalender:update` | Memperbarui hari libur nasional. |
| `kirim:email`, `kirim:email2` | Pengingat dokumen/SIP. |
| `telegram:send` | Mengirim pesan Telegram. |

Scheduler aktif: `mappingshift:insert` setiap tanggal 25 dan `eventkalender:update` setiap 1 Desember pukul 00:00.

## Integrasi Eksternal

- MySQL
- Pusher
- Telegram Bot API
- OpenStreetMap/Leaflet
- WhatsApp (`wa.me`)
- `tanggalan.com` untuk kalender nasional
- CDN Google Fonts, jsDelivr, Cloudflare, dan unpkg

## Struktur Direktori

- `app/` — controller, model, command, event, export/import, helper, mail, policy.
- `database/` — migrasi, seeder, factory.
- `routes/` — web, API, channel broadcast, command console.
- `resources/views/` — Blade view.
- `resources/js`, `resources/css` — sumber aset frontend.
- `public/` — hasil build serta vendor/frontend asset.
- `config/` — konfigurasi aplikasi dan package.
- `tests/` — test Laravel.

## Temuan dan Batasan Audit

- `README.md` masih bawaan Laravel. Nama resmi aplikasi, klien, SOP, aturan payroll, deployment, dan aturan bisnis eksternal tidak dapat dipastikan dari repository.
- Status database aktual tidak dapat diverifikasi: `php artisan migrate:status` memicu handler exception yang mencoba mengirim Telegram dan koneksi ke API Telegram gagal.
- `GET /api/users` dan `POST /api/tambah-users` tidak terlihat diproteksi autentikasi. Ini berisiko terhadap data pegawai dan pembuatan akun.
- Route publik `/optimize` menjalankan pembersihan/pembuatan cache aplikasi dan seharusnya dibatasi.
- Sejumlah controller memakai aksi non-standar seperti `tambah`, `tambahProses`, atau `delete`, tetapi didaftarkan dengan `Route::resource`, yang mengharapkan aksi seperti `create`, `store`, dan `destroy`. Sebagian endpoint resource berpotensi gagal dieksekusi.
- Ada modul/view yang tidak memiliki route aktif pada `routes/web.php`: kasbon, dokumen, event kalender, request lokasi, serta sejumlah halaman autentikasi/presensi lama.
- Approval pengajuan absensi dan beberapa update data pegawai hanya menggunakan middleware `auth`; otorisasi peran/kepemilikan perlu diaudit lebih lanjut.
- Banyak `foreignId` tidak disertai foreign-key constraint eksplisit, sehingga integritas relasional tidak sepenuhnya dipaksa oleh database.
- Test yang tersedia masih test contoh Laravel; belum ada coverage fitur bisnis yang berarti.
- Konfigurasi `.env` ada secara lokal, namun nilai rahasia/kredensial tidak dicantumkan dalam dokumen ini.

## Kesimpulan Kelengkapan

Tidak ada fitur utama yang terlewat dari audit berbasis source code. Hal yang tidak dapat dilengkapi tanpa akses database atau konfirmasi pemilik proyek adalah data produksi, status migrasi aktual, kredensial, serta aturan bisnis di luar repository.
