<div class="d-flex justify-content-between align-items-baseline mb-3">
  <div class="w-25">
    <select class="form-select" name="" id="WorkLocation"></select>
  </div>
  <div>
    <form>
      <input class="form-control" id="search-classification" type="text" value="{{ request('q') }}" placeholder="{{ lang('Search') }}">
    </form>
  </div>
</div>
<div class="table-responsive">
  <table class="table table-hover table-striped">
    <thead class="table-dark">
      <tr>
        <th>{{ lang('No') }}</th>
        <th>{{ lang('NRP') }}</th>
        <th>{{ lang('Identity Card or Passport') }}</th>
        <th>{{ lang('Employee Name') }}</th>
        <th>{{ lang('Employee Status') }}</th>
        <th>{{ lang('Employee Classification Details') }}</th>
        <th>{{ lang('Update Date') }}</th>
        <th>{{ lang('Action') }}</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($status_histories as $history)
      <tr>
        <td>{{ no($status_histories,$loop) }}</td>
        <td>{{ $history->employeeidentifynumber ?? '-' }}</td>
        <td>{{ $history->employeeidentitynumber ?? '-' }}</td>
        <td>{{ $history->fullname ?? '-' }}</td>
        <td>{{ $history->employmentcategoryname ?? '-' }}</td>
        <td>{{ $history->employmentstatusname ?? '-' }}</td>
        <td>{{ date('d M Y', strtotime($history->createdat)) }}</td>
        <td>
          <button class="btn">
            <i class="text-info fa-solid fa-circle-info"></i>
          </button>
        </td>
      </tr>
      @empty
      <tr>
        <td class="text-center" colspan="8">{{ lang('No Data Available') }}</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>

{{-- modal bank document --}}
<div class="modal fade" id="approveBankModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header mb-3">
          <h5 id="title-bank"></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body-bank">
        </div>
      </div>
  </div>
</div>
