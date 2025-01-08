@extends('templates.app')
@section('container')
{{-- Header --}}
<div class="card-secton transfer-section">
    <div class="tf-container">
        <div class="tf-balance-box">
            <div class="d-flex justify-content-between align-items-center">
                <div class="inner-left d-flex justify-content-between align-items-center">
                    <span>Tanggal Shift</span>
                </div>
                <span>{{ $shift_karyawan->tanggal ?? '-' }}</span>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <div class="inner-left d-flex justify-content-between align-items-center">
                    <span>Shift</span>
                </div>
                <span>{{ $shift_karyawan->Shift->nama_shift ?? '' }} ({{ $shift_karyawan->Shift->jam_masuk ?? '' }} - {{
                    $shift_karyawan->Shift->jam_keluar ?? '' }})</span>
            </div>
        </div>
    </div>
</div>

<br>
{{-- Jam Digital --}}
<style>
    .jam-digital {
        overflow: hidden;
        float: center;
        width: 100px;
        min-height: 36px;
        margin: 2px auto;
        background-color: #189fff;
        padding: 8px 12px;
        border-radius: 8px;
    }

    .jam-digital p {
        color: #fff;
        font-size: 16px;
        font-weight: bold;
        text-align: center;
    }
</style>

<div class="jam-digital">
    <p id="time"></p>
</div>

<script>
    window.setTimeout(waktu, 1000);

    function waktu() {
        var time = new Date();
        setTimeout(waktu, 1000);
        let hour = time.getHours().toString().padStart(2, '0'),
            minute = time.getMinutes().toString().padStart(2, '0'),
            second = time.getSeconds().toString().padStart(2, '0');
        document.getElementById("time").innerHTML = `${hour}:${minute}:${second}`;
    }
</script>
<br>

{{-- Lokasi --}}
<div class="d-flex justify-content-center mb-4">
    <form action="{{ url('/my-location') }}" method="get">
        @csrf
        <input type="hidden" name="lat" id="lat2">
        <input type="hidden" name="long" id="long2">
        <input type="hidden" name="userid" value="{{ auth()->user()->id }}">
        <button type="submit" class="btn btn-success">Lihat Lokasi Saya</button>
    </form>
</div>

<style>
    .webcam video {
        width: 100% !important;
        transform: scale(-1, 1);
        transform-origin: unset !important;
    }
</style>

<div class="transfer-content">
    @if (!$shift_karyawan)
    <center>
        <h2>Hubungi Admin Untuk Input Shift Anda</h2>
    </center>
    @elseif($shift_karyawan->status_absen == 'Libur')
    <center>
        <h2>Hari Ini Anda Libur</h2>
    </center>
    @elseif($shift_karyawan->status_absen == "Cuti")
    <center>
        <h2>Hari Ini Anda Cuti</h2>
    </center>
    @else
    @if ($shift_karyawan->jam_absen == null)
    <form class="tf-form" action="{{ url('/absen/masuk/'.$shift_karyawan->id) }}" method="POST">
        @method('PUT')
        @csrf
        <div class="tf-container">
            <center>
                <h2>Absen Masuk: </h2>
                <div class="webcam mb-4" id="results"></div>
            </center>
            {{-- @if ($shift_karyawan->lock_location == null) --}}
            @if (false)
            <div class="group-input">
                <label>Keterangan Masuk</label>
                <textarea name="keterangan_masuk"
                    class="@error('keterangan_masuk') is-invalid @enderror">{{ old('keterangan_masuk') }}</textarea>
                @error('keterangan_masuk')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>
            @endif
            <input type="hidden" name="jam_absen">
            <input type="hidden" name="foto_jam_absen" class="image-tag">
            <input type="hidden" name="lat_absen" id="lat">
            <input type="hidden" name="long_absen" id="long">
            <input type="hidden" name="telat">
            <input type="hidden" name="jarak_masuk">
            <input type="hidden" name="status_absen">
            <button type="submit" class="tf-btn accent large" onClick="take_snapshot()">Simpan</button>
        </div>
    </form>
    <br>
    <br>
    <br>
    <br>
    <br>
    <script type="text/javascript" src="{{ url('webcamjs/webcam.min.js') }}"></script>
    <script language="javaScript">
        Webcam.set({
            width: "100%",
            height: 420,
            image_format: 'jpeg',
            jpeg_quality: 50
        });
        Webcam.attach( '.webcam' );
    </script>
    <script language="javaScript">
        function take_snapshot() {
            Webcam.snap( function(data_uri) {
                    $(".image-tag").val(data_uri);
            document.getElementById('results').innerHTML =
                '<img src="'+data_uri+'"/>';
            } );
        }
    </script>
    @elseif($shift_karyawan->jam_pulang == null)
    <form class="tf-form" action="{{ url('/absen/pulang/'.$shift_karyawan->id) }}" method="POST">
        @method('PUT')
        @csrf
        <div class="tf-container">
            <center>
                <h2>Absen Pulang: </h2>
                <div class="webcam mb-4" id="results"></div>
            </center>
            @if ($shift_karyawan->lock_location == null)
            <div class="group-input">
                <label>Keterangan Pulang</label>
                <textarea name="keterangan_pulang"
                    class="@error('keterangan_pulang') is-invalid @enderror">{{ old('keterangan_pulang') }}</textarea>
                @error('keterangan_pulang')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>
            @endif
            <input type="hidden" name="jam_pulang">
            <input type="hidden" name="foto_jam_pulang" class="image-tag">
            <input type="hidden" name="lat_pulang" id="lat">
            <input type="hidden" name="long_pulang" id="long">
            <input type="hidden" name="pulang_cepat">
            <input type="hidden" name="jarak_pulang">
            <button type="submit" class="tf-btn accent large" onClick="take_snapshot()">Save</button>
        </div>
    </form>
    <br>
    <br>
    <br>
    <br>
    <br>
    <script type="text/javascript" src="{{ url('webcamjs/webcam.min.js') }}"></script>
    <script language="JavaScript">
        Webcam.set({
                    width: 310,
                    height: 420,
                    image_format: 'jpeg',
                    jpeg_quality: 50
                });
                Webcam.attach( '.webcam' );
    </script>
    <script language="JavaScript">
        function take_snapshot() {
                    Webcam.snap( function(data_uri) {
                            $(".image-tag").val(data_uri);
                    document.getElementById('results').innerHTML =
                        '<img src="'+data_uri+'"/>';
                    } );
                }
    </script>
    @else
    <center>
        <h2>Anda Sudah Selesai Absen</h2>
    </center>
    @endif
    @endif
</div>

@push('script')
<script>
    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition);
            
            navigator.geolocation.watchPosition((geo) => {
                console.log(geo)
            })
        } else {
            x.innerHTML = "Geolocation is not supported by this browser.";
        }
    }
    function showPosition(position) {
        $('#lat').val(position.coords.latitude);
        $('#lat2').val(position.coords.latitude);
        $('#long').val(position.coords.longitude);
        $('#long2').val(position.coords.longitude);
    }

    setInterval(getLocation, 1000);
</script>
@endpush

@endsection