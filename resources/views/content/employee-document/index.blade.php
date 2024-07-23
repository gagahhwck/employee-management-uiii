@extends('layouts/layoutMaster')
@section('title', lang('Manage Employee Documents'))

@section('page-style')
<style>
  .profile-pic {
    width: 150px; /* adjust as needed */
    height: 150px; /* adjust as needed */
    border-radius: 50%;
    object-fit: cover;
    object-position: top;
  }

  .radius-10 {
    border-radius: 10px;
  }
</style>
@endsection

@section('page-script')
  <script>
    $('document').ready(function(){
      table_datatable('#table-documents', 0 , 'desc', 20);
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
      <a href="javascript:void(0);">{{ lang('Employee Documents') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Manage Employee Documents') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
      <h5>{{ lang('Manage Employee Documents') }}</h5>
    </div>
    <div>
      <form>
        <div class="input-group">
            <input type="text" class="form-control" name="q" placeholder="Search"
              value="{{ request()->q }}">
              <button class="btn btn-outline-secondary" type="submit">
                  <i class="fas fa-search"></i>
              </button>
              <a class="btn btn-primary" href="{{ route('manage-dokumen-pribadi.create') }}">
                  <i class="fas fa-plus"></i>
                  {{ lang('Add') }}
              </a>
        </div>
      </form>
    </div>
  </div>
  <div class="card-body">
    <table class="table table-bordered" id="table-documents">
      <thead class="table-dark">
        <tr>
          <th><input type="checkbox" id="checkAllDocument"></th>
          <th>{{ lang('Type') }}</th>
          <th>{{ lang('Nrp') }}</th>
          <th>{{ lang('Employee Name') }}</th>
          <th>{{ lang('Document Date') }}</th>
          <th>{{ lang('Input Date') }}</th>
          <th>{{ lang('Approval Date') }}</th>
          <th>{{ lang('Approval Status') }}</th>
          <th>{{ lang('Action') }}</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($response as $item)
        <tr>
          <td><input type="checkbox"></td>
          <td>{{ $item->type_name }}</td>
          <td>{{ $item->identify_number }}</td>
          <td>{{ $item->fullname }}</td>
          <td>{{ $item->document_date ? date('d-F-Y', strtotime($item->document_date)) : '' }}</td>
          <td>{{ $item->created_at ? date('d-F-Y', strtotime($item->created_at)) : '' }}</td>
          <td>{{ $item->approval_final_date ? date('d-F-Y', strtotime($item->approval_final_date)) : '' }}</td>
          <td class="text-center">{!! $item->approval_final_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
          <td>
            <a class="btn" href="{{ route('data-status-pegawai.show' , $item->document_id) }}" data-bs-toggle="tooltip" title="{{ lang('Detail') }}">
              <i class="text-info fas fa-info-circle"></i>
            </a>
            @if ($item->approval_final_status == 0)
            <a class="btn" href="{{ route('data-status-pegawai.edit', $item->document_id) }}" data-bs-toggle="tooltip" title="{{ lang('Edit') }}">
              <i class="text-warning fas fa-pen"></i>
            </a>
            @endif
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="8" class="text-center">{{ lang('No Data Available') }}</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
