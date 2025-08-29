@extends('templates.dashboard')
@section('isi')
  <div class="row">
    <div class="col-md-12 m project-list">
      <div class="card">
        <div class="row">
          <div class="col-md-6 p-0 d-flex mt-2">
            <h4>{{ $title }}</h4>
          </div>
          <div class="col-md-6 p-0">
            <a href="{{ url('/rekap-data') }}" class="btn btn-danger btn-sm ms-2">Kembali</a>
            <a href="{{ url('/rekap-data/export') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}"
              class="btn btn-success btn-sm ms-2">Export</a>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <form action="{{ url('/rekap-data/get-data') }}">
            <div class="row">
              <div class="col-3">
                <input type="datetime" class="form-control" name="mulai" placeholder="Tanggal Mulai" id="mulai"
                  value="{{ request('mulai') }}">
              </div>
              <div class="col-3">
                <input type="datetime" class="form-control" name="akhir" placeholder="Tanggal Akhir" id="akhir"
                  value="{{ request('akhir') }}">
              </div>
              <div class="col-3">
                <button type="submit" id="search" class="border-0 mt-3" style="background-color: transparent;"><i
                    class="fas fa-search"></i></button>
              </div>
            </div>
          </form>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table id="mytable">
              <thead>
                <tr>
                  <th></th>
                  <th></th>
                  <th colspan="10" style="text-align: center">Total</th>
                  <th></th>
                  <th></th>
                </tr>
                <tr>
                  <th>No</th>
                  <th>Nama Pegawai</th>
                  <th>Cuti</th>
                  {{-- <th>Izin Tidak Masuk</th> --}}
                  <th>Izin Sakit</th>
                  <th>Hadir</th>
                  <th>Alfa</th>
                  <th>Libur</th>
                  <th>Terlambat</th>
                  <th>Pulang Cepat</th>
                  <th>Lembur</th>
                  <th>Persentase Kehadiran</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($rekap as $user)
                  <tr>
                    <td>
                      {{ $loop->iteration }}
                    </td>
                    <td>
                      {{ ucwords(strtolower($user->name)) }}
                    </td>
                    <td>
                      {{ $user->cuti }} x
                    </td>
                    {{-- <td>
                      {{ $user->izin_tidak_masuk }} x
                    </td> --}}
                    <td>
                      {{ $user->izin_sakit }} x
                    </td>
                    <td>
                      {{ $user->masuk }} x
                    </td>
                    <td>
                      {{ $user->alfa }}
                    </td>
                    <td>
                      {{ $user->libur }} x
                    </td>
                    <td>
                      @php
                        $jam = floor($user->telat->jumlah / (60 * 60));
                        $menit = $user->telat->jumlah - $jam * (60 * 60);
                        $menit = floor($menit / 60);
                      @endphp

                      @if ($user->telat->total <= 0)
                        <span class="badge badge-success">Tidak Pernah Terlambat</span>
                      @else
                        <span class="badge badge-info">{{ $jam . ' Jam ' . $menit . ' Menit' }}</span>
                        <br>
                        <span class="badge badge-danger">{{ $user->telat->total }} x</span>
                      @endif
                    </td>
                    <td>
                      @php
                        $jam_cepat = floor($user->pulang_cepat->jumlah / (60 * 60));
                        $menit_cepat = $user->pulang_cepat->jumlah - $jam_cepat * (60 * 60);
                        $menit_cepat = floor($menit_cepat / 60);
                      @endphp

                      @if ($user->pulang_cepat->total <= 0)
                        <span class="badge badge-success">Tidak Pernah Pulang Cepat</span>
                      @else
                        <span class="badge badge-info">{{ $jam_cepat . ' Jam ' . $menit_cepat . ' Menit' }}</span>
                        <br>
                        <span class="badge badge-danger">{{ $user->pulang_cepat->total }} x</span>
                      @endif
                    </td>
                    <td>
                      <span class="badge badge-success">{{ $user->lembur }}</span>
                    </td>
                    <td>
                      {{ $user->presentase }} %
                    </td>
                    <td>
                      @php
                        $pecah_tanggal = explode('-', $tanggal_mulai);
                        $tahun_filter = $pecah_tanggal[0];
                        $bulan_filter = $pecah_tanggal[1];
                        $payroll = \App\Models\Payroll::where('user_id', $user->id)
                            ->where('bulan', $bulan_filter)
                            ->where('tahun', $tahun_filter)
                            ->first();
                      @endphp
                      <ul class="action">
                        @if ($payroll)
                          <li class="me-2">
                            <span class="badge badge-success">Terinput</span>
                          </li>
                        @else
                          <li class="me-2">
                            <a href="{{ url('/rekap-data/payroll/' . $user->id) }}{{ $_GET ? '?' . $_SERVER['QUERY_STRING'] : '' }}"
                              title="Input Gaji"><i style="color: orangered" class="fa fa-money"></i></a>
                          </li>
                        @endif
                        <li>
                          <a href="{{ url('/data-absen/export?user_id=' . $user->id) }}{{ $_GET ? '&' . $_SERVER['QUERY_STRING'] : '' }}"
                            title="Download Absen"><i style="color: blue" class="fa fa-print"></i></a>
                        </li>
                      </ul>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
