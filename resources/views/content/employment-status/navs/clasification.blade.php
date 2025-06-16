<div class="d-flex justify-content-between align-items-baseline mb-3">
  <div>
    <span>{{ lang('Employee Classification Detailed Master Data') }}</span>
  </div>
  <div class="d-flex align-items-center">
    <div class="input-group">
      <button type="button" class="btn btn-sm btn-primary ms-2 add-classification-detail" data-url="/61be66f3231bd386bb4ffc0442f932ca">
          @permission('ema.admin-status-classification-create')
          <i class="fas fa-plus"></i> {{ lang('Add Employee Classification Details') }}
          @endpermission
      </button>
    </div>
  </div>
</div>
<table id="table-line-card-active" class="table table-responsive table-bordered">
  <thead class="table-dark">
      <tr>
          <th>No.</th>
          <th>{{ lang('Name') }}</th>
          <th>{{ lang('Description') }}</th>
          <th>{{ lang('Employee Classification') }}</th>
          <th>{{ lang('Active Status') }}</th>
          <th>{{ lang('Action') }}</th>
      </tr>
  </thead>
  <tbody>
      @forelse ($employment_status as $item)
          <tr>
              <td>{{ no($employment_status, $loop) }}</td>
              <td>{{ $item->name }}</td>
              <td>{{ $item->desc }}</td>
              <td>{{ $item->employeetypename }}</td>
              <td class="text-center">{!! $item->activestatus == '1' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Non-Active</span>' !!}</td>
              @permission('ema.admin-status-classification-edit')
              <td>
                  <button class="btn edit-classification-detail"
                  data-url="/1d783900426b168353a89133c83e3464"
                  data-id="{{ $item->id }}"
                  data-name="{{ $item->name }}"
                  data-desc="{{ $item->desc }}"
                  data-employeetypeid="{{ $item->employeetypeid }}"
                  data-activestatus="{{ $item->activestatus  }}"
                  data-bs-toggle="tooltip" title="{{ lang('Edit') }}">
                      <i class="text-warning fas fa-pen"></i>
                  </button>
              </td>
              @endpermission
          </tr>
      @empty
          <tr>
              <td colspan="8" class="text-center">{{ lang('No Data Available') }}</td>
          </tr>
      @endforelse
  </tbody>
</table>

{{-- modal employee classification --}}
<div class="modal fade" id="employeeClassificationModal" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="employeeClassificationModalLabel"></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form id="employeeClassificationForm">
              <input type="hidden" id="endpoint-classification">
              <input type="hidden" id="method-classification">
              <input type="hidden" id="id-classification">
                <div class="mb-3">
                    <label for="name" class="form-label">{{ lang('Name') }} <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name-classification" name="name" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
                </div>
                <div class="mb-3">
                    <label for="name" class="form-label">{{ lang('Percentage').' '.lang('Payroll').' (%)' }}</label>
                    <input type="number" class="form-control" id="" name="percentage" autocomplete="off" placeholder="{{ lang('Example').': 100' }}">
                </div>
                <div class="mb-3">
                    <label for="desc" class="form-label">{{ lang('Description') }}</label>
                    <textarea class="form-control" id="desc-classification" name="desc" oninput="this.value = this.value.toUpperCase()"></textarea>
                </div>
                <div class="mb-3">
                    <label for="employmentypeid" class="form-label">{{ lang('Employee Classification') }} <span class="text-danger">*</span></label>
                    <select class="form-select" id="employmentypeid-classification" name="employmentypeid">
                        <option value="">Choose</option>
                        <option value="1">DOSEN</option>
                        <option value="2">TENAGA KEPENDIDIKAN</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="activestatus" class="form-label">{{ lang('Active Status') }}<span class="text-danger">*</span></label>
                    <select class="form-select" id="activestatus-classification" name="activestatus">
                        <option value="">Choose</option>
                        <option value="1">Active</option>
                        <option value="0">Non-Active</option>
                    </select>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-sm btn-primary btn-classification"></button>
                </div>
            </form>
        </div>
      </div>
  </div>
</div>
