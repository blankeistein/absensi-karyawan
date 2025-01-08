@extends('templates.app')
@section('container')
<div class="card-secton">
  <div class="tf-container">
    <div class="tf-balance-box">
      <div class="balance">
        <div class="row">
          <div class="col-6 br-right">
            <div class="inner-left">
              <p>{{ $shift_karyawan->Shift->nama_shift ?? '-' }}</p>
              <h4>{{ auth()->user()->Lokasi->nama_lokasi }}</h4>
            </div>
          </div>
          <div class="col-6">
            <div class="inner-right">
              <p>Jam Kerja</p>
              <h3>
                <span>{{ $shift_karyawan->Shift->jam_masuk ?? '' }} -
                  {{ $shift_karyawan->Shift->jam_keluar ?? '' }}</span>
              </h3>
            </div>
          </div>
        </div>
      </div>
      <div class="wallet-footer">
        <ul class="d-flex justify-content-between align-items-center">
          <li class="wallet-card-item">
            <a href="{{ url('/absen') }}" class="fw_6 text-center">
              <img src="/myhr/images/menu/qr-48.png" width="32px" height="32px" alt="Payroll" style="width: 32px;">
              Absen
            </a>
          </li>
          <li class="wallet-card-item"><a class="fw_6" href="{{ url('/lembur') }}">
              <img src="/myhr/images/menu/hourglass-48.png" width="32px" height="32px" alt="Payroll"
                style="width: 32px;">
              Lembur
            </a>
          </li>
          <li class="wallet-card-item">
            <a href="{{ url('/payroll') }}" class="fw_6 text-center">
              <img src="/myhr/images/menu/money-48.png" width="32px" height="32px" alt="Payroll" style="width: 32px;">
              Payroll
            </a>
          </li>
        </ul>
      </div>
    </div>
  </div>

</div>

<div class="mt-5">
  <div class="tf-container">
    <div class="tf-title d-flex justify-content-between">
      <h3 class="fw_6">Layanan</h3>
    </div>
    <ul class="box-service mt-3">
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
            <img src="/myhr/images/menu/hourglass-48.png" width="25px" height="24px" alt="Lembur" style="width: 25px;">
          </div>
          Lembur
        </a>
      </li> --}}
      <li>
        <a href="{{ url('/my-profile/edit-password') }}">
          <div class="icon-box bg_service-6">
            <img src="/myhr/images/menu/lock-48.png" width="25px" height="24px" alt="Ganti PIN" style="width: 25px;">
          </div>
          Ganti PIN
        </a>
      </li>
      <li>
        <a href="{{ url('/menu') }}">
          <div class="icon-box bg_surface_color">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path
                d="M5.00012 7H2.00012C0.895522 7 0.00012207 6.1046 0.00012207 5V2C0.00012207 0.8954 0.895522 0 2.00012 0H5.00012C6.10472 0 7.00012 0.8954 7.00012 2V5C7.00012 6.1046 6.10472 7 5.00012 7ZM16.0001 3.5C16.0001 1.567 14.4331 0 12.5001 0C10.5671 0 9.00012 1.567 9.00012 3.5C9.00012 5.433 10.5671 7 12.5001 7C14.4331 7 16.0001 5.433 16.0001 3.5ZM16.0001 14V11C16.0001 9.8954 15.1047 9 14.0001 9H11.0001C9.89552 9 9.00012 9.8954 9.00012 11V14C9.00012 15.1046 9.89552 16 11.0001 16H14.0001C15.1047 16 16.0001 15.1046 16.0001 14ZM7.00012 14V11C7.00012 9.8954 6.10472 9 5.00012 9H2.00012C0.895522 9 0.00012207 9.8954 0.00012207 11V14C0.00012207 15.1046 0.895522 16 2.00012 16H5.00012C6.10472 16 7.00012 15.1046 7.00012 14Z"
                fill="url(#paint0_linear_4516_5717)" />
              <defs>
                <linearGradient id="paint0_linear_4516_5717" x1="12.8241" y1="-0.355" x2="2.90212" y2="16.83"
                  gradientUnits="userSpaceOnUse">
                  <stop stop-color="#FFF3B0" />
                  <stop offset="1" stop-color="#CA26FF" />
                </linearGradient>
              </defs>
            </svg>

          </div>
          Lainnya
        </a>
      </li>
    </ul>
  </div>
</div>
@endsection