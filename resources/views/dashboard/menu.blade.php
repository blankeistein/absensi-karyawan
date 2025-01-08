<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <!-- Mobile Specific Metas -->
  <meta name="viewport"
    content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1, viewport-fit=cover">
  <title>{{ $title }}</title>
  <!-- Favicon and Touch Icons  -->
  <link rel="shortcut icon" href="{{ url('/myhr/images/logo.png') }}" />
  <link rel="apple-touch-icon-precomposed" href="{{ url('/myhr/images/logo.png') }}" />
  <!-- Font -->
  <link rel="stylesheet" href="{{ url('/myhr/fonts/fonts.css') }}" />
  <!-- Icons -->
  <link rel="stylesheet" href="{{ url('/myhr/fonts/icons-alipay.css') }}">
  <link rel="stylesheet" href="{{ url('/myhr/styles/bootstrap.css') }}">
  <link rel="stylesheet" href="{{ url('/myhr/styles/swiper-bundle.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ url('/myhr/styles/styles.css') }}" />
  <link rel="manifest" href="{{ url('/myhr/_manifest.json') }}" data-pwa-version="set_in_manifest_and_pwa_js">
  <link rel="apple-touch-icon" sizes="192x192" href="{{ url('/myhr/app/icons/icon-192x192.png') }}">
</head>

