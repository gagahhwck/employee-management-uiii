  {{-- BANK --}}
  <div class="d-flex justify-content-between align-items-baseline">
    <div>
      <h5>
          {{ lang('Bank') }}
      </h5>
    </div>
    <div>
      <form>
          <div class="input-group">
            <button
                type="button" class="btn btn-sm btn-primary add-bank"
                data-bs-toggle="modal"
                data-id="{{ $personal->employee_identity_number }}"
                data-bs-target="#modalBank">
                  <i class="fas fa-plus"></i> {{ lang('Add Data') }}
            </button>
          </div>
      </form>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>{{ lang('Bank Name') }}</th>
                <th>{{ lang('Account Number') }}</th>
                <th>{{ lang('Owner Name') }}</th>
                <th class="text-center">{{ lang('Main Status') }}</th>
                <th class="text-center">{{ lang('Active Status') }}</th>
                <th class="text-center">{{ lang('Approval Status') }}</th>
                <th>{{ lang('Action') }}</th>
            </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @forelse ($bank as $item)
          <tr>
            <td>{{ $item->bank_name }}</td>
            <td>{{ $item->account_number }}</td>
            <td>{{ $item->account_name }}</td>
            <td class="text-center">
              {!! $item->main_priority_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}
            </td>
            <td class="text-center">
              {!! $item->active_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}
            </td>
            <td class="text-center">
              {!! $item->approvement_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}
            </td>
            <td>
            </td>
          </tr>
          @empty
          <tr>
            <td class="text-center" colspan="8">{{ lang('No Data Available') }}</td>
          </tr>
          @endforelse
        </tbody>
    </table>
    <div class="text-center">
      <button class="btn btn-sm btn-primary btn-prev" data-id="3" type="button">{{ lang('Back') }}</button>
      <button class="btn btn-sm btn-primary btn-next" data-id="5" type="button">{{ lang('Next') }}</button>
    </div>
  </div>

{{-- BANK MODAL --}}
<div class="modal fade" id="modalBank" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-body">
            <div class="modal-body">
                <div class="mb-2">
                    <h5 id="title-bank"></h5>
                </div>
                <form id="form-bank" action="{{ route('store-bank') }}" method="post">
                    @csrf
                    @method('post')
                    <input type="hidden" name="id" id="id">
                    <input type="hidden" name="employeeidentitynumber" id="employeeidentitynumber" value="{{ $personal->employee_identity_number }}">
                    <input type="hidden" name="documenttypeid" id="documenttypeid" value="8">
                    <input type="hidden" name="detailname" id="detailname" value="BUKU TABUNGAN-{{ $personal->employee_identity_number }}-{{ $personal->name }}">
                    <input type="hidden" name="documentcategoryid" id="documentcategoryid" value="1">
                    <input type="hidden" name="identitynumber" id="identitynumber" value="{{ $personal->employee_identity_number }}">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="mb-2">
                          <label class="form-label">{{ lang('Bank Name') }} <span class="text-danger">*</span></label>
                          <select class="form-select" name="bankid" id="bankList"></select>
                        </div>
                        <div class="mb-2">
                          <label class="form-label">{{ lang('Owner Name') }} <span class="text-danger">*</span></label>
                          <input class="form-control" type="text" name="accountname" id="accountName">
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="mb-2">
                          <label class="form-label">{{ lang('Account Number') }} <span class="text-danger">*</span></label>
                          <input class="form-control" type="text" name="accountnumber" id="accountNumber">
                        </div>
                        <div class="mb-2">
                          <label class="form-label">{{ lang('Is this the main account for institutional affairs') }}</label>
                          <select class="form-select" name="mainprioritystatus" id="mainPriority">
                            <option value="">Select</option>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                          </select>
                        </div>
                      </div>
                    </div>
                    <span>{{ lang('Saving Account Document').' '.lang('Customer Data Page') }}</span>
                    <hr class="m-0">
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Document Number') }}</label>
                      <input class="form-control" type="text" name="letternumber" id="DocumentNumber">
                    </div>
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Document Date') }}</label>
                      <input class="form-control" type="date" name="documentdate" id="DocumentDate">
                    </div>
                    <div class="mb-3">
                      <label class="form-label">{{ lang('Upload Evidance') }}</label>
                      <input class="form-control" type="file" name="url" id="DocumentFile">
                    </div>
                    <input type="hidden" name="documenttypeid" value="8">
                    <input type="hidden" name="documentcategoryid" value="1">
                    <div class="text-end">
                        <button class="btn" id="btn-bank" type="submit"></button>
                        <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
