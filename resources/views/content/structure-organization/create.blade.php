@extends('layouts/layoutMaster')

@section('title', 'Add SOTK')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/rateyo/rateyo.css')}}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.js')}}"></script>
<script src="{{asset('assets/vendor/libs/rateyo/rateyo.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables/jquery.dataTables.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-responsive/datatables.responsive.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons/datatables-buttons.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/jszip/jszip.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/pdfmake/pdfmake.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons/buttons.html5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons/buttons.print.js')}}"></script>
@endsection

@section('page-style')
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/wizard-ex-checkout.css')}}" />
<style>

  .profile-pic {
    width: 150px; /* adjust as needed */
    height: 150px; /* adjust as needed */
    border-radius: 50%;
    object-fit: cover;
    object-position: top;
  }

  .custom-file-input {
    display: none;
  }
  .custom-file-label {
    cursor: pointer;
  }
  .circle {
    width: 80px; /* adjust as needed */
    height: 80px; /* adjust as needed */
    border-radius: 50%;
    background-color: #003B5C;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
  }
</style>
@endsection

@section('page-script')
<script src="{{asset('assets/js/wizard-employee-data.js')}}"></script>
@include('content.structure-organization.scripts.script')
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Organizational Structure') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('organizational-structure.data-sotk.index') }}">{{ lang('SOTK Data') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Create') }}</li>
  </ol>
</nav>
<!-- Checkout Wizard -->
<div id="wizard-checkout" class="bs-stepper wizard-icons wizard-icons-example mt-2">
  <div class="bs-stepper-header m-auto border-0">
    @include('content.structure-organization.step', ['id' => 'data-sotk', 'no' => '1', 'icon' => '<i class="fa-solid fa-1"></i>','title' => 'SOTK Data'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.structure-organization.step', ['id' => 'struktur-data', 'no' => '2', 'icon' => '<i class="fa-solid fa-2"></i>','title' => 'Stucture Data'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.structure-organization.step', ['id' => 'position-data', 'no' => '3', 'icon' => '<i class="fa-solid fa-3"></i>','title' => 'Position Data'])
  </div>

  <div id="wizard-checkout-form" class="bs-stepper-content border-top">
      <!-- employee -->
      <div id="data-sotk" class="content">
        <form id="form-sotk" action="{{ api_url('/578aeca6b8baf066974d9ffcaf2bf448') }}" method="post">
          @csrf
          <div class="mb-3">
            <label class="form-label">{{ lang('Name') }} <span class="text-danger">*</span></label>
            <input class="form-control" type="text" placeholder="{{ lang('name Structure') }}" name="orgvername" oninput="this.value = this.value.toUpperCase()">
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Previous SOTK') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="orgverprevid" id="previousId"></select>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Description') }}</label>
            <textarea class="form-control" name="orgverdesc" placeholder="{{ lang('Description') }}" oninput="this.value = this.value.toUpperCase()"></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Active Status') }}</label>
            <select class="form-select" name="activestatus">
              <option value="0">{{ lang('No') }}</option>
              <option value="1">{{ lang('Yes') }}</option>
            </select>
          </div>
          <div class="text-center">
            <a class="btn btn-sm btn-outline-secondary" href="{{ route('organizational-structure.data-sotk.index') }}">{{ lang('Back') }}</a>
            <button class="btn btn-sm btn-success" type="submit">{{ lang('Submit') }}</button>
            <button class="btn btn-sm btn-primary btn-next" data-id="2" type="button">{{ lang('Next') }}</button>
          </div>
        </form>
      </div>

      <!-- contact & Address -->
      <div id="struktur-data" class="content">
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-baseline">
            <div>
                <h5>
                    {{ lang('Structure List') }}
                </h5>
            </div>
            <div>
              <form>
                <div>
                  <button
                      type="button" class="btn btn-sm btn-primary add-structure"
                      data-bs-toggle="modal"
                      data-bs-target="#modalStructure">
                      <i class="fas fa-plus"></i> {{ lang('Add Structure') }}
                  </button>
                </div>
              </form>
            </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-hover table-striped" id="table-struktur">
                <thead class="table-dark">
                  <tr>
                    <th>{{ lang('No') }}</th>
                    <th>{{ lang('Structure Name') }}</th>
                    <th>{{ lang('Structure Parent') }}</th>
                    <th>{{ lang('SK Number') }}</th>
                    <th>{{ lang('Active Status') }}</th>
                    <th>{{ lang('Action') }}</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($response as $item)
                  <tr>
                    <td>{{ no($response, $loop) }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->parentname ?? '-' }}</td>
                    <td>{{ $item->docletternumber }}</td>
                    <td class="text-center">{!! $item->activestatus == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
                    <td>
                      <button type="button" class="btn edit-structure"
                        data-bs-toggle="modal"
                        data-bs-target="#editStructure"
                        data-id="{{ $item->worklocationid }}"
                        data-orgverid="{{ request('id') }}"
                        data-category_id="{{ $item->categoryid }}"
                        >
                        <i class="text-warning fas fa-pen"></i>
                      </button>
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
            <div class="text-center">
              <button class="btn btn-sm btn-primary btn-prev" data-id="1" type="button">{{ lang('Back') }}</button>
              <button class="btn btn-sm btn-primary btn-next" data-id="3" type="button">{{ lang('Next') }}</button>
            </div>
          </div>
        </div>
        @include('content.structure-organization.modals.edit-sotk-modal')
        @include('content.structure-organization.modals.add-sotk-modal')
      </div>

      <!-- education -->
      <div id="position-data" class="content">

      </div>
  </div>
</div>
<!--/ Checkout Wizard -->



@endsection
