@extends('layouts.layoutMaster')

@section('title', 'Reports')

@section('vendor-style')
  <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('vendor-script')
  <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
  <script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
  <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
<script>
  function showLoading() {
      $('#loadingOverlay').fadeIn(200);
  }

  function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
  }

  $(document).ready(function(){
    dt_report = null;
    $('#unit').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/64d4f7003b9cc79b015f2abad3be857d/{{$activeSotk->orgverid}}',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.name,
              text: item.name,
          }
        })
    }));

    $('#employee').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/employees?include=mapping_employee_user.user&active_status=1',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.mapping_employee_user.user.username,
              text: item.fullname,
          }
        })
    }));

    $('#employee, #unit, input[name="date"]').change(function(){
      if (dt_report) dt_report.api().ajax.reload();
    });

    $(document).on('click', '.daily-activities:not(.disabled)', function(){
      let id = $(this).data('id');
      showLoading();
      $.ajax({
        url: "{{ config('api.lkh') }}" + '/performance-reports/' + id,
        type: 'GET',
        success: function(response){
          $('#result').html('');
          const activities = response?.data?.activities || [];
          if (activities.length === 0) {
            $('#result').append('<tr><td colspan="4" class="text-center text-muted">{{ lang("No Activities") }}</td></tr>');
          } else {
            activities.map(function(item){
              $('#result').append(`
                <tr>
                  <td>${item.activity ?? '-'}</td>
                  <td>${item.volume ?? '-'}</td>
                  <td class="text-break" style="word-break: break-word;">${item.description ?? '-'}</td>
                  <td>${item.attachment_url ? '<a href="'+item.attachment_url+'" data-fancybox>File</a>' : '{{ lang("No Attachment") }}'}</td>
                </tr>
              `);
            });
          }
          $('#activityModal').modal('show');
          hideLoading();
        },
        error: function(xhr){
          hideLoading();
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: xhr.responseJSON?.message || '{{ lang("Failed to load activities") }}'
          });
        }
      });
    });

    const hariNames = ['', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    const bulanNames = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    function hariJS(dateStr) {
      const d = new Date(dateStr);
      // getDay(): 0=Sun,1=Mon,...,6=Sat → ISO: Mon=1,...,Sun=7
      const iso = d.getDay() === 0 ? 7 : d.getDay();
      return hariNames[iso];
    }
    function tglJS(dateStr) {
      const d = new Date(dateStr);
      const day = String(d.getDate()).padStart(2, '0');
      return `${day} ${bulanNames[d.getMonth() + 1]} ${d.getFullYear()}`;
    }
    function ucwordsJS(str) {
      return str ? str.toLowerCase().replace(/\b\w/g, c => c.toUpperCase()) : '';
    }

    dt_report = $('#report-employees-table').dataTable({
      processing: false,
      serverSide: true,
      ajax: function(data, callback, settings) {
        showLoading();
        let columnNames = [null, 'created_by', 'date', 'total_activities', 'notes', 'status'];
        let sortCol = data.order && data.order.length ? columnNames[data.order[0].column] : null;
        let sortDir = data.order && data.order.length ? data.order[0].dir : 'desc';
        $.ajax({
          url: "{{ config('api.lkh') }}" + '/report-performance',
          type: 'GET',
          data: {
            include: 'create_by.mapping_employee_user.employee.employment_status_history,create_by.mapping_employee_user.employee.position_history.position',
            attributes: 'status_display',
            q: data.search.value,
            date: $('input[name="date"]').val() || '',
            employee: $('#employee').val() || '',
            unit: $('#unit').val() || '',
            page: Math.floor(data.start / data.length) + 1,
            per_page: data.length,
            sort: sortCol ? sortCol : 'date',
            order: sortDir
          },
          success: function(response){
            hideLoading();
            console.log(response);
            callback({
                data: response.data,
                recordsTotal: response.total,
                recordsFiltered: response.total,
            });
          },
          error: function(response){
            hideLoading();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: response.responseJSON.message
            });
          },
        });
      },
      columns: [
        { data: null, orderable: false, searchable: false,
          render: function(data, type, row, meta){
            return meta.row + meta.settings._iDisplayStart + 1;
          }
        },
        { data: 'create_by',
          render: function(data, type, row){
            const name     = data?.mapping_employee_user?.employee?.fullname || data?.name || row?.created_by || `{{ lang('Unknown') }}`;
            const nrp      = data?.mapping_employee_user?.employee?.employment_status_history?.employee_identify_number ?? `{{ lang('No NRP') }}`;
            const pos      = ucwordsJS(data?.mapping_employee_user?.employee?.position_history?.position?.detail_name ?? `{{ lang('No Position') }}`);
            const initials = (name.match(/\b\w/g) || []).join('').toUpperCase().slice(0, 2) || '?';
            const avatar   = data?.mapping_employee_user?.employee?.photo_url ? `<img src="${data.mapping_employee_user.employee.photo_url}" alt="Profile Picture" class="profile-img" style="width:50px;height:50px;border-radius:50%;">` : `<div style="width:50px;height:50px;border-radius:50%;background-color:#004c68;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:16px;flex-shrink:0;">${initials}</div>`;
            return `
              <div class="d-flex align-items-center">
                <div class="me-2">${avatar}</div>
                <div>
                  ${name}<br>
                  <span class="text-muted">${nrp}</span><br>
                  <span class="text-muted" style="font-size:12px">${pos}</span>
                </div>
              </div>
            `;
          }
        },
        { data: 'date',
          render: function(data, type, row){
            if (!data) return '-';
            return `${hariJS(data)}, ${tglJS(data)}`;
          }
        },
        { data: 'total_activities',
          render: function(data, type, row){
            return `<button class="btn daily-activities text-decoration-line text-primary ${data == 0 ? 'disabled' : ''}" data-id="${row.id}">${data} {{ lang('activity') }}</button>`;
          }
        },
        { data: 'notes',
          render: function(data, type, row){
            return data ?? '-';
          }
        },
        { data: 'file_pdf',
          render: function(data, type, row){
            return `${row.status == 2 ? `<a href="${data.url}" data-fancybox class="btn"><i class="fas text-danger fa-file-pdf"></i></a>` : '-'}`;
          }
        },
        { data: 'status',
          render: function(data, type, row){
            return row.status_display;
          }
        },
      ],
      order: [[2, 'desc']],
      lengthMenu: [10, 25, 50, 100],
      responsive: true,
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
            <a href="javascript:void(0)">{{ lang('Daily Performance') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="{{ route('performance-reports.report') }}">{{ lang('Monthly Reports') }} </a>
        </li>
      </ol>
    </nav>
    <div class="card">
      <div class="card-header">
        <div class="d-flex align-items-center gap-2">
          <h5 class="card-title mb-0 me-auto">{{ lang('Reports') }}</h5>
          <select class="form-select form-select-sm" name="created_by" id="employee" style="width: 220px;"></select>
          <select class="form-select form-select-sm" name="unit" id="unit" style="width: 180px;"></select>
          <input class="form-control" type="month" name="date" style="width: 170px;">
        </div>
      </div>
      <div class="card-datatable table-responsive">
        <table class="table table-striped table-bordered" id="report-employees-table">
          <thead class="table-maritime">
            <tr>
              <th>No</th>
              <th>{{ lang('Employee') }}</th>
              <th>{{ lang('Date') }}</th>
              <th>{{ lang('Volume') }}</th>
              <th>{{ lang('Note') }}</th>
              <th>{{ lang('PDF') }}</th>
              <th>{{ lang('Status') }}</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>

    <div class="modal fade" id="activityModal" tabindex="-1" aria-labelledby="activityModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title" id="activityModalLabel">{{ lang('Activities') }}</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body table-responsive">
                <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>{{ lang('Activity') }}</th>
                      <th>{{ lang('Volume') }}</th>
                      <th>{{ lang('Description') }}</th>
                      <th>{{ lang('Attachment') }}</th>
                    </tr>
                  </thead>
                  <tbody id="result">
                  </tbody>
                </table>
              </div>
              <div class="modal-footer">
                  <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal">{{ lang('Close') }}</button>
              </div>
            </div>
        </div>
    </div>

    <div id="loadingOverlay"
          style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
                  background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
      <div style="position:relative; top:40%;">
          <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="200">
      </div>
    </div>
@endsection
