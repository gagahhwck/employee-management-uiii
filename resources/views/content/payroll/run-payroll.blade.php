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
            status: item.status_display,
            penggajian: item.penggajian
        }
      })
    }));

    $('#selectPeriode').change(function(){
      let selectedOption = $(this).select2('data')[0];
      if($(this).val()){
        $('#btn-next').removeClass('disabled');
        $('#info_periode').removeClass('d-none');
        $('.status_display').html(selectedOption.status);
        $('.total_employees').html(selectedOption.penggajian.length);
      }else{
        $('#btn-next').addClass('disabled');
        $('#info_periode').addClass('d-none');
        $('.status_display').html('');
        $('.total_employees').html('');
      }
    });

    $('#btn-next').click(function(){
      let periode_id = $('#selectPeriode').val();
      let signed_by = $(this).data('signed');
      loading();
      $.ajax({
        url: apiUrl + '/periode-penggajian/' + periode_id,
        type: 'get',
        success: function(response){
          if (response.data.status == 5 && signed_by == 'KTU.WR.PKPU') {
            location.href = baseUrl + '/jalankan-penggajian?form-id=5&periode_penggajian_id=' + response.data.id;
          } else if (response.data.status == 5 || response.data.status == 6 ){
            Swal.fire({
              icon: 'error',
              title: 'Payroll cannot be processed',
              text: "The selected payroll is currently being signed or finished",
              timer: 1500
            });
            $('#selectPeriode').html('');
          } else {
            $.ajax({
              url: apiUrl + '/periode-penggajian',
              type: 'post',
              data: {
                id : response.data.id,
                status: 1
              },
              success: function(response){
                Swal.fire({
                  icon: 'success',
                  title: 'Success',
                  text: "Payroll Periode has been successfully set",
                  timer: 1500
                });
                location.href = baseUrl + '/jalankan-penggajian?form-id=2&periode_penggajian_id=' + response.data.id;
              }
            });
          }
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
              status: 2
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
          },
          success: function(response){
            toastr.success('Data Approved');
            Swal.close();
          },
          error: function(error){
            toastr.error('Data failed to approve');
            Swal.close();
          }
        })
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
            url: apiUrl + '/periode-penggajian',
            type: 'post',
            data: {
              id : response.data.id,
              status: 3
            },
            success: function(response){
              $('#btn-tax').removeClass('disabled');
              Swal.fire({
                icon: 'success',
                title: 'Success',
                text: "Payroll Periode successfully exported!",
                timer: 1500
              });
            }
          });
        }
      });
    });

    $('#btn-tax').click(function(){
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
              status: 4
            },
            success: function(response){
              Swal.fire({
                icon: 'success',
                title: 'Success',
                text: "Payroll Periode successfully reviewed!",
                timer: 1500
              });
              location.href = baseUrl + '/jalankan-penggajian?form-id=4&periode_penggajian_id=' + response.data.id;
            }
          });
        }
      });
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

    // $('#btn-import').click(function(){
    //   $('#periode_id').val($(this).data('periode_id'));
    //   $('#importModal').modal('show');
    // });

    // $('#importTaxForm').submit(function(e){
    //   e.preventDefault();

    // });

    $('#btn-slip').click(function(){
      let periode_id = $(this).data('periode_id');
      let verified_by = $(this).data('verified_by');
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
              status: 5
            },
            success: function(response){
              if (verified_by == 'KTU.WR.PKPU') {
                Swal.fire({
                  icon: 'success',
                  title: 'success',
                  text: "Payroll Periode successfully Taxed!",
                  timer: 1500
                });
                location.href = baseUrl + '/jalankan-penggajian?form-id=5&periode_penggajian_id=' + response.data.id;
              } else {
                Swal.fire({
                  icon: 'success',
                  title: 'process payroll success',
                  text: "Payroll Periode successfully Taxed,redirected to first stage",
                  timer: 1500
                });
                location.href = baseUrl + '/jalankan-penggajian';
              }
            }
          });
        }
      });
    });

    $('#btn-done').click(function(){
      let periode_id = $(this).data('periode_id');
      let verified_by = $(this).data('verified_by');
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
              status: 5
            },
            success: function(response){
              Swal.fire({
                icon: 'success',
                title: 'process payroll success',
                text: "Payroll Periode successfully Taxed,redirected to first stage",
                timer: 1500
              });
              location.href = baseUrl + '/jalankan-penggajian';
            }
          });
        }
      });
    });

    $('#send-slip').click(function(){
      let periode_id = $(this).data('periode_id');
      let periode = '';
      Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes"
      }).then((result) => {
        if (result.isConfirmed) {
          $.when(
            $.getJSON(apiUrl + '/periode-penggajian/' + periode_id)
            ).done(function(response){
              periode = response.data.periode;
            });
            const form = $(this);
            Swal.fire({
              icon: 'warning',
              title: 'Please enter passphrase KTU.WR.PKPU',
              html: `
                  <div class="mb-3">
                      <label for="passphrase">Passphrase</label>
                      <div class="input-group">
                          <input type="password" autocomplete="off" class="form-control" id="passphrase" placeholder="Enter Passphrase">
                              <a href="#" class="input-group-text" id="btn-passphrase-eye"><i class="fas fa-eye"></i></a>
                      </div>
                  </div>
                  <div class="mb-3">
                      <label for="notes">Notes</label>
                      <textarea class="form-control" id="notes" placeholder="Enter Notes"></textarea>
                  </div>
              `,
              showCancelButton: true,
              confirmButtonText: 'Submit',
              showLoaderOnConfirm: true,
              preConfirm: () => {
                  const formData = new FormData();
                  formData.append('id', periode_id);
                  formData.append('periode', periode);
                  formData.append('passphrase', $("#passphrase").val());
                  formData.append('notes', $("#notes").val() ?? "Dokumen telah disetujui dan ditandatanngani oleh KTU.WR.PKPU");
                  formData.append('status', 6);

                  return fetch($(form).data('url'), {
                          method: 'POST',
                          headers: {
                              Authorization: 'Bearer ' + authorization
                          },
                          body: formData
                      })
                      .then(response => response.json())
                      .then(response => {
                          if (!response.success) {
                              throw new Error(response.message);
                          }
                          return response;
                      })
                      .catch(error => {
                          Swal.showValidationMessage(
                              `${error.message}`
                          );
                      });
              },
              allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: result.value.success ? 'success' : 'error',
                        title: result.value.success ? 'Success' : 'Failed',
                        text: result.value.message
                    });
                    location.href = baseUrl + '/jalankan-penggajian';
                }
            });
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
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.payroll.step', ['id' => 'tax-configuration', 'no' => '4', 'icon' => '<i class="fa-solid fa-4"></i>','title' => 'Tax'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.payroll.step', ['id' => 'slip-payroll', 'no' => '5', 'icon' => '<i class="fa-solid fa-5"></i>','title' => 'Slip Payroll'])
  </div>

  <div id="wizard-checkout-form" class="bs-stepper-content border-top">
    <!-- period -->
    <div id="payroll-periode" class="content">
      <div id="info_periode" class="d-none d-flex">
        <div class="mb-3 me-3">
          <label class="form-label">{{ lang('Status') }}</label>
          <div class="status_display"></div>
        </div>
        <div class="mb-3">
          <label class="form-label">{{ lang('Total').' '.lang('Employees') }}</label>
          <div class="total_employees"></div>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Payroll').' '.lang('Periode') }}</label>
        <select class="form-select" id="selectPeriode"></select>
      </div>
      <div class="text-center">
        <button class="btn btn-sm btn-primary disabled" id="btn-next" data-signed="{{ session('user')->mapping_employee_user->employee->position_history->position->code }}" type="button">{{ lang('Next') }}</button>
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
              @if (isset($validations->data[0]->gaji))
                  @foreach ($validations->data[0]->gaji as $gaji)
                      <th>{{ $gaji->keterangan }}</th>
                  @endforeach
              @endif
              <th>{{ lang('Total') }}</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($validations->data as $item)
            <tr>
              <td class="sticky" style="background: white;"><input class="{{$item->verified_by != null ? 'disabled' : 'checkEachValidation' }}" type="checkbox" name="id" data-user_id="{{ $item->user_id }}" value="{{ $item->id }}" {{ $item->verified_by != null ? 'disabled' : '' }}></td>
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
          <button class="btn btn-sm btn-primary btn-prev" data-id="2" type="button">{{ lang('Back') }}</button>
          <button class="btn btn-sm btn-primary disabled" id="btn-tax" data-periode_id="{{ request('periode_penggajian_id') }}" type="button">{{ lang('Next') }}</button>
        </div>
      @endif
    </div>

    <!-- tax configuration -->
    <div id="tax-configuration" class="content">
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
    </div>

    <!-- slip -->
    <div id="slip-payroll" class="content">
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
          {{-- @include('_partials.pagination', ['paginator' => $previews]) --}}
          <button class="btn btn-sm btn-primary btn-prev" data-id="4" type="button">{{ lang('Back') }}</button>
          <button class="btn btn-sm btn-success" id="send-slip" data-periode_id="{{ request('periode_penggajian_id') }}" data-url="{{ api_url('periode-penggajian') }}" type="button">{{ lang('Finish') }}</button>
        </div>
      @endif
    </div>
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

