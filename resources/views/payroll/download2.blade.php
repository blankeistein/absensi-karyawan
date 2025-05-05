<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Slip Gaji</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 20px;
    }

    .container {
      width: 900px;
      margin: 0 auto;
      background-color: #fff;
      padding: 20px;
    }

    .header {
      display: flex;
      justify-content: space-between;
      border-bottom: 6px solid #000;
      padding-bottom: 10px;
    }

    .header .company-info h2 {
      margin: 0;
      font-size: 20px;
    }

    .header .company-logo {
      text-align: right;
    }

    .header .company-logo p {
      margin-bottom: 4px;
      margin-top: 0;
      font-weight: bold;
    }

    .header .company-logo h2 {
      margin: 0;
      color: #f57c00;
      font-size: 20px;
      margin-bottom: 10px;
    }

    .title {
      text-align: left;
      margin: 20px 0;
    }

    .title h1 {
      margin: 0;
      font-size: 24px;
      font-weight: bold;
    }

    .title p {
      margin: 5px 0;
      font-size: 14px;
    }

    .employee-info {
      margin-bottom: 20px;
    }

    .employee-info table {
      width: 100%;
    }

    .employee-info table tr td:first-child {
      width: 200px;
    }

    .salary-info {
      border-top: 2px solid #000;
      border-bottom: 2px solid #000;
      margin: 20px 0;
    }

    .salary-info table {
      width: 100%;
      border-collapse: collapse;
    }

    .salary-info th {
      padding: 10px;
      background-color: #ffffff;
      color: #000;
      text-align: center;
    }

    .inner-table {
      width: 100%;
    }

    .inner-table tr td:first-child {
      width: 160px;
    }

    .salary-info td {
      vertical-align: top;
      padding: 10px;
    }

    .salary-info td table {
      width: 100%;
    }

    .salary-info td table td {
      padding: 5px 0;
    }

    .footer {
      margin-top: 20px;
    }

    .footer table {
      width: 100%;
      border-collapse: collapse;
    }

    .footer table td {
      padding: 5px 10px;
    }

    .footer table td:last-child {
      text-align: left;
    }

    strong {
      font-weight: bold;
    }
  </style>
</head>
@php
  if ($data->bulan == 1) {
      $bulan = 'Januari';
  } elseif ($data->bulan == 2) {
      $bulan = 'Februari';
  } elseif ($data->bulan == 3) {
      $bulan = 'Maret';
  } elseif ($data->bulan == 4) {
      $bulan = 'April';
  } elseif ($data->bulan == 5) {
      $bulan = 'Mei';
  } elseif ($data->bulan == 6) {
      $bulan = 'Juni';
  } elseif ($data->bulan == 7) {
      $bulan = 'Juli';
  } elseif ($data->bulan == 8) {
      $bulan = 'Agustus';
  } elseif ($data->bulan == 9) {
      $bulan = 'September';
  } elseif ($data->bulan == 10) {
      $bulan = 'Oktober';
  } elseif ($data->bulan == 11) {
      $bulan = 'November';
  } else {
      $bulan = 'Desember';
  }
@endphp

