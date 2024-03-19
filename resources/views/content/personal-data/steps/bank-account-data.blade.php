<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-baseline">
      <div class="">
          <h5>
              {{ lang('Bank Account') }}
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
                  <th>{{ lang('Bank Name') }}</th>
                  <th>{{ lang('Account Number') }}</th>
                  <th>{{ lang('Owner Name') }}</th>
                  <th>{{ lang('Main Status') }}</th>
                  <th>{{ lang('Active Status') }}</th>
                  <th>{{ lang('Approval Status') }}</th>
                  <th>{{ lang('Action') }}</th>
              </tr>
          </thead>
          <tbody class="table-border-bottom-0">
            @foreach ($banks as $item)
            <tr>
              <td>{{ $item->bank_name }}</td>
              <td>{{ $item->account_number }}</td>
              <td>{{ $item->account_name }}</td>
              <td class="text-center">{!! $item->main_priority_status == '1' ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
              <td class="text-center">{!! $item->active_status == '1' ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
              <td class="text-center">{!! $item->approvement_status == '1' ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
              <td>
                <a class="btn-sm btn-primary" href="">
                  <i class="fa-solid fa-eye"></i>
                </a>
              </td>
            </tr>
            @endforeach
          </tbody>
      </table>
    </div>
  </div>
</div>
