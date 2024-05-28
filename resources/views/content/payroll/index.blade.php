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

  $('.btn-employee').click(function(){
    Swal.fire({
      title: 'Please Wait !',
      html: 'Fetching Data...',
      allowOutsideClick: false,
      allowEscapeKey: false,
      didOpen: () => {
          Swal.showLoading();
      },
    });
    $.ajax({
      url: apiUrl + '/1353810d1a39470bf97548c0999801d0',
      type: 'GET',
      success: function(response){
        Swal.close();
        $('#empPayModal').modal('show');
        $('#title-empPay').text('Select Employee');
        response.Data.map(
          (item, index) => {
            $('.modal-body-edu').append(`
              <div class="card mb-3 mx-3">
                <div class="card-header border-bottom d-flex justify-content-between align-items-baseline mb-3">
                  <div>
                    <h5 class="card-title">${index+1}</h5>
                  </div>
                  <div>
                    <div class="input-group">
                      <button class="btn py-0 px-2"><i class="text-success fas fa-check-circle"></i></button>
                      <button class="btn py-0 px-2"><i class="text-danger fas fa-times-circle"></i></button>
                    </div>
                  </div>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3">
                        <div class="form-group">
                          <label class="mb-0">Education Category</label>
                          <div class="py-2">
                            <label>${item.education_categories}</label>
                          </div>
                        </div>
                      </div>
                      <div class="mb-3">
                        <div class="form-group">
                          <label class="mb-0">Institution</label>
                          <div class="py-2">
                            <label>${item.school_name}</label>
                          </div>
                        </div>
                      </div>
                      <div class="mb-3">
                        <div class="form-group">
                          <label class="mb-0">Departement</label>
                          <div class="py-2">
                            <label>${item.program_name ?? '-'}</label>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="mb-3">
                        <div class="form-group">
                          <label class="mb-0">GPA</label>
                          <div class="py-2">
                            <label>${item.final_score}</label>
                          </div>
                        </div>
                      </div>
                      <div class="mb-3">
                        <div class="form-group">
                          <label class="mb-0">Start Date</label>
                          <div class="py-2">
                            <label>${format_date(item.start_date)}</label>
                          </div>
                        </div>
                      </div>
                      <div class="mb-3">
                        <div class="form-group">
                          <label class="mb-0">End Date</label>
                          <div class="py-2">
                            <label>${format_date(item.end_date)}</label>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            `);
          }
        );
      }
    })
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
    <li class="breadcrumb-item active">{{ lang('Management') }}</li>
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
      <div class="d-flex">
        <button class="btn btn-sm btn-outline-primary btn-employee me-2">{{ lang('Select Employee') }}</button>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="exampleCheck1">
          <label class="form-check-label" for="exampleCheck1">{{ lang('Select all employees') }} <span class="total-employees"></span></label>
        </div>
      </div>
      <div class="text-center">
        <button class="btn btn-sm btn-primary btn-next" data-id="2" type="button">{{ lang('Next') }}</button>
      </div>
    </div>

    <!-- review -->
    <div id="payroll-review" class="content">
      review
    </div>

    <!-- summary -->
    <div id="summary" class="content">
      summary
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
            <input type="hidden" name="id" id="idFamilyMember">
            <input type="hidden" name="employeeidentitynumber" id="employeeIdentityFamily">
            <input type="hidden" id="methodFamily">
            <input type="hidden" id="endpointFamily">
            <div class="mb-2">
                <label class="form-label">{{ lang('Family Status') }} <span class="text-danger">*</span></label>
                <select class="form-select" name="familyrelationshipid" id="familyStatus"></select>
            </div>
            <div class="mb-2">
                <label class="form-label">{{ lang('Identity Card or Passport') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="number" name="identitynumber" id="identityCardFamilyMember">
            </div>
            <div class="mb-2">
                <label class="form-label">{{ lang('Full Name') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="text" name="fullname" id="nameFamilyMember" oninput="this.value = this.value.toUpperCase()">
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Birthplace') }}</label>
              <input class="form-control" type="text" name="birthplace" id="birthPlaceFamilyMember" oninput="this.value = this.value.toUpperCase()">
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Date of Birth') }}</label>
              <input class="form-control" type="date" name="birthdate" id="birthDateFamilyMember">
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Gender') }} <span class="text-danger">*</span></label>
              <select class="form-select" name="gender" id="genderFamilyMember"></select>
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Living Status') }}</label>
              <select class="form-select" name="livingstatus" id="livingStatusFamilyMember">
                <option value="">Select</option>
                <option value="1">{{ lang('ALIVE') }}</option>
                <option value="0">{{ lang('DEAD') }}</option>
              </select>
            </div>
            <div id="deathDate" class="mb-2 d-none">
              <label class="form-label">{{ lang('Death Date') }}</label>
              <input class="form-control" type="date" name="death_date" id="deathDateFamilyMember">
            </div>
          </div>
          <div class="modal-footer">
              <button class="btn" id="btn-family" type="submit"></button>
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

