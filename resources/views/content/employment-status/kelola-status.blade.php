@extends('layouts.layoutMaster')
@section('title', lang('Manage Employee Status'))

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

  $(document).ready(function() {
    let dt_basic;
    let filters = {
      employeetype: '',
      employmentstatusid: '',
    };

    $('#employeeClassification').on('change', function() {
      filters.employeetype = $(this).val();
    });

    $('#employeeClassificationDetail').on('change', function() {
      filters.employmentstatusid = $(this).val();
    });

    $('#employeeClassification').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/8d8a35533d087bfce2ff5c2a77f0a7f4',
      callback: (response) => response.data.map(item => ({
        id: item.id,
        text: item.name
      }))
    }));

    $('#employeeClassificationDetail').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/b26a98ce2dcf27a19d94ffc201d1b328/0/0/1',
      callback: (response) => response.data.map(item => ({
        id: item.id,
        text: item.name
      }))
    }));

    function loadStatusData() {
      showLoading();
      $.ajax({
        url: "{{ config('api.ema') }}" + '/0af289f54a30afab09fccb91db68ec8e/0/0/'
          + (filters.employeetype || 0) + '/0/null/'
          + (filters.employmentstatusid || 0),
        type: 'GET',
        dataType: 'json',
        success: function(response) {
          hideLoading();
          const employees = response.data;

          if (!dt_basic) {
            // inisialisasi DataTable pertama kali
            dt_basic = $('#employmentData').DataTable({
              autoWidth: true,
              data: employees,
              columns: [
                { data: null, title: 'No', render: function (data, type, row, meta) {
                    return meta.row + 1;
                  }
                },
                { data: 'employeeidentifynumber', title: 'NRP'},
                { data: 'fullname', title: '{{ lang("Name") }}' },
                { data: 'employmentstatusname', title: '{{ lang("Employee Classification Details") }}' },
                { data: 'employmentfunctionname', title: '{{ lang("Academic Position") }}' },
                { data: 'rankgroup', title: '{{ lang("Rank") }}' },
                { data: 'functionalpromotion', title: '{{ lang("Functional") }}' },
                { data: null, title: 'Actions'},
              ],
              columnDefs: [
                {
                  // Actions
                  targets: 7,
                  orderable: false,
                  searchable: false,
                  render: function (data, type, full) {
                    let edit = baseUrl + '/status-pegawai/kelola-status/detail-status-pegawai/' + full['employeeidentitynumber'];
                    return (
                      '<div class="d-inline-block">' +
                        '<a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">' +
                          '<i class="bx bx-dots-vertical-rounded"></i>' +
                        '</a>' +
                        '<ul class="dropdown-menu dropdown-menu-end m-0">' +
                          '<li><a href="' + edit + '" class="dropdown-item">Edit</a></li>' +
                        '</ul>' +
                      '</div>'
                    );
                  }
                }
              ],
              order: [[0, 'asc']],
              dom: '<<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0">><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
              displayLength: 10,
              lengthMenu: [10, 25, 50, 75, 100],
              responsive: true,
            });
          } else {
            // reload data kalau datatable sudah ada
            dt_basic.clear().rows.add(employees).draw();
          }
        },
        error: function(xhr, status, error) {
          hideLoading();
          console.error('Error fetching employees:', error);
        }
      });
    }

    // Load data saat halaman pertama kali dimuat
    loadStatusData();

    $('#applyFilter').on('click', function () {
      console.log('Current filters:', filters);
      loadStatusData();
    });

    $('#resetFilter').on('click', function () {
      $('#employeeClassification').val(null).trigger('change');
      $('#employeeClassificationDetail').val(null).trigger('change');
      filters.employeetype = '';
      filters.employmentstatusid = '';
      loadStatusData();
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
        <li class="breadcrumb-item active">{{ lang('Manage Employee Status') }}</li>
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
  <div class="card-body">
    <div class="row">
      <div class="col-12">
        <div class="row g-3">
          <div class="col-12 col-sm-6 col-lg-4">
            <label for="employeeClassification" class="form-label">{{ lang('Employee Classification') }}</label>
            <select id="employeeClassification" name="employeeClassification" class="form-select"></select>
          </div>
          <div class="col-12 col-sm-6 col-lg-4">
            <label for="employeeClassificationDetail" class="form-label">{{ lang('Employee Classification Detail') }}</label>
            <select id="employeeClassificationDetail" name="employeeClassificationDetail" class="form-select"></select>
          </div>
          <div class="col-12 text-end">
            <button type="button" id="applyFilter" class="btn btn-maritime">{{ lang('Apply Filter') }}</button>
            <button type="button" id="resetFilter" class="btn btn-secondary">{{ lang('Reset Filter') }}</button>
          </div>
        </div>
      </div>
    </div>
    <div class="card-datatable table-responsive pt-0">
      <table class="datatables-basic table table-bordered" id="employmentData">
        <thead class="table-maritime">
        </thead>
      </table>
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
