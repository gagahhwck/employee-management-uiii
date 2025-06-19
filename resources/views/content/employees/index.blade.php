@extends('layouts.layoutMaster')

@section('title', lang('Manage Employees'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')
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

    // loading();
    $('#workLocation').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/0f539ca0f07cc61ca4d8b8728be3abe0/{{ $orgverid->orgverid }}/0/0/0/0/0/0/1',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.worklocationid,
              text: item.name,
          }
      })
    }));
    $('#employeeClassification').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/b26a98ce2dcf27a19d94ffc201d1b328/0/0/1',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.name,
          }
      })
    }));

    $('#workLocation').change(function(){
      $('#work_location').val($(this).text());
    });

    $('#employeeClassification').change(function(){
      $('#employee_status').val($(this).text());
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
          <a class="btn btn-sm btn-primary" href="{{ route('employees.export') }}"><i class="fas fa-file-export"></i> {{ lang('Employee Data Recap ') }}</a>
          <button type="button" class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#importModal">
            <i class="fas fa-file-import"></i> {{ lang('Import Data') }}
          </button>
        </div>
    </div>
    <div>
      <a class="btn btn-sm btn-primary" href="{{ route('data-pegawai.create') }}" data-bs-toggle="tooltip" title="Add Employee">{{ lang('Add Data') }}</a>
    </div>
  </div>
    <div class="card-body">
      <form class="mb-3">
      <div class="d-flex justify-content-between mb-3">
          <div class="mx-2">
            <label class="form-label">{{ lang('Active Status') }}</label>
            <select class="form-select" name="active_status">
              <option value=""  {{ request('active_status') == null ? 'selected' : '' }}>{{ lang('Select') }}</option>
              <option value="1" {{ request('active_status') == '1' ? 'selected' : '' }}>{{ lang('Active') }}</option>
              <option value="0" {{ request('active_status') == '0' ? 'selected' : '' }}>{{ lang('Non').' '.lang('Active') }}</option>
            </select>
          </div>
          <div class="mx-2">
            <label class="form-label">{{ lang('Employee Name') }}</label>
            <input class="form-control" name="q" type="text" placeholder="Search" value="{{ request('q') }}">
          </div>
          <div class="mx-2" style="width:40%;">
            <label class="form-label">{{ lang('Work Location') }}</label>
            <select class="form-select" id="workLocation" name="work_location_id">
              @if (request('work_location_id'))
                <option value="{{ request('work_location_id') }}" selected>{{ request('work_location') }}</option>
              @endif
            </select>
            <input type="hidden" name="work_location" id="work_location" value="{{ request('work_location_id') }}">
          </div>
          <div class="mx-2" style="width:40%;">
            <label class="form-label">{{ lang('Employee').' '.lang('Classification') }}</label>
            <select class="form-select" id="employeeClassification" name="employment_status_id">
              @if (request('employment_status_id'))
                <option value="{{ request('employment_status_id') }}" selected>{{ request('employee_status') }}</option>
              @endif
            </select>
            <input type="hidden" name="employee_status" id="employee_status" value="{{ request('employment_status_id') }}">
          </div>
        </div>
        <div class="text-end">
          <button class="btn btn-sm btn-primary" type="submit">{{ lang('Apply') }}</button>
          <a class="btn btn-sm btn-danger" href="{{ route('employee-data.data-pegawai') }}">{{ lang('Reset') }}</a>
        </div>
      </form>
      <div class="table-responsive">
        <table class="table table-hover table-striped">
          <thead class="table-dark">
            <tr>
              <th>{{ lang('Employee') }}</th>
              <th>{{ lang('Employee Classification Detail') }}</th>
              <th>{{ lang('Periode of Employment') }}</th>
              <th>{{ lang('Age') }}</th>
              <th>{{ lang('Active Status') }}</th>
              <th>{{ lang('Action') }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($response->data as $item)
            @php
                $work_start_date = Carbon\Carbon::parse($item->work_start_date)->diff(Carbon\Carbon::now());
            @endphp
            <tr>
              <td>
                  <div class="d-inline-flex">
                      <a href="{{ $item->photo_url ?? 'https://sso.uiii.ac.id/storage/noavatar.png' }}" data-fancybox class="avatar me-3">
                          <img alt="Image placeholder" src="{{ $item->photo_url ?? 'https://sso.uiii.ac.id/storage/noavatar.png' }}" class="rounded-circle" style="object-fit:cover; object-position: top">
                      </a>
                      <div>
                          <a class="mb-0" href="{{ route('data-pegawai.show', $item->identity_card_number) }}" title="Click to Detail" data-bs-toggle="tooltip">
                              {{ $item->fullname }}
                          </a>
                          <div class="name mb-0 text-muted" style="font-size: 10pt">{{ $item->employment_status_history->employee_identify_number ?? '-' }}</div>
                      </div>
                  </div>
              </td>
              <td>{{ $item->employment_status_history->employment_status->detail_name ?? '-' }}</td>
              <td>{{ $work_start_date?->y .' '.lang('Year').' '.$work_start_date?->m.' '.lang('Month').' '.$work_start_date?->d.' '.lang('Day') }}</td>
              <td>{{ Carbon\Carbon::parse($item->birth_date)->diff(Carbon\Carbon::now())->y }}</td>
              <td class="text-center">{!! $item->active_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
              <td class="px-0 text-center">
                <a class="btn me-2 p-0" href="{{ route('employee-data.cv-employee', $item->identity_card_number) }}" data-bs-toggle="tooltip" title="Open CV">
                  <i class="fas text-primary fa-file"></i>
                </a>
                <a class="btn me-2 p-0" href="{{ route('data-pegawai.show', $item->identity_card_number) }}" data-bs-toggle="tooltip" title="detail">
                  <i class="fas text-info fa-circle-info"></i>
                </a>
                <a class="btn me-2 p-0" href="{{ route('data-pegawai.edit', $item->identity_card_number) }}" data-bs-toggle="tooltip" title="Edit">
                  <i class="fas text-warning fa-pen"></i>
                </a>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="7" class="text-center">{{ lang('No Data') }}</td>
            </tr>
            @endforelse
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
