@extends('layouts.layoutMaster')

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
<script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
@endsection

@section('page-style')
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/wizard-ex-checkout.css')}}" />
<style>
    .sticky-cols-container {
        overflow-x: auto;
    }

    .sticky-cols-table th,
    .sticky-cols-table td {
        white-space: nowrap;
    }

    .sticky-cols-table th.sticky,
    .sticky-cols-table td.sticky {
        position: sticky;
        left: 0;
        z-index: 2; /* Ensure it's above other columns */
    }
    .sticky-cols-table th.sticky-1,
    .sticky-cols-table td.sticky-1 {
        position: sticky;
        left: 30px;
        z-index: 2; /* Ensure it's above other columns */
    }

    table thead th {
        padding: 3px;
        position: sticky;
        top: 0;
        z-index: 1;
        width: 25vw;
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
<script>
  $('document').ready(function() {
    $('#selectPeriode').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.payroll') }}" + '/periode-penggajian?include=penggajian&payroll&order=desc&sort=id',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.periode + (item.keterangan ? ' - ' + item.keterangan : `{{ lang('No Description') }}`),
        }
      })
    }));

    $('#selectPeriode').change(function(){
      let selectedOption = $(this).select2('data')[0];
      if($(this).val()){
        Swal.close();
        if (selectedOption.status == 2) {
          Swal.fire({
            title: "This payroll period already processed",
            text: "click next to continue",
            icon: "info"
          });
          $('#btn-next').removeClass('disabled');
        } else if (selectedOption.status == 3 ) {
          Swal.fire({
            icon: 'warning',
            title: 'This payroll period has been processed',
            text: "redirect to validation page",
            timer: 1500
          });
          location.href = baseUrl + '/jalankan-penggajian?form-id=2&periode_penggajian_id=' + selectedOption.id;
        } else if (selectedOption.status == 4) {
          Swal.fire({
            icon: 'warning',
            title: 'This payroll period has procceding to review',
            timer: 1500
          });
          location.href = baseUrl + '/jalankan-penggajian?form-id=3&periode_penggajian_id=' + selectedOption.id;
        } else if (selectedOption.status == 5) {
          Swal.fire({
            icon: 'warning',
            title: 'This payroll period is proccessing tax',
            timer: 1500
          });
        } else if (selectedOption.status == 6) {
          Swal.fire({
            icon: 'warning',
            title: 'This payroll period proccessing signed payslip',
            timer: 1500
          });
        } else if (selectedOption.status == 7) {
          Swal.fire({
            icon: 'warning',
            title: 'This payroll period proccessing completed',
            timer: 1500
          });
        } else {
          $.ajax({
            url: "{{ config('api.payroll') }}" + '/periode-penggajian',
            type: 'post',
            data: {
              id : selectedOption.id,
              status: 2
            },
            success: function(response){
              Swal.fire({
                icon: 'success',
                title: 'Success',
                text: "Payroll Periode successfully processed",
                timer: 1500
              });
              $('#btn-next').removeClass('disabled');
            },
            error: function(error){
              Swal.fire({
                icon: 'error',
                title: 'Error',
                text: "Payroll Periode failed to process",
                timer: 1500
              });
            }
          });
        }
      }else{
        Swal.close();
        $('#btn-next').addClass('disabled');
      }
    });

    $('#btn-next').click(function(){
      let periode_id = $('#selectPeriode').val();
      Swal.fire({
        title: "Are you sure?",
        text: "By continuing this process, the period will not be able to add any more employee data",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, Proceed!"
      }).then((result) => {
        if (result.isConfirmed) {
          loading();
          $.ajax({
            url: "{{ config('api.payroll') }}" + '/periode-penggajian/' + periode_id,
            type: 'GET',
            success: function(response){
              $.ajax({
                url: "{{ config('api.payroll') }}" + '/periode-penggajian',
                type: 'post',
                data: {
                  id : response.data.id,
                  status: 2
                },
                success: function(response){
                  Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: "Payroll Periode has been successfully set",
                    timer: 1500
                  });
                  location.href = baseUrl + '/jalankan-penggajian?form-id=2&periode_penggajian_id=' + response.data.id;
                },
                error: function(error){
                  Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: "Payroll Periode failed to set",
                    timer: 1500
                  });
                  location.reload();
                }
              });
            }
          });
        }
      });
    });

    $('.btn-approve').click(function() {
      const periodeId = $(this).data('periode_id');
      const userId = [];
      const ids = [];

      if ($('.checkEachValidation').is(':checked')) {
          loading();
          $('.checkEachValidation:checked').each(function() {
              ids.push($(this).val());
              userId.push($(this).data('user_id'));
          });
      } else {
          toastr.error('Please select at least one data');
          return false;
      }

      const ajaxRequests = ids.map(function(item) {
          return $.ajax({
              url: "{{ config('api.payroll') }}" + '/penggajian-verified',
              type: 'POST',
              data: {
                  periode_penggajian_id: periodeId,
                  id: item,
                  status: 2
              }
          });
      });

      // Gunakan Promise.all untuk menangani semua permintaan asinkron
      Promise.all(ajaxRequests)
        .then(function(responses) {
            Swal.close();
            toastr.success('All Data Approved');
            location.href = baseUrl + '/jalankan-penggajian?form-id=2&periode_penggajian_id=' + periodeId + '&get_all=true'
        })
        .catch(function(errors) {
            toastr.error('Some data failed to approve');
            Swal.close();
        });
    });


    $('.decline-action').click(function(){
      $('#periodePenggajinId').val($(this).data('periode'));
      $('#userId').val($(this).data('user'));
      $('#penggajianId').val($(this).data('id'));
      $('#penggajianVerified').val($(this).data('verified'));
      $('#DeclineModal').modal('show');
    });

    $('#formDecline').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const formData = new FormData();
      formData.append('periode_penggajian_id', $('#periodePenggajinId').val());
      formData.append('user_id', $('#userId').val());
      formData.append('id', $('#penggajianId').val());
      formData.append('verified_by', $('#penggajianVerified').val());
      formData.append('reason', $('#reasonDecline').val());
      formData.append('status', 3);
      $('#DeclineModal').modal('hide');
      loading();
      $.ajax({
        url: "{{ config('api.payroll') }}" + '/penggajian',
        type: 'post',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response){
          Swal.fire({
            icon: 'success',
            title: 'Success',
            text: "Data has been declined",
            timer: 1500
          });
          location.reload();
        },
        error: function(res){
          Swal.close();
          $('#DeclineModal').modal('show');
          $.each((JSON.parse(res.responseText).errors), function(i, e) {
            toastr.error(e);
            if (!$(form).find("[name='" + i + "']").hasClass('is-invalid')) {
                $(form).find("[name='" + i + "']").addClass('is-invalid');
                $(form).find("[name='" + i + "']").siblings('.invalid-feedback').html(e);
                if ($(form).find("[name='" + i + "']").is(':radio')) {
                    $(form).find("[name='" + i + "']").parent().parent()
                        .siblings(
                            '.invalid-feedback').html(e);
                }
                if ($(form).find("[name='" + i + "']").is(':checkbox')) {
                    $(form).find("[name='" + i + "']").parent().parent()
                        .siblings(
                            '.invalid-feedback').html(e);
                }
                if (focus) {
                    $(form).find("[name='" + i + "']").focus();
                    focus = false;
                }
            }
          });
        }
      });
    });

    $('#btn-review').click(function(){
      let periode_id = $(this).data('periode_id');
      loading();
      $.ajax({
        url: "{{ config('api.payroll') }}" + '/periode-penggajian/' + periode_id,
        type: 'GET',
        success: function(response){
          $.ajax({
            url: "{{ config('api.payroll') }}" + '/periode-penggajian',
            type: 'post',
            data: {
              id : response.data.id,
              status: 4
            },
            success: function(response){
              Swal.fire({
                icon: 'success',
                title: 'Success',
                text: "Payroll Periode successfully validated",
                timer: 1500
              });
              location.href = baseUrl + '/jalankan-penggajian?form-id=3&periode_penggajian_id=' + response.data.id;
            }
          });
        }
      });
    });

    $('#btn-download').click(function() {
      $('#btn-finish').removeClass('disabled');
    });

    $('#btn-finish').click(function(){
      loading();
      $.ajax({
        url: "{{ config('api.payroll') }}" + '/review-periode/' + $(this).data('periode_id'),
        type: 'POST',
        success: function(response){
          Swal.fire({
            position: "center",
            icon: "success",
            title: response.message,
            showConfirmButton: false,
            timer: 1500
          });
          location.href = baseUrl + '/';
        }
      });
    });


    $('#checkAllValidation').click(function(){
      if($(this).is(':checked')){
        $('.checkEachValidation').prop('checked', true);
      }else{
        $('.checkEachValidation').prop('checked', false);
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
      <a href="javascript:void(0);">{{ lang('Payroll Data') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Run Payroll') }}</li>
  </ol>
</nav>
<!-- Checkout Wizard -->
<div id="wizard-checkout" class="bs-stepper wizard-icons wizard-icons-example mt-2">
  <div class="bs-stepper-header m-auto border-0">
    @include('content.payroll.step', ['id' => 'payroll-periode', 'no' => '1', 'icon' => '<i class="fa-solid fa-1"></i>','title' => 'Payroll Periode'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.payroll.step', ['id' => 'payroll-validation', 'no' => '2', 'icon' => '<i class="fa-solid fa-2"></i>','title' => 'Validation'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.payroll.step', ['id' => 'payroll-review', 'no' => '3', 'icon' => '<i class="fa-solid fa-3"></i>','title' => 'Payroll Review'])
  </div>

  <div id="wizard-checkout-form" class="bs-stepper-content border-top">
    <!-- period -->
    <div id="payroll-periode" class="content">
      <div class="mb-3">
        <label class="form-label">{{ lang('Payroll').' '.lang('Periode') }}</label>
        <select class="form-select" id="selectPeriode"></select>
      </div>
      <div class="text-center">
        <button class="btn btn-sm btn-primary disabled" id="btn-next" type="button">{{ lang('Next') }}</button>
      </div>
    </div>

    <!-- validation -->
    <div id="payroll-validation" class="content">
      @if (request('periode_penggajian_id'))
      <span>{{ lang('Description').' :' }}</span>
      <ul>
        <li><b>S</b> : Submitted</li>
        <li><b>VC</b> : Validation Complete</li>
      </ul>
      <div class="d-flex justify-content-between align-items-baseline">
        <div>
          <h5>{{ lang('Validation') }}</h5>
        </div>
        <div>
          <form>
            <div class="input-group">
              <input type="hidden" name="form-id" value="2">
              <input type="hidden" name="periode_penggajian_id" value="{{ request('periode_penggajian_id') }}">
              <input type="text" class="form-control" name="nama" placeholder="{{ lang('Search').' '.lang('Employee').' '.lang('Name') }}">
              <select class="form-select" name="status">
                <option value="" {{ request('status') == 0 ? 'selected' : '' }}>{{ lang('Select') }}</option>
                <option value="1" {{ request('status') == 1 ? 'selected' : '' }}>{{ lang('Submitted') }}</option>
                <option value="2" {{ request('status') == 2 ? 'selected' : '' }}>{{ lang('Validation Complete') }}</option>
                <option value="3" {{ request('status') == 3 ? 'selected' : '' }}>{{ lang('Need Revision') }}</option>
              </select>
              <button class="btn btn-secondary" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
              @permission('penggajian-verified')
              <button class="btn btn-success btn-approve" data-periode_id="{{ request('periode_penggajian_id') }}" type="button"><i class="fa-solid fa-check"></i></button>
              @endpermission
            </div>
          </form>
        </div>
      </div>
      <div class="table-responsive mb-2 sticky-cols-container">
        <table id="table-payroll-validate" class="table table-sm table-striped table-hover sticky-cols-table">
          <thead class="table-dark">
            <tr>
              <th class="sticky">
                <input type="checkbox" id="checkAllValidation">
              </th>
              <th class="sticky-1">{{ lang('Employee') }}</th>
              <th>{{ lang('Status') }}</th>
              @if (isset($columns))
                  @foreach ($columns as $column)
                    <th>{{ $column->keterangan }}</th>
                  @endforeach
              @endif
              <th>{{ lang('Total') }}</th>
              <th>{{ lang('Action') }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($validations->data as $validate)
            <tr>
              <td class="sticky" style="background: white;"><input class="{{ $validate->status == 3 || $validate->status == 2 ? '' : 'checkEachValidation'}}" type="checkbox" name="id" data-user_id="{{ $validate->user_id }}" value="{{ $validate->id }}" {{ $validate->status == 3 || $validate->status == 2 ? 'disabled' : '' }}></td>
              <td class="sticky-1 align-middle" style="background: white;">{{ Str::limit($validate->nama, 20, '...') }}</td>
              <td>{!! $validate->status_display !!}</td>
              @php
                  $total = 0;
              @endphp
              @if (isset($columns))
                  @foreach ($columns as $g)
                    @php
                      $gaji = collect($validate->gaji)->firstWhere('keterangan', $g->keterangan);
                      if ($gaji) {
                        if ($gaji->tipe_gaji_id == 1) {
                          $total += $gaji->nominal;
                        } else {
                          $total -= $gaji->nominal;
                        }
                        echo '<td>'.number_format($gaji->nominal, 0, ',','.').'</td>';
                      } else {
                        echo '<td>0</td>';
                      }
                    @endphp
                  @endforeach
              @endif
              <td class="text-end">{{ number_format($total, 0, ',','.') }}</td>
              <td>
                <button class="btn {{ $validate->status == 2 || $validate->status == 3 ? 'disabled' : 'decline-action' }}" data-bs-toggle="tooltip" title="{{ lang('Decline') }}" data-id="{{ $validate->id }}" data-verified="{{ session('user')->username }}" data-periode="{{ request('periode_penggajian_id') }}" data-user="{{ $validate->user_id }}"><i class="text-danger fa-solid fa-x"></i></button>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="100" class="text-center">{{ lang('There is no data approved in validation') }}</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="text-center">
        @include('_partials.pagination', ['paginator' => $validations])
        <a class="btn btn-sm btn-light" href="{{ route('payroll.run-payroll') }}">{{ lang('Back') }}</a>
        <button class="btn btn-sm btn-primary" id="btn-review" data-periode_id="{{ request('periode_penggajian_id') }}" type="button" {{ $empValidate == $approveCount ? '' : 'disabled' }}>{{ lang('Next') }}</button>
      </div>
      @endif
    </div>

    <!-- review -->
    <div id="payroll-review" class="content">
      <div class="text-end mb-3">
        <a class="btn btn-sm btn-success" id="btn-download" type="button" href="{{ request('periode_penggajian_id') ? route('payroll.export-excel', request('periode_penggajian_id')) : '' }}?periode_penggajian_id={{ request('periode_penggajian_id') }}">{{ lang('Download Excel') }}</a>
      </div>
      @if (request('periode_penggajian_id'))
        <div class="table-responsive mb-2 sticky-cols-container">
          <table id="table-payroll" class="table table-sm table-striped table-hover sticky-cols-container">
            <thead class="table-dark">
              <tr>
                <th class="sticky-1">{{ lang('Employee') }}</th>
                @if (isset($columns))
                    @foreach ($columns as $column)
                      <th>{{ $column->keterangan }}</th>
                    @endforeach
                @endif
                <th>{{ lang('Total') }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($previews->data as $preview)
            <tr>
              <td class="sticky-1 align-middle" style="background: white;">{{ Str::limit($preview->nama, 20, '...') }}</td>
              @php
                  $total = 0;
              @endphp
              @if (isset($columns))
                  @foreach ($columns as $g)
                    @php
                      $gaji = collect($preview->gaji)->firstWhere('keterangan', $g->keterangan);
                      if ($gaji) {
                        if ($gaji->tipe_gaji_id == 1) {
                          $total += $gaji->nominal;
                        } else {
                          $total -= $gaji->nominal;
                        }
                        echo '<td class="text-end">'.number_format($gaji->nominal, 0, ',','.').'</td>';
                      } else {
                        echo '<td class="text-end">0</td>';
                      }
                    @endphp
                  @endforeach
              @endif
              <td class="text-end fw-bold">{{ number_format($total, 0, ',','.') }}</td>
            </tr>
            @empty
            <tr>
              <td colspan="100" class="text-center">{{ lang('There is no data approved in review') }}</td>
            </tr>
            @endforelse
            </tbody>
          </table>
        </div>
        <div class="text-center">
          @include('_partials.pagination', ['paginator' => $previews])
          <button class="btn btn-sm btn-success disabled" id="btn-finish" data-periode_id="{{ request('periode_penggajian_id') }}" type="button">{{ lang('Finish') }}</button>
        </div>
      @endif
    </div>
</div>
<!--/ Checkout Wizard -->

<!--/ Decline Modal -->
<div class="modal fade" id="DeclineModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <form id="formDecline" method="post">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">{{ lang('Reason').' '.lang('Decline') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="periode_penggajian_id" id="periodePenggajinId">
          <input type="hidden" name="user_id" id="userId">
          <input type="hidden" name="id" id="penggajianId">
          <input type="hidden" name="verified_by" id="penggajianVerified">
          <div class="col mb-3">
            <label class="form-label">{{ lang('Reason') }}</label>
            <textarea class="form-control" name="reason" id="reasonDecline"></textarea>
            <div class="invalid-feedback"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">{{ lang('Close') }}</button>
          <button type="submit" class="btn btn-primary">{{ lang('Submit') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

