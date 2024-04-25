<div class="modal fade" id="addPositionModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5>{{ lang('Add Position') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="add-form-position" method="post">
        @csrf
        <div class="modal-body text-center">
          <h1>MAU LO APA SI EMA</h1>
        </div>
        <div class="modal-footer">
          <button class="btn btn-sm btn-primary" type="submit">{{ lang('Submit') }}</button>
          <button class="btn btn-sm btn-label-secondary" type="button" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
        </div>
      </form>
      {{-- <div class="modal-body">
        <form id="add-form-position" method="post">
          @csrf
          <input type="hidden" name="orgverid" id="orgVerid" value="{{ request('id') }}">
          <div class="card shadow-none">
            <div class="card-body">
              <div class="mb-2">
                <label class="form-label">{{ lang('Structure Category') }} <span class="text-danger">*</span></label>
                <select class="form-select" name="categoryid" id="structureCategory">
                </select>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Structure Name') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="text" name="name" id="structureName" placeholder="{{ lang('Structure Name') }}" oninput="this.value = this.value.toUpperCase()">
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Structure Description') }} <span class="text-danger">*</span></label>
                <textarea class="form-control" name="desc" id="structureDesc" placeholder="{{ lang('Structure Description') }}" oninput="this.value = this.value.toUpperCase()"></textarea>
              </div>
              <div class="row">
                <div class="col-sm-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Has Parent Structure') }} <span class="text-danger">*</span></label>
                    <select class="form-select" id="hasParentStructure">
                      <option value="">{{ lang('Select') }}</option>
                      <option value="0">{{ lang('No') }}</option>
                      <option value="1">{{ lang('Yes') }}</option>
                    </select>
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Has Previous Structure') }} <span class="text-danger">*</span></label>
                    <select class="form-select" id="hasPreviousStructure">
                      <option value="">{{ lang('Select') }}</option>
                      <option value="0">{{ lang('No') }}</option>
                      <option value="1">{{ lang('Yes') }}</option>
                    </select>
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Tier') }} <span class="text-danger">*</span></label>
                    <input class="form-control" name="tier" type="text" id="tierWorklocation" readonly>
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Levels Lowered') }} <span class="text-danger">*</span></label>
                    <input class="form-control" type="number" id="levelLowered" name="leveloffset" placeholder="{{ lang('Levels Lowered') }}">
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Parent Structure') }} <span class="text-danger">*</span></label>
                    <select class="form-select" name="parentid" id="parentStructure" disabled>
                    </select>
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Previous Structure') }} <span class="text-danger">*</span></label>
                    <select class="form-select" name="" id="previousStructure" disabled>
                    </select>
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Display Order') }} <span class="text-danger">*</span></label>
                    <input class="form-control" id="displayOrder" type="number" name="subtier" placeholder="{{ lang('Display Order') }}">
                    </select>
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
                    <input class="form-control" id="startDate" name="startdate" type="date">
                  </div>
                </div>
                <div class="mb-2">
                  <label class="form-label">{{ lang('Active Status') }} <span class="text-danger">*</span></label>
                  <select class="form-select" name="activestatus" id="activeStatus">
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
                  <small>If the previous decree already exists, then you don't need to upload a new decree, click <button class="text-primary border-0 px-0" style="background-color: transparent;" onclick="clickHere()" type="button">here</button> to choose a decree</small>
                </div>
                <div id="decree" style="display: none;">
                  <div class="row">
                    <div class="col-sm-6">
                      <div class="mb-2">
                        <label class="form-label">{{ lang('Decision Letter Number') }} <span class="text-danger">*</span></label>
                        <input class="form-control" type="text" name="letternumber" id="letterNumber" placeholder="{{ lang('Letter Number') }}" oninput="this.value = this.value.toUpperCase()">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="mb-2">
                        <label class="form-label">{{ lang('Decision Letter Title') }} <span class="text-danger">*</span></label>
                        <input class="form-control" type="text" name="name" id="letterTitle" placeholder="{{ lang('Letter Name') }}" oninput="this.value = this.value.toUpperCase()">
                      </div>
                    </div>
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Decision Letter Description') }} <span class="text-danger">*</span></label>
                    <textarea class="form-control" name="desc" id="letterDescription" placeholder="{{ lang('Letter Description') }}" oninput="this.value = this.value.toUpperCase()"></textarea>
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Decision Decision Letter') }} <span class="text-danger">*</span></label>
                    <input class="form-control" type="file" name="url" id="decisionLetter">
                  </div>
                </div>
              </div>
            <div class="text-end">
              <button class="btn btn-sm btn-primary" type="submit">{{ lang('Submit') }}</button>
              <button class="btn btn-sm btn-label-secondary" type="button" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
            </div>
        </form>
      </div> --}}
    </div>
  </div>
</div>
