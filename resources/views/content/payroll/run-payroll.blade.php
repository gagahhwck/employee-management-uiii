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
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.5/xlsx.full.min.js"></script> <!-- Pastikan ini ada -->
@endsection

@section('page-style')
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/wizard-ex-checkout.css')}}" />
<style>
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

  // let idArray = [];

  $('.import-tax').click(function(){
    // loading();
    // $.ajax({
    //   url : apiUrl + '/periode-penggajian/' + $(this).data('periode_id') + '?include=penggajian.gaji',
    //   type: 'GET',
    //   success: function(response){
    //     Swal.close();
    //     dataArray  = response.data.penggajian;
    //     dataArray.forEach(function(item) {
    //       idArray.push(item.id);
    //     });
    //     $('#exportTaxModal').modal('show');
    //     console.log(idArray);
    //   }
    // });
    $('#periodeId').val($(this).data('periode_id'));
    $('#exportTaxModal').modal('show');
  });

  $('#form-import-tax').submit(function(e){
    e.preventDefault();
    // $('#exportTaxModal').modal('hide');
    // $('#loadingModal').modal('show');

    let result = [];
    let file = $('#file')[0].files[0];
    if (!file) {
      Swal.fire('Error', 'Please upload tax template first.', 'error');
      return;
    }
    let reader = new FileReader();
    reader.onload = function(e) {
      const data = new Uint8Array(event.target.result);
      const workbook = XLSX.read(data, { type: 'array' });
      const sheetName = workbook.SheetNames[0];
      const sheet = workbook.Sheets[sheetName];
      const jsonData = XLSX.utils.sheet_to_json(sheet);
      console.log(jsonData);

    };
    reader.readAsArrayBuffer(file);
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
    @include('content.payroll.step', ['id' => 'tax-review', 'no' => '4', 'icon' => '<i class="fa-solid fa-4"></i>','title' => 'Tax Review'])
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
              <td><input class="{{ $item->verified_by != null ? 'disabled' : 'checkEachValidation' }}" type="checkbox" name="id" data-user_id="{{ $item->user_id }}" value="{{ $item->id }}" {{ $item->verified_by != null ? 'disabled' : '' }}></td>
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
        <div class="table-responsive mb-2">
          <table id="table-payroll" class="table table-sm table-striped table-hover">
            <thead class="table-dark">
              <tr>
                <th>Employee</th>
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

    <!-- tax review -->
    <div id="tax-review" class="content">
      <div class="text-end mb-3">
        <button class="btn btn-outline-secondary import-tax" type="button" data-periode_id="{{ request('periode_penggajian_id') }}">{{ lang('Import').' '.lang('Tax') }}</button>
      </div>
      @if (request('periode_penggajian_id'))
        <div class="table-responsive mb-2">
          <table id="table-payroll" class="table table-sm table-striped table-hover">
            <thead class="table-dark">
              <tr>
                <th>Nama</th>
                @if (isset($taxes->data[0]->gaji))
                  @foreach ($taxes->data[0]->gaji as $gaji)
                      <th>{{ $gaji->keterangan }}</th>
                  @endforeach
                @endif
                <th>Gaji Nett</th>
                <th>Tunjangan Nett</th>
                <th>Potongan Nett</th>
                <th>total</th>
                <th>Updated By</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($taxes->data as $tax)
                <tr>
                <td class="align-middle">
                  <div class="d-inline-flex align-items-center">
                    <div>
                      <span class="mb-0">{{ $tax->nama }}</span>
                      <div class="name mb-0 text-muted" style="font-size: 12px">{{ $tax->jabatan }}</div>
                      <span class="badge bg-label-info">{{ $tax->golongan }}</span>
                    </div>
                  </div>
                </td>
                @foreach ($tax->gaji as $gaji)
                  <td>@rupiah($gaji->nominal)</td>
                @endforeach
                <td>@rupiah($tax->gaji_pokok_nett)</td>
                <td>@rupiah($tax->tunjangan_nett)</td>
                <td>@rupiah($tax->potongan_nett)</td>
                <td>@rupiah($tax->total_nett)</td>
                <td>{{ $tax->from_verify_by ? $tax->from_verify_by->name : '-' }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="text-center">
          <button class="btn btn-sm btn-primary btn-prev" data-id="4" type="button">{{ lang('Back') }}</button>
          <button class="btn btn-sm btn-primary btn-summary" data-id="5" data-periode_id="{{ request('periode_penggajian_id') }}" type="button">{{ lang('Next') }}</button>
        </div>
      @endif

    </div>

    <!-- summary -->
    <div id="payroll-summary" class="content">
      <h5 class="text-center">{{ lang('Payroll proccess is completed') }}</h5>
      {{-- <p>{{ lang('Here is your summary report') }}</p> --}}
      <div class="accordion mt-3 accordion-header-primary" id="accordionWithIcon">
        {{-- <div class="accordion-item card">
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
        </div> --}}

        <div class="accordion-item card">
          <h2 class="accordion-header d-flex align-items-center">
            <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#payslip" aria-expanded="false">
              <i class="bx bx-briefcase me-2"></i>
              {{ lang('Payslip') }}
            </button>
          </h2>
          <div id="payslip" class="accordion-collapse collapse">
            <div class="accordion-body table-responsive">
              <table class="table table-bordered table-striped">
                <thead class="table-dark">
                  <tr>
                    <th><input type="checkbox"></th>
                    <th>{{ lang('Employee') }}</th>
                    <th>{{ lang('') }}</th>
                  </tr>
                </thead>
              </table>
            </div>
          </div>
        </div>

        {{-- <div class="accordion-item card">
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
        </div> --}}

        {{-- <div class="accordion-item card">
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
        </div> --}}
      </div>
      <div class="text-center">
        <button class="btn btn-sm btn-success btn-finish" type="button">{{ lang('Finish') }}</button>
      </div>
    </div>
  </div>
</div>
<!--/ Checkout Wizard -->

<div class="modal fade" id="exportTaxModal" data-bs-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5>{{ lang('Import').' '.lang('Tax') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-import-tax">
        <div class="modal-body">
        @csrf
          <input type="text" id="periodeId">
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Import File') }}</label>
            <input class="form-control" type="file" name="file" id="file">
            <span class="invalid-feedback"></span>
          </div>
        </div>
        <div class="d-flex justify-content-center modal-footer">
          <button class="btn btn-sm btn-primary" type="submit">{{ lang('Submit') }}</button>
          <a class="btn btn-sm btn-secondary" href="{{ route('payroll.export-excel-tax') }}?periode_penggajian_id={{ request('periode_penggajian_id') }}" download title="template" data-bs-toggle="tooltip">{{ lang('Download Format') }}</a>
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

