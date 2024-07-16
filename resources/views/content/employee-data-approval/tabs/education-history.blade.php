<div class="d-flex justify-content-between align-items-baseline">
  <div>
    <h5>
      {{ lang('Education Data Approval') }}
    </h5>
  </div>
  <div>
    <button class="btn btn-sm btn-success disabled" id="approveEducation" type="button">Data Approve</button>
  </div>
</div>
<div class="table-responsive">
  <table class="table table-hover table-striped" id="table-education-approve">
    <thead class="table-dark">
      <tr>
        <th><input type="checkbox" name="" id="checkAllEdu"></th>
        <th>{{ lang('NRP') }}</th>
        <th>{{ lang('Identity Card or Passport') }}</th>
        <th>{{ lang('Employee Name') }}</th>
        <th>{{ lang('Update Date') }}</th>
        <th>{{ lang('Total Data that Can be Processed') }}</th>
        <th>{{ lang('Action') }}</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($educations as $item)
      <tr>
        <td><input class="checkEachEdu" type="checkbox" value="{{ $item->employee_identity_number }}"></td>
        <td>{{ $item->employee_identity_number }}</td>
        <td>{{ $item->identifynumber }}</td>
        <td>{{ $item->fullname }}</td>
        <td>{{ date('d/m/Y', strtotime($item->maxdates)) }}</td>
        <td class="text-center">{{ $item->sumofapprovaldoc }}</td>
        <td>
          <button class="btn detail-edu"
          data-employee_name="{{ $item->fullname }}"
          data-employee_indentity_number="{{ $item->employee_identity_number }}"
          data-bs-toggle="modal"
          data-bs-target="#approveEduModal">
            <i class="text-info fas fa-info-circle"></i>
          </button>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

{{-- modal education document --}}
<div class="modal fade" id="approveEduModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header mb-3">
            <h5 id="title-edu"></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body-edu">
          </div>
        </div>
    </div>
</div>

