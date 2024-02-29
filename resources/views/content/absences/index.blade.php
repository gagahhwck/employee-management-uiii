@extends('layouts/layoutMaster')

@section('title', lang('Absences'))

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
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script>
    $('document').ready(function(){
        ajax_submit("#form-absents", (response) => location.href = baseUrl + '/ketidakhadiran');
        ajax_remove('.remove', (response) => location.href = baseUrl + '/ketidakhadiran');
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
      <a href="javascript:void(0);">{{ lang('Absences') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div class="">
        <h5>
            {{ lang('Absences') }}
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
                  <a href="{{ route('absents.Absences') }}" class="btn btn-outline-info" data-toggle="tooltip" title="Reset" style="z-index: 0;"><i class="fas fa-undo"></i></a>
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
                  <th>Letter Number</th>
                  <th class="text-center">Absent Status</th>
                  <th class="text-center">{{ lang('Date') }}</th>
                  <th>{{ lang('Reason') }}</th>
                  <th class="text-center">{{ lang('Status') }}</th>
                  <th>{{ lang('Action') }}</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($response->data as $item)
            <tr>
              <td>{{ $item->letter_number }}</td>
              <td class="align-middle text-center">{{ $item->detail_present_status_id ? $item->detail_present_status->name : $item->present_status->name }}</td>
              <td class="align-middle text-center">{{ date('d/m/Y',strtotime($item->date_start)) }} {{ $item->date_end != $item->date_start ? ' - ' . date('d/m/Y',strtotime($item->date_end)) : '' }}</td>
              <td class="align-middle" style="text-wrap: wrap">{{ $item->reason }}</td>
              <td class="align-middle text-center">{!! $item->status_display !!}</td>
              <td class="align-middle">
                  @if ($item->status == 0 || $item->status == 3)
                      @permission('absent-edit')
                          <a href="{{ route('ketidakhadiran.edit', $item->id) }}" class="mx-2" title="Edit" data-toggle="tooltip">
                              <i class="fas fa-edit text-success"></i>
                          </a>
                      @endpermission
                      @permission('absent-delete')
                          {{-- <a href="#" data-url="{{ api_url('/absents/'. $item->id) }}" class="mx-2 remove" title="Delete" data-toggle="tooltip">
                              <i class="fas fa-trash text-danger"></i>
                          </a> --}}
                      @endpermission
                  @endif
                  <a href="{{ minio_url($item->file_pdf) }}" class="mx-2" data-fancybox title="Surat {{ $item->present_status->name }}" data-toggle="tooltip">
                      <i class="fas fa-file-alt text-info"></i>
                  </a>
                  @if ($item->evidence)
                      <a href="{{ minio_url($item->evidence) }}" class="mx-2" data-fancybox title="Evidence" data-toggle="tooltip">
                          <i class="fas fa-file-alt"></i>
                      </a>
                  @endif
              </td>
          </tr>
          @empty
          <tr>
              <td colspan="6" class="text-center">{{ lang('No Data Available') }}</td>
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

@endsection
