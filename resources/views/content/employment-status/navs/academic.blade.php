<div class="d-flex justify-content-between align-items-baseline mb-3">
  <div>
      <span>{{ lang('Academic Position Master Data') }}</span>
  </div>
  <form>
      <div class="input-group">
          <button type="button" class="btn btn-sm btn-primary ms-2 add-position-academic" data-url="/fa3f29de97ad421f9bee898dbe692850">
              <i class="fas fa-plus"></i> {{ lang('Add Academic Position') }}
          </button>
      </div>
  </form>
</div>
<table class="table table-responsive table-bordered" id="table-functional-position-academic">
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
              <td class="text-center">{!! $item->activestatus == '1' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Non-Active</span>' !!}</td>
              <td>
                  <button class="btn edit-position-academic"
                  data-url="/3f9f135303ff775ff147f49049e6ff36"
                  data-id="{{ $item->id }}"
                  data-name="{{ $item->name }}"
                  data-desc="{{ $item->description ?? '' }}"
                  data-tier="{{ $item->tier ?? '' }}"
                  data-abbreviation="{{ $item->abbreviation ?? '' }}"
                  data-employeetypeid="{{ $item->employeetypeid }}"
                  data-activestatus="{{ $item->activestatus }}"
                  data-bs-toggle="tooltip" title="{{ lang('Edit') }}">
                    <i class="text-warning fas fa-pen"></i>
                  </button>
              </td>
          </tr>
      @empty
          <tr>
              <td colspan="8" class="text-center">{{ lang('No Data Available') }}</td>
          </tr>
      @endforelse
  </tbody>
</table>

<!-- Modal -->
<div class="modal fade" id="academicPositionModal" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="academicPositionModalLabel"></h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="academicPositionForm">
              <input type="hidden" id="id-academic" name="employmentfunctionid">
              <input type="hidden" id="endpoint-academic">
              <input type="hidden" id="method-academic">
              <div class="mb-3">
                <label for="name" class="form-label">{{ lang('Name') }} <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name-academic" name="name" placeholder="Example : Expert Assistant" oninput="this.value = this.value.toUpperCase()">
              </div>
              <div class="mb-3">
                <label for="employeeType" class="form-label">{{ lang('Employee Classification') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="employeeType-academic" name="employmentypeid">
                  <option value="">Choose</option>
                  <option value="1">DOSEN</option>
                  <option value="2">TENAGA KEPENDIDIKAN</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="abbreviation" class="form-label">{{ lang('Abbreviation') }}</label>
                <input class="form-control" id="abbreviation-academic" name="abbreviation" placeholder="Example : AA" oninput="this.value = this.value.toUpperCase()">
              </div>
              <div class="mb-3">
                <label for="description" class="form-label">{{ lang('Description') }}</label>
                <textarea class="form-control" id="description-academic" name="desc" placeholder="Example : Description"></textarea>
              </div>
              <div class="mb-3 number-input">
                <label for="level" class="form-label">{{ lang('Level') }}</label>
                <div class="input-group" style="max-width: 160px;">
                  <button class="btn btn-outline-light shadow-none" id="btn-tier-minus" type="button"><i class="fa-solid fa-minus"></i></button>
                  <input type="number" class="form-control tier-academic" id="level-academic" name="tier" readonly value="0">
                  <button class="btn btn-outline-light" id="btn-tier-plus" type="button"><i class="fa-solid fa-plus"></i></button>
                </div>
              </div>
              <div class="mb-3">
                <label for="activeStatus" class="form-label">{{ lang('Active Status') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="activeStatus-academic" name="activestatus">
                  <option value="">Choose</option>
                  <option value="1">YES</option>
                  <option value="0">NO</option>
                </select>
              </div>
              <div class="text-center">
                <button type="submit" class="btn btn-sm btn-primary btn-academic"></button>
              </div>
            </form>
          </div>
      </div>
  </div>
</div>

