  <div class="d-flex justify-content-between align-items-baseline">
    <div>
      <h5>
          {{ lang('Education') }}
      </h5>
    </div>
    <div>
      <form>
          <div class="input-group">
            <button
                type="button" class="btn btn-sm btn-primary add-education" data-bs-toggle="modal" data-id="{{ $data->employee_identity_number }}" data-fullname-edu="{{ strtoupper($data->fullname) }}" data-action="{{ api_url('/81b365d7cbd61e2520cbfb734380825e') }}" data-bs-target="#educationModal">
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
                <th>{{ lang('Institution') }}</th>
                <th>{{ lang('Study Program') }}</th>
                <th>{{ lang('GPA') }}</th>
                <th>{{ lang('Start Date') }}</th>
                <th>{{ lang('End Date') }}</th>
                <th>{{ lang('Duration') . ' ('. lang('Years') . ')' }}</th>
                <th>{{ lang('Approval Status') }}</th>
                <th>{{ lang('Action') }}</th>
            </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @forelse ($educations as $item)
          <tr>
            <td>{{ $item->school_name }}</td>
            <td>{{ $item->program_name }}</td>
            <td>{{ $item->final_score }}</td>
            <td>{{ date('d-F-Y', strtotime($item->start_date)) }}</td>
            <td>{{ date('d-F-Y', strtotime($item->end_date)) }}</td>
            <td>{{ $item->durasi }}</td>
            <td class="text-center">
              {!! $item->active_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}
            </td>
            <td>
              {{-- <button
                type="button" class="btn edit-education"
                data-id="{{ $item->employee_address_id }}"
                data-employee="{{ $item->employee_identity_number }}"
                data-address_type_id="{{ $item->address_type_id }}"
                data-address_type="{{ $item->address_type_name }}"
                data-address="{{ $item->address }}"
                data-city_id="{{ $item->city_region_id }}"
                data-city="{{ $item->city_region_name }}"
                data-postal_code="{{ $item->postal_code }}"
                data-action="{{ api_url('/8fc9070f7524bd116db7d089a3e605dc') }}"
                data-bs-toggle="modal" data-bs-target="#educationModal">
                <i class="text-warning fas fa-pen"></i>
              </button> --}}
            </td>
          </tr>
          @empty
          <tr>
            <td class="text-center" colspan="8">{{ lang('No Data Available') }}</td>
          </tr>
          @endforelse
        </tbody>
    </table>
  </div>

<div class="modal fade" id="educationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content bg-body">
            <div class="modal-body">
                <div class="mb-2">
                    <h5 id="title-edu"></h5>
                </div>
                <form id="form-edu">
                    @csrf
                    @method('post')
                    <input type="text" name="id" id="id">
                    <input type="text" name="employeeidentitynumber" id="employeeIdentityEdu">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="mb-2">
                            <label class="form-label">{{ lang('Education Category') }} <span class="text-danger">*</span></label>
                            <select class="form-select" name="educationcategoryid" id="eduCategory"></select>
                        </div>
                        <div class="sd-smp d-none">
                          <div class="mb-2">
                            <label class="form-label">{{ lang('Istitution') }} <span class="text-danger">*</span></label>
                            <input class="form-control" type="text" name="" id="">
                          </div>
                        </div>
                        <div class="sma d-none">
                          <div class="mb-2">
                            <label class="form-label">{{ lang('Country') }} <span class="text-danger">*</span></label>
                            <select class="form-select" id="country"></select>
                          </div>
                          <div class="mb-2">
                            <label class="form-label">{{ lang('Province') }} <span class="text-danger">*</span></label>
                            <select class="form-select" id="province"></select>
                          </div>
                          <div class="mb-2">
                            <label class="form-label">{{ lang('City') }} <span class="text-danger">*</span></label>
                            <select class="form-select" name="cityregionid" id="city"></select>
                          </div>
                        </div>
                        <div class="sarjana d-none">
                          <div class="mb-2">
                            <label class="form-label">{{ lang('Istitution') }} <span class="text-danger">*</span></label>
                            <a href="#" type="button">({{ lang('Other Istitution') }})</a>
                            <input class="form-control d-none other-istitution" type="text">
                            <select class="form-select" name="" id=""></select>
                          </div>
                          <div class="mb-2">
                            <label class="form-label">{{ lang('Study Program') }} <span class="text-danger">*</span></label>
                            <a href="#" type="button">({{ lang('Other Study Program') }})</a>
                            <input class="form-control d-none other-study-program" type="text">
                            <select class="form-select" name="" id=""></select>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="mb-2">
                          <label class="form-label">{{ lang('GPA') }} <span class="text-danger">*</span></label>
                          <input class="form-control" type="text">
                        </div>
                        <div class="mb-2">
                          <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
                          <input class="form-control" type="date" name="" id="">
                        </div>
                        <div class="mb-2">
                          <label class="form-label">{{ lang('End Date') }} <span class="text-danger">*</span></label>
                          <input class="form-control" type="date" name="" id="">
                        </div>
                      </div>
                    </div>
                    <div class="row sarjana d-none">
                      <div class="mb-2">
                        <label class="form-label">{{ lang('Academic Degree') }} <span class="text-danger">*</span></label>
                        <div class="input-group">
                          <input class="form-control" type="text">
                          <input class="form-control text-center" type="text" id="fullnameEdu" disabled>
                          <input class="form-control" type="text" id="">
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <span>{{ lang('Diploma Document') }}</span>
                        <hr class="m-0">
                        <div class="mb-2">
                          <label class="form-label">{{ lang('Document Number') }} <span class="text-danger">*</span></label>
                          <input class="form-control" type="text" name="" id="">
                        </div>
                        <div class="mb-2">
                          <label class="form-label">{{ lang('Document Date') }} <span class="text-danger">*</span></label>
                          <input class="form-control" type="date" name="" id="">
                        </div>
                        <div class="mb-2">
                          <label class="form-label">{{ lang('Upload Evidance') }} <span class="text-danger">*</span></label>
                          <input class="form-control" type="file" name="" id="">
                        </div>
                      </div>
                      <div class="col-md-6">
                        <span>{{ lang('Transcript Document') }}</span>
                        <hr class="m-0">
                        <div class="mb-2">
                          <label class="form-label">{{ lang('Document Number') }} <span class="text-danger">*</span></label>
                          <input class="form-control" type="text" name="" id="">
                        </div>
                        <div class="mb-2">
                          <label class="form-label">{{ lang('Document Date') }} <span class="text-danger">*</span></label>
                          <input class="form-control" type="date" name="" id="">
                        </div>
                        <div class="mb-2">
                          <label class="form-label">{{ lang('Upload Evidance') }} <span class="text-danger">*</span></label>
                          <input class="form-control" type="file" name="" id="">
                        </div>
                      </div>
                    </div>
                    <div class="text-end">
                        <button class="btn" id="button-edu" type="submit"></button>
                        <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
