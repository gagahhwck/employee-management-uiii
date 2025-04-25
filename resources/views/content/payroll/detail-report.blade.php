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
<script>
  $('document').ready(function(){
    $('.info-payroll').click(function(){
      let id = $(this).data('id');
      loading();
      $.ajax({
        url: apiUrl + '/gaji?filters[penggajian_id]=' + id + '&include=tipe_gaji&get_all=true',
        type: 'GET',
        success: function(res){
          Swal.close();
          $('#payrollComponent').modal('show');
          let data = res.data;
          let pendapatan = 0;
          let potongan = 0;
          let total = 0;
          $('#result').html('');
          data.forEach(function(item){
            if (item.tipe_gaji_id == 1) {
              pendapatan += item.nominal;
            }
            if (item.tipe_gaji_id == 2) {
              potongan += item.nominal;
            }
            total = pendapatan - potongan;
            $('#result').append(`
              <tr>
                <td>${item.keterangan}</td>
                <td>${item.tipe_gaji.nama}</td>
                <td class="text-end">${numberFormat(item.nominal, 0, ',', '.')}</td>
              </tr>
              <tr>
                <td colspan="2" class="text-end"><strong>{{ lang('Total') }}</strong></td>
                <td class="text-end"><strong>${numberFormat(total, 0, ',', '.')}</strong></td>
              </tr>
            `);
          });
        },
        error: function(err){
          console.log(err);
        }
      })
    });
  });

  function numberFormat(number, decimals, decPoint, thousandsSep) {
    number = (number + '').replace(/[^0-9+\-Ee.]/g, '');
    var n = !isFinite(+number) ? 0 : +number,
      prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
      sep = (typeof thousandsSep === 'undefined') ? ',' : thousandsSep,
      dec = (typeof decPoint === 'undefined') ? '.' : decPoint,
      s = '',
      toFixedFix = function (n, prec) {
        var k = Math.pow(10, prec);
        return '' + (Math.round(n * k) / k).toFixed(prec);
      };
    s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
    if (s[0].length > 3) {
      s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || '').length < prec) {
      s[1] = s[1] || '';
      s[1] += new Array(prec - s[1].length + 1).join('0');
    }
    return s.join(dec);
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
            <th>{{ lang('Action') }}</th>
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
            <td>{{ $item->nama }}</td>
            <td>{{ $item->jabatan }}</td>
            <td>
              @if ($item->url_pdf_signed)
                <a href="{{ minio_url($item->url_pdf_signed) }}" data-fancybox><i class="fa-solid fa-file"></i></a>
              @else
                -
              @endif
            </td>
            <td class="text-end">{{number_format($income, 0, ',', '.') }}</td>
            <td class="text-end">{{number_format($deduction, 0, ',', '.') }}</td>
            <td class="text-end">{{number_format($total, 0, ',', '.') }}</td>
            <td>
              <button class="btn info-payroll" data-id="{{ $item->id }}"><i class="text-info fa-solid fa-circle-info"></i></button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="payrollComponent" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5>{{ lang('Detail') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>{{ lang('Component Name') }}</th>
                <th>{{ lang('Type Component') }}</th>
                <th>{{ lang('Amount') }}</th>
              </tr>
            </thead>
            <tbody id="result"></tbody>
          </table>
        </div>
      </div>
  </div>
</div>

@endsection
