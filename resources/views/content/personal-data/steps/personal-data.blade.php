<div class="text-end">
  <a href="{{ route('data-pribadi-pegawai.edit', $personal->employee_identity_number) }}" data-bs-toggle="tooltip" title="Edit Personal Data">
    <i class="text-warning fas fa-user-edit fa-xl"></i>
  </a>
</div>
<div class="row">
    <div class="col-12 col-sm-4">
        <div class="form-group smb-2">
            <label class="mb-0">{{ lang('Identity Card') }}</label>
            <div class="py-2">
                <label style="color: gray;">
                    {{$personal ? ($personal->identifynumber ? $personal->identifynumber:"-"):"-"}}
                </label>
            </div>
        </div>
        <div *ngIf="$personal && $personal->employment_type === 'DOSEN'"
            class="form-group smb-2">
            <label class="mb-0">NIDN/NIDK</label>
            <div class="py-2">
                <label style="color: gray;">
                    {{$personal ? ($personal->nidn ? $personal->nidn:"-"):"-"}}
                </label>
            </div>
        </div>
        <div *ngIf="$personal && $personal->employment_type !== 'DOSEN'"
            class="form-group smb-2">
            <label class="mb-0">NITK</label>
            <div class="py-2">
                <label style="color: gray;">
                    {{$personal ? ($personal->instidentitynumber ? $personal->instidentitynumber:"-"):"-"}}
                </label>
            </div>
        </div>
        <div class="form-group smb-2">
            <label class="mb-0">{{ lang('Civil Servant NIP')}}</label>
            <div class="py-2">
                <label style="color: gray;">
                    {{$personal ? ($personal->telkom_identify_number ? $personal->telkom_identify_number:"-"):"-"}}
                </label>
            </div>
        </div>
        <div class="form-group smb-2">
            <label class="mb-0">{{lang('Date of Birth')}}</label>
            <div class="py-2">
                <label style="color: gray;">
                    {{$personal ? ($personal->ttl ? $personal->ttl:"-"):"-"}}
                </label>
            </div>
        </div>
        <div class="form-group smb-2">
            <label class="mb-0">{{lang('Religion')}}</label>
            <div class="py-2">
                <label style="color: gray;">{{$personal && $personal->religion ? $personal->religion :"-"}}</label>
            </div>
        </div>
        <div class="form-group smb-2">
            <label class="mb-0">{{lang('Height')}}</label>
            <div class="py-2">
                <label style="color: gray;">{{$personal && $personal->height  ? $personal->height . " cm" : "-"}}</label>
            </div>
        </div>
        <div class="form-group smb-2">
            <label class="mb-0">{{lang('Nationality')}}</label>
            <div *ngIf="dataNationality" id="nationality-chips">
                <span *ngFor="let ls of dataNationality; let i = index;" class="pr-2 pb-2">
                    <label class="badge badge-dark border-light f-14">{{$nationality_data->nationality_name ?? '-'}}</label>
                </span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-4">
        <div class="form-group smb-2">
            <label class="mb-0">NPWP</label>
            <div class="py-2">
                <label style="color: gray;">
                    {{$personal ? ($personal->npwp ? $personal->npwp:"-"):"-"}}
                </label>
            </div>
        </div>
        <div class="form-group smb-2">
            <label class="mb-0">{{lang('BPJS Number')}}</label>
            <div class="py-2">
                <label style="color: gray;">
                    {{$personal ? ($personal->healthinsurancenumber ? $personal->healthinsurancenumber:"-"):"-"}}
                </label>
            </div>
        </div>
        <div class="form-group smb-2">
            <label class="mb-0">{{lang('Blood Type')}}</label>
            <div class="py-2">
                <label style="color: gray;">
                    {{$personal ? ($personal->blood_type ? $personal->blood_type:"-"):"-"}}{{$personal ? ($personal->blood_rhesus_type ? ($personal->blood_rhesus_type==='Positive' ? "
                    + ":" - "):""):""}}
                </label>
            </div>
        </div>
        <div class="form-group smb-2">
            <label class="mb-0">{{lang('Gender')}}</label>
            <div class="py-2">
                <label style="color: gray;">{{$personal && $personal->gender ?
                    $personal->gender: "-"}}</label>
            </div>
        </div>
        <div class="form-group smb-2">
            <label class="mb-0">{{lang('Weight')}}</label>
            <div class="py-2">
                <label style="color: gray;">{{$personal && $personal->weight  ?
                    $personal->weight ." Kg" : "-"}}
                </label>
            </div>
        </div>
        <div class="form-group smb-2">
            <label class="mb-0">{{lang('Ethnic')}}</label>
            <div *ngIf="dataEthnic" id="ethnic-chips">
                <span class="pr-2 pb-2">
                    <label class="badge badge-dark border-light f-14">{{$nationality_data->nationality_name ?? '-'}}</label>
                </span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm">
        <div class="form-group mb-2">
            <label class="mb-0">{{lang('Hobby')}}</label>
            <div class="py-2">
                <div class="py-2">
                    <div *ngFor="let ls of chipHobby; let i = index;" class="pb-1">
                      @foreach ($hobbies as $hobby)
                      <button class="btn btn-secondary btn-sm btn-border-radius-lg">{{$hobby->hobby_name}}</button>
                      @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
