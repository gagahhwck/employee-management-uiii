@extends('layouts/layoutMaster')
@section('title', lang('Employee Component'))


@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
@endsection

@section('page-style')

@endsection

@section('page-script')
<script>
  $('document').ready(function(){
    ajax_remove('.remove-pendapatan', response => location.reload());
    ajax_remove('.remove-potongan', response => location.reload());
    $.each($('#nominalComponent'), function (key, item) {
        new Cleave(item, {numeral: true, numeralDecimalMark: ',', delimiter: '.'});
    });

    $('#component-type').select2(data_select2({
      placeholder: 'Select',
      dropdownParent : '#employeeComponent',
      url: apiUrl + '/tipe-gaji',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.nama,
          }
      })
    }));

    $('.add-component').click(function(){
      $('#employeeComponent').modal('show');
      $('.title-component').html(`{{ lang('Add Component') }}`);
      $('#payrollId').val($(this).data('penggajian_id'));
      $('#componentName').val('');
      $('#componentId').val('');
      $('#componentName').attr('readonly', false);
      $('#component-type').html('');
      $('#persentaseComponent').val('');
      $('#nominalComponent').val('');
      $('#descComponent').val('');
      $('.btn-component').addClass('btn-primary');
      $('.btn-component').html(`{{ lang('Add') }}`);
    });

    $('.edit-component').click(function(){
      $('#employeeComponent').modal('show');
      $('.title-component').html(`{{ lang('Edit Component') }}`);
      $('#componentId').val($(this).data('id'));
      $('#componentName').val($(this).data('component_name'));
      $('#componentName').attr('readonly', true);
      $('#componentName').attr('required', false);
      $('#payrollId').val($(this).data('penggajian_id'));
      $('#component-type').html(`<option value="${$(this).data('tipe_gaji_id')}" selected>${$(this).data('tipe_gaji_nama')}</option>`);
      $('#persentaseComponent').val($(this).data('persentase'));
      $('#nominalComponent').val($(this).data('nominal'));
      $('#descComponent').val($(this).data('desc'));
      $('.component-required').addClass('d-none');
      $('.btn-component').addClass('btn-warning');
      $('.btn-component').html(`{{ lang('Update') }}`);
    });

    $('#form-component').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const formData = new FormData();
      formData.append('id', $('#componentId').val() ?? '');
      formData.append('nama', $('#componentName').val());
      formData.append('tipe_gaji_id', $('#component-type').val());
      formData.append('penggajian_id', $('#payrollId').val());
      formData.append('persentase_gaji', $('#persentaseComponent').val());
      formData.append('nominal', $('#nominalComponent').val().replace(/\./g, ''));
      formData.append('keterangan', $('#descComponent').val());
      Swal.fire({
        title: 'Please Wait !',
        html: 'Processing...',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
            Swal.showLoading();
        },
      });
      $.ajax({
        url: apiUrl + '/gaji',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response){
          Swal.close();
          $('#employeeComponent').modal('hide');
          Swal.fire({
            title: 'Success',
            text: response.message,
            icon: 'success',
            showCancelButton: false,
            showConfirmButton: false,
            timer: 1500,
            timerProgressBar: true,
          });
          location.reload();
        },
        error: function(response){
          Swal.close();
          Swal.fire({
            title: 'Error',
            text: JSON.parse(response.responseText).message,
            icon: 'error',
            showCancelButton: false,
            showConfirmButton: false,
            timer: 1500,
            timerProgressBar: true,
          });
        }
      })
    });

    $('#resubmitEmployee').click(function(){
      let penggajian_id = $(this).data('penggajian_id');
      let periode_penggajian = $(this).data('periode');
      let user_id = $(this).data('user');
      loading();
      $.ajax({
        url: apiUrl + '/penggajian',
        type: 'POST',
        data: {
          id: penggajian_id,
          periode_penggajian_id: periode_penggajian,
          user_id: user_id,
          status: 1,
          reason: ''
        },
        success: function(res){
          Swal.close();
          toastr.success('Employee re-submitted successfully');
          location.reload();
        },
        error: function(res){
          Swal.close();
          toastr.error('Failed to re-submit Employee');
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
    <li class="breadcrumb-item">
      <a href="{{ route('payroll.setup-payroll') }}">{{ lang('Setup Payroll') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('payroll.detail-payroll', $penggajian->periode_penggajian_id) }}">{{ lang('Detail Payroll') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Detail Components') .' '. $penggajian->nama }}</li>
  </ol>
</nav>
<div class="card mb-3">
  <div class="card-header d-flex justify-content-between">
    <div>
      <h5>{{ lang('Detail Payroll Component') }}</h5>
    </div>
    <div>
      {{-- <button class="btn btn-sm btn-primary add-component" data-penggajian_id="{{ $penggajian->id }}"><i class="fas fa-plus"></i> {{ lang('Add Component') }}</button> --}}
      <a class="btn btn-sm btn-outline-secondary" href="{{ route('payroll.detail-payroll', $penggajian->periode_penggajian_id) }}">{{ lang('Back') }}</a>
    </div>
  </div>
  <div class="card-body">
    <table class="table table-sm table-hover table-striped table-bordered mb-3">
      <thead class="table-dark">
        <tr>
          <th>{{ lang('No') }}</th>
          <th>{{ lang('Component Name') }}</th>
          <th>{{ lang('persentage') }}</th>
          <th>{{ lang('Amount') }}</th>
          <th>{{ lang('Action') }}</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <th colspan="5"><h5 class="mb-0">{{ lang('Income').' '.lang('Components') }}</h5></th>
        </tr>
        @php
            $totalIncome = 0;
        @endphp
        @foreach ($pendapatan as $item)
        @php
            $totalIncome += $item->nominal;
        @endphp
        <tr>
          <td>{{ no($pendapatan,$loop) }}</td>
          <td>{{ $item->keterangan }}</td>
          <td  class="text-end">{{ number_format($item->persentase_gaji, 0, '', '') }}%</td>
          <td>
            <input type="text" value="{{ $item->nominal == '.00' ? '-' : 'Rp.'.number_format($item->nominal, 0, ',', '.') }}" class="form-control text-end">
          </td>
          <td>
            {{-- <a class="btn px-1 edit-component"
            data-id="{{ $item->id }}"
            data-penggajian_id="{{ $item->penggajian_id }}"
            data-penggajian_nama="{{ $item->penggajian->nama }}"
            data-tipe_gaji_id="{{ $item->tipe_gaji_id }}"
            data-tipe_gaji_nama="{{ $item->tipe_gaji->nama }}"
            data-component_name="{{ $item->nama }}"
            data-persentase="{{ number_format($item->persentase_gaji, 0, '', '') }}"
            data-nominal="{{ number_format($item->nominal, 0, ',', '.') }}"
            data-desc="{!! $item->keterangan !!}"
            data-bs-toggle="tooltip"
            title="{{ lang('Detail Salary Component') }}">
              <i class="text-warning fa-solid fa-pen"></i>
            </a> --}}
            @permission('delete-gaji')
            <button class="btn px-2 remove-pendapatan" data-url="{{ api_url('/gaji/' . $item->id) }}" data-bs-toggle="tooltip" title="{{ lang('Delete employee component') }}"><i class="text-danger fa-solid fa-trash"></i></button>
            @endpermission
          </td>
        </tr>
        @endforeach
        <tr>
          <td colspan="3" class="text-end"><b>Total Income</b></td>
          <td class="text-end"><b>{{ 'Rp.'.number_format($totalIncome, 0, ',', '.') }}</b></td>
          <td></td>
        </tr>
        <tr>
          <th colspan="5"><h5 class="mb-0">{{ lang('Deduction').' '.lang('Components') }}</h5></th>
        </tr>
        @foreach ($potongan as $item)
        <tr>
          <td>{{ no($pendapatan,$loop) }}</td>
          <td>{{ $item->keterangan }}</td>
          <td  class="text-end">{{ number_format($item->persentase_gaji, 0, '', '') }}%</td>
          <td class="text-end">{{ $item->nominal == '.00' ? '-' : 'Rp.'.number_format($item->nominal, 0, ',', '.') }}</td>
          <td>
            <a class="btn px-1 edit-component"
            data-id="{{ $item->id }}"
            data-penggajian_id="{{ $item->penggajian_id }}"
            data-penggajian_nama="{{ $item->penggajian->nama }}"
            data-tipe_gaji_id="{{ $item->tipe_gaji_id }}"
            data-tipe_gaji_nama="{{ $item->tipe_gaji->nama }}"
            data-component_name="{{ $item->nama }}"
            data-persentase="{{ number_format($item->persentase_gaji, 0, '', '') }}"
            data-nominal="{{ number_format($item->nominal, 0, ',', '.') }}"
            data-desc="{!! $item->keterangan !!}"
            data-bs-toggle="tooltip"
            title="{{ lang('Detail Salary Component') }}">
              <i class="text-warning fa-solid fa-pen"></i>
            </a>
            <button class="btn px-2 remove-potongan" data-url="{{ api_url('/gaji/' . $item->id) }}" data-bs-toggle="tooltip" title="{{ lang('Delete employee component') }}"><i class="text-danger fa-solid fa-trash"></i></button>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
    @if ($penggajian->status == 3)
    <div class="text-end">
      <button class="btn btn-sm btn-primary" id="resubmitEmployee" data-penggajian_id="{{ $penggajian->id }}" data-periode="{{ $penggajian->periode_penggajian_id }}" data-user="{{ $penggajian->user_id }}">{{ lang('Re-submit') }}</button>
    </div>
    @endif
  </div>
</div>

@include('content.payroll.modals.employee-component')
@endsection
