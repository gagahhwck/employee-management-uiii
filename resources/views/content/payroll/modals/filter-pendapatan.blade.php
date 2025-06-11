<div class="modal fade" id="modal-filter" data-bs-backdrop="static">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5>{{ lang('Filters') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="filter">
          <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                  <select class="form-select" name="filters[pendapatan.nama]" id="component-name">
                    @if (isset(request()->filters['pendapatan.nama']) && request()->filters['pendapatan.nama'])
                      <option value="{{ request()->filters['pendapatan.nama'] }}" selected>{{ request()->filters['pendapatan.nama'] }}</option>
                    @endif
                  </select>
                </div>
                <div class="mb-3">
                  <select class="form-select" name="filters[posisi_id]" id="position-type">
                  @if (isset(request()->filters['posisi_id']) && request()->filters['posisi_id'])
                    <option value="{{ request()->filters['posisi_id'] }}" selected>{{ request('position_type') }}</option>
                  @endif
                  </select>
                  <input type="hidden" name="position_type" id="positionType" value="{{ request('position_type') }}">
                </div>
                <div class="mb-3">
                  <select class="form-select" name="filters[employment_rank_id]" id="employee-rank">
                  @if (isset(request()->filters['employment_rank_id']) && request()->filters['employment_rank_id'])
                    <option value="{{ request()->filters['employment_rank_id'] }}" selected>{{ request('employee_rank') }}</option>
                  @endif
                  </select>
                  <input type="hidden" name="employee_rank" id="employee_rank" value="{{ request('employee_rank') }}">
                </div>
                <div class="mb-3">
                  <select class="form-select" name="filters[status_kepegawaian_id]" id="employment-status">
                  @if (isset(request()->filters['status_kepegawaian_id']) && request()->filters['status_kepegawaian_id'])
                    <option value="{{ request()->filters['status_kepegawaian_id'] }}" selected>{{ request('employment_status') }}</option>
                  @endif
                  </select>
                  <input type="hidden" name="employment_status" id="employment_status" value="{{ request('employment_status') }}">
                </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <select class="form-select" name="filters[tipe_pendapatan_id]" id="income-type">
                @if (isset(request()->filters['tipe_pendapatan_id']) && request()->filters['tipe_pendapatan_id'])
                  <option value="{{ request()->filters['tipe_pendapatan_id'] }}" selected>{{ request('income_type') }}</option>
                @endif
              </select>
              </div>
              <input type="hidden" name="income_type" id="incomeType" value="{{ request('income_type') }}">
              <div class="mb-3">
                <select class="form-select" name="filters[lama_kerja]" id="long-work">
                  <option value="">{{ lang('Select Year') }}</option>
                  @if (isset(request()->filters['lama_kerja']) && request()->filters['lama_kerja'])
                    <option value="{{ request()->filters['lama_kerja'] }}" selected>{{ request()->filters['lama_kerja'] }}</option>
                  @endif
                </select>
              </div>
              {{-- <div class="mb-3">
                <select class="form-select" name="filters[jenjang_pendidikan_id]" id="employment-education">
                @if (isset(request()->filters['jenjang_pendidikan_id']) && request()->filters['jenjang_pendidikan_id'])
                  <option value="{{ request()->filters['jenjang_pendidikan_id'] }}" selected>{{ request('employment_education') }}</option>
                @endif
                </select>
                <input type="hidden" name="employment_education" id="employmentEducation" value="{{ request('employment_education') }}">
              </div> --}}
            </div>
          </div>
          <div class="text-center">
            <button class="btn btn-sm btn-primary" type="submit">{{ lang('Submit') }}</button>
          </div>
        </form>
      </div>
      </div>
    </div>
  </div>
</div>
