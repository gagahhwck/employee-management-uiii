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
    $('.edit').toArray().forEach(function (field) {
        new Cleave(field, {numeral: true, numeralDecimalMark: ',', delimiter: '.'});
    });

    $('#add').click(function(e){

    });

    $('.edit').change(function(e){
      e.preventDefault();
      const form = $(this);
      const formData = new FormData();
      formData.append('id', $(this).data('id'));
      formData.append('penggajian_id', $(this).data('penggajian_id'));
      formData.append('nama', $(this).data('name'));
      formData.append('tipe_gaji_id', $(this).data('tipe_gaji_id'));
      formData.append('persentase_gaji', $(this).data('persentase'));
      formData.append('nominal', $(this).val().replace(/\./g, ''));
      $.ajax({
        url: apiUrl + '/gaji',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response){
          toastr.success(response.message);
          location.reload();
        },
        error: function(response){
          toastr.error(JSON.parse(response.responseText).message);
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
      <button class="btn btn-sm btn-primary" id="add-component" data-penggajian_id="{{ $penggajian->id }}"><i class="fas fa-plus"></i> {{ lang('Add Component') }}</button>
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
        </tr>
      </thead>
      <tbody>
        <tr>
          <th colspan="4"><h5 class="mb-0">{{ lang('Income').' '.lang('Components') }}</h5></th>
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
            <input type="text"
            data-id="{{ $item->id }}"
            data-name="{{ $item->nama }}"
            data-penggajian_id="{{ $item->penggajian_id }}"
            data-tipe_gaji_id="{{ $item->tipe_gaji_id }}"
            data-persentase="{{ number_format($item->persentase_gaji, 0, '', '') }}"
            data-desc="{!! $item->keterangan !!}"
            value="{{ $item->nominal == '.00' ? '' : number_format($item->nominal, 0, ',', '.') }}" class="edit form-control text-end" {{ in_array($penggajian->status, [0, 8]) ? '' : 'readonly' }}>
          </td>
        </tr>
        @endforeach
        <tr>
          <td colspan="3" class="text-end"><b>Total Income</b></td>
          <td class="text-end"><b>{{ 'Rp.'.number_format($totalIncome, 0, ',', '.') }}</b></td>
        </tr>
        <tr>
          <th colspan="4"><h5 class="mb-0">{{ lang('Deduction').' '.lang('Components') }}</h5></th>
        </tr>
        @foreach ($potongan as $item)
        <tr>
          <td>{{ no($pendapatan,$loop) }}</td>
          <td>{{ $item->keterangan }}</td>
          <td  class="text-end">{{ number_format($item->persentase_gaji, 0, '', '') }}%</td>
          <td>
            <input type="text"
            data-id="{{ $item->id }}"
            data-name="{{ $item->nama }}"
            data-penggajian_id="{{ $item->penggajian_id }}"
            data-tipe_gaji_id="{{ $item->tipe_gaji_id }}"
            data-persentase="{{ number_format($item->persentase_gaji, 0, '', '') }}"
            data-desc="{!! $item->keterangan !!}"
            value="{{ $item->nominal == '.00' ? '' : number_format($item->nominal, 0, ',', '.') }}" class="edit form-control text-end" {{ in_array($penggajian->status, [0, 1]) ? '' : 'readonly' }}>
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
@endsection
