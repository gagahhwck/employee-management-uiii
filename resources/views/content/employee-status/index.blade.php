@extends('layouts/layoutMaster')
@section('title', lang('Employee Personal Data'))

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


@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Employee Status') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Employee Status Data') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <div class="row mb-5">
      <div class="col-md-2 text-center">
        <img src="{{ $avatar ? $avatar : asset(Storage::url('noavatar.png'))}}" alt="{{ $avatar ? $avatar : asset(Storage::url('noavatar.png')) }}" class="img-fluid profile-pic">
      </div>
      <div class="col-md-6">
        <p class="fs-3 fw-bold mb-0">{{ $data->name }}</p>
        <p class="mb-0">{{ $data->username }}</p>
        <p class="mb-0">{{ $data->mapping_employee_user->employee->position_history ? $data->mapping_employee_user->employee->position_history->position->detail_name : '-' }}</p>
        <p>{{ $personal->employee_status }}</p>
        <p>
          @php
                $work_start_date = Carbon\Carbon::parse($personal->work_start_date)->diff(Carbon\Carbon::now());
                echo lang('PERIOD OF EMPLOYMENT').' '. (session('locale') == 'id' ? $work_start_date->y . ' TAHUN ' . $work_start_date->m . ' BULAN ' . $work_start_date->d . ' HARI' : $work_start_date->y . ' YEAR ' . $work_start_date->m . ' MONTH ' . $work_start_date->d . ' DAY')
          @endphp
        </p>
      </div>
      <div class="col-md-3"></div>
    </div>
    <hr>
    <div class="row">
      <div class="col-md-6 text-center" data-bs-toggle="tooltip" title="{{ lang('Years') }}">
        <i class="fa-solid fa-cake-candles fa-2xl"></i>
        <p class="fs-normal my-2">{{ $personal->age ? Carbon\Carbon::parse($personal->birthdate)->diff(Carbon\Carbon::now())->y .' '. strtoupper(lang('Years')) : '-'}}</p>
      </div>
      <div class="col-md-6 text-center" data-bs-toggle="tooltip" title="{{ lang('Employee Status') }}">
        <i class="fa-solid fa-user-graduate fa-2xl"></i>
        <p class="fs-normal my-2">@if($graduate){{ $graduate->education_categories .' - '. ucwords(strtoupper($graduate->program_name)) }}@endif</p>
      </div>
    </div>
    <hr class="border-bottom border-1">
    <div>
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-tabs-line-card-active">{{ lang('Employee Classification Details') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-tabs-functional-position">{{ lang('Functional Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-tabs-functional-inpasing">{{ lang('Inpassing and Promotion') }}</button>
        </li>
      </ul>
      <div class="tab-content">
        <div class="tab-pane fade show active" id="navs-tabs-line-card-active" role="tabpanel">
          <div class="d-flex justify-content-between align-items-baseline mb-3">
            <div>
              <span>{{ lang('History of Employee Classification Details') }}</span>
            </div>
            {{-- <div>
              <a class="btn btn-success" href="#">{{ lang('Add Data') }}</a>
            </div> --}}
          </div>
          <table class="table table-responsive table-bordered">
            <thead class="table-dark">
              <tr>
                <th>No.</th>
                <th>{{ lang('Employee Classification Detail') }}</th>
                <th>{{ lang('Employee Status') }}</th>
                <th>{{ lang('Work Start Date') }}</th>
                <th>{{ lang('Duration') }}</th>
                <th>{{ lang('Approval Status') }}</th>
                <th>{{ lang('Active Status') }}</th>
                <th>{{ lang('Action') }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($response as $item)
              <tr>
                <td>{{ no($response, $loop) }}</td>
                <td>{{ $item->employmentstatusname }}</td>
                <td>{{ $item->employmentcategoryname }}</td>
                <td>{{ $item->startdate ? date('Y-m-d', strtotime($item->startdate)) : '' }}</td>
                <td>{{ $item->duration }}</td>
                <td class="text-center">{!! $item->approvalstatus == '1' ? '<span class="badge bg-success">Approved</span>' : '<span class="badge bg-danger">Decline</span>'!!}</td>
                <td class="text-center">{!! $item->activestatus == '1' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Non-Active</span>'!!}</td>
                <td>
                  <a class="btn" href="{{ route('data-status-pegawai.show' , $item->employmentstatusid) }}" data-bs-toggle="tooltip" title="{{ lang('Detail') }}">
                    <i class="text-info fas fa-info-circle"></i>
                  </a>
                  @if ($item->activestatus == 0)
                  <a class="btn" href="{{ route('data-status-pegawai.edit', $item->employmentstatusid) }}" data-bs-toggle="tooltip" title="{{ lang('Edit') }}">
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
        <div class="tab-pane fade" id="navs-tabs-functional-position" role="tabpanel">
          <div class="d-flex justify-content-between align-items-baseline mb-3">
            <div>
              <span>{{ lang('Position History') }}</span>
            </div>
            {{-- <div>
              <a class="btn btn-success" href="#">{{ lang('Add Data') }}</a>
            </div> --}}
          </div>
          <table class="table table-responsive table-bordered">
            <thead class="table-dark">
              <tr>
                <th>No.</th>
                <th>{{ lang('Position') }}</th>
                <th>{{ lang('Work Start Date') }}</th>
                <th>{{ lang('Duration') }}</th>
                <th>{{ lang('Approval Status') }}</th>
                <th>{{ lang('Active Status') }}</th>
                <th>{{ lang('Action') }}</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td colspan="7" class="text-center">{{ lang('No Data Available') }}</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="tab-pane fade" id="navs-tabs-functional-inpasing" role="tabpanel">
          <div class="d-flex justify-content-between align-items-baseline mb-3">
            <div>
              <span>{{ lang('Inpassing and Promotion History') }}</span>
            </div>
          </div>
          <table class="table table-responsive table-bordered">
            <thead class="table-dark">
              <tr>
                <th>{{ lang('No') }}</th>
                <th>{{ lang('Rank') }}</th>
                <th>{{ lang('Work Start Date') }}</th>
                <th>{{ lang('Duration') }}</th>
                <th>{{ lang('Approval Status') }}</th>
                <th>{{ lang('Active Status') }}</th>
                <th>{{ lang('Action') }}</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td colspan="7" class="text-center">{{ lang('No Data Available') }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
