# Product Requirements Document (PRD)
## Next-Gen HRIS, Smart Attendance, & Payroll System
*(Refactored & Clean Architecture Clone of Absensi Mojosemi)*

---

## 1. Executive Summary & Arsitektur Terpilih

### 1.1 Keputusan Arsitektur Utama (Approved Architectural Decisions)
Berdasarkan kebutuhan dan arahan modernisasi proyek:
1. **Backend**: **Laravel 11+ Headless RESTful API** dengan autentikasi **Laravel Sanctum** (Token-based & SPA Stateful Session).
2. **Frontend Client**: **Single Page Application (SPA)** decoupled / terpisah (pilihan antara **React (Vite)** atau **Svelte (SvelteKit)**), berkomunikasi penuh melalui REST API berstandar JSON API.
3. **Engine Pengenalan Wajah (*Face Recognition*)**: **In-Browser Client-side Inference** menggunakan library `face-api.js` (TensorFlow.js) melalui Webcam & HTML5 Canvas. Komputasi dilakukan langsung di perangkat pengguna/kiosk tanpa memerlukan server GPU eksternal. Deskriptor disimpan di database MySQL dalam format JSON kolom.
4. **Modul Perpajakan (PPh 21 & PTKP)**: **Dipertahankan dan Dimodernisasi**. Rumus PPh 21 Pasal 17 dan Penghasilan Tidak Kena Pajak (PTKP) yang sebelumnya bercampur di file Blade `@php` dipindahkan ke Service Layer backend (`TaxCalculationService.php`) dengan endpoint API terisolasi.

---

## 2. Analisis & Rekomendasi Frontend Client: React vs Svelte

Untuk membantu Anda menentukan pilihan client SPA, berikut analisis komparasi mendalam spesifik untuk sistem absensi ini:

| Kriteria Evaluasi | React 18/19 (Vite + Tailwind) | Svelte 5 / SvelteKit |
|---|---|---|
| **Performa Kiosk & Kamera** | Baik, namun perlu kehati-hatian menggunakan `useRef` agar loop rendering canvas (`requestAnimationFrame`) `face-api.js` tidak memicu re-render Virtual DOM berlebih. | **Unggul Mutlak**. Tanpa Virtual DOM, manipulasi canvas dan video stream berjalan sangat ringan. Ideal untuk tablet kiosk lobi yang menyala 24/7 tanpa kebocoran memori (*memory leak*). |
| **Kecepatan di HP Pegawai** | Bundle size ~140–180KB (gzipped). Cepat, namun membutuhkan inisialisasi JS awal di smartphone berspesifikasi rendah. | **Unggul**. Bundle size sangat kecil (~30–50KB). Sangat responsif saat pegawai membuka halaman absen di lapangan via jaringan seluler (4G/3G). |
| **Kematangan Ekosistem UI** | **Sangat Kaya**. Tersedia ribuan library siap pakai: `shadcn/ui`, `@tanstack/react-table`, `@tanstack/react-query`, `react-hook-form`, `react-leaflet`, dan `lucide-react`. | Cukup baik (`shadcn-svelte`, `lucide-svelte`), namun library kompleks (seperti geofence map editor atau advanced datatable) membutuhkan kustomisasi lebih banyak. |
| **Kesiapan AI Implementer** | **Tertinggi**. Semua AI coding assistant (Gemini, Claude, GPT) memiliki akurasi penulisan kode React hampir 100% tanpa kesalahan sintaks. | Tinggi, namun terdapat perubahan sintaks di Svelte 5 (Runes `$state` vs sintaks legacy Svelte 3/4 `let x`), sehingga prompt instruksi harus sangat spesifik. |
| **Penanganan Form Gaji & Pajak** | Sangat mudah dengan `react-hook-form` + `zod` untuk kalkulasi dinamis puluhan field payroll. | Sangat ringkas menggunakan two-way binding bawaan (`bind:value`). |

> [!TIP]
> **Rekomendasi Final:**
> - **Pilih React (Vite + TypeScript + Tailwind + shadcn/ui)** jika prioritas Anda adalah **kecepatan pembuatan aplikasi oleh AI**, tersedianya komponen UI siap pakai melimpah (tabel rekap, kalender shift, modal, datepicker, form validasi), dan stabilitas jangka panjang.
> - **Pilih Svelte (SvelteKit + Tailwind)** jika prioritas Anda adalah **performa maksimal pada perangkat Kiosk lobi** dan **ukuran aplikasi paling ringan saat diakses via browser HP pegawai**.

