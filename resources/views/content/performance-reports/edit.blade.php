@extends('layouts/layoutMaster')

@section('title', 'Daily Performance - Edit')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
@endsection

@section('page-style')
    <style>
        .image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: all 0.3s ease-in-out;
        }

        .image:hover {
            box-shadow: 0 0 20px 0 rgba(0, 0, 0, 0.1);
        }
    </style>
@endsection

@section('page-script')
    <script>
        $(document).ready(function() {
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
          });
          $("#submitAll").on('click', function (event) {
              event.preventDefault();
              const form = $(this);
              Swal.fire({
                  icon: 'warning',
                  title: 'Are you sure you want to submit this?',
                  html: `
                      <div class="mb-3">
                          <label for="passphrase">Passphrase</label>
                          <div class="input-group">
                              <input type="password" autocomplete="off" class="form-control" id="passphrase" placeholder="Enter Passphrase">
                                  <a href="#" class="input-group-text" id="btn-passphrase-eye"><i class="fas fa-eye"></i></a>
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
                      formData.append('passphrase', $("#passphrase").val() ?? "");
                      formData.append('notes', $("#notes").val() ?? "");

                      return fetch("{{api_url('performance-reports/'. $performance_report->id.'/submit') }}", {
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
                      location.href = baseUrl + '/performance-reports'
                  }
              });
          });
            $(".add-activity").click(function() {
                $("#activityModalLabel").html("Add Activity");
                $("#activityModal form")[0].reset();
                $("#activityModal .invalid-feedback").html("");
                $("#activityModal .form-control").removeClass("is-invalid");
            });

            $(".edit-activity").click(function() {
                $("#activityModalLabel").html("Ubah Activity");
                $("#id").val($(this).data("id"));
                $("#activity").val($(this).data("activity"));
                $("#volume").val($(this).data("volume"));
                $("#description").val($(this).data("description"));
                $("#activityModal .invalid-feedback").html("");
                $("#activityModal .form-control").removeClass("is-invalid");
            });

            $(".declined").click(function() {
                $("#activityModalLabel").html("Decline");
                $("#activityModal form")[0].reset();
                $("#activityModal .invalid-feedback").html("");
                $("#activityModal .form-control").removeClass("is-invalid");
            });

            ajax_submit('#form-performance-report', response => location.reload());
            ajax_submit('#form-activity', response => location.reload());
            ajax_remove('.remove-activity', response => location.reload());
            ajax_remove('.remove-attachment', response => location.reload());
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
      <a href="{{ route('performance-reports.index') }}">{{ lang('Daily Performance') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('performance-reports.edit', $performance_report->id) }}">{{ lang('Activity') }} </a>
    </li>
  </ol>
</nav>
    <form id="form-performance-report" class="mb-2" action="{{ api_url('performance-reports/'. $performance_report->id) }}" method="post" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-baseline">
                <div class="">
                    <h5>
                        {{ lang('Daily Performance') }} - {{ lang('Edit') }}
                    </h5>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="date">{{ lang('Date') }}</label>
                    <input @if ($performance_report->created_by->id != session('user')->id) readonly @endif type="date" class="form-control"
                        id="date" name="date" value="{{ $performance_report->date }}">
                    <div class="invalid-feedback"></div>
                </div>
                {{-- @if ($performance_report->approved_by == session('user')->email)
                <div class="mb-3">
                    <label for="status">{{ lang('Approval Status') }}</label>
                    <div class="mt-3">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="acc" id="acc1" value="2" {{ $performance_report->status == 2 ? 'checked' : '' }} />
                            <label class="form-check-label" for="acc1">{{ lang('Reject') }}</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="acc" id="acc2" value="1" {{ $performance_report->status == 1 ? 'checked' : '' }} />
                            <label class="form-check-label" for="acc2">{{ lang('Approve') }}</label>
                        </div>
                    </div>
                </div>
                @endif --}}
            </div>
            <div class="card-footer text-end">
                <a class="btn btn-outline-dark" href="{{ route('performance-reports.index') }}">Back</a>
                {{-- <a class="btn btn-outline-primary" target="_blank" href="{{ minio_url('LKH UIII/performance-reports/Laporan Kinerja - ' . $performance_report->create_by->username . ' - ' . $performance_report->create_by->name . ' - ' . $performance_report->date . '.pdf') }}"><i class="fas fa-file-pdf"></i></a> --}}
                <button type="submit" class="btn btn-primary">{{ lang('Save') }}</button>
            </div>
        </div>
    </form>
    <div class="card mb-2">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div class="">
                <h5>
                    {{ lang('Activity') }} {{ lang('Daily Performance') }}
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
                            @permission('activity-create')
                            <a href="#activityModal" data-bs-toggle="modal" class="btn btn-primary add-activity"><i class="fas fa-plus"></i></a>
                            @endpermission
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
                            <th>#</th>
                            <th>{{ lang('Activity') }}</th>
                            <th>{{ lang('Output') }}</th>
                            <th>{{ lang('Volume') }}</th>
                            <th>{{ lang('Description') }}</th>
                            <th>{{ lang('Status') }}</th>
                            <th>{{ lang('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($performance_report->activities as $activity)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $activity->activity }}</td>
                                <td>
                                    @if ($activity->attachment)
                                        <div class="text center">
                                            {{-- @if (session('user')->email == $performance_report->created_by)
                                              <a href="#" class="mb-1 btn btn-icon remove-attachment" title="Delete"
                                              data-url="{{ api_url('activities/' . $activity->id. '/attachment') }}">
                                              <i class="text-danger fas fa-trash"></i>
                                              </a>
                                            @endif
                                            @if (session('user')->email == $performance_report->approved_by)
                                                <a href="#" class="mb-1 btn btn-icon remove-attachment" title="Delete"
                                                    data-url="{{ api_url('activities/' . $activity->id. '/attachment') }}">
                                                    <i class="text-danger fas fa-trash"></i>
                                                </a>
                                                <a href="#" class="mb-1 btn btn-icon remove-attachment" title="Delete"
                                                    data-url="{{ api_url('activities/' . $activity->id. '/attachment') }}">
                                                    <i class="text-danger fas fa-trash"></i>
                                                </a>
                                            @endif --}}
                                            <a href="{{ minio_url($activity->attachment) }}" data-fancybox="attachment" title="View output"
                                                class="btn btn-ou`tline-icon"><i class="text-primary fas fa-circle-info"></i>
                                            </a>
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $activity->volume }}</td>
                                <td>{{ $activity->description }}</td>
                                <td>{!! $activity->status == null ? '<span class="badge bg-secondary">Submitted</span>' : ($activity->status == 0 ? '<span class="badge bg-danger">Rejected</span>' : '<span class="badge bg-success">Approved</span>') !!}</td>
                                <td>
                                    @if ($performance_report->created_by->email == session('user')->email)
                                        <a href="#activityModal" class="btn btn-icon edit-activity mb-2" title="Edit Activity"
                                            data-bs-toggle="modal" data-id="{{ $activity->id }}"
                                            data-activity="{{ $activity->activity }}" data-volume="{{ $activity->volume }}"
                                            data-description="{{ $activity->description }}"><i class="text-warning fas fa-pen"></i>
                                        </a>
                                        <a href="#" class="mb-1 btn btn-icon remove-activity" title="Delete"
                                            data-url="{{ api_url('activities/' . $activity->id) }}">
                                            <i class="text-danger fas fa-trash"></i>
                                        </a>
                                    @endif
                                    @if ($performance_report->approved_by == session('user')->email && $activity->status != 1)
                                    <a href="#" class="mb-1 btn btn-icon" title="Approved"
                                      data-url="">
                                      <i class="text-success fas fa-check"></i>
                                    </a>
                                    <a href="#" class="mb-1 btn btn-icon" title="Decline"
                                      data-url="">
                                      <i class="text-danger fas fa-x"></i>
                                    </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">{{ lang('Data Not Found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
          </div>
          @if(count($performance_report->activities) > 0)
            @php $allApproved = true; @endphp
            @foreach($performance_report->activities as $item)
                @if($item->status != 1)
                    @php $allApproved = false; @endphp
                    @break
                @endif
            @endforeach
            <div class="card-footer text-end">
              <button class="btn btn-success" {{ $allApproved ? '' : 'disabled' }} id="submitAll" type="button">{{ session('user')->email == $performance_report->approved_by ? 'Approve' : 'Submit'  }}</button>
            </div>
          @endif
    </div>


    <div class="modal fade" id="activityModal" tabindex="-1" aria-labelledby="activityModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="form-activity" action="{{ api_url('activities') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="activityModalLabel"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="performance_report_id" value="{{ $performance_report->id }}">
                        <input type="hidden" id="id" name="id">
                        <div class="mb-3">
                            <label for="activity">{{ lang('Activity') }}</label>
                            <input type="text" name="activity" id="activity" class="form-control"
                                placeholder="Entry Activity" autocomplete="off">
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="volume">Volume</label>
                            <input type="text" name="volume" id="volume" class="form-control"
                                placeholder="Entry Volume" autocomplete="off">
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="attachment">{{ lang('Attachment') }}</label>
                            <input type="hidden" name="attachments[0][name]" value="attachment">
                            <input type="hidden" name="attachments[0][path]" value="lkh/attachments">
                            <input accept=".pdf" type="file" name="attachments[0][file]" id="attachment" class="form-control">
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="description">{{ lang('Description') }}</label>
                            <textarea name="description" id="description" class="form-control" placeholder="Entry Description" autocomplete="off"></textarea>
                            <span class="invalid-feedback"></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">{{ lang('Save') }}</button>
                        <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal">{{ lang('Close') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
