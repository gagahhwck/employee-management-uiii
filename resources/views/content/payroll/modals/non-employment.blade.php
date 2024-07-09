<div class="modal fade" id="nonEmployment" data-bs-backdrop="static">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="mb-0 pe-2">{{ lang('Add Employee') }}</h5>
        <span data-bs-toggle="tooltip" title="Ini untuk pegawai yang tidak terdaftar secara permanent diaplikasi kepegawaian(EMA)"><i class="fa-solid fa-circle-info"></i></span>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="form-employment">
          @csrf
          <input class="id-periode" type="hidden" name="penggajian_id">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="employmentNrp">{{ lang('NRP') }}</label>
                <input type="text" class="form-control" id="employmentNrp" name="nrp">
              </div>
              <div class="mb-3">
                <label for="employmentFullname">{{ lang('Full Name') }} <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="employmentFullname" name="nama" oninput="this.value = this.value.toUpperCase()">
                <div class="invalid-feedback"></div>
              </div>
              <div class="mb-3">
                <label for="employmentEmail">{{ lang('Email') }} <span class="text-danger">*</span></label>
                <input type="email" class="form-control" id="employmentEmail" name="user_id">
                <div class="invalid-feedback"></div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="employmentRank">{{ lang('Rank') }} <span class="text-danger">*</span></label>
                <select class="form-select" name="golongan" id="employmentRank"></select>
                <div class="invalid-feedback"></div>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="employmentPositionCategory"></select>
              </div>
              <div class="mb-3">
                <label class="form-label" for="employmentPosition">{{ lang('Position') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="employmentPosition" name="jabatan"></select>
                <div class="invalid-feedback"></div>
              </div>
              <div class="mb-3">
                <label for="employmentBankName">{{ lang('Bank Name') }} <span class="text-danger">*</span></label>
                <select class="form-select" name="bank" id="employmentBankName"></select>
                <div class="invalid-feedback"></div>
              </div>
              <div class="mb-3">
                <label for="employmentAccountNumber">{{ lang('Account Number') }} <span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="no_rekening">
                <div class="invalid-feedback"></div>
              </div>
            </div>
          </div>
          <div class="text-center">
            <button type="submit" class="btn btn-sm btn-primary">{{ lang('Add') }}</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
