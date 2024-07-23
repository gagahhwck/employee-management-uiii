<div class="d-flex justify-content-between align-items-baseline mb-3">
  <div>
      <span>{{ lang('Academic Position Master Data') }}</span>
  </div>
  <form>
      <div class="input-group">
          <button type="button" class="btn btn-primary ms-2"
              onclick="openModalAcademicPosition()">
              <i class="fas fa-plus"></i> {{ lang('Add Academic Position') }}
          </button>
      </div>

      <!-- Modal -->
      <div class="modal fade" id="academicPositionModal" tabindex="-1"
          aria-labelledby="academicPositionModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
              <div class="modal-content">
                  <div class="modal-header">
                      <h5 class="modal-title" id="academicPositionModalLabel">
                          Add Academic Position</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"
                          aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                      <form id="academicPositionForm">
                          <div class="mb-3">
                              <label for="name" class="form-label">Name<span
                                      class="text-danger">*</span></label>
                              <input type="text" class="form-control" id="name"
                                  name="name" placeholder="Example : Expert Assistant">
                              <div class="invalid-feedback">This field should be required.
                              </div>
                          </div>

                          <div class="mb-3">
                              <label for="employeeType" class="form-label">Employee
                                  Classification<span class="text-danger">*</span></label>
                              <select class="form-select" id="employeeType"
                                  name="employeeType">
                                  <option value="">Choose</option>
                                  <!-- Opsi default -->
                                  @php
                                      $uniqueTypes = array_unique(
                                          array_column(
                                              $employment_status,
                                              'employeetypename',
                                          ),
                                      );
                                  @endphp
                                  @foreach ($uniqueTypes as $type)
                                      <option value="{{ $type }}">
                                          {{ $type }}</option>
                                  @endforeach
                              </select>
                              <div class="invalid-feedback">This field should be required.
                              </div>
                          </div>


                          <div class="mb-3">
                              <label for="abbreviation" class="form-label">Abbreviation<span
                                      class="text-danger">*</span></label>
                              <textarea class="form-control" id="abbreviation" name="abbreviation" placeholder="Example : AA"></textarea>
                              <div class="invalid-feedback">This field should be required.
                              </div>
                          </div>

                          <div class="mb-3">
                              <label for="description" class="form-label">Description<span
                                      class="text-danger">*</span></label>
                              <textarea class="form-control" id="description" name="description" placeholder="Example : Description"></textarea>
                              <div class="invalid-feedback">This field should be required.
                              </div>
                          </div>

                          <div class="mb-3 number-input">
                              <label for="level" class="form-label">Level<span
                                      class="text-danger">*</span></label>
                              <div class="input-group">
                                  <input type="number" class="form-control" id="level"
                                      name="level">
                                  <button type="button" class="btn btn-outline-secondary"
                                      onclick="increaseValueLevel()">+</button>
                                  <button type="button" class="btn btn-outline-secondary"
                                      onclick="decreaseValueLevel()">-</button>
                              </div>
                              <div class="invalid-feedback">This field should be required.
                              </div>
                          </div>


                          <div class="mb-3">
                              <label for="activeStatus" class="form-label">Active
                                  Status<span class="text-danger">*</span></label>
                              <select class="form-select" id="activeStatus"
                                  name="activeStatus">
                                  <option value="">Choose</option>
                                  <!-- Opsi default -->
                                  <option value="1">Active</option>
                                  <option value="0">Non-Active</option>
                              </select>
                              <div class="invalid-feedback">This field should be required.
                              </div>
                          </div>
                      </form>
                  </div>

                  <div class="modal-footer">
                      <button type="button" class="btn btn-primary"
                          onclick="saveEmployeeClassification()">Save</button>
                  </div>
              </div>
          </div>
      </div>

  </form>
</div>
<table class="table table-responsive table-bordered">
  <thead class="table-dark">
      <tr>
          <th>No.</th>
          <th>{{ lang('Name') }}</th>
          <th>{{ lang('Employee Classification') }}</th>
          <th>{{ lang('Active Status') }}</th>
          <th>{{ lang('Action') }}</th>
      </tr>
  </thead>
  <tbody>
      @forelse ($academic_position as $item)
          <tr>
              <td>{{ no($academic_position, $loop) }}</td>
              <td>{{ $item->name }}</td>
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
