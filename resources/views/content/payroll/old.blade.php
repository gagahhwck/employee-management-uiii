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
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.5/xlsx.full.min.js"></script> <!-- Pastikan ini ada -->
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
      $('.btn-nextt').removeClass('disabled');
    }else{
      $('.btn-nextt').addClass('disabled');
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

  $('.btn-nextt').click(function(){
    const pageId = $(this).data('id');
    loading();
    $.ajax({
      url: apiUrl + '/periode-penggajian/' + $('#selectPeriode').val(),
      type: 'GET',
      success: function(response){
        periode = response.data;
        $.ajax({
          url: apiUrl + '/periode-penggajian',
          type: 'post',
          data: {
            id: periode.id,
            periode: periode.periode,
            keterangan: periode.keterangan,
            jadwal_pembayaran: periode.jadwal_pembayaran,
            is_regular: periode.is_regular,
            status: 1,
          },
          success: function(response){
            Swal.fire({
              position: "center",
              icon: "success",
              title: "Payroll has been started!",
              showConfirmButton: false,
            });
            location.href = baseUrl + '/jalankan-penggajian?form-id='+pageId+'&periode_penggajian_id=' + response.data.id;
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
          Swal.fire({
            position: "center",
            icon: "success",
            title: "Payroll has been approved!",
            showConfirmButton: false,
            timer: 1500
          });
          location.reload();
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
  });

  $('.btn-run').click(function(){
    const periodeId = $(this).data('periode_id');
    const id = $(this).data('id');
    loading();
    $.ajax({
      url: apiUrl + '/periode-penggajian/' + periodeId,
      type: 'GET',
      success: function(response){
        periode = response.data;
        $.ajax({
          url: apiUrl + '/periode-penggajian',
          type: 'post',
          data: {
            id: periode.id,
            periode: periode.periode,
            keterangan: periode.keterangan,
            jadwal_pembayaran: periode.jadwal_pembayaran,
            is_regular: periode.is_regular,
            status: 2,
          },
          success: function(response){
            Swal.fire({
              position: "center",
              icon: "success",
              title: "Payroll validation succcess",
              showConfirmButton: false,
            });
            $.ajax({
              url: apiUrl + `/penggajian?include=gaji,user.mapping_employee_user.employee.position_history.position,user.mapping_employee_user.employee.employment_rank_function_history.employment_rank&filters[periode_penggajian_id]=${response.data.id}&filters[not_null_columns]=verified_by&get_all=true`,
              type: 'GET',
              success: function(response){
                Swal.close();
                let html = '';
                if(response.data.length > 0){
                  response.data.map(function(item){
                    html += `<tr>
                        <td class="align-middle">
                          <div class="d-inline-flex align-items-center">
                              <div>
                                  <span class="mb-0">
                                      ${item.nama}
                                  </span>
                                  <div class="name mb-0 text-muted" style="font-size: 12px">${item.jabatan}</div>
                                  <span class="badge bg-label-info">${item.golongan}</span>
                              </div>
                          </div>
                      </td>
                    `
                    let total = 0;
                      if(item.gaji.length > 0){
                        item.gaji.map(function(gaji){
                          let nominal = parseInt(gaji.nominal) ? parseInt(gaji.nominal) : 0;
                          html += `<td>${new Intl.NumberFormat("id-ID", {style: "currency", currency: "IDR"}).format(nominal).replace(/(\.|,)00$/g, '')}</td>`;
                          total += nominal;
                        })
                      }

                      html += `<td>${new Intl.NumberFormat("id-ID", {style: "currency", currency: "IDR"}).format(total).replace(/(\.|,)00$/g, '')}</td></tr>`;
                  })
                } else {
                  $('.preview-payroll').html(`
                    <div class="sticky-1 text-center">
                      <h5 class="text-center">No Data Found</h5>
                    </div>
                  `);
                }
                $('.preview-payroll').html(html);
              },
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
        });
      }
    });
  })

  $('.btn-download-excel').click(function(){
    let penggajianId = [];
    const form = $(this);
    const formDataVerified = new FormData();
    formDataVerified.append('periode_penggajian_id', $(this).data('periode_id'));
    formDataVerified.append('id', $(this).data('id'));
    $.ajax({
      url: apiUrl + '/penggajian-import-verified',
      type: 'POST',
      data: formDataVerified,
      contentType: false,
      processData: false,
      success: function(response){
        Swal.fire({
          position: "center",
          icon: "success",
          title: response.message,
          showConfirmButton: false,
          timer: 1500
        });
      },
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
  })

  $('#btnTax').click(function(){
    const pageId = $(this).data('id');
    const periodeId = $(this).data('periode_id');
    const verifiedBy = $(this).data('verified_by');
    loading();
    $.ajax({
      url: apiUrl + '/periode-penggajian/' + periodeId,
      type: 'GET',
      success: function(response){
        $.ajax({
          url: apiUrl + '/periode-penggajian',
          type: 'post',
          async: false,
          data: {
            id: response.data.id,
            periode: response.data.periode,
            keterangan: response.data.keterangan,
            jadwal_pembayaran: response.data.jadwal_pembayaran,
            is_regular: response.data.is_regular,
            status: 3,
          },
        });
      }
    });
    $.ajax({
      url: apiUrl + '/penggajian?filters[periode_penggajian_id]=' + periodeId,
      type: 'GET',
      success: function(response){
        response.data.map(function(item){
          $.ajax({
            url: apiUrl + '/penggajian',
            type: 'POST',
            async: false,
            data: {
              id: item.id,
              user_id: item.user_id,
              periode_penggajian_id: periodeId,
              status: 1,
              verified_by: verifiedBy,
              verified_at: new Date().toISOString().slice(0, 19).replace('T', ' '),
            },
            success: function(response){
              Swal.fire({
                position: "center",
                icon: "success",
                title: "Employee Taxes has been updated!",
                showConfirmButton: false,
                timer: 1500
              });
            }
          });
        });
      }
    });
    location.href = baseUrl + '/jalankan-penggajian?form-id='+pageId+'&periode_penggajian_id=' + periodeId;
  });

  $('#btnFinish').click(function(){
    if ($(this).data('approval') == 'KTU.WR.PKPU') {
      console.log('KTU.WR.PKPU');
      Swal.fire({
        title: "Are you sure?",
        text: "Dengan menyelesaikan proses ini, data tidak dapat diubah kembali. dan slip gaji akan di kirimkan ke email masing-masing karyawan",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, finish it!",
      }).then((result) => {
        if (result.isConfirmed) {
          $('#periode_id').val($(this).data('periode_id'));
          $('#passphraseModal').modal('show');
        }
      });
    } else {
      console.log('other');
      loading();
      $.ajax({
        url: apiUrl + '/periode-penggajian/' + $(this).data('periode_id'),
        type: 'GET',
        success: function(response){
          $.ajax({
            url: apiUrl + '/periode-penggajian',
            type: 'post',
            async: false,
            data: {
              id: response.data.id,
              periode: response.data.periode,
              keterangan: response.data.keterangan,
              jadwal_pembayaran: response.data.jadwal_pembayaran,
              is_regular: response.data.is_regular,
              status: 4,
            },
            success: function(response){
              Swal.fire({
                position: "center",
                icon: "success",
                title: "Payroll has been finished!",
                showConfirmButton: false,
                timer: 1500
              });
              location.href = baseUrl + '/jalankan-penggajian';
            },
          });
        }
      });
    }
  });

  $('#passphraseForm').submit(function(e){
    console.log('submit');
    e.preventDefault();
    const form = $(this);
    const dataApproval = new FormData();
    dataApproval.append('id', $('#periode_id').val());
    dataApproval.append('status', 4);
    dataApproval.append('passphrase', $('#passphraseApproval').val());
    dataApproval.append('notes', $('#notesApproval').val() ?? '');
    loading();
    $.ajax({
      url: apiUrl + '/periode-penggajian',
      type: 'POST',
      data: dataApproval,
      contentType: false,
      processData: false,
      success: function(response){
        Swal.fire({
          position: "center",
          icon: "success",
          title: "Payroll has been finished!",
          text: "Anda Akan Diarahkan ke halaman awal run payroll",
          showConfirmButton: false,
          timer: 1500
        });
        location.href = baseUrl + '/jalankan-penggajian';
      },
      error: function(res){
        Swal.close();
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
    })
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
    @include('content.payroll.step', ['id' => 'slip-payroll', 'no' => '5', 'icon' => '<i class="fa-solid fa-4"></i>','title' => 'Slip Payroll'])
  </div>

  <div id="wizard-checkout-form" class="bs-stepper-content border-top">
    <!-- period -->
    <div id="payroll-periode" class="content">
      <div class="mb-3">
        <label class="form-label">{{ lang('Payroll Periode') }}</label>
        <select class="form-select" id="selectPeriode"></select>
      </div>
      <div class="text-center">
        <button class="btn btn-sm btn-primary btn-nextt disabled" data-id="2" type="button">{{ lang('Next') }}</button>
      </div>
    </div>

    <!-- validation -->
    <div id="payroll-validation" class="content">
      <div class="mb-2 text-end">
        @permission('penggajian-verified')
          <button class="btn btn-sm btn-success btn-approve" data-periode_id="{{ request('periode_penggajian_id') }}">{{ lang('Approve') }}</button>
        @endpermission
      </div>
      @if (request('periode_penggajian_id'))
      <div class="table-responsive mb-2 sticky-cols-container">
        <table id="table-payroll-validate" class="table table-sm table-striped table-hover sticky-cols-table">
          <thead class="table-dark">
            <tr>
              <th class="sticky"><input type="checkbox" id="checkAllValidation"></th>
              <th class="sticky-1">Employee</th>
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
              <td class="sticky"><input class="{{$item->verified_by != null ? 'disabled' : 'checkEachValidation' }}" type="checkbox" name="id" data-user_id="{{ $item->user_id }}" value="{{ $item->id }}" {{ $item->verified_by != null ? 'disabled' : '' }}></td>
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
        @include('_partials.pagination', ['paginator' => $response])
        <button class="btn btn-sm btn-primary btn-run btn-next" data-id="3" data-periode_id="{{ request('periode_penggajian_id') }}" type="button">{{ lang('Next') }}</button>
      </div>
      @endif
    </div>

    <!-- review -->
    <div id="payroll-review" class="content">
      <div class="text-end mb-3">
        @permission('penggajian-verified')
          <a class="btn btn-sm btn-success" type="button" data-periode_id="{{ request('periode_penggajian_id') }}" href="{{ route('payroll.export-excel') }}?periode_penggajian_id={{ request('periode_penggajian_id') }}">{{ lang('Download Excel') }}</a>
        @endpermission
      </div>
      @if (request('periode_penggajian_id'))
        <div class="table-responsive mb-2 sticky-cols-container">
          <table id="table-payroll" class="table table-sm table-striped table-hover sticky-cols-container">
            <thead class="table-dark">
              <tr>
                <th class="sticky-1">Employee</th>
                @if (isset($previews->data[0]->gaji))
                    @foreach ($previews->data[0]->gaji as $gaji)
                        <th>{{ $gaji->keterangan }}</th>
                    @endforeach
                @endif
                <th>total</th>
              </tr>
            </thead>
            <tbody class="preview-payroll">
            </tbody>
          </table>
        </div>
        <div class="text-center">
          @include('_partials.pagination', ['paginator' => $previews])
          <button class="btn btn-sm btn-primary btn-prev" data-id="2" type="button">{{ lang('Back') }}</button>
          <button class="btn btn-sm btn-primary btn-next" data-id="4" data-periode_id="{{ request('periode_penggajian_id') }}" type="button">{{ lang('Next') }}</button>
        </div>
      @endif
    </div>

    <!-- tax -->
    <div id="tax-configuration" class="content">
      @if (request('periode_penggajian_id'))
        <div class="table-responsive mb-2 sticky-cols-container">
          <table id="table-payroll" class="table table-sm table-striped table-hover sticky-cols-container">
            <thead class="table-dark">
              <tr>
                <th class="sticky">No</th>
                <th class="sticky-1">Employee</th>
                @if (isset($response->data[0]->gaji))
                    @foreach ($response->data[0]->gaji as $gaji)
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
                      {{-- @if ($component->tipe_gaji_id == 2)

                      @else
                        {{ number_format($component->nominal, 0, ',','.') }}
                      @endif --}}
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
          {{-- @include('_partials.pagination', ['paginator' => $previews]) --}}
          <button class="btn btn-sm btn-primary btn-prev" data-id="4" type="button">{{ lang('Back') }}</button>
          <button class="btn btn-sm btn-primary" id="btnTax" data-verified_by="{{ session('user')->email }}" data-id="5" data-periode_id="{{ request('periode_penggajian_id') }}" type="button">{{ lang('Next') }}</button>
        </div>
      @endif
    </div>

    <!-- slip -->
    <div id="slip-payroll" class="content">
      @if (request('periode_penggajian_id'))
      <div class="table-responsive mb-2 sticky-cols-container">
        <table id="table-payroll-validate" class="table table-sm table-striped table-hover sticky-cols-table">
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
            @foreach ($response->data as $item)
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
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="text-center">
        @include('_partials.pagination', ['paginator' => $response])
        <button class="btn btn-sm btn-primary btn-prev" data-id="3" type="button">{{ lang('Back') }}</button>
        <button class="btn btn-sm btn-success" id="btnFinish" data-approval="{{ session('user')->mapping_employee_user?->employee?->position_history?->position?->code ?? null }}" data-periode_id="{{ request('periode_penggajian_id') }}" type="button">{{ lang('Finish') }}</button>
      </div>
      @else
      <div class="sticky-1 text-center">
        <h5 class="text-center">{{ lang('No Data Available') }}</h5>
      </div>
      @endif
    </div>
</div>
<!--/ Checkout Wizard -->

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

