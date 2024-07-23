@extends('layouts/layoutMaster')

@section('title', 'Management Payroll')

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
@endsection

@section('page-script')
<script src="{{asset('assets/js/wizard-payroll.js')}}"></script>
<script>
$('document').ready(function(){
  table_datatable('#table-payroll');

  // $('.btn-employee').click(function(){
  //   Swal.fire({
  //     title: 'Please Wait !',
  //     html: 'Fetching Data...',
  //     allowOutsideClick: false,
  //     allowEscapeKey: false,
  //     didOpen: () => {
  //         Swal.showLoading();
  //     },
  //   });
  //   $.ajax({
  //     url: apiUrl + '/1353810d1a39470bf97548c0999801d0',
  //     type: 'GET',
  //     success: function(response){
  //       Swal.close();
  //       $('#empPayModal').modal('show');
  //       $('#title-empPay').text('Select Employee');
  //       response.Data.map(
  //         (item, index) => {
  //           $('.modal-body-edu').append(`
  //             <div class="card mb-3 mx-3">
  //               <div class="card-header border-bottom d-flex justify-content-between align-items-baseline mb-3">
  //                 <div>
  //                   <h5 class="card-title">${index+1}</h5>
  //                 </div>
  //                 <div>
  //                   <div class="input-group">
  //                     <button class="btn py-0 px-2"><i class="text-success fas fa-check-circle"></i></button>
  //                     <button class="btn py-0 px-2"><i class="text-danger fas fa-times-circle"></i></button>
  //                   </div>
  //                 </div>
  //               </div>
  //               <div class="card-body">
  //                 <div class="row">
  //                   <div class="col-md-6">
  //                     <div class="mb-3">
  //                       <div class="form-group">
  //                         <label class="mb-0">Education Category</label>
  //                         <div class="py-2">
  //                           <label>${item.education_categories}</label>
  //                         </div>
  //                       </div>
  //                     </div>
  //                     <div class="mb-3">
  //                       <div class="form-group">
  //                         <label class="mb-0">Institution</label>
  //                         <div class="py-2">
  //                           <label>${item.school_name}</label>
  //                         </div>
  //                       </div>
  //                     </div>
  //                     <div class="mb-3">
  //                       <div class="form-group">
  //                         <label class="mb-0">Departement</label>
  //                         <div class="py-2">
  //                           <label>${item.program_name ?? '-'}</label>
  //                         </div>
  //                       </div>
  //                     </div>
  //                   </div>
  //                   <div class="col-md-6">
  //                     <div class="mb-3">
  //                       <div class="form-group">
  //                         <label class="mb-0">GPA</label>
  //                         <div class="py-2">
  //                           <label>${item.final_score}</label>
  //                         </div>
  //                       </div>
  //                     </div>
  //                     <div class="mb-3">
  //                       <div class="form-group">
  //                         <label class="mb-0">Start Date</label>
  //                         <div class="py-2">
  //                           <label>${format_date(item.start_date)}</label>
  //                         </div>
  //                       </div>
  //                     </div>
  //                     <div class="mb-3">
  //                       <div class="form-group">
  //                         <label class="mb-0">End Date</label>
  //                         <div class="py-2">
  //                           <label>${format_date(item.end_date)}</label>
  //                         </div>
  //                       </div>
  //                     </div>
  //                   </div>
  //                 </div>
  //               </div>
  //             </div>
  //           `);
  //         }
  //       );
  //     }
  //   })
  // });

  $('.edit-component').click(function(){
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
    $('#payrollModal').modal('show');
    $('.btn-submit').text('Update');
    $('.btn-submit').addClass('btn-primary');
    $('#title-payroll').text('Edit Component');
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

$('.btn-finish').click(function(){
  Swal.fire({
  title: "Are you sure?",
  text: "You won't be able to revert this!",
  icon: "warning",
  showCancelButton: true,
  confirmButtonColor: "#3085d6",
  cancelButtonColor: "#d33",
  confirmButtonText: "Yes, finish it!"
}).then((result) => {
  if (result.isConfirmed) {
    Swal.fire({
      title: "Finish",
      text: "Payroll has been finished",
      icon: "success"
    });
    location.href = baseUrl + "/reports-penggajian";
  }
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
        <label class="form-label">{{ lang('Payroll Period') }}</label>
        <input class="form-control" type="month" name="payroll_period">
      </div>
      <div class="mb-2">
        <label class="form-label">{{ lang('Payment schedule') }}</label>
        <input class="form-control" type="date" name="payment_schedule">
      </div>
      {{-- <div class="d-flex">
        <button class="btn btn-sm btn-outline-primary btn-employee me-2">{{ lang('Select Employee') }}</button>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="exampleCheck1">
          <label class="form-check-label" for="exampleCheck1">{{ lang('Select all employees') }} <span class="total-employees"></span></label>
        </div>
      </div> --}}
      <div class="text-center">
        <button class="btn btn-sm btn-primary btn-next" data-id="2" type="button">{{ lang('Next') }}</button>
      </div>
    </div>

    <!-- review -->
    <div id="payroll-review" class="content">
      <div class="table-responsive">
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
      </div>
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

<div class="modal fade" id="payrollModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 id="title-payroll"></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="form-family-data">
          @csrf
          <div class="modal-body">
            <div class="mb-2">
                <label class="form-label">{{ lang('Basic Sallary') }}</label>
                <input class="form-control" type="number">
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Allowance') }}</label>
              <input class="form-control" type="number">
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Benefits') }}</label>
              <input class="form-control" type="number">
            </div>
          </div>
          <div class="modal-footer">
              <button class="btn btn-submit" type="button"></button>
              <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
          </div>
        </form>
      </div>
  </div>
</div>

<div class="modal fade" id="empPayModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 id="title-empPay"></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <ul class="list-group border-0 employee-list">
            <li class="list-group-item">
              <input type="checkbox" id="list-item-1" class="form-check-input">
              <label for="list-item-1" class="form-check-label">List Item 1</label>
            </li>
          </ul>
        </div>
      </div>
  </div>
</div>
@endsection

