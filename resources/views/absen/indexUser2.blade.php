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
                    <span>{{ $shift_karyawan->Shift->nama_shift ?? '' }} ({{ $shift_karyawan->Shift->jam_masuk ?? '' }} -
                        {{ $shift_karyawan->Shift->jam_keluar ?? '' }})</span>
                </div>
            </div>
        </div>
    </div>

    <br>
    <style>
        /* {{-- Jam Digital --}} */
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
    {{-- <div class="d-flex justify-content-center mb-4">
    <form action="{{ url('/my-location') }}" method="get">
        @csrf
        <input type="hidden" name="lat" id="lat2">
        <input type="hidden" name="long" id="long2">
        <input type="hidden" name="userid" value="{{ auth()->user()->id }}">
        <button type="submit" class="btn btn-success">Lihat Lokasi Saya</button>
    </form>
</div> --}}

    <div class="container mb-5">
        <h4 class="text-center mb-1">Lokasi mu</h4>
        <button class="btn" id="location">Lokasi tidak ditemukan</button>
        {{-- <span class="text-muted text-center d-block">Klik untuk melihat</span> --}}
    </div>


    <style>
        .webcam {
            border-radius: 100%;
            overflow: hidden;
            border: 6px solid #62a741;
            width: 300px !important;
            height: 300px !important;
            position: relative;
        }

        .webcam video {
            position: absolute;
            top: 0;
            left: 0;
            width: 300px !important;
            height: 300px !important;
            transform: scale(-1, 1);
            transform-origin: unset !important;
        }
    </style>

    <div class="transfer-content mb-5 pb-5">
        @if (!$shift_karyawan)
            <div class="text-center">
                <h2>Hubungi Admin Untuk Input Shift Anda</h2>
            </div>
        @elseif($shift_karyawan->status_absen == 'Libur')
            <div class="text-center">
                <h2>Hari Ini Anda Libur</h2>
            </div>
        @elseif($shift_karyawan->status_absen == 'Cuti')
            <div class="text-center">
                <h2>Hari Ini Anda Cuti</h2>
            </div>
        @else
            @if ($shift_karyawan->jam_absen == null)
                <form class="tf-form mb-5" action="{{ url('/absen/masuk/' . $shift_karyawan->id) }}" method="POST">
                    @method('PUT')
                    @csrf
                    <div class="tf-container">
                        <div class="d-flex flex-column align-items-center mb-5 gap-4">
                            <h2 class="mb-4">Absen Masuk: </h2>
                            <div class="webcam mb-4" id="results"></div>
                        </div>

                        <input type="hidden" name="jam_absen">
                        <input type="hidden" name="foto_jam_absen" class="image-tag">
                        <input type="hidden" name="lat_absen" id="lat">
                        <input type="hidden" name="long_absen" id="long">
                        <input type="hidden" name="telat">
                        <input type="hidden" name="jarak_masuk">
                        <input type="hidden" name="status_absen">
                        <div class="mb-3">
                            <label for="location_id" class="form-label">Pilih Lokasi</label>
                            <select class="form-select" id="location_id" name="location_id">
                                <option selected disabled>Pilih lokasi...</option>
                                @foreach ($locations as $location)
                                    <option value="{{ $location->id }}">{{ $location->nama_lokasi }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" id="buttonSubmit" class="tf-btn secondary large" onClick="take_snapshot()"
                            disabled>Kirim</button>
                    </div>
                </form>

                <script type="text/javascript" src="{{ url('webcamjs/webcam.min.js') }}"></script>
                <script language="javaScript">
                    Webcam.set({
                        width: 450,
                        height: 450,
                        image_format: 'jpeg',
                        jpeg_quality: 50
                    });
                    Webcam.attach('.webcam');

                    function take_snapshot() {
                        Webcam.snap(function(data_uri) {
                            $(".image-tag").val(data_uri);
                            document.getElementById('results').innerHTML =
                                '<img src="' + data_uri + '"/>';
                        });
                    }
                </script>
            @elseif($shift_karyawan->jam_pulang == null)
                <form class="tf-form" action="{{ url('/absen/pulang/' . $shift_karyawan->id) }}" method="POST">
                    @method('PUT')
                    @csrf
                    <div class="tf-container">
                        <div class="d-flex flex-column align-items-center mb-5 gap-4">
                            <h2 class="mb-2">Absen Pulang: </h2>
                            <div class="webcam mb-5" id="results"></div>
                        </div>

                        <input type="hidden" name="jam_pulang">
                        <input type="hidden" name="foto_jam_pulang" class="image-tag">
                        <input type="hidden" name="lat_pulang" id="lat">
                        <input type="hidden" name="long_pulang" id="long">
                        <input type="hidden" name="pulang_cepat">
                        <input type="hidden" name="jarak_pulang">
                        <button type="submit" id="buttonSubmit" class="tf-btn secondary large" onClick="take_snapshot()"
                            disabled>
                            Kirim
                        </button>
                    </div>
                </form>

                <script type="text/javascript" src="{{ url('webcamjs/webcam.min.js') }}"></script>
                <script language="javaScript">
                    Webcam.set({
                        width: 450,
                        height: 450,
                        image_format: 'jpeg',
                        jpeg_quality: 50
                    });
                    Webcam.attach('.webcam');

                    function take_snapshot() {
                        Webcam.snap(function(data_uri) {
                            $(".image-tag").val(data_uri);
                            document.getElementById('results').innerHTML = '<img src="' + data_uri + '"/>';
                        });
                    }
                </script>
            @else
                <div class="text-center">
                    <h2>Anda Sudah Selesai Absen</h2>
                </div>
            @endif
        @endif
    </div>

    @push('script')
        <script>
            function getLocation() {
                if (navigator.geolocation) {
                    // navigator.geolocation.getCurrentPosition(showPosition);

                    navigator.geolocation.watchPosition(showPosition)
                } else {
                    x.innerHTML = "Geolocation is not supported by this browser.";
                }
            }

            function showPosition(position) {
                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;

                $('#lat').val(latitude);
                // $('#lat2').val(position.coords.latitude);
                $('#long').val(longitude);
                // $('#long2').val(position.coords.longitude);

                $('#buttonSubmit').removeAttr("disabled");
                $('#buttonSubmit').removeClass("secondary");
                $('#buttonSubmit').addClass("accent");
                $('#location').text(`${latitude}, ${longitude}`)
            }

            getLocation()


            // setInterval(, 1000);
        </script>
    @endpush

@endsection
