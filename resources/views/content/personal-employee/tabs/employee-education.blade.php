  {{-- EDUCATION --}}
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
                type="button" class="btn btn-sm btn-primary add-education"
                data-bs-toggle="modal"
                data-id="{{ $data->employee_identity_number }}"
                data-fullname-edu="{{ strtoupper($data->name) }}"
                data-front-title="{{ $data->fronttitle }}"
                data-back-title="{{ $data->backtitle }}"
                {{-- data-action="{{ api_url('ema', '/30e33c31b666c068ec302d7e7d895833') }}" --}}
                data-action="{{ route('employee-education.store') }}"
                data-bs-target="#educationModal">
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
                <th>{{ lang('Final Score') }}</th>
                <th>{{ lang('Start Date') }}</th>
                <th>{{ lang('End Date') }}</th>
                <th>{{ lang('Duration') . ' ('. lang('Years') . ')' }}</th>
                <th class="text-center">{{ lang('Approval Status') }}</th>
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
              <button
                type="button" class="btn edit-education"
                data-url_education="{{ api_url('ema', '/2e029f22248e8141d6cdb669198d51be/'.$item->employee_identity_number) }}"
                data-url_education_doc="{{ api_url('ema', '/4d445686022c1896439b81fd6fb2a6c5/'.$item->employee_identity_number) }}"
                data-action="{{ api_url('ema', '/8fc9070f7524bd116db7d089a3e605dc') }}"
                data-bs-toggle="modal" data-bs-target="#educationModal">
                <i class="text-warning fas fa-pen"></i>
              </button>
            </td>
          </tr>
          @empty
          <tr>
            <td class="text-center" colspan="8">{{ lang('No Data Available') }}</td>
          </tr>
          @endforelse
        </tbody>
    </table>
    <div class="text-center">
      <button class="btn btn-sm btn-primary btn-prev" data-id="2" type="button">{{ lang('Back') }}</button>
      <button class="btn btn-sm btn-primary btn-next" data-id="4" type="button">{{ lang('Next') }}</button>
    </div>
  </div>

{{-- EDUCATION MODAL --}}
<div class="modal fade" id="educationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-body">
            <div class="modal-body">
                <div class="mb-2">
                    <h5 id="title-edu"></h5>
                </div>
                <form id="form-edu">
                    @csrf
                    @method('post')
                    <input type="hidden" name="id" id="id">
                    <input type="hidden" name="employeeidentitynumber" id="employeeIdentityEdu">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="mb-2">
                            <label class="form-label">{{ lang('Education Category') }} <span class="text-danger">*</span></label>
                            <select class="form-select" name="educationcategoryid" id="eduCategory"></select>
                        </div>
                        <div id="sd-smp" class="d-none">
                          <div class="mb-2">
                            <label class="form-label">{{ lang('School Name') }} <span class="text-danger">*</span></label>
                            <input class="form-control" type="text" name="schoolname" id="eduInstitution">
                          </div>
                        </div>
                        <div id="sma" class="d-none">
                          <div class="mb-2">
                            <label class="form-label">{{ lang('Country') }}</label>
                            <select class="form-select" id="countryEdu"></select>
                          </div>
                          <div class="mb-2">
                            <label class="form-label">{{ lang('Province') }}</label>
                            <select class="form-select" id="provinceEdu"></select>
                          </div>
                          <div class="mb-2">
                            <label class="form-label">{{ lang('City') }}</label>
                            <select class="form-select" id="cityEdu"></select>
                          </div>
                          <div class="mb-2">
                            <label class="form-label">{{ lang('School Name') }} <span class="text-danger">*</span></label>
                            <button class="btn btn-link btn-other px-0" type="button">({{ lang('Other School') }})</button>
                            <input class="form-control d-none other-input" name="schoolname" id="highSchool" type="text" placeholder="{{ lang('Other School') }}">
                            <select class="form-select other-select" name="schoolid" id="HighSchoolEdu"></select>
                          </div>
                        </div>
                        <div class="sarjana d-none">
                          <div class="mb-2">
                            <label class="form-label">{{ lang('Istitution') }} <span class="text-danger">*</span></label>
                            <button class="btn btn-link btn-other px-0" type="button">({{ lang('Other Institution') }})</button>
                            <input class="form-control d-none other-input" name="schoolname" id="diplomaSchool" type="text" placeholder="{{ lang('Other Institution') }}">
                            <select class="form-select other-select" name="school_id" id="institutionList"></select>
                          </div>
                          <div class="mb-2">
                            <label class="form-label">{{ lang('Study Program') }} <span class="text-danger">*</span></label>
                            <button class="btn btn-link btn-other-study px-0" type="button">({{ lang('Other Study Program') }})</button>
                            <input class="form-control d-none other-input-study" name="program_name" id="programName" type="text" placeholder="{{ lang('Other Study Program') }}">
                            <select class="form-select other-select-study" name="educationprogramid" id="eduProgramList"></select>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="mb-2">
                          <label class="form-label">{{ lang('Final Score') }} <span class="text-danger">*</span></label>
                          <input class="form-control" type="text" name="finalscore" id="finalScore">
                        </div>
                        <div class="mb-2">
                          <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
                          <input class="form-control" type="date" name="startdate" id="startDate">
                        </div>
                        <div class="mb-2">
                          <label class="form-label">{{ lang('End Date') }} <span class="text-danger">*</span></label>
                          <input class="form-control" type="date" name="enddate" id="endDate">
                        </div>
                      </div>
                    </div>
                    <div class="sarjana row d-none">
                      <div class="mb-2">
                        <label class="form-label">{{ lang('Academic Degree') }} <span class="text-danger">*</span></label>
                        <div class="input-group">
                          <input class="form-control" type="text" id="frontTitle" placeholder="{{ lang('Front Title') }}">
                          <input class="form-control text-center" type="text" id="fullnameEdu" disabled>
                          <input class="form-control" type="text" id="backTitle" placeholder="{{ lang('Back Title') }}">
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
