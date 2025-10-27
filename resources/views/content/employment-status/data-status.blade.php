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
        console.log(results[1].value.data);
      } else {
        console.warn('Fungsional gagal diambil:', results[1].reason);
      }
      if (results[2].status === 'fulfilled') {
        console.log(results[2].value.data);
      } else {
        console.warn('Fungsional Kategori gagal diambil:', results[2].reason);
      }
      if (results[3].status === 'fulfilled') {
        console.log(results[3].value.data);
      } else {
        console.warn('Golongan dan Ranking gagal diambil:', results[3].reason);
      }
    }).finally(() => {
      hideLoading();
    });
  }

  function initDataTable(selector, data){

    const columnMap = {
      '#classificationDetails': [
        { data: 'name', title: '{{ lang("Name") }}', render: d => d || '-' },
        { data: 'employeetypename', title: '{{ lang("Type") }}', render: d => d || '-' },
        { data: 'desc', title: '{{ lang("Description") }}', render: d => d || '-' },
        { data: null, title: '{{ lang("Active Status") }}', render: d => d.activestatus == '1' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Non Active</span>' },
        { data: null, title: '{{ lang("Actions") }}', render: r => {
          const classificationJson = JSON.stringify(r).replace(/'/g, '&#39;');
          return `<button class="btn btn-classification-detail" data-classification='${classificationJson}'><i class="text-warning fa-solid fa-pen-to-square"></i></button>`
          }
        }
      ]
    }

    const columns = columnMap[selector] || [];

    if (!$.fn.DataTable.isDataTable(selector)) {
      return $(selector).DataTable({
        autoWidth: true,
        data: data,
        columns: columns,
        order: [[0, 'asc']],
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
      const dt = $(selector).DataTable();
      dt.clear().rows.add(data).draw();
      return dt;
    }
  }

  function renderClassification(c){
    let dt_classification = initDataTable('#classificationDetails', c);
  }

  $(document).on('click', '.btn-classification-detail', function(){
    let EmploymentStatusData = $(this).data('classification');
    $('#statusName').val(EmploymentStatusData.name);
    $('#statusDescription').text(EmploymentStatusData.desc);
    $('#employeeClassification').append(new Option(EmploymentStatusData.employeetypename, EmploymentStatusData.employeetypeid, true, true)).trigger('change');
    $('#employmentStatus').val(EmploymentStatusData.activestatus);
    $('#classificationDetailModal').modal('show');
  });

  $(document).ready(function() {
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

    initDataStatus();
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
          </div>
          <div class="tab-pane fade" id="navs-tabs-functional-position" role="tabpanel">
          </div>
          <div class="tab-pane fade" id="navs-tabs-functional-position-inpassing" role="tabpanel">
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
          <h5 id="detailPositionModalLabel">{{ lang('Position Detail') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">{{ lang('Name') }} <span class="text-danger">*</span></label>
            <input class="form-control" type="text" id="statusName" oninput="this.value = this.value.toUpperCase()">
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Description') }}</label>
            <textarea class="form-control" id="statusDescription" rows="3" oninput="this.value = this.value.toUpperCase()"></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Status') }}</label>
            <select class="form-select" name="" id="employmentStatus">
              <option value="1">{{ lang('Active') }}</option>
              <option value="0">{{ lang('Non Active') }}</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Employee Classification') }}</label>
            <select class="form-select" name="" id="employeeClassification">
          </div>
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