<body class="bg_surface_color">
  <!-- preloade -->
  <div class="preload preload-container">
    <div class="preload-logo">
      <div class="spinner"></div>
    </div>
  </div>
  <!-- /preload -->
  <div class="header is-fixed">
    <div class="tf-container">
      <div class="tf-statusbar d-flex justify-content-center align-items-center">
        <a href="#" class="back-btn"> <i class="icon-left"></i> </a>
        <h3>{{ $title }}</h3>
      </div>
    </div>
  </div>
  <div id="app-wrap" class="style1">
    <div class="app-section bg_white_color mt-1">
      <div class="tf-container" style="min-height: calc(100vh - 52px);">
        <ul class="box-service mt-5">
          <li>
            <a href="{{ url('/absen') }}">
              <div class="icon-box bg_service-2">
                <img src="/myhr/images/menu/qr-48.png" width="25px" height="24px" alt="Absensi" style="width: 25px;">
              </div>
              Absensi
            </a>
          </li>

          <li>
            <a href="{{ url('/cuti') }}">
              <div class="icon-box bg_color_2">
                <img src="/myhr/images/menu/holiday-48.png" width="25px" height="24px" alt="Izin" style="width: 25px;">
              </div>
              Cuti & Izin
            </a>
          </li>

          {{-- <li>
            <a href="{{ url('/lembur') }}">
              <div class="icon-box bg_color_4">
                <img src="/myhr/images/menu/hourglass-48.png" width="25px" height="24px" alt="Lembur"
                  style="width: 25px;">
              </div>
              Lembur
            </a>
          </li> --}}

          {{-- <li>
            <a href="{{ url('/request-location') }}">
              <div class="icon-box bg_service-6">
                <img src="/myhr/images/menu/location-48.png" width="25px" height="24px" alt="Request Lokasi"
                  style="width: 25px;">
              </div>
              Request Lokasi
            </a>
          </li> --}}
          {{--
          <li>
            <a href="{{ url('/pegawai') }}">
              <div class="icon-box bg_surface_color">
                <img src="/myhr/images/menu/staff-48.png" width="25px" height="24px" alt="Staff" style="width: 25px;">
              </div>
              Pegawai
            </a>
          </li> --}}

          <li>
            <a href="{{ url('/payroll') }}">
              <div class="icon-box bg_service-8">
                <img src="/myhr/images/menu/money-48.png" width="25px" height="24px" alt="Payroll" style="width: 25px;">
              </div>
              Payroll
            </a>
          </li>

          {{-- <li>
            <a href="{{ url('/my-dokumen') }}">
              <div class="icon-box bg_service-2">
                <img src="/myhr/images/menu/document-48.png" width="25px" height="24px" alt="Dokumen"
                  style="width: 25px;">
              </div>
              Dokumen
            </a>
          </li> --}}

          {{-- <li>
            <a href="{{ url('/kasbon') }}">
              <div class="icon-box bg_service-3">
                <img src="/myhr/images/menu/dollar-48.png" width="25px" height="24px" alt="Pinjaman"
                  style="width: 25px;">
              </div>
              Pinjaman
            </a>
          </li> --}}


          <li>
            <a href="{{ url('/my-absen') }}">
              <div class="icon-box bg_color_1">
                <img src="/myhr/images/menu/history-48.png" width="25px" height="24px" alt="History Absen"
                  style="width: 25px;">
              </div>
              History Absen
            </a>
          </li>

          {{-- <li>
            <a href="{{ url('/dinas-luar') }}">
              <div class="icon-box bg_color_3">
                <img src="/myhr/images/menu/car-48.png" width="25px" height="24px" alt="Dinas Luar"
                  style="width: 25px;">
              </div>
              Dinas Luar
            </a>
          </li> --}}

          <li>
            <a href="{{ url('/my-dinas-luar') }}">
              <div class="icon-box bg_service-4">
                <img src="/myhr/images/menu/history-2-48.png" width="25px" height="24px" alt="History Dinas"
                  style="width: 25px;">
              </div>
              History Dinas
            </a>
          </li>

          <li>
            <a href="{{ url('/my-lembur') }}">
              <div class="icon-box bg_service-2">
                <img src="/myhr/images/menu/history-48.png" width="25px" height="24px" alt="History Lembur"
                  style="width: 25px;">
              </div>
              History Lembur
            </a>
          </li>

          {{-- <li>
            <a href="{{ url('/pengajuan-absensi') }}">
              <div class="icon-box bg_color_6">
                <svg width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <g clip-path="url(#clip0_4355_17382)">
                    <path
                      d="M16.2934 5.2658C15.0651 3.69961 13.7962 2.08087 12.7721 0.343495C12.5019 -0.114498 11.748 -0.114498 11.4793 0.343495C10.4536 2.08087 9.18478 3.69961 7.95645 5.2658C5.46677 8.44173 3.11523 11.442 3.11523 14.9903C3.11523 19.9591 7.15609 24 12.1249 24C17.0938 24 21.1347 19.9591 21.1347 14.9903C21.1347 11.442 18.7831 8.44173 16.2934 5.2658Z"
                      fill="#2B8CD9" />
                    <path
                      d="M15.125 8C13.8967 6.43381 13.7962 2.08087 12.7721 0.343495C12.5019 -0.114498 11.748 -0.114498 11.4793 0.343495C10.4536 2.08087 9.18478 3.69961 7.95645 5.2658C5.46677 8.44173 3.11523 11.442 3.11523 14.9903C3.11523 19.9591 7.15609 24 12.1249 24C17.0938 24 17.625 17 17.625 17C17.625 13.4517 17.6147 11.1759 15.125 8Z"
                      fill="#39A3F8" />
                  </g>
                  <defs>
                    <clipPath id="clip0_4355_17382">
                      <rect width="24" height="24" fill="white" transform="translate(0.125)" />
                    </clipPath>
                  </defs>
                </svg>
              </div>
              Pengajuan Absensi
            </a>
          </li> --}}

          <li>
            <a href="{{ url('/my-profile') }}">
              <div class="icon-box bg_color_8">
                <img src="/myhr/images/menu/test-account-48.png" width="25px" height="24px" alt="Profil"
                  style="width: 25px;">
              </div>
              Profile
            </a>
          </li>

          <li>
            <a href="{{ url('/my-profile/edit-password') }}">
              <div class="icon-box bg_color_5">
                <img src="/myhr/images/menu/lock-48.png" width="25px" height="24px" alt="Ganti PIN"
                  style="width: 25px;">
              </div>
              Ganti PIN
            </a>
          </li>

          <li>
            <a href="{{ url('/logout') }}" onclick="return confirm('Are You Sure?')">
              <div class="icon-box bg_color_7">
                <img src="/myhr/images/menu/logout-48.png" width="25px" height="24px" alt="Logout" style="width: 25px;">
              </div>
              Logout
            </a>
          </li>

        </ul>
      </div>
    </div>
  </div>





  <script type="text/javascript" src="{{ url('/myhr/javascript/jquery.min.js') }}"></script>
  <script type="text/javascript" src="{{ url('/myhr/javascript/bootstrap.min.js') }}"></script>
  <script type="text/javascript" src="{{ url('/myhr/javascript/swiper-bundle.min.js') }}"></script>
  <script type="text/javascript" src="{{ url('/myhr/javascript/swiper.js') }}"></script>
  <script type="text/javascript" src="{{ url('/myhr/javascript/main.js') }}"></script>

</body>

</html>