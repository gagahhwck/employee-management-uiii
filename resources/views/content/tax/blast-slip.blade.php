@extends('layouts.layoutMaster')

@section('title', lang('Blast Slip'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
<script src="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')

@endsection

@section('page-script')
<script>
  $('.thousand').toArray().forEach(function (field) {
      new Cleave(field, {numeral: true, numeralDecimalMark: ',', delimiter: '.'});
  });

  $(document).ready(function(){
    $('#periode_penggajian_id').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/periode-penggajian?filters[status]=6',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.keterangan  + ' (' + item.jadwal_pembayaran + ')',
          }
      })
    }));

    $('#periode_penggajian_id').change(function() {
      let selectedOption = $(this).select2('data')[0];
      if($(this).val()){
        $('#periodePenggajian').val(selectedOption.text);
      }
    });

    $('#send-slip').click(function(){
      let periode_penggajian_id = $(this).data('periode_penggajian_id');
      Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes"
      }).then((result) => {
        if (result.isConfirmed) {
          $.when(
          $.getJSON(apiUrl + '/periode-penggajian/' + periode_penggajian_id)
          ).done(function(response){
            periode = response.data.periode;
          });
            const form = $(this);
            Swal.fire({
              icon: 'warning',
              title: 'Send All Payment Slip',
              text: 'Are you sure?',
              showCancelButton: true,
              confirmButtonText: 'Submit',
              showLoaderOnConfirm: true,
              preConfirm: () => {
                  const formData = new FormData();
                  formData.append('id', periode_penggajian_id);
                  formData.append('periode', periode);
                  formData.append('status', 7);
                  return fetch($(form).data('url'), {
                          method: 'POST',
                          headers: {
                              Authorization: 'Bearer ' + authorization,
                              'key': apiKey,
                          },
                          body: formData
                      })
                      .then(response => response.json())
                      .then(response => {
                          if (!response.success) {
                              throw new Error(response.message);
                          }
                          return response;
                      })
                      .catch(error => {
                          Swal.showValidationMessage(
                              `${error.message}`
                          );
                      });
              },
              allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
              if (result.isConfirmed) {
                  Swal.fire({
                      icon: result.value.success ? 'success' : 'error',
                      title: result.value.success ? 'Success' : 'Failed',
                      text: result.value.message
                  });
                  location.reload();
              }
            });
          }
        });
    });

    $('.sendEach').click(function(){
      let form = $(this);
      Swal.fire({
        icon: 'warning',
        title: 'Send payment slip',
        text: 'Are you sure?',
        showCancelButton: true,
        confirmButtonText: 'Submit',
        showLoaderOnConfirm: true,
        preConfirm: () => {
            return fetch($(form).data('url'), {
                    method: 'POST',
                    headers: {
                        Authorization: 'Bearer ' + authorization,
                        'key': apiKey,
                    },
                })
                .then(response => response.json())
                .then(response => {
                    if (!response.success) {
                        throw new Error(response.message);
                    }
                    return response;
                })
                .catch(error => {
                    Swal.showValidationMessage(
                        `${error.message}`
                    );
                });
        },
        allowOutsideClick: () => !Swal.isLoading()
      }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                icon: result.value.success ? 'success' : 'error',
                title: result.value.success ? 'Success' : 'Failed',
                text: result.value.message
            });
            location.reload();
        }
      });
    });

    $('#btn-finish').click(function(){
      Swal.fire({
        title: "Are you sure?",
        text: "With this action, The process has been declared complete and cannot be changed any further",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Oke"
      }).then((result) => {
        if (result.isConfirmed) {
          loading();
          $.ajax({
            url: apiUrl + '/periode-penggajian',
            type: 'POST',
            data: {
              id: $(this).data('periode_penggajian_id'),
              status: 7
            },
            success: function(response){
              Swal.close();
              Swal.fire({
                title: "payment slip finish",
                icon: "success"
              });
              location.href = baseUrl;
            },
            error: function(error){
              Swal.close();
              Swal.fire({
                title: "payment slip failed to finish",
                text: 'Please try again, if still error please contact IT Support',
                icon: "error"
              });
            }
          });
        }
      });
    });
  })
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Employment Tax') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Blast Slip') }}</li>
  </ol>
