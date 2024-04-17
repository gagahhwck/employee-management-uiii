<div class="card">
  <div class="card-header-elements border-bottom">
    <h5>{{ lang('Delegation') }}</h5>
  </div>
  <form action="" method="post">
    @csrf
    <div class="card-body">
      <div class="mb-2">
        <label class="form-label">{{ lang('Delegation Type') }} <span class="text-danger">*</span></label>
        <select class="form-select" name="" id="delegationType"></select>
      </div>
      <div class="mb-2">
        <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
        <select class="form-select" name="" id="positionCategory"></select>
      </div>
      <div class="mb-2">
        <label class="form-label">{{ lang('Position') }} <span class="text-danger">*</span></label>
        <select class="form-select" name="" id="position"></select>
      </div>
      <div class="mb-2">
        <label class="form-label">{{ lang('Work Location') }} <span class="text-danger">*</span></label>
        <input class="form-control" type="text" id="workLocation" name="" readonly>
      </div>
      <div class="row">
        <div class="col-md-6">
          <div class="mb-2">
            <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
            <input class="form-control" type="date" name="">
          </div>
        </div>
        <div class="col-md-6">
          <div class="mb-2">
            <label class="form-label">{{ lang('End Date') }} <span class="text-danger">*</span></label>
            <input class="form-control" type="date" name="">
          </div>
        </div>
      </div>
      <div class="mb-2">
        <label class="form-label">{{ lang('Evidance') }}</label>
        <button class="btn btn-sucess" type="button"></button>
      </div>
    </div>
    <div class="text-center">
      <button class="btn btn-sm btn-success" type="submit"><i class="far fa-save"></i> {{ lang('Save') }}</button>
    </div>
  </form>
</div>
