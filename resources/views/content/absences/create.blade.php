@extends('layouts/layoutMaster')

@section('title', lang('Absences'))
@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
@endsection

@section('page-script')
<script>
    $('document').ready(function(){
        $("#present_status_id").change(function (event) {
            if ($(this).val() == '2') {
                $(".detail_present_status").removeClass("d-none");
                $('#detail_present_status_id').select2(data_select2({
                    placeholder: 'Select leave type',
                    url: apiUrl + '/presents/detail-status-absent?present_status_id='+ $("#present_status_id").val(),
                    callback: (response) => response.data.map(function(item) {
                        return {
                            id: item.id,
                            text: item.name,
                        }
                    })
                }));
                $('.evidence').addClass("d-none");
            } else {
                $(".detail_present_status").addClass("d-none");
                $('.evidence').removeClass("d-none");
            }
        });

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
                    formData.append('present_status_id', $("#present_status_id").val() ?? "");
                    formData.append('detail_present_status_id', $("#detail_present_status_id").val() ?? "");
                    formData.append('date_start', $("#date_start").val() ?? "");
                    formData.append('date_end', $("#date_end").val() ?? "");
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
                    location.href = baseUrl + '/ketidakhadiran';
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
      <a href="{{ route('absents.Absences') }}">{{ lang('Absences') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('ketidakhadiran.create') }}">{{ lang('Create') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-header">
      <h5 class="m-0 pt-1">{{ lang('Absences') }} - {{ lang('Create') }}</h5>
  </div>
  <div class="card-body">
      <form id="form-absents" action="{{ api_url('/absents') }}" method="post">
          @csrf
          <div class="mb-3">
              <label for="date">Date <span class="text-danger">*</span></label>
              <div class="input-group">
                  <input type="date" name="date_start" id="date_start" class="form-control pr-3" value="{{ date('Y-m-d') }}">
                  <span class="input-group-text rounded-0">to</span>
                  <input type="date" name="date_end" id="date_end" class="form-control pl-3" value="{{ date('Y-m-d') }}">
              </div>
          </div>
          <div class="mb-3">
              <label for="present_status_id">Status Present <span class="text-danger">*</span></label>
              <select class="form-control" name="present_status_id" id="present_status_id">
                  <option value="">Select Status Present</option>
                  @foreach ($present_statuses as $item)
                      <option value="{{ $item->id }}">{{ $item->name }}</option>
                  @endforeach
              </select>
          </div>
          <div class="mb-3 d-none detail_present_status">
            <label for="detail_present_status_id">Leave Detail <span class="text-danger">*</span></label>
            <select class="form-control" name="detail_present_status_id" id="detail_present_status_id"></select>
          </div>
          <div class="mb-3">
              <label for="reason">Reason</label>
              <textarea name="reason" id="reason" class="form-control"></textarea>
          </div>
          <div class="mb-3 evidence">
              <label for="evidence">Evidence <span class="text-danger">(* Please attach a photo of proof of activity if on a business trip etc)</span></label>
              <input type="hidden" name="attachments[0][name]" value="evidence">
              <input type="hidden" name="attachments[0][path]" value="sipres/absent/evidence">
              <input accept=".pdf" type="file" name="attachments[0][file]" id="evidence" class="form-control">
          </div>
          <div class="card-footer text-end">
            <a href="{{ route('absents.Absences') }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-primary btn-block">
              Submit
            </button>
          </div>
      </form>
  </div>
</div>
@endsection
