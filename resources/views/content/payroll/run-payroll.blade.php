@extends('layouts/layoutMaster')

@section('title', 'Management Payroll')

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
    location.href = baseUrl + '/jalankan-penggajian?form-id=2&periode_penggajian_id=' + $('#selectPeriode').val();
  });

  $('btn-run').click(function(){
    Swal.fire({
      title: 'Please Wait !',
      html: 'Downloading...',
      allowOutsideClick: false,
      allowEscapeKey: false,
      didOpen: () => {
          Swal.showLoading();
      },
    });
    location.href = baseUrl + '/jalankan-penggajian?form-id=3&periode_penggajian_id=' + $('#selectPeriode').val();
  })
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
    @include('content.personal-employee.step', ['id' => 'payroll-review', 'no' => '2', 'icon' => '<i class="fa-solid fa-2"></i>','title' => 'Payroll Review'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.personal-employee.step', ['id' => 'payroll-summary', 'no' => '3', 'icon' => '<i class="fa-solid fa-3"></i>','title' => 'Summary'])
  </div>

  <div id="wizard-checkout-form" class="bs-stepper-content border-top">
    <!-- period -->
    <div id="payroll-periode" class="content">
      <div class="mb-3">
        <label class="form-label">{{ lang('Payroll Periode') }}</label>
        <select class="form-select" name="" id="selectPeriode"></select>
      </div>
      <div class="text-center">
        <button class="btn btn-sm btn-primary btn-next disabled" data-id="2" type="button">{{ lang('Next') }}</button>
      </div>
    </div>

    <!-- review -->
    <div id="payroll-review" class="content">
      <div class="table-responsive mb-2">
        <table id="table-payroll" class="table table-sm table-striped table-hover table-bordered">
          @if (request('periode_penggajian_id'))
          <thead class="table-dark">
            <tr>
              <th>No</th>
              <th>Employee</th>
              @foreach ($komponen_gaji as $komponen)
                  <th>{{ $komponen->nama }}</th>
              @endforeach
              <th>total</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($response->data as $item)
            <tr>
              <td>{{ no($response,$loop) }}</td>
              <td class="align-middle">
                  <div class="d-inline-flex align-items-center">
                      {{-- <a href="{{ $item->user->avatar ? minio_url($item->user->avatar) : 'https://sso.uiii.ac.id/storage/noavatar.png' }}" data-fancybox class="me-3">
                          <img alt="Image placeholder" src="{{ $item->user->avatar ? minio_url($item->user->avatar) : 'https://sso.uiii.ac.id/storage/noavatar.png' }}" class="rounded-circle" style="object-fit:cover; object-position: top; width: 50px; height: 50px;">
                      </a> --}}
                      <div>
                          <a class="mb-0" title="Click to Detail" data-bs-toggle="tooltip">
                              {{ $item->user->name ?? '' }}
                          </a>
                          <div class="name mb-0 text-muted" style="font-size: 12px">{{ $item->user->mapping_employee_user->employee->position_history->position->detail_name ? ucwords(strtolower($item->user->mapping_employee_user->employee->position_history->position->detail_name)) : '' }}</div>
                          <span class="badge bg-label-info">{{ $item->user->mapping_employee_user->employee->employment_rank_function_history ? ($item->user->mapping_employee_user->employee->employment_rank_function_history->employment_rank ? str_replace('Gol. ','',$item->user->mapping_employee_user->employee->employment_rank_function_history->employment_rank->group) : '') : '' }}</span>
                      </div>
                  </div>
              </td>
              @php
                  $total = 0;
              @endphp
              {{-- @foreach ($komponen_gaji as $komponen)
                @php
                    $gaji = array_filter($item->gaji, function($g) use ($komponen){
                        return $g->nama == $komponen->nama;
                    });
                    $total += isset($gaji[0]) ? $gaji[0]->nominal : 0;
                @endphp
                <td>{{ isset($gaji[0]) ? number_format($total, 0, ',','.') : 0 }}</td>
              @endforeach --}}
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
          @endif
        </table>
      </div>
      <div class="text-center">
        <a class="btn btn-sm btn-success btn-run" href="{{ route('payroll.export-excel') }}?periode_penggajian_id={{ request('periode_penggajian_id') }}">{{ lang('Download Excel') }}</a>
      </div>
    </div>

    <!-- summary -->
    <div id="payroll-summary" class="content">
      summary
      <div class="text-center">
        <button class="btn btn-sm btn-success btn-finish" type="button">{{ lang('Finish') }}</button>
      </div>
    </div>
  </div>
</div>
<!--/ Checkout Wizard -->
@endsection

