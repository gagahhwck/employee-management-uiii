  {{-- ADDRESS --}}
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
                type="button" class="btn btn-sm btn-primary add-address"
                data-bs-toggle="modal"
                data-id="{{ request('identity_card_number') }}"
                data-bs-target="#addressModal">
                <i class="fas fa-plus"></i> {{ lang('Add Data') }}
            </button>
          </div>
      </form>
    </div>
  </div>
  <div class="table-responsive border-bottom mb-4">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>{{ lang('Address Type') }}</th>
                <th>{{ lang('Postal Adress') }}</th>
                <th>{{ lang('City') }}</th>
                <th>{{ lang('Postal Code') }}</th>
                <th class="text-center">{{ lang('Active Status') }}</th>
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
                data-bs-toggle="modal" data-bs-target="#addressModal">
                <i class="text-warning fas fa-pen"></i>
              </button>
            </td>
          </tr>
          @empty
          <tr>
            <td class="text-center" colspan="6">{{ lang('No Data Available') }}</td>
          </tr>
          @endforelse
        </tbody>
    </table>
  </div>
  {{-- CONTACT --}}
  <div class="d-flex justify-content-between align-items-baseline">
    <div class="">
        <h5>
            {{ lang('Contacts, Social Media and Scientic Profile') }}
            <i class="fa-solid fa-circle-info" data-bs-toggle="tooltip" title="at least email institution fill"></i>
        </h5>
    </div>
    <div class="">
      <form>
        <div class="input-group">
          <button
            type="button" class="btn btn-sm btn-primary add-contact"
            data-id="{{ request('identity_card_number') }}"
            data-bs-toggle="modal"
            data-bs-target="#contactModal">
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
                <th>{{ lang('Description') }}</th>
                <th class="text-center">{{ lang('Active Status') }}</th>
                <th>{{ lang('Action') }}</th>
            </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @forelse ($contacts as $item)
          <tr>
            <td>{{ $item->contacttype }}</td>
            <td>{{ $item->account_value }}</td>
            <td class="text-center">
              {!! $item->active_status == 'Y' ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}
            </td>
            <td>
              <button
                type="button" class="btn edit-contact"
                data-id_contact="{{ $item->id_contact }}"
                data-employee_contact="{{ $item->employee_identity_number }}"
                data-contact_type_id="{{ $item->id_contacttype }}"
                data-contact_type="{{ $item->contacttype }}"
                data-account_value="{{ $item->account_value }}"
                data-bs-toggle="modal" data-bs-target="#contactModal">
                <i class="text-warning fas fa-pen"></i>
              </button>
            </td>
          </tr>
          @empty
          <tr>
            <td class="text-center" colspan="4">{{ lang('No Data Available') }}</td>
          </tr>
          @endforelse
        </tbody>
      </table>
      <div class="text-center">
        <button class="btn btn-sm btn-primary btn-prev" data-id="1" type="button" disabled>{{ lang('Back') }}</button>
        <button class="btn btn-sm btn-primary btn-next" data-id="3" type="button">{{ lang('Next') }}</button>
      </div>
    </div>
  </div>

{{-- ADDRESS MODAL --}}
@include('content.employees.create-steps.modals.address-modal')

{{-- CONTACT MODAL --}}
@include('content.employees.create-steps.modals.contact-modal')
