@extends('layouts.layoutMaster')
@section('title', lang('Manage Component'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('page-style')

@endsection

@section('page-script')
<script>
  $('document').ready(function(){
    ajax_remove('.remove', response => location.reload());

    $('.add-component').click(function(){
      $('#componentModal').modal('show');
      $('#title-component').text(`{{ lang('Add Component') }}`);
      $('#componentId').val('');
      $('#nameComponent').val('');
      $('#typeComponent').html('');
      $('#sub_component').val('').trigger('change');
      $('#persentaseComponent').val('');
      $('#descComponent').val('');
      $('#orderComponent').val('');
      $('.btn-component').html(`{{ lang('Add') }}`);
      $('.btn-component').removeClass('btn-warning');
      $('.btn-component').addClass('btn-success');
    });

    $('.edit-component').click(function(){
      let selectedPegawai = $(this).data('mapping_komponen_pegawai');
      // Parse jika perlu
      if (typeof selectedPegawai === 'string') {
        try {
          selectedPegawai = JSON.parse(selectedPegawai);
        } catch (e) {
          selectedPegawai = [];
        }
      }

      $('#componentModal').modal('show');
      $('#title-component').text(`{{ lang('Edit Component') }}`);
      $('#componentId').val($(this).data('id'));
      $('#nameComponent').val($(this).data('nama_komponen'));
      $('#typeComponent').html(`<option value="${$(this).data('tipe_gaji_id')}">${$(this).data('tipe_gaji_nama')}</option>`);
      $('#persentaseComponent').val($(this).data('persentase'));
      $('#descComponent').val($(this).data('keterangan'));
      $('#orderComponent').val($(this).data('order'));
      $('#sub_component').val($(this).data('sub_komponen').split(',')).trigger('change');
      // Kosongkan Select2
      $('#employeesComponent').empty();

      // Inject opsi terpilih secara manual agar Select2 bisa menampilkan
      selectedPegawai.forEach(item => {
        const option = new Option(item.text, item.id, true, true); // selected = true
        $('#employeesComponent').append(option);
      });

      $('#employeesComponent').trigger('change');
      $('.btn-component').html(`{{ lang('Update') }}`);
      $('.btn-component').removeClass('btn-success');
      $('.btn-component').addClass('btn-warning');
    });

    $('#typeComponent').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#componentModal',
      url: "{{ config('api.payroll') }}" + '/tipe-gaji?order=asc&sort=id',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.nama,
        }
      })
    }));

    $('#employeesComponent').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#componentModal',
      url: "{{ config('api.ema') }}" + '/employees?include=mapping_employee_user.user&active_status=true',
      callback: (response) => response.data.map(function(item) {
        console.log(item);
        return {
            id: item.mapping_employee_user.employee_identity_number,
            text: item.fullname,
        }
      })
    }));

    $("#sub_component").select2({
      placeholder: 'Select Sub Component',
      dropdownParent: '#componentModal',
      allowClear: true,
      tags: true,
      tokenSeparators: [',', ' '],
      closeOnSelect: false,
      createTag: function (params) {
        return {
          id: params.term,
          text: params.term,
          newOption: true
        }
      },
    });

    $('#form-component').submit(function(event){
      event.preventDefault();
      const form = $(this);
      const formComponent = new FormData();
      formComponent.append('id', $('#componentId').val() ?? "");
      formComponent.append('nama', $('#nameComponent').val());
      formComponent.append('tipe_gaji_id', $('#typeComponent').val());
      formComponent.append('sub_komponen', $('#sub_component').val() ?? []);
      formComponent.append('employees', $('#employeesComponent').val() ?? []);
      formComponent.append('persentase', $('#persentaseComponent').val());
      formComponent.append('keterangan', $('#descComponent').val() ?? "");
      formComponent.append('order', $('#orderComponent').val() ?? "");
      Swal.fire({
        title: 'Please Wait !',
        html: 'Saving data...',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
          Swal.showLoading();
        },
      });
      $.ajax({
        url: "{{ config('api.payroll') }}" + '/komponen-gaji',
        type: 'POST',
        data: formComponent,
        processData: false,
        contentType: false,
        success: function(response){
          Swal.close();
          if ($('#componentId').val()){
            Swal.fire({
              position: "center",
              icon: "success",
              title: response.message,
              showConfirmButton: false,
              timer: 1500
            });
            location.reload();
          } else {
            Swal.fire({
              title: "Add More Component?",
              icon: "info",
              showCancelButton: true,
              confirmButtonColor: "#3085d6",
              cancelButtonColor: "#d33",
              confirmButtonText: "Yes"
            }).then((result) => {
              if (result.isConfirmed) {
                $('#componentModal').modal('show');
                $('#componentId').val('');
                $('#componentName').val('');
                $('#typeComponent').html('');
                $('#persentaseComponent').val('');
                $('#descComponent').val('');
              } else {
                $('#componentModal').modal('hide');
                location.reload();
              }
            });
          }
        },
        error: function(response){
          Swal.close();
          $.each((JSON.parse(response.responseText).data), function(i, e) {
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

    $('.order-up').click(function(){
      let element = $(this);
      let id = $(this).data('id');
      let order = $(this).data('order');
      let nama = $(this).data('nama');
      let tipe_gaji_id = $(this).data('tipe_gaji_id');
      loading();
      $.ajax({
        url: "{{ config('api.payroll') }}" + '/komponen-gaji',
        type: 'POST',
        data: {
          id: id,
          nama: nama,
          tipe_gaji_id: tipe_gaji_id,
          order: order - 1
        },
        success: function(response){
          let id_prev = $(element).closest('tr').prev().find('.order-up').data('id');
          let order = $(element).closest('tr').prev().find('.order-up').data('order');
          let nama = $(element).closest('tr').prev().find('.order-up').data('nama');
          let tipe_gaji_id = $(element).closest('tr').prev().find('.order-up').data('tipe_gaji_id');
          $.ajax({
            url: "{{ config('api.payroll') }}" + '/komponen-gaji',
            type: 'POST',
            data: {
              id: id_prev,
              nama: nama,
              tipe_gaji_id: tipe_gaji_id,
              order: order + 1
            },
            success: function(response){
              Swal.close();
              toastr.success('Order Successfully Move Up');
              location.reload();
            }
          });
        }
      });
    });

    $('.order-down').click(function(){
      let element = $(this);
      let id = $(this).data('id');
      let order = $(this).data('order');
      let nama = $(this).data('nama');
      let tipe_gaji_id = $(this).data('tipe_gaji_id');
      loading();
      $.ajax({
        url: "{{ config('api.payroll') }}" + '/komponen-gaji',
        type: 'POST',
        data: {
          id: id,
          nama: nama,
          tipe_gaji_id: tipe_gaji_id,
          order: order + 1
        },
        success: function(response){
          let id_next = $(element).closest('tr').next().find('.order-down').data('id');
          let order = $(element).closest('tr').next().find('.order-down').data('order');
          let nama = $(element).closest('tr').next().find('.order-down').data('nama');
          let tipe_gaji_id = $(element).closest('tr').next().find('.order-down').data('tipe_gaji_id');
          if (order == 1) {
            Swal.close();
            toastr.error('Data Order in the first position');
          } else {
            $.ajax({
              url: "{{ config('api.payroll') }}" + '/komponen-gaji',
              type: 'POST',
              data: {
                id: id_next,
                nama: nama,
                tipe_gaji_id: tipe_gaji_id,
                order: order - 1
              },
              success: function(response){
                Swal.close();
                toastr.success('Order Successfully Move Down');
                location.reload();
              },
              error: function(response){
                Swal.close();
                toastr.error('Data Order in the last position');
              }
            });
          }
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
    <li class="breadcrumb-item active">{{ lang('Payroll Component') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <div>
      <h5>{{ lang('Manage Component') }}</h5>
    </div>
    @permission('payroll.komponen-gaji.store')
      <div>
        <button class="btn btn-sm btn-success add-component"><i class="fas fa-plus"></i> {{ lang('Add Data') }}</button>
        <button class="btn btn-sm btn-outline-success import-component"><i class="fa-solid fa-file-import"></i> {{ lang('export') }}</button>
      </div>
    @endpermission
  </div>
  <div class="card-datatable">
    <div class="table-responsive">
      <table class="table table-sm table-hover table-striped table-bordered" id="table-component">
        <thead class="table-dark">
          <tr class="text-center">
            <th style="width: 7%;">{{ lang('Order') }}</th>
            <th>{{ lang('Name Component') }}</th>
            <th>{{ lang('Type Component') }}</th>
            <th>{{ lang('Persentase'.' '.'(%)') }}</th>
            <th>{{ lang('Desc') }}</th>
            <th>{{ lang('Action') }}</th>
          </tr>
        </thead>
        <tbody>
          @php
              $total_mapping = 0;
          @endphp
          @foreach ($response->data as $item)
          @php
              $total_mapping = count($item->mapping_komponen_pegawai);
          @endphp
          <tr>
            <td>
              {{ $item->order}}
              @permission('payroll.komponen-gaji.store')
                <button class="btn px-1 order-up {{ $item->order == 1 ? 'disabled' : '' }}"
                  data-id="{{ $item->id }}"
                  data-order="{{ $item->order }}"
                  data-nama="{{ $item->nama }}"
                  data-tipe_gaji_id="{{ $item->tipe_gaji_id }}">
                    <i class="text-info fa-solid fa-caret-up"></i>
                </button>
                <button class="btn px-1 order-down {{ $item->order >= $response->total ? 'disabled' : '' }}"
                  data-id="{{ $item->id }}"
                  data-order="{{ $item->order }}"
                  data-nama="{{ $item->nama }}"
                  data-tipe_gaji_id="{{ $item->tipe_gaji_id }}">
                  <i class="text-info fa-solid fa-caret-down"></i>
                </button>
              @endpermission
            </td>
            <td>{{ $item->nama ?? '-' }}</td>
            <td>{{ $item->tipe_gaji->nama ?? '-' }}</td>
            <td>{{ $item->persentase }}</td>
            <td>{{ $item->keterangan }}</td>
            <td class="text-center">
              <a class="btn" href="{{ route('payroll.configuration.component-history'). '?komponen_gaji_id=' . $item->id . '&komponen_name=' . $item->nama }}">
                <i class="text-info fa-solid fa-info-circle"></i>
                <span class="badge bg-danger rounded-pill badge-notifications hide">{{ $total_mapping ?? 0 }}</span>
              </a>
              @php
                  $sub_komponen = $item->sub_komponen_gaji ? $item->sub_komponen_gaji : [];
                  $sub_komponen_names = array_map(function($sub) {
                      return $sub->nama;
                  }, $sub_komponen);
                  $sub_komponen_names = implode(',', $sub_komponen_names);

                  $pegawaiList = collect($item->mapping_komponen_pegawai)->map(function ($pegawai) {
                    return [
                        'id' => $pegawai->employee_identity_number,
                        'text' => $pegawai->employee->fullname ?? ''
                    ];
                  });

              @endphp
              @permission('payroll.komponen-gaji.store')
                <button class="btn px-0 edit-component"
                  data-bs-toggle="tooltip"
                  data-id="{{ $item->id }}"
                  data-nama_komponen="{{ $item->nama }}"
                  data-tipe_gaji_id="{{ $item->tipe_gaji_id }}"
                  data-tipe_gaji_nama="{{ $item->tipe_gaji->nama }}"
                  data-persentase="{{ $item->persentase }}"
                  data-keterangan="{!! $item->keterangan !!}"
                  data-order="{{ $item->order }}"
                  data-sub_komponen="{{ $sub_komponen_names }}"
                  data-mapping_komponen_pegawai="{{ $pegawaiList }}"
                  title="{{ lang('Edit Component') }}">
                    <i class="text-warning fa-solid fa-pen-to-square"></i>
                </button>
              @endpermission
              @permission('payroll.komponen-gaji.destroy')
                <button class="btn remove" data-url="{{ api_url('payroll', '/komponen-gaji/' . $item->id) }}" data-bs-toggle="tooltip" title="{{ lang('Delete Component') }}"><i class="text-danger fa-solid fa-trash"></i></button>
              @endpermission
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  <div class="card-footer">
      @include('_partials.pagination', ['paginator' => $response])
  </div>
</div>

<div class="modal fade" id="componentModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-component"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-component">
        @csrf
        <div class="modal-body">
          <input type="hidden" id="componentId" name="id">
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Name Component') }}</label>
            <input class="form-control" name="nama" type="text" id="nameComponent">
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Type Component') }}</label>
            <select class="form-select" name="tipe_gaji_id" id="typeComponent"></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Sub Component') }}</label>
            <select class="form-select" multiple name="sub_komponen[]" id="sub_component">
              <option value="">{{ lang('Select Sub Component') }}</option>
              <option value="employment_rank_id">Employment Rank</option>
              <option value="lama_kerja">Work Duration</option>
              <option value="posisi_id">Position</option>
              <option value="status_kepegawaian_id">Employment Status</option>
              <option value="jenjang_pendidikan_id">Education Level</option>
              <option value="jabatan_fungsional_id">Functional Position</option>
            </select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Employees') }}</label>
            <select class="form-select" multiple name="employees[]" id="employeesComponent"></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Persentase'.' '.'(%)') }}</label>
            <input class="form-control" type="number" name="persentase" id="persentaseComponent">
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Description') }}</label>
            <textarea class="form-control" name="keterangan" id="descComponent"></textarea>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Order') }}</label>
            <input class="form-control" type="number" name="order" id="orderComponent">
            <span class="invalid-feedback"></span>
          </div>
        </div>
        <div class="modal-footer justify-content-center">
          <button class="btn btn-sm btn-component" type="submit"></button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="componentImportModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-import"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formImportSalary">
        @csrf
        <div class="modal-body">
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Import File') }}</label>
            <input class="form-control" type="file" name="" id="import">
            <span class="invalid-feedback"></span>
          </div>
          <div class="text-center">
            <button class="btn btn-sm btn-import" type="submit"></button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
