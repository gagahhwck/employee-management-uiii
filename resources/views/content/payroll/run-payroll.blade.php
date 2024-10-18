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
      url: apiUrl + '/periode-penggajian?include=penggajian',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.periode + (item.keterangan ? ' - ' + item.keterangan : `{{ lang('No Description') }}`),
            status: item.status,
            penggajian: item.penggajian
        }
      })
    }));

    $('#selectPeriode').change(function(){
      loading();
      let selectedOption = $(this).select2('data')[0];
      console.log(selectedOption.status);
      if($(this).val()){
        if (selectedOption.status == 2 ) {
          Swal.close();
          Swal.fire({
            icon: 'warning',
            title: 'This payroll period has been processed',
            text: "redirect to validation page",
            timer: 1500
          });
          location.href = baseUrl + '/jalankan-penggajian?form-id=2&periode_penggajian_id=' + selectedOption.id;
        } else if (selectedOption.status == 3) {
          Swal.close();
          Swal.fire({
            icon: 'warning',
            title: 'This payroll period has procceding to review',
            timer: 1500
          });
          location.href = baseUrl + '/jalankan-penggajian?form-id=3&periode_penggajian_id=' + selectedOption.id;
        } else if (selectedOption.status == 4) {
          Swal.close();
          Swal.fire({
            icon: 'warning',
            title: 'This payroll period is proccessing tax',
            timer: 1500
          });
        } else if (selectedOption.status == 5) {
          Swal.close();
          Swal.fire({
            icon: 'warning',
            title: 'This payroll period proccessing signed payslip',
            timer: 1500
          });
        } else if (selectedOption.status == 6) {
          Swal.close();
          Swal.fire({
            icon: 'warning',
            title: 'This payroll period proccessing completed',
            timer: 1500
          });
        } else {
          $.ajax({
            url: apiUrl + '/periode-penggajian',
            type: 'post',
            data: {
              id : selectedOption.id,
              status: 1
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
            url: apiUrl + '/periode-penggajian/' + periode_id,
            type: 'get',
            success: function(response){
              $.ajax({
                url: apiUrl + '/periode-penggajian',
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

    $('.btn-approve').click(function(){
      const periodeId = $(this).data('periode_id');
      const userId = [];
      const ids = [];
      $('.checkEachValidation:checked').each(function(){
        ids.push($(this).val());
        userId.push($(this).data('user_id'));
      });
      loading();
      ids.forEach(function(item){
        $.ajax({
          url: apiUrl + '/penggajian-verified',
          type: 'POST',
          data: {
            periode_penggajian_id : periodeId,
            id                    : item,
            status                : 1
          },
          success: function(response){
            toastr.success('Data Approved');
            Swal.close();
            location.reload();
          },
          error: function(error){
            toastr.error('Data failed to approve');
            Swal.close();
          }
        })
      });
    });

    $('.decline-action').click(function(){
      let id = $(this).data('id');
      let periode = $(this).data('periode');
      let user = $(this).data('user');
      let verified = $(this).data('verified');
      loading();
      $.ajax({
        url: apiUrl + '/penggajian',
        type: 'post',
        data: {
          id: id,
          periode_penggajian_id: periode,
          user_id: user,
          status: 2,
          verified_by: verified,
        },
        success: function(response){
          Swal.fire({
            icon: 'success',
            title: 'Success',
            text: "Data has been declined",
            timer: 1500
          });
          location.reload();
        },
        error: function(error){
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: "Data failed to decline",
            timer: 1500
          });
        }
      });
    });

    $('#btn-review').click(function(){
      let periode_id = $(this).data('periode_id');
      loading();
      $.ajax({
        url: apiUrl + '/periode-penggajian/' + periode_id,
        type: 'get',
        success: function(response){
          $.ajax({
            url: apiUrl + '/periode-penggajian',
            type: 'post',
            data: {
              id : response.data.id,
              status: 3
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

    $('#updateStatus').click(function(){
      let periode_id = $(this).data('periode_id');
      loading();
      $.ajax({
        url: apiUrl + '/periode-penggajian/' + periode_id,
        type: 'get',
        success: function(response){
          $.ajax({
            url: apiUrl + '/penggajian?filters[status]=1&filters[periode_penggajian_id]=' + response.data.id + '&get_all=true',
            async: false,
            type: 'get',
            success: function(res){
              res.data.forEach(function(item){
                $.ajax({
                  url: apiUrl + '/penggajian',
                  type: 'post',
                  async: false,
                  data: {
                    periode_penggajian_id : item.periode_penggajian_id,
                    id                    : item.id,
                    user_id               : item.user_id,
                    status                : 3
                  },
                  success: function(response){

                  },
                  error: function(error){
                    toastr.error('Data failed to process');
                    Swal.close();
                  }
                });
              });
            }
          });
          $.ajax({
            url: apiUrl + '/periode-penggajian',
            type: 'post',
            data: {
              id : response.data.id,
              status: 4
            },
            success: function(response){
              Swal.fire({
                icon: 'success',
                title: 'Success',
                text: "Payroll Periode successfully exported!",
                timer: 1500
              });
            },
            error: function(error){
              Swal.fire({
                icon: 'error',
                title: 'Error',
                text: "Payroll Periode failed to export",
                timer: 1500
              });
            }
          });
        }
      });
    });

    $('#btn-finish').click(function(){
      Swal.fire({
        position: "center",
        icon: "success",
        title: "Payroll Periode successfully processed",
        text: "Please wait finance processing tax",
        showConfirmButton: false,
        timer: 1500
      });
      setTimeout(function() {
        location.href = baseUrl + '/';
      }, 1500);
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
      <div class="mb-2 text-end">
        @permission('penggajian-verified')
          <button class="btn btn-sm btn-success btn-approve" data-periode_id="{{ request('periode_penggajian_id') }}">{{ lang('Approve') }}</button>
        @endpermission
      </div>
      <div class="table-responsive mb-2 sticky-cols-container">
        <table id="table-payroll-validate" class="table table-sm table-striped table-hover sticky-cols-table">
          <thead class="table-dark">
            <tr>
              <th class="sticky"><input type="checkbox" id="checkAllValidation"></th>
              <th class="sticky-1">{{ lang('Employee') }}</th>
              <th>{{ lang('Status') }}</th>
              @if (isset($validations->data[0]->gaji))
                  @foreach ($validations->data[0]->gaji as $gaji)
                      <th>{{ $gaji->keterangan }}</th>
                  @endforeach
              @endif
              <th>{{ lang('Total') }}</th>
              <th>{{ lang('Action') }}</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($validations->data as $item)
            <tr>
              <td class="sticky" style="background: white;"><input class="{{$item->verified_by != null || $item->status == 2 ? 'disabled' : 'checkEachValidation' }}" type="checkbox" name="id" data-user_id="{{ $item->user_id }}" value="{{ $item->id }}" {{ $item->verified_by != null ? 'disabled' : '' }}></td>
              <td class="sticky-1 align-middle" style="background: white;">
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
              <td>{!! $item->status_display !!}</td>
              @php
                  $total = 0;
              @endphp
              @foreach ($item->gaji as $gaji)
                  <td>{{ number_format($gaji->nominal, 0, ',','.') }}</td>
                  @php
                      $total += $gaji->nominal;
                  @endphp
              @endforeach
              <td>{{ number_format($total, 0, ',','.') }}</td>
              <td>
                <button class="btn {{ $item->status == 1 || $item->status == 2 ? 'disabled' : '' }} decline-action" data-bs-toggle="tooltip" title="{{ lang('Decline') }}" data-id="{{ $item->id }}" data-verified="{{ session('user')->username }}" data-periode="{{ request('periode_penggajian_id') }}" data-user="{{ $item->user_id }}"><i class="text-danger fa-solid fa-x"></i></button>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="text-center">
        @include('_partials.pagination', ['paginator' => $validations])
        <button class="btn btn-sm btn-primary" id="btn-review" data-periode_id="{{ request('periode_penggajian_id') }}" type="button">{{ lang('Next') }}</button>
      </div>
      @endif
    </div>

    <!-- review -->
    <div id="payroll-review" class="content">
      <div class="text-end mb-3">
        <a class="btn btn-sm btn-success" id="updateStatus" type="button" data-periode_id="{{ request('periode_penggajian_id') }}" href="{{ route('payroll.export-excel') }}?periode_penggajian_id={{ request('periode_penggajian_id') }}">{{ lang('Download Excel') }}</a>
      </div>
      @if (request('periode_penggajian_id'))
        <div class="table-responsive mb-2 sticky-cols-container">
          <table id="table-payroll" class="table table-sm table-striped table-hover sticky-cols-container">
            <thead class="table-dark">
              <tr>
                <th class="sticky">{{ lang('Employee') }}</th>
                @if (isset($previews->data[0]->gaji))
                    @foreach ($previews->data[0]->gaji as $gaji)
                        <th>{{ $gaji->keterangan }}</th>
                    @endforeach
                @endif
                <th>{{ lang('Total') }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($previews->data as $item)
              <tr>
                <td class="sticky align-middle" style="background: white;">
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
              @empty
              <tr>
                <td colspan="10" class="text-center">{{ lang('There is no data approved in validation') }}</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="text-center">
          @include('_partials.pagination', ['paginator' => $previews])
          <button class="btn btn-sm btn-success" id="btn-finish" type="button">{{ lang('Finish') }}</button>
        </div>
      @endif
    </div>

    <!-- tax configuration -->
    {{-- <div id="tax-configuration" class="content">
      @if (request('periode_penggajian_id'))
        <div class="table-responsive mb-2 sticky-cols-container">
          <table id="table-payroll" class="table table-sm table-striped table-hover sticky-cols-container">
            <thead class="table-dark">
              <tr>
                <th class="sticky">No</th>
                <th class="sticky-1">Employee</th>
                @if (isset($taxes->data[0]->gaji))
                    @foreach ($taxes->data[0]->gaji as $gaji)
                        <th>{{ $gaji->keterangan }}</th>
                    @endforeach
                @endif
                <th>{{ lang('Total') }}</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($taxes->data as $tax)
              <tr>
                <td class="sticky">{{ no($taxes,$loop) }}</td>
                <td class="sticky-1 align-middle" style="background: white;">
                    <div class="d-inline-flex align-items-center">
                        <div>
                            <span class="mb-0">
                                {{ $tax->nama }}
                            </span>
                            <div class="name mb-0 text-muted" style="font-size: 12px">{{ $tax->jabatan }}</div>
                            <span class="badge bg-label-info">{{ $tax->golongan }}</span>
                        </div>
                    </div>
                </td>
                @php
                    $total = 0;
                @endphp
                @foreach ($tax->gaji as $component)
                    <td>
                      <input class="edit text-end {{ $component->tipe_gaji_id == 1 ? 'pendapatan-'.$component->penggajian_id : 'potongan-'.$component->penggajian_id }}" type="text" data-id="{{ $component->id }}" data-penggajian_id="{{ $component->penggajian_id }}" data-nama="{{ $component->nama }}" data-tipe_gaji_id="{{ $component->tipe_gaji_id }}" data-persentase_gaji="{{ $component->persentase_gaji }}" value="{{ number_format($component->nominal, 0, ',', '') }}">
                    </td>
                    @php
                        if ($component->tipe_gaji_id == 1) {
                            $total += $component->nominal;
                        } else {
                            $total -= $component->nominal;
                        }
                    @endphp
                @endforeach
                <td><span id="total-{{ $component->penggajian_id }}">{{ number_format($total, 0, ',','.') }}</span></td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="text-center">
          <button class="btn btn-sm btn-primary btn-prev" data-id="4" type="button">{{ lang('Back') }}</button>
          @if (session('user')->mapping_employee_user->employee->position_history->position->code == 'KTU.WR.PKPU')
          <button class="btn btn-sm btn-primary" id="btn-slip" data-verified_by="{{ session('user')->mapping_employee_user->employee->position_history->position->code }}" data-periode_id="{{ request('periode_penggajian_id') }}" type="button">{{ lang('Next') }}</button>
          @else
          <button class="btn btn-sm btn-success" id="btn-done" data-verified_by="{{ session('user')->mapping_employee_user->employee->position_history->position->code }}" data-periode_id="{{ request('periode_penggajian_id') }}">{{ lang('Finish') }}</button>
          @endif
        </div>
      @endif
    </div> --}}

    <!-- slip -->
    {{-- <div id="slip-payroll" class="content">
      @if (request('periode_penggajian_id'))
        <div class="table-responsive">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th style="width:30%">{{ lang('Employee') }}</th>
                <th>{{ lang('Slip').' PDF' }}</th>
                <th>{{ lang('Status') }}</th>
                <th>{{ lang('Verified').' '.lang('By') }}</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($reports->data as $report)
              <tr>
                <td class="p-1">
                  <div class="d-inline-flex align-items-center">
                    <div>
                        <span class="mb-0">
                            {{ $report->nama }}
                        </span>
                        <div class="name mb-0 text-muted" style="font-size: 12px">{{ $report->jabatan }}</div>
                        <span class="badge bg-label-info">{{ $report->golongan }}</span>
                    </div>
                  </div>
                </td>
                <td>
                  @if ($report->url_pdf_signed != null)
                    <a href="{{ minio_url($report->url_pdf_signed) }}" data-fancybox class="btn btn-sm btn-primary">{{ lang('View') }}</a>
                  @else
                    <span class="badge bg-label-secondary">{{ lang('Not Available') }}</span>
                  @endif
                </td>
                <td>{!! $report->status_display !!}</td>
                <td>{{ $report?->verify_by?->name ?? '-' }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="text-center">
          <button class="btn btn-sm btn-primary btn-prev" data-id="4" type="button">{{ lang('Back') }}</button>
          <button class="btn btn-sm btn-success" id="send-slip" data-periode_id="{{ request('periode_penggajian_id') }}" data-url="{{ api_url('periode-penggajian') }}" type="button">{{ lang('Finish') }}</button>
        </div>
      @endif
    </div> --}}
</div>
<!--/ Checkout Wizard -->

{{-- Import --}}
{{-- <div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form id="importTaxForm">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">{{ lang('Import').' '.lang('Tax') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="periode_id" name="id">
          <div class="col mb-3">
            <label class="form-label">{{ lang('File') }}</label>
            <input type="file" name="file" id="fileTax" class="form-control">
            <div class="invalid-feedback"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">{{ lang('Import') }}</button>
        </div>
      </form>
    </div>
  </div>
</div> --}}

{{-- Passphase --}}
<div class="modal fade" id="passphraseModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <form id="passphraseForm">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">{{ lang('Signed').' '.lang('Slip') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="periode_id" name="id">
          <div class="col mb-3">
            <label class="form-label">{{ lang('Passphrase') }}</label>
            <input type="password" name="passphrase" id="passphraseApproval" class="form-control" placeholder="Enter passphrase">
            <div class="invalid-feedback"></div>
          </div>
          <div class="col mb-3">
            <label class="form-label">{{ lang('Notes') }}</label>
            <textarea class="form-control" name="notes" id="notesApproval"></textarea>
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

