@extends('layouts/layoutMaster')

@section('title', lang('Absences Approval'))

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
        ajax_submit('.approve', response => location.reload());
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
      <a href="javascript:void(0);">{{ lang('Employee Absents') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('absents.problem') }}">{{ lang('Absences Approval') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-header">
      <h5 class="m-0 pt-1">{{ lang('Absences Approval') }}</h5>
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
          <table class="table">
              <thead class="table-dark">
                  <tr>
                      <th>{{ lang('Name') }}</th>
                      <th>{{ lang('Present Status') }}</th>
                      <th>{{ lang('Date') }}</th>
                      <th>{{ lang('Reason') }}</th>
                      <th>{{ lang('Status') }}</th>
                      <th>{{ lang('Action') }}</th>
                  </tr>
              </thead>
              <tbody>
                  @forelse ($response->data as $item)
                      <tr>
                          <td class="align-middle" style="text-wrap: wrap">{{ $item->user->name }}</td>
                          <td class="align-middle">{{ $item->present_status->name }}</td>
                          <td class="align-middle">
                              @if (in_array($item->present_status_id, [9,11]))
                                  {{ date('d/m/Y',strtotime($item->date_start)) }} ({{ date('H:i', strtotime($item->check_in)) }}{{ $item->check_out ? ' - '. date('H:i', strtotime($item->check_out)) : '' }})
                              @else
                                  {{ date('d/m/Y',strtotime($item->date_start)) }} to {{ date('d/m/Y',strtotime($item->date_end)) }}
                              @endif
                          </td>
                          <td class="align-middle" style="text-wrap: wrap">{{ $item->reason }}</td>
                          <td class="align-middle" style="text-wrap: wrap">{{ $item->status_display }} {{ $item->reason_rejected_head ? ' - ' . $item->reason_rejected_head : '' }} {{ $item->reason_rejected_okh ? ' - ' . $item->reason_rejected_okh : '' }}</td>
                          <td>
                              @if ($item->evidence)
                                  <a href="{{ minio_url($item->evidence) }}" class="mx-2 btn btn-icon btn-sm" data-fancybox title="Evidence" data-toggle="tooltip">
                                      <i class="fas fa-file-alt"></i>
                                  </a>
                              @endif
                              @if (($item->status == 1 && (session('user')->employee && isset(session('user')->employee->position) && session('user')->employee->position->code == 'KTU.Dir.OKH')) ||
                                  ($item->status == 0 && (session('user')->employee && isset(session('user')->employee->position) && session('user')->employee->position->code != 'KTU.Dir.OKH'))
                              )
                                  @permission('absent-approve')
                                      <form action="{{ api_url('/absents/'. $item->id . '/approve') }}" method="post" class="d-inline approve">
                                          @csrf
                                          <button type="submit" class="mx-2 btn btn-icon btn-sm" title="Approve" data-toggle="tooltip">
                                              <i class="fas fa-check text-success"></i>
                                          </button>
                                      </form>
                                  @endpermission
                                  @permission('absent-reject')
                                      <a href="#" data-url="{{ api_url('/absents/'. $item->id . '/reject') }}" class="mx-2 btn btn-icon btn-sm reject" title="Reject" data-toggle="tooltip">
                                          <i class="fas fa-times-circle text-danger"></i>
                                      </a>
                                  @endpermission
                              @endif
                          </td>
                      </tr>
                  @empty
                      <tr>
                          <td colspan="6" class="text-center">No data available</td>
                      </tr>
                  @endforelse
              </tbody>
          </table>
      </div>
      @include('_partials.pagination', ['paginator' => $response])
  </div>
</div>

@endsection
