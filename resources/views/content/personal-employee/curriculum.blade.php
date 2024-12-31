@extends('layouts/layoutMaster')
@section('title', lang('Curriculum Vitae'))

@section('vendor-style')

@endsection

@section('vendor-script')

@endsection

@section('page-style')
<style>
  .hrtext {
  display: flex;
  flex-direction: row;
  align-items: center;
  }
  .hrtext p {
    font-size: 30px;
    flex-grow: 0;
  }

  .headerhr {
    flex-grow: 1;
    height: 2px;
    margin: 0 0 10px 0.8rem;
    background-color: black;
  }
</style>
@endsection

@section('page-script')

@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Employee Data') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('employee-data.personal') }}">{{ lang('Employee Personal Data') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Curriculum Vitae') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="d-flex card-header justify-content-between align-items-baseline border-bottom border-dark mb-3">
    <div>
      <h5>{{ lang('Curriculum Vitae') }}</h5>
    </div>
    <div>
      <div class="input-group">
        <a href="{{ route('employee-data.personal') }}" class="btn btn-info"><i class="fa-solid fa-circle-info"></i></a>
        <a href="" class="btn btn-warning"><i class="fa-solid fa-gear"></i></a>
        <a href="" class="btn btn-secondary"><i class="fa-solid fa-print"></i></a>
      </div>
    </div>
  </div>
  <div class="card-body">
    <div class="row">
      <div class="col-md-4">
        <div class="rounded p-3" style="background-color:#003B5C !important;">
          <div class="mb-3">
            <img src="https://s3.eu-central-1.amazonaws.com/uploads.mangoweb.org/shared-prod/visegradfund.org/uploads/2021/08/placeholder-male.jpg" alt="" style="max-width: 100%; height: auto;">
          </div>
          {{-- About Me --}}
          <div class="text-white">
            <h5 class="text-center border-bottom border-2 border-white text-white p-1">ABOUT ME</h5>
            <div>
              <p style="text-align: justify;5"></p>
            </div>
            <div>
              {{-- <i class="me-2 fa-solid fa-venus"></i> --}}
              <i class="me-2 fa-solid fa-mars"></i>
              <span>MALE</span>
            </div>
            <div>
              <i class="me-2 fa-solid fa-location-dot"></i>
              <span>JAKARTA, 27 OCTOBER 1995</span>
            </div>
            <div>
              <i class="me-2 fa-solid fa-cake-candles"></i>
              <span>29 Year</span>
            </div>
            <div>
              <i class="me-2 fa-solid fa-map-location-dot"></i>
              <span>Jl. Krakatau III No.53, Depok Jawa Barat 16417</span>
            </div>
          </div>
          {{-- Work --}}
          <div class="text-white">
            <h5 class="text-center border-bottom border-2 border-white text-white p-1">WORK</h5>
            <div class="mb-3">
              <p class="mb-0">NRP:</p>
              <span>19951027220117</span>
            </div>
            <div class="mb-3">
              <p>NITK:</p>
              <span>-</span>
            </div>
            <div class="mb-3">
              <p class="mb-0">EMPLOYMENT STATUS:</p>
              <span>NON PNS</span>
            </div>
            <div class="mb-3">
              <p class="mb-0">EMPLOYMENT CLASSIFICATION:</p>
              <span>tendik</span>
            </div>
            <div class="mb-3">
              <p class="mb-0">POSITION:</p>
              <span>-</span>
            </div>
            <div class="mb-3">
              <p class="mb-0">FUNCTIONAL POSITION:</p>
              <span>-</span>
            </div>
          </div>
          {{-- Contact --}}
          <div class="text-white">
            <h5 class="text-center border-bottom border-2 border-white text-white p-1">CONTACT</h5>
            <div>
              <i class="me-2 fa-solid fa-phone"></i>
              <span>081315837004</span>
            </div>
            <div>
              <i class="me-2 fa-solid fa-envelope"></i>
              <span>gagahwicaksono95@gmail.com</span>
            </div>
            <div>
              <i class="me-2 fa-solid fa-envelope"></i>
              <span>gagah.wicaksono@uiii.ac.id</span>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-8">
        <h3 class="mb-0">Nur Alief Gagah Wicaksono</h3>
        <h3>Tenaga Kependidikan</h3>
        {{-- education --}}
        <div>
          <div>
            <h5 class="border-bottom border-3 border-dark text-dark">EDUCATION</h5>
          </div>
          <ul>
            <li>
              <div class="d-flex justify-content-between">
                <span>Universitas Gunadarma</span>
                <span>25 Januari 2018 - 25 Januari 2020</span>
              </div>
              <p class="mb-0">Depok</p>
              <p class="mb-0">Sistem Informasi | 3.14</p>
            </li>
          </ul>
        </div>
        {{-- work experiance --}}
        <div>
          <div>
            <h5 class="border-bottom border-3 border-dark text-dark">WORK EXPERIANCE</h5>
          </div>
          <ul>
            <li>
              <div class="d-flex justify-content-between">
                <span>Pelaksana Pada TI</span>
                <span>27 June 2022 - Now</span>
              </div>
            </li>
          </ul>
        </div>
        {{-- reward --}}
        <div>
          <div>
            <h5 class="border-bottom border-3 border-dark text-dark">REWARD</h5>
          </div>
          {{-- <ul>
            <li>
              <div class="d-flex justify-content-between">
                <span>Pelaksana Pada TI</span>
                <span>27 June 2022 - Now</span>
              </div>
            </li>
          </ul> --}}
          <p>-</p>
        </div>
        {{-- Training Certification --}}
        <div>
          <div>
            <h5 class="border-bottom border-3 border-dark text-dark">TRAINING CERTIFICATION</h5>
          </div>
          {{-- <ul>
            <li>
              <div class="d-flex justify-content-between">
                <span>Pelaksana Pada TI</span>
                <span>27 June 2022 - Now</span>
              </div>
            </li>
          </ul> --}}
          <p>-</p>
        </div>
        <div>
          <div>
            <h5 class="border-bottom border-3 border-dark text-dark">SKILLS</h5>
          </div>
          <p>-</p>
        </div>
      </div>
    </div>
  </div>
  <div class="card-footer">
    <p>
      Dengan CV ini saya bekerja dengan baik dan bertanggung jawab di Universitas Islam Internasional Indonesia (UIII) pada bagian Teknologi Informasi. Dan saya akan selalu berusaha untuk memberikan yang terbaik bagi Universitas Islam Internasional Indonesia (UIII). copyright &copy; 2024
    </p>
  </div>
</div>
@endsection