<body>
  <div class="container">
    <div>
      <div class="header">
        <div class="company-info">
          <h2>PT. BUMILAWU AMARTA SENTOSA</h2>
        </div>
        <div class="company-logo">
          <h2>DIGVISI</h2>
          <p>Jl. Raya Sarangan - Cemoro Sewu KM.5 Magetan - Jawa Timur</p>
          <p>Phone/WA: 0351 - 4488 443, 081233194008</p>
          <p>Email: mojosamiforestpark@gmail.com</p>
          <p>www.mojosemiforestpark.com</p>
        </div>
      </div>
      <div class="title">
        <h1>SLIP GAJI</h1>
        <p>{{ $bulan . ' ' . $data->tahun }}</p>
      </div>
    </div>

    <div class="employee-info">
      <table>
        <tr>
          <td><strong>Nomor Induk Karyawan</strong></td>
          <td>: {{ $data->User->nik ? $data->User->nik : '-' }}</td>
        </tr>
        <tr>
          <td><strong>Nama</strong></td>
          <td>: {{ Str::upper($data->User->name) }}</td>
        </tr>
        <tr>
          <td><strong>Bagian</strong></td>
          <td>: {{ $data->User->jabatan->nama_jabatan }}</td>
        </tr>
      </table>
    </div>

    <div class="salary-info">
      <table>
        <tr style="border-bottom: 2px solid #000">
          <th style="text-align: left">PENERIMAAN</th>
          <th style="text-align: left">POTONGAN</th>
        </tr>
        <tr>
          <td>
            <table class="inner-table">
              <tr>
                <td>Gaji Pokok</td>
                <td>:</td>
                <td>Rp. {{ number_format($data->gaji_pokok) }}</td>
              </tr>
              <tr>
                <td>Tunjangan</td>
                <td>:</td>
                <td>Rp. {{ number_format($data->total_kehadiran) }}</td>
              </tr>
              <tr>
                <td>Tunjangan Jabatan</td>
                <td>:</td>
                <td>Rp. {{ number_format($data->uang_tunjangan_jabatan) }}</td>
              </tr>
              <tr>
                <td>Uang Makan</td>
                <td>:</td>
                <td>Rp. {{ number_format($data->uang_transport) }}</td>
              </tr>
              <tr>
                <td>Lembur</td>
                <td>:</td>
                <td>Rp. {{ number_format($data->total_lembur) }}</td>
              </tr>
              <tr>
                <td>Bonus</td>
                <td>:</td>
                <td>Rp. {{ number_format($data->total_bonus) }}</td>
              </tr>
            </table>
          </td>
          <td>
            <table class="inner-table">
              <tr>
                <td>Bayar Pinjaman</td>
                <td>:</td>
                <td>Rp. {{ $data->bayar_pinjaman ? number_format($data->bayar_pinjaman) : '-' }}</td>
              </tr>
              <tr>
                <td>Potongan Kehadiran</td>
                <td></td>
                <td></td>
              </tr>
              <tr>
                <td>Alpha</td>
                <td>{{ $data->jumlah_alpha }}</td>
                <td>Rp. {{ number_format($data->total_alpha) }}</td>
              </tr>
              <tr>
                <td>Izin</td>
                <td>{{ $data->jumlah_izin }}</td>
                <td>Rp. {{ number_format($data->total_izin) }}</td>
              </tr>
              <tr>
                <td>Sakit</td>
                <td>{{ $data->jumlah_sakit }}</td>
                <td>Rp. {{ number_format($data->total_sakit) }}</td>
              </tr>
              <tr>
                <td>Terlambat</td>
                <td>{{ $data->jumlah_terlambat }}</td>
                <td>Rp. {{ number_format($data->total_terlambat) }}</td>
              </tr>
            </table>
          </td>
        </tr>
        <tr style="border-top: 2px solid #000">
          <td>
            <table class="inner-table">
              <tr>
                <td><strong>Sub Penerimaan</strong></td>
                <td>:</td>
                <td>Rp. {{ number_format($data->total_penjumlahan) }}</td>
              </tr>
            </table>
          </td>
          <td>
            <table class="inner-table">
              <tr>
                <td><strong>Total Potongan</strong></td>
                <td>:</td>
                <td>Rp. {{ number_format($data->total_pengurangan) }}</td>
              </tr>
            </table>
          </td>
        </tr>

        <tr style="border-top: 6px double #000; border-bottom: 6px double #000">
          <td>
            <table class="inner-table">
              <tr>
                <td><strong>Total Penerimaan</strong></td>
                <td>:</td>
                <td>Rp. {{ number_format($data->grand_total) }}</td>
              </tr>
            </table>
          </td>
        </tr>
        <tr>
          <td></td>
          <td>
            <table class="inner-table">
              <tr>
                <td><strong>A</strong> Rp 25.000</td>
                <td><strong>I</strong> Rp 10.000</td>
              </tr>
              <tr>
                <td><strong>S</strong> Rp 0</td>
                <td><strong>T</strong> Rp 5.000</td>
              </tr>
            </table>
          </td>
        </tr>
      </table>
    </div>

    <div class="footer">
      <table>
        <tr>
          <td></td>
          <td></td>
          <td><strong>Magetan</strong> :</td>
        </tr>
        <tr>
          <td><strong>Mengetahui</strong></td>
          <td style="text-align: center; width: 500px">
            <strong>Dibuat Oleh</strong>
          </td>
          <td><strong>Diterima Oleh</strong></td>
        </tr>
        <tr>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <td style="text-align: left">(Arif Mustofa)</td>
          <td style="text-align: center">(Nanang Sedayu)</td>
          <td>({{ Str::upper($data->User->name) }})</td>
        </tr>
        <tr>
          <td>Direktur Utama</td>
          <td></td>
          <td></td>
        </tr>
      </table>
    </div>
  </div>
</body>

</html>
