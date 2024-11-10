<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-baseline">
      <div class="">
          <h5>
              {{ lang('Education History') }}
          </h5>
      </div>
      <div class="">
        <form>
          <div class="input-group">
              <input type="text" class="form-control" name="q" placeholder="Search"
                  value="{{ request()->q }}">
              <div class="input-group-append">
                <button class="btn btn-outline-secondary" type="submit">
                    <i class="fas fa-search"></i>
                </button>
              </div>
          </div>
        </form>
      </div>
  </div>
  <div class="card-datatable table-responsive">
    <div class="table-responsive">
      <table class="table">
          <thead class="table-dark">
              <tr>
                  <th>{{ lang('Educational Institution') }}</th>
                  <th>{{ lang('Study Program') }}</th>
                  <th>{{ lang('Final Score') }}</th>
                  <th>{{ lang('Start Date') }}</th>
                  <th>{{ lang('End Date') }}</th>
                  <th>{{ lang('Duration') }}</th>
                  <th>{{ lang('Academic Degree') }}</th>
                  <th>{{ lang('Approval Status') }}</th>
              </tr>
          </thead>
          <tbody class="table-border-bottom-0">
            @forelse ($personal->education_histories as $education)
            <tr>
              <td>{{ $education->school?->name ?? '-' }}</td>
              <td>{{ $education->education_program?->program_name ?? '-' }}</td>
              <td>{{ $education->final_score }}</td>
              <td>{{ date('d F Y', strtotime($education->start_date)) }}</td>
              <td>{{ date('d F Y', strtotime($education->end_date)) }}</td>
              <td>{{ $education->duration ?? '-' }}</td>
              <td>{{ $education->education_categories?->name ?? '-' }}</td>
              <td class="text-center">
                {!! $education->approval_status == '1' ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : ($education->approval_status == '0' ? '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>' : '<span class="badge bg-warning"><i class="fa-solid fa-exclamation"></i></span>') !!}
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="9" class="text-center">{{ lang('Data not found') }}</td>
            </tr>
            @endforelse
          </tbody>
      </table>
    </div>
  </div>
</div>
