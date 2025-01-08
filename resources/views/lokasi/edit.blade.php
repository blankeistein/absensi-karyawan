@extends('templates.dashboard')

@push('style')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
@endpush

@section('isi')
<div class="row">
    <div class="col-12 mb-2">
        <div class="card overflow-hidden">
            <div id="map" style="height: 350px"></div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card">
            <form method="post" action="{{ url('/lokasi-kantor/update/'.$lokasi->id) }}" class="p-4">
                @method('put')
                @csrf
                <div class="form-group">
                    <label for="nama_lokasi">Nama Lokasi</label>
                    <input type="text" class="form-control @error('nama_lokasi') is-invalid @enderror" id="nama_lokasi"
                        name="nama_lokasi" autofocus value="{{ old('nama_lokasi', $lokasi->nama_lokasi) }}">
                    @error('nama_lokasi')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="lat_kantor">Latitude Kantor</label>
                    <input type="text" class="form-control @error('lat_kantor') is-invalid @enderror" id="lat_kantor"
                        name="lat_kantor" autofocus value="{{ old('lat_kantor', $lokasi->lat_kantor) }}">
                    @error('lat_kantor')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="long_kantor">Longitude Kantor</label>
                    <input type="text" class="form-control @error('long_kantor') is-invalid @enderror" id="long_kantor"
                        name="long_kantor" autofocus value="{{ old('long_kantor', $lokasi->long_kantor) }}">
                    @error('long_kantor')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary float-right">Submit</button>
            </form>
            <br>
        </div>
    </div>
    <div class="col-md-2">
        <center>
            <h1 style="color: white">Or</h1>
        </center>
    </div>
    <div class="col-md-5">
        <div class="card">
            <form method="post" action="{{ url('/lokasi-kantor/update/'.$lokasi->id) }}" class="p-4">
                @method('put')
                @csrf
                <input type="hidden" name="nama_lokasi" value="{{ $lokasi->nama_lokasi }}">
                <input type="hidden" name="lat_kantor" id="lat">
                <input type="hidden" name="long_kantor" id="long">
                <center>
                    <button type="submit" class="btn btn-success"><i class="fa fa-map-marker-alt me-2"></i> Ambil Lokasi
                        Saat Ini</button>
                </center>
            </form>
        </div>
        <div class="card">
            <form method="post" action="{{ url('/lokasi-kantor/radius/'.$lokasi->id) }}" class="p-4">
                @method('put')
                @csrf
                <div class="form-group">
                    <label for="radius" class="float-start">Radius (Meter)</label>
                    <input type="text" class="form-control @error('radius') is-invalid @enderror" id="radius"
                        name="radius" autofocus value="{{ old('radius', $lokasi->radius) }}">
                    @error('radius')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary float-end">Submit</button>
            </form>
        </div>
    </div>
</div>

@endsection

@push('script')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    let latInput = document.querySelector("[name='lat_kantor']");
    let longInput = document.querySelector("[name='long_kantor']");
    let radiusInput = document.querySelector("[name='radius']");

    let map = L.map('map').setView([
        <?php echo old('lat_kantor', $lokasi->lat_kantor); ?>
        , 
        <?php echo old('long_kantor', $lokasi->long_kantor); ?>
    ], 17);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    let marker = L.marker([
        <?php echo old('lat_kantor', $lokasi->lat_kantor); ?>
        , 
        <?php echo old('long_kantor', $lokasi->long_kantor); ?>
    ]).addTo(map);

    let radius = L.circle([
        <?php echo old('lat_kantor', $lokasi->lat_kantor); ?>
        , 
        <?php echo old('long_kantor', $lokasi->long_kantor); ?>
    ], {
        color: 'red',
        fillColor: '#f03',
        fillOpacity: 0.5,
        radius: <?= old('radius', $lokasi->radius) ?>
    }).addTo(map);

    latInput.addEventListener("change", () => {
        marker.setLatLng(L.latLng(
            latInput.value, longInput.value,
        ))
        radius.setLatLng(L.latLng(
            latInput.value, longInput.value,
        ))
        map.panTo(L.latLng(
            latInput.value, longInput.value,
        ))
    })

    longInput.addEventListener("change", () => {
        marker.setLatLng(L.latLng(
            latInput.value, longInput.value,
        ))
        radius.setLatLng(L.latLng(
            latInput.value, longInput.value,
        ))
        map.panTo(L.latLng(
            latInput.value, longInput.value,
        ))
    })

    radiusInput.addEventListener("change", () => {
        radius.setRadius(radiusInput.value)
    })
</script>
@endpush