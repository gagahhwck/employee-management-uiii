@extends('layouts/layoutMaster')
@section('title', lang('Employee Personal Data'))

@section('page-style')
<style>
  .profile-pic {
    width: 150px; /* adjust as needed */
    height: 150px; /* adjust as needed */
    border-radius: 50%;
    object-fit: cover;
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
      <a href="javascript:void(0);">{{ lang('Employee Data') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Employee Personal Data') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <div class="row">
      <div class="col-md-2 text-center">
        <img src="{{ $data->mapping_employee_user->employee->photo_url }}" alt="{{ $data->mapping_employee_user->employee->photo_url }}" class="img-fluid profile-pic">
      </div>
      <div class="col-md-6">
        <p class="fs-3 fw-bold mb-0">{{ $data->name }}</p>
        <p class="mb-0">{{ $data->username }}</p>
        <p>{{ $data->mapping_employee_user->employee->position_history->position->detail_name }}</p>
      </div>
      <div class="col-md-3"></div>
    </div>
  </div>
</div>
{{-- <div class="card">
  <div class="card-body">
    <div class="row g-0">
      <div class="col-3">
          <!-- Your content for column 1 goes here -->
          <div style="padding: 15px;">
            <div class="container-fluid">
              <img src="{{ $personal_data->photo_url }}" alt="Profile Picture" class="profile-img">
            </div>
          </div>
      </div>
      <div class="col-7">
          <!-- Your content for column 2 goes here -->
          <div style="padding: 15px;">
            <p class="fs-4 fw-bold mb-0">{{ $personal_data->fronttitle ??  '' }} {{ $personal_data->name  ??  '' }} {{ $personal_data->backtitle  ?  ',' : '' }} {{ $personal_data->backtitle  ?? '' }}</p>
            <p class="fs-4 fw-light mb-0">{{ $personal_data->employee_identity_number ??  '-' }}</p>
            <p class="fs-5 fw-light mb-0">{{ $personal_data->positionname ?? '-' }}</p>
            <span class="fs-5 fw-light">{{ $personal_data->employee_status }}</span>
            <a href=""><i>{{ lang('Show History') }}</i></a>
            <p class="fs-5 fw-light">{{ lang('PERIOD OF EMPLOYEMENT') .' '. $personal_data->lamakerja }}</p>
          </div>
      </div>
      <div class="col-2">
          <!-- Your content for column 3 goes here -->
          <div style="padding: 15px;">
            <a class="btn btn-primary btn-circle" href="">
              <i class="fa-solid fa-file"></i>
            </a>
            <a class="btn btn-warning btn-circle" href="">
              <i class="fa-solid fa-wrench"></i>
            </a>
          </div>
      </div>
    </div>
    <hr>
    <div class="row text-center">
      <div class="col">
        <i class="fa-solid fa-cake-candles"></i>
        <p>{{ $personal_data->age }} {{ lang('Year') }}</p>
      </div>
      <div class="col">
        <i class="fa-solid fa-users"></i>
        <p>{{ $employee_status->detail_name ?? '-' }}</p>
      </div>
      <div class="col">
        <i class="fa-solid fa-user-graduate"></i>
        <p>{{ '-' }}</p>
      </div>
    </div>
    <hr class="border-bottom border-1">
    <div class="">
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-tabs-line-card-active">{{ lang('Personal Data') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-tabs-contact">{{ lang('Contact') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-tabs-education">{{ lang('Education') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-tabs-bank-account">{{ lang('Bank Account') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-tabs-family">{{ lang('Family') }}</button>
        </li>
      </ul>
      <div class="tab-content">
        <div class="tab-pane fade show active" id="navs-tabs-line-card-active" role="tabpanel">
          <form class="md-float-material form-material" action="javascript:">
            <div class="row">
                <div class="col-12 col-sm-4">
                    <div class="form-group smb-2">
                        <label class="form-label mb-0 f-w-600">{{ lang('Identity Card') }}</label>
                        <div class="py-2">
                            <label class="form-label" style="color: gray;">
                                {{$personal_data ? ($personal_data->identifynumber ? $personal_data->identifynumber:"-"):"-"}}
                            </label>
                        </div>
                    </div>
                    <div *ngIf="$personal_data && $personal_data->employment_type === 'DOSEN'"
                        class="form-group smb-2">
                        <label class="form-label mb-0 f-w-600">NIDN/NIDK</label>
                        <div class="py-2">
                            <label class="form-label" style="color: gray;">
                                {{$personal_data ? ($personal_data->nidn ? $personal_data->nidn:"-"):"-"}}
                            </label>
                        </div>
                    </div>
                    <div *ngIf="$personal_data && $personal_data->employment_type !== 'DOSEN'"
                        class="form-group smb-2">
                        <label class="form-label mb-0 f-w-600">NITK</label>
                        <div class="py-2">
                            <label class="form-label" style="color: gray;">
                                {{$personal_data ? ($personal_data->instidentitynumber ? $personal_data->instidentitynumber:"-"):"-"}}
                            </label>
                        </div>
                    </div>
                    <div class="form-group smb-2">
                        <label class="form-label mb-0 f-w-600">{{ lang('Civil Servant NIP')}}</label>
                        <div class="py-2">
                            <label class="form-label" style="color: gray;">
                                {{$personal_data ? ($personal_data->telkom_identify_number ? $personal_data->telkom_identify_number:"-"):"-"}}
                            </label>
                        </div>
                    </div>
                    <div class="form-group smb-2">
                        <label class="form-label mb-0 f-w-600">{{lang('Date of Birth')}}</label>
                        <div class="py-2">
                            <label class="form-label" style="color: gray;">
                                {{$personal_data ? ($personal_data->ttl ? $personal_data->ttl:"-"):"-"}}
                            </label>
                        </div>
                    </div>
                    <div class="form-group smb-2">
                        <label class="form-label mb-0 f-w-600">{{lang('Religion')}}</label>
                        <div class="py-2">
                            <label class="form-label" style="color: gray;">{{$personal_data && $personal_data->religion ? $personal_data->religion :"-"}}</label>
                        </div>
                    </div>
                    <div class="form-group smb-2">
                        <label class="form-label mb-0 f-w-600">{{lang('Height')}}</label>
                        <div class="py-2">
                            <label class="form-label" style="color: gray;">{{$personal_data && $personal_data->height  ? $personal_data->height . " cm" : "-"}}</label>
                        </div>
                    </div>
                    <div class="form-group smb-2">
                        <label class="form-label mb-0 f-w-600">{{lang('Nationality')}}</label>
                        <div *ngIf="dataNationality" id="nationality-chips">
                            <span *ngFor="let ls of dataNationality; let i = index;" class="pr-2 pb-2">
                                <label class="badge badge-dark border-light f-14">{{$nationality_data->nationality_name ?? '-'}}</label>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-4">
                    <div class="form-group smb-2">
                        <label class="form-label mb-0 f-w-600">NPWP</label>
                        <div class="py-2">
                            <label class="form-label" style="color: gray;">
                                {{$personal_data ? ($personal_data->npwp ? $personal_data->npwp:"-"):"-"}}
                            </label>
                        </div>
                    </div>
                    <div class="form-group smb-2">
                        <label class="form-label mb-0 f-w-600">{{lang('BPJS Number')}}</label>
                        <div class="py-2">
                            <label class="form-label" style="color: gray;">
                                {{$personal_data ? ($personal_data->healthinsurancenumber ? $personal_data->healthinsurancenumber:"-"):"-"}}
                            </label>
                        </div>
                    </div>
                    <div class="form-group smb-2">
                        <label class="form-label mb-0 f-w-600">{{lang('Blood Type')}}</label>
                        <div class="py-2">
                            <label class="form-label" style="color: gray;">
                                {{$personal_data ? ($personal_data->blood_type ? $personal_data->blood_type:"-"):"-"}}{{$personal_data ? ($personal_data->blood_rhesus_type ? ($personal_data->blood_rhesus_type==='Positive' ? "
                                + ":" - "):""):""}}
                            </label>
                        </div>
                    </div>
                    <div class="form-group smb-2">
                        <label class="form-label mb-0 f-w-600">{{lang('Gender')}}</label>
                        <div class="py-2">
                            <label class="form-label" style="color: gray;">{{$personal_data && $personal_data->gender ?
                                $personal_data->gender: "-"}}</label>
                        </div>
                    </div>
                    <div class="form-group smb-2">
                        <label class="form-label mb-0 f-w-600">{{lang('Weight')}}</label>
                        <div class="py-2">
                            <label class="form-label" style="color: gray;">{{$personal_data && $personal_data->weight  ?
                                $personal_data->weight ." Kg" : "-"}}
                            </label>
                        </div>
                    </div>
                    <div class="form-group smb-2">
                        <label class="form-label mb-0 f-w-600">{{lang('Ethnic')}}</label>
                        <div *ngIf="dataEthnic" id="ethnic-chips">
                            <span class="pr-2 pb-2">
                                <label class="badge badge-dark border-light f-14">{{$nationality_data->nationality_name ?? '-'}}</label>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm">
                    <div class="form-group mb-2">
                        <label class="form-label mb-0 f-w-600">{{lang('Hobby')}}</label>
                        <div class="py-2">
                            <div class="py-2">
                                <div *ngFor="let ls of chipHobby; let i = index;" class="pb-1">
                                  @foreach ($hobbies_data as $hobby_data)
                                  <button class="btn btn-secondary btn-sm btn-border-radius-lg">{{$hobby_data->hobby_name}}</button>
                                  @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
          </form>
        </div>
        <div class="tab-pane fade" id="navs-tabs-contact" role="tabpanel">
          <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-baseline">
                <div class="">
                    <h5>
                        {{ lang('Address') }}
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
                        </div>
                    </div>
                  </form>
                </div>
            </div>
            <div class="card-datatable table-responsive">
              <div class="table-responsive">
                <table class="table">
                    <thead class="table-dark">
                        <tr>
                            <th>{{ lang('Address Type') }}</th>
                            <th>{{ lang('Postal Adress') }}</th>
                            <th>{{ lang('City') }}</th>
                            <th>{{ lang('Postal Code') }}</th>
                            <th>{{ lang('Active Status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      @foreach ($get_address as $item)
                      <tr>
                        <td>{{ $item->address_type_name }}</td>
                        <td>{{ $item->address }}</td>
                        <td>{{ $item->city_region_name }}</td>
                        <td>{{ $item->postal_code }}</td>
                        <td class="text-center">{!! $item->active_status == '1' ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
                      </tr>
                      @endforeach
                    </tbody>
                </table>
              </div>
            </div>
          </div>
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-baseline">
              <div class="">
                  <h5>
                      {{ lang('Employee Contacts and Social Media') }}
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
                      </div>
                  </div>
                </form>
              </div>
            </div>
            <div class="card-datatable table-responsive">
              <div class="table-responsive">
                <table class="table">
                  <thead class="table-dark">
                      <tr>
                          <th>{{ lang('Contact Type') }}</th>
                          <th>{{ lang('Priority') }}</th>
                          <th>{{ lang('Description') }}</th>
                          <th>{{ lang('Active Status') }}</th>
                      </tr>
                  </thead>
                  <tbody class="table-border-bottom-0">
                    @foreach ($get_email as $data)
                    <tr>
                      <td>{{ $data->contacttype }}</td>
                      <td>{{ $data->priority }}</td>
                      <td>{{ $data->account_value }}</td>
                      <td class="text-center">{!! $data->active_status == 'Y' ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="tab-pane fade" id="navs-tabs-education" role="tabpanel">
          <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-baseline">
                <div class="">
                    <h5>
                        {{ lang('Education History') }}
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
                        </div>
                    </div>
                  </form>
                </div>
            </div>
            <div class="card-datatable table-responsive">
              <div class="table-responsive">
                <table class="table">
                    <thead class="table-dark">
                        <tr>
                            <th>{{ lang('Educational Institution') }}</th>
                            <th>{{ lang('Study Program') }}</th>
                            <th>{{ lang('Final Score') }}</th>
                            <th>{{ lang('Start Date') }}</th>
                            <th>{{ lang('End Date') }}</th>
                            <th>{{ lang('Duration') }}</th>
                            <th>{{ lang('Academic Degree') }}</th>
                            <th>{{ lang('Approval Status') }}</th>
                            <th>{{ lang('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      @foreach ($get_education as $item)
                      <tr>
                        <td>{{ $item->school_name }}</td>
                        <td>{{ $item->program_name }}</td>
                        <td>{{ $item->final_score }}</td>
                        <td>{{ date('d F Y', strtotime($item->start_date)) }}</td>
                        <td>{{ date('d F Y', strtotime($item->end_date)) }}</td>
                        <td>{{ $item->durasi }}</td>
                        <td>{{ '-' }}</td>
                        <td class="text-center">{!! $item->active_status == '1' ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
                        <td>
                          <a class="btn-sm btn-primary" href="">
                            <i class="fa-solid fa-eye"></i>
                          </a>
                        </td>
                      </tr>
                      @endforeach
                    </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="tab-pane fade" id="navs-tabs-bank-account" role="tabpanel">
          <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-baseline">
                <div class="">
                    <h5>
                        {{ lang('Bank Account') }}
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
                        </div>
                    </div>
                  </form>
                </div>
            </div>
            <div class="card-datatable table-responsive">
              <div class="table-responsive">
                <table class="table">
                    <thead class="table-dark">
                        <tr>
                            <th>{{ lang('Bank Name') }}</th>
                            <th>{{ lang('Account Number') }}</th>
                            <th>{{ lang('Owner Name') }}</th>
                            <th>{{ lang('Main Status') }}</th>
                            <th>{{ lang('Active Status') }}</th>
                            <th>{{ lang('Approval Status') }}</th>
                            <th>{{ lang('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      @foreach ($get_bank as $item)
                      <tr>
                        <td>{{ $item->bank_name }}</td>
                        <td>{{ $item->account_number }}</td>
                        <td>{{ $item->account_name }}</td>
                        <td class="text-center">{!! $item->main_priority_status == '1' ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
                        <td class="text-center">{!! $item->active_status == '1' ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
                        <td class="text-center">{!! $item->approvement_status == '1' ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
                        <td>
                          <a class="btn-sm btn-primary" href="">
                            <i class="fa-solid fa-eye"></i>
                          </a>
                        </td>
                      </tr>
                      @endforeach
                    </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="tab-pane fade" id="navs-tabs-family" role="tabpanel">
          <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-baseline">
                <div class="">
                    <h5>
                        {{ lang('Marital Status') }}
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
                        </div>
                    </div>
                  </form>
                </div>
            </div>
            <div class="card-datatable table-responsive">
              <div class="table-responsive">
                <table class="table">
                    <thead class="table-dark">
                        <tr>
                            <th>{{ lang('Married Status') }}</th>
                            <th>{{ lang('Date') }}</th>
                            <th>{{ lang('Document') }}</th>
                            <th>{{ lang('Approval Status') }}</th>
                            <th>{{ lang('Active Status') }}</th>
                            <th>{{ lang('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      @forelse ($get_marital as $item)
                      <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                      </tr>
                      @empty
                      <tr>
                        <td class="text-center" colspan="6">{{ lang('Data Not Found') }}</td>
                      </tr>
                      @endforelse
                    </tbody>
                </table>
              </div>
            </div>
          </div>
          <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-baseline">
                <div class="">
                    <h5>
                        {{ lang('Family Members') }}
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
                        </div>
                    </div>
                  </form>
                </div>
            </div>
            <div class="card-datatable table-responsive">
              <div class="table-responsive">
                <table class="table">
                    <thead class="table-dark">
                        <tr>
                            <th>{{ lang('Family Status') }}</th>
                            <th>{{ lang('Fullname') }}</th>
                            <th>{{ lang('Gender') }}</th>
                            <th>{{ lang('Age') }}</th>
                            <th>{{ lang('Approval Status') }}</th>
                            <th>{{ lang('Active Status') }}</th>
                            <th>{{ lang('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      @forelse ($get_family as $item)
                      <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                      </tr>
                      @empty
                      <tr>
                        <td class="text-center" colspan="7">{{ lang('Data Not Found') }}</td>
                      </tr>
                      @endforelse
                    </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div> --}}
@endsection
