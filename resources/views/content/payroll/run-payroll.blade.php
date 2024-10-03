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
    loading();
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
  })

  $('.btn-run').click(function(){
    const periodeId = $(this).data('periode_id');
    const id = $(this).data('id');
    loading();
    $.ajax({
      url: apiUrl + `/penggajian?include=gaji,user.mapping_employee_user.employee.position_history.position,user.mapping_employee_user.employee.employment_rank_function_history.employment_rank&filters[periode_penggajian_id]=${periodeId}&filters[not_null_columns]=verified_by&get_all=true`,
      type: 'GET',
      success: function(response){
        Swal.close();
        let html = '';
        if(response.data.length > 0){
          response.data.map(function(item){
            $('.btn-download-excel').attr('id', item.id);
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
            <div class="text-center">
              <h5 class="text-center">No Data Found</h5>
            </div>
          `);
        }
        $('.preview-payroll').html(html);
      },
    })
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
    })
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
    @include('content.payroll.step', ['id' => 'tax-configuration', 'no' => '4', 'icon' => '<i class="fa-solid fa-4"></i>','title' => 'Tax Configuration'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.payroll.step', ['id' => 'payroll-summary', 'no' => '5', 'icon' => '<i class="fa-solid fa-5"></i>','title' => 'Summary'])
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
              <td class="sticky"><input {{ $item->verified_by != null ? 'disabled' : 'checkEachValidation' }}" type="checkbox" name="id" data-user_id="{{ $item->user_id }}" value="{{ $item->id }}" {{ $item->verified_by != null ? 'disabled' : '' }}></td>
              <td class="sticky-1 align-middle">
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
                <th class="sticky">Employee</th>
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
                <th>{{ lang('Total') }}</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($taxes->data as $tax)
              <tr>
                <td>{{ no($taxes,$loop) }}</td>
                <td class="align-middle">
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
                      @if ($component->tipe_gaji_id == 2)
                      <input class="edit text-end {{ $component->tipe_gaji_id == 1 ? 'pendapatan-'.$component->penggajian_id : 'potongan-'.$component->penggajian_id }}" type="text" data-id="{{ $component->id }}" data-penggajian_id="{{ $component->penggajian_id }}" data-nama="{{ $component->nama }}" data-tipe_gaji_id="{{ $component->tipe_gaji_id }}" data-persentase_gaji="{{ $component->persentase_gaji }}" value="{{ number_format($component->nominal, 0, ',', '') }}">
                      @else
                        {{ number_format($component->nominal, 0, ',','.') }}
                      @endif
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
          <button class="btn btn-sm btn-primary btn-next" data-id="5" data-periode_id="{{ request('periode_penggajian_id') }}" type="button">{{ lang('Next') }}</button>
        </div>
      @endif
    </div>

    <!-- summary -->
    <div id="payroll-summary" class="content">
      <h5 class="text-center">{{ lang('Payroll proccess is completed') }}</h5>
      <span>tambah tampilan untuk kirim slip gaji ke email</span>
      <div class="text-center">
        <button class="btn btn-sm btn-success btn-finish" type="button">{{ lang('Finish') }}</button>
      </div>
    </div>
  </div>
</div>
<!--/ Checkout Wizard -->

{{-- modal loading with progress bar --}}
<div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content bg-body">
          <div class="modal-body">
              <div class="text-center mb-2">
                  <i class="fas fa-info-circle fa-5x text-info mb-3"></i>
                  <h3>Importing Employee Tax Data</h3>
              </div>
              <div class="progress">
                  <div id="progress" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
          </div>
      </div>
  </div>
</div>
@endsection

