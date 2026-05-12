@extends('layouts.layoutMaster')
@section('title', lang('Reports').' '.lang('Payroll'))

@section('vendor-style')

@endsection

@section('vendor-script')

@endsection

@section('page-style')

@endsection

@section('page-script')
<script>
  $(document).ready(function() {
    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

    showLoading();
    $('#reportPayrollTable').DataTable({
      processing: false,
      serverSide: true,
      ajax: {
        url: "{{ config('api.payroll') . '/periode-penggajian' }}",
        type: 'GET',
        data: function(d){
          d.include = 'penggajian.gaji,log_generate.failed_log_generates.employee,create_by.mapping_employee_user.employee';
          d.q = (d.search.value) ? d.search.value : null;
          return d;
        },
        dataSrc: function(json) {
          hideLoading();
          return json.data.map(function(item){
            let totalPayment = (Array.isArray(item.penggajian) ? item.penggajian : []).reduce(function(sum, payrollItem) {
              const gajiList = Array.isArray(payrollItem.gaji) ? payrollItem.gaji : [];
              const subtotal = gajiList.reduce(function(gSum, gajiItem) {
                const nominal = Number(gajiItem && gajiItem.nominal ? gajiItem.nominal : 0);
                return gSum + (Number.isNaN(nominal) ? 0 : nominal);
              }, 0);
              return sum + subtotal;
            }, 0);
            return {
              no: '',
              periode: `<a target="_blank" href="{{ url('payroll/report-detail') }}/${item.id}">${item.periode}</a>`,
              description: item.keterangan,
              payment_date: new Date(item.jadwal_pembayaran).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }),
              total_employees: item.penggajian.length,
              total_payment: `${totalPayment.toLocaleString('id-ID')}`,
              status: item.status_display,
              create_by: item.create_by ? item.create_by.mapping_employee_user.employee.fullname : 'Admin EMA',
              created_at: item.created_at
            };
          });
        }
      },
      columns: [
        {
          data: 'no',
          orderable: false,
          searchable: false,
          render: function(data, type, row, meta) {
            return meta.row + meta.settings._iDisplayStart + 1;
          }
        },
        { data: 'periode' },
        { data: 'description' },
        { data: 'payment_date', 
          orderable: false,
          searchable: false,
        },
        { data: 'total_employees', 
          searchable: false, 
          orderable: false },
        { data: 'total_payment',
          orderable: false,
          searchable: false,
        },
        {
          data: 'status',
          searchable: false,
          orderable: false,
          render: function(data) {
            if (!data) return '-';
            return '<span>' + decodeHtml(data) + '</span>';
          }
        },
        {
          data: 'create_by',
          searchable: false,
          orderable: false,
          render: function(data) {
            return data;
          }
        },
        {
          data: 'created_at',
          visible: false,
          searchable: false
        }
      ],
      order: [[8, 'desc']],
      pageLength: 10,
      lengthMenu: [10, 25, 50, 100],
      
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
      <a href="javascript:void(0);">{{ lang('Financial Employees') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Reports') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header">
    <h5 class="card-title">{{ lang('Reports').' '.lang('Payroll') }}</h5>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-striped" id="reportPayrollTable">
        <thead class="table-maritime">
          <tr>
            <th>No</th>
            <th>{{ lang('Periode') }}</th>
            <th>{{ lang('Description') }}</th>
            <th>{{ lang('Payment').' '.lang('Date') }}</th>
            <th>{{ lang('Total').' '.lang('Employees') }}</th>
            <th>{{ lang('Total').' '.lang('Payment') . ' (Rp)' }}</th>
            <th>{{ lang('Status') }}</th>
            <th>{{ lang('Created By') }}</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</div>

<!-- Loading overlay -->
<div id="loadingOverlay"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
  <div style="position:relative; top:40%;">
    <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="200">
  </div>
</div>
@endsection