---

## 3. Aktor & Hak Akses (Role-Based Access Control)

| Role | Identitas Token / Guard | Batas Wewenang & Akses |
|---|---|---|
| **Super Admin / HRD** | `role: admin` | Akses penuh dashboard, konfigurasi master data (lokasi, shift, jabatan, golongan, pajak PTKP), rekap absensi, approval final lembur & cuti, generate payroll, dan cetak slip gaji. |
| **Manager / Kepala Divisi** | `role: manager` | Menyetujui/menolak pengajuan koreksi absensi, cuti/izin, dan lembur pegawai di bawah divisinya (`jabatan_id`). |
| **Pegawai (Employee)** | `role: user` | Melakukan absen masuk/pulang (GPS + foto selfie), dinas luar, melihat jadwal shift bulanan, mengajukan koreksi absen, cuti, lembur, kasbon, dan melihat slip gaji pribadi. |
| **Terminal Kiosk** | `token: kiosk-terminal` | Klien browser publik tanpa autentikasi user individual; hanya dapat membaca endpoint publik deskriptor wajah dan mengirim data presensi terdeteksi. |

---

## 4. Spesifikasi Arsitektur Backend (Laravel 11 REST API)

### 4.1 Struktur Direktori Standar Clean Architecture
```
app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── AuthController.php
│   │   ├── AttendanceController.php
│   │   ├── FaceRecognitionController.php
│   │   ├── LeaveController.php
│   │   ├── OvertimeController.php
│   │   ├── BusinessTripController.php
│   │   ├── PayrollController.php
│   │   ├── TaxController.php
│   │   ├── LoanController.php
│   │   └── OfficeLocationController.php
│   ├── Requests/ (Form Request Validation terisolasi)
│   └── Resources/ (API JsonResource transformer)
├── Services/
│   ├── GeolocationService.php     // Kalkulasi Haversine formula
│   ├── ShiftSchedulerService.php  // Auto-shift & night shift handler
│   ├── TaxCalculationService.php  // PPh 21 Pasal 17 & PTKP engine
│   ├── PayrollCalculationService.php
│   └── TelegramNotificationService.php
└── Models/
```

---

## 5. Spesifikasi Fungsional & Logika Bisnis

### FITUR 1: Presensi Berbasis Lokasi (Geofencing & Selfie)
- **Alur Presensi Pegawai**:
  1. Frontend meminta izin Geolocation (`navigator.geolocation.getCurrentPosition`).
  2. Kamera selfie diaktifkan (`navigator.mediaDevices.getUserMedia`).
  3. Frontend mengirim payload ke `POST /api/attendance/clock-in`:
     ```json
     {
       "latitude": -7.662912,
       "longitude": 111.312981,
       "image": "data:image/png;base64,iVBORw0KGgo...",
       "shift_id": 2
     }
     ```
  4. Backend memverifikasi jarak dengan kantor (`GeolocationService`):
     $$d = 2r \arcsin\left(\sqrt{\sin^2\left(\frac{\Delta \phi}{2}\right) + \cos(\phi_1)\cos(\phi_2)\sin^2\left(\frac{\Delta \lambda}{2}\right)}\right)$$
     Jika $d > \text{radius}$ dan `lock_location = true`, respon `422 Unprocessable Entity` ("Anda berada X meter di luar radius kantor").
  5. Hitung keterlambatan (dalam detik):
     $$\text{telat} = \max(0, \text{Timestamp Jam Absen} - \text{Timestamp Shift Masuk})$$
  6. Simpan foto ke storage dan perbarui `mapping_shifts`.

### FITUR 2: Terminal Kiosk & Pengenalan Wajah (In-Browser)
- **Pendaftaran Wajah (Enrollment)**:
  - Dilakukan di portal admin via webcam.
  - `face-api.js` mendeteksi landmark wajah dan mengekstrak array 128-vektor deskriptor wajah (`Float32Array`).
  - Frontend mengirim deskriptor ke `POST /api/face/enroll`:
    ```json
    {
      "user_id": 45,
      "descriptor": [-0.1238, 0.0823, 0.1982, "...128 values..."],
      "image": "data:image/png;base64,..."
    }
    ```
  - Backend menyimpan array JSON ini ke tabel `face_descriptors`.
