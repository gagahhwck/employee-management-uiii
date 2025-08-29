@extends('layouts.layoutMaster')

@section('title', lang('Approval Tax'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
<script src="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
<script>
  $('.thousand').toArray().forEach(function (field) {
      new Cleave(field, {numeral: true, numeralDecimalMark: ',', delimiter: '.'});
  });

  $(document).ready(function(){
    $('#sign-slip').click(function(){
      let periode_penggajian_id = $(this).data('periode_penggajian_id');
      let finance_code = $(this).data('finance_code');
      if (finance_code == 'KTU.WR.PKPU') {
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
                title: 'Please enter passphrase',
                html: `
                    <div class="mb-3">
                        <label for="passphrase">Passphrase</label>
                        <div class="input-group">
                            <input type="password" autocomplete="off" class="form-control" id="passphrase" placeholder="Enter Passphrase">
                            <button class="input-group-text" id="btn-passphrase-eye" type="button"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="notes">Notes</label>
                        <textarea class="form-control" id="notes" placeholder="Enter Notes"></textarea>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: 'Submit',
                showLoaderOnConfirm: true,
                didOpen: () => {
                  passphrase_hide_unhide("#btn-passphrase-eye");
                },
                preConfirm: () => {
                    const formData = new FormData();
                    formData.append('id', periode_penggajian_id);
                    formData.append('periode', periode);
                    formData.append('passphrase', $("#passphrase").val());
                    formData.append('notes', $("#notes").val() ?? "Dokumen telah disetujui dan ditandatanngani oleh KTU.WR.PKPU");
                    formData.append('status', 6);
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
      } else {
        Swal.fire({
          position: "center",
          icon: "danger",
          title: "You are not authorized to send payment slip",
          showConfirmButton: false,
          timer: 1500
        });
      }
    });

    $('.signEach').click(function(){
      let form = $(this);
      if ($(this).data('position_code') == 'KTU.WR.PKPU') {
        Swal.fire({
          icon: 'warning',
          title: 'Please enter passphrase',
          html: `
              <div class="mb-3">
                  <label for="passphrase">Passphrase</label>
                  <div class="input-group">
                      <input type="password" autocomplete="off" class="form-control" id="passphrase" placeholder="Enter Passphrase">
                      <button class="input-group-text" id="btn-passphrase-eye" type="button"><i class="fas fa-eye"></i></button>
                  </div>
              </div>
              <div class="mb-3">
                  <label for="notes">Notes</label>
                  <textarea class="form-control" id="notes" placeholder="Enter Notes"></textarea>
              </div>
          `,
          showCancelButton: true,
          confirmButtonText: 'Submit',
          showLoaderOnConfirm: true,
          didOpen: () => {
              passphrase_hide_unhide("#btn-passphrase-eye");
          },
          preConfirm: () => {
              const formData = new FormData();
              formData.append('id', $(this).data('id'));
              formData.append('periode', $(this).data('periode_id'));
              formData.append('user_id', $(this).data('user_id'));
              formData.append('passphrase', $("#passphrase").val());
              formData.append('notes', $("#notes").val() ?? "Dokumen telah disetujui dan ditandatanngani oleh KTU.WR.PKPU");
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
      } else {
        Swal.fire({
          position: "center",
          icon: "danger",
          title: "You are not authorized to sign payment slip",
          showConfirmButton: false,
          timer: 1500
        });
      }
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
    <li class="breadcrumb-item active">{{ lang('Approval Tax & Signed') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex align-items-center justify-content-between align-items-baseline">
    <h5 class="card-title">{{ lang('Approval Tax & Signed') }}</h5>
    <div>
      <form>
        <div class="input-group">
          <input type="text" name="nama" class="form-control" placeholder="{{ lang('Search') }}" value="{{ request('nama') }}">
          <input type="hidden" name="periode_penggajian_id" value="{{ request('periode_penggajian_id') }}">
          <button class="btn btn-sm btn-primary" id="sign-slip" type="button" data-url="{{ api_url('/periode-penggajian') }}" data-finance_code="{{ session('user')->mapping_employee_user?->employee?->position_history?->position?->code }}" data-periode_penggajian_id="{{ request('periode_penggajian_id') }}">{{ lang('Sign All') }}</button>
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
                <button class="btn signEach" type="button" data-id="{{ $item->id }}" data-periode_id="{{ $item->periode_penggajian_id }}" data-user_id="{{ $item->user_id }}" data-url="{{ api_url('/sign-payslip/'.$item->id) }}" data-position_code="{{ session('user')->mapping_employee_user?->employee?->position_history?->position?->code ?? '' }}" data-bs-toggle="tooltip" title="{{ lang('Sign').' '.lang('payment slip') }}">
                  <i class="text-secondary fa-solid fa-signature"></i>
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
  <div class="card-footer clearfix py-0">
    @include('_partials.pagination', ['paginator' => $response])
  </div>
</div>
@endsection

