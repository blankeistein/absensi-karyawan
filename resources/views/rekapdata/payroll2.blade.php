@extends('templates.dashboard')
@section('isi')

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <form id="calculateForm" method="post" action="{{ url('/rekap-data/payroll/tambah') }}"
                enctype="multipart/form-data" class="p-4">
                @csrf
                <div class="form-row">
                    <div class="col mb-4">
                        <label for="pegawai">Pegawai</label>
                        <input type="text" class="form-control @error('pegawai') is-invalid @enderror" id="pegawai"
                            name="pegawai" value="{{ old('pegawai', $user->name) }}" readonly>
                        @error('pegawai')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                        <input type="hidden" name="user_id" value="{{ $user->id }}">
                        <input type="hidden" name="mulai" value="{{ request('mulai') }}">
                        <input type="hidden" name="akhir" value="{{ request('akhir') }}">
                    </div>
                    @php
                    $bulan = array(
                    [
                    "id" => "1",
                    "bulan" => "Januari"
                    ],
                    [
                    "id" => "2",
                    "bulan" => "Februari"
                    ],
                    [
                    "id" => "3",
                    "bulan" => "Maret"
                    ],
                    [
                    "id" => "4",
                    "bulan" => "April"
                    ],
                    [
                    "id" => "5",
                    "bulan" => "Mei"
                    ],
                    [
                    "id" => "6",
                    "bulan" => "Juni"
                    ],
                    [
                    "id" => "7",
                    "bulan" => "Juli"
                    ],
                    [
                    "id" => "8",
                    "bulan" => "Agustus"
                    ],
                    [
                    "id" => "9",
                    "bulan" => "September"
                    ],
                    [
                    "id" => "10",
                    "bulan" => "Oktober"
                    ],
                    [
                    "id" => "11",
                    "bulan" => "November"
                    ],
                    [
                    "id" => "12",
                    "bulan" => "Desember"
                    ]);
                    @endphp
                    <div class="col mb-4">
                        @php
                        $pecah_tanggal = explode("-", $tanggal_mulai);
                        $tahun_filter = $pecah_tanggal[0];
                        $bulan_filter = $pecah_tanggal[1];
                        @endphp
                        <label for="bulan">Bulan</label>
                        <select name="bulan" id="bulan"
                            class="form-control @error('bulan') is-invalid @enderror selectpicker"
                            data-live-search="true">
                            <option value="">Pilih Bulan</option>
                            @foreach ($bulan as $bu)
                            @if(old('bulan', $bulan_filter) == $bu['id'])
                            <option value="{{ $bu['id'] }}" selected>{{ $bu['bulan'] }}</option>
                            @else
                            <option value="{{ $bu['id'] }}">{{ $bu['bulan'] }}</option>
                            @endif
                            @endforeach
                        </select>
                        @error('bulan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    @php
                    $last = date('Y')-10;
                    $now = date('Y');
                    @endphp
                    <div class="col mb-4">
                        <label for="tahun">Tahun</label>
                        <select name="tahun" id="tahun"
                            class="form-control @error('tahun') is-invalid @enderror selectpicker"
                            data-live-search="true">
                            <option value="">Pilih Tahun</option>
                            @for ($i = $now; $i >= $last; $i--)
                            @if(old('tahun', $tahun_filter) == $i)
                            <option value="{{ $i }}" selected>{{ $i }}</option>
                            @else
                            <option value="{{ $i }}">{{ $i }}</option>
                            @endif
                            @endfor
                        </select>
                        @error('tahun')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="col mb-4">
                        @php
                        $jumlah_hadir = $user->MappingShift->whereBetween('tanggal', [$tanggal_mulai,
                        $tanggal_akhir])->where('status_absen', '=', 'Masuk')->count();
                        $jumlah_izin_telat = $user->MappingShift->whereBetween('tanggal', [$tanggal_mulai,
                        $tanggal_akhir])->where('status_absen', 'Izin Terlambat')->count();
                        $jumlah_izin_pulang_cepat = $user->MappingShift->whereBetween('tanggal', [$tanggal_mulai,
                        $tanggal_akhir])->where('status_absen', 'Izin Pulang Cepat')->count();
                        $libur = $user->MappingShift->whereBetween('tanggal', [$tanggal_mulai,
                        $tanggal_akhir])->where('status_absen', 'Libur')->count();
                        $timestamp_mulai = strtotime($tanggal_mulai);
                        $timestamp_akhir = strtotime($tanggal_akhir);
                        $selisih_timestamp = $timestamp_akhir - $timestamp_mulai;
                        $jumlah_hari = (floor($selisih_timestamp / (60 * 60 * 24)))+1;
                        $persentase_kehadiran = (($jumlah_hadir + $jumlah_izin_telat + $jumlah_izin_pulang_cepat +
                        $libur) / $jumlah_hari) * 100;
                        @endphp
                        <label for="persentase_kehadiran">Persentase Kehadiran</label>
                        <input type="text" class="form-control @error('persentase_kehadiran') is-invalid @enderror"
                            id="persentase_kehadiran" name="persentase_kehadiran"
                            value="{{ old('persentase_kehadiran', round($persentase_kehadiran, 2)) }} %" readonly>
                        @error('persentase_kehadiran')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="col mb-4">
                        <label for="jabatan">Jabatan</label>
                        <input type="text" class="form-control @error('jabatan') is-invalid @enderror" id="jabatan"
                            name="jabatan" value="{{ old('jabatan', $user->Jabatan->nama_jabatan) }}" readonly>
                        @error('jabatan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="col mb-4">
                        <label for="no_gaji">Nomor Gaji</label>
                        <input type="text" class="form-control @error('no_gaji') is-invalid @enderror" id="no_gaji"
                            name="no_gaji" value="{{ old('no_gaji', $no_gaji) }}" readonly>
                        @error('no_gaji')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
                <h4 class="text-primary mb-4">Gaji</h4>
                <div class="form-row">
                    <div class="col mb-4">
                        <div class="card p-4">
                            <label for="gaji_pokok">Gaji Pokok</label>
                            <input type="text" class="form-control money @error('gaji_pokok') is-invalid @enderror"
                                id="gaji_pokok" name="gaji_pokok" value="{{ old('gaji_pokok', $user->gaji_pokok) }}">
                            @error('gaji_pokok')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                    <div class="col mb-4">
                        <div class="card p-4">
                            <label for="uang_transport">Uang Makan</label>
                            <input type="text" class="form-control money @error('uang_transport') is-invalid @enderror"
                                id="uang_transport" name="uang_transport"
                                value="{{ old('uang_transport', $user->makan_transport) }}">
                            @error('uang_transport')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>

                    <div class="col mb-4">
                        @php
                        if ($persentase_kehadiran == 100) {
                        $jumlah_kehadiran = 1;
                        } else {
                        $jumlah_kehadiran = 0;
                        }
                        @endphp
                        <div class="card p-4">
                            <label for="jumlah_kehadiran">Tunjangan</label>
                            <div class="input-group mb-3">
                                <input type="number"
                                    class="form-control @error('jumlah_kehadiran') is-invalid @enderror"
                                    name="jumlah_kehadiran" value="{{ old('jumlah_kehadiran', 1) }}"
                                    id="jumlah_kehadiran" style="background-color: #a6ffb1">
                                <div class="input-group-text">
                                    <span>/ Kali</span>
                                </div>
                                @error('jumlah_kehadiran')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="input-group mb-3">
                                <input type="text"
                                    class="form-control money @error('uang_kehadiran') is-invalid @enderror"
                                    id="uang_kehadiran" name="uang_kehadiran"
                                    value="{{ old('uang_kehadiran', $user->tunjangan) }}">
                                <div class="input-group-text">
                                    <span>Uang Tunjangan</span>
                                </div>
                                @error('uang_kehadiran')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="input-group mb-3">
                                <div class="input-group-text">
                                    <span>Total : </span>
                                </div>
                                <input type="text"
                                    class="form-control money @error('total_kehadiran') is-invalid @enderror"
                                    id="total_kehadiran" name="total_kehadiran" readonly
                                    value="{{ old('total_kehadiran', 0) }}">
                                @error('total_kehadiran')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col mb-4">
                        <div class="card p-4">
                            <label for="uang_tunjangan_jabatan">Tunjangan Jabatan</label>
                            <input type="text"
                                class="form-control money @error('uang_tunjangan_jabatan') is-invalid @enderror"
                                id="uang_tunjangan_jabatan" name="uang_tunjangan_jabatan"
                                value="{{ old('uang_tunjangan_jabatan', $user->tunjangan_jabatan) }}">
                            @error('uang_tunjangan_jabatan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                    <div class="col mb-4">
                        <div class="card p-4">
                            <label for="jumlah_bonus">Bonus</label>
                            <div class="input-group mb-3">
                                <input type="number" class="form-control @error('jumlah_bonus') is-invalid @enderror"
                                    name="jumlah_bonus" value="{{ old('jumlah_bonus', 1) }}" id="jumlah_bonus"
                                    style="background-color: #a6ffb1">
                                <div class="input-group-text">
                                    <span> Kali</span>
                                </div>
                                @error('jumlah_bonus')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control money @error('uang_bonus') is-invalid @enderror"
                                    id="uang_bonus" name="uang_bonus" value="{{ old('uang_bonus', $user->bonus) }}">
                                <div class="input-group-text">
                                    <span>Uang Bonus</span>
                                </div>
                                @error('uang_bonus')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="input-group mb-3">
                                <div class="input-group-text">
                                    <span>Total Bonus : </span>
                                </div>
                                <input type="text" class="form-control money @error('total_bonus') is-invalid @enderror"
                                    id="total_bonus" name="total_bonus" readonly value="{{ old('total_bonus', 0) }}">
                                @error('total_bonus')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col mb-4">
                        <div class="card p-4">
                            @php
                            $total_lembur = $user->Lembur->where('status', 'Approved')->whereBetween('tanggal',
                            [$tanggal_mulai, $tanggal_akhir])->count();
                            // $total_lembur = $user->Lembur->where('status', 'Approved')->whereBetween('tanggal',
                            // [$tanggal_mulai, $tanggal_akhir])->sum('total_lembur');
                            // $jam = floor($total_lembur / (60 * 60));
                            @endphp
                            <label for="jumlah_lembur">Lembur</label>
                            <div class="input-group mb-3">
                                <input type="number" class="form-control @error('jumlah_lembur') is-invalid @enderror"
                                    name="jumlah_lembur" value="{{ old('jumlah_lembur', $total_lembur) }}"
                                    id="jumlah_lembur" style="background-color: #a6ffb1">
                                <div class="input-group-text">
                                    <span> Kali</span>
                                </div>
                                @error('jumlah_lembur')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control money @error('uang_lembur') is-invalid @enderror"
                                    id="uang_lembur" name="uang_lembur" value="{{ old('uang_lembur', $user->lembur) }}">
                                <div class="input-group-text">
                                    <span>Uang Lembur</span>
                                </div>
                                @error('uang_lembur')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="input-group mb-3">
                                <div class="input-group-text">
                                    <span>Total Lembur</span>
                                </div>
                                <input type="text"
                                    class="form-control money @error('total_lembur') is-invalid @enderror"
                                    id="total_lembur" name="total_lembur" readonly
                                    value="{{ old('total_lembur', $total_lembur * $user->lembur) }}">
                                @error('total_lembur')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col mb-4">
                        <div class="card p-4">
                            <div class="mb-2">
                                <label for="uang_tambahan">Gaji Tambahan</label>
                                <input type="text"
                                    class="form-control money @error('uang_tambahan') is-invalid @enderror"
                                    id="uang_tambahan" name="uang_tambahan" value="{{ old('uang_tambahan', 0) }}">
                                @error('uang_tambahan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label for="keterangan_uang_tambahan">Keterangan</label>
                                <textarea class="form-control @error('keterangan_uang_tambahan') is-invalid @enderror"
                                    id="keterangan_uang_tambahan" name="keterangan_uang_tambahan"
                                    value="{{ old('keterangan_uang_tambahan', '') }}"></textarea>
                                @error('keterangan_uang_tambahan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <h4 class="text-danger mb-4">Potongan</h4>
                    {{-- Izin Sakit --}}
                    <div class="col mb-4">
                        <div class="card p-4">
                            @php
                            $jumlah_sakit = $user->Cuti->whereBetween('tanggal', [$tanggal_mulai,
                            $tanggal_akhir])->where('nama_cuti', 'Izin Sakit')->where('status_cuti',
                            'Diterima')->count();
                            @endphp
                            <label for="jumlah_sakit">Izin Sakit</label>
                            <div class="input-group mb-3">
                                <input type="number" class="form-control @error('jumlah_sakit') is-invalid @enderror"
                                    name="jumlah_sakit" value="{{ old('jumlah_sakit', $jumlah_sakit) }}"
                                    id="jumlah_sakit" style="background-color: #ff9797">
                                <div class="input-group-text">
                                    <span>/ Kali</span>
                                </div>
                                @error('jumlah_sakit')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control money @error('uang_sakit') is-invalid @enderror"
                                    id="uang_sakit" name="uang_sakit" value="{{ old('uang_sakit', $user->sakit) }}">
                                <div class="input-group-text">
                                    <span>Potongan Izin Sakit</span>
                                </div>
                                @error('uang_sakit')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="input-group mb-3">
                                <div class="input-group-text">
                                    <span>Total</span>
                                </div>
                                <input type="text" class="form-control money @error('total_sakit') is-invalid @enderror"
                                    id="total_sakit" name="total_sakit"
                                    value="{{ old('total_sakit', $jumlah_sakit * $user->sakit) }}" readonly>
                                @error('total_sakit')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            {{-- <input type="hidden" name="total_sakit" id="total_sakit"
                                value="{{ old('total_sakit') }}"> --}}
                        </div>
                    </div>

                    {{-- Izin Tidak Masuk --}}
                    <div class="col mb-4">
                        <div class="card p-4">
                            @php
                            $jumlah_izin = $user->Cuti->whereBetween('tanggal', [$tanggal_mulai,
                            $tanggal_akhir])->where('nama_cuti', 'Izin Tidak Masuk')->where('status_cuti',
                            'Diterima')->count();
                            @endphp
                            <label for="jumlah_izin">Izin Tidak Masuk</label>
                            <div class="input-group mb-3">
                                <input type="number" class="form-control @error('jumlah_izin') is-invalid @enderror"
                                    name="jumlah_izin" value="{{ old('jumlah_izin', $jumlah_izin) }}" id="jumlah_izin"
                                    style="background-color: #ff9797">
                                <div class="input-group-text">
                                    <span>/ Kali</span>
                                </div>
                                @error('jumlah_izin')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control money @error('uang_izin') is-invalid @enderror"
                                    id="uang_izin" name="uang_izin" value="{{ old('uang_izin', $user->izin) }}">
                                <div class="input-group-text">
                                    <span>Potongan Izin</span>
                                </div>
                                @error('uang_izin')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="input-group mb-3">
                                <div class="input-group-text">
                                    <span>Total : </span>
                                </div>
                                <input type="text" class="form-control money @error('total_izin') is-invalid @enderror"
                                    id="total_izin" name="total_izin"
                                    value="{{ old('total_izin', $jumlah_izin * $user->izin) }}" readonly>
                                @error('total_izin')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            {{-- <input type="hidden" name="total_izin" id="total_izin" value="{{ old('total_izin') }}">
                            --}}
                        </div>
                    </div>

                    {{-- Terlambat --}}
                    <div class="col mb-4">
                        <div class="card p-4">
                            @php
                            $jumlah_terlambat = $user->MappingShift->whereBetween('tanggal', [$tanggal_mulai,
                            $tanggal_akhir])->where('telat', '>', 0)->count();
                            @endphp

                            <label for="jumlah_terlambat">Terlambat</label>
                            <div class="input-group mb-3">
                                <input type="number"
                                    class="form-control @error('jumlah_terlambat') is-invalid @enderror"
                                    name="jumlah_terlambat" value="{{ old('jumlah_terlambat', $jumlah_terlambat) }}"
                                    id="jumlah_terlambat" style="background-color: #ff9797">
                                <div class="input-group-text">
                                    <span>/ Kali</span>
                                </div>
                                @error('jumlah_terlambat')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="input-group mb-3">
                                <input type="text"
                                    class="form-control money @error('uang_terlambat') is-invalid @enderror"
                                    id="uang_terlambat" name="uang_terlambat"
                                    value="{{ old('uang_terlambat', $user->terlambat) }}">
                                <div class="input-group-text">
                                    <span>Potongan Terlambat</span>
                                </div>
                                @error('uang_terlambat')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="input-group mb-3">
                                <div class="input-group-text">
                                    <span>Total</span>
                                </div>
                                <input type="text"
                                    class="form-control money @error('total_terlambat') is-invalid @enderror"
                                    id="total_terlambat" name="total_terlambat"
                                    value="{{ old('total_terlambat', $jumlah_terlambat * $user->terlambat) }}" readonly>
                                @error('total_terlambat')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            {{-- <input type="hidden" name="total_terlambat" id="total_terlambat"
                                value="{{ old('total_terlambat') }}"> --}}
                        </div>
                    </div>

                    {{-- Alpha --}}
                    <div class="col mb-4">
                        <div class="card p-4">
                            @php
                            $jumlah_cuti = $user->Cuti->whereBetween('tanggal', [$tanggal_mulai,
                            $tanggal_akhir])->where('nama_cuti', 'Cuti')->where('status_cuti',
                            'Diterima')->count();

                            $mulai = new \DateTime($tanggal_mulai);
                            $akhir = new \DateTime($tanggal_akhir);
                            $interval = $mulai->diff($akhir);
                            $jumlah_alpha = $interval->days + 1 - $jumlah_hadir - $jumlah_cuti - $jumlah_izin - $libur;

                            // $jumlah_alpha = $user->MappingShift->whereBetween('tanggal', [$tanggal_mulai,
                            // $tanggal_akhir])->whereIn('status_absen', ['Tidak Masuk', NULL])->count();
                            @endphp
                            <label for="jumlah_alpha">Alpha</label>
                            <div class="input-group mb-3">
                                <input type="number" class="form-control @error('jumlah_alpha') is-invalid @enderror"
                                    name="jumlah_alpha" value="{{ old('jumlah_alpha', $jumlah_alpha) }}"
                                    id="jumlah_alpha" style="background-color: #ff9797">
                                <div class="input-group-text">
                                    <span>/ Kali</span>
                                </div>
                                @error('jumlah_alpha')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control money @error('uang_alpha') is-invalid @enderror"
                                    id="uang_alpha" name="uang_alpha" value="{{ old('uang_alpha', $user->alpha) }}">
                                <div class="input-group-text">
                                    <span>Potongan Alpha</span>
                                </div>
                                @error('uang_alpha')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="input-group mb-3">
                                <div class="input-group-text">
                                    <span>Total</span>
                                </div>
                                <input type="text" class="form-control money @error('total_alpha') is-invalid @enderror"
                                    id="total_alpha" name="total_alpha"
                                    value="{{ old('total_alpha', $jumlah_alpha * $user->alpha) }}" readonly>
                                @error('total_alpha')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            {{-- <input type="hidden" name="total_alpha" id="total_alpha"
                                value="{{ old('total_alpha') }}"> --}}
                        </div>
                    </div>

                    {{-- Pinjaman --}}
                    <div class="col mb-4">
                        <div class="card p-4">
                            <label for="pinjaman">Pinjaman</label>
                            <div class="input-group mb-3">
                                <div class="input-group-text">
                                    <span>Total Pinjaman : </span>
                                </div>
                                <input type="text" class="form-control money @error('pinjaman') is-invalid @enderror"
                                    name="pinjaman" value="{{ old('pinjaman', $user->pinjaman) }}" id="pinjaman"
                                    readonly>
                                @error('pinjaman')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="input-group mb-3">
                                <div class="input-group-text">
                                    <span>Bayar Pinjaman : </span>
                                </div>
                                <input type="text"
                                    class="form-control money @error('bayar_pinjaman') is-invalid @enderror"
                                    id="bayar_pinjaman" name="bayar_pinjaman"
                                    value="{{ old('bayar_pinjaman', intval($user->pinjaman/2)) }}">
                                @error('bayar_pinjaman')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col mb-4">
                        <div class="card p-4">
                            <div class="mb-2">
                                <label for="potongan_tambahan">Potongan Tambahan</label>
                                <input type="text"
                                    class="form-control money @error('potongan_tambahan') is-invalid @enderror"
                                    id="potongan_tambahan" name="potongan_tambahan"
                                    value="{{ old('potongan_tambahan', 0) }}">
                                @error('potongan_tambahan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label for="keterangan_potongan_tambahan">Keterangan</label>
                                <textarea
                                    class="form-control @error('keterangan_potongan_tambahan') is-invalid @enderror"
                                    id="keterangan_potongan_tambahan" name="keterangan_potongan_tambahan"
                                    value="{{ old('keterangan_potongan_tambahan', '') }}"></textarea>
                                @error('keterangan_potongan_tambahan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col mb-4">
                        <div class="card p-4">
                            <h4>Ringkasan</h4>
                            <table>
                                <tbody>
                                    <tr>
                                        <td>
                                            <h5>Pendapatan</h5>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="ps-3">Gaji Pokok</td>
                                        <td id="summary-gaji-pokok">Rp. -</td>
                                    </tr>
                                    <tr style="background: #ebebeb">
                                        <td class="ps-3">Uang Makan</td>
                                        <td id="summary-uang-makan">Rp. -</td>
                                    </tr>
                                    <tr>
                                        <td class="ps-3">Tunjangan</td>
                                        <td id="summary-tunjangan">Rp. -</td>
                                    </tr>
                                    <tr style="background: #ebebeb">
                                        <td class="ps-3">Tunjangan Jabatan</td>
                                        <td id="summary-tunjangan-jabatan">Rp. -</td>
                                    </tr>
                                    <tr>
                                        <td class="ps-3">Bonus</td>
                                        <td id="summary-bonus">Rp. -</td>
                                    </tr>
                                    <tr style="background: #ebebeb">
                                        <td class="ps-3">Lembur</td>
                                        <td id="summary-lembur">Rp. -</td>
                                    </tr>
                                    <tr>
                                        <td class="ps-3">Tambahan</td>
                                        <td id="summary-gaji-tambahan">Rp. -</td>
                                    </tr>

                                    <tr style="border-top: 1px solid #eee">
                                        <td>
                                            <h5>Total</h5>
                                        </td>
                                        <td id="summary-total-pendapatan">Rp. -</td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <h5>Potongan</h5>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="ps-3">Izin Sakit</td>
                                        <td id="summary-izin-sakit">Rp. -</td>
                                    </tr>
                                    <tr style="background: #ebebeb">
                                        <td class="ps-3">Izin Tidak Masuk</td>
                                        <td id="summary-izin-masuk">Rp. -</td>
                                    </tr>
                                    <tr>
                                        <td class="ps-3">Terlambat</td>
                                        <td id="summary-terlambat">Rp. -</td>
                                    </tr>
                                    <tr style="background: #ebebeb">
                                        <td class="ps-3">Alpha</td>
                                        <td id="summary-alpha">Rp. -</td>
                                    </tr>
                                    <tr>
                                        <td class="ps-3">Pinjaman</td>
                                        <td id="summary-pinjaman">Rp. -</td>
                                    </tr>
                                    <tr style="background: #ebebeb">
                                        <td class="ps-3">Potongan Tambahan</td>
                                        <td id="summary-potongan-tambahan">Rp. -</td>
                                    </tr>

                                    <tr style="border-top: 1px solid #eee">
                                        <td>
                                            <h5>Total Potongan</h5>
                                        </td>
                                        <td id="summary-total-potongan">Rp. -</td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr style="border-top: 1px solid #eee">
                                        <td>
                                            <h4>Total Keseluruhan</h4>
                                        </td>
                                        <td id="summary-grand-total">Rp. -</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <input type="hidden" id="total_pengurangan" name="total_pengurangan"
                    value="{{ old('total_pengurangan') }}" readonly>
                <input type="hidden" id="total_penjumlahan" name="total_penjumlahan"
                    value="{{ old('total_penjumlahan') }}" readonly>
                <input type="hidden" id="grand_total" name="grand_total" value="{{ old('grand_total') }}" readonly>

                <div class="form-row">
                    <div class="col mb-4">
                        {{-- <button class="btn form-control btn-secondary mt-3 mb-3" id="proses">Proses</button> --}}
                        <button type="submit" class="btn form-control btn-primary mt-3 mb-3" id="submit">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@push('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.15/jquery.mask.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    function replaceCurrency(n) {
        if (n) {
            return n.replace(/\,/g, '');
        }
    }
</script>
<script>
    $(document).ready(function() {
        $('.money').mask('000,000,000,000,000', {
            reverse: true
        });

        const gajiPokok = $('#gaji_pokok');
        gajiPokok.on("change", calculate);
        const uangMakan = $('#uang_transport');
        uangMakan.on("change", calculate);
        
        const jumlahTunjangan = $('#jumlah_kehadiran');
        const uangTunjangan = $('#uang_kehadiran');
        const totalTunjangan = $('#total_kehadiran');

        const totalTunjanganJabatan = $('#uang_tunjangan_jabatan');
        totalTunjanganJabatan.on("change", calculate);

        const jumlahBonus = $('#jumlah_bonus');
        const uangBonus = $('#uang_bonus');
        const totalBonus = $('#total_bonus');

        const jumlahLembur = $('#jumlah_lembur');
        const uangLembur = $('#uang_lembur');
        const totalLembur = $('#total_lembur');

        const gajiTambahan = $('#uang_tambahan');
        gajiTambahan.on("change", calculate);

        const totalPendapatan = $('#total_penjumlahan')

        function calculateTotalTunjangan() {
            const total = parseFloat(jumlahTunjangan.val()) * parseFloat(replaceCurrency(uangTunjangan.val()))
            totalTunjangan.mask('000,000,000,000,000', {
                reverse: true
            });
            totalTunjangan.val(accounting.formatMoney(total, '', 0, ",", "."))
        }
        jumlahTunjangan.on("change", calculate)
        uangTunjangan.on("change", calculate)

        function calculateTotalBonus() {
            const total = parseFloat(jumlahBonus.val()) * parseFloat(replaceCurrency(uangBonus.val()))
            totalBonus.mask('000,000,000,000,000', {
                reverse: true
            });
            totalBonus.val(accounting.formatMoney(total, '', 0, ",", "."))
        }
        jumlahBonus.on("change", calculate)
        uangBonus.on("change", calculate)

        function calculateTotalLembur() {
            const total = parseFloat(jumlahLembur.val()) * parseFloat(replaceCurrency(uangLembur.val()))
            totalLembur.mask('000,000,000,000,000', {
                reverse: true
            });
            totalLembur.val(accounting.formatMoney(total, '', 0, ",", "."))
        }
        
        jumlahLembur.on("change", calculate)
        uangLembur.on("change", calculate)

        const jumlahAlpha = $('#jumlah_alpha');
        const uangAlpha = $('#uang_alpha');
        const totalAlpha = $('#total_alpha');
        function calculateTotalAlpha() {
            const total = parseFloat(jumlahAlpha.val()) * parseFloat(replaceCurrency(uangAlpha.val()))
            totalAlpha.mask('000,000,000,000,000', {
                reverse: true
            });
            totalAlpha.val(accounting.formatMoney(total, '', 0, ",", "."))
        }
        jumlahAlpha.on("change", calculate)
        uangAlpha.on("change", calculate)

        const jumlahSakit = $('#jumlah_sakit');
        const uangSakit = $('#uang_sakit');
        const totalSakit = $('#total_sakit');
        function calculateTotalIzinSakit() {
            const total = parseFloat(jumlahSakit.val()) * parseFloat(replaceCurrency(uangSakit.val()))
            totalSakit.mask('000,000,000,000,000', {
                reverse: true
            });
            totalSakit.val(accounting.formatMoney(total, '', 0, ",", "."))
        }
        jumlahSakit.on("change", calculate)
        uangSakit.on("change", calculate)

        const jumlahIzin = $('#jumlah_izin');
        const uangIzin = $('#uang_izin');
        const totalIzin = $('#total_izin');
        function calculateTotalIzinTidakMasuk() {
            const total = parseFloat(jumlahIzin.val()) * parseFloat(replaceCurrency(uangIzin.val()))
            totalIzin.mask('000,000,000,000,000', {
                reverse: true
            });
            totalIzin.val(accounting.formatMoney(total, '', 0, ",", "."))
        }
        jumlahIzin.on("change", calculate)
        uangIzin.on("change", calculate)

        const jumlahTerlambat = $('#jumlah_terlambat');
        const uangTerlambat = $('#uang_terlambat');
        const totalTerlambat = $('#total_terlambat');
        function calculateTotalTerlambat() {
            const total = parseFloat(jumlahTerlambat.val()) * parseFloat(replaceCurrency(uangTerlambat.val()))
            totalTerlambat.mask('000,000,000,000,000', {
                reverse: true
            });
            totalTerlambat.val(accounting.formatMoney(total, '', 0, ",", "."))
        }
        jumlahTerlambat.on("change", calculate);
        uangTerlambat.on("change", calculate);

        const bayarPinjaman = $('#bayar_pinjaman');
        bayarPinjaman.on("change", calculate);

        const potonganTambahan = $('#potongan_tambahan');
        potonganTambahan.on("change", calculate);

        const totalPotongan = $('#total_pengurangan');

        const grandTotal = $('#grand_total');

        function calculate() {
            calculateTotalTunjangan()
            calculateTotalBonus()
            calculateTotalLembur()
            
            calculateTotalAlpha()
            calculateTotalIzinSakit()
            calculateTotalIzinTidakMasuk()
            calculateTotalTerlambat()

            $('#summary-gaji-pokok').text(`Rp ${gajiPokok.val()}`)
            $('#summary-uang-makan').text(`Rp ${uangMakan.val()}`)
            $('#summary-tunjangan').text(`Rp ${totalTunjangan.val()}`)
            $('#summary-tunjangan-jabatan').text(`Rp ${totalTunjanganJabatan.val()}`)
            $('#summary-bonus').text(`Rp ${totalBonus.val()}`)
            $('#summary-lembur').text(`Rp ${totalLembur.val()}`)
            $('#summary-gaji-tambahan').text(`Rp ${gajiTambahan.val()}`)

            let gaji_pokok = gajiPokok.val() ? parseFloat(replaceCurrency(gajiPokok.val())) : 0,
                uang_makan = uangMakan.val() ? parseFloat(replaceCurrency(uangMakan.val())) : 0,
                total_tunjangan = totalTunjangan.val() ? parseFloat(replaceCurrency(totalTunjangan.val())) : 0,
                total_tunjangan_jabatan = totalTunjanganJabatan.val() ? parseFloat(replaceCurrency(totalTunjanganJabatan.val())) : 0,
                total_bonus = totalBonus.val() ? parseFloat(replaceCurrency(totalBonus.val())) : 0,
                total_lembur = totalLembur.val() ? parseFloat(replaceCurrency(totalLembur.val())) : 0,
                gaji_tambahan = gajiTambahan.val() ? parseFloat(replaceCurrency(gajiTambahan.val())) : 0,
                total_pendapatan = gaji_pokok + uang_makan + total_tunjangan + total_tunjangan_jabatan + total_bonus + total_lembur + gaji_tambahan;
            
            totalPendapatan.val(accounting.formatMoney(total_pendapatan, '', 0, ",", "."))
            $('#summary-total-pendapatan').text(`Rp ${accounting.formatMoney(total_pendapatan, '', 0, ",", ".")}`);

            $('#summary-izin-sakit').text(`Rp ${totalSakit.val()}`)
            $('#summary-izin-masuk').text(`Rp ${totalIzin.val()}`)
            $('#summary-terlambat').text(`Rp ${totalTerlambat.val()}`)
            $('#summary-alpha').text(`Rp ${totalAlpha.val()}`)
            $('#summary-pinjaman').text(`Rp ${bayarPinjaman.val()}`)
            $('#summary-potongan-tambahan').text(`Rp ${potonganTambahan.val()}`)

            let total_sakit = totalSakit.val() ? parseFloat(replaceCurrency(totalSakit.val())) : 0,
                total_izin = totalIzin.val() ? parseFloat(replaceCurrency(totalIzin.val())) : 0,
                total_terlambat = totalTerlambat.val() ? parseFloat(replaceCurrency(totalTerlambat.val())) : 0,
                total_alpha = totalAlpha.val() ? parseFloat(replaceCurrency(totalAlpha.val())) : 0,
                bayar_pinjaman = bayarPinjaman.val() ? parseFloat(replaceCurrency(bayarPinjaman.val())) : 0,
                potongan_tambahan = potonganTambahan.val() ? parseFloat(replaceCurrency(potonganTambahan.val())) : 0,
                total_potongan = total_sakit + total_izin + total_terlambat + total_alpha + bayar_pinjaman + potongan_tambahan;
            
            totalPotongan.val(accounting.formatMoney(total_potongan, '', 0, ",", "."))
            $('#summary-total-potongan').text(`Rp ${accounting.formatMoney(total_potongan, '', 0, ",", ".")}`);

            const totalAkhir = total_pendapatan - total_potongan
            grandTotal.val(accounting.formatMoney(totalAkhir, '', 0, ",", "."))
            $('#summary-grand-total').text(`Rp ${accounting.formatMoney(totalAkhir, '', 0, ",", ".")}`);

        }
        
        calculate();

        $("#submit").click(function(e) {
            // e.preventDefault();
    
            Swal.fire({
                title: "Konfirmasi",
                text: "Apakah anda sudah yakin data yang dimasukkan sudah benar?",
                icon: "question",
                confirmButtonText: "Konfirmasi",
                showCancelButton: true,
                cancelButtonText: "Batal"
            })
            .then((result) => {
                console.log(result)
                if (result.isConfirmed) {
                    e.target.click()
                }
            })

            Swal
        });

    });
</script>
@endpush
@endsection