@extends('layouts.layoutMaster')
@section('title', lang('Income Reference Management'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">

@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>
@endsection

@section('page-style')

@endsection

@section('page-script')
<script>
  sort_table();
  $('document').ready(function(){
    ajax_remove('.remove', response => location.reload());
    // ajax_submit('#form-pendapatan', response => location.reload());
    $.each($('.thousand'), function (key, item) {
        new Cleave(item, {numeral: true, numeralDecimalMark: ',', delimiter: '.'});
    });

    $('.add-pendapatan').click(function(){
      $('#modal-pendapatan').modal('show');
      $('#title-pendapatan').text(`{{ lang('Add Income References') }}`);
      $('#id_pendapatan').val('');
      $('#nama_pendapatan').val('');
      $('#position_id').val('');
      $('#employment_rank_id').val('');
      $('#tipe_pendapatan_id').html('');
      $('#lama_kerja').val('');
      $('#nominal').val('');
      $('#keterangan').val('');
      $('.btn-pendapatan').html(`{{ lang('Add') }}`);
      $('.btn-pendapatan').removeClass('btn-warning');
      $('.btn-pendapatan').addClass('btn-success');
    });

    $('.edit-pendapatan').click(function(){
      $('#modal-pendapatan').modal('show');
      $('#title-pendapatan').text(`{{ lang('Edit Income References') }}`);
      $('#title-pendapatan').text(`{{ lang('Add Income References') }}`);
      $('#id_pendapatan').val($(this).data('id'));
      $('#nama_pendapatan').val($(this).data('nama'));
      $('#position_id').html('<option value="'+$(this).data('position_id')+'" selected>'+$(this).data('position')+'</option>');
      $('#employment_rank_id').html('<option value="'+$(this).data('employment_rank_id')+'" selected>'+$(this).data('employment_rank')+'</option>');
      $('#status_kepegawaian_id').html('<option value="'+$(this).data('status_kepegawaian_id')+'" selected>'+$(this).data('status_kepegawaian')+'</option>');
      $('#jenjang_pendidikan_id').html('<option value="'+$(this).data('jenjang_pendidikan_id')+'" selected>'+$(this).data('jenjang_pendidikan')+'</option>');
      $('#jabatan_fungsional_id').html('<option value="'+$(this).data('jabatan_fungsional_id')+'" selected>'+$(this).data('jabatan_fungsional')+'</option>');
      $('#tipe_pendapatan_id').html('<option value="'+$(this).data('tipe_pendapatan_id')+'" selected>'+$(this).data('tipe_pendapatan')+'</option>');
      $('#lama_kerja').val($(this).data('lama_kerja'));
      $('#nominal').val($(this).data('nominal'));
      $('#keterangan').val($(this).data('keterangan'));
      $('.btn-pendapatan').html(`{{ lang('Update') }}`);
      $('.btn-pendapatan').removeClass('btn-success');
      $('.btn-pendapatan').addClass('btn-warning');
    });

    $('.import-pendapatan').click(function(){
      $('#pendapatanImportModal').modal('show');
      $('#title-import').text(`{{ lang('Import Income References') }}`);
      $('#position_import_id').html('');
      $('#import').val('');
      $('.btn-import').html(`{{ lang('Import') }}`);
      $('.btn-import').addClass('btn-success');
    });

    $('.filter-pendapatan').click(function(){
      $('#modal-filter').modal('show');
    });

    $('#form-import-pendapatan').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const formDataImport = new FormData();
      formDataImport.append('posisi_id', $('#position_import_id').val());
      formDataImport.append('file_import', $('#import')[0].files[0]);
      Swal.fire({
        title: 'Please Wait !',
        html: 'Importing Data...',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
            Swal.showLoading();
        },
      });
      $.ajax({
        url: "{{ config('api.payroll') }}" + '/pendapatan-import',
        type: 'POST',
        data: formDataImport,
        contentType: false,
        processData: false,
        success: function(response){
          let errorHtml = 'error log<br><ul>';
          $.each(response.errors, function(key, item){
            errorHtml += `<li>sheet: ${item.sheet}, row: ${item.row}, is error: ${item.message}</li>`;
          });
          errorHtml += '</ul>';
          Swal.close();
          Swal.fire({
            icon: 'success',
            title: 'Success',
            text: response.message,
            html: errorHtml,
          }).then((result) => {
            location.reload();
          });
        },
        error: function(response){
          Swal.close();
          Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: JSON.parse(response.responseText).message,
          });
        }
      });
    });

    $('#form-pendapatan').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const formData = new FormData();
      formData.append('id', $('#id_pendapatan').val() ?? '');
      formData.append('employment_rank_id', $('#employment_rank_id').val() ?? '');
      formData.append('tipe_pendapatan_id', $('#tipe_pendapatan_id').val());
      formData.append('lama_kerja', $('#lama_kerja').val());
      formData.append('keterangan', $('#nama_pendapatan').val() ?? '');
      formData.append('nominal', $('#nominal').val().replace(/\./g, ''));
      formData.append('nama', $('#nama_pendapatan').val() ?? '');
      formData.append('status_kepegawaian_id', $('#status_kepegawaian_id').val() ?? '');
      formData.append('posisi_id', $('#position_id').val() ?? '');
      formData.append('jabatan_fungsional_id', $('#jabatan_fungsional_id').val() ?? '');
      formData.append('jenjang_pendidikan_id', $('#jenjang_pendidikan_id').val() ?? '');
      loading();
      $.ajax({
        url: "{{ config('api.payroll') }}" + '/pendapatan',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response){
          $('#modal-pendapatan').modal('hide');
          Swal.fire({
            icon: 'success',
            title: 'Success',
            text: response.message,
          });
          location.reload();
        },
        error: function(response){
          Swal.close();
          $.each((JSON.parse(response.responseText).errors), function(i, e) {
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
      });
    });

    $('.nominal-income').change(function(e) {
      e.preventDefault();
      const value = $(this).val().replace(/\./g, '');
      $(this).val(new Intl.NumberFormat('id-ID', { style: 'decimal', minimumFractionDigits: 0 }).format(value));
      const formNominal = new FormData();
      formNominal.append('nominal', value);
      formNominal.append('tipe_pendapatan_id', $(this).data('tipe_pendapatan_id'));
      formNominal.append('id', $(this).data('id'));
      formNominal.append('lama_kerja', $(this).data('period'));
      $.ajax({
        url: "{{ config('api.payroll') }}" + '/pendapatan',
        type: 'POST',
        data: formNominal,
        contentType: false,
        processData: false,
        success: function(response) {
          toastr.success(response.message);
        },
        error: function(response) {
          toastr.error(JSON.parse(response.responseText).message);
        }
      });

    });

    $('#tipe_pendapatan_id').select2(data_select2({
      placeholder: 'Select Type Income',
      dropdownParent: '#modal-pendapatan',
      url: "{{ config('api.payroll') }}" + '/tipe-pendapatan',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.nama,
        }
      })
    }));

    $('#employment_rank_id').select2(data_select2({
      placeholder: 'Select Employment Rank',
      dropdownParent: '#modal-pendapatan',
      url: "{{ config('api.ema') }}" + '/06142ac7337f51ef376672a4ffc45338',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.rankid,
            text: item.rankgroup.replace('Gol. ', '') + ' - ' + item.rankname,
        }
      })
    }));

    $('#status_kepegawaian_id').select2(data_select2({
      placeholder: 'Select Employment Status',
      dropdownParent: '#modal-pendapatan',
      url: "{{ config('api.ema') }}" + '/b26a98ce2dcf27a19d94ffc201d1b328',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.name,
        }
      })
    }));

    $('#jenjang_pendidikan_id').select2(data_select2({
      placeholder: 'Select Educational Level',
      dropdownParent: '#modal-pendapatan',
      url: "{{ config('api.ema') }}" + '/87db2096cef82b7759f23a7961a01962',
      callback: (response) => response.Data.map(function(item) {
        return {
            id: item.id,
            text: item.name + ' - ' + item.acronim,
        }
      })
    }));

    $('#jabatan_fungsional_id').select2(data_select2({
      placeholder: 'Select Employment Rank',
      dropdownParent: '#modal-pendapatan',
      url: "{{ config('api.ema') }}" + '/79663a73db8d080be13ee387c057585d',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.name,
        }
      })
    }));

    $('#position_import_id').select2(data_select2({
      placeholder: 'Select Position',
      dropdownParent: '#pendapatanImportModal',
      url: "{{ config('api.ema') }}" + '/positions',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.detail_name,
        }
      })
    }));

    $('#position_id').select2(data_select2({
      placeholder: 'Select Position',
      dropdownParent: '#modal-pendapatan',
      url: "{{ config('api.ema') }}" + '/positions?filters[active_status]=1',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.detail_name,
        }
      })
    }));

    $('#component-name').select2(data_select2({
      placeholder: 'Select Component',
      dropdownParent: '#modal-filter',
      url: "{{ config('api.payroll') }}" + '/komponen-gaji',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.nama,
            text: item.nama,
        }
      })
    }));

    $('#employee-rank').select2(data_select2({
      placeholder: 'Select Rank',
      dropdownParent: '#modal-filter',
      url: "{{ config('api.ema') }}" + '/06142ac7337f51ef376672a4ffc45338',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.rankid,
            text: item.rankgroup.replace('Gol. ', ''),
        }
      })
    }));

    $('#employee-rank').change(function() {
        $("#employee_rank").val($("#employee-rank :selected").text());
    });

    $('#employee-education').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#modal-filter',
      url: "{{ config('api.payroll') }}" + '/pendapatan',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.name,
        }
      })
    }));

    for (let i = 1; i <= 30; i++) {
      $('#long-work').append(`<option value="${i}">${i}</option>`);
    }

    $('#income-type').select2(data_select2({
      placeholder: 'Select Income',
      dropdownParent: '#modal-filter',
      url: "{{ config('api.payroll') }}" + '/tipe-pendapatan',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.nama,
        }
      })
    }));

    $("#income-type").change(function() {
        $("#incomeType").val($("#income-type :selected").text());
    });

    $('#position-type').select2(data_select2({
      placeholder: 'Select Position',
      dropdownParent: '#modal-filter',
      url: "{{ config('api.ema') }}" + '/3dc0984f96abc8947f046c225c87e47e',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.positionid,
            text: item.name,
        }
      })
    }));

    $('#position-type').change(function() {
        $("#positionType").val($("#position-type :selected").text());
    });

    $('#employment-status').select2(data_select2({
      placeholder: 'Select Employment',
      dropdownParent: '#modal-filter',
      url: "{{ config('api.ema') }}" + '/b26a98ce2dcf27a19d94ffc201d1b328/0/0/1/0',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.name,
        }
      })
    }));

    $('#employment-status').change(function() {
        $("#employment_status").val($("#employment-status :selected").text());
    });

    $('#employment-education').select2(data_select2({
      placeholder: 'Select Educational level',
      dropdownParent: '#modal-filter',
      url: "{{ config('api.ema') }}" + '/87db2096cef82b7759f23a7961a01962',
      callback: (response) => response.Data.map(function(item) {
        return {
            id: item.id,
            text: item.name + ' - ' + item.acronim,
        }
      })
    }));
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
    <li class="breadcrumb-item active">{{ lang('Income Reference Management') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header">
    <div class="row">
      <div class="col-12 col-md-4 d-flex align-items-center justify-content-center justify-content-md-start gap-2">
        <h5>{{ lang('Income Reference Management') }}</h5>
      </div>
      <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-end gap-2">
        <form>
          <div class="input-group">
            <input type="text" class="form-control" name="q" placeholder="Search ..." value="{{ request()->q }}">
            <button class="btn btn-outline-secondary" type="submit">
                <i class="fas fa-search"></i>
            </button>

            @permission('payroll.pendapatan.store')
              <button type="button" class="btn btn-sm btn-dark" data-bs-toggle="dropdown">
                  <i class="bx bx-menu"></i>
              </button>
              <div class="dropdown-menu dropdown-menu-end">
                <button class="dropdown-item add-pendapatan" type="button"><i class="fas fa-plus"></i> {{ lang('Add Data') }}</button>
                <button class="dropdown-item import-pendapatan" type="button"><i class="fa-solid fa-file-import"></i> {{ lang('Import') }}</button>
                <button class="dropdown-item filter-pendapatan" type="button"><i class="fa-solid fa-filter"></i> {{ lang('Filters') }}</button>
                <a class="dropdown-item" href="{{ route('payroll.configuration.income-reference') }}"><i class="fa-solid fa-rotate"></i>{{ lang('Refresh') }}</a>
              </div>
            @endpermission
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="card-datatable">
    <div class="table-responsive">
      <table class="table table-sm table-hover table-striped" id="table-pendapatan">
        <thead class="table-dark">
          <tr>
            <th class="align-middle py-2">
              <a class="th-link" href="#" data-sort="nama">{{ lang('Name') }}</a>
            </th>
            <th class="align-middle py-2">
              <a class="th-link" href="#" data-sort="posisi">{{ lang('Position') }}</a>
            </th>
            <th class="align-middle py-2">
              <a class="th-link" href="#" data-sort="employment_rank">{{ lang('Emp Rank') }}</a>
            </th>
            <th class="align-middle py-2">
              <a class="th-link" href="#" data-sort="status_kepegawaian">{{ lang('Emp Status') }}</a>
            </th>
            <th class="align-middle py-2">
              <a class="th-link" href="#" data-sort="tipe_pendapatan">{{ lang('Type Income') }}</a>
            </th>
            <th class="align-middle py-2">
              <a class="th-link" href="#" data-sort="lama_kerja">MKG ({{ lang('Year') }})</a>
            </th>
            <th class="align-middle py-2">
              <a class="th-link" href="#" data-sort="nominal">{{ lang('Nominal') }}</a>
            </th>
            <th class="align-middle py-2">
              <a class="th-link" href="#" data-sort="jabatan_fungsional">{{ lang('Func Rank') }}</a>
            </th>
            <th class="align-middle py-2">{{ lang('Action') }}</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($response->data as $item)
            <tr>
              <td>{{ $item->nama ?? '-' }}</td>
              <td>{{ $item->posisi ?? '-' }}</td>
              <td>{{ $item->employment_rank ? str_replace('Gol. ','',$item->employment_rank) :  '-' }}</td>
              <td>{{ $item->status_kepegawaian ?? '-' }}</td>
              <td>{{ $item->tipe_pendapatan ?? '-' }}</td>
              <td class="text-center">{{ $item->lama_kerja ?? '-' }}</td>
              <td>
                @permission('payroll.pendapatan.store')
                    <input type="text" class="form-control thousand text-end nominal-income" data-id="{{ $item->id }}" data-tipe_pendapatan_id="{{ $item->tipe_pendapatan_id }}" data-period="{{ $item->lama_kerja }}" value="{{ number_format($item->nominal, 0, ',', '.') }}">
                @else
                    <input type="text" class="form-control thousand text-end nominal-income" data-id="{{ $item->id }}" data-tipe_pendapatan_id="{{ $item->tipe_pendapatan_id }}" data-period="{{ $item->lama_kerja }}" value="{{ number_format($item->nominal, 0, ',', '.') }}" readonly>
                @endpermission
              </td>
              {{-- <td>{{ $item->jenjang_pendidikan ?? '-' }}</td> --}}
              <td>{{ $item->jabatan_fungsional ?? '-' }}</td>
              <td>
                @permission('payroll.pendapatan.store')
                  <button class="btn px-0 edit-pendapatan"
                    data-bs-toggle="tooltip"
                    data-id="{{ $item->id }}"
                    data-nama="{{ $item->nama }}"
                    data-employment_rank_id="{{ $item->employment_rank_id }}"
                    data-employment_rank="{{ str_replace('Gol. ', '', $item->employment_rank) }}"
                    data-position_id="{{ $item->posisi_id }}"
                    data-position="{{ $item->posisi }}"
                    data-status_kepegawaian_id="{{ $item->status_kepegawaian_id }}"
                    data-status_kepegawaian="{{ $item->status_kepegawaian }}"
                    data-tipe_pendapatan_id="{{ $item->tipe_pendapatan_id }}"
                    data-tipe_pendapatan="{{ $item->tipe_pendapatan }}"
                    data-jenjang_pendidikan_id="{{ $item->jenjang_pendidikan_id }}"
                    data-jenjang_pendidikan="{{ $item->jenjang_pendidikan }}"
                    data-jabatan_fungsional_id="{{ $item->jabatan_fungsional_id }}"
                    data-jabatan_fungsional="{{ $item->jabatan_fungsional }}"
                    data-lama_kerja="{{ $item->lama_kerja }}"
                    data-nominal="{{ number_format($item->nominal, 0, ',','.') }}"
                    data-keterangan="{!! $item->keterangan !!}"
                    title="{{ lang('Edit Income') }}"
                  >
                    <i class="text-warning fa-solid fa-pen-to-square"></i>
                  </button>
                @endpermission
                @permission('payroll.pendapatan.destroy')
                  <button class="btn remove px-1" data-url="{{ api_url('payroll', '/pendapatan/' . $item->id) }}" data-bs-toggle="tooltip" title="{{ lang('Delete Component') }}"><i class="text-danger fa-solid fa-trash"></i></button>
                @endpermission
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="11" class="text-center">{{ lang('Data Not Found') }}</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  <div class="card-footer text-center py-0">
    @include('_partials.pagination', ['paginator' => $response])
  </div>
</div>

@include('content.payroll.modals.filter-pendapatan')

@include('content.payroll.modals.pendapatan-modal')

@include('content.payroll.modals.import-pendapatan')
@endsection
