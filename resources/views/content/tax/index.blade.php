@extends('layouts/layoutMaster')

@section('title', lang('Tax Configuration'))

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.css')}}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.js')}}"></script>
<script src="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
@endsection

@section('page-style')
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
</style>
@endsection

@section('page-script')
<script src="{{asset('assets/js/form-wizard-icons.js')}}"></script>
<script>
  $('#document').ready(function(){
    $('#selectPeriode').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/periode-penggajian',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.periode + (item.keterangan ? ' - ' + item.keterangan : `{{ lang('No Description') }}`),
            status: item.status,
            date: item.jadwal_pembayaran,
            status_display: item.status_display
        }
      })
    }));

    $('#selectPeriode').change(function(){
      loading();
      let selectedOption = $(this).select2('data')[0];
      if($(this).val()){
        if (selectedOption.status == 4) {
          Swal.close();
          Swal.fire({
            icon: 'warning',
            title: 'This payroll period proccessing tax',
            text: "redirect to validation page",
            timer: 1500
          });
          location.href = baseUrl + '/pengaturan-pajak?form-id=2&periode=' + selectedOption.date;
        } else if (selectedOption.status == 5) {
          Swal.close();
          Swal.fire({
            icon: 'warning',
            title: 'This payroll period proccessing signed',
            text: "redirect to validation page",
            timer: 1500
          });
          location.href = baseUrl + '/pengaturan-pajak?form-id=3&periode=' + selectedOption.date;
        } else if (selectedOption.status == 6) {
          Swal.close();
          Swal.fire({
            icon: 'warning',
            title: 'This payroll period has been finished',
            text: "redirect to homepage",
            timer: 1500
          });
        } else {
          $('#info_periode').removeClass('d-none');
          $('.status_display').html(selectedOption.status_display);
          $.ajax({
            url: apiUrl + '/periode-penggajian',
            type: 'post',
            data: {
              id: selectedOption.id,
              status: 4
            },
            success: function(response){
              let periode = response.data.jadwal_pembayaran;
              let penggajian = response.data.penggajian;
              penggajian.forEach(function(item){
                $.ajax({
                  url: apiUrl + '/penggajian',
                  type: 'POST',
                  async: false,
                  data: {
                    periode_penggajian_id : item.periode_penggajian_id,
                    id                    : item.id,
                    user_id               : item.user_id,
                    status                : 3
                  },
                  success: function(response){
                    Swal.close();
                    toastr.success('Data has been updated');
                    location.href = baseUrl + '/pengaturan-pajak?form-id=2&periode=' + periode;
                  },
                  error: function(error){
                    Swal.close();
                    toastr.error('Data failed to update');
                  }
                });
              });
            },
            error: function(error){
              Swal.close();
              toastr.error('Periode failed to select');
            }
          });
        }
      }else{
        $('#btn-next').addClass('disabled');
        $('#info_periode').addClass('d-none');
        $('.status_display').html('');
      }
    });

    $('.edit').toArray().forEach(function (field) {
        new Cleave(field, {numeral: true, numeralDecimalMark: ',', delimiter: '.'});
    });

    $('.edit').change(function(e){
      e.preventDefault();
      const id = $(this).data('id');
      const penggajianId = $(this).data('penggajian_id');
      const nominal = $(this).val();
      const nama = $(this).data('nama');
      const tipeGajiId = $(this).data('tipe_gaji_id');
      const persentaseGaji = $(this).data('persentase_gaji');
      $.ajax({
        url: apiUrl + '/gaji',
        type: 'POST',
        data: {
          id: id,
          penggajian_id: penggajianId,
          nominal: nominal,
          nama: nama,
          tipe_gaji_id: tipeGajiId,
          persentase_gaji: persentaseGaji ? persentaseGaji : 0
        },
        success: function(response){
          toastr.success('Data has been updated');
          let total = 0;
          $.each($('.pendapatan-'+penggajianId), function(index, field){
            total += parseInt($(field).val().replace(/\D/g, ''));
          });
          $.each($('.potongan-'+penggajianId), function(index, field){
            total -= parseInt($(field).val().replace(/\D/g, ''));
          });
          $('#total-'+penggajianId).text(new Intl.NumberFormat("id-ID", {style: "currency", currency: "IDR"}).format(total).replace(/(\.|,)00$/g, ''));
        },
        error: function(error){
          toastr.error('Data failed to update');
        }
      });
    });

    $('#btn-next-2').click(function(){
      let periode = $(this).data('periode');
      let from_verified = $(this).data('from_verified');
      loading();
      $.ajax({
        url: apiUrl + '/periode-penggajian?include=penggajian&filters[jadwal_pembayaran]=' + periode,
        type: 'GET',
        success: function(response){
          $.ajax({
            url: apiUrl + '/periode-penggajian',
            type: 'post',
            async: false,
            data: {
              id: response.data[0].id,
              status: 5
            },
          });
          employees = response.data[0].penggajian;
          employees = employees.filter(employee => employee.status == 3);
          employees.forEach(function(item){
          $.ajax({
            url: apiUrl + '/penggajian',
            type: 'POST',
            async: false,
            data: {
              periode_penggajian_id : item.periode_penggajian_id,
              id                    : item.id,
              user_id               : item.user_id,
              status                : 4,
              from_verified_by      : from_verified
            },
            success: function(response){
              toastr.success('Data Finish Taxing');
              Swal.close();
            },
            error: function(error){
              toastr.error('Data failed to taxing');
              Swal.close();
            }
          });
        });
        location.href = baseUrl + '/pengaturan-pajak?form-id=3&periode=' + periode;
        }
      });
    });

    $('#btn-previous-2').click(function(){
      location.href = baseUrl + '/pengaturan-pajak?form-id=2&periode=' + $(this).data('periode');
    });

    $('#send-slip').click(function(){
      let periode = $(this).data('periode');
      $.ajax({
        url: apiUrl + '/periode-penggajian?filters[jadwal_pembayaran]=' + periode,
        type: 'get',
        success: function(response){
          console.log(response);
        },
        error: function(error){
          toastr.error('Data failed to approve');
        }
      });

    });

    // $('#blast-slip').click(function(){
    //   const periodeId = $(this).data('periode_id');
    //   const userId = [];
    //   const ids = [];
    //   if ($('.checkEachValidation:checked').length > 0) {
    //     $('.checkEachValidation:checked').each(function(){
    //       ids.push($(this).val());
    //       userId.push($(this).data('user_id'));
    //     });
    //   } else {
    //     toastr.error('Please select at least one data');
    //     return;
    //   }
    //   loading();
    //   ids.forEach(function(item){
    //     console.log(item);
    //     // $.ajax({
    //     //   url: apiUrl + '/penggajian-verified',
    //     //   type: 'POST',
    //     //   data: {
    //     //     periode_penggajian_id : periodeId,
    //     //     id                    : item,
    //     //     status                : 1
    //     //   },
    //     //   success: function(response){
    //     //     toastr.success('Data Approved');
    //     //     Swal.close();
    //     //     location.reload();
    //     //   },
    //     //   error: function(error){
    //     //     toastr.error('Data failed to approve');
    //     //     Swal.close();
    //     //   }
    //     // })
    //   });
    // });

    $('#blast-slip').click(function(){
      let periode = $(this).data('periode');
      let url = $(this).data('url');
      $.ajax({
        url: apiUrl + '/periode-penggajian',
        type: 'post',
        data: {
          id: periode,
          status: 6
        },
      });
    });

    $('#checkAllValidation').click(function(){
      if($(this).is(':checked')){
        $('.checkEachValidation').prop('checked', true);
      }else{
        $('.checkEachValidation').prop('checked', false);
      }
    });

    $('#btn-finish').click(function(){
      Swal.fire({
        title: "Are you sure?",
        text: "You Will redirect to homepage",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Oke"
      }).then((result) => {
        if (result.isConfirmed) {
          Swal.fire({
            title: "Payslip finish",
            icon: "success"
          });
          setTimeout(function() {
            location.href = baseUrl + '/pengaturan-pajak';
          }, 2000);
        }
      });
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
      <a href="javascript:void(0);">{{ lang('Employment Tax') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Configure Tax') }}</li>
  </ol>
</nav>
<div class="col-12">
  <div class="bs-stepper wizard-icons wizard-icons-example mt-2">

    <div class="bs-stepper-header">
      <div class="step" data-target="#account-details">
        <button type="button" class="step-trigger disabled" data-id="1">
          <span class="bs-stepper-icon">
            <svg viewBox="0 0 54 54">
              <use xlink:href='{{asset('assets/svg/icons/form-wizard-account.svg#wizardAccount')}}'></use>
            </svg>
          </span>
          <span class="bs-stepper-label">{{ lang('Periode').' '.lang('Payroll') }}</span>
        </button>
      </div>
      <div class="line">
        <i class="bx bx-chevron-right"></i>
      </div>
      <div class="step" data-target="#address">
        <button type="button" class="step-trigger disabled" data-id="2">
          <span class="bs-stepper-icon">
            <svg viewBox="0 0 54 54">
              <use xlink:href='{{asset('assets/svg/icons/form-wizard-address.svg#wizardAddress')}}'></use>
            </svg>
          </span>
          <span class="bs-stepper-label">{{ lang('Employment').' '.lang('Tax') }}</span>
        </button>
      </div>
      <div class="line">
        <i class="bx bx-chevron-right"></i>
      </div>
      <div class="step" data-target="#review-submit">
        <button type="button" class="step-trigger disabled" data-id="3">
          <span class="bs-stepper-icon">
            <svg viewBox="0 0 54 54">
              <use xlink:href='{{asset('assets/svg/icons/form-wizard-submit.svg#wizardSubmit')}}'></use>
            </svg>
          </span>
          <span class="bs-stepper-label">{{ lang('Review').' & '.lang('Payslip') }}</span>
        </button>
      </div>
    </div>
    <div class="bs-stepper-content">
      <form onSubmit="return false">
        <!-- Periode Select -->
        <div id="account-details" class="content">
          <div class="content-header mb-3">
            <small>Data periode ini hanya akan tampil apabila status periode penggajian sudah berstatus "Preview Payroll"</small>
          </div>
          <div class="row g-3">
            <div class="col-sm-6">
              <label class="form-label">{{ lang('Payroll').' '.lang('Periode') }}</label>
              <select class="form-select" id="selectPeriode"></select>
            </div>
            <div class="col-sm-6 d-none" id="info_periode">
              <label class="form-label" for="email">{{ lang('Status').' '.lang('Periode') }}</label>
              <div class="status_display"></div>
            </div>
            <div class="col-12 d-flex justify-content-between">
              <a class="btn btn-sm btn-label-secondary" href="{{ route('home') }}">
                <span class="d-sm-inline-block d-none">{{ lang('Back') }}</span>
              </a>
              {{-- <button class="btn btn-sm btn-primary disabled">
                <span class="d-sm-inline-block d-none me-sm-1">{{ lang('Next') }}</span>
                <i class="bx bx-chevron-right bx-sm me-sm-n2"></i>
              </button> --}}
            </div>
          </div>
        </div>
        <!-- Employment Tax -->
        <div id="address" class="content">
          @if (request('periode'))
          <div class="content-header mb-3">
            <h6 class="mb-0">{{ lang('Employment').' '.lang('Tax') }}</h6>
            <small>table digunakan untuk perpajakan pegawai sebelum pengiriman slip gaji, dan yang tampil disini berdasarkan pegawai yang telah melalui tahap approval validasi</small>
          </div>
          <div class="table-responsive sticky-cols-container mb-3">
            <table class="table table-bordered table-striped sticky-cols-table">
              <thead class="table-dark">
                <tr>
                  <th class="sticky">{{ lang('Employee') }}</th>
                  @if (isset($response->data[0]->gaji))
                    @foreach ($response->data[0]->gaji as $gaji)
                        <th>{{ $gaji->keterangan }}</th>
                    @endforeach
                  @endif
                  <th>{{ lang('Total') }}</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($response->data as $tax)
                <tr>
                  <td class="sticky" style="background: white;">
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
                        <input class="edit text-end {{ $component->tipe_gaji_id == 1 ? 'pendapatan-'.$component->penggajian_id : 'potongan-'.$component->penggajian_id }}" type="text" data-id="{{ $component->id }}" data-penggajian_id="{{ $component->penggajian_id }}" data-nama="{{ $component->nama }}" data-tipe_gaji_id="{{ $component->tipe_gaji_id }}" data-persentase_gaji="{{ $component->persentase_gaji }}" value="{{ number_format($component->nominal, 0, ',', '') }}" style="{{ $component->tipe_gaji_id == 1 ? 'background:#cfcfcf;' : 'width:100px;' }}" {{ $component->tipe_gaji_id == 1 ? 'readonly' : ''}}>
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
          <div class="col-12 d-flex justify-content-between">
            <button class="btn btn-sm btn-label-secondary" disabled>
              <i class="bx bx-chevron-left bx-sm ms-sm-n2"></i>
              <span class="d-sm-inline-block d-none">{{ lang('Previous') }}</span>
            </button>
            <button class="btn btn-sm btn-primary" id="btn-next-2" data-periode="{{ request('periode') }}" data-from_verified="{{ session('user')->username }}">
              <span class="d-sm-inline-block d-none me-sm-1">{{ lang('Next') }}</span>
              <i class="bx bx-chevron-right bx-sm me-sm-n2"></i>
            </button>
          </div>
          @else
          <div class="alert alert-warning text-center">
            {{ lang('Please select').' '.lang('Periode').' '.lang('Payroll') }}
          </div>
          @endif
        </div>
        <!-- Review -->
        <div id="review-submit" class="content">
          @if (request('periode'))
          <div class="content-header d-flex justify-content-between align-items-baseline mb-3">
            <div>
              <h6 class="mb-0">{{ lang('Review').' & '.lang('Payslip') }}</h6>
            </div>
            <div>
              <button class="btn btn-sm btn-success" id="blast-slip" data-periode="{{ request('periode') }}" data-url="{{ api_url('periode-penggajian') }}" type="button">{{ lang('Blast').' '.lang('Payslip') }}</button>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th style="width:5%"><input type="checkbox" id="checkAllValidation"></th>
                  <th style="width:30%">{{ lang('Employee') }}</th>
                  <th>{{ lang('Slip').' PDF' }}</th>
                  <th>{{ lang('Status') }}</th>
                  <th>{{ lang('Taxed').' '.lang('By') }}</th>
                  <th>{{ lang('Action') }}</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($reports->data as $report)
                <tr>
                  <td><input class="{{$report->status == 4 ? 'checkEachValidation' : 'disabled' }}" type="checkbox" name="id" data-user_id="{{ $report->user_id }}" value="{{ $report->id }}"></td>
                  <td>
                    <div class="d-inline-flex align-items-center">
                      <div>
                          <span class="mb-0">
                            {{ $report->nama }}
                          </span>
                          <div class="name mb-0 text-muted" style="font-size: 12px">{{ $report->jabatan }}</div>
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
                  <td>{{ $report?->from_verify_by?->name ?? '-' }}</td>
                  <td>

                    {{-- <form id="sendEach" action="{{ api_url('/payslip/'.$report->id) }}" method="post">
                      @csrf
                      <input type="hidden" id="periode_id" value="{{ $report->periode_penggajian_id }}">
                      <input type="hidden" id="user_id" value="{{ $report->user_id }}">
                      <button class="btn" type="submit">
                        <i class="text-primary fa-solid fa-file-invoice-dollar"></i>
                      </button>
                    </form> --}}
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="6" class="text-center">{{ lang('No Data') }}</td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <div class="col-12 d-flex justify-content-between">
            <button class="btn btn-sm btn-label-secondary" disabled>
              <i class="bx bx-chevron-left bx-sm ms-sm-n2"></i>
              <span class="d-sm-inline-block d-none">{{ lang('Previous') }}</span>
            </button>
            <button class="btn btn-sm btn-success" id="btn-finish">{{ lang('Finish') }}</button>
          </div>
          @else
          <div class="alert alert-warning text-center">
            {{ lang('Please select').' '.lang('Periode').' '.lang('Payroll') }}
          </div>
          @endif
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

