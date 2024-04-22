<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
        <h5>
            {{ lang('Structure List') }}
        </h5>
    </div>
    <div>
      <form>
        <div>
          <button
              type="button" class="btn btn-sm btn-primary add-structure"
              data-bs-toggle="modal"
              data-bs-target="#modalStructure">
              <i class="fas fa-plus"></i> {{ lang('Add Structure') }}
          </button>
        </div>
      </form>
    </div>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover table-striped" id="table-struktur">
        <thead class="table-dark">
          <tr>
            <th>{{ lang('No') }}</th>
            <th>{{ lang('Structure Name') }}</th>
            <th>{{ lang('Structure Parent') }}</th>
            <th>{{ lang('SK Number') }}</th>
            <th>{{ lang('Active Status') }}</th>
            <th>{{ lang('Action') }}</th>
          </tr>
        </thead>
        {{-- <tbody>
          @forelse ($response as $item)
          <tr>
            <td>{{ no($response, $loop) }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->parentname ?? '-' }}</td>
            <td>{{ $item->docletternumber }}</td>
            <td class="text-center">{!! $item->activestatus == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
            <td>
              <label class="switch">
                <input type="checkbox" class="switch-input" data-id="{{ $item->worklocationid }}" {{ $item->activestatus == 1 ? 'checked' : '' }}>
                <span class="switch-toggle-slider">
                </span>
                <span class="switch-label">&nbsp;</span>
              </label>
              <a href="{{ route('data-pegawai.edit', $item->worklocationid) }}" data-bs-toggle="tooltip" title="Edit">
                <i class="text-warning fas fa-pen"></i>
              </a>
            </td>
          </tr>
          @empty

          @endforelse
        </tbody> --}}
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="modalStructure" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
      <div class="modal-content bg-body">
          <div class="modal-header">
            <h5 id="title-structure"></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <form id="form-structure" method="post">
                  @csrf
                  <input type="hidden" name="orgverid" id="orgVerid" value="{{ request('id') }}">
                  <input type="hidden" name="activestatus" id="activeStatus" value="1">
                  <div class="card shadow-none">
                    <div class="card-body">
                      <div class="mb-3">
                        <label class="form-label">{{ lang('Structure Category') }} <span class="text-danger">*</span></label>
                        <select class="form-select" name="categoryid" id="structureCategory">
                        </select>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">{{ lang('Structure Name') }} <span class="text-danger">*</span></label>
                        <input class="form-control" type="text" name="name" id="structureName" placeholder="{{ lang('Structure Name') }}">
                      </div>
                      <div class="mb-3">
                        <label class="form-label">{{ lang('Structure Description') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="desc" id="structureDesc" placeholder="{{ lang('Structure Description') }}"></textarea>
                      </div>
                      <div class="row">
                        <div class="col-sm-6">
                          <div class="mb-3">
                            <label class="form-label">{{ lang('Has Parent Structure') }} <span class="text-danger">*</span></label>
                            <select class="form-select" id="hasParentStructure">
                              <option value="">{{ lang('Select') }}</option>
                              <option value="0">{{ lang('No') }}</option>
                              <option value="1">{{ lang('Yes') }}</option>
                            </select>
                          </div>
                          <div class="mb-3">
                            <label class="form-label">{{ lang('Has Previous Structure') }} <span class="text-danger">*</span></label>
                            <select class="form-select" id="hasPreviousStructure">
                              <option value="">{{ lang('Select') }}</option>
                              <option value="0">{{ lang('No') }}</option>
                              <option value="1">{{ lang('Yes') }}</option>
                            </select>
                          </div>
                          <div class="mb-3">
                            <label class="form-label">{{ lang('Tier') }} <span class="text-danger">*</span></label>
                            <input class="form-control" name="tier" type="text" id="tierWorklocation" readonly>
                          </div>
                          <div class="mb-3">
                            <label class="form-label">{{ lang('Levels Lowered') }} <span class="text-danger">*</span></label>
                            <input class="form-control" type="number" id="levelLowered">
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="mb-3">
                            <label class="form-label">{{ lang('Parent Structure') }} <span class="text-danger">*</span></label>
                            <select class="form-select" name="parentid" id="parentStructure" disabled>
                            </select>
                          </div>
                          <div class="mb-3">
                            <label class="form-label">{{ lang('Previous Structure') }} <span class="text-danger">*</span></label>
                            <select class="form-select" name="" id="previousStructure" disabled>
                            </select>
                          </div>
                          <div class="mb-3">
                            <label class="form-label">{{ lang('Display Order') }} <span class="text-danger">*</span></label>
                            <input class="form-control" id="displayOrder" type="number">
                            </select>
                          </div>
                          <div class="mb-3">
                            <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
                            <input class="form-control" id="startDate" name="startdate" type="date">
                          </div>
                        </div>
                        <div class="mb-3">
                          <label class="form-label">{{ lang('Decree') }} <span class="text-danger">*</span></label>
                          <select class="form-select" name="" id="decreeDocument">
                          </select>
                        </div>
                        <div class="p-2 mb-3" style="color: #85612d; background-color: #fff1dd; border-color: #ffecd0;">
                          <small>If the previous decree already exists, then you don't need to upload a new decree, click <button class="text-primary border-0 px-0" style="background-color: transparent;" onclick="clickHere()" type="button">here</button> to choose a decree</small>
                        </div>
                        <div id="decree" style="display: none;">
                          <div class="row">
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label">{{ lang('Decision Letter Number') }} <span class="text-danger">*</span></label>
                                <input class="form-control" type="number" name="letternumber" id="letterNumber">
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label">{{ lang('Decision Letter Title') }} <span class="text-danger">*</span></label>
                                <input class="form-control" type="text" name="name" id="letterTitle">
                              </div>
                            </div>
                          </div>
                          <div class="mb-3">
                            <label class="form-label">{{ lang('Decision Letter Description') }} <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="description" id="letterDescription"></textarea>
                          </div>
                          <div class="mb-3">
                            <label class="form-label">{{ lang('Decision Decision Letter') }} <span class="text-danger">*</span></label>
                            <input class="form-control" type="file" name="url" id="decisionLetter">
                          </div>
                        </div>
                      </div>
                  <div class="text-end">
                      <button class="btn" id="btn-structure" type="submit"></button>
                      <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
                  </div>
              </form>
          </div>
      </div>
  </div>
</div>
