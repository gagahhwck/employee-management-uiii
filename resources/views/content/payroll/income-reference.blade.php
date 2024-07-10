@extends('layouts/layoutMaster')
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
    ajax_submit('#form-pendapatan', response => location.reload());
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
        url: apiUrl + '/pendapatan-import',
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

    $('#tipe_pendapatan_id').select2(data_select2({
      placeholder: 'Select Type Income',
      dropdownParent: '#modal-pendapatan',
      url: apiUrl + '/tipe-pendapatan',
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
      url: apiUrl + '/06142ac7337f51ef376672a4ffc45338',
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
      url: apiUrl + '/b26a98ce2dcf27a19d94ffc201d1b328',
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
      url: apiUrl + '/87db2096cef82b7759f23a7961a01962',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.name,
        }
      })
    }));

    $('#jabatan_fungsional_id').select2(data_select2({
      placeholder: 'Select Employment Rank',
      dropdownParent: '#modal-pendapatan',
      url: apiUrl + '/79663a73db8d080be13ee387c057585d',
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
      url: apiUrl + '/positions',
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
      url: apiUrl + '/positions',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.detail_name,
        }
      })
    }));

    $('#filter').change(function(){
      $('#filter').submit();
    });

    $('#component-name').select2(data_select2({
      placeholder: 'Select Component',
      dropdownParent: '#modal-filter',
      url: apiUrl + '/komponen-gaji',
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
      url: apiUrl + '/06142ac7337f51ef376672a4ffc45338',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.rankid,
            text: item.rankgroup.replace('Gol. ', ''),
        }
      })
    }));

    $('#employee-rank').change(function() {
        $("#employee_rank").val($("#employee-rank :selected").text());
        $("#filter").submit();
    });

    $('#employee-education').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#modal-filter',
      url: apiUrl + '/pendapatan',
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
      url: apiUrl + '/tipe-pendapatan',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.nama,
        }
      })
    }));

    $("#income-type").change(function() {
        $("#incomeType").val($("#income-type :selected").text());
        $("#filter").submit();
    });

    $('#position-type').select2(data_select2({
      placeholder: 'Select Position',
      dropdownParent: '#modal-filter',
      url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.positionid,
            text: item.name,
        }
      })
    }));

    $('#position-type').change(function() {
        $("#positionType").val($("#position-type :selected").text());
        $("#filter").submit();
    });

    $('#employment-status').select2(data_select2({
      placeholder: 'Select Employment',
      dropdownParent: '#modal-filter',
      url: apiUrl + '/b26a98ce2dcf27a19d94ffc201d1b328/0/0/1/0',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.name,
        }
      })
    }));

    $('#employment-status').change(function() {
        $("#employment_status").val($("#employment-status :selected").text());
        $("#filter").submit();
    });

    $('#employment-education').select2(data_select2({
      placeholder: 'Select Educational level',
      dropdownParent: '#modal-filter',
      url: apiUrl + '/87db2096cef82b7759f23a7961a01962',
      callback: (response) => response.Data.map(function(item) {
        return {
            id: item.id,
            text: item.name,
        }
      })
    }));

    $('#employment-education').change(function() {
        $("#employmentEducation").val($("#employment-education :selected").text());
        $("#filter").submit();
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
      <a href="javascript:void(0);">{{ lang('Employee Payroll') }}</a>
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

            @permission('pendapatan-store')
              <button type="button" class="btn btn-sm btn-dark" data-bs-toggle="dropdown">
                  <i class="bx bx-menu"></i>
              </button>
              <div class="dropdown-menu dropdown-menu-end">
                <button class="dropdown-item add-pendapatan" type="button"><i class="fas fa-plus"></i> {{ lang('Add Data') }}</button>
                <button class="dropdown-item import-pendapatan" type="button"><i class="fa-solid fa-file-import"></i> {{ lang('Import') }}</button>
                <button class="dropdown-item filter-pendapatan" type="button"><i class="fa-solid fa-filter"></i> {{ lang('Filters') }}</button>
                <a class="dropdown-item" href="{{ route('payroll.income-reference') }}"><i class="fa-solid fa-rotate"></i>{{ lang('Refresh') }}</a>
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
            <th>{{ lang('No') }}</th>
            <th class="align-middle py-2">
              <a class="th-link" href="#" data-sort="nama">{{ lang('Name Income') }}</a>
            </th>
            <th class="align-middle py-2">
              <a class="th-link" href="#" data-sort="posisi">{{ lang('Position') }}</a>
            </th>
            <th class="align-middle py-2">
              <a class="th-link" href="#" data-sort="employment_rank">{{ lang('Employment Rank') }}</a>
            </th>
            <th class="align-middle py-2">
              <a class="th-link" href="#" data-sort="status_kepegawaian">{{ lang('Employment Status') }}</a>
            </th>
            <th class="align-middle py-2">
              <a class="th-link" href="#" data-sort="tipe_pendapatan">{{ lang('Type Income') }}</a>
            </th>
            <th class="align-middle py-2">
              <a class="th-link" href="#" data-sort="lama_kerja">{{ lang('Long Time Working') }}</a>
            </th>
            <th class="align-middle py-2">
              <a class="th-link" href="#" data-sort="nominal">{{ lang('Nominal') }}</a>
            </th>
            <th class="align-middle py-2">
              <a class="th-link" href="#" data-sort="jenjang_pendidikan">{{ lang('Educational Level') }}</a>
            </th>
            <th class="align-middle py-2">
              <a class="th-link" href="#" data-sort="jabatan_fungsional">{{ lang('Functional Rank') }}</a>
            </th>
            <th class="align-middle py-2">{{ lang('Action') }}</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($response->data as $item)
            <tr>
              <td class="text-center">{{ no($response,$loop) }}</td>
              <td>{{ $item->nama }}</td>
              <td>{{ $item->posisi }}</td>
              <td>{{ $item->employment_rank ? str_replace('Gol. ','',$item->employment_rank) :  '-' }}</td>
              <td>{{ $item->status_kepegawaian }}</td>
              <td>{{ $item->tipe_pendapatan }}</td>
              <td>{{ $item->lama_kerja .' '. lang('Year')}}</td>
              <td>{{ number_format($item->nominal, 0, ',','.') }}</td>
              <td>{{ $item->jenjang_pendidikan }}</td>
              <td>{{ $item->jabatan_fungsional }}</td>
              <td>
                @permission('pendapatan-store')
                  <button class="btn px-1 edit-pendapatan"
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
                    data-lama_kerja="{{ $item->lama_kerja }}"
                    data-nominal="{{ number_format($item->nominal, 0, ',','.') }}"
                    data-keterangan="{!! $item->keterangan !!}"
                    title="{{ lang('Edit Income') }}"
                  >
                    <i class="text-warning fa-solid fa-pen-to-square"></i>
                  </button>
                @endpermission
                @permission('pendapatan-delete')
                  <button class="btn remove p-2" data-url="{{ api_url('/pendapatan/' . $item->id) }}" data-bs-toggle="tooltip" title="{{ lang('Delete Component') }}"><i class="text-danger fa-solid fa-trash"></i></button>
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

<div class="modal fade" id="modal-filter" data-bs-backdrop="static">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5>{{ lang('Filters') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="filter">
          <div class="row">
            <div class="col-md-6">
                <select class="form-select" name="filters[pendapatan.nama]" id="component-name">
                  @if (isset(request()->filters['pendapatan.nama']) && request()->filters['pendapatan.nama'])
                    <option value="{{ request()->filters['pendapatan.nama'] }}" selected>{{ request()->filters['pendapatan.nama'] }}</option>
                  @endif
                </select>
                <select class="form-select" name="filters[posisi_id]" id="position-type">
                  @if (isset(request()->filters['posisi_id']) && request()->filters['posisi_id'])
                    <option value="{{ request()->filters['posisi_id'] }}" selected>{{ request('position_type') }}</option>
                  @endif
                </select>
                <input type="hidden" name="position_type" id="positionType" value="{{ request('position_type') }}">
                <select class="form-select" name="filters[employment_rank_id]" id="employee-rank">
                  @if (isset(request()->filters['employment_rank_id']) && request()->filters['employment_rank_id'])
                    <option value="{{ request()->filters['employment_rank_id'] }}" selected>{{ request('employee_rank') }}</option>
                  @endif
                </select>
                <input type="hidden" name="employee_rank" id="employee_rank" value="{{ request('employee_rank') }}">
                <select class="form-select" name="filters[status_kepegawaian_id]" id="employment-status">
                  @if (isset(request()->filters['status_kepegawaian_id']) && request()->filters['status_kepegawaian_id'])
                    <option value="{{ request()->filters['status_kepegawaian_id'] }}" selected>{{ request('employment_status') }}</option>
                  @endif
                </select>
                <input type="hidden" name="employment_status" id="employment_status" value="{{ request('employment_status') }}">
            </div>
            <div class="col-md-6">
              <select class="form-select" name="filters[tipe_pendapatan_id]" id="income-type">
                @if (isset(request()->filters['tipe_pendapatan_id']) && request()->filters['tipe_pendapatan_id'])
                  <option value="{{ request()->filters['tipe_pendapatan_id'] }}" selected>{{ request('income_type') }}</option>
                @endif
              </select>
              <input type="hidden" name="income_type" id="incomeType" value="{{ request('income_type') }}">
              <select class="form-select" name="filters[lama_kerja]" id="long-work">
                <option value="">{{ lang('Select Year') }}</option>
                @if (isset(request()->filters['lama_kerja']) && request()->filters['lama_kerja'])
                  <option value="{{ request()->filters['lama_kerja'] }}" selected>{{ request()->filters['lama_kerja'] }}</option>
                @endif
              </select>
              <select class="form-select" name="filters[jenjang_pendidikan_id]" id="employment-education">
                @if (isset(request()->filters['jenjang_pendidikan_id']) && request()->filters['jenjang_pendidikan_id'])
                  <option value="{{ request()->filters['jenjang_pendidikan_id'] }}" selected>{{ request('employment_education') }}</option>
                @endif
              </select>
              <input type="hidden" name="employment_education" id="employmentEducation" value="{{ request('employment_education') }}">
            </div>
          </div>
        </form>
      </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modal-pendapatan" data-bs-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-pendapatan"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-pendapatan" action="{{ api_url('/pendapatan') }}" method="POST">
        @csrf
        <div class="modal-body">
          <input type="hidden" id="id_pendapatan" name="id">
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Income Name') }} <span class="text-danger">*</span></label>
            <input class="form-control" name="nama" type="text" id="nama_pendapatan">
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Position') }}</label>
            <select class="form-select" name="position_id" id="position_id"></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Employment Rank') }}</label>
            <select class="form-select" name="employment_rank_id" id="employment_rank_id"></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Employment Status') }}</label>
            <select class="form-select" name="status_kepegawaian_id" id="status_kepegawaian_id"></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Educational Level') }}</label>
            <select class="form-select" name="jenjang_pendidikan_id" id="jenjang_pendidikan_id"></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Functional Rank') }}</label>
            <select class="form-select" name="jabatan_fungsional_id" id="jabatan_fungsional_id"></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Type Income') }}</label>
            <select class="form-select" name="tipe_pendapatan_id" id="tipe_pendapatan_id"></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Long Time Working') .' (Year)' }}</label>
            <input class="form-control" type="number" name="lama_kerja" id="lama_kerja" placeholder="{{ lang('Long Time Working') }}">
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Nominal') }}</label>
            <input class="form-control thousand" type="text" name="nominal" id="nominal" placeholder="{{ lang('Nominal') }}">
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Description') }}</label>
            <textarea class="form-control" name="keterangan" id="keterangan"></textarea>
            <span class="invalid-feedback"></span>
          </div>
        </div>
        <div class="modal-footer justify-content-center">
          <button class="btn btn-sm btn-pendapatan" type="submit"></button>
        </div>
      </form>
    </div>
  </div>
</div>

@include('content.payroll.modals.import-pendapatan')
@endsection
