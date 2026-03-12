@extends('layouts/layoutMaster')

@section('title', 'Verify Payroll')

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
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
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

@section('page-script')
<script>
  $(document).ready(function () {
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
      url: "{{ config('api.payroll') }}" + '/periode-penggajian?include=penggajian&payroll&order=desc&sort=id',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.periode + (item.keterangan ? ' - ' + item.keterangan : `{{ lang('No Description') }}`),
        }
      })
    }));

    $('#selectPeriode').change(function() {
      const periodeId = $(this).val();
      selectedPeriode = periodeId ? periodeId : null;
      console.log(selectedPeriode);
      loadPayrolls();
    });

    function getMaxGajiColumns(payrolls) {
      let gajiMap = {};
      payrolls.forEach(row => {
        if (Array.isArray(row.gaji)) {
          row.gaji.forEach(g => {
            gajiMap[g.keterangan] = true;
          });
        }
      });
      return Object.keys(gajiMap);
    }

    // 🔹 function load data dari API
    function loadPayrolls() {
      showLoading();
      $.ajax({
        url: "{{ config('api.payroll') }}" + '/penggajian?' +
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
          const gajiColumns = getMaxGajiColumns(payrolls);

          // Cek apakah semua payroll status = 2
          let allApprove = payrolls.length > 0 && payrolls.every(p => p.status == 2);

            // Jika semua payroll sudah approve, tampilkan tombol approve periode di atas tabel
            if (allApprove) {
            // Hapus tombol sebelumnya jika ada
            $('#approvePeriodeBtn').remove();
            // Tambahkan tombol di atas datatable
            $('.card-datatable').prepend(`
              <div id="approvePeriodeBtn" class="mb-2 text-end">
              <button class="btn btn-success">
                <i class="fa fa-check"></i> Approve Payroll Period
              </button>
              <button class="btn btn-secondary" id="downloadExcelBtn">
                <i class="fa-solid fa-file-excel"></i> Download Excel
              </button>
              </div>
            `);

            $(document).off('click', '#downloadExcelBtn').on('click', '#downloadExcelBtn', function() {
              window.open('/export-excel-penggajian/' + selectedPeriode, '_blank');
            });

            // Handler tombol approve periode
            $(document).off('click', '#approvePeriodeBtn button').on('click', '#approvePeriodeBtn button', function() {
              Swal.fire({
              title: "Approve Payroll Period?",
              text: "All payrolls for this period have been approved. Do you want to approve the payroll period?",
              icon: "warning",
              showCancelButton: true,
              confirmButtonColor: "#3085d6",
              cancelButtonColor: "#d33",
              confirmButtonText: "Yes, Approve Period!"
              }).then((result) => {
              if (result.isConfirmed) {
                showLoading();
                $.ajax({
                url: "{{ config('api.payroll') }}" + '/review-periode/' + selectedPeriode,
                type: 'POST',
                success: function(res) {
                  hideLoading();
                  Swal.fire({
                  title: "Approved!",
                  text: "The payroll period has been approved.",
                  icon: "success"
                  });
                  location.href = '/'
                },
                error: function(res) {
                  hideLoading();
                  toastr.error(res.responseJSON?.message || 'Gagal approve periode penggajian');
                }
                });
              }
              });
            });
            } else {
            // Jika belum allApprove, pastikan tombol tidak tampil
            $('#approvePeriodeBtn').remove();
            }

          let columns = [];
            // Checkbox column for check all
            columns.push({
            data: 'id',
            title: `<input type="checkbox" id="checkAllPayrolls" />`,
            orderable: false,
            searchable: false,
            width: '30px',
            className: 'text-center',
            render: function (data, type, row) {
              return `<input type="checkbox" class="payroll-checkbox" value="${row.id}" />`;
            }
            });

            // Event for check all
            $(document).off('change', '#checkAllPayrolls').on('change', '#checkAllPayrolls', function() {
              const checked = $(this).is(':checked');
              $('.payroll-checkbox').prop('checked', checked);

              if (checked) {
                // Ambil semua id payroll yang dicentang
                let ids = $('.payroll-checkbox').map(function() { return $(this).val(); }).get();
                if (ids.length === 0) return;
                // Konfirmasi sebelum approve massal
                Swal.fire({
                  title: 'Approve All Payrolls?',
                  text: 'Semua payroll pada periode ini akan di-approve!',
                  icon: 'warning',
                  showCancelButton: true,
                  confirmButtonText: 'Approve All',
                  cancelButtonText: 'Cancel'
                }).then((result) => {
                  if (result.isConfirmed) {
                    let approved = 0, failed = 0;
                    let total = ids.length;
                    showLoading();
                    // Proses AJAX approve satu per satu (bisa dioptimasi ke batch jika API support)
                    let doApprove = function(idx) {
                      if (idx >= total) {
                        hideLoading();
                        toastr.success('Approve selesai: ' + approved + ' sukses, ' + failed + ' gagal');
                        loadPayrolls();
                        return;
                      }
                      let id = ids[idx];
                      $.ajax({
                        url: "{{ config('api.payroll') }}" + '/penggajian-verified',
                        type: 'POST',
                        data: {
                          periode_penggajian_id: selectedPeriode,
                          id: id,
                          status: 2
                        },
                        success: function(res) {
                          approved++;
                          doApprove(idx+1);
                        },
                        error: function() {
                          failed++;
                          doApprove(idx+1);
                        }
                      });
                    };
                    doApprove(0);
                  } else {
                    // Jika batal, uncheck semua
                    $('#checkAllPayrolls').prop('checked', false);
                    $('.payroll-checkbox').prop('checked', false);
                  }
                });
              }
            });
          columns.push({
            data: null,
            title: '{{ lang('Employee') }}',
            width: '240px',
            render: function (data, type, row) {
              let name = row.nama || '-';
              let gol = row.golongan || '-';
              let jab = row.jabatan || '-';
              let nrp = row.nrp || '-';
              let createdBy = row.created_by_name || '-';
              let verifiedBy = row.verified_by_name || '-';
              let updatedBy = row.updated_by_name || '-';
              let signedBy = row.signed_by_name || '-';
              let total = 0;
              (row.gaji || []).forEach(g => {
              let val = Math.floor(parseFloat(g.nominal || 0));
              if (g.tipe_gaji_id == 1) {
                total += val;
              } else if (g.tipe_gaji_id == 2) {
                total -= val;
              }
              });
              let totalRupiah = 'Rp ' + total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                // Compose PDF URL from env
                let awsEndpoint = '{{ env('AWS_ENDPOINT') }}';
                let awsBucket = '{{ env('AWS_BUCKET') }}';
                let urlPdf = row.url_pdf
                ? `<a href="${awsEndpoint}/${awsBucket}/${row.url_pdf}" data-fancybox data-caption="PDF" target="_blank">PDF</a>`
                : '-';

              // Modal trigger
              let modalId = `payroll-info-${row.id}`;
              let html = `
              <div style="min-width:220px;white-space:normal;">
                <a href="javascript:void(0);" class="fw-bold text-primary" data-bs-toggle="modal" data-bs-target="#${modalId}">
                ${name}
                </a>
                <span class="badge bg-success">${gol}</span><br>
                <small>${jab}</small>
              </div>
              <div class="modal fade" id="${modalId}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header">
                  <h5 class="modal-title">{{ lang('Payroll Detail') }}</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                  <table class="table table-sm">
                    <tr><th>{{ lang('Name') }}</th><td>${name}</td></tr>
                    <tr><th>{{ lang('NRP') }}</th><td>${nrp}</td></tr>
                    <tr><th>{{ lang('Position') }}</th><td>${jab}</td></tr>
                    <tr><th>{{ lang('Rank') }}</th><td>${gol}</td></tr>
                    <tr><th>{{ lang('Created By') }}</th><td>${createdBy}</td></tr>
                    <tr><th>{{ lang('Verified By') }}</th><td>${verifiedBy}</td></tr>
                    <tr><th>{{ lang('Updated By') }}</th><td>${updatedBy}</td></tr>
                    <tr><th>{{ lang('Signed By') }}</th><td>${signedBy}</td></tr>
                    <tr><th>{{ lang('Total Salary') }}</th><td>${totalRupiah}</td></tr>
                    <tr><th>{{ lang('Unsigned PDF') }}</th><td>${urlPdf}</td></tr>
                  </table>
                  </div>
                </div>
                </div>
              </div>
              `;
              return html;
            }
          });

          // Kolom gaji dinamis (berdasarkan keterangan)
          gajiColumns.forEach(ket => {
            columns.push({
              data: null,
              title: ket,
              width: '120px',
              render: function (data, type, row) {
                let gaji = (row.gaji || []).find(g => g.keterangan === ket);
                let nominal = gaji ? gaji.nominal : '0.00';
                let tipe = gaji ? gaji.tipe_gaji_id : '1';

                // Helper format rupiah
                function formatRupiahInput(angka) {
                  if (!angka) return '0';
                  let num = Math.floor(parseFloat(angka)); // pastikan angka bulat
                  return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                }
                function formatRupiah(angka) {
                  angka = angka || 0;
                  let num = Math.floor(parseFloat(angka));
                  return 'Rp ' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                }

                // Buat class unik
                function slug(str) {
                  return str.toLowerCase().replace(/[^a-z0-9]+/g, '-');
                }
                let classUnik = `input-gaji-${slug(ket)}-${row.id}`;

                if (tipe == '1') {
                  let val = nominal ? Math.floor(parseFloat(nominal)) : 0;
                  return `<span style="min-width:100px;display:inline-block;">${formatRupiah(nominal)}</span>`;
                } else {
                  return `<span style="min-width:100px;display:inline-block;">${formatRupiah(nominal)}</span>`;
                }
              }
            });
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

              return `<span style="font-weight:bold;">Rp ${total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")}</span>`;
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

          // Kolom Aksi
          columns.push({
            data: null,
            title: '{{ lang('Action') }}',
            orderable: false,
            width: '100px',
            render: function (data, type, row) {
              let status = row.status || 0;
              let disabled = status == 2 ? 'disabled' : '';

              return `
                <button
                  class="btn approve-payroll px-2"
                  data-id="${row.id}"
                  data-user="${row.user_id}"
                  data-periode="${row.periode_penggajian_id}"
                  data-bs-toggle="tooltip"
                  title="Approve"
                  ${disabled}>
                  <i class="text-success fa-solid fa-circle-check"></i>
                </button>
                <button
                  class="btn decline-payroll px-2"
                  data-id="${row.id}"
                  data-user="${row.user_id}"
                  data-periode="${row.periode_penggajian_id}"
                  data-bs-toggle="tooltip"
                  title="Decline"
                  ${disabled}>
                  <i class="text-danger fa-solid fa-circle-xmark"></i>
                </button>
              `;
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
            pageLength: -1, // Show all rows by default
            lengthMenu: [
              [-1],  // Only 'All'
              ['All']
            ],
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

          // Handler klik tombol ubah status
          $(document).off('click', '.approve-payroll').on('click', '.approve-payroll', function() {
            let id = $(this).data('id');
            let user = $(this).data('user');
            let periode = $(this).data('periode');

            $.ajax({
              url: "{{ config('api.payroll') }}" + '/penggajian-verified',
              type: 'POST',
              data: {
                periode_penggajian_id: selectedPeriode,
                id: id,
                status: 2
              },
              success: function(res) {
                toastr.success(res.message);
                loadPayrolls();
              },
              error: function() {
                toastr.error('Gagal update status payroll');
              }
            });
          });

          $(document).off('click', '.decline-payroll').on('click', '.decline-payroll', function() {
            let $btn = $(this);
            let row = dt_basic.row($btn.closest('tr')).data();
            let penggajianId = row.id;
            let userId = row.user_id;
            let periodeId = row.periode_penggajian_id;
            let verifiedBy = `{{ session('user')->username }}`;

            Swal.fire({
              title: 'Decline Payroll',
              html: `
                <div class="mb-2 text-start">
                  <label for="decline-reason" class="form-label">Reason for Decline <span class="text-danger">*</span></label>
                  <textarea id="decline-reason" class="form-control" rows="3" placeholder="Enter reason"></textarea>
                </div>
              `,
              showCancelButton: true,
              confirmButtonText: 'Submit',
              cancelButtonText: 'Cancel',
              preConfirm: () => {
                const reason = $('#decline-reason').val();
                if (!reason || reason.trim() === '') {
                  Swal.showValidationMessage('Reason is required');
                  return false;
                }
                return reason;
              }
            }).then((result) => {
              if (result.isConfirmed) {
                let reason = result.value;
                let formData = new FormData();
                formData.append('periode_penggajian_id', periodeId);
                formData.append('user_id', userId);
                formData.append('id', penggajianId);
                formData.append('reason', reason);
                formData.append('status', 3);

                showLoading();
                $.ajax({
                  url: "{{ config('api.payroll') }}" + '/penggajian',
                  type: 'POST',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(res) {
                    hideLoading();
                    toastr.success(res.message || 'Payroll declined successfully');
                    loadPayrolls();
                  },
                  error: function(xhr) {
                    hideLoading();
                    let msg = 'Failed to decline payroll';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                      msg = xhr.responseJSON.message;
                    }
                    toastr.error(msg);
                  }
                });
              }
            });
          });

          // 🔹 attach FixedColumns hanya sekali
          dt_fixedColumns = new $.fn.dataTable.FixedColumns(dt_basic, {
            leftColumns: 2
          });
        }
      });
    }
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
    <li class="breadcrumb-item active">{{ lang('Verify Payroll') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <div class="mb-2">
      <label class="form-label"></label>{{ lang('Select Period') }} <span class="text-danger">*</span></label>
      <select class="form-select" id="selectPeriode"></select>
    </div>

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
