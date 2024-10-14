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
      url: apiUrl + '/periode-penggajian?filters[status]=3',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.keterangan,
          }
        })
    }));

    $('#detailPayroll').click(function(){
      let id = $(this).data('id');
      loading();
      $.ajax({
        url: apiUrl + '/penggajian/' + id + '?include=gaji,periode_penggajian',
        type: 'GET',
        success: function(response){
          Swal.close();
          const data = response.data;
          $('#periodeDate').html(data.periode_penggajian.keterangan);
          $('#employeeName').html(data.nama);
          $('#employeeNrp').html(data.nrp);
          $('#employeePosition').html(data.jabatan);
          $('#employeeInpassing').html(data.golongan);
          $('#employeeTax').html(data.npwp ?? '-');
          $('#totalPendapatan').html(totalPendapatan);

          pendapatan = data.gaji.filter((item)=> item.tipe_gaji_id == 1);
          $('#pendapatanPayroll').html('');
          pendapatan.map((item) => {
            console.log(item.nominal);

            $('#pendapatanPayroll').append(`
              <tr>
                <th>${item.keterangan}</th>
                <td>${formatIDR(item.nominal)}</td>
              </tr>
            `);
          });
          potongan = data.gaji.filter((item)=> item.tipe_gaji_id == 2);
          $('#potonganPayroll').html('');
          potongan.map((item) => {
            $('#potonganPayroll').append(`
              <tr>
                <th>${item.keterangan}</th>
                <td>${formatIDR(item.nominal)}</td>
              </tr>
            `);
          });
          $('#detailPayrollModal').modal('show');
        }
      });
    });

    $('#periodList').change(function(){
      let search = $(this).val();
      let url = "{{ route('payroll.personal-payroll') }}";
      if (search) {
        url += '?periode_penggajian_id=' + search;
      }
      window.location.href = url;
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
      <a href="javascript:void(0);">{{ lang('Payroll Data') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Personal Data Salary') }}</li>
  </ol>
</nav>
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
          <table class="table table-hover table-striped" id="table-personal-payroll">
            <thead class="table-dark">
              <tr>
                <th>{{ lang('No') }}</th>
                <th>{{ lang('Date').' '.lang('Payroll') }}</th>
                <th>{{ lang('Description') }}</th>
                <th>{{ lang('Status') }}</th>
                <th>{{ lang('Action') }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($reports->data as $report)
              <tr>
                <td>{{ no($reports,$loop) }}</td>
                <td>{{ $report->periode_penggajian?->jadwal_pembayaran ? tgl($report->periode_penggajian->jadwal_pembayaran) : '-' }}</td>
                <td>{{ $report->periode_penggajian?->keterangan ?? '-' }}</td>
                <td>{!! $report->periode_penggajian?->status_display ?? '-'!!}</td>
                <td>
                  <a href=""></a>
                  <button class="btn" id="detailPayroll" data-id="{{ $report->id }}"><i class="text-info fas fa-info-circle"></i></button>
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

@include('content.payroll.modals.payroll-detail')
@endsection