</nav>
<div class="card mb-3">
  <div class="card-body">
    <form>
      <div class="mb-3">
        <label for="periode_penggajian_id" class="form-label">{{ lang('Periode Penggajian') }}</label>
        <select name="periode_penggajian_id" id="periode_penggajian_id" class="form-select">
          @if (request('periode_penggajian_id'))
          <option value="{{ request('periode_penggajian_id') }}" selected>{{ request('periode_penggajian') }}</option>
          @endif
        </select>
        <input type="hidden" name="periode_penggajian" id="periodePenggajian" value="{{ request('periode_penggajian') }}">
      </div>
      <div class="text-end mb-3">
        <button type="submit" class="btn btn-sm btn-primary">{{ lang('Submit') }}</button>
      </div>
    </form>
  </div>
</div>
@if (request('periode_penggajian_id'))
<div class="card">
  <div class="card-header d-flex align-items-center justify-content-between align-items-baseline">
    <h5 class="card-title">{{ lang('Blast Slip') }}</h5>
    <div>
      <form>
        <div class="input-group">
          <input type="text" name="nama" class="form-control" placeholder="{{ lang('Search') }}" value="{{ request('nama') }}">
          <input type="hidden" name="periode_penggajian_id" value="{{ request('periode_penggajian_id') }}">
          <button class="btn btn-sm btn-secondary" id="send-slip" type="button" data-url="{{ api_url('/periode-penggajian') }}" data-periode_penggajian_id="{{ request('periode_penggajian_id') }}">{{ lang('Blast All') }}</button>
        </div>
      </form>
    </div>
  </div>
  <div class="card-body px-0">
    <div class="table-responsive">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th style="width:30%">{{ lang('Employee') }}</th>
            <th>{{ lang('Slip').' PDF' }}</th>
            <th>{{ lang('Tax Number') }}</th>
            <th>{{ lang('Status') }}</th>
            <th>{{ lang('Taxed').' '.lang('By') }}</th>
            <th>{{ lang('Action') }}</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($response->data as $item)
            <tr>
              <td>
                <div class="d-inline-flex align-items-center">
                  <div>
                      <span class="mb-0">
                        {{ $item->nama }}
                      </span>
                      <div class="name mb-0 text-muted" style="font-size: 12px">{{ $item->jabatan }}</div>
                  </div>
                </div>
              </td>
              @if ($item->url_pdf_signed == null)
              <td class="text-center"><a href="{{ minio_url($item->url_pdf) }}" data-fancybox="not-signed" data-bs-toggle="tooltip" class="btn btn-secondary" title="{{ lang('View Payslip Not Signed') }}"><i class="fa-solid fa-file-pdf"></i></a></td>
              @else
              <td class="text-center"><a href="{{ minio_url($item->url_pdf_signed) }}" data-fancybox="signed" data-bs-toggle="tooltip" class="btn btn-success" title="{{ lang('View Payslip Signed') }}"><i class="fa-solid fa-file-pdf"></i></a></td>
              @endif
              <td>{{ empty($item->user->mapping_employee_user) ? lang('Employee Not Sync to SSO') : (empty($item->user->mapping_employee_user->employee->tax_id_number) ? lang('Employee not updated NPWP') : $item->user->mapping_employee_user->employee->tax_id_number) }}</td>
              <td>{!! $item->status_display !!}</td>
              <td>{{ $item?->from_verify_by?->name ?? '-' }}</td>
              <td>
                <button class="btn sendEach" type="button" data-url="{{ api_url('/send-payslip/'.$item->id) }}" data-bs-toggle="tooltip" title="{{ lang('Send Personal Slip') }}">
                  <i class="text-secondary fa-solid fa-paper-plane"></i>
                </button>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center">{{ lang('No Data') }}</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  <div class="card-footer justify-content-between d-flex mb-2 pt-0">
    <small class="text-danger">*{{ lang('Please make sure all slips are sent before finishing') }}</small>
    <button class="btn btn-sm btn-success {{ $approve == true ? '' : 'disabled' }}" id="btn-finish" data-periode_penggajian_id="{{ request('periode_penggajian_id') }}">{{ lang('Finish') }}</button>
  </div>
</div>
@endif
@endsection

