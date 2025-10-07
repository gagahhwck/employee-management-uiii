@extends('layouts.layoutMaster')

@section('title', lang('Sent Slip'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.css')}}">
@endsection

@section('vendor-script')
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script src="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/datatables/jquery.dataTables.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-responsive/datatables.responsive.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/datatables-buttons.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/buttons.html5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/buttons.print.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-fixedcolumns/datatables.fixedcolumns.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.js')}}"></script>
@endsection

@section('page-style')

@endsection

@section('page-script')
<script>
  $(document).ready(function(){
    const pusher = new Pusher('cGF5cm9sbC11aWlpLWtleQ==', {
      wsHost: 'soketi.uiii.ac.id',
      cluster: 'mt1',
      forceTLS: true,
      encrypted: true,
      disableStats: true,
      enabledTransports: ['ws', 'wss'],
    });

    const channel = pusher.subscribe('slip-gaji-channel');
    let dt_basic;
    let dt_fixedColumns;
    let selectedPeriode = null;

    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

    $('#selectPeriode').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/periode-penggajian?order=desc&sort=created_at',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.periode + (item.keterangan ? ' - ' + item.keterangan : `{{ lang('No Description') }}`),
        }
      })
    }));

    $('#selectPeriode').on('change', function () {
      selectedPeriode = $(this).val();
      loadPayrolls();
    });

    $('#send-slip').click(function(){
      let periode_penggajian_id = $(this).data('periode_penggajian_id');
      Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes"
      }).then((result) => {
        if (result.isConfirmed) {
          $.when(
          $.getJSON(apiUrl + '/periode-penggajian/' + periode_penggajian_id)
          ).done(function(response){
            periode = response.data.periode;
          });
            const form = $(this);
            Swal.fire({
              icon: 'warning',
              title: 'Send All Payment Slip',
              text: 'Are you sure?',
              showCancelButton: true,
              confirmButtonText: 'Submit',
              showLoaderOnConfirm: true,
              preConfirm: () => {
                const formData = new FormData();
                formData.append('id', periode_penggajian_id);
                formData.append('periode', periode);
                formData.append('status', 7);
                return fetch($(form).data('url'), {
                  method: 'POST',
                  headers: {
                      Authorization: 'Bearer ' + authorization,
                      'key': apiKey,
                  },
                  body: formData
                })
                .then(response => response.json())
                .then(response => {
                  if (!response.success) {
                      throw new Error(response.message);
                  }
                  return response;
                })
                .catch(error => {
                  Swal.showValidationMessage(
                      `${error.message}`
                  );
                });
              },
            allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
              if (result.isConfirmed) {
                  Swal.fire({
                      icon: result.value.success ? 'success' : 'error',
                      title: result.value.success ? 'Success' : 'Failed',
                      text: result.value.message
                  });
                  loadPayrolls();
              }
            });
          }
      });
    });

    $(document).on('click', '.sendEach', function(){
      let form = $(this);
      Swal.fire({
        icon: 'warning',
        title: 'Send payment slip',
        text: 'Are you sure?',
        showCancelButton: true,
        confirmButtonText: 'Submit',
        showLoaderOnConfirm: true,
          preConfirm: () => {
            return fetch($(form).data('url'), {
                method: 'POST',
                headers: {
                    Authorization: 'Bearer ' + authorization,
                    'key': apiKey,
                },
            })
            .then(response => response.json())
            .then(response => {
                if (!response.success) {
                    throw new Error(response.message);
                }
                return response;
            })
            .catch(error => {
                Swal.showValidationMessage(
                    `${error.message}`
                );
            });
        },
        allowOutsideClick: () => !Swal.isLoading()
      }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                icon: result.value.success ? 'success' : 'error',
                title: result.value.success ? 'Success' : 'Failed',
                text: result.value.message
            });
            location.reload();
        }
      });
    });

    function loadPayrolls() {
      showLoading();
      $.ajax({
        url: apiUrl + '/penggajian?' +
          'include=verify_by,update_by.periode_penggajian,' +
          'gaji,user.mapping_employee_user.employee.employment_status_history,' +
          'user.mapping_employee_user.employee.position_history.position' +
          '&filters[periode_penggajian_id]=' + selectedPeriode +
          '&get_all=true',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
          hideLoading();
          const payrolls = response.data;

          let columns = [];
            columns.push({
              data: null,
              title: '{{ lang('Employee') }}',
              width: '240px',
              render: function (data, type, row) {
                let name = row.nama || '-';
                let gol = row.golongan || '-';
                let jab = row.jabatan || '-';
                let nrp = row.nrp || '-';
                let html = `
                  <div style="min-width:220px;white-space:normal;">
                    <span class="fw-bold">${name}</span>
                    <span class="badge bg-success">${gol}</span><br>
                    <small>${jab}</small>
                  </div>
                `;
                return html;
              }
            });

            columns.push({
              data: null,
              title: '{{ lang('Signed PDF') }}',
              name: 'SignedPDF',
              width: '120px',
              render: function (data, type, row) {
                let awsEndpoint = '{{ env('AWS_ENDPOINT') }}';
                let awsBucket = '{{ env('AWS_BUCKET') }}';
                if (row.url_pdf_signed) {
                  let url = `${awsEndpoint}/${awsBucket}/${row.url_pdf_signed}`;
                  return `<a href="${url}" data-fancybox data-caption="Signed PDF" target="_blank">PDF</a>`;
                }
                return '-';
              }
            });

            columns.push({
            data: null,
            title: '{{ lang('Total Income') }}',
            name: 'TotalIncome',
            width: '150px',
            render: function (data, type, row) {
              let totalIncome = 0;
              (row.gaji || []).forEach(g => {
              let val = Math.floor(parseFloat(g.nominal || 0));
              if (g.tipe_gaji_id == 1) {
                totalIncome += val;
              }
              });
              return `<span style="text-align:end; display:block;">Rp ${totalIncome.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")}</span>`;
            }
            });

            columns.push({
            data: null,
            title: '{{ lang('Total Deduction') }}',
            name: 'TotalDeduction',
            width: '150px',
            render: function (data, type, row) {
              let totalDeduction = 0;
              (row.gaji || []).forEach(g => {
              let val = Math.floor(parseFloat(g.nominal || 0));
              if (g.tipe_gaji_id == 2) {
                totalDeduction += val;
              }
              });
              return `<span style="text-align:end;display:block;">Rp ${totalDeduction.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")}</span>`;
            }
            });

          // Tambah kolom TOTAL
          columns.push({
            data: null,
            title: 'Total',
            name: 'Total',   // <= ini penting
            width: '150px',
            render: function (data, type, row) {
              let total = 0;
              (row.gaji || []).forEach(g => {
                let val = Math.floor(parseFloat(g.nominal || 0));
                if (g.tipe_gaji_id == 1) {
                  total += val;
                } else if (g.tipe_gaji_id == 2) {
                  total -= val;
                }
              });

              return `<span style="font-weight:bold; text-align:end; display:block;">Rp ${total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")}</span>`;
            }
          });

          // Kolom Status
          columns.push({
            data: 'status',
            title: '{{ lang('Status') }}',
            orderable: true,
            render: function(data, type, row) {
              return row.status_display || '-';
            }
          });

          columns.push({
            data: null,
            title: '{{ lang('Action') }}',
            name: 'Action',
            width: '120px',
            orderable: false,
            render: function (data, type, row) {
              let url = apiUrl + `/send-payslip/${row.id}`;
              return `<button class="btn sendEach" data-url="${url}"><i class="text-secondary fa-solid fa-paper-plane"></i></button>`;
            }
          });

          // ===== safe destroy existing table + fixedColumns =====
          if ($.fn.DataTable.isDataTable('.datatables-basic')) {
            // Try to destroy FixedColumns in several safe ways
            try {
              // 1) If we kept the instance in dt_fixedColumns and it has destroy()
              if (dt_fixedColumns && typeof dt_fixedColumns.destroy === 'function') {
                dt_fixedColumns.destroy();
              } else {
                // 2) Try to get FixedColumns from the existing DataTable API
                let existingTable = $('.datatables-basic').DataTable();
                if (existingTable && typeof existingTable.fixedColumns === 'function') {
                  let fc = existingTable.fixedColumns();
                  if (fc && typeof fc.destroy === 'function') {
                    fc.destroy();
                  }
                }
              }
            } catch (err) {
              console.warn('FixedColumns destroy error:', err);
            }

            // Destroy the DataTable instance safely
            try {
              let existingTable = $('.datatables-basic').DataTable();
              if (existingTable && typeof existingTable.destroy === 'function') {
                existingTable.destroy(true);
              }
            } catch (err) {
              console.warn('DataTable destroy error:', err);
            }

            // remove old DOM and recreate placeholder
            $('.datatables-basic').remove();
            // Recreate table with empty thead and tbody
            $('.card-datatable').append('<table class="datatables-basic table table-bordered" style="width:100%"><thead class="table-maritime"></thead><tbody></tbody></table>');
          }

          // Inisialisasi ulang
            dt_basic = $('.datatables-basic').DataTable({
            autoWidth: true,
            scrollX: true,
            data: payrolls,
            columns: columns,
            paging: false,
            searching: true,
            pageLength: -1,
            lengthMenu: [
              [-1],  // Only 'All'
              ['All']
            ],
            dom: 'Bfrtip',
            buttons: [
                {
                text: '{{ lang('Send All Slip') }}',
                className: 'btn btn-primary btn-sm',
                action: function (e, dt, node, config) {
                  Swal.fire({
                  icon: 'warning',
                  title: 'Send All Payment Slip',
                  text: 'Are you sure?',
                  showCancelButton: true,
                  confirmButtonText: 'Submit',
                  showLoaderOnConfirm: true,
                  preConfirm: () => {
                    const formData = new FormData();
                    formData.append('id', selectedPeriode);
                    formData.append('status', 7);
                    return fetch(apiUrl + '/periode-penggajian', {
                    method: 'POST',
                    headers: {
                      Authorization: 'Bearer ' + authorization,
                      'key': apiKey,
                    },
                    body: formData
                    })
                    .then(response => response.json())
                    .then(response => {
                    if (!response.success) {
                      throw new Error(response.message);
                    }
                    return response;
                    })
                    .catch(error => {
                    Swal.showValidationMessage(
                      `${error.message}`
                    );
                    });
                  },
                  allowOutsideClick: () => !Swal.isLoading()
                  }).then((result) => {
                  if (result.isConfirmed) {
                    Swal.fire({
                    icon: result.value.success ? 'success' : 'error',
                    title: result.value.success ? 'Success' : 'Failed',
                    text: result.value.message
                    });
                    loadPayrolls();
                  }
                  });
                }
                }
            ],
            select: {
              style: 'multi'
            },
            headerCallback: function (thead, data, start, end, display) {
              let $ths = $(thead).find('th');
              if ($ths.length > 0) {
                // misalnya highlight kolom terakhir
                $ths.eq($ths.length - 1).css({
                  "background-color": "#003B5C",
                  "color": "white"
                });
              }
            }
          });

          channel.bind('slip-gaji-event', function (data) {
            updateSignedRow(data);
          });

          function updateSignedRow(data) {
            if (!dt_basic) return;

            let rowIndex = dt_basic.rows().eq(0).filter(function (idx) {
              return dt_basic.row(idx).data().id == data.id;
            });

            if (rowIndex.length > 0) {
              let rowData = dt_basic.row(rowIndex[0]).data();
              rowData.url_pdf_signed = data.url_pdf_signed;
              rowData.status = data.status;
              rowData.status_display = data.status_display;
              dt_basic.row(rowIndex[0]).data(rowData).invalidate().draw(false);
            }
          }
        }
      });
    }
  })
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Tax').' & '.lang('Slip') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Sent Slip') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <div class="mb-2">
      <label class="form-label"></label>{{ lang('Select Period') }} <span class="text-danger">*</span></label>
      <select class="form-select" id="selectPeriode"></select>
    </div>
    <div class="button-group"></div>
    <div class="card-datatable pt-0">
      <table class="datatables-basic table table-bordered" style="width:100%">
        <thead class="table-maritime">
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

