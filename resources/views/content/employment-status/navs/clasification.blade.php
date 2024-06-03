<div class="d-flex justify-content-between align-items-baseline mb-3">
  <div>
    <span>{{ lang('Employee Classification Detailed Master Data') }}</span>
  </div>
  <div class="d-flex align-items-center">
    <div class="input-group">
      <button type="button" class="btn btn-primary ms-2"
          onclick="openModalEmployeeClassification()">
          <i class="fas fa-plus"></i> {{ lang('Add Employee Classification Details') }}
      </button>
    </div>
      <!-- Modal -->
      <div class="modal fade" id="employeeClassificationModal" tabindex="-1"
          aria-labelledby="employeeClassificationModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
              <div class="modal-content">
                  <div class="modal-header">
                      <h5 class="modal-title" id="employeeClassificationModalLabel">Add
                          Employee Classification Details</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"
                          aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                      <form action="{{ api_url('/61be66f3231bd386bb4ffc0442f932ca') }}"
                          id="employeeClassificationForm" method="POST">
                          <div class="mb-3">
                              <label for="name" class="form-label">Name<span
                                      class="text-danger">*</span></label>
                              <input type="text" class="form-control" id="name"
                                  name="name">
                              <div class="invalid-feedback">This field should be required.
                              </div>
                          </div>
                          <div class="mb-3">
                              <label for="desc" class="form-label">desc</label>
                              <textarea class="form-control" id="desc" name="desc"></textarea>
                          </div>
                          <div class="mb-3">
                              <label for="employmentypeid" class="form-label">Employee
                                  Classification<span class="text-danger">*</span></label>
                              <select class="form-select" id="employmentypeid"
                                  name="employmentypeid">
                                  <option value="">Choose</option>
                                  <!-- Opsi default -->
                                  <option value="1">DOSEN</option>
                                  <option value="2">TENAGA KEPENDIDIKAN</option>
                              </select>
                              <div class="invalid-feedback">This field should be required.
                              </div>
                          </div>
                          <div class="mb-3">
                              <label for="activestatus" class="form-label">Active
                                  Status<span class="text-danger">*</span></label>
                              <select class="form-select" id="activestatus"
                                  name="activestatus">
                                  <option value="">Choose</option>
                                  <!-- Opsi default -->
                                  <option value="1">Active</option>
                                  <option value="0">Non-Active</option>
                              </select>
                              <div class="invalid-feedback">This field should be required.
                              </div>
                          </div>
                          <div class="text-en">
                              <button type="submit" class="btn btn-primary">Save</button>
                          </div>
                      </form>
                  </div>

                  <div class="modal-footer">

                  </div>
              </div>
          </div>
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
              <td class="text-center">{!! $item->activestatus == '1'
                  ? '<span class="badge bg-success">Active</span>'
                  : '<span class="badge bg-danger">Non-Active</span>' !!}</td>
              <td>
                  <a class="btn"
                      href="{{ route('data-status-pegawai.show', $item->activestatus) }}"
                      data-bs-toggle="tooltip" title="{{ lang('Edit') }}">
                      <i class="text-warning fas fa-pen"></i>
                  </a>
              </td>
          </tr>
      @empty
          <tr>
              <td colspan="8" class="text-center">{{ lang('No Data Available') }}</td>
          </tr>
      @endforelse
  </tbody>
</table>
