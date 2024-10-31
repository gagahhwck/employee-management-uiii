@extends('layouts/layoutMaster')
@section('title', lang('Personal Payroll'))


@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')
<style>
  .profile-pic {
    width: 150px; /* adjust as needed */
    height: 150px; /* adjust as needed */
    border-radius: 50%;
    object-fit: cover;
    object-position: top;
  }

  .radius-10 {
    border-radius: 10px;
  }
</style>
@endsection

@section('page-script')
<script>
  $(document).ready(function() {
    $('#periodList').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/periode-penggajian?filters[status]=7',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.keterangan,
          }
        })
    }));

    $('#periodList').change(function(){
      let search = $(this).val();
      let url = "{{ route('payroll.personal-payroll') }}";
      if (search) {
        url += '?periode_penggajian_id=' + search;
      }
      window.location.href = url;
    });

    if ($('#viewSlipPayroll').val()) {
      let penggajian_id = $('#viewSlipPayroll').val();
      loading();
      $.ajax({
        url: apiUrl + '/penggajian/' + penggajian_id,
        type: 'GET',
        success: function(res){
          Swal.close();
          if (res.data.url_pdf_signed && res.data.user_id == '{{ session("user")->email }}') {
            $('#embedUrlPdf').attr('src', '{{ minio_url('') }}/' + res.data.url_pdf_signed);
            $('#detailPayrollModal').modal('show');
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Oops...',
              text: 'Slip Gaji belum tersedia atau bukan slip gaji Anda!',
            });
          }
        },
        error: function(){
          Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: 'Slip Gaji belum tersedia atau bukan slip gaji Anda!',
          });
        }
      });
    }

    $('.detailPayroll').click(function(){
      $('#embedUrlPdf').attr('src', $(this).data('file'));
      $('#detailPayrollModal').modal('show');
    });

  });

  function formatIDR(value) {
    const num = parseFloat(value);
    if (num === 0) {
      return '0';
    }
    if (num % 1 !== 0) {
      return `${num.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 })}`;
    } else {
      return `${num.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 })}`;
    }
  }
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Financial Employees') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Personal Data Salary') }}</li>
  </ol>
</nav>
<input type="hidden" id="viewSlipPayroll" value="{{ request('slip_gaji') }}">
<div class="card">
  <div class="card-body">
    <div class="row">
      <div class="col-md-2 text-center">
        <img src="{{ $personal->photo_url ? $personal->photo_url : asset(Storage::url('noavatar.png'))}}" alt="{{ $personal->photo_url ? minio_url($personal->photo_url) : asset(Storage::url('noavatar.png')) }}" class="img-fluid profile-pic">
      </div>
      <div class="col-md-6">
        <p class="fs-3 fw-bold mb-0">{{ ucwords($personal->fullname) }}</p>
        <p>{{ $personal->identify_number ?? 'No NRP yet'}}</p>
        <p>{{ $personal->positionname ?? lang('No Position yet') }}</p>
        <div class="d-inline-block mb-2">
          {{ $personal->employee_status ?? lang('No Employee Classification yet') }}
        </div>
        <p>
          @php
            $work_start_date = Carbon\Carbon::parse($personal->work_start_date)->diff(Carbon\Carbon::now());
            echo lang('PERIOD OF EMPLOYMENT').' '. (session('locale') == 'id' ? $work_start_date->y . ' TAHUN ' . $work_start_date->m . ' BULAN ' . $work_start_date->d . ' HARI' : $work_start_date->y . ' YEAR ' . $work_start_date->m . ' MONTH ' . $work_start_date->d . ' DAY')
          @endphp
        </p>
      </div>
      <div class="col-md-4 text-end">
        &nbsp;
      </div>
      <hr>
      <div class="d-inline-flex justify-content-around">
        <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Years') }}">
          <i class="fa-solid fa-cake-candles fa-2xl"></i>
          <p class="fs-normal my-2">{{ $personal->age ? Carbon\Carbon::parse($personal->birthdate)->diff(Carbon\Carbon::now())->y .' '. strtoupper(lang('Years')) : '-'}}</p>
        </div>
        <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Employee Status') }}">
          <i class="fa-solid fa-users fa-2xl"></i>
          <p class="fs-normal my-2">{{ $personal->employmentcategoryname ? $personal->employmentcategoryname : '-' }}</p>
        </div>
        @if ($personal->employment_type_id == 1)
        <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Academic Position') }}">
          <i class="fa-solid fa-handshake fa-2xl"></i>
          <p class="fs-normal my-2">-</p>
        </div>
        @endif
        <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Inpassing') }}">
          <i class="fa-solid fa-ranking-star fa-2xl"></i>
          <p class="fs-normal my-2">{{ $rank == null ? '-' : $rank->employmentrankname }}</p>
        </div>
      </div>
      <hr>
    </div>
    <div>
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#nav-payroll">{{ lang('Salary History') }}</button>
        </li>
      </ul>
      <div class="tab-content px-0">
        <div class="d-inline-flex">
          <div class="mb-3">
            <label class="form-label">{{ lang('Period') }}</label>
            <select class="form-select" id="periodList"></select>
          </div>
        </div>
        <div class="tab-pane fade show active" id="nav-payroll" role="tabpanel">
          <div class="table-responsive">
            <table class="table table-hover table-striped table-responsive" id="table-personal-payroll">
              <thead class="table-dark">
                <tr>
                  <th>{{ lang('No') }}</th>
                  <th>{{ lang('Date').' '.lang('Payroll') }}</th>
                  <th>{{ lang('Description') }}</th>
                  <th>{{ lang('Action') }}</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($reports->data as $report)
                <tr>
                  <td>{{ no($reports,$loop) }}</td>
                  <td>{{ $report->periode_penggajian?->jadwal_pembayaran ? tgl($report->periode_penggajian->jadwal_pembayaran) : '-' }}</td>
                  <td>{{ $report->periode_penggajian?->keterangan ?? '-' }}</td>
                  <td>
                    <button class="btn {{ $report->url_pdf_signed ? '' : 'disabled' }} detailPayroll" data-id="{{ $report->id }}" data-file="{{ minio_url($report->url_pdf_signed) }}" data-bs-toggle="tooltip" title="{{ $report->url_pdf_signed ? 'View Slip' : 'Not yet Finish' }}">
                      <i class="t{{--info fas fa-info-circle"></i>
                    </button>
                    @if($report->url_pdf_signed)
                      <a href="{{ minio_url($report->url_pdf_signed) }}" class="btn btn-primary" download>
                        <i class="fas fa-download"></i> Download
                      </a>
                    @endif
  --}}ned ? '' : 'disabled' }} detailPayroll" data-id="{{ $report->id }}" data-file="{{ minio_url($report->url_pdf_signed) }}" data-bs-toggle="tooltip" title="{{ $report->url_pdf_signed ? 'View Slip' : 'Not yet Finish' }}"><i class="text-info fas fa-info-circle"></i></button> --}}
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="9" class="text-center">{{ lang('No Data Available') }}</td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="detailPayrollModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5>Detail Payroll</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="card">
          <div class="card-body">
            <embed id="embedUrlPdf" src="" width="100%" height="600" type="application/pdf">
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
