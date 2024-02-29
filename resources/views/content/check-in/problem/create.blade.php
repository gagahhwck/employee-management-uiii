@extends('layouts/layoutMaster')

@section('title', lang('Apps Problem'))
@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
@endsection

@section('page-script')
<script>
  $('document').ready(function(){
      let passphrase = true;
        $(document).on("click","#btn-passphrase-eye",function (event) {
            event.preventDefault();
            passphrase = !passphrase;
            if (passphrase) {
                $("#passphrase").attr('type', 'password');
                $("#btn-passphrase-eye").html('<i class="fas fa-eye"></i>');
            } else {
                $("#passphrase").attr('type', 'text');
                $("#btn-passphrase-eye").html('<i class="fas fa-eye-slash"></i>');
            }
        })
        $("#form-absents").on('submit', function (event) {
            event.preventDefault();
            const form = $(this);
            Swal.fire({
                icon: 'warning',
                title: 'Are you sure you want to submit this?',
                html: `
                    <div class="alert alert-heading">Attention please! this will create a letter number automatically and you can't revert it!</div>
                    <div class="mb-3">
                        <label for="passphrase">Passphrase <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" autocomplete="off" class="form-control" id="passphrase" placeholder="Enter Passphrase">
                                <a href="#" class="input-group-text" id="btn-passphrase-eye"><i class="fas fa-eye"></i></a>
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
                preConfirm: () => {
                    const formData = new FormData();
                    formData.append('passphrase', $("#passphrase").val() ?? "");
                    formData.append('notes', $("#notes").val() ?? "");
                    formData.append('date_start', $("#date_start").val() ?? "");
                    formData.append('check_in', $("#check_in").val() ?? "");
                    formData.append('check_out', $("#check_out").val() ?? "");
                    formData.append('reason', $("#reason").val() ?? "");
                    if ($("#evidence")[0].files.length > 0) {
                        formData.append('attachments[0][name]', 'evidence');
                        formData.append('attachments[0][path]', 'sipres/absent/evidence');
                        formData.append('attachments[0][file]', ($("#evidence")[0].files[0]));
                    }

                    return fetch($(form).attr('action'), {
                        method: 'POST',
                        headers: {
                            Authorization: 'Bearer ' + authorization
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
                    location.href = baseUrl + '/laporan-aplikasi-bermasalah';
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
      <a href="javascript:void(0);">{{ lang('Employee Absents') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('absents.problem') }}">{{ lang('Apps Problem Report') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('absents.problem.create') }}">{{ lang('Create') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-header">
      <h5 class="m-0 pt-1">{{ lang('Apps Problem Report') .' - '. lang('Create') }}</h5>
  </div>
  <div class="card-body">
      <form id="form-absents" action="{{ api_url('/absents') }}" method="post">
          @csrf
          <input type="hidden" name="problem" value="1">
          <div class="mb-3">
              <label for="date_start">Date <span class="text-danger">*</span></label>
              <div class="input-group">
                  <input type="date" name="date_start" id="date_start" class="form-control pr-3" value="{{ date('Y-m-d') }}">
              </div>
          </div>
          <div class="mb-3">
              <label for="check_in_check_out">Check In - Check Out  <span class="text-danger">*</span></label>
              <div class="input-group">
                  <input type="time" name="check_in" id="check_in" class="form-control pr-3">
                  <span class="input-group-text rounded-0">-</span>
                  <input type="time" name="check_out" id="check_out" class="form-control pl-3">
              </div>
          </div>
          <div class="mb-3">
              <label for="reason">Reason</label>
              <textarea name="reason" id="reason" class="form-control"></textarea>
          </div>
          <div class="mb-3">
              <label for="evidence">Evidence <span class="text-danger">*</span></label>
              <input type="hidden" name="attachments[0][name]" value="evidence">
              <input type="hidden" name="attachments[0][path]" value="sipres/absent/evidence">
              <input accept=".pdf" type="file" name="attachments[0][file]" id="evidence" class="form-control">
          </div>
          <div class="text-end">
            <a href="{{ route('absents.problem') }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-primary">
                Submit
            </button>
          </div>
      </form>
  </div>
</div>
@endsection
