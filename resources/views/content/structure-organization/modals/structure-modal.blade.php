<div class="modal fade" id="modalStructure" data-bs-backdrop="static">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-structure"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-structure" method="post">
        @csrf
      <div class="modal-body">
          <input type="hidden" name="orgverid" id="orgVerId" value="{{ request('id') }}">
          <input type="hidden" id="endpointStucture">
          <input type="hidden" id="methodStructure">
          <input type="hidden" id="endpointDocStructure">
          <input type="hidden" id="methodDocStructure">
          <input type="hidden" name="worklocationid" id="workLocationId">
          <div class="mb-2">
            <label class="form-label">{{ lang('Structure Category') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="categoryid" id="structureCategoryId">
            </select>
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Structure Name') }} <span class="text-danger">*</span></label>
            <input class="form-control" type="text" name="name" id="structureName" placeholder="{{ lang('Structure Name') }}" oninput="this.value = this.value.toUpperCase()">
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Structure Description') }}</label>
            <textarea class="form-control" name="desc" id="structureDescription" placeholder="{{ lang('Structure Description') }}" oninput="this.value = this.value.toUpperCase()"></textarea>
          </div>
          <div class="row">
            <div class="col-sm-6">
              {{-- <div class="mb-2">
                <label class="form-label">{{ lang('Has Parent Structure') }}</label>
                <select class="form-select" id="hasParentStructure">
                  <option value="">{{ lang('Select') }}</option>
                  <option value="0">{{ lang('No') }}</option>
                  <option value="1">{{ lang('Yes') }}</option>
                </select>
              </div> --}}
              {{-- <div class="mb-2">
                <label class="form-label">{{ lang('Has Previous Structure') }}</label>
                <select class="form-select" id="hasPreviousStructure">
                  <option value="">{{ lang('Select') }}</option>
                  <option value="0">{{ lang('No') }}</option>
                  <option value="1">{{ lang('Yes') }}</option>
                </select>
              </div> --}}
              <div class="mb-2">
                <label class="form-label">{{ lang('Tier') }} <span class="text-danger">*</span></label>
                <input class="form-control" id="tierWorklocation" name="tier" type="text" readonly>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Levels Lowered') }}</label>
                <input class="form-control" type="number" id="levelLowered" name="leveloffset" placeholder="{{ lang('Levels Lowered') }}">
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Display Order') }}</label>
                <input class="form-control" id="displayOrder" type="number" name="subtier" placeholder="{{ lang('Display Order') }}">
                </select>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Parent Structure') }}</label>
                <select class="form-select" name="parentid" id="parentStructure">
                </select>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Previous Structure') }}</label>
                <select class="form-select" name="worklocationprevid" id="previousStructure">
                </select>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
                <input class="form-control" id="startDateStructure" name="startdate" type="date">
              </div>
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Active Status') }} <span class="text-danger">*</span></label>
              <select class="form-select" name="activestatus" id="activeStatusStructure">
                <option value="">{{ lang('Select') }}</option>
                <option value="0">{{ lang('No') }}</option>
                <option value="1">{{ lang('Yes') }}</option>
              </select>
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Decree') }} <span class="text-danger">*</span></label>
              <select class="form-select" name="docid" id="decreeDocument">
              </select>
            </div>
            <div class="p-2 mb-2" style="color: #85612d; background-color: #fff1dd; border-color: #ffecd0;">
              <small>If the previous decree already exists, then you don't need to upload a new decree, click <button class="text-primary border-0 px-0 click-here" style="background-color: transparent;" onclick="clickHere()" type="button">here</button> to choose a decree</small>
            </div>
            <div id="decree" style="display: none;">
              <div class="row">
                <div class="col-sm-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Decision Letter Number') }} <span class="text-danger">*</span></label>
                    <input class="form-control" type="text" name="letternumber" id="letterNumberStructure" placeholder="{{ lang('Letter Number') }}" oninput="this.value = this.value.toUpperCase()">
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Decision Letter Title') }} <span class="text-danger">*</span></label>
                    <input class="form-control" type="text" name="name" id="letterTitleStructure" placeholder="{{ lang('Letter Name') }}" oninput="this.value = this.value.toUpperCase()">
                  </div>
                </div>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Decision Letter Description') }} <span class="text-danger">*</span></label>
                <textarea class="form-control" name="desc" id="letterDescriptionStructure" placeholder="{{ lang('Letter Description') }}" oninput="this.value = this.value.toUpperCase()"></textarea>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Decision Decision Letter') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="file" name="url" id="decisionLetterStructure">
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-sm" id="btn-submit-structure" type="submit"></button>
          <button class="btn btn-sm btn-label-secondary" type="button" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>
