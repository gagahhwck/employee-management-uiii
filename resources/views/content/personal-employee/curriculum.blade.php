@extends('layouts.layoutMaster')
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
<script>
  $(document).ready(function() {
    console.log('hallo world');
    
  });
</script>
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
        <a href="{{ route('employee-data.personal') }}" class="btn btn-info" data-bs-toggle="tooltip" title="{{ lang('Detail') }}"><i class="fa-solid fa-circle-info"></i></a>
        <a href="{{ route('data-pribadi-pegawai.edit', $personal->employee_identity_number) }}" class="btn btn-warning" data-bs-toggle="tooltip" title="{{ lang('Edit') }}"><i class="fa-solid fa-gear"></i></a>
        <button class="btn btn-secondary" id="print-cv" data-bs-toggle="tooltip" title="{{ lang('Print') }}"><i class="fa-solid fa-print"></i></button>
      </div>
    </div>
  </div>
  <div class="card-body">
    <div class="row" id="curriculum-vitae">
      <div class="col-md-4">
        <div class="rounded p-3" style="background-color:#003B5C !important;">
          <div class="mb-3">
            <img src="{{ $personal->photo_url }}" alt="photo profile" style="max-width: 100%; height: auto;">
          </div>
          <div class="text-white">
            <h5 class="text-center border-bottom border-2 border-white text-white p-1" style="text-transform:uppercase">{{ lang('About Me') }}</h5>
            <div>
              <p style="text-align: justify;"></p>
            </div>
            <div>
              {!! $personal->gender == 'MALE' ? '<i class="me-2 fa-solid fa-mars"></i>' : '<i class="me-2 fa-solid fa-venus"></i>' !!}
              <span>{{ $personal->gender }}</span>
            </div>
            <div>
              <i class="me-2 fa-solid fa-location-dot"></i>
              <span>{{ $personal->birthplace.', '.date('d F Y', strtotime($personal->birthdate)) }}</span>
            </div>
            <div>
              <i class="me-2 fa-solid fa-cake-candles"></i>
              <span>{{ $personal->age.' '.lang('Year') }}</span>
            </div>
            <div class="mb-3">
              <i class="me-2 fa-solid fa-map-location-dot"></i>
              <span>{{ $address->address.' '.$address->city_region_name.' '.$address->postal_code }}</span>
            </div>
            <div class="mb-3">
              <p class="mb-0">{{ lang('Nationality') }} :</p>
              <div class="d-flex">
                @forelse ($nationalities->Data as $nationality)
                  <span class="badge bg-white text-dark">{{ $nationality->nationality_name }}</span>
                @empty
                  <span class="badge bg-white text-dark">-</span>
                @endforelse
              </div>
            </div>
            <div class="mb-3">
              <p class="mb-0">{{ lang('Ethnic') }} :</p>
              <div class="d-flex">
                @forelse ($ethnics->Data as $ethnic)
                  <span class="badge bg-white text-dark">{{ $ethnic->ethnic_name }}</span>
                @empty
                  <span class="badge bg-white text-dark">-</span>
                @endforelse
              </div>
            </div>
          </div>
          {{-- Work --}}
          <div class="text-white">
            <h5 class="text-center border-bottom border-2 border-white text-white p-1" style="text-transform:uppercase">{{ lang('Work') }}</h5>
            <div class="mb-3">
              <p class="mb-0">NRP :</p>
              <span>{{ $personal->employment_status_history->employee_identify_number }}</span>
            </div>
            <div class="mb-3">
              <p>NITK :</p>
              <span>{{ $personal->employment_status_history->civil_servant_number ?? '-' }}</span>
            </div>
            <div class="mb-3">
              <p class="mb-0" style="text-transform:uppercase">{{ lang('Employment Status') }} :</p>
              <span>{{ $personal->employment_status_history?->employment_category?->detail_name ?? '-' }}</span>
            </div>
            <div class="mb-3">
              <p class="mb-0" style="text-transform:uppercase">{{ lang('Employment Classification Detail') }} :</p>
              <span>{{ $personal->employment_status_history?->employment_status?->detail_name ?? '-' }}</span>
            </div>
            <div class="mb-3">
              <p class="mb-0" style="text-transform:uppercase">{{ lang('Position') }} :</p>
              <span>{{ $personal->position_history->position->detail_name }}</span>
            </div>
            <div class="mb-3">
              <p class="mb-0" style="text-transform:uppercase">{{ lang('Functional Position') }} :</p>
              <span>{{ $personal->position_functional_history?->position?->detail_name ?? '-' }}</span>
            </div>
          </div>
          {{-- Contact --}}
          <div class="text-white">
            <h5 class="text-center border-bottom border-2 border-white text-white p-1" style="text-transform:uppercase">{{ lang('Contact') }}</h5>
            {{-- <div>
              <i class="me-2 fa-solid fa-phone"></i>
              <span>081315837004</span>
            </div> --}}
            @foreach ($personal->contacts as $item)
            <div>
              <i class="me-2 fa-solid fa-envelope"></i>
              <span>{{ $item->account_value }}</span>
            </div>
            @endforeach
          </div>
        </div>
      </div>
      <div class="col-md-8">
        <h3 class="mb-2 text-dark">{{ $personal->front_title.' '.$personal->fullname.' '.$personal->back_title }}</h3>
        <h3>{{ $personal->employment_status_history->employment_status->employment_type->detail_name }}</h3>
        {{-- education --}}
        <div>
          <div>
            <h5 class="border-bottom border-3 border-dark text-dark" style="text-transform:uppercase">{{ lang('Education') }}</h5>
          </div>
          <ul>
            @foreach ($personal->education_histories as $education)
            <li>
              <div class="d-flex justify-content-between">
                <span>{{ $education->school->name }}</span>
                <span>{{ date('d F Y', strtotime($education->start_date)) .' - '. date('d F Y', strtotime($education->end_date)) }}</span>
              </div>
              <p class="mb-0">{{ $education->school?->city_region?->name ?? '-' }}</p>
              <p class="mb-0">{{ $education->education_program->program_name.' | '.$education->final_score }}</p>
            </li>
            @endforeach
          </ul>
        </div>
        {{-- work experiance --}}
        <div>
          <div>
            <h5 class="border-bottom border-3 border-dark text-dark" style="text-transform:uppercase">{{ lang('Work Experience') }}</h5>
          </div>
          <ul>
            @foreach ($personal->positions as $position)
            <li>
              <div class="d-flex justify-content-between">
                <span>{{ $position->detail_name }}</span>
                <span>{{ date('d F Y', strtotime($position->start_date)) .' - '. ($position->end_date ? date('d F Y', strtotime($position->end_date)) : lang('Now')) }}</span>
              </div>
            </li>
            @endforeach
          </ul>
        </div>
        {{-- reward --}}
        <div>
          <div>
            <h5 class="border-bottom border-3 border-dark text-dark" style="text-transform:uppercase">{{ lang('Reward') }}</h5>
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
            <h5 class="border-bottom border-3 border-dark text-dark" style="text-transform:uppercase">{{ lang('Training').' '.lang('Certification') }}</h5>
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
            <h5 class="border-bottom border-3 border-dark text-dark" style="text-transform:uppercase">{{ lang('Skills') }}</h5>
          </div>
          <p>-</p>
        </div>
      </div>
    </div>
  </div>
  <div class="card-footer">
    <p class="text-center">
      {{ lang('With this CV, I work well and responsibly at the Indonesian International Islamic University') }} (UIII) {{ $personal->position_history ? lang('As').' '.ucwords(strtolower($personal->position_history->position->detail_name)) : '' }}. copyright &copy; 2024
    </p>
  </div>
</div>
@endsection
