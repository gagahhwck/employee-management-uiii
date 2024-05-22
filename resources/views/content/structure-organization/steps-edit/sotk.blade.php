<form id="form-sotk" action="{{ api_url('/fffef812d73570c3f46a134e132d2342') }}" method="post">
  @csrf
  @method('PUT')
  <input type="hidden" name="orgverid" value="{{ $sotk->orgverid }}">
  <div class="mb-3">
    <label class="form-label">{{ lang('Name') }} <span class="text-danger">*</span></label>
    <input class="form-control" type="text" placeholder="{{ lang('name Structure') }}" name="orgvername" oninput="this.value = this.value.toUpperCase()" value="{{ $sotk->orgvername }}">
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Previous SOTK') }} <span class="text-danger">*</span></label>
    <select class="form-select" name="orgverprevid" id="OrgPrevId">
      @if ($sotk->orgverprevid)
          <option value="{{ $sotk->orgverprevid }}" selected>{{ $sotk->orgverprevname }}</option>
      @endif
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Description') }}</label>
    <textarea class="form-control" name="orgverdesc" placeholder="{{ lang('Description') }}" oninput="this.value = this.value.toUpperCase()">{!! $sotk->orgverdesc !!}</textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Active Status') }}</label>
    <select class="form-select" name="activestatus">
      <option value="0" {{ $sotk->activestatus == 0 ? 'selected' : '' }}>{{ lang('No') }}</option>
      <option value="1" {{ $sotk->activestatus == 1 ? 'selected' : '' }}>{{ lang('Yes') }}</option>
    </select>
  </div>
  <div class="text-center">
    <a class="btn btn-sm btn-outline-secondary" href="{{ route('organizational-structure.data-sotk.index') }}">{{ lang('Back') }}</a>
    <button class="btn btn-sm btn-primary" type="submit">{{ lang('Next') }}</button>
  </div>
</form>
