@extends('layouts/layoutMaster')
@section('title', lang('Reports').' '.lang('Payroll'))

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
      <a href="javascript:void(0);">{{ lang('Financial Employees') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Reports') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
      <h5>{{ lang('Reports').' '.lang('Payroll') }}</h5>
    </div>
    <div>
      <button class="btn btn-secondary">{{ lang('Import') }}</button>
    </div>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>No</th>
            <th>{{ lang('Periode') }}</th>
            <th>{{ lang('Description') }}</th>
            <th>{{ lang('Payment').' '.lang('Date') }}</th>
            <th>{{ lang('Total').' '.lang('Employees') }}</th>
            <th>{{ lang('Total').' '.lang('Payment') }}</th>
            <th>{{ lang('Status') }}</th>
            <th>{{ lang('Action') }}</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($response->data as $item)
          <tr>
            <td>{{ no($response,$loop) }}</td>
            <td><a href="{{ route('payroll.report-detail', $item->id) }}">{{ $item->periode }}</a></td>
            <td>{!! $item->keterangan !!}</td>
            <td>{{ date('d F Y', strtotime($item->jadwal_pembayaran)) }}</td>
            <td>{{ count($item->penggajian) }}</td>
            <td>
              @php
              $total = 0;
              @endphp
              @foreach ($item->penggajian as $penggajian)
                @foreach ($penggajian->gaji as $gaji)
                  @php
                  $total += $gaji->nominal;
                  @endphp
                @endforeach
              @endforeach
              {{'Rp. '. number_format($total, 0, ',', '.') }}
            </td>
            <td>{!! $item->status_display !!}</td>
            <td>
              <a class="btn" href="{{ route('payroll.export-excel', $item->id) }}" target="_blank"><i class="text-success fa-solid fa-file-excel"></i></a>
            </td>
          </tr>
          @empty
          <tr>
            <td class="text-center" colspan="5">{{ lang('No Data Available') }}</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
