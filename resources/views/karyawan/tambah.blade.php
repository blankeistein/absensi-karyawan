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
                    <a href="{{ url('/pegawai') }}" class="btn btn-danger btn-sm ms-2">Kembali</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-12">
        <div class="card">
            <form class="p-4" method="post" action="{{ url('/pegawai/tambah-pegawai-proses') }}"
                enctype="multipart/form-data">
                @csrf

                <div class="col mb-4">
                    <label for="nik">Nomor Induk Pegawai<span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nik') is-invalid @enderror" id="nik" name="nik"
                        autofocus value="{{ old('nik') }}">
                    @error('nik')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="col mb-4">
                        <label for="name">Nama Pegawai <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                            name="name" autofocus value="{{ old('name') }}">
                        @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="col mb-4">
                        <label for="foto_karyawan" class="form-label">Foto Pegawai</label>
                        <input class="form-control @error('foto_karyawan') is-invalid @enderror" type="file"
                            id="foto_karyawan" name="foto_karyawan">
                        @error('foto_karyawan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="col mb-4">
                        <label for="email">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                            name="email" value="{{ old('email') }}">
                        @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="col mb-4">
                        <label for="telepon">Nomor Telepon <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('telepon') is-invalid @enderror" id="telepon"
                            name="telepon" value="{{ old('telepon') }}">
                        @error('telepon')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="col mb-4">
                        <label for="username">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('username') is-invalid @enderror" id="username"
                            name="username" value="{{ old('username') }}">
                        @error('username')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="col mb-4">
                        <label for="password">PIN <span class="text-danger">*</span></label>
                        <input type="number" au class="form-control @error('password') is-invalid @enderror"
                            id="password" name="password" value="{{ old('password') }}">
                        @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="col mb-4">
                        <label for="lokasi_id">Lokasi Kantor <span class="text-danger">*</span></label>
                        <select name="lokasi_id" id="lokasi_id"
                            class="form-control @error('lokasi_id') is-invalid @enderror selectpicker"
                            data-live-search="true">
                            <option value="">Pilih Lokasi Kantor</option>
                            @foreach ($data_lokasi as $dl)
                            @if(old('lokasi_id') == $dl->id)
                            <option value="{{ $dl->id }}" selected>{{ $dl->nama_lokasi }}</option>
                            @else
                            <option value="{{ $dl->id }}">{{ $dl->nama_lokasi }}</option>
                            @endif
                            @endforeach
                        </select>
                        @error('lokasi_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="col mb-4">
                        <label for="tgl_lahir">Tanggal Lahir <span class="text-danger">*</span></label>
                        <input type="datetime" class="form-control @error('tgl_lahir') is-invalid @enderror"
                            id="tgl_lahir" name="tgl_lahir" value="{{ old('tgl_lahir') }}">
                        @error('tgl_lahir')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="col mb-4">
                        <?php $gender = array(
                            [
                                "gender" => "Laki-Laki"
                            ],
                            [
                                "gender" => "Perempuan"
                            ]);
                            ?>
                        <label for="gender">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="gender" id="gender"
                            class="form-control @error('gender') is-invalid @enderror selectpicker"
                            data-live-search="true">
                            <option value="">Pilih Jenis Kelamin</option>
                            @foreach ($gender as $g)
                            @if(old('gender') == $g["gender"])
                            <option value="{{ $g['gender'] }}" selected>{{ $g["gender"] }}</option>
                            @else
                            <option value="{{ $g['gender'] }}">{{ $g["gender"] }}</option>
                            @endif
                            @endforeach
                        </select>
                        @error('gender')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    {{-- <div class="col mb-4">
                        <label for="tgl_join">Tanggal Masuk Perusahaan</label>
                        <input type="datetime" class="form-control @error('tgl_join') is-invalid @enderror"
                            id="tgl_join" name="tgl_join" value="{{ old('tgl_join') }}">
                        @error('tgl_join')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div> --}}
                </div>
                <div class="form-row">
                    {{-- <div class="col mb-4">
                        <?php 
                        $sNikah = array([ "status" => "Menikah" ], [ "status" => "Lajang" ]); ?>
                        <label for="status_nikah">Status Pernikahan</label>
                        <select name="status_nikah" id="status_nikah"
                            class="form-control @error('status_nikah') is-invalid @enderror selectpicker"
                            data-live-search="true">
                            <option value="">Pilih Status Pernikahan</option>
                            @foreach ($sNikah as $s)
                            @if(old('status_nikah') == $s["status"])
                            <option value="{{ $s['status'] }}" selected>{{ $s["status"] }}</option>
                            @else
                            <option value="{{ $s['status'] }}">{{ $s["status"] }}</option>
                            @endif
                            @endforeach
                        </select>
                        @error('status_nikah')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div> --}}
                    <div class="col mb-4">
                        <label for="jabatan_id">Jabatan <span class="text-danger">*</span></label>
                        <select name="jabatan_id" id="jabatan_id"
                            class="form-control @error('jabatan_id') is-invalid @enderror selectpicker"
                            data-live-search="true">
                            <option value="">Pilih Jabatan</option>
                            @foreach ($data_jabatan as $dj)
                            @if(old('jabatan_id') == $dj->id)
                            <option value="{{ $dj->id }}" selected>{{ $dj->nama_jabatan }}</option>
                            @else
                            <option value="{{ $dj->id }}">{{ $dj->nama_jabatan }}</option>
                            @endif
                            @endforeach
                        </select>
                        @error('jabatan_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="col mb-4">
                        <?php $is_admin = array(
                            [
                                "is_admin" => ["id" => "admin", "text" => "Admin"]
                            ],
                            [
                                "is_admin" => ["id" => "user", "text" => "User"]
                            ]);
                            ?>
                        <label for="is_admin">Jenis Akun <span class="text-danger">*</span></label>
                        <select name="is_admin" id="is_admin"
                            class="form-control @error('is_admin') is-invalid @enderror selectpicker"
                            data-live-search="true">
                            <option value="">Pilih Jenis</option>
                            @foreach ($is_admin as $a)
                            @if(old('is_admin') == $a["is_admin"]['id'])
                            <option value="{{ $a['is_admin']['id'] }}" selected>{{ $a["is_admin"]['text'] }}</option>
                            @else
                            <option value="{{ $a['is_admin']['id'] }}">{{ $a["is_admin"]['text'] }}</option>
                            @endif
                            @endforeach
                        </select>
                        @error('is_admin')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="col mb-4">
                        <label for="rekening">Rekening</label>
                        <input type="number" class="form-control @error('rekening') is-invalid @enderror" id="rekening"
                            name="rekening" value="{{ old('rekening') }}">
                        @error('rekening')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="col mb-4">
                        <label for="alamat">Alamat</label>
                        <textarea name="alamat" id="alamat" rows="5"
                            class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat') }}</textarea>
                        @error('alamat')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
                <div class="col mb-4">
                    <h3 style="color: blue">Cuti & Izin</h3>
                </div>
                <div class="form-row">
                    <div class="col mb-4">
                        <label for="izin_cuti">Cuti</label>
                        <input type="number" class="form-control @error('izin_cuti') is-invalid @enderror"
                            id="izin_cuti" name="izin_cuti" value="{{ old('izin_cuti', 0) }}">
                        @error('izin_cuti')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="col mb-4">
                        <label for="izin_sakit">Izin Sakit</label>
                        <input type="number" class="form-control @error('izin_sakit') is-invalid @enderror"
                            id="izin_sakit" name="izin_sakit" value="{{ old('izin_sakit', 0) }}">
                        @error('izin_sakit')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="col mb-4">
                        <label for="izin_lainnya">Izin Tidak Masuk</label>
                        <input type="number" class="form-control @error('izin_lainnya') is-invalid @enderror"
                            id="izin_lainnya" name="izin_lainnya" value="{{ old('izin_lainnya', 0) }}">
                        @error('izin_lainnya')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="col mb-4">
                        <label for="izin_telat">Izin Terlambat</label>
                        <input type="number" class="form-control @error('izin_telat') is-invalid @enderror"
                            id="izin_telat" name="izin_telat" value="{{ old('izin_telat', 0) }}">
                        @error('izin_telat')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="col mb-4">
                        <label for="izin_pulang_cepat">Izin Pulang Cepat</label>
                        <input type="number" class="form-control @error('izin_pulang_cepat') is-invalid @enderror"
                            id="izin_pulang_cepat" name="izin_pulang_cepat" value="{{ old('izin_pulang_cepat', 0) }}">
                        @error('izin_pulang_cepat')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
                <div class="col mb-4">
                    <h3 style="color: blue">Penjumlahan Gaji</h3>
                </div>
                <div class="form-row">
                    <div class="col mb-4">
                        <label for="gaji_pokok">Gaji Pokok</label>
                        <div class="input-group mb-3">
                            <div class="input-group-text">
                                <span>Rp</span>
                            </div>
                            <input type="text" class="form-control money @error('gaji_pokok') is-invalid @enderror"
                                name="gaji_pokok" value="{{ old('gaji_pokok') }}">
                            <div class="input-group-text">
                                <span>/ Bulan</span>
                            </div>
                            @error('gaji_pokok')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                    <div class="col mb-4">
                        <label for="makan_transport">Uang Makan</label>
                        <div class="input-group mb-3">
                            <div class="input-group-text">
                                <span>Rp</span>
                            </div>
                            <input type="text" class="form-control money @error('makan_transport') is-invalid @enderror"
                                name="makan_transport" value="{{ old('makan_transport') }}">
                            <div class="input-group-text">
                                <span>/ Bulan</span>
                            </div>
                            @error('makan_transport')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="col mb-4">
                        <label for="lembur">Lembur</label>
                        <div class="input-group mb-3">
                            <div class="input-group-text">
                                <span>Rp</span>
                            </div>
                            <input type="text" class="form-control money @error('lembur') is-invalid @enderror"
                                name="lembur" value="{{ old('lembur') }}">
                            <div class="input-group-text">
                                <span>/ Hari</span>
                            </div>
                            @error('lembur')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                    <div class="col mb-4">
                        <label for="tunjangan">Tunjangan</label>
                        <div class="input-group mb-3">
                            <div class="input-group-text">
                                <span>Rp</span>
                            </div>
                            <input type="text" class="form-control money @error('tunjangan') is-invalid @enderror"
                                name="tunjangan" value="{{ old('tunjangan') }}">
                            <div class="input-group-text">
                                <span>/ Bulan</span>
                            </div>
                            @error('tunjangan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="col mb-4">
                        <label for="tunjangan_jabatan">Tunjangan Jabatan</label>
                        <div class="input-group mb-3">
                            <div class="input-group-text">
                                <span>Rp</span>
                            </div>
                            <input type="text"
                                class="form-control money @error('tunjangan_jabatan') is-invalid @enderror"
                                name="tunjangan_jabatan" value="{{ old('tunjangan_jabatan') }}">
                            <div class="input-group-text">
                                <span>/ Bulan</span>
                            </div>
                            @error('tunjangan_jabatan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                    <div class="col mb-4">
                        <label for="bonus">Bonus</label>
                        <div class="input-group mb-3">
                            <div class="input-group-text">
                                <span>Rp</span>
                            </div>
                            <input type="text" class="form-control money @error('bonus') is-invalid @enderror"
                                name="bonus" value="{{ old('bonus') }}">
                            <div class="input-group-text">
                                <span>/ Bulan</span>
                            </div>
                            @error('bonus')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="col mb-4">
                    <h3 style="color: blue">Pengurangan Gaji</h3>
                </div>
                <div class="form-row">
                    <div class="col mb-4">
                        <label for="sakit">Sakit</label>
                        <div class="input-group mb-3">
                            <div class="input-group-text">
                                <span>Rp</span>
                            </div>
                            <input type="text" class="form-control money @error('sakit') is-invalid @enderror"
                                name="sakit" value="{{ old('sakit') }}" value="0">
                            <div class="input-group-text">
                                <span>/ Hari</span>
                            </div>
                            @error('sakit')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                    <div class="col mb-4">
                        <label for="izin">Izin</label>
                        <div class="input-group mb-3">
                            <div class="input-group-text">
                                <span>Rp</span>
                            </div>
                            <input type="text" class="form-control money @error('izin') is-invalid @enderror"
                                name="izin" value="{{ old('izin') }}" value="25000">
                            <div class="input-group-text">
                                <span>/ Hari</span>
                            </div>
                            @error('izin')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                    <div class="col mb-4">
                        <label for="terlambat">Terlambat</label>
                        <div class="input-group mb-3">
                            <div class="input-group-text">
                                <span>Rp</span>
                            </div>
                            <input type="text" class="form-control money @error('terlambat') is-invalid @enderror"
                                name="terlambat" value="{{ old('terlambat') }}">
                            <div class="input-group-text">
                                <span>/hari</span>
                            </div>
                            @error('terlambat')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="col mb-4">
                        <label for="alpha">Alpha</label>
                        <div class="input-group mb-3">
                            <div class="input-group-text">
                                <span>Rp</span>
                            </div>
                            <input type="text" class="form-control money @error('alpha') is-invalid @enderror"
                                name="alpha" value="{{ old('alpha') }}">
                            <div class="input-group-text">
                                <span>/hari</span>
                            </div>
                            @error('alpha')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary float-right">Simpan</button>
            </form>
        </div>
    </div>
</div>
@push('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.15/jquery.mask.min.js"></script>
<script>
    $(document).ready(function() {
        $('.money').val(0).mask('000,000,000,000,000', {
            reverse: true
        });
    });
</script>
@endpush
@endsection