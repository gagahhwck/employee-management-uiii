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
    $('#formDecline').submit(function(e){
        e.preventDefault();
        const form = $(this);
        const formData = new FormData();
        formData.append('reason', $('#reasonDecline').val());
        $('#DeclineModal').modal('hide');
        loading();
        $.ajax({
            url: apiUrl + '/reset-periode/' + $('#periode_penggajian_id').val(),
            type: 'post',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response){
              Swal.close();
              toastr.success('Data has been reset');
              location.reload();
            },
            error: function(error){
              Swal.close();
              toastr.error('Data failed to reset');
            }
        });
    });


    $('#selectPeriode').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/periode-penggajian?tax',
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
        if (selectedOption.status == 6) {
          Swal.close();
          Swal.fire({
            icon: 'warning',
            title: 'This payroll period proccessing signed',
            text: "redirect to validation page",
            timer: 1500
          });
          location.href = baseUrl + '/pengaturan-pajak?form-id=2&periode_penggajian_id=' + selectedOption.id;
        } else if (selectedOption.status == 7) {
          Swal.close();
          Swal.fire({
            icon: 'warning',
            title: 'This payroll period has been finished',
            text: "redirect to homepage",
          });
          $('#selectPeriode').html('');
          location.href = baseUrl + '/penggajian/report-penggajian';
        } else {
          Swal.close();
          $('#resetBtn').removeClass('disabled');
          $('#resetBtn').attr('data-periode_id', selectedOption.id);
          $('#info_periode').removeClass('d-none');
          $('.status_display').html(selectedOption.status_display);
          $('#btn-next').removeClass('disabled');
          $('#btn-next').attr('data-periode_id', selectedOption.id);
        }
      }else{
        $('#btn-next').addClass('disabled');
        $('#info_periode').addClass('d-none');
        $('.status_display').html('');
      }
    });

    $('#importTaxForm').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const formData = new FormData();
      formData.append('periode_penggajian_id', $('#periodePenggajianId').val());
      if ($("#fileImport")[0].files.length > 0) {
        formData.append('file_import', ($("#fileImport")[0].files[0]));
      }
      loading();
      $.ajax({
        url : apiUrl + '/import-gaji',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response){
          Swal.close();
          toastr.success('Tax has been imported');
          $('#importModal').modal('hide');
          $('#loadingModal').modal('show');
          progress(response.log_import_gaji.id);
        },
        error: function(error){
          Swal.close();
          toastr.error('Tax failed to import');
        }
      });
    });

    function progress(id) {
    $.ajax({
      url: apiUrl + '/log-import-gaji/'+ id,
      type: 'GET',
      success: function(response){
        $('#progress').css('width', ((response.data.jumlah / response.data.total) * 100) + '%');
        if (response.data.total != response.data.jumlah) {
          progress(id);
        } else {
          $('#loadingModal').modal('hide');
          Swal.fire({
            position: "center",
            icon: "success",
            title: "Tax has been imported",
            showConfirmButton: false,
            timer: 1500
          });
          location.href = baseUrl + '/pengaturan-pajak?form-id=2&periode_penggajian_id=' + $('#periodePenggajianId').val();
        }
      }
    });
  }

    $('#resetBtn').click(function(){
      $('#periode_penggajian_id').val($(this).data('periode_id'));
      $('#DeclineModal').modal('show');
    });

    $('#btn-next').click(function(){
      $('#importModal').modal('show');
      $('#periodePenggajianId').val($(this).data('periode_id'));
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
      let periodeId = $(this).data('periode_penggajian_id');
      loading();
      location.href = baseUrl + '/pengaturan-pajak?form-id=3&periode_penggajian_id=' + periodeId;
    });

    $('#btn-previous-2').click(function(){
      location.href = baseUrl + '/pengaturan-pajak?form-id=2&periode=' + $(this).data('periode');
    });

    $('#checkAllValidation').click(function(){
      if($(this).is(':checked')){
        $('.checkEachValidation').prop('checked', true);
      }else{
        $('.checkEachValidation').prop('checked', false);
      }
    });

    let passphrase = true;
    $(document).on("click", "#btn-passphrase-eye", function(event) {
        event.preventDefault();
        passphrase = !passphrase;
        if (passphrase) {
            $("#passphrase").attr('type', 'password');
            $("#btn-passphrase-eye").html('<i class="fas fa-eye"></i>');
        } else {
            $("#passphrase").attr('type', 'text');
            $("#btn-passphrase-eye").html('<i class="fas fa-eye-slash"></i>');
        }
    });

    $('#sign-slip').click(function(){
      let periode_penggajian_id = $(this).data('periode_penggajian_id');
      let finance_code = $(this).data('finance_code');
      if (finance_code == 'KTU.WR.PKPU') {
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
            $.getJSON(apiUrl + '/periode-penggajian/' + periode_penggajian_id)
            ).done(function(response){
              periode = response.data.periode;
            });
              const form = $(this);
              Swal.fire({
                icon: 'warning',
                title: 'Please enter passphrase',
                html: `
                    <div class="mb-3">
                        <label for="passphrase">Passphrase</label>
                        <div class="input-group">
                            <input type="password" autocomplete="off" class="form-control" id="passphrase" placeholder="Enter Passphrase">
                            <button class="input-group-text" id="btn-passphrase-eye" type="button"><i class="fas fa-eye"></i></button>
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
                    formData.append('id', periode_penggajian_id);
                    formData.append('periode', periode);
                    formData.append('passphrase', $("#passphrase").val());
                    formData.append('notes', $("#notes").val() ?? "Dokumen telah disetujui dan ditandatanngani oleh KTU.WR.PKPU");
                    formData.append('status', 6);
                    return fetch($(form).data('url'), {
                            method: 'POST',
                            headers: {
                                Authorization: 'Bearer ' + authorization,
                                'key': apiKey,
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
                    location.reload();
                }
              });
          }
        });
      } else {
        Swal.fire({
          position: "center",
          icon: "danger",
          title: "You are not authorized to send payment slip",
          showConfirmButton: false,
          timer: 1500
        });
      }
    });

    $('#send-slip').click(function(){
      let periode_penggajian_id = $(this).data('periode_penggajian_id');
      let finance_code = $(this).data('finance_code');
      if (finance_code == 'KTU.WR.PKPU') {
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
            $.getJSON(apiUrl + '/periode-penggajian/' + periode_penggajian_id)
            ).done(function(response){
              periode = response.data.periode;
            });
              const form = $(this);
              Swal.fire({
                icon: 'warning',
                title: 'Send All Payment Slip',
                text: 'Are you sure?',
                showCancelButton: true,
                confirmButtonText: 'Submit',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    const formData = new FormData();
                    formData.append('id', periode_penggajian_id);
                    formData.append('periode', periode);
                    formData.append('status', 8);
                    return fetch($(form).data('url'), {
                            method: 'POST',
                            headers: {
                                Authorization: 'Bearer ' + authorization,
                                'key': apiKey,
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
                    location.reload();
                }
              });
          }
        });
      } else {
        Swal.fire({
          position: "center",
          icon: "danger",
          title: "You are not authorized to send payment slip",
          showConfirmButton: false,
          timer: 1500
        });
      }
    });

    $('.signEach').click(function(){
      let form = $(this);
      if ($(this).data('position_code') == 'KTU.WR.PKPU') {
        Swal.fire({
          icon: 'warning',
          title: 'Please enter passphrase',
          html: `
              <div class="mb-3">
                  <label for="passphrase">Passphrase</label>
                  <div class="input-group">
                      <input type="password" autocomplete="off" class="form-control" id="passphrase" placeholder="Enter Passphrase">
                      <button class="input-group-text" id="btn-passphrase-eye" type="button"><i class="fas fa-eye"></i></button>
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
              formData.append('id', $(this).data('id'));
              formData.append('periode', $(this).data('periode_id'));
              formData.append('user_id', $(this).data('user_id'));
              formData.append('passphrase', $("#passphrase").val());
              formData.append('notes', $("#notes").val() ?? "Dokumen telah disetujui dan ditandatanngani oleh KTU.WR.PKPU");
              return fetch($(form).data('url'), {
                      method: 'POST',
                      headers: {
                          Authorization: 'Bearer ' + authorization,
                          'key': apiKey,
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
              location.href = baseUrl + '/pengaturan-pajak?form-id=3&periode_penggajian_id=' + $(this).data('periode_id');
          }
        });
      } else {
        Swal.fire({
          position: "center",
          icon: "danger",
          title: "You are not authorized to sign payment slip",
          showConfirmButton: false,
          timer: 1500
        });
      }
    });

    $('.sendEach').click(function(){
      let form = $(this);
      if ($(this).data('position_code') == 'KTU.WR.PKPU') {
        Swal.fire({
          icon: 'warning',
          title: 'Send payment slip',
          text: 'Are you sure?',
          showCancelButton: true,
          confirmButtonText: 'Submit',
          showLoaderOnConfirm: true,
          preConfirm: () => {
              return fetch($(form).data('url'), {
                      method: 'POST',
                      headers: {
                          Authorization: 'Bearer ' + authorization,
                          'key': apiKey,
                      },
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
              location.reload();
          }
        });
      } else {
        Swal.fire({
          position: "center",
          icon: "danger",
          title: "You are not authorized to send payment slip",
          showConfirmButton: false,
          timer: 1500
        });
      }
    });

    $('#btn-finish').click(function(){
      Swal.fire({
        title: "Are you sure?",
        text: "With this action, The process has been declared complete and cannot be changed any further",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Oke"
      }).then((result) => {
        if (result.isConfirmed) {
          loading();
          $.ajax({
            url: apiUrl + '/periode-penggajian',
            type: 'POST',
            data: {
              id: $(this).data('periode_penggajian_id'),
              status: 7
            },
            success: function(response){
              Swal.close();
              Swal.fire({
                title: "payment slip finish",
                icon: "success"
              });
              location.href = baseUrl + '/pengaturan-pajak';
            },
            error: function(error){
              Swal.close();
              Swal.fire({
                title: "payment slip failed to finish",
                text: 'Please try again, if still error please contact IT Support',
                icon: "error"
              });
            }
          });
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
          <span class="bs-stepper-label">{{ lang('Review').' & '.lang('payment slip') }}</span>
        </button>
      </div>
    </div>
    <div class="bs-stepper-content">
      <form onSubmit="return false">
        <!-- Periode Select -->
        <div id="account-details" class="content">
          <div class="content-header mb-3">
            <small>Data periode ini hanya akan tampil apabila status periode penggajian sudah berstatus "Processing Tax" - "Finish"</small>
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
              <div>
                <button class="btn btn-sm btn-danger disabled" id="resetBtn" type="button">
                  <span class="d-sm-inline-block d-none me-sm-1">{{ lang('Reset').' '.lang('Periode') }}</span>
                  <i class="bx bx-reset bx-sm me-sm-n2"></i>
                </button>
                <button class="btn btn-sm btn-primary disabled" id="btn-next" type="button">
                  <span class="d-sm-inline-block d-none me-sm-1">{{ lang('Next') }}</span>
                  <i class="bx bx-chevron-right bx-sm me-sm-n2"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
        <!-- Employment Tax -->
        <div id="address" class="content">
          @if (request('periode_penggajian_id'))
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
                    {!! Str::limit($tax->nama, 20, '...') . ' - <span class="badge bg-info">' . $tax->golongan .'</span>' !!}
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
            <button class="btn btn-sm btn-primary" id="btn-next-2" data-periode_penggajian_id="{{ request('periode_penggajian_id') }}">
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
          @if (request('periode_penggajian_id'))
            <div class="content-header d-flex justify-content-between align-items-baseline mb-3">
              <div>
                <h6 class="mb-0">{{ lang('Review').' & '.lang('payment slip') }}</h6>
              </div>
              <div>
                <button class="btn btn-sm btn-label-success" id="sign-slip" type="button" data-url="{{ api_url('/periode-penggajian') }}" data-finance_code="{{ session('user')->mapping_employee_user?->employee?->position_history?->position?->code }}" data-periode_penggajian_id="{{ $reports->data[0]->periode_penggajian_id ?? '' }}">{{ lang('Sign').' '.lang('payment slip') }}</button>
                <button class="btn btn-sm btn-success" id="send-slip" type="button" data-url="{{ api_url('/periode-penggajian') }}" data-finance_code="{{ session('user')->mapping_employee_user?->employee?->position_history?->position?->code }}" data-periode_penggajian_id="{{ $reports->data[0]->periode_penggajian_id ?? '' }}">{{ lang('Blast').' '.lang('payment slip') }}</button>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    {{-- <th style="width:5%"><input type="checkbox" id="checkAllValidation"></th> --}}
                    <th style="width:30%">{{ lang('Employee') }}</th>
                    <th>{{ lang('Slip').' PDF' }}</th>
                    <th>{{ lang('Tax Number') }}</th>
                    <th>{{ lang('Status') }}</th>
                    <th>{{ lang('Taxed').' '.lang('By') }}</th>
                    <th>{{ lang('Action') }}</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($reports->data as $report)
                    <tr>
                      {{-- <td><input class="{{$report->status == 4 ? 'checkEachValidation' : 'disabled' }}" type="checkbox" name="id" data-finance_code="{{ session('user')->mapping_employee_user?->employee?->position_history?->position?->code ?? '' }}" data-user_id="{{ $report->user_id }}" value="{{ $report->id }}"></td> --}}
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
                      <td class="text-center">
                        <a href="{{ minio_url($report->url_pdf) }}" data-fancybox="not-signed" class="btn btn-sm btn-warning mb-3">{{ lang('View Payslip Not Signed') }}</a>
                        @if ($report->url_pdf_signed != null)
                          <a href="{{ minio_url($report->url_pdf_signed) }}" data-fancybox="signed" class="btn btn-sm btn-primary">{{ lang('View Payslip Signed') }}</a>
                        @else
                          <span class="badge bg-label-secondary">{{ lang('Not Available') }}</span>
                        @endif
                      </td>
                      <td>{{ empty($report->user->mapping_employee_user) ? lang('Employee Not Sync to SSO') : (empty($report->user->mapping_employee_user->employee->tax_id_number) ? lang('Employee not updated NPWP') : $report->user->mapping_employee_user->employee->tax_id_number) }}</td>
                      <td>{!! $report->status_display !!}</td>
                      <td>{{ $report?->from_verify_by?->name ?? '-' }}</td>
                      <td>
                        <button class="btn signEach" type="button" data-id="{{ $report->id }}" data-periode_id="{{ $report->periode_penggajian_id }}" data-user_id="{{ $report->user_id }}" data-url="{{ api_url('/sign-payslip/'.$report->id) }}" data-position_code="{{ session('user')->mapping_employee_user?->employee?->position_history?->position?->code ?? '' }}" data-bs-toggle="tooltip" title="{{ lang('Sign').' '.lang('payment slip') }}">
                          <i class="text-secondary fa-solid fa-signature"></i>
                        </button>
                        <button class="btn sendEach" type="button" data-url="{{ api_url('/send-payslip/'.$report->id) }}" data-bs-toggle="tooltip" title="{{ lang('Send').' '.lang('payment slip') }}">
                          <i class="text-secondary fa-solid fa-paper-plane"></i>
                        </button>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="7" class="text-center">{{ lang('No Data') }}</td>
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
              <button class="btn btn-sm btn-success" id="btn-finish" data-periode_penggajian_id="{{ request('periode_penggajian_id') }}">{{ lang('Finish') }}</button>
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

{{-- Import --}}
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form id="importTaxForm" method="post" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">{{ lang('Import').' '.lang('Tax') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="periodePenggajianId" name="periode_penggajian_id">
          <div class="col mb-3">
            <label class="form-label">{{ lang('File') }}</label>
            <input type="file" name="file_import" id="fileImport" class="form-control">
            <div class="invalid-feedback"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">{{ lang('Import') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>


<!-- Decline Modal -->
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
          <input type="hidden" id="periode_penggajian_id" name="id">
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

{{-- modal loading with progress bar --}}
<div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content bg-body">
          <div class="modal-body">
              <div class="text-center mb-2">
                  <i class="fas fa-info-circle fa-5x text-info mb-3"></i>
                  <h3>{{ lang('Process').' '.lang('Importing').' '.lang('Tax') }}</h3>
              </div>
              <div class="progress">
                  <div id="progress" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
          </div>
      </div>
  </div>
</div>
@endsection

