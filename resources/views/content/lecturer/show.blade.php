@extends('layouts.layoutMaster')
@section('title', lang('Lecturer Status'))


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

  .stepper-wrapper {
  display: flex;
  align-items: center;
  justify-content: center;
}

.stepper-item {
  display: flex;
  align-items: center;
  gap: 8px;
  color: #adb5bd;
  font-weight: 500;
}

.stepper-item.active {
  color: #003B5C;
}

.step-counter {
  width: 32px;
  height: 32px;
  border-radius: 50%;
  background: #dee2e6;
  color: #495057;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 600;
}

.stepper-item.active .step-counter {
  background: #003B5C;
  color: #fff;
}

.stepper-arrow {
  margin: 0 15px;
  color: #adb5bd;
}

</style>
@endsection

@section('page-script')
<script>
    let employeeIdentity = @json($employeeIdentifyNumber);
    let currentStep = 1;
    let employeeType = '';
    let employeeStatus = '';

    // ========================== STEPPER FUNCTION ==========================
    function initStepper(container, options = {}) {
      const $container = $(container);
      const $form = $container.find('form');
      const totalSteps = $container.find('.step').length;
      let currentStep = options.startStep || 1;

      function showStep(step) {
        $container.find('.step').addClass('d-none');
        $container.find(`.step-${step}`).removeClass('d-none');

        $container.find('.btn-prev').toggleClass('d-none', step === 1);
        $container.find('.btn-next').toggleClass('d-none', step === totalSteps);
        $container.find('.btn-submit').toggleClass('d-none', step !== totalSteps);

        // Indicator
        $container.find('.stepper-item').each(function () {
          const s = $(this).data('step');
          $(this)
            .toggleClass('active', s === step)
            .toggleClass('completed', s < step);
        });

        currentStep = step;
      }

      // NEXT
      $container.on('click', '.btn-next', function () {
        if ($form[0].checkValidity()) {
          showStep(currentStep + 1);
        } else {
          $form[0].reportValidity();
        }
      });

      // PREV
      $container.on('click', '.btn-prev', function () {
        showStep(currentStep - 1);
      });

      showStep(currentStep);
    }

    initStepper('#classificationModal');
    // ========================== END STEPPER FUNCTION ==========================

    // ========================== LOADING FUNCTIONS ==========================
    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }
    // ========================== END LOADING FUNCTIONS ==========================

    // ==========================
    // RENDER FUNCTIONS
    // ==========================
    function renderLecturer(p) {
      employeeType = p.employment_type_id;
      employeeStatus = p.employee_status_id;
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
      $('#addClassificationData').data('identity_number', p.employee_identity_number).data('identify_number', p.identify_number).data('name', p.name);
    }

    function renderPositionHistory(data) {
      
    }

    function renderEducationHistory(data) {

    }

    function renderEmploymentRankFunctionHistory(data) {
      $('.inpassing').text(data.employmentrankname ?? '-');
    }

    function renderEmploymentStatusHistories(res) {
      $('#classificationTable').DataTable({
        destroy: true,
        processing: false,
        serverSide: false,
        searching: true,
        data: res.data,
        columns: [
          {data: null, title: '{{ lang("No") }}', render: (data, type, row, meta) => meta.row + 1},
          {data: 'employmentstatusname', title: '{{ lang("Employee Classification Details") }}'},
          {data: 'employmentcategoryname', title: '{{ lang("Employee Status") }}'},
          {data: 'startdate', title: '{{ lang("Start Date") }}', render:
            (data) => data ? new Date(data).toLocaleDateString('id-ID') : ''
          },
          {data: 'duration', title: '{{ lang("Duration") }}'},
          {data: 'approvalstatus', title: '{{ lang("Approval Status") }}', render:
            (data) => {
              let badgeClass = 'bg-secondary';
              let text = '{{ lang("New Submission") }}';
              if (data === "1") badgeClass = 'bg-success' , text = '{{ lang("Approved") }}';
              else if (data === null) badgeClass = 'bg-warning', text = '{{ lang("New Submission") }}';
              else if (data === "0") badgeClass = 'bg-danger', text = '{{ lang("Rejected") }}';
              return `<span class="badge ${badgeClass}">${text}</span>`;
            }
          },
          {data: null, title: '{{ lang("Actions") }}', render:
            (data, type, row) => `
              <button class="btn editClassificationData"><i class="text-warning fas fa-pen-to-square"></i></button>
            `
          }
        ]
      });
    }

    function renderEmploymentAcademicHistories(res){
      $('#academicTable').DataTable({
        destroy: true,
        processing: false,
        serverSide: false,
        searching: true,
        data: res.data,
        columns: [
          {data: null, title: '{{ lang("No") }}', render: (data, type, row, meta) => meta.row + 1},
          {data: 'employmentfunctionname', title: '{{ lang("Academic Position") }}'},
          {data: 'startdate', title: '{{ lang("Work Start Date") }}', render:
            (data) => data ? new Date(data).toLocaleDateString('id-ID') : ''
          },
          {data: 'duration', title: '{{ lang("Duration") }}'},
          {data: 'functionalpromotion', title: '{{ lang("Functional Promotion") }}'},
          {data: 'approvalstatus', title: '{{ lang("Approval Status") }}', render:
            (data) => {
              let badgeClass = 'bg-secondary';
              let text = '{{ lang("Active") }}';
              if (data === true) badgeClass = 'bg-success' , text = '{{ lang("Approved") }}';
              else if (data === null) badgeClass = 'bg-warning', text = '{{ lang("New Submission") }}';
              else if (data === false) badgeClass = 'bg-danger', text = '{{ lang("Rejected") }}';
              return `<span class="badge ${badgeClass}">${text}</span>`;
            }
          },
          {data: 'activestatus', title: '{{ lang("Active Status") }}', render:
            (data) => {
              let badgeClass = 'bg-secondary';
              let text = '{{ lang("Unknown") }}';
              if (data === true) badgeClass = 'bg-success', text = '{{ lang("Active") }}';
              else if (data === null) badgeClass = 'bg-warning' , text = '{{ lang("Pending") }}';
              else if (data === false) badgeClass = 'bg-danger' , text = '{{ lang("Inactive") }}';
              return `<span class="badge ${badgeClass}">${data}</span>`;
            }
          },
          {data: null, title: '{{ lang("Actions") }}', render:
            (data, type, row) => `
              <button class="btn"><i class="text-warning fas fa-pen-to-square"></i></button>
            `
          }
        ]
      });
    }

    function renderEmploymentInpassingHistories(res){
      $('#inpassingTable').DataTable({
        destroy: true,
        processing: false,
        serverSide: false,
        searching: true,
        data: res.data,
        columns: [
          {data: null, title: '{{ lang("No") }}', render: (data, type, row, meta) => meta.row + 1},
          {data: 'employmentrankname', title: '{{ lang("Inpassing and Rank") }}'},
          {data: 'startdate', title: '{{ lang("Start Date") }}', render:
            (data) => data ? new Date(data).toLocaleDateString('id-ID') : ''
          },
          {data: 'duration', title: '{{ lang("Duration") }}'},
          {data: 'rankpromotion', title: '{{ lang("Class Promotion") }}'},
          {data: 'approvalstatus', title: '{{ lang("Approval Status") }}', render:
            (data) => {
              let badgeClass = 'bg-secondary';
              let text = '{{ lang("New Submission") }}';
              if (data === "1") badgeClass = 'bg-success' , text = '{{ lang("Approved") }}';
              else if (data === null) badgeClass = 'bg-warning', text = '{{ lang("New Submission") }}';
              else if (data === "0") badgeClass = 'bg-danger', text = '{{ lang("Rejected") }}';
              return `<span class="badge ${badgeClass}">${text}</span>`;
            }
          },
          {data: null, title: '{{ lang("Actions") }}', render:
            (data, type, row) => `
              <button class="btn"><i class="text-warning fas fa-pen-to-square"></i></button>
            `
          }
        ]
      });
    }


    // ==========================
    // FETCH FUNCTIONS (RETURN PROMISE)
    // ==========================
    function fetchLecturer() {
      let url = "{{ config('api.ema') }}" + '/77a5b48a29591d1639eb4d02ed7fc07b/' + employeeIdentity; // GetEmployee
      return $.getJSON(url).fail(err => console.error('Lecturer:', err));
    }

    function fetchPositionHistory() {
      let url = "{{ config('api.ema') }}" + '/54a1ed72613fe023c6d66921ee66844f/1/' + employeeIdentity; // GetEmployeePositionHistory
      return $.getJSON(url).fail(err => console.error('Position History:', err));
    }

    function fetchEducationHistory() {
      let url = "{{ config('api.ema') }}" + '/2e029f22248e8141d6cdb669198d51be/' + employeeIdentity + '/0/0/0/1/0/1'; // GetEmployeeEducationHistory
      return $.getJSON(url).fail(err => console.error('Education History:', err));
    }

    function fetchEmploymentStatusHistories()
    {
      let url = "{{ config('api.ema') }}" + '/d07209edfe3cc7eff70dee0985469658/' + employeeIdentity; // GetEmploymentStatusHistory loop table
      return $.getJSON(url).fail(err => console.error('Employment Status Histories:', err));
    }

    function fetchEmploymentStatusHistory()
    {
      let url = "{{ config('api.ema') }}" + '/d07209edfe3cc7eff70dee0985469658/' + employeeIdentity + '/0/1'; // GetEmploymentStatusHistory
      return $.getJSON(url).fail(err => console.error('Employment Status History:', err));
    }

    function fetchEmploymentFunctionalHistories()
    {
      let url = "{{ config('api.ema') }}" + '/97e741e5c02ee4098ed4cf5c5cabbd01/' + employeeIdentity; // GetEmploymentFunctionHistory loop table
      return $.getJSON(url).fail(err => console.error('Employment Functional Histories:', err));
    }

    function fetchEmploymentFunctionHistory()
    {
      let url = "{{ config('api.ema') }}" + '/97e741e5c02ee4098ed4cf5c5cabbd01/' + employeeIdentity + '/0/1'; // GetEmploymentFunctionHistory
      return $.getJSON(url).fail(err => console.error('Employment Function History:', err));
    }

    function fetchEmploymentRankFunctionHistory()
    {
      let url = "{{ config('api.ema') }}" + '/af242c955b79a62d78df57ea84168e42/' + employeeIdentity + '/0/1'; // GetEmploymentRankFunctionHistory
      return $.getJSON(url).fail(err => console.error('Employment Rank Function History:', err));
    }

    function fetchEmploymentInpassingHistories()
    {
      let url = "{{ config('api.ema') }}" + '/af242c955b79a62d78df57ea84168e42/' + employeeIdentity; // GetEmploymentRankFunctionHistory loop table
      return $.getJSON(url).fail(err => console.error('Employment Rank Function Histories:', err));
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
        fetchEmploymentStatusHistories(),
        fetchEmploymentFunctionalHistories(),
        fetchEmploymentStatusHistory(),
        fetchEmploymentFunctionHistory(),
        fetchEmploymentRankFunctionHistory(),
        fetchEmploymentInpassingHistories()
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

        // Employment Status Histories
        if (results[3].status === 'fulfilled') {
          renderEmploymentStatusHistories(results[3].value);
        } else {
          console.warn('Employment Status Histories gagal diambil:', results[3].reason);
        }

        if (results[4].status === 'fulfilled') {
          renderEmploymentAcademicHistories(results[4].value);
        } else {
          console.warn('Employment Academic Histories gagal diambil:', results[4].reason);
        }

        if (results[5].status === 'fulfilled') {
          console.log('Employment Status History:', results[5].value.data[0]);
          $('#lastEmploymentStatusHistoryId').val(results[5].value.data[0]?.employmentstatushistoryid);
        } else {
          console.warn('Employment Status History gagal diambil:', results[5].reason);
        }

        // Employment Rank Function History
        if (results[7].status === 'fulfilled') {
          renderEmploymentRankFunctionHistory(results[7].value.data[0]);
        } else {
          console.warn('Employment Rank Function History gagal diambil:', results[7].reason);
        }

        // employment rank histories
        if (results[8].status === 'fulfilled') {
          renderEmploymentInpassingHistories(results[8].value);
        } else {
          console.warn('Employment Inpassing Histories gagal diambil:', results[8].reason);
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

      $('#selectClassificationDetails').select2(data_select2({
        placeholder: "{{ lang('Employee Classification Details') }}",
        dropdownParent: $('#classificationModal'),
        url: "{{ config('api.ema') }}" + '/b26a98ce2dcf27a19d94ffc201d1b328/0/0/1',
        callback: (response) => response.data.map(item => ({
          id: item.id,
          text: item.name
        }))
      }));
  
      $('#selectEmployeeStatus').select2(data_select2({
        placeholder: "{{ lang('Employee Status') }}",
        dropdownParent: $('#classificationModal'),
        url: "{{ config('api.ema') }}" + '/d71df24d732f13050f0b2b3fab395786',
        callback: (response) => response.data.map(item => ({
          id: item.id,
          text: item.name
        }))
      }));

      $('#addClassificationData').click(function(){
        const identityNumber = $(this).data('identity_number');
        const identifyNumber = $(this).data('identify_number');
        const employeeName = $(this).data('name');
        $('#employeeName').val(employeeName);
        $('#employeeNRP').val(identifyNumber);
        $('#identityNumber').val(identityNumber);
        $('#identityNumberClassification2').val(identityNumber);
        $('#selectEvidenceClassificationType').select2(data_select2({
          placeholder: "{{ lang('Evidence Type') }}",
          dropdownParent: $('#classificationModal'),
          url: "{{ config('api.ema') }}" + '/cc19f6e0694086f8288e60000159b80e/' + employeeType + '/0/' + employeeStatus,
          callback: (response) => response.data.map(item => ({
            id: item.docsubtypeid,
            text: item.docsubtypename
          }))
        }));
        $('#classificationModal').modal('show');
      });

      $(document).on('click', '.editClassificationData', function() {
        $('#classificationModal').modal('show');
      });

      $('#nextClassification').click(function() {
        const $form = $('.form-classification-1');
        const stepClassification1Url = $('[data-classification-stepper]').data('classification1-url');

        if ($('#lastEmploymentStatusHistoryId').val()) {
          $.ajax({
            url: "{{ config('api.ema') }}" + '/54cf91b5670fd7c3e85332beff4bbcbc',
            method: 'POST',
            data: {
              employmentstatushistoryid: $('#lastEmploymentStatusHistoryId').val(),
              activestatus: 0,
              enddate: new Date().toISOString().split('T')[0],
            },
            success: function (res) {
              toastr.info('Previous employment status history deactivated');  
            },
            error: function (xhr) {
              toastr.error(xhr.responseJSON?.message || 'Gagal menonaktifkan previous employment status history');
              $('#classificationModal').modal('hide');
            }
          })
        }

        $.ajax({
          url: "{{ config('api.ema') }}" + stepClassification1Url,
          method: 'POST',
          data: $form.serialize(),
          success: function (res) {
            toastr.success(res.message || 'Data berhasil disimpan');
            $('#employmentStatusHistoryId').val(res.employmentstatushistoryid);

            if (!$('.form-classification-2 input[name="employeeidentitynumber"]').length) {
              $('.form-classification-2').append(
                `<input type="hidden" name="employeeidentitynumber" value="${$('#identityNumber').val()}">`
              );
            }
          },
          error: function (xhr) {
            toastr.error(xhr.responseJSON?.message || 'Gagal menyimpan data');
          }
        });
      });

      $('#submitEvidenceClassification').click(function() {
        const $form = $('.form-classification-2')[0];
        const stepClassification2Url = $('[data-classification-stepper]').data('classification2-url');
        const formData = new FormData($form);

        $.ajax({
          url: "{{ config('api.ema') }}" + stepClassification2Url,
          method: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function (res) {
            docClassificationId = res.docid;
            $.ajax({
              url: "{{ config('api.ema') }}" + '/5c99d26b5320d28a5893593d34b244ee',
              method: 'POST',
              data: {
                docid: docClassificationId,
                employmentstatushistoryid: $('#employmentStatusHistoryId').val(),
              },
              success: function (res) {
                toastr.success(res.message || 'Data berhasil disimpan');
                $('#classificationModal').modal('hide');
                initEmployeePage();
              },
              error: function (xhr) {
                toastr.error(xhr.responseJSON?.message || 'Gagal menyimpan data');
              }
            })
          },
          error: function (xhr) {
            toastr.error(xhr.responseJSON?.message || 'Gagal menyimpan data');
          }
        });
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
          <div class="text-end">
            <button class="btn btn-maritime" id="addClassificationData"><i class="fas fa-plus"></i></button>
          </div>
          <table class="table table-bordered" id="classificationTable">
            <thead class="table-maritime"></thead>
          </table>
        </div>
        <div class="tab-pane fade" id="academic-position" role="tabpanel">
          <div class="text-end">
            <button class="btn btn-maritime" id="addAcademicData"><i class="fas fa-plus"></i></button>
          </div>
          <table class="table table-bordered" id="academicTable">
            <thead class="table-maritime"></thead>
          </table>
        </div>
        <div class="tab-pane fade" id="inpassing-promotion" role="tabpanel">
          <div class="text-end">
            <button class="btn btn-maritime" id="addInpassingData"><i class="fas fa-plus"></i></button>
          </div>
          <table class="table table-bordered" id="inpassingTable">
            <thead class="table-maritime"></thead>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="classificationModal" data-bs-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="title-classification">{{ lang('Add Employee Classification Details') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="stepper" data-classification-stepper
            data-classification1-url='/264e2674d0df7a97d6613775e5d50de4'
            data-classification2-url="/d0d381539195952bebe3518c56db64da">
          <div class="stepper-wrapper mb-3">
            <div class="stepper-item active" data-step="1">
              <div class="step-counter">1</div>
              <div class="step-name">{{ lang('Classification') }}</div>
            </div>
            <div class="stepper-arrow">
              <i class="fas fa-chevron-right"></i>
            </div>
            <div class="stepper-item" data-step="2">
              <div class="step-counter">2</div>
              <div class="step-name">{{ lang('Evidence') }}</div>
            </div>
          </div>

          <!-- STEP 1 -->
          <div class="step step-1">
            <form class="form-classification-1">
              @csrf
              <input type="hidden" name="employeeidentitynumber" id="identityNumber">
              <input type="hidden" name="employmentstatushistoryid" id="lastEmploymentStatusHistoryId">
              <div class="mb-2">
                <label class="form-label">{{ lang('Name') }}</label>
                <input type="text" class="form-control" name="" id="employeeName" disabled>
              </div>
              <div class="mb-2">
                <label class="form-label">
                  {{ lang('Employee Classification Details') }}
                  <span class="text-danger">*</span>
                </label>
                <select class="form-select" name="employmentstatusid" id="selectClassificationDetails"></select>
              </div>
              <div class="mb-2">
                <label class="form-label">
                  {{ lang('Employee Status') }}
                  <span class="text-danger">*</span>
                </label>
                <select class="form-select" name="employmentcategoryid" id="selectEmployeeStatus"></select>
              </div>
              <div class="row">
                <div class="col-md-4 mb-2">
                  <label class="form-label">{{ lang('NRP') }}</label>
                  <input type="text" class="form-control" name="employeeidentifynumber" id="employeeNRP" readonly>
                </div>
                <div class="col-md-4 mb-2">
                  <label class="form-label">{{ lang('Civil Servant NIP') }}</label>
                  <input type="text" class="form-control" name="civilservantnumber" placeholder="{{ lang('Enter Civil Servant NIP') }}">
                </div>
                <div class="col-md-4 mb-2">
                  <label class="form-label">{{ lang('NITK') }}</label>
                  <input type="text" class="form-control" name="instidentitynumber" placeholder="{{ lang('Enter NITK') }}">
                </div>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Work Start Date') }}<span class="text-danger">*</span></label>
                <input type="date" class="form-control" name="startdate" id="workStartDate">
              </div>
            </form>
          </div>
          <!-- STEP 2 -->
          <div class="step step-2 d-none">
            <form class="form-classification-2" enctype="multipart/form-data">
              @csrf
              <input type="hidden" name="employmentstatushistoryid" id="employmentStatusHistoryId">
              <input type="hidden" name="employeeidentitynumber" id="identityNumberClassification2">
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Title') }}<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="name" placeholder="{{ lang('Enter Title') }}">
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Number') }}<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="number" placeholder="{{ lang('Enter Number') }}">
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Type') }}<span class="text-danger">*</span></label>
                <select class="form-select" name="docsubtypemappingid" id="selectEvidenceClassificationType"></select>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Date') }}<span class="text-danger">*</span></label>
                <input type="date" class="form-control" name="start_date" id="evidenceDate">
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Description') }}</label>
                <textarea class="form-control" name="description" rows="3" placeholder="{{ lang('Enter Description') }}"></textarea>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Upload') }}</label>
                <input type="file" class="form-control" name="url" accept=".pdf,.doc,.docx">
              </div>
            </form>
          </div>
          <div class="d-flex justify-content-between mt-3">
            <button type="button" class="btn btn-secondary btn-prev d-none">{{ lang('Back') }}
            </button>
            <button type="button" class="btn btn-maritime btn-next" id="nextClassification">{{ lang('Next') }}
            </button>
            <button type="button" class="btn btn-success btn-submit d-none" id="submitEvidenceClassification">{{ lang('Submit') }}
            </button>
          </div>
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
