<form id="form-sotk" action="{{ api_url('/578aeca6b8baf066974d9ffcaf2bf448') }}" method="post">
  @csrf
  <div class="mb-3">
    <label class="form-label">{{ lang('Name') }} <span class="text-danger">*</span></label>
    <input class="form-control" type="text" placeholder="{{ lang('name Structure') }}" name="orgvername" oninput="this.value = this.value.toUpperCase()">
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Previous SOTK') }} <span class="text-danger">*</span></label>
    <select class="form-select" name="orgverprevid" id="previousId"></select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Description') }}</label>
    <textarea class="form-control" name="orgverdesc" placeholder="{{ lang('Description') }}" oninput="this.value = this.value.toUpperCase()"></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Active Status') }}</label>
    <select class="form-select" name="activestatus">
      <option value="0">{{ lang('No') }}</option>
      <option value="1">{{ lang('Yes') }}</option>
    </select>
  </div>
  <div class="text-center">
    <a class="btn btn-sm btn-outline-secondary" href="{{ route('organizational-structure.data-sotk.index') }}">{{ lang('Back') }}</a>
    <button class="btn btn-sm btn-success" type="submit">{{ lang('Submit') }}</button>
    <button class="btn btn-sm btn-primary btn-next" data-id="2" type="button">{{ lang('Next') }}</button>
  </div>
</form>
