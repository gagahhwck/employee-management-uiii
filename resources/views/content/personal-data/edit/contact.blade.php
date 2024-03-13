<div id="contact" class="content">
  <div class="d-flex justify-content-between align-items-baseline">
    <div>
      <h5>
          {{ lang('Address') }}
      </h5>
    </div>
    <div>
      <form>
          <div class="input-group">
            <input type="text" class="form-control" name="q"
                value="{{ request()->q }}">
              <button class="btn btn-sm btn-outline-secondary" type="submit">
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
  <div class="table-responsive">
    <table class="table">
        <thead class="table-dark">
            <tr>
                <th>{{ lang('Address Type') }}</th>
                <th>{{ lang('Postal Adress') }}</th>
                <th>{{ lang('City') }}</th>
                <th>{{ lang('Postal Code') }}</th>
                <th>{{ lang('Active Status') }}</th>
                <th>{{ lang('Action') }}</th>
            </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @foreach ($addresses as $item)
          <tr>
            <td>{{ $item->address_type_name }}</td>
            <td>{{ $item->address }}</td>
            <td>{{ $item->city_region_name }}</td>
            <td>{{ $item->postal_code }}</td>
            <td class="text-center">{!! $item->active_status == '1' ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
            <td>
              <button
                  type="button" class="btn edit"
                  data-id="{{ $item->employee_address_id }}"
                  data-type="{{ $item->address_type_name }}"
                  data-address="{{ $item->address }}"
                  data-bs-toggle="modal" data-bs-target="#typeModal">
                  <i class="text-warning fas fa-pen"></i>
              </button>
            </td>
          </tr>
          @endforeach
        </tbody>
    </table>
  </div>
  <hr>
  <div class="d-flex justify-content-between align-items-baseline">
    <div class="">
        <h5>
            {{ lang('Employee Contacts and Social Media') }}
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
                <th>{{ lang('Contact Type') }}</th>
                <th>{{ lang('Priority') }}</th>
                <th>{{ lang('Description') }}</th>
                <th>{{ lang('Active Status') }}</th>
                <th>{{ lang('Action') }}</th>
            </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @foreach ($contacts as $data)
          <tr>
            <td>{{ $data->contacttype }}</td>
            <td>{{ $data->priority }}</td>
            <td>{{ $data->account_value }}</td>
            <td class="text-center">{!! $data->active_status == 'Y' ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
            <td>
              <button
                    type="button" class="btn edit"
                    data-id="{{ $item->employee_address_id }}"
                    data-type="{{ $item->address_type_name }}"
                    data-address="{{ $item->address }}"
                    data-bs-toggle="modal" data-bs-target="#typeModal">
                    <i class="text-warning fas fa-pen"></i>
                </button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
