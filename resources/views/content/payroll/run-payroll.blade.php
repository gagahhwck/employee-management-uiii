@extends('layouts/layoutMaster')

@section('title', 'Management Payroll')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/rateyo/rateyo.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.js')}}"></script>
<script src="{{asset('assets/vendor/libs/rateyo/rateyo.js')}}"></script>
@endsection

@section('page-style')
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/wizard-ex-checkout.css')}}" />
@endsection

@section('page-script')
<script src="{{asset('assets/js/wizard-payroll.js')}}"></script>
<script>
$('document').ready(function(){
  table_datatable('#table-payroll');

  $('#selectPeriode').select2(data_select2({
    placeholder: 'Select',
    url: apiUrl + '/periode-penggajian',
    callback: (response) => response.data.map(function(item) {
      return {
          id: item.id,
          text: item.periode,
      }
    })
  }));

  $("#selectPeriode").change(function () {
      $('#selectSchedule').val(null).trigger('change');
      $('#selectSchedule').select2(data_select2({
          placeholder: 'Select',
          url: apiUrl + '/periode-penggajian',
          callback: (response) => response.data.map(function(item) {
            return {
                id: item.id,
                text: item.jadwal_pembayaran,
            }
          })
      }));
    });

  $('.btn-submit').click(function(){
    Swal.fire({
      position: "center",
      icon: "success",
      title: "Component payroll has been updated!",
      showConfirmButton: false,
      timer: 1500
    });
    $('#payrollModal').modal('hide');
  });

  $('.btn-next').click(function(){
    Swal.fire({
      title: 'Please Wait !',
      html: 'Fetching Data...',
      allowOutsideClick: false,
      allowEscapeKey: false,
      didOpen: () => {
          Swal.showLoading();
      },
    });
    Swal.close();
  });

  $('.btn-run').click(function(){
    Swal.fire({
      position: "center",
      icon: "success",
      title: "All employee payroll has been run!",
      showConfirmButton: false,
      timer: 1500
    });
  });
});

// $('.btn-finish').click(function(){
//   Swal.fire({
//   title: "Are you sure?",
//   text: "You won't be able to revert this!",
//   icon: "warning",
//   showCancelButton: true,
//   confirmButtonColor: "#3085d6",
//   cancelButtonColor: "#d33",
//   confirmButtonText: "Yes, finish it!"
// }).then((result) => {
//   if (result.isConfirmed) {
//     Swal.fire({
//       title: "Finish",
//       text: "Payroll has been finished",
//       icon: "success"
//     });
//     location.href = baseUrl + "/reports-penggajian";
//   }
// });
// });

</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Employee Payroll') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Setup Payroll') }}</li>
  </ol>
</nav>
<!-- Checkout Wizard -->
<div id="wizard-checkout" class="bs-stepper wizard-icons wizard-icons-example mt-2">
  <div class="bs-stepper-header m-auto border-0">
    @include('content.payroll.step', ['id' => 'payroll-period', 'no' => '1', 'icon' => '<i class="fa-solid fa-1"></i>','title' => 'Period Set Up'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.payroll.step', ['id' => 'payroll-review', 'no' => '2', 'icon' => '<i class="fa-solid fa-2"></i>','title' => 'Review'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.payroll.step', ['id' => 'summary', 'no' => '3', 'icon' => '<i class="fa-solid fa-3"></i>','title' => 'Summary'])
  </div>

  <div id="wizard-checkout-form" class="bs-stepper-content border-top">
    <!-- period -->
    <div id="payroll-period" class="content">
      <div class="mb-2">
        <label class="form-label">{{ lang('Payroll Periode') }}</label>
        <select class="form-select" name="" id="selectPeriode"></select>
      </div>
      <div class="mb-2">
        <label class="form-label">{{ lang('Payment schedule') }}</label>
        <select class="form-select" name="" id="selectSchedule"></select>
      </div>
      <div class="text-center">
        <button class="btn btn-sm btn-primary btn-next" data-id="2" type="button">{{ lang('Next') }}</button>
      </div>
    </div>

    <!-- review -->
    <div id="payroll-review" class="content">
      {{-- <div class="table-responsive">
        <table id="table-payroll" class="table table-striped table-bordered">
          <thead>
            <tr>
              <th>{{ lang('NRP') }}</th>
              <th>{{ lang('Fullname') }}</th>
              <th>{{ lang('Basic Salary') }}</th>
              <th>{{ lang('Allowance') }}</th>
              <th>{{ lang('Benefit') }}</th>
              <th>{{ lang('Total') }}</th>
              <th>{{ lang('Action') }}</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($response as $item)
            <tr>
              <td>{{ $item->employee_identity_number }}</td>
              <td>{{ $item->fullname }}</td>
              <td>Rp. 3.000.000</td>
              <td>Rp. 5.900.000</td>
              <td>Rp. 800.000</td>
              <td>Rp. 9.700.000</td>
              <td>
                <button class="btn edit-component"><i class="text-warning fa-solid fa-pen"></i></button>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div> --}}
      <div class="text-center">
        <button class="btn btn-sm btn-primary btn-run btn-next" data-id="3" type="button">{{ lang('Run Payroll') }}</button>
      </div>
    </div>

    <!-- summary -->
    <div id="summary" class="content">
      summary
      <div class="text-center">
        <button class="btn btn-sm btn-success btn-finish" type="button">{{ lang('Finish') }}</button>
      </div>
    </div>
  </div>
</div>
<!--/ Checkout Wizard -->
@endsection