- **Eksekusi Presensi Kiosk (Lobi Kantor)**:
  - Browser Kiosk memuat endpoint `GET /api/face/descriptors` saat start-up, menginisialisasi `faceapi.FaceMatcher` di memori browser.
  - Video stream memindai wajah pegawai secara real-time.
  - Ketika wajah cocok (Euclidean distance $\le 0.5$):
    - Browser mengambil frame gambar dan menembak `POST /api/kiosk/attendance`:
      ```json
      {
        "username": "dika123",
        "type": "in", // atau "out"
        "image": "data:image/png;base64,..."
      }
      ```
    - Kiosk menampilkan notifikasi visual hijau & suara salam presensi berhasil.

### FITUR 3: Mesin Pajak PPh 21 & PTKP (`TaxCalculationService`)
Modul ini menghitung pajak penghasilan pegawai secara otomatis berdasarkan regulasi perpajakan yang terintegrasi ke payroll.

```mermaid
flowchart TD
    A["Gaji Pokok + Tunjangan Makan + Transport + Lembur"] --> B["Penghasilan Bruto Sebulan"]
    B --> C["Hitung Biaya Jabatan (5% dari Bruto, Maks Rp 500.000)"]
    B --> D["Iuran BPJS Kesehatan / Ketenagakerjaan"]
    C & D --> E["Penghasilan Netto Sebulan = Bruto - Biaya Jabatan - BPJS"]
    E --> F["Penghasilan Netto Setahun = Netto Sebulan x 12"]
    F --> G["Cek Nilai PTKP Pegawai (Tabel status_ptkps)"]
    G --> H["Penghasilan Kena Pajak (PKP) = Max(0, Netto Setahun - PTKP)"]
    H --> I["Hitung Tarif Pajak PPh 21 Progresif (Pasal 17)"]
    I --> J["PPh 21 Setahun"]
    J --> K["PPh 21 Sebulan = PPh 21 Setahun / 12"]
```

#### Aturan & Formula Pajak:
1. **Penghasilan Bruto Sebulan**:
   $$\text{Bruto} = \text{Gaji Pokok} + (\text{Tunjangan Makan} \times \text{Hadir}) + (\text{Tunjangan Transport} \times \text{Hadir}) + \text{Lembur}$$
2. **Biaya Jabatan (Pasal 21 UU PPh)**:
   $$\text{Biaya Jabatan} = \min(500.000, 5\% \times \text{Gaji})$$
3. **Penghasilan Netto Sebulan & Setahun**:
   $$\text{Netto Sebulan} = \text{Bruto} - \text{Biaya Jabatan} - (\text{Setoran BPJS} - \text{Tunjangan BPJS})$$
   $$\text{Netto Setahun} = \text{Netto Sebulan} \times 12$$
4. **Kategori PTKP Terdaftar**:
   - `TK/0` (Tidak Kawin, 0 Tanggungan): Rp 54.000.000
   - `K/0` (Kawin, 0 Tanggungan): Rp 58.500.000
   - `K/1` (Kawin, 1 Tanggungan): Rp 63.000.000
   - `K/2` (Kawin, 2 Tanggungan): Rp 67.500.000
   - `K/3` (Kawin, 3 Tanggungan): Rp 72.000.000
5. **Penghasilan Kena Pajak (PKP)**:
   $$\text{PKP} = \max(0, \text{Netto Setahun} - \text{PTKP})$$
6. **Lapisan Tarif Progresif PPh 21 (UU Harmonisasi Peraturan Perpajakan)**:
   - Lapisan I: $0 \text{ s/d } 60.000.000 \rightarrow 5\%$
   - Lapisan II: $> 60.000.000 \text{ s/d } 250.000.000 \rightarrow 15\%$
   - Lapisan III: $> 250.000.000 \text{ s/d } 500.000.000 \rightarrow 25\%$
   - Lapisan IV: $> 500.000.000 \text{ s/d } 5.000.000.000 \rightarrow 30\%$
   - Lapisan V: $> 5.000.000.000 \rightarrow 35\%$

