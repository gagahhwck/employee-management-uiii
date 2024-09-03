@if ($data->delegatepositionid)
<form id="form-delegation">
  <input type="hidden" name="delegationhistoryid" id="delegationHistoryId">
  <div class="mb-3">
    <label class="form-label">{{ lang('Delegation Type') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="delegation-type"></select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
    <select class="form-select position-category"></select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Position') }} <span class="text-danger">*</span></label>
    <select class="form-select position"></select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Work Location') }}</label>
    <select class="form-select"></select>
  </div>
  <div class="row">
    <div class="col-md-6">
      <div class="row">
        <div class="col-md-6">
          <div class="mb-3">
            <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
            <select class="form-select"></select>
          </div>
        </div>
        <div class="col-md-6">
          <div class="mb-3">
            <label class="form-label">{{ lang('End Date') }}</label>
            <select class="form-select"></select>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-6">&nbsp;</div>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Evidance') }} <span class="text-danger">*</span></label>
    <input class="form-control" type="file" name="" id="">
  </div>
</form>
@else
<div class="bg-label-google-plus rounded-3 p-3">
  <p>{{ lang('This employee does not delegate data yet. Please add to the add individual data menu') }}</p>
  <a href="{{ route('organizational-structure.create-employee-position') }}">{{ lang('Click here to add') }}</a>
</div>
@endif
