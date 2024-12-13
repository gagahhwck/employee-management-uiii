@extends('layouts/layoutMaster')
@section('title', lang('Detail').' '.lang('report').' '. $response->data[0]->periode_penggajian->keterangan)

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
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
      <a href="javascript:void(0);">{{ lang('Financial Employees') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('payroll.reports') }}">{{ lang('Reports') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Detail').' - '. $response->data[0]->periode_penggajian->keterangan}}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
      <h5>{{ lang('Detail').' - '.$response->data[0]->periode_penggajian->keterangan }}</h5>
    </div>
    <div>
      <form autocomplete="off">
        <div class="input-group">
          <input type="text" class="form-control" name="q" value="{{ request('q') }}" placeholder="{{ lang('Search').'...' }}">
          <button class="btn btn-primary" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
          <a class="btn btn-outline-secondary" href="{{ route('payroll.report-detail', $response->data[0]->periode_penggajian_id) }}"><i class="fa-solid fa-rotate"></i></a>
        </div>
      </form>
    </div>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>No</th>
            <th>{{ lang('Employee').' & '.lang('Inpassing') }}</th>
            <th>{{ lang('Position') }}</th>
            <th>{{ lang('Slip') }}</th>
            <th>{{ lang('Income') }}</th>
            <th>{{ lang('Deduction') }}</th>
            <th>{{ lang('Total') }}</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($response->data as $item)
          @php
            $income = 0;
            $deduction = 0;
            $total = 0;
            foreach ($item->gaji as $key => $value) {
              if ($value->tipe_gaji_id == 1) {
                $income += $value->nominal;
              }
              if ($value->tipe_gaji_id == 2) {
                $deduction += $value->nominal;
              }
              $total = $income - $deduction;
            }
          @endphp
          <tr>
            <td>{{ no($response,$loop) }}</td>
            <td>{{ $item->nama.' - '.$item->golongan }}</td>
            <td>{{ $item->jabatan }}</td>
            <td>
              @if ($item->url_pdf_signed)
                <a href="{{ minio_url($item->url_pdf_signed) }}" data-fancybox><i class="fa-solid fa-file"></i></a>
              @else
                -
              @endif
            </td>
            <td>{{'Rp. '. number_format($income, 0, ',', '.') }}</td>
            <td>{{'Rp. '. number_format($deduction, 0, ',', '.') }}</td>
            <td>{{'Rp. '. number_format($total, 0, ',', '.') }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
