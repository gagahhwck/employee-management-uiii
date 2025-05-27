<div class="d-flex justify-content-between align-items-baseline mb-3">
  <div>
      <span>{{ lang('Data Master Inpassing and Promotion') }}</span>
  </div>
  <form>
      <div class="input-group">
        @permission('ema.admin-inpassing-promotion-create')
          <button type="button" class="btn btn-sm btn-primary add-promotion" data-url="/d0a3bab26658a2b6b6b383bd509d5f44">
              <i class="fas fa-plus"></i> {{ lang('Add Inpassing') }}
          </button>
          <a class="btn btn-sm btn-outline-secondary" href="{{ route('payroll.configuration.income-reference') }}">
              {{ lang('View').' '.lang('Inpassing').' '.lang('References') }}
          </a>
        @endpermission
      </div>
  </form>
</div>
<table class="table table-responsive table-bordered" id="table-functional-promotion">
  <thead class="table-dark">
      <tr>
          <th>No.</th>
          <th>{{ lang('Rank') }}</th>
          <th>{{ lang('Group') }}</th>
          <th>{{ lang('Academic Position') }}</th>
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
              <td class="text-center">{!! $item->rankactivestatus == '1' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Non-Active</span>' !!}</td>
              <td>
                @permission('ema.admin-inpassing-promotion-edit')
                  <button class="btn edit-promotion"
                data-url="/2b3f3b26fd2f7cd2ffcac5aa21a0226d"
                data-id="{{ $item->rankid }}"
                data-rankname="{{ $item->rankname }}"
                data-rankgroup="{{ $item->rankgroup }}"
                data-academic_id="{{ $item->employmentfunctionid }}"
                data-academic_name="{{ $item->employmentfunctionname }}"
                data-score="{{ $item->creditscore }}"
                data-rankdesc="{!! $item->rankdesc !!}"
                data-active="{{ $item->rankactivestatus }}"
                data-bs-toggle="tooltip"
                title="{{ lang('Edit') }}">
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

<!-- Modal -->
<div class="modal fade" id="inpassingPromotionModal" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="inpassingPromotionModalLabel"></h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <form id="promotionForm">
                  <input type="hidden" id="id-promotion" name="employmentrankid">
                  <input type="hidden" id="method-promotion">
                  <input type="hidden" id="endpoint-promotion">
                  <div class="mb-3">
                      <label for="rank" class="form-label">{{ lang('Rank') }} <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" id="rank-promotion" name="name" placeholder="{{ lang('Example').' : '.lang('Coach') }}">
                  </div>
                  <div class="mb-3">
                      <label for="group" class="form-label">{{ lang('Group') }} <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" id="group-promotion" name="group" placeholder="{{ lang('Example') }} : Gol. IV/a">
                  </div>
                  <div class="mb-3">
                      <label for="academicPosition" class="form-label">{{ lang('Academic Position') }} <span class="text-danger">*</span></label>
                      <select class="form-select" id="academic-promotion" name="employmenfunctionid">
                      </select>
                  </div>
                  <div class="mb-3 number-input">
                    <label for="creditScore" class="form-label">{{ lang('Credit Score') }}</label>
                    <input type="number" class="form-control" id="score-promotion" name="creditscore" placeholder="{{ lang('Example') }}: 100">
                  </div>
                  <div class="mb-3">
                    <label for="description" class="form-label">{{ lang('Description') }}</label>
                    <textarea class="form-control" id="desc-promotion" name="description" placeholder="{{ lang('Example') }} : Description"></textarea>
                  </div>
                  <div class="mb-3">
                    <label for="activeStatus" class="form-label">{{ lang('Active Status') }} <span class="text-danger">*</span></label>
                    <select class="form-select" id="activeStatus-promotion" name="activestatus">
                      <option value="">{{ lang('Choose') }}</option>
                      <option value="1">{{ lang('YES') }}</option>
                      <option value="0">{{ lang('NO') }}</option>
                    </select>
                  </div>
                  <div class="text-center">
                      <button type="submit" class="btn btn-primary btn-promotion"></button>
                  </div>
              </form>
          </div>
      </div>
  </div>
</div>

