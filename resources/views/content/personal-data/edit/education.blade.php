<div id="education" class="content">
  <div class="d-flex justify-content-between align-items-baseline">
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
              <button class="btn btn-outline-secondary" type="submit">
                  <i class="fas fa-search"></i>
              </button>
              <button
                  type="button" class="btn btn-sm btn-primary" id="create" data-bs-toggle="modal" data-bs-target="#createModal">
                  <i class="fas fa-plus"></i> {{ lang('Add Data') }}
              </button>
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
                <th>{{ lang('Action') }}</th>
            </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @foreach ($educations as $item)
          <tr>
            <td>{{ $item->school_name }}</td>
            <td>{{ $item->program_name }}</td>
            <td>{{ $item->final_score }}</td>
            <td>{{ date('d F Y', strtotime($item->start_date)) }}</td>
            <td>{{ date('d F Y', strtotime($item->end_date)) }}</td>
            <td>{{ $item->durasi }}</td>
            <td>{{ '-' }}</td>
            <td class="text-center">{!! $item->active_status == '1' ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
            <td>
              <a class="btn-sm" href="">
                <i class="text-warning fa-solid fa-pen"></i>
              </a>
            </td>
          </tr>
          @endforeach
        </tbody>
    </table>
  </div>
</div>
</div>
