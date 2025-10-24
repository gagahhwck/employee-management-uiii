@extends('layouts.layoutMaster')
@section('title', lang('Employee Personal Data'))


@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')
<style>
  .profile-pic {
    width: 150px; /* adjust as needed */
    height: 150px; /* adjust as needed */
    border-radius: 50%;
    object-fit: cover;
    object-position: top;
  }

  .radius-10 {
    border-radius: 10px;
  }
</style>
@endsection

@section('page-script')
<script>
  $(document).ready(function() {
    let employeeIdentity = @json($employeeIdentifyNumber);

    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

    // ==========================
    // RENDER FUNCTIONS
    // ==========================
    function renderLecturer(p) {
      let $output;
      if (p.photo_url) {
        $output = `<img src="${p.photo_url}" alt="Avatar" class="profile-pic">`;
      } else {
        let states = ['success','danger','warning','info','dark','primary','secondary'];
        let $state = states[Math.floor(Math.random() * states.length)];
        let initials = (p.fullname?.match(/\b\w/g) || [])
          .join('')
          .toUpperCase()
          .slice(0, 2);

        $output = `
          <span class="avatar-initial profile-pic bg-label-${$state} d-flex align-items-center justify-content-center"
                style="width:150px;height:150px;font-size:2rem;">
            ${initials}
          </span>`;
      }

      $('.profile-pic').parent().html($output);

      $('.fullname').text([p.fronttitle, p.name, p.backtitle].filter(Boolean).join(' '));
      $('.employee-number').text(p.identify_number ?? '-');
      $('.employee-position').text(p.positionname ?? '-');
      $('.employee-delegation').text(
        p.position_delegation_history
          ? `${p.position_delegation_history.position_type.abbreviation} - ${p.position_delegation_history.position.detail_name}`
          : '-'
      );
      $('.employee-status-name').text(p.employee_status ?? '-');
      $('.employment-period').text(p.lamakerja ?? '-');
      $('.employee-age').text(p.age ? p.age + ` {{ lang('Years') }}` : '-');
      $('.employee-education').text(
        p.education_history
          ? `${p.education_history.school.name} - ${p.education_history.education_program.program_name.toUpperCase()}`
          : '-'
      );

      $('.cv-link').attr('href', '/employee-data/cv-employee/' + p.identity_card_number);
      $('.edit-link').attr('href', '/data-pegawai/edit/' + p.identity_card_number);
    }

    function renderPositionHistory(data) {

    }

    function renderEducationHistory(data) {

    }

    function renderEmploymentRankFunctionHistory(data) {
      $('.inpassing').text(data.employmentrankname ?? '-');
    }


    // ==========================
    // FETCH FUNCTIONS (RETURN PROMISE)
    // ==========================
    function fetchLecturer() {
      let url = "{{ config('api.ema') }}" + '/77a5b48a29591d1639eb4d02ed7fc07b/' + employeeIdentity; // GetEmployee
      return $.getJSON(url)
        .done(res => console.log('Lecturer:', res))
        .fail(err => console.error('Lecturer:', err));
    }

    function fetchPositionHistory() {
      let url = "{{ config('api.ema') }}" + '/54a1ed72613fe023c6d66921ee66844f/1/' + employeeIdentity; // GetEmployeePositionHistory
      return $.getJSON(url)
        .done(res => console.log('Position History:', res))
        .fail(err => console.error('Position History:', err));
    }

    function fetchEducationHistory() {
      let url = "{{ config('api.ema') }}" + '/2e029f22248e8141d6cdb669198d51be/' + employeeIdentity + '/0/0/0/1/0/1'; // GetEmployeeEducationHistory
      return $.getJSON(url)
        .done(res => console.log('Education History:', res))
        .fail(err => console.error('Education History:', err));
    }

    function fetchLecturerCode()
    {
      let url = "{{ config('api.ema') }}" + '/b2f46c462f2755c4362d2db4822fea6a/' + employeeIdentity; // GetEmployeeLecturerCode
      return $.getJSON(url)
        .done(res => console.log('Lecturer Code:', res))
        .fail(err => console.error('Lecturer Code:', err));
    }

    function fetchEmploymentStatusHistories()
    {
      let url = "{{ config('api.ema') }}" + '/d07209edfe3cc7eff70dee0985469658/' + employeeIdentity; // GetEmploymentStatusHistory loop table
      return $.getJSON(url)
        .done(res => console.log('Employment Status Histories:', res))
        .fail(err => console.error('Employment Status Histories:', err));
    }

    function fetchEmploymentStatusHistory()
    {
      let url = "{{ config('api.ema') }}" + '/d07209edfe3cc7eff70dee0985469658/' + employeeIdentity + '/0/1'; // GetEmploymentStatusHistory
      return $.getJSON(url)
        .done(res => console.log('Employment Status History:', res))
        .fail(err => console.error('Employment Status History:', err));
    }

    function fetchEmploymentFunctionHistory()
    {
      let url = "{{ config('api.ema') }}" + '/97e741e5c02ee4098ed4cf5c5cabbd01/' + employeeIdentity + '/0/1'; // GetEmploymentFunctionHistory
      return $.getJSON(url)
        .done(res => console.log('Employment Function History:', res))
        .fail(err => console.error('Employment Function History:', err));
    }

    function fetchEmploymentRankFunctionHistory()
    {
      let url = "{{ config('api.ema') }}" + '/af242c955b79a62d78df57ea84168e42/' + employeeIdentity + '/0/1'; // GetEmploymentRankFunctionHistory
      return $.getJSON(url)
        .done(res => console.log('Employment Rank Function History:', res))
        .fail(err => console.error('Employment Rank Function History:', err));
    }

    // ==========================
    // INIT PAGE
    // ==========================
    function initEmployeePage() {
      showLoading();

      Promise.allSettled([
        fetchLecturer(),
        fetchPositionHistory(),
        fetchEducationHistory(),
        // fetchLecturerCode(),
        fetchEmploymentStatusHistories(),
        fetchEmploymentStatusHistory(),
        fetchEmploymentFunctionHistory(),
        fetchEmploymentRankFunctionHistory()
      ])
      .then(results => {
        // Lecturer
        if (results[0].status === 'fulfilled') {
          renderLecturer(results[0].value.Data[0]);
        } else {
          console.warn('Lecturer gagal diambil:', results[0].reason);
        }

        // Position History
        if (results[1].status === 'fulfilled') {
          renderPositionHistory(results[1].value.Data);
        } else {
          console.warn('Position History gagal diambil:', results[1].reason);
        }

        // Education History
        if (results[2].status === 'fulfilled') {
          renderEducationHistory(results[2].value.Data);
        } else {
          console.warn('Education History gagal diambil:', results[2].reason);
        }

        // Employment Rank Function History
        if (results[6].status === 'fulfilled') {
          renderEmploymentRankFunctionHistory(results[6].value.data[0]);
        } else {
          console.warn('Employment Rank Function History gagal diambil:', results[6].reason);
        }
      })
      .finally(() => {
        hideLoading();
      });
    }


    // ==========================
    // AUTO RUN
    // ==========================
    $(document).ready(function() {
      initEmployeePage();
    });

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
      <a href="{{ route('lecturer-data') }}">{{ lang('Lecturer Data') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Lecturer Status') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <div class="row mb-5">
      <div class="col-md-2 text-center">
        <img src="" alt="" class="img-fluid profile-pic">
      </div>
      <div class="col-md-6">
        <p class="fs-3 fw-bold mb-0 fullname"></p>
        <p class="mb-0 employee-number"></p>
        <p class="mb-0 employee-position"></p>
        <p class="mb-0 employee-delegation"></p>
        <div class="row mb-2">
          <div class="col">
            <div class="d-inline-block employee-status-name"></div>
          </div>
        </div>
        <p class="employment-period"></p>
      </div>
    </div>
    <hr>
    <div class="d-flex justify-content-between px-5 py">
      <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Years') }}">
        <i class="fa-solid fa-cake-candles fa-2xl"></i>
        <p class="fs-normal my-2 employee-age"></p>
      </div>
      <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Last Education') }}">
        <i class="fa-solid fa-user-graduate fa-2xl"></i>
        <p class="fs-normal my-2 employee-education"></p>
      </div>
      <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Academic Position') }}">
        <i class="fa-solid fa-handshake fa-2xl"></i>
        <p class="fs-normal my-2 academic-position"></p>
      </div>
      <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Inpassing') }}">
        <i class="fa-solid fa-ranking-star fa-2xl"></i>
        <p class="fs-normal my-2 inpassing"></p>
      </div>
      <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Lecturer Card') }}">
        <i class="fa-solid fa-id-card fa-2xl"></i>
        <p class="fs-normal my-2 lecturer-card"></p>
      </div>
    </div>
    <hr class="border-bottom border-1">
    <div>
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#employee-classification-details">{{ lang('Employee Classification Details') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#academic-position">{{ lang('Academic Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#inpassing-promotion">{{ lang('Inpassing and Promotion') }}</button>
        </li>
      </ul>
      <div class="tab-content">
        <div class="tab-pane fade show active" id="employee-classification-details" role="tabpanel">
          {{-- @include('content.employees.tabs.personal-data') --}}
        </div>
        <div class="tab-pane fade" id="academic-position" role="tabpanel">
          {{-- @include('content.employees.tabs.contact-data') --}}
        </div>
        <div class="tab-pane fade" id="inpassing-promotion" role="tabpanel">
          {{-- @include('content.employees.tabs.education-data') --}}
        </div>
      </div>
    </div>
  </div>
</div>


<div id="loadingOverlay"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
  <div style="position:relative; top:40%;">
    <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="200">
  </div>
</div>
@endsection