### FITUR 4: Penggajian & Otomasi Pinjaman (Payroll Engine)
- **Komponen Pendapatan**: Gaji Pokok + Uang Makan/Transport + Tunjangan Jabatan + Tunjangan Kehadiran + Bonus + Lembur Approved + Gaji Tambahan.
- **Komponen Potongan**: Potongan Sakit + Potongan Izin + Denda Terlambat + Potongan Alpha + Potongan PPh 21 + **Potongan Cicilan Kasbon** + Potongan Tambahan.
- **Otomasi Kasbon**: Saat slip gaji disimpan, saldo utang pegawai di tabel `users.pinjaman` didebet otomatis sejumlah `bayar_pinjaman`.

---

## 6. Daftar Endpoint RESTful API Standar

### Autentikasi & Akun
- `POST /api/auth/login` (Menerima username/password, mereturn Sanctum Bearer Token & profil user)
- `POST /api/auth/logout` (Revoke token saat ini)
- `GET /api/auth/me` (Data akun login, jabatan, lokasi kantor, jatah cuti, saldo kasbon)
- `PUT /api/auth/password` (Ganti password/PIN)

### Presensi & Absensi
- `POST /api/attendance/clock-in` (Absen masuk mobile web)
- `POST /api/attendance/clock-out` (Absen pulang mobile web)
- `GET /api/attendance/today` (Status absensi hari ini & informasi shift yang aktif)
- `GET /api/attendance/history` (Riwayat absensi pegawai berfilter tanggal)
- `POST /api/attendance/corrections` (Pengajuan koreksi jam absensi jika terkendala)
- `GET /api/attendance/corrections` (Daftar pengajuan koreksi untuk approval manager)
- `PUT /api/attendance/corrections/{id}` (Approve/Reject koreksi absensi)

### Terminal Kiosk & Wajah
- `GET /api/face/descriptors` (Publik/Kiosk token: download semua bobot wajah aktif untuk FaceMatcher)
- `POST /api/face/enroll` (Admin token: mendaftarkan array deskriptor wajah pegawai baru)
- `POST /api/kiosk/attendance` (Kiosk token: mencatat presensi dari hasil identifikasi kamera)

### Lembur, Cuti & Dinas Luar
- `POST /api/overtime/clock-in` & `PUT /api/overtime/clock-out/{id}`
- `GET /api/overtime` & `PUT /api/overtime/{id}/approval`
- `POST /api/leaves` (Pengajuan cuti/izin dengan upload bukti foto)
- `GET /api/leaves` & `PUT /api/leaves/{id}/approval`
- `POST /api/business-trips/clock-in` & `PUT /api/business-trips/clock-out/{id}`

### Keuangan, Kasbon, Pajak & Payroll
- `GET /api/loans` & `POST /api/loans` (Pengajuan kasbon)
- `PUT /api/loans/{id}/approval` (Persetujuan kasbon -> otomatis menambah saldo pinjaman)
- `GET /api/taxes/pph21` (Rekapitulasi perhitungan PPh 21 pegawai)
- `GET /api/status-ptkp` (Master data tarif PTKP)
- `POST /api/payroll/calculate` (Simulasi kalkulasi payroll sebelum disimpan)
- `POST /api/payroll/store` (Penerbitan payroll, pemotongan kasbon, penerbitan nomor gaji)
- `GET /api/payroll/{id}/pdf` (Stream dokumen PDF slip gaji A4 Landscape)

---

## 7. Instruksi Implementasi untuk AI Developer / Engineer

1. **Struktur Data JSON Kolom untuk Face Descriptor**:
   - Jangan pernah membuat file seperti `neural.json` di storage atau direktori public.
   - Kolom migrasi: `$table->json('descriptor');` pada tabel `face_descriptors`.
   - Di Eloquent Model: `protected $casts = ['descriptor' => 'array'];`.
2. **Pisahkan Logika Bisnis dari Controller**:
   - Controller hanya bertugas memvalidasi request dan memanggil Service Class.
   - Kalkulasi geofence -> `GeolocationService`.
   - Kalkulasi PPh 21 & PTKP -> `TaxCalculationService`.
   - Kalkulasi Payroll -> `PayrollCalculationService`.
