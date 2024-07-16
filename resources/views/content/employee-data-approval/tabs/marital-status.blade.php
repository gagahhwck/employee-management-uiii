<div class="d-flex justify-content-between align-items-baseline">
  <div>
    <h5>
      {{ lang('Marital Data Approval') }}
    </h5>
  </div>
  <div>
    <button class="btn btn-sm btn-success disabled" id="approveMarital" type="button">Data Approve</button>
  </div>
</div>
<div class="table-responsive">
  <table class="table table-hover table-striped" id="table-marital-approve">
    <thead class="table-dark">
      <tr>
        <th><input type="checkbox" name="" id="checkAllMarital"></th>
        <th>{{ lang('NRP') }}</th>
        <th>{{ lang('Identity Card or Passport') }}</th>
        <th>{{ lang('Employee Name') }}</th>
        <th>{{ lang('Update Date') }}</th>
        <th>{{ lang('Total Data that Can be Processed') }}</th>
        <th>{{ lang('Action') }}</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($martials as $item)
      <tr>
        <td><input class="checkEachMarital" type="checkbox" value="{{ $item->employee_identity_number }}"></td>
        <td>{{ $item->employee_identity_number }}</td>
        <td>{{ $item->identifynumber }}</td>
        <td>{{ $item->fullname }}</td>
        <td>{{ date('d/m/Y', strtotime($item->maxdates)) }}</td>
        <td class="text-center">{{ $item->sumofapprovaldoc }}</td>
        <td>
          <button class="btn detail-marital"
          data-employee_name="{{ $item->fullname }}"
          data-employee_indentity_number="{{ $item->employee_identity_number }}"
          data-bs-toggle="modal"
          data-bs-target="#approveMaritalModal">
            <i class="text-info fas fa-info-circle"></i>
          </button>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

{{-- modal Marital document --}}
<div class="modal fade" id="approveMaritalModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header mb-3">
          <h5 id="title-marital"></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body-marital">
        </div>
      </div>
  </div>
</div>
