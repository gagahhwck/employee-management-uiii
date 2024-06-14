@extends('layouts/layoutMaster')
@section('title', lang('Detail Payroll'))


@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('page-style')

@endsection

@section('page-script')
<script>
  $('document').ready(function(){
    table_datatable('#table-employee-payroll');
    ajax_remove('.remove', response => location.reload());
    ajax_remove('.remove-periode', response => location.href = baseUrl + '/pengaturan-penggajian');

    $('.add-periode-employees').click(function(){
      $('#periodeEmployeeModal').modal('show');
      $('#title-periode').text(`{{ lang('Add Employee in Periode') }}`);
      $('#btn-periode').text(`{{ lang('Add') }}`);
      $('#btn-periode').addClass('btn-primary');
      Swal.fire({
        title: 'Loading...',
        text: 'Please wait',
        showConfirmButton: false,
        willOpen: () => {
          Swal.showLoading();
        }
      });
      $.ajax({
        url: apiUrl + '/periode-penggajian/' + $(this).data('id_periode'),
        type: 'GET',
        success: function(response){
          Swal.close();
          console.log(response);
          $('#periodePayroll').val(response.data.periode);
          $('#schedulePayroll').val(response.data.jadwal_pembayaran);
          $('#descPayroll').val(response.data.keterangan);
        }
      })
    });
  });
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Employee Payroll') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('payroll.setup-payroll') }}">{{ lang('Setup Payroll') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Detail Payroll') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <div>
      <h5 class="card-title">{{ lang('Detail Payroll ') . date('F Y', strtotime($data->jadwal_pembayaran)) }}</h5>
    </div>
    <div>
      <button class="btn pe-0 add-periode-employees" data-id_periode="{{ $data->id }}" data-bs-toggle="tooltip" title="{{ lang('Add Employee').' in '.lang('Periode') }}"><i class="text-primary fa-solid fa-plus"></i></button>
      <button class="btn remove-periode" data-bs-toggle="tooltip" title="{{ lang('Delete Periode') }}" data-url="{{ api_url('/periode-penggajian/' . $data->id) }}"><i class="text-danger fa-solid fa-trash"></i></button>
    </div>
  </div>
  <div class="card-body">
    <div class="row mb-2">
      <label class="col-sm-2"><b>{{ lang('Periode') }}</b></label>
      <div class="col-sm-10">
        <span>{{ $data->periode }}</span>
      </div>
    </div>
    <div class="row mb-2">
      <label class="col-sm-2"><b>{{ lang('Schedule') }}</b></label>
      <div class="col-sm-10">
        <span>{{ date('d F Y', strtotime($data->jadwal_pembayaran)) }}</span>
      </div>
    </div>
    <div class="row mb-2">
      <label class="col-sm-2"><b>{{ lang('Description') }}</b></label>
      <div class="col-sm-10">
        <span>{!! $data->keterangan !!}</span>
      </div>
    </div>
    <table class="table table-bordered" id="table-employee-payroll">
      <thead class="table-dark">
        <tr>
          <th>{{ lang('No') }}</th>
          <th>{{ lang('Slip Number') }}</th>
          <th>{{ lang('NRP') }}</th>
          <th>{{ lang('Fullname') }}</th>
          <th>{{ lang('Position') }}</th>
          <th>{{ lang('Status') }}</th>
          <th>{{ lang('Action') }}</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($data->penggajian as $item)
        <tr>
          <td class="text-center">{{ no($data,$loop) }}</td>
          <td class="text-center">{!! $item->nomor_slip ? '<a href="">' . $item->nomor_slip . '</a>' : '-'  !!}</td>
          <td>{{ $item->nrp }}</td>
          <td>{{ $item->nama }}</td>
          <td>{{ $item->jabatan }}</td>
          <td>{!! $item->status == 1 ? '<span class="badge bg-success">Paid Off</span>' : '<span class="badge bg-danger">Not Paid</span>' !!}</td>
          <td>
            <a class="btn px-1" data-bs-toggle="tooltip" title="{{ lang('Detail Salary Component') }}" href="{{ route('payroll.detail-component-employee', $item->id) }}"><i class="text-info fa-solid fa-circle-info"></i></a>
            <button class="btn px-2 remove" data-url="{{ api_url('/penggajian/' . $item->id) }}" data-bs-toggle="tooltip" title="{{ lang('Delete employee in periode') }}"><i class="text-danger fa-solid fa-trash"></i></button>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="periodeEmployeeModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-periode"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formPeriode">
        @csrf
        <div class="modal-body">
          <div class="mb-2">
            <label class="form-label">{{ lang('Periode') }}</label>
            <input class="form-control" type="text" name="periode" id="periodePayroll" placeholder="{{ lang('Periode') }}" readonly>
          </div>
            <div class="mb-2">
            <label class="form-label"></label>{{ lang('Schedule') }} <span class="text-danger">*</span></label>
            <input class="form-control" type="date" name="periode" id="schedulePayroll" placeholder="{{ lang('Periode') }}" readonly>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Description') }}</label>
            <textarea class="form-control" name="keterangan" id="descPayroll" disabled></textarea>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Employees') }} <span class="text-danger">*</span></label>
            <select class="form-control" name="user_id" id="employeeLists" multiple></select>
          </div>
          {{-- <button class="btn btn-sm btn-primary" id="allEmployees" type="button">{{ lang('All Employees') }}</button> --}}
          <div class="text-center">
            <button class="btn btn-sm btn-periode" type="submit"></button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
