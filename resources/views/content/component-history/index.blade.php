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
        url: "{{ config('api.ema') }}" + '/employees?position_category_id=11&active_status=true',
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
          url: "{{ config('api.payroll') }}" + '/riwayat-mapping-komponen-pegawai',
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

      $('.switch-status').click(function(){
        $.ajax({
          url: $(this).data('url'),
          type: 'POST',
          success: function(response) {
            Swal.fire({
              icon: 'success',
              title: 'Success',
              text: response.message,
              showConfirmButton: false,
              timer: 1500
            });
            location.reload();
          },
          error: function(xhr) {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: xhr.responseJSON.message || 'An error occurred while updating the status.',
              showConfirmButton: true,
            });
            location.reload();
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
      <a href="javascript:void(0);">{{ lang('Financial Employees') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Financial Configuration') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('payroll.configuration.manage-component') }}">{{ lang('Payroll Component') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('History Employees').' '.request('komponen_name')}}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
        <h5>
            {{ lang('History Employees').' '.request('komponen_name')}}
        </h5>
    </div>
    <div>
      <button class="btn btn-primary" id="addHistoryButton">{{ lang('Add Employee') }}</button>
    </div>
  </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover table-striped table-bordered ">
          <thead class="table-dark">
            <tr>
              <th>{{ lang('Employee') }}</th>
              <th>{{ lang('Nominal') }}</th>
              <th>{{ lang('Active') }}</th>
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
              <td>
                <label class="switch">
                  <input type="checkbox" class="switch-input switch-status" data-url="{{ api_url('payroll', '/update-active-status/' . $item->id) }}" {{ $item->is_active == 1 ? 'checked' : '' }}>
                  <span class="switch-toggle-slider">
                  </span>
                  <span class="switch-label">&nbsp;</span>
                </label>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="text-center">{{ lang('No Data Available') }}</td>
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

<div class="modal fade" id="" data-bs-backdrop="static">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="mb-0 pe-2">{{ lang('Add Employee') }}</h5>
        <span data-bs-toggle="tooltip" title="Ini untuk pegawai yang tidak terdaftar secara permanent diaplikasi kepegawaian(EMA)"><i class="fa-solid fa-circle-info"></i></span>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="form-employmentComponent">
          @csrf
          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="employmentNominal">{{ lang('Nominal') }}</label>
                <input type="text" class="form-control thousand" id="employmentNominal" name="nominal">
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="employmentRank">{{ lang('Rank') }} <span class="text-danger">*</span></label>
                <select class="form-select" name="golongan" id="employmentRank"></select>
                <div class="invalid-feedback"></div>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="employmentPositionCategory"></select>
              </div>
              <div class="mb-3">
                <label class="form-label" for="employmentPosition">{{ lang('Position') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="employmentPosition" name="jabatan"></select>
                <div class="invalid-feedback"></div>
              </div>
              <div class="mb-3">
                <label for="employmentBankName">{{ lang('Bank Name') }} <span class="text-danger">*</span></label>
                <select class="form-select" name="bank" id="employmentBankName"></select>
                <div class="invalid-feedback"></div>
              </div>
              <div class="mb-3">
                <label for="employmentAccountNumber">{{ lang('Account Number') }} <span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="no_rekening">
                <div class="invalid-feedback"></div>
              </div>
            </div>
          </div>
          <div class="text-center">
            <button type="submit" class="btn btn-sm btn-primary">{{ lang('Add') }}</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
