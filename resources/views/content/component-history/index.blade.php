@extends('layouts.layoutMaster')
@section('title', lang('History Employees').' '.request('komponen_name') ?? '')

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
    $( document ).ready(function() {
      $.each($('.thousand'), function (key, item) {
        new Cleave(item, {numeral: true, numeralDecimalMark: ',', delimiter: '.'});
      });

      $('#employeesSelect').select2(data_select2({
        placeholder: 'Select',
        url: apiUrl + '/employees?position_category_id=11&active_status=true',
        callback: (response) => response.data.map(function(item) {
          return {
              id: item.identity_card_number,
              text: item.fullname,
          }
        })
      }));

      $('.nominal-component').change(function(){
        let nominal = $(this).val().replace(/\./g, '');
        let id = $(this).data('id');
        let mapping_komponen = $(this).data('mapping_komponen');

        if (nominal === '') {
          nominal = 0;
        }
        $.ajax({
          url: apiUrl + '/riwayat-mapping-komponen-pegawai',
          type: 'POST',
          data: {
            nominal: nominal,
            mapping_komponen_pegawai_id: mapping_komponen,
            id: id,
          },
          success: function(response) {
            if (response.success === true) {
              Swal.fire({
                icon: 'success',
                title: 'Success',
                text: response.message,
                showConfirmButton: false,
                timer: 1500
              });
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Error',
                text: response.message,
                showConfirmButton: true,
              });
            }
          },
          error: function(xhr) {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: xhr.responseJSON.message || 'An error occurred while updating the component.',
              showConfirmButton: true,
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
      <a href="javascript:void(0);">{{ lang('Financial Employees') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Financial Configuration') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('payroll.configuration.manage-component') }}">{{ lang('Payroll Component') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('History Employees').' '.request('komponen_name') ?? '' }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
        <h5>
            {{ lang('History Employees').' '.request('komponen_name') ?? '' }}
        </h5>
    </div>
  </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover table-striped table-bordered ">
          <thead class="table-dark">
            <tr>
              <th>{{ lang('Employee') }}</th>
              <th>{{ lang('Nominal') }}</th>
              <th>{{ lang('created by') }}</th>
              <th>{{ lang('Updated By') }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($response->data as $item)
            <tr>
              <td>
                <span class="mb-0">
                  {{ $item->mapping_komponen_pegawai->employee->fullname }}
                </span>
                <div class="name mb-0 text-muted" style="font-size: 12px">{{ $item->mapping_komponen_pegawai->employee->identity_card_number }}</div>
              </td>
              <td class="text-end">
                <input type="text" class="form-control form-control-sm text-end nominal-component thousand" data-id="{{ $item->id }}" data-mapping_komponen="{{ $item->mapping_komponen_pegawai_id }}" value="{{ number_format($item->nominal, 0, ',', '.') }}">
              </td>
              <td>{{ $item->create_by?->mapping_employee_user?->employee?->fullname ?? '' }}</td>
              <td>{{ $item->update_by?->mapping_employee_user?->employee?->fullname ?? '' }}</td>
            </tr>
            @empty
            <tr>
              <td colspan="3" class="text-center">{{ lang('No Data Available') }}</td>
            </tr>
            @endforelse
          </tbody>
        </table>
        <div class="card-footer clearfix py-0">
          @include('_partials.pagination', ['paginator' => $response])
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
