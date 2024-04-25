<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
        <h5>
            {{ lang('Structure List') }}
        </h5>
    </div>
    <div>
      <form>
        <div>
          <button
              type="button" class="btn btn-sm btn-primary add-structure"
              data-bs-toggle="modal"
              data-bs-target="#modalStructure">
              <i class="fas fa-plus"></i> {{ lang('Add Structure') }}
          </button>
        </div>
      </form>
    </div>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover table-striped" id="table-struktur">
        <thead class="table-dark">
          <tr>
            <th>{{ lang('No') }}</th>
            <th>{{ lang('Structure Name') }}</th>
            <th>{{ lang('Structure Parent') }}</th>
            <th>{{ lang('SK Number') }}</th>
            <th>{{ lang('Active Status') }}</th>
            <th>{{ lang('Action') }}</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($response as $item)
          <tr>
            <td>{{ no($response, $loop) }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->parentname ?? '-' }}</td>
            <td>{{ $item->docletternumber }}</td>
            <td class="text-center">{!! $item->activestatus == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
            <td>
              <button type="button" class="btn edit-structure"
                data-bs-toggle="modal"
                data-bs-target="#editStructure"
                data-id="{{ $item->worklocationid }}"
                data-orgverid="{{ request('id') }}"
                data-category_id="{{ $item->categoryid }}"
                >
                <i class="text-warning fas fa-pen"></i>
              </button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="text-center">
      <button class="btn btn-sm btn-primary btn-prev" data-id="1" type="button">{{ lang('Back') }}</button>
      <button class="btn btn-sm btn-primary btn-next" data-id="3" type="button">{{ lang('Next') }}</button>
    </div>
  </div>
</div>

@include('content.structure-organization.modals.edit-sotk-modal')
@include('content.structure-organization.modals.add-sotk-modal')
