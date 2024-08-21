@extends('layouts/layoutMaster')

@section('title', lang('Manage Employees'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('page-style')
<style>
.pdf-body {
      background-image: url('/assets/img/loading.gif');
      background-repeat: no-repeat;
      background-position: center;
  }
</style>
@endsection

@section('page-script')
<script>
  $('document').ready(function(){
    table_datatable('#table-employees', 0 ,'desc', 20);
    $('#form-import-employees').submit(function(event) {
        event.preventDefault();
        console.log('importing data');
        $("#importModal").modal('hide');
        $('#loadingModal').modal('show');

        let result = [];
        let file = $("#file")[0].files[0];
        if (!file) {
            Swal.fire('Error', 'Please select a CSV file first.', 'error');
            return;
        }
        let reader = new FileReader();
        reader.onload = function(e) {
          let csvData = e.target.result;
          let rows = csvData.split('\n');
          let totalRows = rows.length;

          function processRow(index) {
              let column = rows[index].split(';');
              if (index >= totalRows || (column.length < 7 && totalRows - 1 == index)) {
                  $('#loadingModal').modal('hide');
                  Swal.fire({
                      title: 'Success',
                      text: 'Data imported successfully',
                      icon: 'success',
                      confirmButtonText: 'OK'
                  }).then((result) => {
                      location.reload();
                  })
                  return;
              }
              console.log(column);
              $.ajax({
                  url: apiUrl + '/96b9ee5518d176d29048e326de47cc76',
                  type: 'POST',
                  data: {
                      import: 'true',
                      identitycardnumber: column[0].toString().trim(),
                      fullname: column[1].toString().trim(),
                      gender: column[2].toString().trim(),
                      religion: column[3].toString().trim(),
                      birthdate: column[4].toString().trim(),
                      birthplace: column[5].toString().trim(),
                      workstartdate: column[6].toString().trim(),
                      activestatus: 1,
                  },
                  success: function(response) {
                      $('#progress').css('width', ((index + 1) / totalRows) * 100 + '%');
                      processRow(index + 1);
                  },
                  error: function(xhr, status, error) {
                      $('#progress').css('width', ((index + 1) / totalRows) * 100 + '%');
                      toastr.error('Error processing row ' + (index + 1) + ': ' + error);
                      processRow(index + 1);
                  }
              });
          }
          processRow(1);
        };
        reader.readAsText(file);
    });

    $('#search-text').change(function(){
      let search = $(this).val();
      let url = "{{ route('employee-data.data-pegawai') }}";
      if (search) {
        url += '?q=' + search;
      }
      window.location.href = url;
    })
  });
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('employee-data.data-pegawai') }}">{{ lang('Manage Employees') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
        <h5>
            {{ lang('Manage Employees') }}
        </h5>
        <div class="input-group mb-sm-3">
          <button type="button" class="btn btn-sm btn-primary">
            <i class="fas fa-file-export"></i> {{ lang('Employee Data Recap ') }}
          </button>
          <button type="button" class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#importModal">
            <i class="fas fa-file-import"></i> {{ lang('Import Data') }}
          </button>
        </div>
    </div>
    <div>
        <div class="input-group">
          <input class="form-control" id="search-text" type="text" placeholder="Search" value="{{ request('q') }}">
          <a class="btn btn-primary" href="{{ route('data-pegawai.create') }}" data-bs-toggle="tooltip" title="Add Employee">{{ lang('Add Data') }}</a>
        </div>
    </div>
  </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover table-striped">
          <thead class="table-dark">
            <tr>
              <th>{{ lang('NRP') }}</th>
              <th>{{ lang('Fullname') }}</th>
              <th>{{ lang('Employee Classification Detail') }}</th>
              <th>{{ lang('Periode of Employment') }}</th>
              <th>{{ lang('Age') }}</th>
              <th>{{ lang('Active Status') }}</th>
              <th>{{ lang('Action') }}</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($response->data as $item)
            @php
                $work_start_date = Carbon\Carbon::parse($item->work_start_date)->diff(Carbon\Carbon::now());
            @endphp
            <tr>
              <td>{{ $item->employment_status_history->employee_identify_number ?? '' }}</td>
              <td>{{ $item->fullname }}</td>
              <td>{{ $item->employment_status_history->employment_status->detail_name ?? '' }}</td>
              <td>{{ $work_start_date?->y }} Tahun {{ $work_start_date?->m }} Bulan {{ $work_start_date?->d }} Hari</td>
              <td>{{ Carbon\Carbon::parse($item->birth_date)->diff(Carbon\Carbon::now())->y }}</td>
              <td class="text-center">{!! $item->active_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
              <td>
                <a class="btn me-2 p-0" href="{{ route('data-pegawai.show', $item->identity_card_number) }}" data-bs-toggle="tooltip" title="detail">
                  <i class="fas text-info fa-circle-info"></i>
                </a>
                <a class="btn p-0" href="{{ route('data-pegawai.edit', $item->identity_card_number) }}" data-bs-toggle="tooltip" title="Edit">
                  <i class="fas text-warning fa-pen"></i>
                </a>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
        <div class="card-footer clearfix py-0">
          @include('_partials.pagination', ['paginator' => $response])
        </div>
      </div>
    </div>
  </div>
</div>

{{-- modal import --}}
<div class="modal fade" id="importModal" data-bs-backdrop="static">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5>{{ lang('Import Employees Data') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="form-import-employees">
              @csrf
              <div class="mb-3">
                  <label class="form-label">{{ lang('File') }} <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <input type="file" accept=".csv" class="form-control" id="file" name="file" required>
                    <a class="btn btn-secondary" href="{{ asset('files/template/template_bulk_employees.csv') }}" download title="template" data-bs-toggle="tooltip"><i class="fa-solid fa-file-excel"></i></a>
                  </div>
                  <span class="invalid-feedback"></span>
              </div>
              <div class="text-end">
                  <button class="btn btn-sm btn-secondary" type="submit">{{ lang('import') }}</button>
                  <button type="button" class="btn btn-sm btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
              </div>
          </form>
        </div>
      </div>
  </div>
</div>

{{-- modal loading with progress bar --}}
<div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content bg-body">
          <div class="modal-body">
              <div class="text-center mb-2">
                  <i class="fas fa-info-circle fa-5x text-info mb-3"></i>
                  <h3>Importing Employees Data</h3>
              </div>
              <div class="progress">
                  <div id="progress" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
          </div>
      </div>
  </div>
</div>


@endsection
