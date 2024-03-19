  <div class="d-flex justify-content-between align-items-baseline">
    <div>
      <h5>
          {{ lang('Address') }}
      </h5>
    </div>
    <div>
      <form>
          <div class="input-group">
            <button
                type="button" class="btn btn-sm btn-primary add-address" data-bs-toggle="modal" data-id="{{ $data->employee_identity_number }}" data-action="{{ api_url('/81b365d7cbd61e2520cbfb734380825e') }}" data-bs-target="#addressModal">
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
          @forelse ($address as $item)
          <tr>
            <td>{{ $item->address_type_name }}</td>
            <td>{{ $item->address }}</td>
            <td>{{ $item->city_region_name }}</td>
            <td>{{ $item->postal_code }}</td>
            <td class="text-center">{!! $item->active_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
            <td>
              <button
                type="button" class="btn edit-address"
                data-id="{{ $item->employee_address_id }}"
                data-employee="{{ $item->employee_identity_number }}"
                data-address_type_id="{{ $item->address_type_id }}"
                data-address_type="{{ $item->address_type_name }}"
                data-address="{{ $item->address }}"
                data-city_id="{{ $item->city_region_id }}"
                data-city="{{ $item->city_region_name }}"
                data-postal_code="{{ $item->postal_code }}"
                data-action="{{ api_url('/8fc9070f7524bd116db7d089a3e605dc') }}"
                data-bs-toggle="modal" data-bs-target="#addressModal">
                <i class="text-warning fas fa-pen"></i>
              </button>
            </td>
          </tr>
          @empty
          <tr>
            <td class="text-center" colspan="5">{{ lang('No Data Available') }}</td>
          </tr>
          @endforelse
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
          <button
            type="button" class="btn btn-sm btn-primary add-contact" data-action="" data-bs-toggle="modal" data-bs-target="#contactModal">
            <i class="fas fa-plus"></i> {{ lang('Add Data') }}
          </button>
        </div>
      </form>
    </div>
  </div>
  <div class="card-datatable table-responsive">
    <div class="table-responsive">
      <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>{{ lang('Contact Type') }}</th>
                <th>{{ lang('Priority') }}</th>
                <th>{{ lang('Description') }}</th>
                <th>{{ lang('Active Status') }}</th>
            </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @forelse ($contacts as $item)
          <tr>
            <td>{{ $item->contacttype }}</td>
            <td>{{ $item->priority }}</td>
            <td>{{ $item->account_value }}</td>
            <td class="text-center">{!! $item->active_status == 'Y' ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
          </tr>
          @empty
          <tr>
            <td class="text-center" colspan="4">{{ lang('No Data Available') }}</td>
          </tr>
          @endforelse
        </tbody>
      </table>
      <div class="text-center">
        <button class="btn btn-sm btn-primary btn-prev" data-id="1" type="button">Back</button>
        <button class="btn btn-sm btn-primary btn-next" data-id="3" type="button">Next</button>
      </div>
    </div>
  </div>

<div class="modal fade" id="addressModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-body">
            <div class="modal-body">
                <div class="mb-2">
                    <h5 id="title-modal"></h5>
                </div>
                <form id="form-address">
                    @csrf
                    @method('post')
                    <input type="hidden" name="id" id="id">
                    <input type="hidden" name="employeeidentitynumber" id="employeeidentitynumber">
                    <div class="mb-3">
                        <label class="form-label">{{ lang('Address Type') }} <span class="text-danger">*</span></label>
                        <select class="form-select" name="addresstypeid" id="addressType"></select>
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ lang('Postal Address') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="address" id="address" cols="30" rows="10"></textarea>
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ lang('Country') }} <span class="text-danger">*</span></label>
                        <select class="form-select" id="country"></select>
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                      <label class="form-label">{{ lang('Province') }} <span class="text-danger">*</span></label>
                      <select class="form-select" id="province"></select>
                      <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                      <label class="form-label">{{ lang('City') }} <span class="text-danger">*</span></label>
                      <select class="form-select" name="cityregionid" id="city"></select>
                      <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Postal Code <span class="text-danger">*</span></label>
                      <input type="number" class="form-control" name="postalcode" id="postalcode">
                      <span class="invalid-feedback"></span>
                    </div>
                    <div class="text-end">
                        <button class="btn" id="button" type="submit"></button>
                        <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="contactModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content bg-body">
          <div class="modal-body">
              <div class="mb-2">
                  <h5 id="title-modal"></h5>
              </div>
              <form id="form-address">
                  @csrf
                  @method('post')
                  <input type="hidden" name="id" id="id">
                  <input type="hidden" name="employeeidentitynumber" id="employeeidentitynumber">
                  <div class="mb-3">
                      <label class="form-label">{{ lang('Address Type') }} <span class="text-danger">*</span></label>
                      <select class="form-select" name="addresstypeid" id="addressType"></select>
                      <span class="invalid-feedback"></span>
                  </div>
                  <div class="mb-3">
                      <label class="form-label">{{ lang('Postal Address') }} <span class="text-danger">*</span></label>
                      <textarea class="form-control" name="address" id="address" cols="30" rows="10"></textarea>
                      <span class="invalid-feedback"></span>
                  </div>
                  <div class="mb-3">
                      <label class="form-label">{{ lang('Country') }} <span class="text-danger">*</span></label>
                      <select class="form-select" id="country"></select>
                      <span class="invalid-feedback"></span>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Province') }} <span class="text-danger">*</span></label>
                    <select class="form-select" id="province"></select>
                    <span class="invalid-feedback"></span>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">{{ lang('City') }} <span class="text-danger">*</span></label>
                    <select class="form-select" name="cityregionid" id="city"></select>
                    <span class="invalid-feedback"></span>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Postal Code <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" name="postalcode" id="postalcode">
                    <span class="invalid-feedback"></span>
                  </div>
                  <div class="text-end">
                      <button class="btn" id="button" type="submit"></button>
                      <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">Close</button>
                  </div>
              </form>
          </div>
      </div>
  </div>
</div>
