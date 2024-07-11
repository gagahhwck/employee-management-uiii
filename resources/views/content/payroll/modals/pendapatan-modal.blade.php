<div class="modal fade" id="modal-pendapatan" data-bs-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-pendapatan"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-pendapatan" action="{{ api_url('/pendapatan') }}" method="POST">
        @csrf
        <div class="modal-body">
          <input type="hidden" id="id_pendapatan" name="id">
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Income Name') }} <span class="text-danger">*</span></label>
            <input class="form-control" name="nama" type="text" id="nama_pendapatan">
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Position') }}</label>
            <select class="form-select" name="position_id" id="position_id"></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Employment Rank') }}</label>
            <select class="form-select" name="employment_rank_id" id="employment_rank_id"></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Employment Status') }}</label>
            <select class="form-select" name="status_kepegawaian_id" id="status_kepegawaian_id"></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Educational Level') }}</label>
            <select class="form-select" name="jenjang_pendidikan_id" id="jenjang_pendidikan_id"></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Functional Rank') }}</label>
            <select class="form-select" name="jabatan_fungsional_id" id="jabatan_fungsional_id"></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Type Income') }}</label>
            <select class="form-select" name="tipe_pendapatan_id" id="tipe_pendapatan_id"></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Long Time Working') .' (Year)' }}</label>
            <input class="form-control" type="number" name="lama_kerja" id="lama_kerja" placeholder="{{ lang('Long Time Working') }}">
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Nominal') }}</label>
            <input class="form-control thousand" type="text" name="nominal" id="nominal" placeholder="{{ lang('Nominal') }}">
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Description') }}</label>
            <textarea class="form-control" name="keterangan" id="keterangan"></textarea>
            <span class="invalid-feedback"></span>
          </div>
        </div>
        <div class="modal-footer justify-content-center">
          <button class="btn btn-sm btn-pendapatan" type="submit"></button>
        </div>
      </form>
    </div>
  </div>
</div>
