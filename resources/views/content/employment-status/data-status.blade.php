@extends('layouts.layoutMaster')
@section('title', lang('Status Data'))

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
<script>
  function showLoading() {
    $('#loadingOverlay').fadeIn(200);
  }

  function hideLoading() {
    $('#loadingOverlay').fadeOut(200);
  }

  function fetchClassificationData(){
    let url = "{{ config('api.ema') }}" + '/b26a98ce2dcf27a19d94ffc201d1b328'; // GetEmploymentStatus
    return $.getJSON(url);
  }

  function fetchEmploymentFunction(){
    let url = "{{ config('api.ema') }}" + '/79663a73db8d080be13ee387c057585d'; // GetEmploymentFunction
    return $.getJSON(url);
  }

  function fetchEmploymentFunctional(){
    let url = "{{ config('api.ema') }}" + '/functional-category?include=functional_type'; // GetFunctionalCategory
    return $.getJSON(url);
  }

  function fetchInpassingPromotion(){
    let url = "{{ config('api.ema') }}" + '/06142ac7337f51ef376672a4ffc45338'; // GetEmploymentRankFunction
    return $.getJSON(url);
  }

  function resetModal(modalId) {
    const $modal = $(modalId);

    $modal.find('form').each(function () {
      this.reset();
    });

    $modal.find('select.select2').val(null).trigger('change');

    $modal.find('input[type="text"], input[type="number"], input[type="hidden"], textarea').val('');
    $modal.find('textarea').text('');
  }

  function initDataStatus(){
    showLoading();

    Promise.allSettled([
      fetchClassificationData(),
      fetchEmploymentFunction(),
      fetchEmploymentFunctional(),
      fetchInpassingPromotion()
    ]).then(results => {
      if (results[0].status === 'fulfilled') {
        renderClassification(results[0].value.data);
      } else {
        console.warn('Riwayat posisi gagal diambil:', results[0].reason);
      }
      if (results[1].status === 'fulfilled') {
        renderAcademicPosition(results[1].value.data);
      } else {
        console.warn('Fungsional gagal diambil:', results[1].reason);
      }
      if (results[2].status === 'fulfilled') {
        renderFunctionalPosition(results[2].value.data);
      } else {
        console.warn('Fungsional Kategori gagal diambil:', results[2].reason);
      }
      if (results[3].status === 'fulfilled') {
        renderInpassingPromotion(results[3].value.data);
      } else {
        console.warn('Golongan dan Ranking gagal diambil:', results[3].reason);
      }
    }).finally(() => {
      hideLoading();
    });
  }

  function initDataTable(selector, data) {

    const defaultOrderMap = {
      '#classificationDetails': [[1, 'asc']],
      '#academicPositions': [[1, 'asc']],
      '#functionalPositions': [[0, 'asc']],
      '#inpassingPromotions': [[1, 'asc']]
    };

    const addButtonLabelMap = {
      '#classificationDetails': 'Add Classification',
      '#academicPositions': 'Add Academic Position',
      '#functionalPositions': 'Add Functional Position',
      '#inpassingPromotions': 'Add Inpassing Promotion'
    };

    const columnMap = {
      '#classificationDetails': [
        { data: 'name', title: '{{ lang("Name") }}', render: d => d || '-' },
        { data: 'employeetypename', title: '{{ lang("Type") }}', render: d => d || '-' },
        { data: 'desc', title: '{{ lang("Description") }}', render: d => d || '-' },
        { data: null, title: '{{ lang("Active Status") }}', render: d => d.activestatus == '1' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Non Active</span>' },
        { data: null, title: '{{ lang("Actions") }}', render: r => {
          const classificationJson = JSON.stringify(r).replace(/'/g, '&#39;');
          return `<button class="btn btn-classification-detail" data-classification='${classificationJson}'><i class="text-warning fa-solid fa-pen-to-square"></i></button>`;
        }}
      ],
      '#academicPositions': [
        { data: 'id', visible: false },
        { data: 'name', title: '{{ lang("Name") }}', render: d => d || '-' },
        { data: 'employeetypename', title: '{{ lang("Employee Classification") }}', render: d => d || '-' },
        { data: null, title: '{{ lang("Active Status") }}', render: d => d.activestatus == '1' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Non Active</span>' },
        { data: null, title: '{{ lang("Actions") }}', render: r => {
          const academicJson = JSON.stringify(r).replace(/'/g, '&#39;');
          return `<button class="btn btn-academic-detail" data-academic='${academicJson}'><i class="text-warning fa-solid fa-pen-to-square"></i></button>`;
        }}
      ],
      '#functionalPositions': [
        { data: 'name', title: '{{ lang("Name") }}', render: d => d || '-' },
        { data: null, title: '{{ lang("Type") }}', render: d => (d.functional_type && d.functional_type.name) ? d.functional_type.name : '-' },
        { data: 'description', title: '{{ lang("Description") }}', render: d => d || '-' },
        { data: null, title: '{{ lang("Actions") }}', render: r => {
          const functionalJson = JSON.stringify(r).replace(/'/g, '&#39;');
          return `<button class="btn btn-functional-detail" data-functional='${functionalJson}'><i class="text-warning fa-solid fa-pen-to-square"></i></button>`;
        }}
      ],
      '#inpassingPromotions': [
        { data: 'rankname', title: '{{ lang("Rank Name") }}', render: d => d || '-' },
        { data: 'rankgroup', title: '{{ lang("Rank Group") }}', render: d => d || '-' },
        { data: 'employmentfunctionname', title: '{{ lang("Position") }}', render: d => d || '-' },
        { data: null, title: '{{ lang("Active Status") }}', render: d => d.rankactivestatus == '1' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Non Active</span>' },
        { data: null, title: '{{ lang("Actions") }}', render: r => {
          const inpassingJson = JSON.stringify(r).replace(/'/g, '&#39;');
          return `<button class="btn btn-inpassing-detail" data-inpassing='${inpassingJson}'><i class="text-warning fa-solid fa-pen-to-square"></i></button>`;
        }}
      ]
    };

    const order = defaultOrderMap[selector] || [[0, 'asc']];
    const columns = columnMap[selector] || [];
    const btnId = `btn-add-${selector.replace('#', '')}`;
    const btnLabel = addButtonLabelMap[selector] || 'Add New';

    // === Buat tombol Add jika belum ada ===
    if ($(`#${btnId}`).length === 0) {
      $(selector).before(`
        <div class="d-flex justify-content-end mb-3">
          <button id="${btnId}" class="btn btn-sm btn-success">
            <i class="fa-solid fa-plus"></i> ${btnLabel}
          </button>
        </div>
      `);
    }

    let table;
    if (!$.fn.DataTable.isDataTable(selector)) {
      table = $(selector).DataTable({
        autoWidth: true,
        data: data,
        columns: columns,
        order: order,
        dom: '<<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0">><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
        displayLength: 10,
        lengthMenu: [10, 25, 50, 75, 100],
        responsive: {
          details: {
            display: $.fn.dataTable.Responsive.display.modal({
              header: function (row) {
                const data = row.data();
                return 'Details of ' + (data['fullname'] ?? '');
              }
            }),
            type: 'column',
            renderer: function (api, rowIdx, columns) {
              const data = $.map(columns, function (col) {
                return col.title !== ''
                  ? `<tr data-dt-row="${col.rowIndex}" data-dt-column="${col.columnIndex}">
                      <td>${col.title}:</td>
                      <td>${col.data}</td>
                    </tr>`
                  : '';
              }).join('');
              return data ? $('<table class="table"/><tbody />').append(data) : false;
            }
          }
        }
      });
    } else {
      table = $(selector).DataTable();
      table.clear().rows.add(data).draw();
    }

    $(document).off('click', `#${btnId}`).on('click', `#${btnId}`, function () {
      if (selector === '#classificationDetails') {
        $('#statusName').val('');
        $('#statusDescription').text('');
        $('#employeeClassification').empty();
        $('#employmentStatus').val('');
        $('#salaryPercentage').val('');
        $('#detailPositionModalLabel').text('{{ lang("Add Employee Classification Details") }}');
        $('#classificationDetailModal').modal('show');
      } else if (selector === '#academicPositions') {
        showLoading();
        $('#academicId').val('');
        $('#academicName').val('');
        $('#academicEmployeeClassification').empty();
        $('#academicAbbreviation').val('');
        $('#academicDescription').val('');
        $('#academicEmploymentStatus').val('');
        $('#academicPositionModalLabel').text('{{ lang("Add Academic Position") }}');
        $.get("{{ config('api.ema') }}" + '/79663a73db8d080be13ee387c057585d/0/0/1', function(resFunction){
          hideLoading();
          const validTiers = resFunction.data.map(item => parseInt(item.tier)).filter(num => !isNaN(num));
          const maxTier = validTiers.length > 0 ? Math.max(...validTiers) : 0;
          const nextTier = maxTier + 1;
          $('#academicLevel').val(String(nextTier));
          $('#academicPositionModal').modal('show');
        });
      } else if (selector === '#functionalPositions') {
        $('#functionalName').val('');
        $('#functionalType').empty();
        $('#functionalDescription').val('');
        $('#functionalPositionModalLabel').text('{{ lang("Add Functional Position") }}');
        $('#functionalPositionModal').modal('show');
      } else if (selector === '#inpassingPromotions') {
        $('#inpassingPromotionId').val('');
        $('#inpassingRank').val('');
        $('#inpassingGroup').val('');
        $('#inpassingPosition').empty();
        $('#inpassingCreditScore').val('');
        $('#inpassingDescription').val('');
        $('#inpassingStatus').val('');
        $('#inpassingPromotionModalLabel').text('{{ lang("Add Inpassing Promotion") }}');
        $('#inpassingPromotionModal').modal('show');
      }
    });

    return table;
  }


  function renderClassification(c){
    let dt_classification = initDataTable('#classificationDetails', c);
  }

  function renderAcademicPosition(a){
    let dt_academic = initDataTable('#academicPositions', a);
  }

  function renderFunctionalPosition(f){
    let dt_functional = initDataTable('#functionalPositions', f);
  }

  function renderInpassingPromotion(i){
    let dt_inpassing = initDataTable('#inpassingPromotions', i);
  }

  $(document).on('click', '.btn-classification-detail', function(){
    resetModal('#classificationDetailModal');
    let EmploymentStatusData = $(this).data('classification');
    $('#classificationId').val(EmploymentStatusData.id);
    $('#statusName').val(EmploymentStatusData.name);
    $('#statusDescription').text(EmploymentStatusData.desc);
    $('#employeeClassification').append(new Option(EmploymentStatusData.employeetypename, EmploymentStatusData.employeetypeid, true, true)).trigger('change');
    $('#salaryPercentage').val(EmploymentStatusData.percentage || '');
    $('#employmentStatus').val(EmploymentStatusData.activestatus);
    $('#classificationDetailModal').modal('show');
  });

  $(document).on('click', '.btn-academic-detail', function(){
    resetModal('#academicPositionModal');
    let AcademicPositionData = $(this).data('academic');
    $('#academicId').val(AcademicPositionData.id);
    $('#academicName').val(AcademicPositionData.detailname);
    $('#academicEmployeeClassification').append(new Option(AcademicPositionData.employeetypename, AcademicPositionData.employeetypeid, true, true)).trigger('change');
    $('#academicAbbreviation').val(AcademicPositionData.abbreviation);
    $('#academicDescription').val(AcademicPositionData.description);
    $('#academicEmploymentStatus').val(AcademicPositionData.activestatus);
    $('#academicLevel').val(AcademicPositionData.tier);
    $('#academicPositionModal').modal('show');
  });

  $(document).on('click', '.btn-functional-detail', function(){
    resetModal('#functionalPositionModal');
    let FunctionalPositionData = $(this).data('functional');
    $('#functionalId').val(FunctionalPositionData.id);
    $('#functionalName').val(FunctionalPositionData.name);
    $('#functionalType').append(new Option(FunctionalPositionData.functional_type.name, FunctionalPositionData.functional_type.id, true, true)).trigger('change');
    $('#functionalDescription').val(FunctionalPositionData.description);
    $('#functionalPositionModal').modal('show');
  });

  $(document).on('click', '.btn-inpassing-detail', function(){
    resetModal('#inpassingPromotionModal');
    let InpassingPromotionData = $(this).data('inpassing');

    $('#inpassingPromotionId').val(InpassingPromotionData.rankid);
    $('#inpassingRank').val(InpassingPromotionData.rankname);
    $('#inpassingGroup').val(InpassingPromotionData.rankgroup);
    $('#inpassingPosition').append(new Option(InpassingPromotionData.employmentfunctionname, InpassingPromotionData.employmentfunctionid, true, true)).trigger('change');
    $('#inpassingCreditScore').val(InpassingPromotionData.creditscore);
    $('#inpassingDescription').val(InpassingPromotionData.description);
    $('#inpassingStatus').val(InpassingPromotionData.rankactivestatus);
    $('#inpassingPromotionModal').modal('show');
  });

  $(document).ready(function() {
    initDataStatus();

    $('#employeeClassification').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#classificationDetailModal',
      url: "{{ config('api.ema') }}" + '/8d8a35533d087bfce2ff5c2a77f0a7f4', // GetEmploymentType
      callback: (response) => response.data.map(function (item) {
        return {
          id: item.id,
          text: item.name
        };
      })
    }));

    $('#academicEmployeeClassification').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#academicPositionModal',
      url: "{{ config('api.ema') }}" + '/8d8a35533d087bfce2ff5c2a77f0a7f4', // GetEmploymentType
      callback: (response) => response.data.map(function (item) {
        return {
          id: item.id,
          text: item.name
        };
      })
    }));

    $('#functionalType').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#functionalPositionModal',
      url: "{{ config('api.ema') }}" + '/functional-type', // GetFunctionalType
      callback: (response) => response.data.map(function (item) {
        return {
          id: item.id,
          text: item.name
        };
      })
    }));

    $('#inpassingPosition').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#inpassingPromotionModal',
      url: "{{ config('api.ema') }}" + '/79663a73db8d080be13ee387c057585d/0/0/1', // GetEmploymentFunction
      callback: (response) => response.data.map(function (item) {
        return {
          id: item.id,
          text: item.name
        };
      })
    }));

    $('#formClassification').on('submit', function(e){
      e.preventDefault();
      let classificationId = $('#classificationId').val();
      let classificationUrl = classificationId ? "{{ config('api.ema') }}" + '/1d783900426b168353a89133c83e3464' : "{{ config('api.ema') }}" + '/61be66f3231bd386bb4ffc0442f932ca';
      let classificationFormData = $(this).serialize();
      $('#classificationDetailModal').modal('hide');
      showLoading();
      $.ajax({
        url: classificationUrl,
        method: 'POST',
        data: classificationFormData,
        success: function(response){
          hideLoading();
          initDataStatus();
          toastr.success(response.message || '{{ lang("Data saved successfully.") }}');
        },
        error: function(xhr){
          hideLoading();
          $('#classificationDetailModal').modal('show');
          toastr.error('{{ lang("Failed to save data.") }}');
        }
      });
    });

    $('#formAcademicPosition').on('submit', function(e){
      e.preventDefault();
      let academicId = $('#academicId').val();
      let academicUrl = academicId ? "{{ config('api.ema') }}" + '/3f9f135303ff775ff147f49049e6ff36' : "{{ config('api.ema') }}" + '/fa3f29de97ad421f9bee898dbe692850';
      let academicFormData = $(this).serialize();
      $('#academicPositionModal').modal('hide');
      showLoading();
      $.ajax({
        url: academicUrl,
        method: 'POST',
        data: academicFormData,
        success: function(response){
          hideLoading();
          initDataStatus();
          toastr.success(response.message || '{{ lang("Data saved successfully.") }}');
        },
        error: function(xhr){
          hideLoading();
          $('#academicPositionModal').modal('show');
          toastr.error('{{ lang("Failed to save data.") }}');
        }
      });
    });

    $('#inpassingPromotionForm').on('submit', function(e){
      e.preventDefault();
      let inpassingId = $('#inpassingPromotionId').val();
      let inpassingUrl = inpassingId ? "{{ config('api.ema') }}" + '/2b3f3b26fd2f7cd2ffcac5aa21a0226d' : "{{ config('api.ema') }}" + '/d0a3bab26658a2b6b6b383bd509d5f44';
      let inpassingFormData = $(this).serialize();
      $('#inpassingPromotionModal').modal('hide');
      showLoading();
      $.ajax({
        url: inpassingUrl,
        method: 'POST',
        data: inpassingFormData,
        success: function(response){
          hideLoading();
          initDataStatus();
          toastr.success(response.message || '{{ lang("Data saved successfully.") }}');
        },
        error: function(xhr){
          hideLoading();
          $('#inpassingPromotionModal').modal('show');
          toastr.error('{{ lang("Failed to save data.") }}');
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
          <a href="javascript:void(0);">{{ lang('Employee Status') }}</a>
      </li>
      <li class="breadcrumb-item active">{{ lang('Employee Status Data') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
      <h5>
          {{ lang('Status Data') }}
      </h5>
    </div>
  </div>
  <div class="card mx-4 mb-4">
    <div class="card-body px-0">
      <div>
        <ul class="nav nav-tabs tabs-line" role="tablist">
          <li class="nav-item">
            <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-tabs-line-card-active">{{ lang('Employee Classification Details') }}</button>
          </li>
          <li class="nav-item">
            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-tabs-functional-position-academic">{{ lang('Academic Position') }}</button>
          </li>
          <li class="nav-item">
            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-tabs-functional-position">{{ lang('Functional Position') }}</button>
          </li>
          <li class="nav-item">
            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-tabs-functional-position-inpassing">{{ lang('Inpassing and Promotion') }}</button>
          </li>
        </ul>
        <div class="tab-content">
          <div class="tab-pane fade show active" id="navs-tabs-line-card-active" role="tabpanel">
            <div class="card-datatable table-responsive pt-0">
              <table class="table table-bordered" id="classificationDetails">
                <thead class="table-maritime">
                </thead>
              </table>
            </div>
          </div>
          <div class="tab-pane fade" id="navs-tabs-functional-position-academic" role="tabpanel">
            <div class="card-datatable table-responsive pt-0">
              <table class="table table-bordered" id="academicPositions">
                <thead class="table-maritime">
                </thead>
              </table>
            </div>
          </div>
          <div class="tab-pane fade" id="navs-tabs-functional-position" role="tabpanel">
            <div class="card-datatable table-responsive pt-0">
              <table class="table table-bordered" id="functionalPositions">
                <thead class="table-maritime">
                </thead>
              </table>
            </div>
          </div>
          <div class="tab-pane fade" id="navs-tabs-functional-position-inpassing" role="tabpanel">
            <div class="card-datatable table-responsive pt-0">
              <table class="table table-bordered" id="inpassingPromotions">
                <thead class="table-maritime">
                </thead>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="classificationDetailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 id="detailPositionModalLabel">{{ lang('Edit Employee Classification Details') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="formClassification" method="POST">
          @csrf
          <input type="hidden" name="employmentstatusid" id="classificationId">
          <input type="hidden" name="percentage" id="salaryPercentage" value="0">
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">{{ lang('Name') }} <span class="text-danger">*</span></label>
              <input class="form-control" type="text" name="name" id="statusName" oninput="this.value = this.value.toUpperCase()" placeholder="{{ lang('EXAMPLE') .' : '. lang('PERMANENT LECTURER') }}" autocomplete="off" autocomplete="off">
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Description') }}</label>
              <textarea class="form-control" name="desc" id="statusDescription" rows="3" oninput="this.value = this.value.toUpperCase()" placeholder="{{ lang('DESCRIPTION') }}"></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Employee Classification') }} <span class="text-danger">*</span></label>
              <select class="form-select" name="employmentypeid" id="employeeClassification"></select>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Active Status') }}</label>
              <select class="form-select" name="activestatus" id="employmentStatus">
                <option value="">{{ lang('Select') }}</option>
                <option value="1">{{ lang('Active') }}</option>
                <option value="0">{{ lang('Non Active') }}</option>
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ lang('Close') }}</button>
            <button type="submit" class="btn btn-success">{{ lang('Save') }}</button>
          </div>
        </form>
      </div>
  </div>
</div>

<div class="modal fade" id="academicPositionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="academicPositionModalLabel">{{ lang('Edit Academic Position') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formAcademicPosition" method="POST">
        @csrf
        <input type="hidden" name="employmentfunctionid" id="academicId">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">{{ lang('Name') }}<span class="text-danger">*</span></label>
            <input class="form-control" type="text" name="name" id="academicName" oninput="this.value = this.value.toUpperCase()" placeholder="{{ lang('EXAMPLE') .' : '. lang('Expert Assistant') }}" autocomplete="off">
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Employee Classification') }}<span class="text-danger">*</span></label>
            <select class="form-select" name="employmentypeid" id="academicEmployeeClassification"></select>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Abbreviation') }}</label>
            <input class="form-control" type="text" name="abbreviation" id="academicAbbreviation" oninput="this.value = this.value.toUpperCase()" placeholder="{{ lang('EXAMPLE') .' : AA'}}">
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Description') }}</label>
            <textarea class="form-control" name="desc" id="academicDescription" rows="3" oninput="this.value = this.value.toUpperCase()" placeholder="{{ lang('DESCRIPTION') }}"></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Level') }}<span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="tier" id="academicLevel" oninput="this.value = this.value.replace(/\D/g, '')">
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Status') }}<span class="text-danger">*</span></label>
            <select class="form-select" name="activestatus" id="academicEmploymentStatus">
              <option value="">{{ lang('Select') }}</option>
              <option value="1">{{ lang('Active') }}</option>
              <option value="0">{{ lang('Non Active') }}</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ lang('Close') }}</button>
          <button type="submit" class="btn btn-success">{{ lang('Save') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="functionalPositionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="functionalPositionModalLabel">{{ lang('Edit Functional Position') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">{{ lang('Name') }}<span class="text-danger">*</span></label>
          <input class="form-control" type="text" id="functionalName" oninput="this.value = this.value.toUpperCase()" placeholder="{{ lang('EXAMPLE') .' : '. lang('Intermediate Expert') }}" autocomplete="off">
        </div>
        <div class="mb-3">
          <label class="form-label">{{ lang('Functional Type') }}<span class="text-danger">*</span></label>
          <select class="form-select" name="" id="functionalType"></select>
        </div>
        <div class="mb-3">
          <label class="form-label">{{ lang('Description') }}<span class="text-danger">*</span></label>
          <textarea class="form-control" id="functionalDescription" rows="3" oninput="this.value = this.value.toUpperCase()" placeholder="{{ lang('DESCRIPTION') }}"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ lang('Close') }}</button>
        <button type="submit" class="btn btn-success" disabled>{{ lang('Save') }}</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="inpassingPromotionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="inpassingPromotionModalLabel">{{ lang('Edit Inpassing Promotion') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="inpassingPromotionForm" method="POST">
        @csrf
        <input type="hidden" name="employmentrankid" id="inpassingPromotionId">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">{{ lang('Rank') }}<span class="text-danger">*</span></label>
            <input class="form-control" type="text" name="name" id="inpassingRank" placeholder="{{ lang('EXAMPLE') .' : '. lang('Junior Planner') }}" autocomplete="off">
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Group') }}<span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="group" id="inpassingGroup" placeholder="{{ lang('EXAMPLE') .' : '. lang('IV/A') }}" autocomplete="off">
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Position') }}<span class="text-danger">*</span></label>
            <select class="form-select" name="employmenfunctionid" id="inpassingPosition"></select>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Credit Score') }}<span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="creditscore" id="inpassingCreditScore" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" placeholder="{{ lang('EXAMPLE') .' : 100' }}" autocomplete="off">
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Description') }}</label>
            <textarea class="form-control" name="desc" id="inpassingDescription" rows="3" oninput="this.value = this.value.toUpperCase()" placeholder="{{ lang('DESCRIPTION') }}"></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Status') }}<span class="text-danger">*</span> </label>
            <select class="form-select" name="activestatus" id="inpassingStatus">
              <option value="">{{ lang('Select') }}</option>
              <option value="1">{{ lang('Active') }}</option>
              <option value="0">{{ lang('Non Active') }}</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ lang('Close') }}</button>
          <button type="submit" class="btn btn-success">{{ lang('Save') }}</button>
        </div>
    </div>
  </div>
</div>

@endsection
<div id="loadingOverlay"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
  <div style="position:relative; top:40%;">
    <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="200">
  </div>
</div>
