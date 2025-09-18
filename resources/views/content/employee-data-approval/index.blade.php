@extends('layouts.layoutMaster')

@section('title', lang('Employee Data Approval'))

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables/jquery.dataTables.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-responsive/datatables.responsive.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/datatables-buttons.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/jszip/jszip.js')}}"></script>
<script src="{{asset('assets/vendor/libs/pdfmake/pdfmake.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/buttons.html5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/buttons.print.js')}}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
<script>
  $(document).ready(function(){
    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

    function formatDateTime(dtString) {
      if (!dtString) return '';
      // coba parse jadi Date; kalau gagal, fallback ke potongan string tanpa ms
      try {
        const d = new Date(dtString.replace(' ', 'T'));
        if (!isNaN(d)) return d.toLocaleString(); // browser locale
      } catch (e) {}
      return (dtString.split('.')[0] || dtString);
    }

    // function reusable untuk inisialisasi DataTable
    function loadApprovalData(tableSelector, apiEndpoint) {
      let dt_instance; // instance DataTable untuk tabel ini

      function fetchData() {
        showLoading();
        $.ajax({
          url: apiEndpoint,
          type: 'GET',
          dataType: 'json',
          success: function (response) {
            hideLoading();

            if (!$.fn.DataTable.isDataTable(tableSelector)) {
              dt_instance = $(tableSelector).DataTable({
                autoWidth: true,
                data: response.Data,
                columns: [
                  { data: 'identify_number' },
                  { data: 'employee_identity_number' },
                  { data: 'fullname' },
                  { data: 'maxdates' },
                  { data: 'sumofapprovaldoc' },
                  { data: 'identifynumber' },
                ],
                columnDefs: [
                    {
                    // Actions
                    targets: 5,
                    orderable: false,
                    searchable: false,
                    render: function (data, type, full) {
                      let url    = baseUrl + '/data-pegawai/' + full['identifynumber'] + '/edit';
                      let cv     = baseUrl + '/data-pegawai/cv-pegawai/' + full['identifynumber'];
                      let detail = baseUrl + '/data-pegawai/' + full['identifynumber'];

                      return (
                        '<div class="d-inline-block">' +
                          '<button class="btn btn-icon btn-outline-primary me-1" title="{{ lang('View Detail') }}" onclick="window.location.href=\'' + detail + '\'">' +
                            '<i class="tf-icons bx bx-show-alt"></i>' +
                          '</button>' +
                        '</div>'
                      );
                    }
                  }
                ],
                order: [[5, 'desc']],
                displayLength: 10,
                lengthMenu: [10, 25, 50, 75, 100]
              });
            } else {
              // reload data
              dt_instance.clear().rows.add(employees).draw();
            }
          },
          error: function (xhr, status, error) {
            hideLoading();
            console.error('Error fetching employees:', error);
          }
        });
      }
      fetchData(); // panggil pertama kali
    }

    // contoh pemanggilan untuk 4 datatable berbeda
    loadApprovalData('#table-appr-education', apiUrl + '/f86412702842aef491ddbe6614ba075a');
    loadApprovalData('#table-appr-bank', apiUrl + '/b0112fd8319adb32dd627a46f272eca9');
    loadApprovalData('#table-appr-marital', apiUrl + '/0a82b6c39cdebe530c570701b3276847');
    loadApprovalData('#table-appr-family', apiUrl + '/faf1eab46f1bca6cd4e5e301003a0196');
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
    <li class="breadcrumb-item active">
      <a href="{{ route('employee-data.approval') }}">{{ lang('Employee Data Approval') }}</a>
    </li>
  </ol>
</nav>

<div class="card">
  <div class="card-body">
    <div>
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#education-history">{{ lang('Education History') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#bank-account">{{ lang('Bank Account') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#marital-status">{{ lang('Marital Status') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#family-members">{{ lang('Family Member') }}</button>
        </li>
      </ul>
      <div class="tab-content px-0">
        <div class="tab-pane fade show active" id="education-history" role="tabpanel">
          <div class="card-datatable table-responsive pt-0">
            <table class="table table-bordered" id="table-appr-education">
              <thead class="table-maritime">
                <tr>
                  <th>NRP</th>
                  <th>{{ lang('Identity Card or Passport') }}</th>
                  <th>{{ lang('Employee Name') }}</th>
                  <th>{{ lang('Update Date') }}</th>
                  <th>{{ lang('Total Data That Can Be Processed') }}</th>
                  <th>{{ lang('Actions') }}</th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
        <div class="tab-pane fade" id="bank-account" role="tabpanel">
          <div class="card-datatable table-responsive pt-0">
            <table class="table table-bordered" id="table-appr-bank">
              <thead class="table-maritime">
                <tr>
                  <th>NRP</th>
                  <th>{{ lang('Identity Card or Passport') }}</th>
                  <th>{{ lang('Employee Name') }}</th>
                  <th>{{ lang('Update Date') }}</th>
                  <th>{{ lang('Total Data That Can Be Processed') }}</th>
                  <th>{{ lang('Actions') }}</th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
        <div class="tab-pane fade" id="marital-status" role="tabpanel">

        </div>
        <div class="tab-pane fade" id="family-members" role="tabpanel">

        </div>
      </div>
    </div>
  </div>
</div>

<!-- Loading overlay -->
<div id="loadingOverlay"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
  <div style="position:relative; top:40%;">
    <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="120">
    <p>{{ lang('Loading'). '...' }}</p>
  </div>
</div>
@endsection
