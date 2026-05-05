@extends('layouts.layoutMaster')
@section('title', lang('Detail Payroll'))


@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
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
  $(document).ready(function(){
    $.each($('.edit-gaji'), function (key, item) {
        new Cleave(item, {numeral: true, numeralDecimalMark: ',', delimiter: '.'});
    });

    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

    let periodeId = window.location.pathname.split('/').pop();
    let periodeStatus = @json($periode_penggajian->status);
    let dt_basic;
    let dt_fixedColumns;

    // Helper cari array gaji terbanyak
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
          '&filters[periode_penggajian_id]=' + periodeId +
          '&get_all=true',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
          hideLoading();
          const payrolls = response.data;
          const gajiColumns = getMaxGajiColumns(payrolls);
          console.log(payrolls);


          // Cek apakah semua payroll status = 1
          let allApprove = payrolls.length > 0 && payrolls.every(p => p.status == 1);
          let allVerify = payrolls.length > 0 && payrolls.every(p => p.status == 4);
          let disabled = periodeStatus === 0 ? '' : 'disabled';


          // Tombol approvePeriodeBtn selalu ada dari awal
          if ($('#approvePeriodeBtn').length === 0) {
            $('.periode-buttons').prepend(`
              <button id="approvePeriodeBtn" class="btn btn-primary btn-sm" disabled>
                <i class="fa-solid fa-check-double me-1"></i>
              </button>
            `);
          }
          // Enable/disable sesuai allApprove
          if (allApprove) {
            $('#approvePeriodeBtn').prop('disabled', false);
          } else {
            $('#approvePeriodeBtn').prop('disabled', true);
          }

          // if (allVerify) {
          //   console.log('All verified');
          //   // munculkan tombol download excel
          //   if ($('#downloadExcelBtn').length === 0) {
          //     $('.periode-buttons').append(`
          //     <button id="downloadExcelBtn" class="btn btn-sm btn-success">
          //       <i class="fa-solid fa-file-excel"></i>
          //     </button>
          //     `);
          //   }
          //   // handler klik tombol download excel
          //   $(document).off('click', '#downloadExcelBtn').on('click', '#downloadExcelBtn', function() {
          //     window.open('/export-excel-penggajian/' + periodeId, '_blank');
          //   });
          // } else {
          //   $('#downloadExcelBtn').remove();
          // }

          $('#downloadExcelBtn').click(function() {
            window.open('/export-excel-penggajian/' + periodeId, '_blank');
          });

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
              let createdBy = row.created_by_name || '-';
              let verifiedBy = row.verified_by_name || '-';
              let updatedBy = row.updated_by_name || '-';
              let signedBy = row.signed_by_name || '-';
              let status = row.status_display || '-';
              let reason = row.reason || '-';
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
                const endpoint = "{{ env('AWS_ENDPOINT') }}";
                const bucket   = "{{ env('AWS_BUCKET') }}";
                const fileUrl  = data.url_pdf_signed ? `${endpoint}/${bucket}/${data.url_pdf_signed}` : `${endpoint}/${bucket}/${data.url_pdf}`;
                const urlPdf = fileUrl ? `<a href="${fileUrl}" data-fancybox data-caption="PDF" target="_blank">PDF</a>` : '-';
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
                        <tr><th>{{ lang('Slip') }}</th><td>${urlPdf}</td></tr>
                        <tr>
                          <th>{{ lang('Status') }}</th>
                          <td>
                          ${status}
                          ${row.status == 3 ? ' - <span>' + reason + '</span>' : ''}
                          </td>
                        </tr>
                        <tr><th>{{ lang('Total Salary') }}</th><td>${totalRupiah}</td></tr>
                        <tr><th>{{ lang('Unsigned PDF') }}</th><td>${urlPdf}</td></tr>
                      </table>
                      </div>
                  </div>
                </div>
              </div>`;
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
                let disabled = (row.status == 0 || row.status == 3) ? '' : 'disabled';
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
                    oninput="this.value=this.value.replace(/[^\\d]/g,'');"
                    ${disabled}
                  >
                </div>`;

                // if (tipe == '1') {
                //   // Value input tetap angka asli (tanpa format)
                // } else {
                //   return `<span style="min-width:100px;display:inline-block;">${formatRupiah(nominal)}</span>`;
                // }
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
              let btnClass = status == 1 ? 'text-warning' : 'text-success';
              let btnIcon = status == 1 ? 'fa-solid fa-circle-check' : 'fa-solid fa-check';
              let disabled = status == 0 ? '' : 'disabled';

              return `
                <button
                  class="btn approve-payroll px-2"
                  data-id="${row.id}"
                  data-user="${row.user_id}"
                  data-periode="${row.periode_penggajian_id}">
                  <i class="${btnClass} ${btnIcon}"></i>
                </button>
                <button
                  class="btn text-danger delete-payroll px-2"
                  data-id="${row.id}"
                  data-bs-toggle="tooltip"
                  title="View Details"
                  ${disabled}>
                  <i class="fa-solid fa-trash"></i>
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
                // pass true to remove table elements from DOM if you want
                existingTable.destroy(true);
              }
            } catch (err) {
              console.warn('DataTable destroy error:', err);
            }

            // remove old DOM and recreate placeholder
            $('.datatables-basic').remove();
            // Recreate table with empty thead and tbody
            $('.card-datatable').append('<table class="datatables-basic table table-bordered" style="width:100%"><thead class="table-maritime"></thead><tbody></tbody></table>');

            // clear our references
            dt_basic = null;
            dt_fixedColumns = null;
          }


          // Inisialisasi ulang
          dt_basic = $('.datatables-basic').DataTable({
            autoWidth: true,
            scrollX: true,
            data: payrolls,
            columns: columns,
            pageLength: 10,
            lengthMenu: [
              [10, 20, 30, 40, 100, -1],  // -1 artinya 'All'
              [10, 20, 30, 40, 100, 'All']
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
            showLoading();
            $.ajax({
              url: "{{ config('api.payroll') }}" + '/penggajian',
              type: 'POST',
              data: {
                id: id,
                periode_penggajian_id: periode,
                user_id: user,
                status: 1
              },
              success: function(res) {
                hideLoading();
                toastr.success(res.message);
                loadPayrolls(); // reload datatable
              },
              error: function() {
                hideLoading();
                toastr.error('Gagal update status payroll');
              }
            });
          });

          $(document).off('click', '.delete-payroll').on('click', '.delete-payroll', function() {
            let id = $(this).data('id');
            Swal.fire({
              title: 'Are you sure?',
              text: "This action cannot be undone!",
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#d33',
              cancelButtonColor: '#3085d6',
              confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
              if (result.isConfirmed) {
                showLoading();
                $.ajax({
                  url: "{{ config('api.payroll') }}" + '/penggajian/' + id,
                  type: 'DELETE',
                  success: function(res) {
                    hideLoading();
                    toastr.success(res.message);
                    loadPayrolls();
                  },
                  error: function() {
                    hideLoading();
                    toastr.error('Gagal delete payroll');
                  }
                });
              }
            })
          });


          // 🔹 attach FixedColumns hanya sekali
          dt_fixedColumns = new $.fn.dataTable.FixedColumns(dt_basic, {
            leftColumns: 1,
            rightColumns: 1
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

    // Approve Periode Penggajian
    $(document).off('click', '#approvePeriodeBtn').on('click', '#approvePeriodeBtn', function() {
      $.ajax({
        url: "{{ config('api.payroll') }}" + '/periode-penggajian',
        type: 'POST',
        data: {
          id: periodeId,
          status: 1
        },
        success: function(res) {
          toastr.success(res.message);
          location.reload();
        },
        error: function(res) {
          toastr.error(JSON.parse(res.responseText).message || 'Gagal approve periode penggajian');
        }
      });
    });

    loadPayrolls();

    $('.add-employee').click(function(){
      $('#nonEmployment').modal('show');
      $('.id-periode').val($(this).data('id_periode'));
      $('#employmentNrp').val('');
      $('#employmentFullname').val('');
      $('#employmentEmail').val('');
      $('#employmentRank').html('');
      $('#employmentPosition').html('');
      $('#employmentBankName').html('');
      $('#employmentAccountNumber').val('');
    });

    $('.import-paycut').click(function(){
      $('#paycutImportModal').modal('show');
    });

    $('#employmentRank').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: "#nonEmployment",
      url: "{{ config('api.ema') }}" + '/06142ac7337f51ef376672a4ffc45338/0/0/1',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.rankgroup,
              text: item.rankgroup + ' - ' + item.rankname,
          }
      })
    }));

    $('#employmentPositionCategory').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: "#nonEmployment",
      url: "{{ config('api.ema') }}" + '/d707940521a9c64579d7c70d7bf5089b',
      callback: (response) => response.data.map(function(item) {
        return {
          id: item.id,
          text: item.name,
        }
      })
    }));

    $("#employmentPositionCategory").change(function () {
      $('#employmentPosition').select2(data_select2({
        placeholder: 'Select',
        dropdownParent: "#nonEmployment",
        url: "{{ config('api.ema') }}" + '/3dc0984f96abc8947f046c225c87e47e/0/0/' + $(this).val(),
        callback: (response) => response.data.map(function(item) {
          return {
            id: item.name,
            text: item.name,
          }
        })
      }));
    });

    $('#employmentBankName').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: "#nonEmployment",
      url: "{{ config('api.ema') }}" + '/4f3a695ae6b42be415e9ffea41fa59a0',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item.bankname,
              text: item.bankname,
          }
      })
    }));

    $('#employeeLists').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: "#periodeEmployeeModal",
      url: "{{ config('api.ema') }}" + '/employees?active_status=1',
      callback: (response) => response.data.map(function(item) {
          return {
            id: item.identity_card_number,
            text: item.fullname,
          }
      })
    }));

    $('#formPeriode').submit(function(e){
      e.preventDefault();
      if($('#employeeLists').val().length == 0 || $('#jadwal_pembayaran').val() == '') {
        Swal.fire({
          icon: "error",
          title: "Error",
          text: "Please fill all required fields",
          showConfirmButton: false,
          timer: 1500
        });
      } else {
        const form = $(this);
        const formDataPeriode = new FormData();
        let schedule = $('#jadwal_pembayaran').val();
        let scheduleVarchar = schedule.toString();
        formDataPeriode.append('periode', $('#jadwal_pembayaran').val());
        formDataPeriode.append('jadwal_pembayaran', scheduleVarchar);
        formDataPeriode.append('keterangan', $('#keterangan').val());
        formDataPeriode.append('id', $('#periodeId').val());
        let employeeList = $('#employeeLists').val();
        employeeList.forEach(function(item){
          formDataPeriode.append('identity_card_number[]', item);
        });
        formDataPeriode.append('is_regular', 1);
        formDataPeriode.append('status', 0);
        formDataPeriode.append('_method', 'POST');
        loading();
        $.ajax({
          url: "{{ config('api.payroll') }}" + '/generate-payroll',
          type: 'POST',
          data: formDataPeriode,
          contentType: false,
          processData: false,
          success: function(response){
            Swal.close();
            $('#periodeModal').modal('hide');
            $('#loadingModal').modal('show');
            progress(response.log_generate.id);
          },
          error: function(res){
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
        })
      }
    });

    function progress(id) {
      $.ajax({
        url: "{{ config('api.payroll') }}" + '/log-generate/'+ id,
        type: 'GET',
        success: function(response){
          console.log('response:' + response.data);
          console.log('ini jumlah: ' + response.data.jumlah);
          console.log('ini total:' + response.data.total);
          $('#progress').css('width', ((response.data.jumlah / response.data.total) * 100) + '%');
          if (response.data.status == 1 || response.data.status == 0) {
            progress(id);
          } else {
            $('#loadingModal').modal('hide');
            Swal.fire({
              position: "center",
              icon: "success",
              title: "Generate payroll success",
              showConfirmButton: false,
              timer: 1500
            });
            location.reload();
          }
        }
      });
    }

    $('#form-employment').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const formEmployment = new FormData();
      formEmployment.append('nrp', $('#employmentNrp').val() ?? '');
      formEmployment.append('nama', $('#employmentFullname').val());
      formEmployment.append('user_id', $('#employmentEmail').val());
      formEmployment.append('golongan', $('#employmentRank').val().split('Gol, '));
      formEmployment.append('jabatan', $('#employmentPosition').val());
      formEmployment.append('bank', $('#employmentBankName').val());
      formEmployment.append('no_rekening', $('#employmentAccountNumber').val());
      formEmployment.append('periode_penggajian_id', $('.id-periode').val());
      Swal.fire({
        title: 'Please Wait !',
        html: 'Processing...',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
            Swal.showLoading();
        },
      });
      $.ajax({
        url: "{{ config('api.payroll') }}" + "/penggajian",
        type: 'POST',
        data: formEmployment,
        contentType: false,
        processData: false,
        success: function(response) {
          Swal.close();
          Swal.fire({
            icon: "success",
            title: "Success",
            text: response.message,
            showConfirmButton: false,
            timer: 1500
          });
          $('#nonEmployment').modal('hide');
          location.reload();
        },
        error: function(response) {
          Swal.close();
          Swal.fire({
            icon: "error",
            title: "Error",
            text: JSON.parse(response.responseText).message,
            showConfirmButton: false,
            timer: 1500
          });
          $.each((JSON.parse(response.responseText).data), function(i, e) {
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
      <a href="javascript:void(0);">{{ lang('Payroll Data') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('payroll.setup-payroll') }}">{{ lang('Setup Payroll') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Detail Payroll') }}</li>
  </ol>
</nav>
<div class="card mb-3">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <h5 class="card-title">{{ lang('Detail Payroll ') . date('F Y', strtotime($periode_penggajian->jadwal_pembayaran)) }}</h5>
    </div>
    <div class="periode-buttons">
      <button class="btn btn-outline-primary btn-sm add-periode-employees" data-bs-toggle="modal" data-bs-target="#periodeEmployeeModal"><i class="fa-solid fa-user-plus"></i></button>
      <button class="btn btn-sm btn-secondary add-employee" data-id_periode="{{ $periode_penggajian->id }}" data-bs-toggle="tooltip" title="Untuk Non Pegawai UIII"><i class="fa-solid fa-users-slash"></i></button>
      <button id="downloadExcelBtn" class="btn btn-sm btn-success"><i class="fa-solid fa-file-excel"></i></button>
    </div>
  </div>
  <div class="card-body">
    <table>
      <tr>
        <td width="100px">{{ lang('Periode') }}</td>
        <td width="15px">:</td>
        <td>{{ date('F Y', strtotime($periode_penggajian->jadwal_pembayaran)) }}</td>
      </tr>
      <tr>
        <td width="100px">{{ lang('Schedule') }}</td>
        <td width="15px">:</td>
        <td>{{ date('d F Y', strtotime($periode_penggajian->jadwal_pembayaran)) }}</td>
      </tr>
      <tr>
        <td width="100px">{{ lang('Description') }}</td>
        <td width="15px">:</td>
        <td>{{ $periode_penggajian->keterangan }}</td>
      </tr>
      <tr>
        <td width="100px">{{ lang('Status') }}</td>
        <td width="15px">:</td>
        <td>{!! $periode_penggajian->status_display !!}</td>
      </tr>
    </table>
    @if (count($periode_penggajian->history_declines) > 0)
    <div class="accordion my-2 accordion-header-primary border-1" id="accordionStyle1">
      <div class="accordion-item card border-danger border-1">
        <h2 class="accordion-header">
          <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionStyle1-2" aria-expanded="false">
            {{ lang('Decline Histories') }}
          </button>
        </h2>
        <div id="accordionStyle1-2" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
          <div class="accordion-body table-responsive pb-0 px-0">
            <table class="table table-bordered">
              <thead class="table-maritime text-center">
                <tr>
                  <th>{{ lang('Reason') }}</th>
                  <th>{{ lang('Created By') }}</th>
                  <th>{{ lang('Created At') }}</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($periode_penggajian->history_declines as $history)
                <tr>
                  <td>{{ $history->reason }}</td>
                  <td>{{ $history->create_by->mapping_employee_user->employee->fullname }}</td>
                  <td>{{ date('d M Y', strtotime($history->created_at)) }}</td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    @endif
    <div class="card-datatable pt-0">
      <table class="datatables-basic table table-bordered" style="width:100%">
        <thead class="table-maritime">
        </thead>
      </table>
    </div>
  </div>
</div>

@foreach ($periode_penggajian->log_generate as $log_generate)
<div class="accordion mt-3" id="accordionExample">
  <div class="card accordion-item">
    <h2 class="accordion-header" id="headingTwo">
      <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordion{{ $log_generate->id }}" aria-expanded="false" aria-controls="accordion{{ $log_generate->id }}">
        {{ lang('Log Generate').' '.lang('Periode').' '.date('F Y', strtotime($log_generate->created_at)).' - '.lang('Attempt').' '.($loop->index + 1).' - '.lang('Total').' '.count($log_generate->failed_log_generates).' '.lang('Failed').' '.lang('Generates') }}
      </button>
    </h2>
    <div id="accordion{{ $log_generate->id }}" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>{{ lang('No') }}</th>
                <th>{{ lang('Employee') }}</th>
                <th>{{ lang('Reason') }}</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($log_generate->failed_log_generates as $failed_data)
              <tr>
                <td>{{ no($log_generate->failed_log_generates, $loop) }}</td>
                <td>
                  <div class="d-flex align-items-center">
                    <div>
                      <a href="{{ route('data-pegawai.edit', $failed_data->employee->identity_card_number) }}" target="_blank">
                        {{ $failed_data->employee->fullname }}<br>
                        <span class="text-muted" style="">{{ $failed_data->employee?->employment_status_history?->employee_identify_number ?? '' }}</span><br>
                        <span class="text-muted" style="font-size: 12px">{{ ucwords(strtolower($failed_data->employee?->position_history?->position?->detail_name ?? 'No Data')) }}</span>
                      </a>
                    </div>
                  </div>
                </td>
                <td><span data-bs-toggle="tooltip" title="Pastikan data seperti email institusi, jabatan, golongan, nrp sudah sesuai">{{ $failed_data->reason }}</span></td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endforeach

@include('content.payroll.modals.non-employment')

<div class="modal fade" id="periodeEmployeeModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-periode">{{ lang('Add Bulk Employees in Periode') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formPeriode">
        @csrf
        <div class="modal-body">
          <input type="hidden" name="id" id="periodeId" value="{{ $periode_penggajian->id }}">
          <div class="mb-3">
            <label class="form-label">{{ lang('Periode') }}</label>
            <input class="form-control" type="text" name="periode" id="periode" value="{{ $periode_penggajian->periode }}" placeholder="{{ lang('Periode') }}" readonly>
          </div>
          <div class="mb-3">
            <label class="form-label"></label>{{ lang('Schedule') }}</label>
            <input class="form-control" type="date" name="jadwal_pembayaran" id="jadwal_pembayaran" value="{{ $periode_penggajian->jadwal_pembayaran }}" placeholder="{{ lang('Schedule') }}" readonly>
          </div>
          <div class="mb-3">
            <label class="form-label"></label>{{ lang('Description') }}</label>
            <textarea class="form-control" name="keterangan" id="keterangan" disabled>{!! $periode_penggajian->keterangan !!}</textarea>
          </div>
          <div class="mb-3">
            <label class="form-label"></label>{{ lang('Employees') }} <span class="text-danger">*</span></label>
            <select class="form-control" name="user_id" id="employeeLists" multiple></select>
          </div>
          <div class="text-center">
            <button class="btn btn-primary" type="submit">Add</button>
          </div>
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
                    <h3>Process Add Bulk Employees</h3>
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
