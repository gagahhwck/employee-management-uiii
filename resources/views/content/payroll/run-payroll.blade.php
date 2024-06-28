@extends('layouts/layoutMaster')

@section('title', 'Management Payroll')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/tagify/tagify.css') }}"/>
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/tagify/tagify.js') }}"></script>
<script src="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.js')}}"></script>
@endsection

@section('page-style')
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/wizard-ex-checkout.css')}}" />
@endsection

@section('page-script')
<script src="{{asset('assets/js/wizard-employee-data.js')}}"></script>
<script>
$('document').ready(function(){
  $('#selectPeriode').select2(data_select2({
    placeholder: 'Select',
    url: apiUrl + '/periode-penggajian',
    callback: (response) => response.data.map(function(item) {
      return {
          id: item.id,
          text: item.periode + ' - ' + (item.keterangan ? item.keterangan : `{{ lang('No Description') }}`),
      }
    })
  }));

  $('#selectPeriode').change(function(){
    if($(this).val()){
      $('.btn-next').removeClass('disabled');
    }else{
      $('.btn-next').addClass('disabled');
    }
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
    location.href = baseUrl + '/jalankan-penggajian?form-id='+$(this).data('id')+'&periode_penggajian_id=' + $('#selectPeriode').val();
  });

  $('#checkAllValidation').click(function(){
    if($(this).is(':checked')){
      $('.checkEachValidation').prop('checked', true);
    }else{
      $('.checkEachValidation').prop('checked', false);
    }
  });

  $('.btn-approve').click(function(){
    const periodeId = $(this).data('periode_id');
    const userId = [];
    const ids = [];
    $('.checkEachValidation:checked').each(function(){
      ids.push($(this).val());
      userId.push($(this).data('user_id'));
    });
    Swal.fire({
      title: 'Please Wait !',
      html: 'Fetching Data...',
      allowOutsideClick: false,
      allowEscapeKey: false,
      didOpen: () => {
          Swal.showLoading();
      },
    });
    ids.forEach(function(item){
      $.ajax({
        url: apiUrl + '/penggajian-verified',
        type: 'POST',
        data: {
          periode_penggajian_id : periodeId,
          id                    : item,
        },
        success: function(response){
          Swal.fire({
            position: "center",
            icon: "success",
            title: "Payroll has been approved!",
            showConfirmButton: false,
            timer: 1500
          });
        },
        error: function(error){
          Swal.fire({
            position: "center",
            icon: "error",
            title: error.responseJSON.message,
            showConfirmButton: false,
            timer: 1500
          });
        }
      })
    });
  })

  $('.btn-run').click(function(){
    const periodeId = $(this).data('periode_id');
    const id = $(this).data('id');
    console.log(periodeId);
    Swal.fire({
      title: 'Please Wait !',
      html: 'Fetching Data...',
      allowOutsideClick: false,
      allowEscapeKey: false,
      didOpen: () => {
          Swal.showLoading();
      },
    });
    location.href = baseUrl + '/jalankan-penggajian?form-id='+id+'&periode_penggajian_id=' + periodeId;
  })

  $('.btn-download-excel').click(function(){
    const periodeId = $(this).data('periode_id');
    const fromVerified = $(this).data('from-verified');
    $.ajax({
      url: apiUrl + '/penggajian-import-verified',
      type: 'POST',
      data: {
        periode_penggajian_id : periodeId,
        from_verified_by      : fromVerified,
      },
    })
  })

  $('.btn-summary').click(function(){
    const id = $(this).data('id');
    const periodeId = $(this).data('periode_id');
    Swal.fire({
      title: 'Please Wait !',
      html: 'Fetching Data...',
      allowOutsideClick: false,
      allowEscapeKey: false,
      didOpen: () => {
          Swal.showLoading();
      },
    });
    location.href = baseUrl + '/jalankan-penggajian?form-id='+id+'&periode_penggajian_id=' + periodeId;
  });
});

  $('.btn-finish').click(function(){
    Swal.fire({
      title: "Payroll is completed",
      text: "You will directed to homepage",
      icon: "success",
      confirmButtonColor: "#3085d6",
      confirmButtonText: "OK"
    }).then((result) => {
      if (result.isConfirmed) {
        location.href = baseUrl + '/';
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
    @include('content.personal-employee.step', ['id' => 'payroll-periode', 'no' => '1', 'icon' => '<i class="fa-solid fa-1"></i>','title' => 'Payroll Periode'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.personal-employee.step', ['id' => 'payroll-validation', 'no' => '2', 'icon' => '<i class="fa-solid fa-2"></i>','title' => 'Validation'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.personal-employee.step', ['id' => 'payroll-review', 'no' => '3', 'icon' => '<i class="fa-solid fa-3"></i>','title' => 'Payroll Review'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.personal-employee.step', ['id' => 'payroll-summary', 'no' => '4', 'icon' => '<i class="fa-solid fa-4"></i>','title' => 'Summary'])
  </div>

  <div id="wizard-checkout-form" class="bs-stepper-content border-top">
    <!-- period -->
    <div id="payroll-periode" class="content">
      <div class="mb-3">
        <label class="form-label">{{ lang('Payroll Periode') }}</label>
        <select class="form-select" id="selectPeriode"></select>
      </div>
      <div class="text-center">
        <button class="btn btn-sm btn-primary btn-next disabled" data-id="2" type="button">{{ lang('Next') }}</button>
      </div>
    </div>

    <!-- validation -->
    <div id="payroll-validation" class="content">
      <div class="mb-2 text-end">
        <button class="btn btn-sm btn-success btn-approve" data-periode_id="{{ request('periode_penggajian_id') }}">{{ lang('Approve') }}</button>
      </div>
      @if (request('periode_penggajian_id'))
      <div class="table-responsive mb-2">
        <table id="table-payroll-validate" class="table table-sm table-striped table-hover">
          <thead class="table-dark">
            <tr>
              <th><input type="checkbox" id="checkAllValidation"></th>
              <th>No</th>
              <th>Employee</th>
              @if (isset($response->data[0]->gaji))
                  @foreach ($response->data[0]->gaji as $gaji)
                      <th>{{ $gaji->keterangan }}</th>
                  @endforeach
              @endif
              <th>total</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($response->data as $item)
            <tr>
              <td><input class="{{ $item->to_verified_by != null ? 'disabled' : 'checkEachValidation' }}" type="checkbox" name="id" data-user_id="{{ $item->user_id }}" value="{{ $item->id }}" {{ $item->to_verified_by != null ? 'disabled' : '' }}></td>
              <td>{{ no($response,$loop) }}</td>
              <td class="align-middle">
                  <div class="d-inline-flex align-items-center">
                      <div>
                          <span class="mb-0">
                              {{ $item->nama }}
                          </span>
                          <div class="name mb-0 text-muted" style="font-size: 12px">{{ $item->jabatan }}</div>
                          <span class="badge bg-label-info">{{ $item->golongan }}</span>
                      </div>
                  </div>
              </td>
              @php
                  $total = 0;
              @endphp
              @foreach ($item->gaji as $item)
                  <td>{{ number_format($item->nominal, 0, ',','.') }}</td>
                  @php
                      $total += $item->nominal;
                  @endphp
              @endforeach
              <td>{{ number_format($total, 0, ',','.') }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="text-center">
        @include('_partials.pagination', ['paginator' => $response])
        <button class="btn btn-sm btn-primary btn-run" data-id="3" data-periode_id="{{ request('periode_penggajian_id') }}" type="button">{{ lang('Next') }}</button>
      </div>
      @endif
    </div>

    <!-- review -->
    <div id="payroll-review" class="content">
      <div class="text-end mb-3">
        <a class="btn btn-sm btn-success btn-download-excel" data-periode_id="{{ request('periode_penggajian_id') }}" data-from-verified="{{ session('user')->email }}" href="{{ route('payroll.export-excel') }}?periode_penggajian_id={{ request('periode_penggajian_id') }}" target="_blank">{{ lang('Download Excel') }}</a>
      </div>
      @if (request('periode_penggajian_id'))
        <div class="table-responsive mb-2">
          <table id="table-payroll" class="table table-sm table-striped table-hover">
            <thead class="table-dark">
              <tr>
                <th>No</th>
                <th>Employee</th>
                @if (isset($response->data[0]->gaji))
                    @foreach ($response->data[0]->gaji as $gaji)
                        <th>{{ $gaji->keterangan }}</th>
                    @endforeach
                @endif
                <th>total</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($response->data as $item)
              <tr>
                <td>{{ no($response,$loop) }}</td>
                <td class="align-middle">
                    <div class="d-inline-flex align-items-center">
                        <div>
                            <span class="mb-0">
                                {{ $item->nama }}
                            </span>
                            <div class="name mb-0 text-muted" style="font-size: 12px">{{ $item->jabatan }}</div>
                            <span class="badge bg-label-info">{{ $item->golongan }}</span>
                        </div>
                    </div>
                </td>
                @php
                    $total = 0;
                @endphp
                @foreach ($item->gaji as $item)
                    <td>{{ number_format($item->nominal, 0, ',','.') }}</td>
                    @php
                        $total += $item->nominal;
                    @endphp
                @endforeach
                <td>{{ number_format($total, 0, ',','.') }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="text-center">
          @include('_partials.pagination', ['paginator' => $response])
          <button class="btn btn-sm btn-primary btn-summary" data-id="4" data-periode_id="{{ request('periode_penggajian_id') }}" type="button">{{ lang('Next') }}</button>
        </div>
      @endif
    </div>

    <!-- summary -->
    <div id="payroll-summary" class="content">
      <h5 class="text-center">{{ lang('Payroll calculation is completed') }}</h5>
      <p>{{ lang('Here is your summary report') }}</p>
      <div class="accordion mt-3 accordion-header-primary" id="accordionWithIcon">
        <div class="accordion-item card">
          <h2 class="accordion-header d-flex align-items-center">
            <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#salary-detail" aria-expanded="false">
              <i class="bx bx-briefcase me-2"></i>
              {{ lang('Salary Detail') }}
            </button>
          </h2>
          <div id="salary-detail" class="accordion-collapse collapse">
            <div class="accordion-body">
              Dessert ice cream donut oat cake jelly-o pie sugar plum cheesecake. Bear claw dragée oat cake dragée ice
              cream
              halvah tootsie roll. Danish cake oat cake pie macaroon tart donut gummies. Jelly beans candy canes carrot
              cake.
              Fruitcake chocolate chupa chups.
            </div>
          </div>
        </div>

        <div class="accordion-item card">
          <h2 class="accordion-header d-flex align-items-center">
            <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#payslip" aria-expanded="false">
              <i class="bx bx-briefcase me-2"></i>
              {{ lang('Payslip') }}
            </button>
          </h2>
          <div id="payslip" class="accordion-collapse collapse">
            <div class="accordion-body">
              Dessert ice cream donut oat cake jelly-o pie sugar plum cheesecake. Bear claw dragée oat cake dragée ice
              cream
              halvah tootsie roll. Danish cake oat cake pie macaroon tart donut gummies. Jelly beans candy canes carrot
              cake.
              Fruitcake chocolate chupa chups.
            </div>
          </div>
        </div>

        <div class="accordion-item card">
          <h2 class="accordion-header d-flex align-items-center">
            <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#tax-detail" aria-expanded="false">
              <i class="bx bx-briefcase me-2"></i>
              {{ lang('Tax Detail') }}
            </button>
          </h2>
          <div id="tax-detail" class="accordion-collapse collapse">
            <div class="accordion-body">
              Dessert ice cream donut oat cake jelly-o pie sugar plum cheesecake. Bear claw dragée oat cake dragée ice
              cream
              halvah tootsie roll. Danish cake oat cake pie macaroon tart donut gummies. Jelly beans candy canes carrot
              cake.
              Fruitcake chocolate chupa chups.
            </div>
          </div>
        </div>

        <div class="accordion-item card">
          <h2 class="accordion-header d-flex align-items-center">
            <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#other-reports" aria-expanded="false">
              <i class="bx bx-gift me-2"></i>
              {{ lang('Other Report') }}
            </button>
          </h2>
          <div id="other-reports" class="accordion-collapse collapse">
            <div class="accordion-body">
              Oat cake toffee chocolate bar jujubes. Marshmallow brownie lemon drops cheesecake. Bonbon gingerbread
              marshmallow
              sweet jelly beans muffin. Sweet roll bear claw candy canes oat cake dragée caramels. Ice cream wafer danish
              cookie caramels muffin.
            </div>
          </div>
        </div>
      </div>
      <div class="text-center">
        <button class="btn btn-sm btn-success btn-finish" type="button">{{ lang('Finish') }}</button>
      </div>
    </div>
  </div>
</div>
<!--/ Checkout Wizard -->
@endsection

