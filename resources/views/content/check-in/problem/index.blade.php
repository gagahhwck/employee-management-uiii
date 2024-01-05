@extends('layouts/layoutMaster')

@section('title', lang('Apps Problem Report'))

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
        ajax_submit("#form-absents", (response) => location.href = baseUrl + '/laporan-aplikasi-bermasalah');
        ajax_remove('.remove', (response) => location.href = baseUrl + '/laporan-aplikasi-bermasalah');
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
      <a href="{{ route('absents.problem') }}">{{ lang('Apps Problem Report') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div class="">
        <h5>
            {{ lang('Apps Problem Report') }}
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
                  <a href="{{ route('absents.problem') }}" class="btn btn-outline-info" data-toggle="tooltip" title="Reset" style="z-index: 0;"><i class="fas fa-undo"></i></a>
                  <a href="{{ route('absents.problem.create') }}" class="btn btn-primary" data-toggle="tooltip" title="Add New Absent" style="z-index: 0;"><i class="fas fa-plus"></i></a>
            </div>
        </form>
    </div>
  </div>
  <div class="card-body">
    <div class="table-responsive">
        <table class="table">
            <thead class="table-dark">
                <tr>
                  <th>{{ lang('Present Status') }}</th>
                  <th>{{ lang('Date') }}</th>
                  <th>{{ lang('Check-In') }}</th>
                  <th>{{ lang('Check-Out') }}</th>
                  <th>{{ lang('Reason') }}</th>
                  <th>{{ lang('Approval') }}</th>
                  <th>{{ lang('Action') }}</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($response->data as $item)
                <tr>
                    <td class="align-middle">{{ $item->present_status->name }}</td>
                    <td class="align-middle">{{ date('d/m/Y',strtotime($item->date_start)) }}</td>
                    <td class="align-middle" style="text-wrap: wrap">{{ date('H:i',strtotime($item->check_in)) }}</td>
                    <td class="align-middle" style="text-wrap: wrap">{{ $item->check_out ? date('H:i',strtotime($item->check_out)) : '' }}</td>
                    <td class="align-middle" style="text-wrap: wrap">{{ $item->reason }}</td>
                    <td class="align-middle" style="text-wrap: wrap">{{ $item->status_display }} {{ $item->reason_rejected_head ? ' - ' . $item->reason_rejected_head : '' }} {{ $item->reason_rejected_okh ? ' - ' . $item->reason_rejected_okh : '' }}</td>
                    <td>
                        @if ($item->evidence)
                            <a href="{{ minio_url($item->evidence) }}" class="mx-2 btn btn-icon btn-sm" data-fancybox title="Evidence" data-toggle="tooltip">
                                <i class="fas fa-file-alt"></i>
                            </a>
                        @endif
                        @if ($item->status == 0)
                            @permission('absent-edit')
                                <a href="{{ route('absents.problem.edit', $item->id) }}" class="btn btn-sm btn-success" title="Edit" data-toggle="tooltip">
                                    <i class="fas fa-edit"></i>
                                </a>
                            @endpermission
                            @permission('absent-delete')
                                <a href="#" data-url="{{ api_url('/absents/'. $item->id) }}" class="btn btn-sm btn-danger remove" title="Delete" data-toggle="tooltip">
                                    <i class="fas fa-trash"></i>
                                </a>
                            @endpermission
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
  <div class="card-footer">
    @include('_partials.pagination', ['paginator' => $response])
  </div>
</div>

@endsection
