@extends('templates.app')
@section('container')
    <div class="card-secton transfer-section">
        <div class="tf-container">
            <div class="tf-balance-box">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="inner-left d-flex justify-content-between align-items-center">
                        <span>Tanggal</span>
                    </div>
                    <span>{{ date('Y-m-d') }}</span>
                </div>
            </div>
        </div>
    </div>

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

    <div class="d-flex flex-column align-items-center gap-2 justify-content-center mb-4 mt-5">
        <div class="jam-digital">
            <p id="time"></p>
        </div>

        {{-- <form action="{{ url('/my-location') }}" method="get">
        @csrf
        <input type="hidden" name="lat" id="lat2">
        <input type="hidden" name="long" id="long2">
        <input type="hidden" name="userid" value="{{ auth()->user()->id }}">
        <button type="submit" class="btn btn-success">Lihat Lokasi Saya</button>
    </form> --}}
        <h4 class="text-center mb-1">Lokasi mu</h4>
        <button class="btn" id="location">Lokasi tidak ditemukan</button>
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

    @php
        $pulang_lembur = $lembur->filter(function ($item) {
            return is_null($item->jam_keluar);
        });
    @endphp
    <div class="transfer-content">
        @if ($pulang_lembur->count() === 0)
            <form method="post" action="{{ url('/lembur/masuk') }}">
                @csrf
                <div class="tf-container mb-5 pb-5">

                    <div class="d-flex flex-column align-items-center mb-5 gap-4">
                        <h2 class="mb-4">Masuk Lembur: </h2>
                        <div class="webcam mb-4" id="results"></div>
                    </div>

                    <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                    <input type="hidden" name="tanggal" value="{{ date('Y-m-d') }}">
                    <input type="hidden" name="jam_masuk" value="{{ date('Y-m-d H:i') }}">
                    <input type="hidden" name="lat_masuk" id="lat">
                    <input type="hidden" name="long_masuk" id="long">
                    <input type="hidden" name="jarak_masuk">
                    <input type="hidden" name="status" value="Pending">
                    <input type="hidden" name="foto_jam_masuk" class="image-tag">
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
                        document.getElementById('results').innerHTML = '<img src="' + data_uri + '"/>';
                    });
                }
            </script>
        @elseif($pulang_lembur->count() > 0)
            @php
                $lembur_ = $pulang_lembur->first();
            @endphp
            <form method="post" action="{{ url('/lembur/pulang/' . $lembur_->id) }}">
                @method('PUT')
                @csrf
                <div class="tf-container mb-5 pb-5">

                    <div class="d-flex flex-column align-items-center mb-5 gap-4">
                        <h2 class="mb-4">Pulang Lembur: </h2>
                        <div class="webcam mb-4" id="results"></div>
                    </div>

                    <input type="hidden" name="jam_keluar" value="{{ date('Y-m-d H:i') }}">
                    <input type="hidden" name="lat_keluar" id="lat">
                    <input type="hidden" name="long_keluar" id="long">
                    <input type="hidden" name="jarak_keluar">
                    <input type="hidden" name="foto_jam_keluar" class="image-tag">
                    <input type="hidden" name="total_lembur">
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
                        document.getElementById('results').innerHTML = '<img src="' + data_uri + '"/>';
                    });
                }
            </script>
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
            // setInterval(getLocation, 1000);
        </script>
    @endpush
@endsection
