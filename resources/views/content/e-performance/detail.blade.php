@extends('layouts.layoutMaster')

@section('title', lang('Detail Employee Performance Plan'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')
<style>
  .profile-pic {
    width: 120px; /* adjust as needed */
    height: 120px; /* adjust as needed */
    border-radius: 50%;
    object-fit: cover;
    object-position: top;
  }

  .radius-10 {
    border-radius: 10px;
  }

  .custom-gap {
    gap: 10rem;
    border-bottom: 1px solid #e3e3e3;
    margin-bottom: 10px;
  }

  #indicator-item {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 12px;
  }

  .indicator-item-row {
    display: flex;
    align-items: flex-end;
    gap: 12px;
    width: 100%;
  }

  .indicator-aspect,
  .indicator-name {
    flex: 1;
  }

  .indicator-target {
    flex: 1;
  }

  .indicator-target-group {
    display: flex;
    gap: 8px;
  }

  .indicator-target-group .form-control,
  .indicator-target-group .form-select {
    flex: 1;
    min-width: 0;
  }

  .indicator-item-row .remove-indicator {
    flex-shrink: 0;
    height: 38px;
  }

  @media (max-width: 767.98px) {
    .indicator-item-row {
      flex-wrap: wrap;
    }

    .indicator-aspect,
    .indicator-name,
    .indicator-target {
      width: 100%;
      flex: 0 0 100%;
    }
  }
</style>
@endsection

@section('page-script')
<script>
  $(document).ready(function(){
    $('#add-performance').on('click', function() {
      const mode = $(this).data('mode');
      $('.typeRhkModalTitle').text(mode === 'edit' ? `{{ lang('Edit') }}` : `{{ lang('Add') }}`);
      $('#RhkForm').find('input, textarea, select').prop('disabled', false);
      $('#RhkForm').find('button[type="submit"]').show();
      $('#addIndicator').show();
      $('.remove-indicator').show();
      $('#rhkModal').modal('show');
    });

    $('#submit-plan').on('click', function() {
      Swal.fire({
        title: `{{ lang('Are you sure?') }}`,
        text: `{{ lang("You wont be able to revert this!") }}`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: `{{ lang('Yes, submit it!') }}`,
        cancelButtonText: `{{ lang('Cancel') }}`
      }).then((result) => {
        if (result.isConfirmed) {
          Swal.fire({
            icon: 'success',
            title: `{{ lang('Submitted!') }}`,
            text: `{{ lang('Employee Performance Targets has been submitted successfully. Please wait for verification from your supervisor') }}`,
            timer: 2000,
            showConfirmButton: false
          });
        }
      });
    });

    const $indicatorContainer = $('#indicator-item');
    const indicatorTemplate = $indicatorContainer.find('.indicator-item-row').first().prop('outerHTML');

    $('#addIndicator').on('click', function(e) {
      e.preventDefault();
      const $newRow = $(indicatorTemplate);
      $newRow.find('input').val('');
      $newRow.find('textarea').val('');
      $newRow.find('select').prop('selectedIndex', 0).trigger('change');
      $indicatorContainer.append($newRow);
    });

    $(document).on('click', '.remove-indicator', function() {
      if ($indicatorContainer.find('.indicator-item-row').length <= 1) {
        toastr.warning('At least one indicator is required.');
        return;
      }
      $(this).closest('.indicator-item-row').remove();
    });

    $('#RhkForm').submit(function(e){
      e.preventDefault();
      // Implement form submission logic here, such as AJAX request to save data
      // For demonstration, we'll just show a success message and close the modal
      Swal.fire({
        icon: 'success',
        title: 'Success',
        text: `{{ lang('Result Work Plan has been added successfully.') }}`,
        timer: 2000,
        showConfirmButton: false
      });
      $('#rhkModal').modal('hide');
    });

    $('.detail-performance').on('click', function() {
      $('.typeRhkModalTitle').text('');
      $('#RhkForm').find('input, textarea, select').prop('disabled', true);
      $('#RhkForm').find('button[type="submit"]').hide();
      $('#addIndicator').hide();
      $('.remove-indicator').hide();
      $('#rhkModal').modal('show');
    });

    $('.edit-performance').on('click', function() {
      const mode = $(this).data('mode');
      $('.typeRhkModalTitle').text(mode === 'edit' ? `{{ lang('Edit') }}` : `{{ lang('Add') }}`);
      $('#RhkForm').find('input, textarea, select').prop('disabled', false);
      $('#RhkForm').find('button[type="submit"]').show();
      $('#addIndicator').show();
      $('.remove-indicator').show();
      $('#rhkModal').modal('show');
    });

    $('.delete-performance').on('click', function() {
      Swal.fire({
        title: `{{ lang('Are you sure?') }}`,
        text: `{{ lang("You wont be able to revert this!") }}`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: `{{ lang('Yes, delete it!') }}`,
        cancelButtonText: `{{ lang('Cancel') }}`
      }).then((result) => {
        if (result.isConfirmed) {
          Swal.fire({
            icon: 'success',
            title: `{{ lang('Deleted!') }}`,
            text: `{{ lang('Your file has been deleted.') }}`,
            timer: 2000,
            showConfirmButton: false
          });
        }
      });
    });
  })
</script>
@endsection

@section('content')
<div class="d-flex justify-content-between">
  <div>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb breadcrumb-style1">
        <li class="breadcrumb-item">
          <a href="{{ route('home') }}">{{ lang('Home') }}</a>
        </li>
        <li class="breadcrumb-item">
          <a href="javascript:void(0)">{{ lang('Performance Reports') }}</a>
        </li>
        <li class="breadcrumb-item">
          <a href="{{ route('performance-reports.e-performance.individual') }}">{{ lang('Employee Performance Plan') }}</a>
        </li>
        <li class="breadcrumb-item active">
          <a href="{{ route('performance-reports.e-performance.detail-plan') }}">{{ lang('Detail Employee Performance Plan') }}</a>
        </li>
      </ol>
    </nav>
  </div>
  <div>
    <a href="{{ route('performance-reports.e-performance.individual') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> {{ lang('Back') }}</a>
  </div>
</div>
@include('content.e-performance.profile')
<div class="card">
  <div class="card-body">
    <h5 class="text-center">{{ lang('Employee Performance Plan') }}</h5>
    <div class="d-flex custom-gap">
      <div>
        <label class="form-label">{{ lang('Periode') }}</label>
        <p class="text-primary">1 January 2025 - 30 June 2025</p>
      </div>
      <div>
        <label class="form-label">{{ lang('Approach') }}</label>
        <p class="text-primary">{{ lang('Quantitative') }}</p>
      </div>
      <div>
        <label class="form-label">{{ lang('Status') }}</label>
        <p class="text-warning">{{ lang('Pending') }}</p>
      </div>
    </div>
    <div class="d-flex custom-gap">
      <div class="mb-3">
        <button class="btn btn-sm btn-primary me-md-3" id="add-performance" data-mode="add"><i class="fas fa-plus me-2"></i>{{ lang('Add Expected Work Outcomes') }}</button>
        {{-- <a href="{{ route('performance-reports.e-performance.matrix-role-result') }}" class="btn btn-sm btn-primary me-md-3"><i class="fas fa-info-circle me-2"></i>{{ lang('Show Matrix') }}</a> --}}
      </div>
      <div class="ms-auto">
        <button class="btn btn-sm btn-secondary me-md-3"><i class="fas fa-print me-2"></i>{{ lang('Print') }}</button>
        <button class="btn btn-sm btn-success" id="submit-plan"><i class="fas fa-paper-plane me-2"></i>{{ lang('Submit Plan') }}</button>
      </div>
    </div>
    <div class="row g-3 mb-3">
      <div class="col-md-6 d-flex">
        <div class="card w-100 border rounded-3">
          <div class="card-body">
            <h6 class="text-center fw-bold mb-3">{{ lang('Employee Being Evaluated') }}</h6>
            <div class="row">
              <div class="col-6">
                <p class="mb-1">{{ lang('Nama') }}</p>
                <p class="text-primary">{{ $personal->mapping_employee_user?->employee?->fullname ?? '-' }}</p>

                <p class="mb-1">{{ lang('NPM') }}</p>
                <p class="text-primary">{{ $personal->employment_status_history?->employee_identify_number ?? '-' }}</p>

                <p class="mb-1">{{ lang('Rank') }}</p>
                <p class="text-primary">{{ $personal->employment_rank_function_history?->employment_rank?->group ?? '-' }}</p>
              </div>
              <div class="col-6">
                <p class="mb-1">{{ lang('Work Location') }}</p>
                <p class="text-primary">{{ $personal->position_history?->position?->work_location?->detail_name ?? '-' }}</p>

                <p class="mb-1">{{ lang('Position') }}</p>
                <p class="text-primary">{{ $personal->position_history?->position?->detail_name ?? '-' }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6 d-flex">
        <div class="card w-100 border rounded-3">
          <div class="card-body">
            <h6 class="text-center fw-bold mb-3">{{ lang('Performance Evaluator') }}</h6>

            <div class="row">
              <div class="col-6">
                <p class="mb-1">{{ lang('Nama') }}</p>
                <p class="text-primary">{{ $supervisor->mapping_employee_user?->employee?->fullname ?? '-' }}</p>

                <p class="mb-1">{{ lang('NPM') }}</p>
                <p class="text-primary">{{ $supervisor->employment_status_history?->employee_identify_number ?? '-' }}</p>

                <p class="mb-1">{{ lang('Rank') }}</p>
                <p class="text-primary">{{ $supervisor->employment_rank_function_history?->employment_rank?->group ?? '-' }}</p>
              </div>
              <div class="col-6">
                <p class="mb-1">{{ lang('Work Location') }}</p>
                <p class="text-primary">{{ $supervisor->employment_status_history->employment_status->employment_type_id == "1" ? $supervisor->position_history?->position?->work_location?->detail_name ?? '-' : $supervisor->position_structural_history?->position?->work_location?->detail_name ?? '-' }}</p>
                
                <p class="mb-1">{{ lang('Position') }}</p>
                <p class="text-primary">{{ $supervisor->employment_status_history->employment_status->employment_type_id == "1" ? $supervisor->position_history?->position?->detail_name ?? '-' : $supervisor->position_structural_history?->position?->detail_name ?? '-' }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <h5>{{ lang('Work Performance') }}</h5>
    <table class="table table-bordered mb-3">
      <thead class="text-center align-middle table-maritime">
        <tr>
          <th class="px-2">{{ lang('No') }}</th>
          <th class="px-2">{{ lang('Work Plan Results of Leadership that are intervened') }}</th>
          <th class="px-2">{{ lang('Work Plan') }}</th>
          <th class="px-2">{{ lang('Aspect') }}</th>
          <th class="px-2">{{ lang('Individual Performance Indicator') }}</th>
          <th class="px-2">{{ lang('Annual Target') }}</th>
          <th class="px-2">{{ lang('Actions') }}</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td colspan="7">{{ lang('Primary') }}</td>
        </tr>
        <tr>
          <td class="px-2">1</td>
          <td class="px-2">RHK 1</td>
          <td class="px-2">RHK</td>
          <td class="px-2 text-center">Quantitative</td>
          <td class="px-2">Jumlah laporan yang dibuat</td>
          <td class="px-2 text-center">12 Bulan</td>
          <td class="px-2 text-center">
            <button class="btn px-1 detail-performance"><i class="text-info fas fa-info-circle"></i></button>
            <button class="btn px-1 edit-performance" data-mode="edit"><i class="text-warning fas fa-pen-to-square"></i></button>
            <button class="btn px-1 delete-performance"><i class="text-danger fas fa-trash"></i></button>
          </td>
        </tr>
        <tr>
          <td colspan="7">{{ lang('Additional') }}</td>
        </tr>
        <tr>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
      </tbody>
    </table>
    <h5>{{ lang('Work Behavior') }}</h5>
    <table class="table table-bordered mb-3">
      <thead class="align-middle">
        <tr class="fw-bold">
          <td>1</td>
          <td>Berorientasi Pelayanan</td>
          <td>Expetasi Khusus Pimpinan</td>
        </tr>
        <tr>
          <td></td>
          <td>
            <ul class="list-group list-group-numbered">
              <li class="list-group-item border-0 p-0 m-0">Memberikan pelayanan yang terbaik kepada atasan, rekan kerja, bawahan, dan masyarakat.</li>
              <li class="list-group-item border-0 p-0 m-0">Menunjukkan sikap ramah, sopan, dan empati dalam memberikan pelayanan.</li>
              <li class="list-group-item border-0 p-0 m-0">Responsif terhadap kebutuhan dan keluhan pelanggan.</li>
              <li class="list-group-item border-0 p-0 m-0">Berusaha untuk terus meningkatkan kualitas pelayanan.</li>
            </ul>
          </td>
          <td>-</td>
        </tr>
      </thead>
    </table>
    <div class="d-flex align-items-center mb-3">
      <h5 class="mb-0 me-3 flex-shrink-0">{{ lang('Attachments') }}</h5>
      {{-- <button class="btn btn-sm btn-warning"><i class="fas fa-pen-to-square me-1"></i> {{ lang('Edit') }}</button> --}}
    </div>
    <table class="table table-bordered mb-3">
      <thead class="align-middle">
        <tr class="fw-bold">
          <td style="width: 10px;">1</td>
          <td>Dukungan Sumber Daya</td>
        </tr>
        <tr>
          <td></td>
          <td>
            <ul class="list-group list-group-numbered">
              <li class="list-group-item border-0 p-0 m-0">SDM yang memadai</li>
              <li class="list-group-item border-0 p-0 m-0">Sarana Prasarana yang memadai.</li>
            </ul>
          </td>
        </tr>
      </thead>
    </table>
  </div>
</div>

<div class="modal fade" id="rhkModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <form id="RhkForm" method="post">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title"><span class="typeRhkModalTitle"></span> {{ lang('Expected Work Outcomes') }}</h5>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">{{ lang('Intervened Supervisor Work Outcome Plan') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="" id=""></select>
            <div class="invalid-feedback"></div>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Type') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="" id=""></select>
            <div class="invalid-feedback"></div>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Expected Work Outcomes') }} <span class="text-danger">*</span></label>
            <textarea class="form-control" name="" id="" rows="3"></textarea>
            <div class="invalid-feedback"></div>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Assignment From') }} <span class="text-danger">*</span></label>
            <input type="text" readonly class="form-control" name="" id="">
            <div class="invalid-feedback"></div>
          </div>
          <div>
            <button class="btn btn-sm btn-primary" id="addIndicator" type="button"><i class="fas fa-plus me-1"></i> {{ lang('Add Indicator') }}</button>
          </div>
          <div id="indicator-item">
            <div class="indicator-item-row">
              <div class="indicator-aspect">
                <label class="form-label">{{ lang('Aspect') }} <span class="text-danger">*</span></label>
                <select class="form-select" name="" id=""></select>
              </div>
              <div class="indicator-name">
                <label class="form-label">{{ lang('Indicator') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="text">
              </div>
              <div class="indicator-target">
                <label class="form-label">{{ lang('Target') }} <span class="text-danger">*</span></label>
                <div class="indicator-target-group">
                  <input class="form-control" type="text">
                  <select class="form-select" name="" id=""></select>
                </div>
              </div>
              <button class="btn btn-sm btn-danger remove-indicator" type="button"><i class="fas fa-trash"></i></button>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">{{ lang('Cancel') }}</button>
          <button type="submit" class="btn btn-primary">{{ lang('Save') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
