@extends('layouts/layoutMaster')

@section('title', lang('Attendance'))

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
  sort_table();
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
      $('.btn-view-pdf').click(function (event) {
          event.preventDefault();
          $("#iframe-pdf").attr('src', 'https://e-office.uiii.ac.id/pdf-js?url_pdf='+ $(this).data('url'));
          $("#btn-download").attr('href', $(this).data('url'));
          $("#modal-view-pdf").modal('show');
      });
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
                          Authorization: 'Bearer ' + authorization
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
                  })
                  .then(response => response.json())
                  .then(response => {
                      if (!response.success) {
                          $.each(response.errors, function(key, value) {
                              $.each(value, function(i, e) {
                                  toastr.error(e);
                              })
                          })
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
      <a href="javascript:void(0);">{{ lang('Attendance') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-header">
    <h5>
      {{ lang('Attendance') }}
  </h5>
  </div>
  <div class="card-body">
    <form autocomplete="off">
      <div class="input-group">
          <input type="search" name="q" id="q" class="form-control" value="{{ request('q') }}" placeholder="Search . . .">
          <div class="input-group-append">
              <button class="btn btn-outline-primary" type="submit" style="z-index: 0;">
                  <i class="fas fa-search"></i>
              </button>
          </div>
      </div>
    </form>
    <div class="table-responsive mt-3">
      <table class="table table-sm table-striped table-hover">
          <thead>
              <tr>
                  <th>Employee</th>
                  <th>Letter Number</th>
                  <th class="text-center">Absence Status</th>
                  <th class="text-center">Date</th>
                  <th class="text-center">Total Day</th>
                  <th>Reason</th>
                  <th class="text-center">Status</th>
                  <th class="text-center">Action</th>
                  <th class="text-center">Created At</th>
                  <th class="text-center">Updated At</th>
              </tr>
          </thead>
          <tbody>
              @forelse ($response->data as $item)
                  <tr>
                      <td class="align-middle" style="text-wrap: wrap">
                          <div class="media align-items-center">
                              <a href="{{ $item->absent->user->avatar ? minio_url($item->absent->user->avatar) : 'https://sso.uiii.ac.id/storage/noavatar.png' }}" data-fancybox class="avatar rounded-circle mr-3">
                                  <img alt="Image placeholder" src="{{ $item->absent->user->avatar ? minio_url($item->absent->user->avatar) : 'https://sso.uiii.ac.id/storage/noavatar.png' }}">
                              </a>
                              <div class="media-body">
                                  <span class="name mb-0 text-sm">{{ $item->absent->user->name }}</span><br>
                                  <span class="name mb-0 text-muted" style="font-size: 10pt">{{ $item->absent->user->username }}</span>
                              </div>
                          </div>
                      </td>
                      <td class="align-middle text-center">{{ $item->absent->letter_number }}</td>
                      <td class="align-middle text-center">{{ $item->absent->detail_present_status_id != null ? $item->absent->detail_present_status->name : ($item->absent->present_status->name ?? '-')  }}</td>
                      <td class="align-middle text-center">
                          @if (in_array($item->absent->present_status_id, [9,11]))
                              {{ date("l", strtotime($item->absent->date_start)) }} <br> {{ date('F j, Y',strtotime($item->absent->date_start)) }} <br> ({{ date('H:i', strtotime($item->absent->check_in)) }}{{ $item->absent->check_out ? ' - '. date('H:i', strtotime($item->absent->check_out)) : '' }})
                          @else
                              {{ date("l", strtotime($item->absent->date_start)) }} <br> {{ date('F j, Y',strtotime($item->absent->date_start)) }} @if($item->absent->date_start != $item->absent->date_end)<br>to<br> {{ date("l", strtotime($item->absent->date_end)) }} <br>{{ date('F j, Y',strtotime($item->absent->date_end)) }}@endif
                          @endif
                      </td>
                      <td class="align-middle text-center">{{ day_work($item->absent->date_start,$item->absent->date_end) }}</td>
                      <td class="align-middle" style="text-wrap: wrap">{{ $item->absent->reason }}</td>
                      <td class="align-middle text-center" style="text-wrap: wrap">{!! $item->status_display !!} <div>{{ $item->notes }}</div></td>
                      <td class="align-middle text-center">
                          @if ($item->status == 0)
                              <a href="#modal-approve" data-url="{{ api_url('/absents/'. $item->id . '/approve') }}" data-pdf="{{ minio_url($item->absent->file_pdf) }}" class="mx-1 btn btn-icon btn-sm approve" title="Approve" data-toggle="tooltip">
                                  <i class="fas fa-check text-success"></i>
                              </a>
                              <a href="#" data-url="{{ api_url('/absents/'. $item->id . '/reject') }}" class="mx-1 btn btn-icon btn-sm reject" title="Reject" data-toggle="tooltip">
                                  <i class="fas fa-times-circle text-danger"></i>
                              </a>
                          @endif
                          @if ($item->absent->file_pdf)
                              <a href="#modal-view-pdf" data-url="{{ minio_url($item->absent->file_pdf) }}" class="mx-1 btn btn-icon btn-sm btn-view-pdf" title="Surat {{ $item->absent->detail_present_status_id ? $item->absent->detail_present_status->name : $item->absent->present_status->name }}" data-toggle="tooltip">
                                  <i class="fas fa-file-alt text-info"></i>
                              </a>
                          @endif
                          @if ($item->absent->evidence)
                              @if (pathinfo($item->absent->evidence, PATHINFO_EXTENSION) == 'pdf')
                                  <a href="#modal-view-pdf" data-url="{{ minio_url($item->absent->evidence) }}" class="mx-1 btn btn-icon btn-sm btn-view-pdf" title="Evidence" data-toggle="tooltip">
                                      <i class="fas fa-file-alt"></i>
                                  </a>
                              @else
                                  <a href="{{ minio_url($item->absent->evidence) }}" class="mx-1 btn btn-icon btn-sm" data-fancybox title="Evidence" data-toggle="tooltip">
                                      <i class="fas fa-file-alt"></i>
                                  </a>
                              @endif
                          @endif
                      </td>
                      <td class="align-middle text-center">
                          {{ date("l", strtotime($item->created_at)) }} <br> {{ date('F j, Y',strtotime($item->created_at)) }} <br> {{ date('H:i:s', strtotime($item->created_at)) }}
                      </td>
                      <td class="align-middle text-center">
                          {{ date("l", strtotime($item->updated_at)) }} <br> {{ date('F j, Y',strtotime($item->updated_at)) }} <br> {{ date('H:i:s', strtotime($item->updated_at)) }}
                      </td>
                  </tr>
              @empty
                  <tr>
                      <td colspan="10" class="text-center">No data available</td>
                  </tr>
              @endforelse
          </tbody>
      </table>
    </div>
    <div class="card-footer">
      @include('_partials.pagination', ['paginator' => $response])
    </div>
  </div>
</div>

<div class="modal fade" id="modal-view-pdf" tabindex="-1" role="dialog" aria-labelledby="statusLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
          <div class="modal-body">
              <iframe id="iframe-pdf" class="w-100" height="900px;" src="" frameborder="0"></iframe>
              <div class="text-center mt-3">
                  <a target="_blank" id="btn-download" href="" class="btn btn-success">
                      Download <i class="fas fa-download"></i>
                  </a>
              </div>
          </div>
      </div>
  </div>
</div>
@endsection
