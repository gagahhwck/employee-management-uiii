<div class="row">
  <div class="col-md-4">
    <div class="rounded p-3" style="background-color:#003B5C !important;">
      <div class="mb-3">
        <img src="{{ $personal->photo_url }}" alt="photo profile" style="max-width: 100%; height: auto;">
      </div>
      {{-- About Me --}}
      <div class="text-white">
        <h5 class="text-center border-bottom border-2 border-white text-white p-1" style="text-transform:uppercase">{{ lang('About Me') }}</h5>
        <div>
          <p style="text-align: justify;"></p>
        </div>
        <div>
          {!! $personal->gender->gender == 'MALE' ? '<i class="me-2 fa-solid fa-mars"></i>' : '<i class="me-2 fa-solid fa-venus"></i>' !!}
          <span>{{ $personal->gender->gender }}</span>
        </div>
        <div>
          <i class="me-2 fa-solid fa-location-dot"></i>
          <span>{{ $personal->birth_place.', '.date('d F Y', strtotime($personal->birth_date)) }}</span>
        </div>
        <div>
          <i class="me-2 fa-solid fa-cake-candles"></i>
          <span>{{ $personal->age.' '.lang('Year') }}</span>
        </div>
        <div class="mb-3">
          <i class="me-2 fa-solid fa-map-location-dot"></i>
          <span>{{ $personal->address->address.' '.$personal->address->city_region->detail_name.' '.$personal->address->postal_code }}</span>
        </div>
        <div class="mb-3">
          <p class="mb-0">{{ lang('Nationality') }} :</p>
          <div class="d-flex">
            <span class="badge bg-white text-dark">{{ $personal->mapping_nationality[0]->nationality->nationality }}</span>
          </div>
        </div>
        <div class="mb-3">
          <p class="mb-0">{{ lang('Ethnic') }} :</p>
          <div class="d-flex">
            @foreach ($ethnics as $ethnic)
            <span class="badge bg-white text-dark">{{ $ethnic->ethnic_name }}</span>
            @endforeach
          </div>
        </div>
      </div>
      {{-- Work --}}
      <div class="text-white">
        <h5 class="text-center border-bottom border-2 border-white text-white p-1" style="text-transform:uppercase">{{ lang('Work') }}</h5>
        <div class="mb-3">
          <p class="mb-0">NRP :</p>
          <span>{{ $personal->employment_status_history->employee_identify_number }}</span>
        </div>
        <div class="mb-3">
          <p>NITK :</p>
          <span>{{ $personal->employment_status_history->civil_servant_number ?? '-' }}</span>
        </div>
        <div class="mb-3">
          <p class="mb-0" style="text-transform:uppercase">{{ lang('Employment Status') }} :</p>
          <span>{{ $personal->employment_status_history?->employment_category?->detail_name ?? '-' }}</span>
        </div>
        <div class="mb-3">
          <p class="mb-0" style="text-transform:uppercase">{{ lang('Employment Classification Detail') }} :</p>
          <span>{{ $personal->employment_status_history?->employment_status?->detail_name ?? '-' }}</span>
        </div>
        <div class="mb-3">
          <p class="mb-0" style="text-transform:uppercase">{{ lang('Position') }} :</p>
          <span>{{ $personal->position_history->position->detail_name }}</span>
        </div>
        <div class="mb-3">
          <p class="mb-0" style="text-transform:uppercase">{{ lang('Functional Position') }} :</p>
          <span>{{ $personal->position_functional_history?->position?->detail_name ?? '-' }}</span>
        </div>
      </div>
      {{-- Contact --}}
      <div class="text-white">
        <h5 class="text-center border-bottom border-2 border-white text-white p-1" style="text-transform:uppercase">{{ lang('Contact') }}</h5>
        {{-- <div>
          <i class="me-2 fa-solid fa-phone"></i>
          <span>081315837004</span>
        </div> --}}
        @foreach ($personal->contacts as $item)
        <div>
          <i class="me-2 fa-solid fa-envelope"></i>
          <span>{{ $item->account_value }}</span>
        </div>
        @endforeach
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <h3 class="mb-2 text-dark">{{ $personal->front_title.' '.$personal->fullname.' '.$personal->back_title }}</h3>
    <h3>{{ $personal->employment_status_history->employment_status->employment_type->detail_name }}</h3>
    {{-- education --}}
    <div>
      <div>
        <h5 class="border-bottom border-3 border-dark text-dark" style="text-transform:uppercase">{{ lang('Education') }}</h5>
      </div>
      <ul>
        @foreach ($personal->education_histories as $education)
        <li>
          <div class="d-flex justify-content-between">
            <span>{{ $education->school->name }}</span>
            <span>{{ date('d F Y', strtotime($education->start_date)) .' - '. date('d F Y', strtotime($education->end_date)) }}</span>
          </div>
          <p class="mb-0">{{ $education->school?->city_region?->name ?? '-' }}</p>
          <p class="mb-0">{{ $education->education_program->program_name.' | '.$education->final_score }}</p>
        </li>
        @endforeach
      </ul>
    </div>
    {{-- work experiance --}}
    <div>
      <div>
        <h5 class="border-bottom border-3 border-dark text-dark" style="text-transform:uppercase">{{ lang('Work Experience') }}</h5>
      </div>
      <ul>
        @foreach ($personal->positions as $position)
        <li>
          <div class="d-flex justify-content-between">
            <span>{{ $position->detail_name }}</span>
            <span>{{ date('d F Y', strtotime($position->start_date)) .' - '. ($position->end_date ? date('d F Y', strtotime($position->end_date)) : lang('Now')) }}</span>
          </div>
        </li>
        @endforeach
      </ul>
    </div>
    {{-- reward --}}
    <div>
      <div>
        <h5 class="border-bottom border-3 border-dark text-dark" style="text-transform:uppercase">{{ lang('Reward') }}</h5>
      </div>
      {{-- <ul>
        <li>
          <div class="d-flex justify-content-between">
            <span>Pelaksana Pada TI</span>
            <span>27 June 2022 - Now</span>
          </div>
        </li>
      </ul> --}}
      <p>-</p>
    </div>
    {{-- Training Certification --}}
    <div>
      <div>
        <h5 class="border-bottom border-3 border-dark text-dark" style="text-transform:uppercase">{{ lang('Training').' '.lang('Certification') }}</h5>
      </div>
      {{-- <ul>
        <li>
          <div class="d-flex justify-content-between">
            <span>Pelaksana Pada TI</span>
            <span>27 June 2022 - Now</span>
          </div>
        </li>
      </ul> --}}
      <p>-</p>
    </div>
    <div>
      <div>
        <h5 class="border-bottom border-3 border-dark text-dark" style="text-transform:uppercase">{{ lang('Skills') }}</h5>
      </div>
      <p>-</p>
    </div>
  </div>
</div>
