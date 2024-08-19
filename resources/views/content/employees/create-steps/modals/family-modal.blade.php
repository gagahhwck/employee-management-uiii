<div class="modal fade" id="familyModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 id="title-family"></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="form-family-data">
          @csrf
          <div class="modal-body">
            <input type="hidden" name="id" id="idFamilyMember">
            <input type="hidden" name="employeeidentitynumber" id="employeeIdentityFamily">
            <input type="hidden" id="methodFamily">
            <input type="hidden" id="endpointFamily">
            <div class="mb-2">
                <label class="form-label">{{ lang('Family Status') }} <span class="text-danger">*</span></label>
                <select class="form-select" name="familyrelationshipid" id="familyStatus"></select>
            </div>
            <div class="mb-2">
                <label class="form-label">{{ lang('Identity Card or Passport') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="number" name="identitynumber" id="identityCardFamilyMember">
            </div>
            <div class="mb-2">
                <label class="form-label">{{ lang('Full Name') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="text" name="fullname" id="nameFamilyMember" oninput="this.value = this.value.toUpperCase()">
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Work') }} <span class="text-danger">*</span></label>
              <select class="form-control" id="workFamilyMember">
                <option value="0">Select</option>
                <option value="1">Tidak Bekerja</option>
                <option value="2">Bekerja</option>
              </select>
            </div>
            <div class="d-none" id="workDetail">
              <div class="mb-2">
                <label class="form-label">{{ lang('Field').' '.lang('of Work') }} <span class="text-danger">*</span></label>
                <select class="form-control" id="fieldOfWork">
                  <option value="">Select</option>
                  <option value="PNS">PNS</option>
                  <option value="NON PNS">NON PNS</option>
                </select>
              </div>
              {{-- <div class="mb-2 d-none" id="civilServant">
                <label class="form-label">{{ lang('Civil Servant Agency') }} <span class="text-danger">*</span></label>
                <select class="form-control" id="">
                  <option value="">Select</option>
                  <option value="">Kementrian</option>
                  <option value="">Pemerintah Daerah</option>
                  <option value="">Badan Usaha Milik Negara/Daerah (BUMN/BUMD)</option>
                  <option value="">Pendidikan</option>
                  <option value="">Keuangan</option>
                </select>
              </div>
              <div class="mb-2 d-none" id="nonCivilServant">
                <label class="form-label">{{ lang('Type').' '.lang('of Work') }} <span class="text-danger">*</span></label>
                <select class="form-control" id="">
                  <option value="">Select</option>
                  <option value="">Bidang Kedokteran</option>
                  <option value="">Bidang Apalah</option>
                </select>
              </div> --}}
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Birthplace') }}</label>
              <input class="form-control" type="text" name="birthplace" id="birthPlaceFamilyMember" oninput="this.value = this.value.toUpperCase()">
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Date of Birth') }}</label>
              <input class="form-control" type="date" name="birthdate" id="birthDateFamilyMember">
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Gender') }} <span class="text-danger">*</span></label>
              <select class="form-select" name="gender" id="genderFamilyMember"></select>
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Living Status') }}</label>
              <select class="form-select" name="livingstatus" id="livingStatusFamilyMember">
                <option value="">Select</option>
                <option value="1">{{ lang('ALIVE') }}</option>
                <option value="0">{{ lang('DEAD') }}</option>
              </select>
            </div>
            <div id="deathDate" class="mb-2 d-none">
              <label class="form-label">{{ lang('Death Date') }}</label>
              <input class="form-control" type="date" name="death_date" id="deathDateFamilyMember">
            </div>
            {{-- <div class="row">
              <div class="col-md-6">
                <span>{{ lang('Birth Certificate Document') }}</span>
                <hr class="m-0">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Document Number') }}</label>
                  <input class="form-control" type="number" name="birthcertificatenumber" id="documentNumFamilyMember">
                </div>
                <div class="mb-2">
                  <label class="form-label">{{ lang('Document Date') }}</label>
                  <input class="form-control" type="date" name="" id="documentDateFamilyMember">
                </div>
                <div class="mb-2">
                  <label class="form-label">{{ lang('Upload Evidance') }}</label>
                  <input class="form-control" type="file" name="url" id="documentFileFamilyMember">
                </div>
              </div>
              <div class="col-md-6">
                <span>{{ lang('ID Card Document') }}</span>
                <hr class="m-0">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Document Number') }}</label>
                  <input class="form-control" type="number" name="familycardnumber" id="documentCardNumFamilyMember">
                </div>
                <div class="mb-2">
                  <label class="form-label">{{ lang('Document Date') }}</label>
                  <input class="form-control" type="date" name="" id="documentCardDateFamilyMember">
                </div>
                <div class="mb-2">
                  <label class="form-label">{{ lang('Upload Evidance') }}</label>
                  <input class="form-control" type="file" name="url" id="documentCardFileFamilyMember">
                </div>
              </div>
            </div> --}}
          </div>
          <div class="modal-footer">
              <button class="btn" id="btn-family" type="submit"></button>
              <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
          </div>
        </form>
      </div>
  </div>
</div>
