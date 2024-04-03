@extends('layouts/layoutMaster')

@section('title', lang('Leave'))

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
      .profile-pic {
        width: 150px; /* adjust as needed */
        height: 150px; /* adjust as needed */
        border-radius: 50%;
        object-fit: cover;
        object-position: top;
      }
    </style>
@endsection

@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script>
    $('document').ready(function(){
        ajax_submit("#form-absents", (response) => location.href = baseUrl + '/ketidakhadiran');
        ajax_remove('.remove', (response) => location.href = baseUrl + '/ketidakhadiran');
        $(".status").click(function () {
            Swal.fire({
                title: 'Please Wait !',
                html: 'Processing...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                },
            });
            $.get($(this).data('url'), function (response) {
                Swal.close();
                $("#modal-status").modal('show');
                html  = '<ul class="mb-0">';
                $.each(response.data.approvals, function (key, item) {
                    html += `<li>
                                ${item.user.name}<br>`;
                    if (response.data.status != 4) {
                        if (item.status == 0) {
                            html += '<span class="badge badge-info">Pending</span>';
                        } else if (item.status == 1) {
                            html += '<span class="badge badge-success">Approved</span>';
                            html += ` <span class="badge badge-info">at ${moment(item.updated_at).format('DD/MM/YYYY HH:mm:ss')}</span>`;
                        } else {
                            html += '<span class="badge badge-danger">Reject</span>';
                            html += ` <span class="badge badge-info">at ${moment(item.updated_at).format('DD/MM/YYYY HH:mm:ss')}</span>`;
                        }
                        html += `<br><span class="badge badge-light">${item.notes ?? ''}</span>`;
                    }
                });
                html += '</ul>';
                $(".modal-body").html(html);
            });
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
      <a href="{{ route('absents.Absences') }}">{{ lang('Leave') }}</a>
    </li>
  </ol>
</nav>
<div class="row justify-content-center">
  @foreach ($response->cuti as $item)
  <div class="col-xl-2 col-lg-2 col-md-4 col-sm-4 col-6 mb-3">
    <div class="card">
      <div class="card-body text-center" style="height: 140px;">
        <span class="d-block mb-1">{{ $item->name }}</span>
        <h2 class="mb-0">{{ $item->count }}</h2>
      </div>
    </div>
  </div>
  @endforeach
</div>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div class="">
        <h5>
            {{ lang('Leave') }}
        </h5>
    </div>
    <div class="">
        <form>
            <div class="input-group">
                <input type="text" class="form-control" name="q" placeholder="Search"
                    value="{{ request()->q }}">
                    <button class="btn btn-outline-secondary" type="submit">
                      <i class="fas fa-search"></i>
                  </button>
                  <a href="{{ route('ketidakhadiran.create') }}" class="btn btn-primary" data-toggle="tooltip" title="Add New Absent" style="z-index: 0;"><i class="fas fa-plus"></i></a>
            </div>
        </form>
    </div>
  </div>
  <div class="card-body">
    <div class="table-responsive">
        <table class="table">
            <thead class="table-dark">
                <tr>
                  <th>{{ lang('Employee') }}</th>
                  <th>{{ lang('Letter Number') }}</th>
                  <th class="text-center">{{ lang('Absence Status') }}</th>
                  <th width=30% class="text-center">{{ lang('Date') }}</th>
                  <th class="text-center">{{ lang('Total Day') }}</th>
                  {{-- <th>{{ lang('Reason') }}</th> --}}
                  <th class="text-center">{{ lang('Status') }}</th>
                  <th class="text-center">{{ lang('Action') }}</th>
                </tr>
            </thead>
            <tbody>
              @forelse ($response->data as $item)
              <tr>
                  <td class="align-middle" style="text-wrap: wrap">
                      <div class="media align-items-center">
                          <a href="{{ $item->user->mapping_employee_user ? $item->user->mapping_employee_user->employee->photo_url : 'https://sso.uiii.ac.id/storage/noavatar.png' }}" data-fancybox class="avatar rounded-circle mr-3">
                              <img alt="Image placeholder" src="{{ $item->user->mapping_employee_user->employee->photo_url ? $item->user->mapping_employee_user->employee->photo_url : 'https://sso.uiii.ac.id/storage/noavatar.png' }}" class="profile-pic" style="width: 50px; height: 50px;">
                          </a>
                          <div class="media-body">
                              <span class="name mb-0 text-sm">{{ $item->user->name }}</span><br>
                              <span class="name mb-0 text-muted" style="font-size: 10pt">{{ $item->user->username }}</span>
                          </div>
                      </div>
                  </td>
                  <td class="align-middle">{{ $item->letter_number }}</td>
                  <td class="align-middle text-center">{{ $item->detail_present_status_id ? $item->detail_present_status->name : $item->present_status->name }}</td>
                  <td class="align-middle text-center">
                      @if (in_array($item->present_status_id, [9,11]))
                        {{ date('d-m-y',strtotime($item->date_start)) }} <br> ({{ date('H:i', strtotime($item->check_in)) }}{{ $item->check_out ? ' - '. date('H:i', strtotime($item->check_out)) : '' }})
                      @else
                        {{ date('d-m-y',strtotime($item->date_start)) }} @if($item->date_start != $item->date_end)<br>to<br>{{ date('d-m-y',strtotime($item->date_end)) }}@endif
                      @endif
                  </td>
                  <td class="align-middle text-center">{{ day_work($item->date_start,$item->date_end) }}</td>
                  {{-- <td class="align-middle" style="text-wrap: wrap">{{ $item->reason }}</td> --}}
                  <td class="align-middle text-center" style="text-wrap: wrap"><a href="#modal-status" class="status" data-url="{{ api_url("/absents/$item->id") }}">{!! $item->status_display !!}</a></td>
                  <td class="align-middle text-center">
                      @if (($item->status == 0 || $item->status == 3) && $item->user_id == session('user')->email)
                          @permission('absent-edit')
                              <a href="{{ route('ketidakhadiran.edit', $item->id) }}" class="mx-2" title="Edit" data-toggle="tooltip">
                                  <i class="fas fa-edit text-success"></i>
                              </a>
                          @endpermission
                          @permission('absent-delete')
                              <a href="#" data-url="{{ api_url('/absents/'. $item->id) }}" class="mx-2 remove" title="Delete/Cancel" data-toggle="tooltip">
                                  <i class="fas fa-ban text-danger"></i>
                              </a>
                          @endpermission
                      @endif
                      @if ($item->file_pdf)
                          <a href="{{ minio_url($item->file_pdf) }}" class="mx-2" data-fancybox title="Surat {{ $item->present_status->name }}" data-toggle="tooltip">
                              <i class="fas fa-file-alt text-info"></i>
                          </a>
                      @endif
                      @if ($item->evidence)
                          <a href="{{ minio_url($item->evidence) }}" class="mx-2" data-fancybox title="Evidence" data-toggle="tooltip">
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
  </div>
  <div class="card-footer">
    @include('_partials.pagination', ['paginator' => $response])
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modal-status" tabindex="-1" role="dialog" aria-labelledby="statusLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body"></div>
        </div>
    </div>
</div>

@endsection
