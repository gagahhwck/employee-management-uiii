@extends('layouts/layoutMaster')

@section('title', 'Manage Employees')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/tagify/tagify.css') }}"/>
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/rateyo/rateyo.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/tagify/tagify.js') }}"></script>
<script src="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.js')}}"></script>
<script src="{{asset('assets/vendor/libs/rateyo/rateyo.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave-phone.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/FormValidation.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/AutoFocus.min.js')}}"></script>
<script src="https://cdn.tiny.cloud/1/tmwu3x0cl9c677xhgssiedzv2pd43foqp1loehta75dw2lus/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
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
@include('content.employees.scripts.script')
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
    <li class="breadcrumb-item">
      <a href="{{ route('employee-data.data-pegawai') }}">{{ lang('Manage Employee Data') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Create') }}</li>
  </ol>
</nav>
<!-- Checkout Wizard -->
<div id="wizard-checkout" class="bs-stepper wizard-icons wizard-icons-example mt-2">
  <div class="bs-stepper-header m-auto border-0">
    @include('content.employees.create-step', ['id' => 'create-personal-data', 'no' => '1', 'icon' => '<i class="fa-solid fa-1"></i>','title' => 'Personal Data'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.employees.create-step', ['id' => 'create-employee-contact', 'no' => '2', 'icon' => '<i class="fa-solid fa-2"></i>','title' => 'Contact'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.employees.create-step', ['id' => 'create-employee-education', 'no' => '3', 'icon' => '<i class="fa-solid fa-3"></i>','title' => 'Education'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.employees.create-step', ['id' => 'create-employee-bank', 'no' => '4', 'icon' => '<i class="fa-solid fa-4"></i>','title' => 'Bank Account'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.employees.create-step', ['id' => 'create-employee-family', 'no' => '5', 'icon' => '<i class="fa-solid fa-5"></i>','title' => 'Family'])
  </div>

  <div id="wizard-checkout-form" class="bs-stepper-content border-top">
      <input type="hidden" id="employeeIdentityCardNumber" value="{{ request('identity_card_number') ?? "" }}">
      <input type="hidden" class="permission-employee" value="{{ hasPermission('old-admin-sdm') ? true : false }}">
      <!-- employee -->
      <div id="create-personal-data" class="content">
        @include('content.employees.create-steps.personal-data')
      </div>

      <!-- contact & Address -->
      <div id="create-employee-contact" class="content">
        @if (request('identity_card_number') != null)
          @include('content.employees.create-steps.employee-contact')
        @endif
      </div>

      <!-- education -->
      <div id="create-employee-education" class="content">
        @if (request('identity_card_number') != null)
          @include('content.employees.create-steps.employee-education')
        @endif
      </div>

      <!-- bank -->
      <div id="create-employee-bank" class="content">
        @if (request('identity_card_number') != null)
          @include('content.employees.create-steps.employee-bank')
        @endif
      </div>

      <!-- family & marital -->
      <div id="create-employee-family" class="content">
        @if (request('identity_card_number') != null)
          @include('content.employees.create-steps.employee-family')
        @endif
      </div>
  </div>
</div>
<!--/ Checkout Wizard -->

@endsection
