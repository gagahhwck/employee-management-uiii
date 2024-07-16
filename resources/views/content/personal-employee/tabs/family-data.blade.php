<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-baseline">
      <div class="">
          <h5>
              {{ lang('Marital Status') }}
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
                  <th>{{ lang('Married Status') }}</th>
                  <th>{{ lang('Date') }}</th>
                  <th>{{ lang('Document') }}</th>
                  <th>{{ lang('Approval Status') }}</th>
                  <th>{{ lang('Active Status') }}</th>
                  <th>{{ lang('Action') }}</th>
              </tr>
          </thead>
          <tbody class="table-border-bottom-0">
            @forelse ($maritals as $item)
            <tr>
              <td>{{ $item->marital_status }}</td>
              <td>{{ date('d-m-Y', strtotime($item->marital_status_time)) }}</td>
              <td><a href="{{ minio_url($item->document_url) }}"><i class="fa-solid fa-file"></i></a></td>
              <td>{!! $item->approval_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
              <td>{!! $item->active_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
              <td>
                <a class="btn-sm btn-primary" href="">
                  <i class="fa-solid fa-info-circle"></i>
                </a>
              </td>
            </tr>
            @empty
            <tr>
              <td class="text-center" colspan="6">{{ lang('Data Not Found') }}</td>
            </tr>
            @endforelse
          </tbody>
      </table>
    </div>
  </div>
</div>
<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-baseline">
      <div class="">
          <h5>
              {{ lang('Family Members') }}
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
                  <th>{{ lang('Family Status') }}</th>
                  <th>{{ lang('Fullname') }}</th>
                  <th>{{ lang('Gender') }}</th>
                  <th>{{ lang('Age') }}</th>
                  <th>{{ lang('Approval Status') }}</th>
                  <th>{{ lang('Active Status') }}</th>
                  <th>{{ lang('Action') }}</th>
              </tr>
          </thead>
          <tbody class="table-border-bottom-0">
            @forelse ($families as $item)
            <tr>
              <td>{{ $item->relations }}</td>
              <td>{{ $item->fullname }}</td>
              <td>{{ $item->gender }}</td>
              <td>{{ $item->usia }}</td>
              <td>{!! $item->approved_date == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
              <td>{!! $item->active_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
              <td>
                <a class="btn-sm btn-primary" href="">
                  <i class="fa-solid fa-info-circle"></i>
                </a>
              </td>
            </tr>
            @empty
            <tr>
              <td class="text-center" colspan="7">{{ lang('Data Not Found') }}</td>
            </tr>
            @endforelse
          </tbody>
      </table>
    </div>
  </div>
</div>
