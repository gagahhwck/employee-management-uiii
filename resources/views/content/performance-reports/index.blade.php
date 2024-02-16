@extends('layouts/layoutMaster')

@section('title', 'Daily Performance')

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
        $(document).ready(function() {
            $('#pdfModal').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget)
                var url = button.data('url')
                var modal = $(this)
                modal.find('#embed-pdf').attr('src', url)
            });
            $("#pdfModal").on('hidden.bs.modal', function() {
                $("#embed-pdf").attr('src', '');
            });
            ajax_remove('.remove', response => location.reload());

            $(".form-approve").on('submit',function(event) {
                event.preventDefault();
                form = $(this);
                Swal.fire({
                    title: 'Are you sure want to approve this?',
                    html: `
                        <div class="mb-3">
                            <label for="reason">Passphrase</label>
                            <input type="password" autocomplete="off" class="form-control" id="passphrase" placeholder="Enter Passphrase">
                        </div>
                        <div class="mb-3">
                            <label for="reason">Reason</label>
                            <textarea class="form-control" id="reason" placeholder="Enter Reason"></textarea>
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonText: 'Approve',
                    showLoaderOnConfirm: true,
                    preConfirm: (passphrase) => {
                        return fetch($(form).attr('action'), {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                Authorization: 'Bearer ' + authorization,
                                'key': apiKey,
                            },
                            body: JSON.stringify({
                                passphrase: $("#passphrase").val(),
                                notes: $("#reason").html(),
                            })
                        }).then(response => response.json()).then(response => {
                            if (!response.success) {
                                throw new Error(response.message)
                            }
                            return response;
                        }).catch(error => {
                            Swal.showValidationMessage(
                                `${error.message}`
                            )
                        })
                    },
                    allowOutsideClick: () => !Swal.isLoading()
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            icon: result.value.success ? 'success' : 'error',
                            title: result.value.success ? 'Success' : 'Failed',
                            text: result.value.message
                        })
                        location.reload();
                    }
                });
            });
        });
        sort_table();
    </script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="javascript:void(0);">{{ lang('Daily Performance') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
      <div class="">
          <h5>
              {{ lang('Daily Performance') }}
          </h5>
      </div>
      <div class="">
          <form>
              <div class="input-group">
                  <input type="text" class="form-control" name="q" placeholder="Search"
                      value="{{ request()->q }}">
                  <div class="input-group-append">
                      <button class="btn btn-outline-secondary" type="submit">
                          <i class="fas fa-search"></i>
                      </button>
                      <a class="btn btn-primary" href="{{ route('performance-reports.create') }}">
                          <i class="fas fa-plus"></i>
                      </a>
                  </div>
              </div>
          </form>
      </div>
  </div>
  <div class="card-datatable table-responsive">
    <div class="table-responsive">
        <table class="table table-striped table-hover border-top">
            <thead>
                <tr>
                    <th>{{ lang('Employee') }}</th>
                    <th><a href="#" class="th-link" data-sort="date">{{ lang('Date') }}</a></th>
                    <th>{{ lang('Activity') }}</th>
                    <th>{{ lang('Status') }}</th>
                    <th><a href="#" class="th-link" data-sort="created_at">{{ lang('Created At') }}</a></th>
                    <th><a href="#" class="th-link" data-sort="updated_at">{{ lang('Updated At') }}</a></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($response->data as $item)
                    <tr>
                        <td>
                          <div class="d-flex align-items-center">
                            <a class="me-2" href="{{ $item->create_by->avatar ? minio_url($item->create_by->avatar) : '/storage/noavatar.png' }}" data-fancybox>
                              <img src="{{ $item->create_by->avatar ? minio_url($item->create_by->avatar) : '/storage/noavatar.png' }}" alt="Profile Picture" class="profile-img" style="width: 50px; height: 50px;">
                            </a>
                            <div style="">
                              {{ isset($item->create_by) ? $item->create_by->name : '' }}<br>
                              <span class="text-sm text-muted">{{ $item->create_by->username }}</span>
                            </div>
                          </div>
                        </td>
                        <td>{{ hari(date('N', strtotime($item->date))) }}, {{ tgl($item->date) }}</td>
                        <td>
                            <ul class="pl-4">
                                @foreach ($item->activities as $activity)
                                    <li>{{ $activity->activity }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>{!! $item->status_display !!}</td>
                        <td>{{ tgl(date('Y-m-d', strtotime($item->created_at))) . ' - ' . date('H:i', strtotime($item->created_at)) }}</td>
                        <td>{{ tgl(date('Y-m-d', strtotime($item->updated_at))) . ' - ' . date('H:i', strtotime($item->updated_at)) }}</td>
                        <td>
                            {{-- <a class="mb-1 btn btn-icon" title="Detail"
                                href="{{ route('performance-reports.show', $item->id) }}"><i
                                    class="text-primary fas fa-circle-info"></i></a> --}}

                            @if ($item->file_pdf)
                            <a class="mb-1 btn btn-icon" title="Display PDF" data-fancybox="pdf"
                                href="{{ minio_url($item->file_pdf) }}">
                                <i class="text-info fas fa-file-pdf"></i>
                            </a>
                            @endif

                            @permission('performance-report-edit')
                            @if (($item->create_by->email == session('user')->email) || $item->approved_by == session('user')->email && $item->status == 0)
                            <a class="mb-1 btn btn-icon" title="Edit"
                                        href="{{ route('performance-reports.edit', $item->id) }}"><i
                                            class="text-warning fas fa-pen"></i></a>
                                @endif
                            @endpermission

                            @permission('performance-report-delete')
                                  @if (($item->create_by->email == session('user')->email) && $item->status == 0)
                                    <a href="#" class="mb-1 btn btn-icon remove" title="Delete"
                                        data-url="{{ api_url('performance-reports/' . $item->id) }}">
                                        <i class="text-danger fas fa-trash"></i>
                                    </a>
                                  @endif
                            @endpermission
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center">{{ lang('Data Not Found') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
      </div>
    </div>
  <div class="card-footer clearfix">
      @include('_partials.pagination', ['paginator' => $response])
  </div>
</div>

<div class="modal fade" id="pdfModal" aria-labelledby="pdfModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pdfModalLabel">{{ lang('Daily Performance Report') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="pdf-body">
                    <iframe id="embed-pdf" src="" frameborder="0" width="100%" height="450px"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
