<div class="row">
    <div class="col-12 col-sm-4">
        <div class="form-group smb-2">
            <label class="mb-0">{{ lang('Identity Card') }}</label>
            <div class="py-2">
                <label style="color: gray;">
                    {{$personal->identity_card_number ?? '-'}}
                </label>
            </div>
        </div>
        <div class="form-group smb-2 {{ $personal->employment_status_history?->employment_status?->employment_type?->detail_name === 'TENAGA KEPENDIDIKAN TETAP' ? '' : 'd-none' }}">
          <label class="mb-0">NIDN/NIDK</label>
          <div class="py-2">
              <label style="color: gray;">
                  {{$personal->lecturer_registration_number ?? '-'}}
              </label>
          </div>
        </div>
        <div class="form-group smb-2 {{ $personal->employment_status_history?->employment_status?->employment_type?->detail_name === 'TENAGA KEPENDIDIKAN TETAP' ? '' : 'd-none' }}">
            <label class="mb-0">NITK</label>
            <div class="py-2">
                <label style="color: gray;">
                    {{$personal->employment_status_history?->inst_identity_number ?? '-'}}
                </label>
            </div>
        </div>
        <div class="form-group smb-2">
            <label class="mb-0">{{ lang('Civil Servant NIP')}}</label>
            <div class="py-2">
                <label style="color: gray;">
                    {{$personal->employment_status_history?->civil_servant_number ?? '-'}}
                </label>
            </div>
        </div>
        <div class="form-group smb-2">
            <label class="mb-0">{{lang('Date of Birth')}}</label>
            <div class="py-2">
                <label style="color: gray;">
                    {{$personal->birth_place ?? '-'}} {{$personal->birth_date ? date('d F Y', strtotime($personal->birth_date)) : '-'}}
                </label>
            </div>
        </div>
        <div class="form-group smb-2">
            <label class="mb-0">{{lang('Religion')}}</label>
            <div class="py-2">
                <label style="color: gray;">{{$personal->religion?->religion ?? '-'}}</label>
            </div>
        </div>
        <div class="form-group smb-2">
            <label class="mb-0">{{lang('Height')}}</label>
            <div class="py-2">
                <label style="color: gray;">{{$personal->height . " cm" ?? '-'}}</label>
            </div>
        </div>
        <div class="form-group smb-2">
            <label class="mb-0">{{lang('Nationality')}}</label>
            <div *ngIf="dataNationality" id="nationality-chips">
              <div class="py-2">
                <div class="py-2">
                    <div *ngFor="let ls of chipHobby; let i = index;" class="pb-1">
                      @foreach ($personal->mapping_nationality as $nation)
                      <button class="btn btn-secondary btn-sm btn-border-radius-lg">{{$nation->nationality?->nationality ?? '-'}}</button>
                      @endforeach
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-4">
        <div class="form-group smb-2">
            <label class="mb-0">NPWP</label>
            <div class="py-2">
                <label style="color: gray;">
                    {{$personal->tax_id_number ?? '-'}}
                </label>
            </div>
        </div>
        <div class="form-group smb-2">
            <label class="mb-0">{{lang('BPJS Number')}}</label>
            <div class="py-2">
                <label style="color: gray;">
                    {{$personal->health_insurance_number ?? '-'}}
                </label>
            </div>
        </div>
        <div class="form-group smb-2">
            <label class="mb-0">{{lang('Blood Type')}}</label>
            <div class="py-2">
                <label style="color: gray;">
                    {{$personal->blood_type ?? '-'}} {{ $personal->blood_rhesus_type === null ? 'No Rhesus Type' : ($personal->blood_rhesus_type === 'Positive' ? '+' : ($personal->blood_rhesus_type === 'Negative' ? '-' : '')) }}
                </label>
            </div>
        </div>
        <div class="form-group smb-2">
            <label class="mb-0">{{lang('Gender')}}</label>
            <div class="py-2">
                <label style="color: gray;">{{ $personal->gender?->gender ?? '-' }}</label>
            </div>
        </div>
        <div class="form-group smb-2">
            <label class="mb-0">{{lang('Weight')}}</label>
            <div class="py-2">
                <label style="color: gray;">{{ $personal->weight ." Kg" ?? '-' }}</label>
                </label>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm">
        <div class="form-group mb-2">
            <label class="mb-0">{{lang('Hobby')}}</label>
            <div class="py-2">
                <div class="py-2">
                    <div *ngFor="let ls of chipHobby; let i = index;" class="pb-1">
                      @foreach ($personal->mapping_hobby as $hobby)
                      <button class="btn btn-secondary btn-sm btn-border-radius-lg">{{$hobby->hobby?->name ?? '-'}}</button>
                      @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
