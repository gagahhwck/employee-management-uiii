@extends('layouts.layoutMaster')

@section('title', lang('Tax Configuration'))

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
<script>
  $(document).ready(function(){
    $('#selectPeriode').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.payroll') }}" + '/periode-penggajian?tax&order=desc&sort=id',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.periode + (item.keterangan ? ' - ' + item.keterangan : `{{ lang('No Description') }}`),
            status: item.status,
            date: item.jadwal_pembayaran,
            status_display: item.status_display
        }
      })
    }));

    $('#selectPeriode').change(function(){
      loading();
      let selectedOption = $(this).select2('data')[0];
      if($(this).val()){
        if (selectedOption.status == 6) {
          Swal.close();
          Swal.fire({
            icon: 'warning',
            title: 'This payroll period proccessing signed',
            text: "redirect to validation page",
            timer: 1500
          });
          location.href = baseUrl + '/pajak-pegawai?periode_penggajian_id=' + selectedOption.id;
        } else if (selectedOption.status == 7) {
          Swal.close();
          Swal.fire({
            icon: 'warning',
            title: 'This payroll period has been finished',
            text: "redirect to homepage",
          });
          $('#selectPeriode').html('');
          location.href = baseUrl + '/penggajian/report-penggajian';
        } else {
          Swal.close();
          $('#resetBtn').removeClass('disabled');
          $('#resetBtn').attr('data-periode_id', selectedOption.id);
          $('#info_periode').removeClass('d-none');
          $('.status_display').html(selectedOption.status_display);
          $('#btn-next').removeClass('disabled');
          $('#btn-next').attr('data-periode_id', selectedOption.id);
        }
      }else{
        $('#btn-next').addClass('disabled');
        $('#info_periode').addClass('d-none');
        $('.status_display').html('');
      }
    });

    $('#resetBtn').click(function(){
      $('#periode_penggajian_id').val($(this).attr('data-periode_id'));
      $('#DeclineModal').modal('show');
    });

    $('#formDecline').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const formData = new FormData();
      formData.append('id', $('#periode_penggajian_id').val());
      formData.append('reason', $('#reasonDecline').val());
      loading();
      $.ajax({
        url:"{{ config('api.payroll') }}" + '/reset-periode/' + $('#periode_penggajian_id').val(),
        type:'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
          Swal.close();
          $('#DeclineModal').modal('hide');
          $('#selectPeriode').val(null).trigger('change');
          $('#info_periode').addClass('d-none');
          $('.status_display').html('');
          $('#btn-next').addClass('disabled');
          toastr.error(response.message);
          location.reload();
        },
        error: function(xhr) {
          Swal.close();
          if (xhr.responseJSON && xhr.responseJSON.message) {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: xhr.responseJSON.message,
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: 'An error occurred while processing your request.',
            });
          }
        }
      })
    });

    $('#btn-next').click(function(){
      $('#importModal').modal('show');
      $('#periodePenggajianId').val($(this).data('periode_id'));
    });

    $('#importTaxForm').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const formData = new FormData();
      formData.append('periode_penggajian_id', $('#periodePenggajianId').val());
      if ($("#fileImport")[0].files.length > 0) {
        formData.append('file_import', ($("#fileImport")[0].files[0]));
      }
      loading();
      $.ajax({
        url : "{{ config('api.payroll') }}" + '/import-gaji',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response){
          Swal.close();
          toastr.success('Tax has been imported');
          $('#importModal').modal('hide');
          $('#loadingModal').modal('show');
          progress(response.log_import_gaji.id);
        },
        error: function(response){
          Swal.close();
          toastr.error(response.responseJSON.message || 'An error occurred while importing tax');
        }
      });
    });

    function progress(id) {
      $.ajax({
        url: "{{ config('api.payroll') }}" + '/log-import-gaji/'+ id,
        type: 'GET',
        success: function(response){
          $('#progress').css('width', ((response.data.jumlah / response.data.total) * 100) + '%');
          if (response.data.total != response.data.jumlah) {
            progress(id);
          } else {
            $('#loadingModal').modal('hide');
            Swal.fire({
              position: "center",
              icon: "success",
              title: "Tax has been imported",
              showConfirmButton: false,
              timer: 1500
            });
            location.href = baseUrl + '/pajak-pegawai?periode_penggajian_id=' + $('#periodePenggajianId').val();
          }
        }
      });
    }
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
      <a href="javascript:void(0);">{{ lang('Tax').' & '.lang('Slip') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Tax Configuration') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header">
    <p class="card-text">Data periode ini hanya akan tampil apabila status periode penggajian sudah berstatus "Processing Tax" dan "Process Signed Slip"</p>
  </div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-sm-6">
        <label class="form-label">{{ lang('Payroll').' '.lang('Periode') }}</label>
        <select class="form-select" id="selectPeriode"></select>
      </div>
      <div class="col-sm-6 d-none" id="info_periode">
        <label class="form-label" for="email">{{ lang('Status').' '.lang('Periode') }}</label>
        <div class="status_display"></div>
      </div>
        <div>
          <button class="btn btn-sm btn-danger disabled" id="resetBtn" type="button">
            <span class="d-sm-inline-block d-none me-sm-1">{{ lang('Reset').' '.lang('Periode') }}</span>
            <i class="bx bx-reset bx-sm me-sm-n2"></i>
          </button>
          <button class="btn btn-sm btn-primary disabled" id="btn-next" type="button">
            <span class="d-sm-inline-block d-none me-sm-1">{{ lang('Next') }}</span>
            <i class="bx bx-chevron-right bx-sm me-sm-n2"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Import --}}
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form id="importTaxForm" method="post" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">{{ lang('Import').' '.lang('Tax') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="periodePenggajianId" name="periode_penggajian_id">
          <div class="col mb-3">
            <label class="form-label">{{ lang('File') }}</label>
            <input type="file" name="file_import" id="fileImport" class="form-control">
            <div class="invalid-feedback"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">{{ lang('Import') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>


<!-- Decline Modal -->
<div class="modal fade" id="DeclineModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <form id="formDecline" method="post">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">{{ lang('Reason').' '.lang('Decline') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="periode_penggajian_id" name="id">
          <div class="col mb-3">
            <label class="form-label">{{ lang('Reason') }} <span class="text-danger">*</span></label>
            <textarea class="form-control" name="reason" id="reasonDecline"></textarea>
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

