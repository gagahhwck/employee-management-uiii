@extends('layouts/layoutMaster')
@section('title', lang('Home'))

@section('vendor-style')

@endsection

@section('vendor-script')
@endsection

@section('page-script')
<script>
  $('document').ready(function(){
    table_datatable('#table-attendance', 0, 'desc', 10);
  });
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item active">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
  </ol>
</nav>
@role('Admin OKH')
<div class="accordion mt-3 accordion-header-primary" id="accordionStyle1">
  <div class="card accordion-item active">
    <h2 class="accordion-header">
      <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#attendance-according" aria-expanded="true">
        {{ lang('Attendance') }}
      </button>
    </h2>
    <div id="attendance-according" class="accordion-collapse collapse show" data-bs-parent="#accordionStyle1">
      <div class="accordion-body">
        <div class="row justify-content-center">
          @foreach ($response->present_by_status as $item)
          <div class="col-xl-2 col-lg-2 col-md-4 col-sm-4 col-6 mb-4">
            <div class="card">
              <div class="card-body text-center">
                {{-- <div class="avatar avatar-md mx-auto mb-3">
                  {!! $item->icon !!}
                </div> --}}
                <span class="d-block mb-1 text-nowrap">{{ $item->name }}</span>
                <h2 class="mb-0">{{ $item->count }}</h2>
              </div>
            </div>
          </div>
          @endforeach
        </div>
        <div class="card">
          <div class="card-header">
            <h5 class="m-0 pt-1 font-weight-bold float-left">{{ lang('Attendance') }}</h5>
          </div>
          <div class="card-body">
            <form class="mb-4">
              <div class="row mb-3">
                <label class="col-sm-2 col-form-label">{{ lang('Date') }}</label>
                <div class="col-sm-10">
                  <input type="date" class="form-control" name="date" id="date" value="{{ request('date', date('Y-m-d')) }}">
                </div>
              </div>
              <div class="row mb-3">
                <label class="col-sm-2 col-form-label">{{ lang('Search') }}</label>
                <div class="col-sm-10">
                  <input type="search" class="form-control" name="q" id="q" placeholder="Search ..." value="{{ request('q') }}">
                </div>
              </div>
              <div class="text-end">
                  <button class="btn btn-outline-primary btn-loading" type="submit" style="z-index: 0;">
                      <i class="fas fa-search"></i>
                  </button>
                  <a target="_blank" href="" class="btn btn-success" data-toggle="tooltip" title="Export Excel"><i class="fas fa-download"></i></a>
                  <a href="" class="btn btn-outline-info btn-loading" data-toggle="tooltip" title="Reset"><i class="fas fa-undo"></i></a>
              </div>
            </form>
            <div class="table-responsive">
              <table class="table table-bordered table-striped table-hover" id="table-attendance">
                  <thead>
                      <tr>
                          <th>{{ lang('NRP') }}</th>
                          <th>
                              {{ lang('Name') }}
                          </th>
                          <th><a class="th-link text-body" href="#" data-sort="present_status_id">{{ lang('Status') }}</a></th>
                          <th><a class="th-link text-body" href="#" data-sort="check_in">{{ lang('Check In') }}</a></th>
                          <th><a class="th-link text-body" href="#" data-sort="check_out">{{ lang('Check Out') }}</a></th>
                          <th>{{ lang('Working Hours') }}</th>
                      </tr>
                  </thead>
                  <tbody>
                      @forelse ($response->data as $present)
                          <tr>
                              <td><a href="{{ route('presents.user', $present->user_id) }}">{{ $present->user->mapping_employee_user->employment_status_history->employee_identify_number }}</a></td>
                              <td>{{ $present->user->name }}</td>
                              <td>{{ $present->present_status->name }}</td>
                              @if ($present->check_in)
                                  <td>{{ date('H:i:s', strtotime($present->check_in)) }}</td>
                              @else
                                  <td>-</td>
                              @endif
                              @if($present->check_out)
                                  <td>{{ date('H:i:s', strtotime($present->check_out)) }}</td>
                                  <td>{{ $present->working_hours_frmtd }}</td>
                              @else
                                  <td>-</td>
                                  <td>-</td>
                              @endif
                          </tr>
                      @empty
                          <tr>
                              <td colspan="6" class="text-center">{{ lang('No Data Available') }}</td>
                          </tr>
                      @endforelse
                  </tbody>
              </table>
          </div>
          @include('_partials.pagination', ['paginator' => $response])
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="accordion-item card">
    <h2 class="accordion-header">
      <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#performance" aria-expanded="false">
        {{ lang('Performance Payroll') }}
      </button>
    </h2>

    <div id="performance" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
      <div class="accordion-body">
        <ul class="timeline timeline-dashed mt-4">
          <li class="timeline-item timeline-item-primary mb-4">
            <span class="timeline-indicator timeline-indicator-primary">
              <i class="bx bx-paper-plane"></i>
            </span>
            <div class="timeline-event">
              <div class="timeline-header border-bottom mb-3">
                <h6 class="mb-0">Payroll has been created</h6>
                <small class="text-muted">3rd October</small>
              </div>
              <div class="d-flex justify-content-between flex-wrap mb-2">
                <div class="d-flex flex-wrap">
                  <div class="avatar me-3">
                    <img src="{{asset('assets/img/avatars/6.png')}}" alt="Avatar" class="rounded-circle" />
                  </div>
                  <div>
                    <p class="mb-0">Rebecca Godman</p>
                    <span class="text-muted">Javascript Developer</span>
                  </div>
                </div>
                <div>
                  <span>6:30 AM</span>
                </div>
              </div>
            </div>
          </li>
          <li class="timeline-item timeline-item-primary mb-4">
            <span class="timeline-indicator timeline-indicator-primary">
              <i class="bx bx-paper-plane"></i>
            </span>
            <div class="timeline-event">
              <div class="timeline-header border-bottom mb-3">
                <h6 class="mb-0">Payroll has been created</h6>
                <small class="text-muted">3rd October</small>
              </div>
              <div class="d-flex justify-content-between flex-wrap mb-2">
                <div class="d-flex flex-wrap">
                  <div class="avatar me-3">
                    <img src="{{asset('assets/img/avatars/6.png')}}" alt="Avatar" class="rounded-circle" />
                  </div>
                  <div>
                    <p class="mb-0">Rebecca Godman</p>
                    <span class="text-muted">Javascript Developer</span>
                  </div>
                </div>
                <div>
                  <span>6:30 AM</span>
                </div>
              </div>
            </div>
          </li>
          <li class="timeline-item timeline-item-primary mb-4">
            <span class="timeline-indicator timeline-indicator-primary">
              <i class="bx bx-paper-plane"></i>
            </span>
            <div class="timeline-event">
              <div class="timeline-header border-bottom mb-3">
                <h6 class="mb-0">Payroll has been created</h6>
                <small class="text-muted">3rd October</small>
              </div>
              <div class="d-flex justify-content-between flex-wrap mb-2">
                <div class="d-flex flex-wrap">
                  <div class="avatar me-3">
                    <img src="{{asset('assets/img/avatars/6.png')}}" alt="Avatar" class="rounded-circle" />
                  </div>
                  <div>
                    <p class="mb-0">Rebecca Godman</p>
                    <span class="text-muted">Javascript Developer</span>
                  </div>
                </div>
                <div>
                  <span>6:30 AM</span>
                </div>
              </div>
            </div>
          </li>
          <li class="timeline-item timeline-item-primary mb-4">
            <span class="timeline-indicator timeline-indicator-primary">
              <i class="bx bx-paper-plane"></i>
            </span>
            <div class="timeline-event">
              <div class="timeline-header border-bottom mb-3">
                <h6 class="mb-0">Payroll has been created</h6>
                <small class="text-muted">3rd October</small>
              </div>
              <div class="d-flex justify-content-between flex-wrap mb-2">
                <div class="d-flex flex-wrap">
                  <div class="avatar me-3">
                    <img src="{{asset('assets/img/avatars/6.png')}}" alt="Avatar" class="rounded-circle" />
                  </div>
                  <div>
                    <p class="mb-0">Rebecca Godman</p>
                    <span class="text-muted">Javascript Developer</span>
                  </div>
                </div>
                <div>
                  <span>6:30 AM</span>
                </div>
              </div>
            </div>
          </li>
          <li class="timeline-end-indicator">
            <i class="bx bx-check-circle"></i>
          </li>
        </ul>
      </div>
    </div>
  </div>

  {{-- <div class="accordion-item card">
    <h2 class="accordion-header">
      <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionStyle1-2" aria-expanded="false">
        Header Option 2
      </button>
    </h2>
    <div id="accordionStyle1-2" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
      <div class="accordion-body">
        Dessert ice cream donut oat cake jelly-o pie sugar plum cheesecake. Bear claw dragée oat cake dragée ice
        cream
        halvah tootsie roll. Danish cake oat cake pie macaroon tart donut gummies. Jelly beans candy canes carrot
        cake.
        Fruitcake chocolate chupa chups.
      </div>
    </div>
  </div> --}}
</div>
@endrole
@endsection
