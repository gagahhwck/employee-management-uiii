  {{-- Family --}}
  <div class="d-flex justify-content-between align-items-baseline">
    <div>
      <h5>
          {{ lang('Family Member') }}
      </h5>
    </div>
    <div>
      @if ($family_doc == null)
      <button class="btn btn-sm btn-primary upload-family-card"
      data-bs-toggle="modal"
      data-bs-target="#familyCardModal">
      {{ lang('Upload Family Card') }}</button>
      @else
      <button
        type="button" class="btn btn-sm btn-primary add-family"
        data-bs-toggle="modal"
        data-id="{{ $personal->employee_identity_number }}"
        data-action="" data-bs-target="#familyModal">
        <i class="fas fa-plus"></i> {{ lang('Add Data') }}
      </button>
      @endif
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
                data-relation_id="{{ $item->family_relationship_id }}"
                data-relation="{{ $item->relations }}"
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
          <button
            type="button" class="btn btn-sm btn-primary add-martial {{ $family_doc == null ? 'disabled' : '' }}"
            data-id="{{ $personal->employee_identity_number }}"
            data-action=""
            data-bs-toggle="modal"
            data-bs-target="#martialModal">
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
<div class="modal fade" id="familyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-body">
            <div class="modal-body">
                <div class="mb-2">
                    <h5 id="title-family"></h5>
                </div>
                <form id="form-family">
                    @csrf
                    @method('post')
                    <input type="hidden" name="id" id="id">
                    <input type="hidden" name="employeeidentitynumber" id="employeeIdentityFamily">
                    <div class="mb-2">
                        <label class="form-label">{{ lang('Family Status') }} <span class="text-danger">*</span></label>
                        <select class="form-select" name="" id="familyStatus"></select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">{{ lang('Identity Card or Passport') }} <span class="text-danger">*</span></label>
                        <input class="form-control" type="number" id="identityCardFamily">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">{{ lang('Full Name') }} <span class="text-danger">*</span></label>
                        <input class="form-control" type="text" id="nameFamily">
                    </div>
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Birthplace') }} <span class="text-danger">*</span></label>
                      <input class="form-control" type="text" id="birthPlaceFamily">
                    </div>
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Date of Birth') }} <span class="text-danger">*</span></label>
                      <input class="form-control" type="date" name="" id="birthDateFamily">
                    </div>
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Gender') }} <span class="text-danger">*</span></label>
                      <select class="form-select" name="" id="genderFamily"></select>
                    </div>
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Living Status') }} <span class="text-danger">*</span></label>
                      <select class="form-select" name="" id="livingStatus">
                        <option value="">Select</option>
                        <option value="1">{{ lang('Alive') }}</option>
                        <option value="0">{{ lang('Dead') }}</option>
                      </select>
                    </div>
                    {{-- <div class="row">
                      <div class="col-md-6">
                        <span>{{ lang('Birth Certificate Document') }}</span>
                        <hr class="m-0">
                        <div class="mb-2">
                          <label class="form-label">{{ lang('Document Number') }} <span class="text-danger">*</span></label>
                          <input class="form-control" type="number" name="" id="documentBirthFamily">
                        </div>
                        <div class="mb-2">
                          <label class="form-label">{{ lang('Document Date') }} <span class="text-danger">*</span></label>
                          <input class="form-control" type="text" name="" id="documentDateFamily">
                        </div>
                        <div class="mb-2">
                          <label class="form-label">{{ lang('Upload Evidance') }} <span class="text-danger">*</span></label>
                          <input class="form-control" type="file" name="" id="documentFileFamily">
                        </div>
                      </div>
                      <div class="col-md-6">
                        <span>{{ lang('ID Card Document') }}</span>
                        <hr class="m-0">
                        <div class="mb-2">
                          <label class="form-label">{{ lang('Document Number') }} <span class="text-danger">*</span></label>
                          <input class="form-control" type="number" name="" id="documenttBirthFamily">
                        </div>
                        <div class="mb-2">
                          <label class="form-label">{{ lang('Document Date') }} <span class="text-danger">*</span></label>
                          <input class="form-control" type="text" name="" id="documenttDateFamily">
                        </div>
                        <div class="mb-2">
                          <label class="form-label">{{ lang('Upload Evidance') }} <span class="text-danger">*</span></label>
                          <input class="form-control" type="file" name="" id="documenttFileFamily">
                        </div>
                      </div>
                    </div> --}}
                    <div class="mt-3 text-end">
                        <button class="btn" id="btn-family" type="submit"></button>
                        <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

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
<div class="modal fade" id="familyCardModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content bg-body">
          <div class="modal-body">
              <div class="mb-2">
                  <h5>{{ lang('Upload Family Card') }}</h5>
              </div>
              <form id="formFamilyCard">
                @csrf
                @method('post')
                <div class="mb-2">
                  <label class="form-label">{{ lang('Document Date') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="date" name="" id="dateFamilyCard">
                </div>
                <div class="mb-2">
                  <label class="form-label">{{ lang('Upload Evidance') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="file" name="" id="fileFamilyCard">
                </div>
                <div class="mt-3 text-end">
                  <button class="btn btn-primary" type="submit">{{ lang('Submit') }}</button>
                  <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
                </div>
              </form>
          </div>
      </div>
  </div>
</div>