3. **Format Uang di Frontend**:
   - Gunakan tipe data `integer` / `bigint` (satuan Rupiah bulat) di seluruh JSON response API backend.
   - Lakukan pemformatan mata uang hanya di layer UI presentasi (menggunakan `Intl.NumberFormat('id-ID')`).
4. **Isolasi Service Telegram**:
   - Gunakan event listener async atau background queue: `SendTelegramNotificationJob::dispatch(...)`. Jangan pernah memanggil API Telegram secara sinkron di exception handler.

---

## 8. Checklist & Milestone Pengerjaan Clone

### Tahap 1: Setup Backend & Skema Database (Laravel 11 API)
- [ ] Inisialisasi Laravel 11 dengan Laravel Sanctum & CORS terkonfigurasi.
- [ ] Buat file migrasi lengkap: `users`, `shifts`, `mapping_shifts`, `lokasis`, `jabatans`, `auto_shifts`, `lemburs`, `cutis`, `dinas_luars`, `kasbons`, `payrolls`, `status_ptkps`, `face_descriptors`.
- [ ] Terapkan relasi Eloquent lengkap dengan Foreign Key & Cascade Rules.
- [ ] Implementasikan `TaxCalculationService` untuk PPh 21 Pasal 17 & PTKP.
- [ ] Implementasikan `GeolocationService` untuk validasi Haversine distance.

### Tahap 2: Setup Frontend Client SPA (React / Svelte)
- [ ] Inisialisasi project SPA dengan Tailwind CSS & icon pack (Lucide).
- [ ] Siapkan Axios/Fetch client dengan interceptor Bearer Token Sanctum.
- [ ] Setup state management / auth store (login, simpan token, user profile, role).
- [ ] Rancang layout navigasi: Sidebar Admin, Navigasi Mobile Pegawai, dan Layar Penuh Kiosk.

### Tahap 3: Modul Wajah & Kiosk (Browser-side)
- [ ] Letakkan bobot model `face-api.js` di direktori publik frontend (`/models`).
- [ ] Buat komponen Kamera Webcam (`<video>` & `<canvas>`).
- [ ] Buat halaman Pendaftaran Wajah (Enrollment) untuk admin.
- [ ] Buat halaman Kiosk Presensi Mandiri di lobi kantor dengan loop identifikasi `faceapi.FaceMatcher`.

### Tahap 4: Presensi Mandiri Pegawai & Approval
- [ ] Buat halaman Presensi Mobile (`/absen`) dengan Geolocation & Camera Snapshot.
- [ ] Tampilkan indikator jarak meter dan status radius kantor secara visual di peta Leaflet.
- [ ] Buat modul pengajuan koreksi absensi & panel approval manager.
- [ ] Integrasikan WebSockets (Pusher / Laravel Reverb) untuk notifikasi approval instan.

### Tahap 5: Lembur, Cuti, Dinas Luar & Kasbon
- [ ] CRUD dan alur approval untuk Lembur Masuk/Pulang.
- [ ] Form pengajuan Cuti, Izin Sakit, Izin Terlambat dengan upload file lampiran.
- [ ] Modul Dinas Luar (absen selfie + koordinat tanpa pembatasan radius).
- [ ] Modul Kasbon dengan penambahan otomatis saldo pinjaman saat berstatus `ACC`.

### Tahap 6: Payroll & PPh 21 Engine
- [ ] Buat halaman Rekapitulasi Kehadiran per periode tanggal.
- [ ] Buat antarmuka kalkulator Payroll dengan preview real-time komponen bruto, potongan, cicilan pinjaman, dan PPh 21.
- [ ] Buat template cetak Slip Gaji PDF (A4 Landscape) menggunakan DomPDF.
- [ ] Buat tabel laporan pajak tahunan/bulanan PPh 21 pegawai.

### Tahap 7: Testing & Deployment
- [ ] Uji presensi lintas tengah malam (*night shift*).
- [ ] Uji akurasi deteksi geofence di batas radius.
- [ ] Uji beban kiosk scanning kamera dalam durasi lama.
- [ ] Konfigurasi cron scheduler (`mappingshift:insert` dan email reminder SIP).
