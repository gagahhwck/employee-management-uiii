@extends('layouts.layoutMaster')

@section('title', lang('Approval'))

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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  $('document').ready(function(){
      let passphrase = true;
      $(document).on("click","#btn-passphrase-eye",function (event) {
          event.preventDefault();
          passphrase = !passphrase;
          if (passphrase) {
              $("#passphrase").attr('type', 'password');
              $("#btn-passphrase-eye").html('<i class="fas fa-eye"></i>');
          } else {
              $("#passphrase").attr('type', 'text');
              $("#btn-passphrase-eye").html('<i class="fas fa-eye-slash"></i>');
          }
      })
      $(".approve").on('click', function (event) {
          const form = $(this);
          Swal.fire({
              title: 'Are you sure you want to submit this?',
              html: `
                  <div class="mb-3">
                      <label for="passphrase">Passphrase</label>
                      <div class="input-group">
                          <input type="password" autocomplete="off" class="form-control" id="passphrase" placeholder="Enter Passphrase">
                          <div class="input-group-append">
                              <a href="#" class="input-group-text" id="btn-passphrase-eye"><i class="fas fa-eye"></i></a>
                          </div>
                      </div>
                  </div>
                  <div class="mb-3">
                      <label for="notes">Notes</label>
                      <textarea class="form-control" id="notes" placeholder="Enter Notes"></textarea>
                  </div>
              `,
              showCancelButton: true,
              confirmButtonText: 'Submit',
              showLoaderOnConfirm: true,
              preConfirm: () => {
                  const formData = new FormData();
                  formData.append('passphrase', $("#passphrase").val());
                  formData.append('notes', $("#notes").val());
                  return fetch($(form).data('url'), {
                      method: 'POST',
                      headers: {
                          Authorization: 'Bearer ' + authorization,
                          'key': apiKey,
                      },
                      body: formData
                  })
                  .then(response => response.json())
                  .then(response => {
                      if (!response.success) {
                          throw new Error(response.message);
                      }
                      return response;
                  })
                  .catch(error => {
                      Swal.showValidationMessage(
                          `${error.message}`
                      );
                  });
              },
              allowOutsideClick: () => !Swal.isLoading()
          }).then((result) => {
              if (result.isConfirmed) {
                  Swal.fire({
                      icon: result.value.success ? 'success' : 'error',
                      title: result.value.success ? 'Success' : 'Failed',
                      text: result.value.message
                  });
                  location.reload();
              }
          });
      });
      $(".reject").click(function () {
          const url = $(this).data('url');
          Swal.fire({
              title: 'Enter Reason Reject Absent',
              input: 'text',
              inputAttributes: {
                  autocapitalize: 'off'
              },
              showCancelButton: true,
              confirmButtonText: 'Reject',
              showLoaderOnConfirm: true,
              preConfirm: (reason_rejected) => {
                  return fetch(url, {
                      method: 'POST',
                      headers: {
                          'Content-Type': 'application/json',
                          'key': apiKey,
                          'Authorization': 'Bearer ' + authorization
                      },
                      body: JSON.stringify({
                          reason_rejected: reason_rejected,
                      })
                  }).then(response => {
                      if (!response.ok) {
                          throw new Error(response.statusText)
                      }
                      return response.json()
                  }).catch(error => {
                      Swal.showValidationMessage(
                          `Request failed: ${error}`
                      )
                  })
              },
              allowOutsideClick: () => !Swal.isLoading()
          }).then((result) => {
              if(result.isConfirmed){
                  toastr.success('Reject Absent Successful');
                  location.reload();
              }
          })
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
          <a href="javascript:void(0);">{{ lang('Employee Attendance') }}</a>
      </li>
      <li class="breadcrumb-item active">
          <a href="{{ route('attendance.approval') }}">{{ lang('Approval') }}</a>
      </li>
  </ol>
</nav>
<div class="card">
  <div class="card-header">
      <h5 class="m-0 pt-1">{{ lang('Approval') }}</h5>
  </div>
  <div class="card-body">
      <form autocomplete="off">
        <div class="row">
            <div class="col-md-6">
                <label class="form-label">{{ lang('Status') }}</label>
                <select class="form-select" name="status" id="selectStatus">
                    <option value="">{{ lang('Select Status') }}</option>
                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>{{ lang('Pending') }}</option>
                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>{{ lang('Processed') }}</option>
                    <option value="2" {{ request('status') == '2' ? 'selected' : '' }}>{{ lang('Rejected') }}</option>
                    <option value="3" {{ request('status') == '3' ? 'selected' : '' }}>{{ lang('Canceled') }}</option>
                </select>
            </div>
            <div class="col-md-6">
                <div class="input-group">
                    <input type="search" name="q" id="q" class="form-control" value="{{ request('q') }}" placeholder="Search . . .">
                    <div class="input-group-append">
                        <button class="btn btn-outline-primary" type="submit" style="z-index: 0;">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
      </form>
      <div class="table-responsive mt-3">
          <table class="table">
              <thead class="table-dark">
                <tr>
                  <th>{{ lang('Employee') }}</th>
                  <th>{{ lang('Letter Number') }}</th>
                  <th class="text-center">{{ lang('Absence Status') }}</th>
                  <th class="text-center">{{ lang('Date') }}</th>
                  <th class="text-center">{{ lang('Total Day') }}</th>
                  <th>{{ lang('Reason') }}</th>
                  <th class="text-center">{{ lang('Status') }}</th>
                  <th class="text-center">{{ lang('Action') }}</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($response->data as $item)
                <tr>
                    <td class="align-middle" style="text-wrap: wrap">
                        <div class="media align-items-center">
                            <div class="media-body">
                                <span class="name mb-0 text-sm">{{ $item->name }}</span><br>
                                <span class="name mb-0 text-muted" style="font-size: 10pt">{{ $item->username }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="align-middle text-center">{{ $item->letter_number }}</td>
                    <td class="align-middle text-center">{{ $item->detail_present_status_id != null ? $item->detail_present_status_name : ($item->present_status_name ?? '-')  }}</td>
                    <td class="align-middle text-center">
                        @if (in_array($item->present_status_id, [9,11]))
                            {{ date('F j, Y',strtotime($item->date_start)) }} <br> ({{ date('H:i', strtotime($item->check_in)) }}{{ $item->check_out ? ' - '. date('H:i', strtotime($item->check_out)) : '' }})
                        @else
                            {{ date('F j, Y',strtotime($item->date_start)) }} @if($item->date_start != $item->date_end)<br>{{ lang('to') }}<br>{{ date('F j, Y',strtotime($item->date_end)) }}@endif
                        @endif
                    </td>
                    <td class="align-middle text-center">{{ $item->total_day }}</td>
                    <td class="align-middle" style="text-wrap: wrap">{{ $item->reason }}</td>
                    <td class="align-middle text-center" style="text-wrap: wrap">{!! $item->status_display !!} <div>{{ $item->notes }}</div></td>
                    <td class="align-middle text-center">
                        @if ($item->status == 0)
                            <a href="#modal-approve" data-url="{{ api_url('sipres', '/absents/'. $item->id . '/approve') }}" data-pdf="{{ minio_url($item->file_pdf) }}" class="mx-1 btn btn-icon btn-sm approve" title="Approve" data-toggle="tooltip">
                                <i class="fas fa-check text-success"></i>
                            </a>
                            <a href="#" data-url="{{ api_url('sipres', '/absents/'. $item->id . '/reject') }}" class="mx-1 btn btn-icon btn-sm reject" title="Reject" data-toggle="tooltip">
                                <i class="fas fa-times-circle text-danger"></i>
                            </a>
                        @endif
                        @if ($item->file_pdf)
                            <a href="{{ minio_url($item->file_pdf) }}" class="mx-1 btn btn-icon btn-sm" data-fancybox title="Surat {{ $item->present_status_name }}" data-toggle="tooltip">
                                <i class="fas fa-file-alt text-info"></i>
                            </a>
                        @endif
                        @if ($item->evidence)
                            <a href="{{ minio_url($item->evidence) }}" class="mx-1 btn btn-icon btn-sm" data-fancybox title="Evidence" data-toggle="tooltip">
                                <i class="fas fa-file-alt"></i>
                            </a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">{{ lang('No data available') }}</td>
                </tr>
            @endforelse
              </tbody>
          </table>
      </div>
      @include('_partials.pagination', ['paginator' => $response])
  </div>
</div>

@endsection
