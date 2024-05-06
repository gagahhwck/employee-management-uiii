  {{-- Family --}}
  <div class="d-flex justify-content-between align-items-baseline">
    <div>
      <h5>
          {{ lang('Family Member') }}
      </h5>
    </div>
    <div>
      <button
        type="button" class="btn btn-sm btn-primary add-family"
        data-id="{{ request('identity_card_number') }}"
        data-family_card="{{ $family_doc == null ? 0 : 1 }}">
        <i class="fas fa-plus"></i> {{ lang('Add Data') }}
      </button>
      <a class="btn btn-sm btn-primary {{ $family_doc == null ? 'disabled' : '' }}" data-fancybox="pdf" href="{{ $family_doc ? $family_doc->url : '' }}">
        {{ lang('View Family Card') }}
      </a>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>{{ lang('Family Status') }}</th>
                <th>{{ lang('Full Name') }}</th>
                <th>{{ lang('Gender') }}</th>
                <th>{{ lang('Age Yr') }}</th>
                <th class="text-center">{{ lang('Approval Status') }}</th>
                <th class="text-center">{{ lang('Active Status') }}</th>
                <th>{{ lang('Action') }}</th>
            </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @forelse ($family as $item)
          <tr>
            <td>{{ $item->relations }}</td>
            <td>{{ $item->fullname_family }}</td>
            <td>{{ $item->gender }}</td>
            <td>{{ $item->usia }}</td>
            <td class="text-center">{!! $item->status_persetujuan == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
            <td class="text-center">{!! $item->active_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
            <td>
              <button
                type="button" class="btn edit-family"
                data-id_employee_family="{{ request('identity_card_number') }}"
                data-family_id="{{ $item->employee_family_id }}"
                data-family_relation_id="{{ $item->family_relationship_id }}"
                data-relations="{{ $item->relations }}"
                data-identity_number="{{ $item->identity_number }}"
                data-fullname_family="{{ $item->fullname_family }}"
                data-birth_place="{{ $item->birth_place }}"
                data-birth_date="{{ date('Y-m-d', strtotime($item->birth_date ?? "")) }}"
                data-gender_id="{{ $item->genderid }}"
                data-gender="{{ $item->gender }}"
                data-living_status="{{ $item->living_status }}"
                data-health_insurance_number="{{ $item->health_insurance_number }}"
                data-birth_certificate_number="{{ $item->birth_certificate_number }}"
                data-family_card_number="{{ $item->family_card_number }}"
                data-death_date="{{ date('Y-m-d', strtotime($item->death_date ?? "")) }}"
                data-bs-toggle="modal" data-bs-target="#familyModal">
                <i class="text-warning fas fa-pen"></i>
              </button>
            </td>
          </tr>
          @empty
          <tr>
            <td class="text-center" colspan="7">{{ lang('No Data Available') }}</td>
          </tr>
          @endforelse
        </tbody>
    </table>
  </div>
  {{-- CONTACT --}}
  <hr>
  <div class="d-flex justify-content-between align-items-baseline">
    <div class="">
        <h5>
            {{ lang('Martial Status Employee') }}
        </h5>
    </div>
    <div class="">
      <form>
        <div class="input-group">
          {{-- <button
            type="button" class="btn btn-sm btn-primary add-martial {{ $family_doc == null ? 'disabled' : '' }}"
            data-id="{{ request('identity_card_number') }}"
            data-action=""
            data-bs-toggle="modal"
            data-bs-target="#martialModal">
            <i class="fas fa-plus"></i> {{ lang('Add Data') }}
          </button> --}}
        </div>
      </form>
    </div>
  </div>
  <div class="card-datatable table-responsive">
    <div class="table-responsive">
      <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>{{ lang('Married Status') }}</th>
                <th>{{ lang('Date') }}</th>
                <th>{{ lang('Document') }}</th>
                <th class="text-center">{{ lang('Approval Status') }}</th>
                <th class="text-center">{{ lang('Active Status') }}</th>
                <th>{{ lang('Action') }}</th>
            </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @forelse ($marital as $item)
          <tr>
            <td>{{ $item->marital_status }}</td>
            <td>{{ date('d-F-Y', strtotime($item->marital_status_time)) }}</td>
            <td>
              @if ($item->document_url == null)
                  -
              @else
                  <a class="btn btn-sm btn-secondary" href="{{ $item->document_url }}"><i class="fas fa-file"></i></a>
              @endif
            </td>
            <td class="text-center">
              {!! $item->approval_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}
            </td>
            <td class="text-center">
              {!! $item->active_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}
            </td>
            <td>
              <button
                type="button" class="btn edit-family"
                data-bs-toggle="modal" data-bs-target="#familyModal">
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
      <div class="text-center">
        <button class="btn btn-sm btn-primary btn-prev" data-id="4" type="button">{{ lang('Back') }}</button>
        <a class="btn btn-sm btn-success" href="{{ route('employee-data.data-pegawai') }}">Finish</a>
      </div>
    </div>
  </div>

{{-- FAMILY MODAL --}}
@include('content.employees.create-steps.modals.family-modal')

{{-- CONTACT MODAL --}}
<div class="modal fade" id="martialModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content bg-body">
          <div class="modal-body">
              <div class="mb-2">
                  <h5 id="title-contact"></h5>
              </div>
              <form id="form-contact">
                  @csrf
                  @method('post')
                  <input type="hidden" name="id" id="idContact">
                  <input type="hidden" name="employeeidentitynumber" id="employeeIdentityContact">
                  <div class="mb-3">
                      <label class="form-label">{{ lang('Contact Type') }} <span class="text-danger">*</span></label>
                      <select class="form-select" name="contacttypeid" id="contactType"></select>
                      <span class="invalid-feedback"></span>
                  </div>
                  {{-- <div class="mb-3">
                      <label class="form-label">{{ lang('Priority') }} <span class="text-danger">*</span></label>
                      <select class="form-select" name="mainprioritystatus" id="mainPriority">
                        <option value="">{{ lang('Select') }}</option>
                        <option value="1">{{ lang('Main') }}</option>
                        <option value="2">{{ lang('Alternatives') }}</option>
                      </select>
                      <span class="invalid-feedback"></span>
                  </div> --}}
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Account Name') }} <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="accountvalue" id="accountValue">
                    <span class="invalid-feedback"></span>
                  </div>
                  <div class="text-end">
                      <button class="btn" id="button-contact" type="submit"></button>
                      <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
                  </div>
              </form>
          </div>
      </div>
  </div>
</div>

{{-- DOCUMENT MODAL --}}
@include('content.employees.create-steps.modals.family-certificate-modal')
