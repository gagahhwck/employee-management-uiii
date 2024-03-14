  <div class="d-flex justify-content-between align-items-baseline">
    <div>
      <h5>
          {{ lang('Address') }}
      </h5>
    </div>
    <div>
      <form>
          <div class="input-group">
            <button
                type="button" class="btn btn-sm btn-primary" id="create" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="fas fa-plus"></i> {{ lang('Add Data') }}
            </button>
          </div>
      </form>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table">
        <thead class="table-dark">
            <tr>
                <th>{{ lang('Address Type') }}</th>
                <th>{{ lang('Postal Adress') }}</th>
                <th>{{ lang('City') }}</th>
                <th>{{ lang('Postal Code') }}</th>
                <th>{{ lang('Active Status') }}</th>
            </tr>
        </thead>
        <tbody class="table-border-bottom-0">

        </tbody>
    </table>
  </div>
  <hr>
  <div class="d-flex justify-content-between align-items-baseline">
    <div class="">
        <h5>
            {{ lang('Employee Contacts and Social Media') }}
        </h5>
    </div>
    <div class="">
      <form>
        <div class="input-group">
          <button
            type="button" class="btn btn-sm btn-primary" id="create" data-bs-toggle="modal" data-bs-target="#createModal">
            <i class="fas fa-plus"></i> {{ lang('Add Data') }}
          </button>
        </div>
      </form>
    </div>
  </div>
  <div class="card-datatable table-responsive">
    <div class="table-responsive">
      <table class="table">
        <thead class="table-dark">
            <tr>
                <th>{{ lang('Contact Type') }}</th>
                <th>{{ lang('Priority') }}</th>
                <th>{{ lang('Description') }}</th>
                <th>{{ lang('Active Status') }}</th>
            </tr>
        </thead>
        <tbody class="table-border-bottom-0">

        </tbody>
      </table>
    </div>
  </div>
