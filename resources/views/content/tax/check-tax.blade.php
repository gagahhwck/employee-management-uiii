@extends('layouts.layoutMaster')

@section('title', lang('Tax Check'))

@section('vendor-style')
@endsection

@section('vendor-script')
@endsection

@section('page-style')
@endsection

@section('page-script')
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Employment Tax') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Configure Tax') }}</li>
  </ol>
</nav>
<div class="col-12">
  <div class="bs-stepper wizard-icons wizard-icons-example mt-2">

    <div class="bs-stepper-header">
      <div class="step" data-target="#account-details">
        <button type="button" class="step-trigger disabled" data-id="1">
          <span class="bs-stepper-icon">
            <svg viewBox="0 0 54 54">
              <use xlink:href='{{asset('assets/svg/icons/form-wizard-account.svg#wizardAccount')}}'></use>
            </svg>
          </span>
          <span class="bs-stepper-label">{{ lang('Periode').' '.lang('Payroll') }}</span>
        </button>
      </div>
      <div class="line">
        <i class="bx bx-chevron-right"></i>
      </div>
      <div class="step" data-target="#address">
        <button type="button" class="step-trigger disabled" data-id="2">
          <span class="bs-stepper-icon">
            <svg viewBox="0 0 54 54">
              <use xlink:href='{{asset('assets/svg/icons/form-wizard-address.svg#wizardAddress')}}'></use>
            </svg>
          </span>
          <span class="bs-stepper-label">{{ lang('Employment').' '.lang('Tax') }}</span>
        </button>
      </div>
      <div class="line">
        <i class="bx bx-chevron-right"></i>
      </div>
      <div class="step" data-target="#review-submit">
        <button type="button" class="step-trigger disabled" data-id="3">
          <span class="bs-stepper-icon">
            <svg viewBox="0 0 54 54">
              <use xlink:href='{{asset('assets/svg/icons/form-wizard-submit.svg#wizardSubmit')}}'></use>
            </svg>
          </span>
          <span class="bs-stepper-label">{{ lang('Review').' & '.lang('payment slip') }}</span>
        </button>
      </div>
    </div>
    <div class="bs-stepper-content">
      <form onSubmit="return false">
        <!-- Periode Select -->
        <div id="account-details" class="content">
          <div class="content-header mb-3">
            <small>Data periode ini hanya akan tampil apabila status periode penggajian sudah berstatus "Processing Tax" - "Finish"</small>
          </div>
          <div class="row g-3">
            <div class="col-sm-6">
              <label class="form-label">{{ lang('Payroll').' '.lang('Periode') }}</label>
              <select class="form-select" id="selectPeriode"></select>
            </div>
            <div class="col-sm-6 d-none" id="info_periode">
              <label class="form-label" for="email">{{ lang('Status').' '.lang('Periode') }}</label>
              <div class="status_display"></div>
            </div>
            <div class="col-12 d-flex justify-content-between">
              <a class="btn btn-sm btn-label-secondary" href="{{ route('home') }}">
                <span class="d-sm-inline-block d-none">{{ lang('Back') }}</span>
              </a>
              <div>
                <button class="btn btn-sm btn-danger disabled" id="resetBtn" type="button">
                  <span class="d-sm-inline-block d-none me-sm-1">{{ lang('Reset').' '.lang('Periode') }}</span>
                  <i class="bx bx-reset bx-sm me-sm-n2"></i>
                </button>
                <button class="btn btn-sm btn-primary disabled" id="btn-next" type="button">
                  <span class="d-sm-inline-block d-none me-sm-1">{{ lang('Next') }}</span>
                  <i class="bx bx-chevron-right bx-sm me-sm-n2"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
        <!-- Employment Tax -->
        <div id="address" class="content">
          @if (request('periode_penggajian_id'))
          <div class="content-header mb-3">
            <h6 class="mb-0">{{ lang('Employment').' '.lang('Tax') }}</h6>
            <small>table digunakan untuk perpajakan pegawai sebelum pengiriman slip gaji, dan yang tampil disini berdasarkan pegawai yang telah melalui tahap approval validasi</small>
          </div>
          <div class="table-responsive sticky-cols-container mb-3">
            <table class="table table-bordered table-striped sticky-cols-table">
              <thead class="table-dark">
                <tr>
                  <th class="sticky">{{ lang('Employee') }}</th>
                  @if (isset($response->data[0]->gaji))
                    @foreach ($response->data[0]->gaji as $gaji)
                        <th>{{ $gaji->keterangan }}</th>
                    @endforeach
                  @endif
                  <th>{{ lang('Total') }}</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($response->data as $tax)
                <tr>
                  <td class="sticky" style="background: white;">
                    {!! Str::limit($tax->nama, 20, '...') . ' - <span class="badge bg-info">' . $tax->golongan .'</span>' !!}
                  </td>
                  @php
                      $total = 0;
                  @endphp
                  @foreach ($tax->gaji as $component)
                      <td>
                        <input class="edit text-end {{ $component->tipe_gaji_id == 1 ? 'pendapatan-'.$component->penggajian_id : 'potongan-'.$component->penggajian_id }}" type="text" data-id="{{ $component->id }}" data-penggajian_id="{{ $component->penggajian_id }}" data-nama="{{ $component->nama }}" data-tipe_gaji_id="{{ $component->tipe_gaji_id }}" data-persentase_gaji="{{ $component->persentase_gaji }}" value="{{ number_format($component->nominal, 0, ',', '') }}" style="{{ $component->tipe_gaji_id == 1 ? 'background:#cfcfcf;' : 'width:100px;' }}" {{ $component->tipe_gaji_id == 1 ? 'readonly' : ''}}>
                      </td>
                      @php
                          if ($component->tipe_gaji_id == 1) {
                            $total += $component->nominal;
                          } else {
                            $total -= $component->nominal;
                          }
                      @endphp
                  @endforeach
                  <td><span id="total-{{ $component->penggajian_id }}">{{ number_format($total, 0, ',','.') }}</span></td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          <div class="col-12 d-flex justify-content-between">
            <button class="btn btn-sm btn-label-secondary" disabled>
              <i class="bx bx-chevron-left bx-sm ms-sm-n2"></i>
              <span class="d-sm-inline-block d-none">{{ lang('Previous') }}</span>
            </button>
            <button class="btn btn-sm btn-primary" id="btn-next-2" data-periode_penggajian_id="{{ request('periode_penggajian_id') }}">
              <span class="d-sm-inline-block d-none me-sm-1">{{ lang('Next') }}</span>
              <i class="bx bx-chevron-right bx-sm me-sm-n2"></i>
            </button>
          </div>
          @else
          <div class="alert alert-warning text-center">
            {{ lang('Please select').' '.lang('Periode').' '.lang('Payroll') }}
          </div>
          @endif
        </div>
        <!-- Review -->
        <div id="review-submit" class="content">
          @if (request('periode_penggajian_id'))
            <div class="content-header d-flex justify-content-between align-items-baseline mb-3">
              <div>
                <h6 class="mb-0">{{ lang('Review').' & '.lang('payment slip') }}</h6>
              </div>
              <div>
                <button class="btn btn-sm btn-label-success" id="sign-slip" type="button" data-url="{{ api_url('/periode-penggajian') }}" data-finance_code="{{ session('user')->mapping_employee_user?->employee?->position_history?->position?->code }}" data-periode_penggajian_id="{{ $reports->data[0]->periode_penggajian_id ?? '' }}">{{ lang('Sign').' '.lang('payment slip') }}</button>
                <button class="btn btn-sm btn-success" id="send-slip" type="button" data-url="{{ api_url('/periode-penggajian') }}" data-periode_penggajian_id="{{ $reports->data[0]->periode_penggajian_id ?? '' }}">{{ lang('Blast').' '.lang('payment slip') }}</button>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    {{-- <th style="width:5%"><input type="checkbox" id="checkAllValidation"></th> --}}
                    <th style="width:30%">{{ lang('Employee') }}</th>
                    <th>{{ lang('Slip').' PDF' }}</th>
                    <th>{{ lang('Tax Number') }}</th>
                    <th>{{ lang('Status') }}</th>
                    <th>{{ lang('Taxed').' '.lang('By') }}</th>
                    <th>{{ lang('Action') }}</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($reports->data as $report)
                    <tr>
                      {{-- <td><input class="{{$report->status == 4 ? 'checkEachValidation' : 'disabled' }}" type="checkbox" name="id" data-finance_code="{{ session('user')->mapping_employee_user?->employee?->position_history?->position?->code ?? '' }}" data-user_id="{{ $report->user_id }}" value="{{ $report->id }}"></td> --}}
                      <td>
                        <div class="d-inline-flex align-items-center">
                          <div>
                              <span class="mb-0">
                                {{ $report->nama }}
                              </span>
                              <div class="name mb-0 text-muted" style="font-size: 12px">{{ $report->jabatan }}</div>
                          </div>
                        </div>
                      </td>
                      <td class="text-center">
                        <a href="{{ minio_url($report->url_pdf) }}" data-fancybox="not-signed" class="btn btn-sm btn-warning mb-3">{{ lang('View Payslip Not Signed') }}</a>
                        @if ($report->url_pdf_signed != null)
                          <a href="{{ minio_url($report->url_pdf_signed) }}" data-fancybox="signed" class="btn btn-sm btn-primary">{{ lang('View Payslip Signed') }}</a>
                        @else
                          <span class="badge bg-label-secondary">{{ lang('Not Available') }}</span>
                        @endif
                      </td>
                      <td>{{ empty($report->user->mapping_employee_user) ? lang('Employee Not Sync to SSO') : (empty($report->user->mapping_employee_user->employee->tax_id_number) ? lang('Employee not updated NPWP') : $report->user->mapping_employee_user->employee->tax_id_number) }}</td>
                      <td>{!! $report->status_display !!}</td>
                      <td>{{ $report?->from_verify_by?->name ?? '-' }}</td>
                      <td>
                        <button class="btn signEach" type="button" data-id="{{ $report->id }}" data-periode_id="{{ $report->periode_penggajian_id }}" data-user_id="{{ $report->user_id }}" data-url="{{ api_url('/sign-payslip/'.$report->id) }}" data-position_code="{{ session('user')->mapping_employee_user?->employee?->position_history?->position?->code ?? '' }}" data-bs-toggle="tooltip" title="{{ lang('Sign').' '.lang('payment slip') }}">
                          <i class="text-secondary fa-solid fa-signature"></i>
                        </button>
                        <button class="btn sendEach" type="button" data-url="{{ api_url('/send-payslip/'.$report->id) }}" data-bs-toggle="tooltip" title="{{ lang('Send').' '.lang('payment slip') }}">
                          <i class="text-secondary fa-solid fa-paper-plane"></i>
                        </button>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="7" class="text-center">{{ lang('No Data') }}</td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
            <div class="col-12 d-flex justify-content-between">
              <button class="btn btn-sm btn-label-secondary">
                <i class="bx bx-chevron-left bx-sm ms-sm-n2"></i>
                <span class="d-sm-inline-block d-none">{{ lang('Previous') }}</span>
              </button>
              <button class="btn btn-sm btn-success" id="btn-finish" data-periode_penggajian_id="{{ request('periode_penggajian_id') }}">{{ lang('Finish') }}</button>
            </div>
          @else
            <div class="alert alert-warning text-center">
              {{ lang('Please select').' '.lang('Periode').' '.lang('Payroll') }}
            </div>
          @endif
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Import --}}
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form id="importTaxForm" method="post" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">{{ lang('Import').' '.lang('Tax') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="periodePenggajianId" name="periode_penggajian_id">
          <div class="col mb-3">
            <label class="form-label">{{ lang('File') }}</label>
            <input type="file" name="file_import" id="fileImport" class="form-control">
            <div class="invalid-feedback"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">{{ lang('Import') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>


<!-- Decline Modal -->
<div class="modal fade" id="DeclineModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <form id="formDecline" method="post">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">{{ lang('Reason').' '.lang('Decline') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="periode_penggajian_id" name="id">
          <div class="col mb-3">
            <label class="form-label">{{ lang('Reason') }}</label>
            <textarea class="form-control" name="reason" id="reasonDecline"></textarea>
            <div class="invalid-feedback"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">{{ lang('Close') }}</button>
          <button type="submit" class="btn btn-primary">{{ lang('Submit') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- modal loading with progress bar --}}
<div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content bg-body">
          <div class="modal-body">
              <div class="text-center mb-2">
                  <i class="fas fa-info-circle fa-5x text-info mb-3"></i>
                  <h3>{{ lang('Process').' '.lang('Importing').' '.lang('Tax') }}</h3>
              </div>
              <div class="progress">
                  <div id="progress" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
          </div>
      </div>
  </div>
</div>
@endsection

