@extends('layouts.layoutMaster')

@section('title', lang('Taxes'))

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
  let importGajiChannel = null;
  let importGajiChannelMode = null;
  let importGajiEventListener = null;
  let importGajiTimeout = null;
  let currentImportLogId = null;

  $(document).ready(function () {
    if (
      window.Echo &&
      window.Echo.connector &&
      window.Echo.connector.pusher &&
      typeof window.Echo.connector.pusher.subscribe === 'function'
    ) {
      importGajiChannel = window.Echo.connector.pusher.subscribe('import-gaji-channel');
      importGajiChannelMode = 'pusher';
    } else if (window.Echo && typeof window.Echo.channel === 'function') {
      importGajiChannel = window.Echo.channel('import-gaji-channel');
      importGajiChannelMode = 'echo';
    }

    function detachImportGajiListener() {
      if (!importGajiChannel || !importGajiEventListener) return;

      if (importGajiChannelMode === 'pusher' && typeof importGajiChannel.unbind === 'function') {
        importGajiChannel.unbind('import-gaji-event', importGajiEventListener);
      }

      if (importGajiChannelMode === 'echo' && typeof importGajiChannel.stopListening === 'function') {
        importGajiChannel.stopListening('.import-gaji-event');
      }

      importGajiEventListener = null;
    }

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
      url: "{{ config('api.payroll') }}" + '/periode-penggajian?include=penggajian&filters[status]=5',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.periode + (item.keterangan ? ' - ' + item.keterangan : `{{ lang('No Description') }}`),
        }
      })
    }));

    $('#selectPeriode').on('change', function () {
      selectedPeriode = $(this).val();
      if (selectedPeriode) {
      if ($('#btnImportTax').length === 0) {
        $('#button-here').prepend(`
        <div class="mb-3" id="taxActionButtons">
          <button type="button" class="btn btn-success me-2" id="btnImportTax">
          <i class="fa fa-upload"></i> {{ lang('Import Tax') }}
          </button>
          <button type="button" class="btn btn-secondary" id="btnResetTax">
          <i class="fa fa-undo"></i> {{ lang('Reset') }}
          </button>
        </div>
        `);
      }
      } else {
      $('#taxActionButtons').remove();
      }
    });

    // Import button handler
    $(document).off('click', '#btnImportTax').on('click', '#btnImportTax', function () {
      $('#periodePenggajianId').val(selectedPeriode);
      $('#importModal').modal('show');
    });

    $('#importTaxForm').submit(function(e){
      e.preventDefault();

      if (!importGajiChannel) {
        toastr.error('Real-time connection not available');
        return;
      }

      const form = $(this);
      const formData = new FormData();
      formData.append('periode_penggajian_id', $('#periodePenggajianId').val());
      if ($("#fileImport")[0].files.length > 0) {
        formData.append('file_import', ($("#fileImport")[0].files[0]));
      }

      detachImportGajiListener();

      if (importGajiTimeout) {
        clearTimeout(importGajiTimeout);
      }

      currentImportLogId = null;
      importGajiEventListener = function(data) {
        if (!data || !currentImportLogId) return;
        if (Number(data.id) !== Number(currentImportLogId)) return;

        let progress = 0;
        if (typeof data.progress_percent !== 'undefined') {
          progress = Number(data.progress_percent || 0);
        } else if (Number(data.total) > 0) {
          progress = (Number(data.jumlah || 0) / Number(data.total)) * 100;
        }

        progress = Math.max(0, Math.min(100, progress));
        $('#progress').css('width', progress + '%').attr('aria-valuenow', progress);

        if (Number(data.status) === 2) {
          if (importGajiTimeout) {
            clearTimeout(importGajiTimeout);
            importGajiTimeout = null;
          }

          detachImportGajiListener();

          $('#loadingModal').modal('hide');
          Swal.fire({
            position: "center",
            icon: "success",
            title: data.message || "{{ lang('Import tax data success') }}",
            showConfirmButton: false,
            timer: 1500
          });
          loadPayrolls();
          $('#taxActionButtons').remove();
          if ($('#button-here').find('#btnSubmitTax').length === 0) {
            if ($('#taxActionButtonsFixed').length === 0) {
              $('body').append(`
                <div id="taxActionButtonsFixed" style="position:fixed;bottom:32px;right:32px;z-index:9999;">
                  <button type="button" class="btn btn-primary" id="btnSubmitTax" data-id="${selectedPeriode}">
                    <i class="fa fa-paper-plane"></i> {{ lang('Submit') }}
                  </button>
                </div>
              `);
            }
          }

          currentImportLogId = null;
        }
      };

      if (importGajiChannelMode === 'pusher' && typeof importGajiChannel.bind === 'function') {
        importGajiChannel.bind('import-gaji-event', importGajiEventListener);
      } else if (importGajiChannelMode === 'echo' && typeof importGajiChannel.listen === 'function') {
        // For Laravel broadcastAs("import-gaji-event"), Echo usually needs dot-prefixed name.
        importGajiChannel.listen('.import-gaji-event', importGajiEventListener);
      }

      importGajiTimeout = setTimeout(() => {
        toastr.error('Import process timeout');
        detachImportGajiListener();
        currentImportLogId = null;
      }, 600000);

      loading();
      $('#importModal').modal('hide');
      $.ajax({
        url : "{{ config('api.payroll') }}" + '/import-gaji',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(res){
          Swal.close();
          currentImportLogId = res.log_import_gaji && res.log_import_gaji.id ? res.log_import_gaji.id : null;

          if (!currentImportLogId) {
            if (importGajiTimeout) {
              clearTimeout(importGajiTimeout);
              importGajiTimeout = null;
            }
            detachImportGajiListener();
            toastr.error('Log import not found from response');
            return;
          }

          $('#progress').css('width', '0%').attr('aria-valuenow', 0);
          $('#loadingModal').modal('show');
        },
        error: function(res){
          if (importGajiTimeout) {
            clearTimeout(importGajiTimeout);
            importGajiTimeout = null;
          }
          detachImportGajiListener();
          currentImportLogId = null;
          Swal.close();
          $.each((JSON.parse(res.responseText).data), function(i, e) {
            toastr.error(e);
            if (!$(form).find("[name='" + i + "']").hasClass('is-invalid')) {
              $(form).find("[name='" + i + "']").addClass('is-invalid');
              $(form).find("[name='" + i + "']").siblings('.invalid-feedback').html(e);
              if ($(form).find("[name='" + i + "']").is(':radio')) {
                  $(form).find("[name='" + i + "']").parent().parent()
                      .siblings(
                          '.invalid-feedback').html(e);
              }
              if ($(form).find("[name='" + i + "']").is(':checkbox')) {
                  $(form).find("[name='" + i + "']").parent().parent()
                      .siblings(
                          '.invalid-feedback').html(e);
              }
              if (focus) {
                  $(form).find("[name='" + i + "']").focus();
                  focus = false;
              }
            }
          });
        }
      });
    });

    $('#formDecline').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const formData = new FormData();
      formData.append('id', $('#periode_penggajian_id').val());
      formData.append('reason', $('#reasonDecline').val());
      loading();
      $('#DeclineModal').modal('hide');
      $.ajax({
        url:"{{ config('api.payroll') }}" + '/reset-periode/' + $('#periode_penggajian_id').val(),
        type:'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
          Swal.close();
          $('#selectPeriode').val(null).trigger('change');
          toastr.success(response.message);
        },
        error: function(xhr) {
          Swal.close();
          if (xhr.responseJSON && xhr.responseJSON.message) {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: xhr.responseJSON.message,
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: 'An error occurred while processing your request.',
            });
          }
        }
      })
    });

    $(document).on('click', '#btnSubmitTax', function(){
      console.log('Submit button clicked');
      const periodePenggajianId = $(this).data('id');
      Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, proceed!"
      }).then((result) => {
        if (result.isConfirmed) {
          $.ajax({
            url: "{{ config('api.payroll') }}" + '/send-reminder-sign_payslip/' + periodePenggajianId,
            type: 'POST',
            success: function(response){
              toastr.success(response.message);
              window.location.href = baseUrl;
            },
            error: function(response){
              toastr.error(JSON.parse(response.responseText).message);
            }
          })
        }
      });
    });

    $('#btnSubmitTax').click(function(){
      console.log('Submit button clicked');
      const periodePenggajianId = $(this).data('id');
      Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, proceed!"
      }).then((result) => {
        if (result.isConfirmed) {
          $.ajax({
            url: "{{ config('api.payroll') }}" + '/send-reminder-sign_payslip/' + periodePenggajianId,
            type: 'POST',
            success: function(response){
              toastr.success(response.message);
              window.location.href = baseUrl;
            },
            error: function(response){
              toastr.error(JSON.parse(response.responseText).message);
            }
          })
        }
      });
    });

    // Reset button handler
    $(document).off('click', '#btnResetTax').on('click', '#btnResetTax', function () {
      // Show DeclineModal instead of reset confirmation
      $('#periode_penggajian_id').val(selectedPeriode);
      $('#DeclineModal').modal('show');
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

          if (allApprove) {
            setInterval(function() {
              toastr.info('All payrolls for this period have been approved.');
              Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, Approve Period!"
              }).then((result) => {
                if (result.isConfirmed) {
                  $.ajax({
                    url: "{{ config('api.payroll') }}" + '/review-periode/' + selectedPeriode,
                    type: 'POST',
                    success: function(res) {
                      Swal.fire({
                        title: "Approved!",
                        text: "The payroll period has been approved.",
                        icon: "success"
                      });
                      location.reload();
                    },
                    error: function(res) {
                      toastr.error(JSON.parse(res.responseText).message || 'Gagal approve periode penggajian');
                    }
                  });
                }
              });
            }, 30000);
          }

          let columns = [];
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

                if (tipe == '2') {
                  // Value input tetap angka asli (tanpa format)
                  let val = nominal ? Math.floor(parseFloat(nominal)) : 0;
                  return `<div style="display:flex;flex-direction:column;align-items:flex-start;gap:2px;min-width:100px;">
                    <input
                      type="text"
                      class="form-control form-control-sm edit-gaji text-end"
                      value="${val}"
                      autocomplete="off"
                      data-id="${gaji ? gaji.id : ''}"
                      data-penggajian_id="${row.id}"
                      data-name="${ket}"
                      data-tipe_gaji_id="${tipe}"
                      data-persentase="${gaji ? gaji.persentase_gaji || 0 : 0}"
                      oninput="this.value=this.value.replace(/[^\\d]/g,'');">
                  </div>`;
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

          // 🔹 attach FixedColumns hanya sekali
          dt_fixedColumns = new $.fn.dataTable.FixedColumns(dt_basic, {
            leftColumns: 2
          });
        }
      });
    }

    // Edit Gaji nominal
    $(document).on('change', '.edit-gaji', function (e) {
      e.preventDefault();
      let input = $(this);

      const formData = new FormData();
      formData.append('id', input.data('id'));
      formData.append('penggajian_id', input.data('penggajian_id'));
      formData.append('nama', input.data('name'));
      formData.append('tipe_gaji_id', input.data('tipe_gaji_id'));
      formData.append('persentase_gaji', input.data('persentase'));
      formData.append('nominal', input.val().replace(/\./g, ''));

      $.ajax({
        url: "{{ config('api.payroll') }}" + '/gaji',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function (response) {
          toastr.success(response.message);

          let table = dt_basic; // instance utama
          let row = table.row(input.closest('tr'));
          let rowData = row.data();

          // update nominal di rowData
          let gaji = (rowData.gaji || []).find(g => g.keterangan === input.data('name'));
          if (gaji) {
            gaji.nominal = input.val().replace(/\./g, '');
          }

          // update preview kecil
          let displayVal = parseInt(input.val() || 0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
          input.closest("div").find("small.preview").text(displayVal);

          // hitung ulang total
          let total = 0;
          rowData.gaji.forEach(g => {
            let val = Math.floor(parseFloat(g.nominal || 0));
            if (g.tipe_gaji_id == 1) total += val;
            else if (g.tipe_gaji_id == 2) total -= val;
          });

          // update cell kolom Total
          table.cell(row, table.column('Total:name').index()).data(
            `<span style="font-weight:bold;">Rp ${total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")}</span>`
          ).draw(false);

          // sync ulang FixedColumns
          if (dt_fixedColumns && typeof dt_fixedColumns.relayout === 'function') {
            dt_fixedColumns.relayout();
          }
        },
        error: function (response) {
          toastr.error(JSON.parse(response.responseText).message);
        }
      });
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
      <a href="javascript:void(0);">{{ lang('Tax').' & '.lang('Slip') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Taxes') }}</li>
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
    <div id="button-here"></div>
  </div>
</div>


{{-- Import --}}
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form id="importTaxForm" method="post" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">{{ lang('Import').' '.lang('Tax') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="periodePenggajianId" name="periode_penggajian_id">
          <div class="col mb-3">
            <label class="form-label">{{ lang('File') }}</label>
            <input type="file" name="file_import" id="fileImport" class="form-control">
            <div class="invalid-feedback"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">{{ lang('Import') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>


<!-- Decline Modal -->
<div class="modal fade" id="DeclineModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <form id="formDecline" method="post">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">{{ lang('Reason').' '.lang('Decline') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="periode_penggajian_id" name="id">
          <div class="col mb-3">
            <label class="form-label">{{ lang('Reason') }} <span class="text-danger">*</span></label>
            <textarea class="form-control" name="reason" id="reasonDecline"></textarea>
            <div class="invalid-feedback"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">{{ lang('Close') }}</button>
          <button type="submit" class="btn btn-primary">{{ lang('Submit') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- modal loading with progress bar --}}
<div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content bg-body">
          <div class="modal-body">
              <div class="text-center mb-2">
                  <i class="fas fa-info-circle fa-5x text-info mb-3"></i>
                  <h3>Process Import Payroll</h3>
              </div>
              <div class="progress">
                  <div id="progress" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
          </div>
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

