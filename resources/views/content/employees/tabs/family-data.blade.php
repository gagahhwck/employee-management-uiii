<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-baseline">
      <div class="">
          <h5>
              {{ lang('Marital Status') }}
          </h5>
      </div>
      <div class="">
        <form>
          <div class="input-group">
              <input type="text" class="form-control" name="q" placeholder="Search"
                  value="{{ request()->q }}">
              <div class="input-group-append">
                <button class="btn btn-outline-secondary" type="submit">
                    <i class="fas fa-search"></i>
                </button>
              </div>
          </div>
        </form>
      </div>
  </div>
  <div class="card-datatable table-responsive">
    <div class="table-responsive">
      <table class="table">
          <thead class="table-dark">
              <tr>
                  <th>{{ lang('Married Status') }}</th>
                  <th>{{ lang('Date') }}</th>
                  <th>{{ lang('Document') }}</th>
                  <th>{{ lang('Approval Status') }}</th>
                  <th>{{ lang('Active Status') }}</th>
              </tr>
          </thead>
          <tbody class="table-border-bottom-0">
            @forelse ($personal->maritals as $marital)
            @php
                $fullUrl = $marital?->personal_document?->document?->url ?? '';
                if ($fullUrl) {
                  $baseUrl = parse_url($fullUrl, PHP_URL_SCHEME) . '://' . parse_url($fullUrl, PHP_URL_HOST);
                } else {
                  $baseUrl = '';
                }
            @endphp
            <tr>
              <td>{{ $marital->marriage_status?->status ?? '-' }}</td>
              <td>{{ date('d-m-Y', strtotime($marital->marital_status_time)) }}</td>
              <td>
                @if ($marital?->personal_document?->document)
                  @if ($baseUrl == 'https://ema-fileserver.uiii.ac.id')
                  <a href="{{ $marital->personal_document->document->url ?? '' }}"><i class="fa-solid fa-file"></i></a>
                  @else
                  <a href="{{ minio_url($marital->personal_document->document->url ?? '') }}"><i class="fa-solid fa-file"></i></a>
                  @endif
                @else
                -
                @endif
              </td>
              <td>{!! $marital->approval_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
              <td>{!! $marital->active_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
            </tr>
            @empty
            <tr>
              <td class="text-center" colspan="6">{{ lang('Data Not Found') }}</td>
            </tr>
            @endforelse
          </tbody>
      </table>
    </div>
  </div>
</div>
<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-baseline">
      <div class="">
          <h5>
              {{ lang('Family Members') }}
          </h5>
      </div>
      <div class="">
        <form>
          <div class="input-group">
              <input type="text" class="form-control" name="q" placeholder="Search"
                  value="{{ request()->q }}">
              <div class="input-group-append">
                <button class="btn btn-outline-secondary" type="submit">
                    <i class="fas fa-search"></i>
                </button>
              </div>
          </div>
        </form>
      </div>
  </div>
  <div class="card-datatable table-responsive">
    <div class="table-responsive">
      <table class="table">
          <thead class="table-dark">
              <tr>
                  <th>{{ lang('Family Status') }}</th>
                  <th>{{ lang('Fullname') }}</th>
                  <th>{{ lang('Gender') }}</th>
                  <th>{{ lang('Age') }}</th>
                  <th>{{ lang('Approval Status') }}</th>
                  <th>{{ lang('Active Status') }}</th>
              </tr>
          </thead>
          <tbody class="table-border-bottom-0">
            @forelse ($personal->families as $family)
            <tr>
              <td>{{ $family->family_relationships?->relations ?? '-' }}</td>
              <td>{{ $family->fullname }}</td>
              <td>{{ $family->family_gender?->gender ?? '-' }}</td>
              <td>{{ $family->age }}</td>
              <td>{!! $family->approval_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
              <td>{!! $family->active_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
            </tr>
            @empty
            <tr>
              <td class="text-center" colspan="7">{{ lang('Data Not Found') }}</td>
            </tr>
            @endforelse
          </tbody>
      </table>
    </div>
  </div>
</div>
