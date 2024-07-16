<div class="d-flex justify-content-between align-items-baseline mb-3">
  <div>
      <span>{{ lang('Data Master Inpassing and Promotion') }}</span>
  </div>
  <form>
      <div class="input-group">
          <button type="button" class="btn btn-primary ms-2"
              onclick="openModalInpassingPromotion()">
              <i class="fas fa-plus"></i> {{ lang('Add Inpassing') }}
          </button>
      </div>

      <!-- Modal -->
      <div class="modal fade" id="inpassingPromotionModal" tabindex="-1"
          aria-labelledby="inpassingPromotionModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
              <div class="modal-content">
                  <div class="modal-header">
                      <h5 class="modal-title" id="inpassingPromotionModalLabel">Add
                          Inpassing</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"
                          aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                      <form id="academicPositionForm">
                          <div class="mb-3">
                              <label for="rank" class="form-label">Rank<span
                                      class="text-danger">*</span></label>
                              <input type="text" class="form-control" id="rank"
                                  name="rank" placeholder="Example : Coach">
                              <div class="invalid-feedback">This field should be required.
                              </div>
                          </div>

                          <div class="mb-3">
                              <label for="group" class="form-label">Group<span
                                      class="text-danger">*</span></label>
                              <input type="text" class="form-control" id="group"
                                  name="group" placeholder="Example : Gol. IV/a">
                              <div class="invalid-feedback">This field should be required.
                              </div>
                          </div>

                          <div class="mb-3">
                              <label for="academicPosition" class="form-label">Academic
                                  Position<span class="text-danger">*</span></label>
                              <select class="form-select" id="academicPosition"
                                  name="academicPosition">
                                  <option value="">Choose</option>
                                  <!-- Opsi default -->
                                  @php
                                      $uniqueTypes = array_unique(
                                          array_column($academic_position, 'name'),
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

                          <div class="mb-3 number-input">
                              <label for="creditScore" class="form-label">Credit Score<span
                                      class="text-danger">*</span></label>
                              <div class="input-group">
                                  <input type="number" class="form-control"
                                      id="creditScore" name="creditScore"
                                      placeholder="Example: 100">
                                  <button type="button" class="btn btn-outline-secondary"
                                      onclick="increaseValueCreditScore()">+</button>
                                  <button type="button" class="btn btn-outline-secondary"
                                      onclick="decreaseValueCreditScore()">-</button>
                              </div>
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
          <th>{{ lang('Rank') }}</th>
          <th>{{ lang('Group') }}</th>
          <th>{{ lang('Academic Position') }}</th>
          <th>{{ lang('Allowance') }}</th>
          <th>{{ lang('Active Status') }}</th>
          <th>{{ lang('Action') }}</th>
      </tr>
  </thead>
  <tbody>
      @forelse ($inpassing as $item)
          <tr>
              <td>{{ no($inpassing, $loop) }}</td>
              <td>{{ $item->rankname }}</td>
              <td>{{ $item->rankgroup }}</td>
              <td>{{ $item->employmentfunctionname }}</td>
              <td>{{ '-' }}</td>
              <td class="text-center">{!! $item->rankactivestatus == '1'
                  ? '<span class="badge bg-success">Active</span>'
                  : '<span class="badge bg-danger">Non-Active</span>' !!}</td>
              <td>
                  <a class="btn"
                      href="{{ route('data-status-pegawai.edit', $item->rankactivestatus) }}"
                      data-bs-toggle="tooltip" title="{{ lang('Edit') }}">
                      <i class="text-warning fas fa-pen"></i>
                  </a>
                  @if ($item->rankactivestatus == 0)
                      <a class="btn"
                          href="{{ route('data-status-pegawai.edit', $item->rankactivestatus) }}"
                          data-bs-toggle="tooltip" title="{{ lang('Edit') }}">
                          <i class="text-warning fas fa-pen"></i>
                      </a>
                  @endif
              </td>
          </tr>
      @empty
          <tr>
              <td colspan="8" class="text-center">{{ lang('No Data Available') }}</td>
          </tr>
      @endforelse
  </tbody>
</table>

