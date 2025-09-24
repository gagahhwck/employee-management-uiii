@extends('layouts.layoutMaster')

@section('title', 'Management Payroll')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables/jquery.dataTables.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-responsive/datatables.responsive.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/datatables-buttons.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/jszip/jszip.js')}}"></script>
<script src="{{asset('assets/vendor/libs/pdfmake/pdfmake.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/buttons.html5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/buttons.print.js')}}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
<script>
$(document).ready(function(){
    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

    let dt_basic; // simpan instance datatable

    // 🔹 function load data dari API
    function loadPayrolls() {
      showLoading();
      $.ajax({
        url: apiUrl + '/periode-penggajian?include=penggajian,log_generate.failed_log_generates.employee&sort=id&order=desc&get_all=true',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
          const payrolls = response.data;
          console.log('Payrolls:', payrolls);
          hideLoading();

          if (!dt_basic) {
            // inisialisasi DataTable pertama kali
            dt_basic = $('#tablePayroll').DataTable({
              autoWidth: true,
              data: payrolls,
              columns: [
                {
                  data: 'id',
                  render: function (data, type, row) {
                      let disabled = row.status != 0 ? 'disabled' : '';
                      return `<input type="checkbox" class="row-check" value="${data}" data-status="${row.status}" ${disabled}>`;
                  },
                  orderable: false,
                  searchable: false
                },
                { data: 'periode'},
                {
                  data: 'penggajian',
                  render: function(data, type, row) {
                  return Array.isArray(data) ? data.length : 0;
                  }
                },
                {
                  data: 'log_generate',
                  render: function(data, type, row) {
                  if (Array.isArray(data) && data.length > 0 && Array.isArray(data[0].failed_log_generates)) {
                    return data[0].failed_log_generates.length;
                  }
                  return 0;
                  }
                },
                {
                  data: 'log_generate',
                  render: function(data, type, row) {
                  if (Array.isArray(data) && data.length > 0 && typeof data[0].total !== 'undefined') {
                    return data[0].total;
                  }
                  return '-';
                  }
                },
                { data: 'keterangan' },
                {
                  data: 'jadwal_pembayaran',
                  render: function(data, type) {
                    if (!data) return '';
                    if (type === 'display' || type === 'filter') {
                      const bulan = [
                        '', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                      ];
                      const parts = data.split('-');
                      if (parts.length === 3) {
                        return `${parseInt(parts[2], 10)} ${bulan[parseInt(parts[1], 10)]} ${parts[0]}`;
                      }
                    }
                    return data;
                  }
                },
                { data: 'status_display' },
                { data: null } // untuk actions
              ],
              columnDefs: [
                {
                  // Actions
                  targets: 8,
                  orderable: false,
                  searchable: false,
                  render: function (data, type, full) {
                    let periodeId = full.id;

                    return (
                      '<div class="d-inline-block">' +
                        '<a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">' +
                          '<i class="bx bx-dots-vertical-rounded"></i>' +
                        '</a>' +
                        '<ul class="dropdown-menu dropdown-menu-end m-0">' +
                          '<li><button class="btn dropdown-item duplicate-periode" data-prev_id="' + periodeId + '"><i class="text-black fa-solid fa-clone"></i> Duplicate</button></li>' +
                          '<li><a href="'+ baseUrl + '/penggajian/detail-payroll/'+ periodeId +'" class="dropdown-item"><i class="text-info fa-solid fa-circle-info"></i> Detail</a></li>' +
                          '<li><button class="btn dropdown-item remove-periode" data-id="' + periodeId + '"><i class="text-danger fa-solid fa-trash"></i> Delete</button></li>' +
                        '</ul>' +
                      '</div>'
                    );
                  }
                }
              ],
              order: [[0, 'desc']],
              dom: '<<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0">><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
              displayLength: 10,
              lengthMenu: [10, 25, 50, 75, 100],
              responsive: {
                details: {
                  display: $.fn.dataTable.Responsive.display.modal({
                    header: function (row) {
                      var data = row.data();
                      return 'Details of ' + data['fullname'];
                    }
                  }),
                  type: 'column',
                  renderer: function (api, rowIdx, columns) {
                    var data = $.map(columns, function (col) {
                      return col.title !== '' ?
                        '<tr data-dt-row="' + col.rowIndex + '" data-dt-column="' + col.columnIndex + '">' +
                          '<td>' + col.title + ':</td>' +
                          '<td>' + col.data + '</td>' +
                        '</tr>' : '';
                    }).join('');
                    return data ? $('<table class="table"/><tbody />').append(data) : false;
                  }
                }
              }
            });
          } else {
            // reload data kalau datatable sudah ada
            dt_basic.clear().rows.add(payrolls).draw();
          }
        },
        error: function(xhr, status, error) {
          hideLoading();
          console.error('Error fetching payrolls:', error);
        }
      });
    }

    // select all
    $('#checkAll').on('click', function () {
        $('.row-check').prop('checked', this.checked).trigger('change');
    });

    // kalau ada yg dipilih, tampilkan tombol delete
    $(document).on('change', '.row-check', function () {
        let checked = $('.row-check:checked').length;
        if (checked > 0) {
            $('#btnDelete').removeClass('d-none');
        } else {
            $('#btnDelete').addClass('d-none');
        }
    });

    $('#btnDelete').on('click', function () {
        let selected = $('.row-check:checked');

        // filter hanya yg status == 0
        let validIds = [];
        let invalidCount = 0;

        selected.each(function () {
            if ($(this).data('status') == 0) {
                validIds.push($(this).val());
            } else {
                invalidCount++;
            }
        });

        if (validIds.length === 0) {
            alert("Tidak ada periode dengan status Draft yang bisa dihapus!");
            return;
        }

        if (invalidCount > 0) {
            alert(`${invalidCount} periode tidak bisa dihapus karena sudah Locked.`);
        }

        if (!confirm(`Yakin hapus ${validIds.length} periode?`)) return;

        // kirim request ke API
        $.ajax({
            url: apiUrl + '/periode-penggajian/bulk-delete',
            method: 'POST',
            data: { ids: validIds },
            success: function (res) {
                alert("Data berhasil dihapus!");
                table.ajax.reload();
            },
            error: function (err) {
                alert("Gagal menghapus data!");
            }
        });
    });

    $(document).on("click", ".duplicate-periode", function () {
      let prevPeriodeId = $(this).data('prev_id');
      $('#prevId').val(prevPeriodeId);
      $('#duplicateModal').modal('show');
    });

    $(document).on("click", ".remove-periode", function () {
      let periodeId = $(this).data('id');
      Swal.fire({
        title: 'Are you sure?',
        text: "Do you really want to delete this periode?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
      }).then((result) => {
        if (result.isConfirmed) {
          showLoading();
          $.ajax({
        url: apiUrl + '/periode-penggajian/' + periodeId,
        type: 'DELETE',
        dataType: 'json',
        success: function(response) {
          hideLoading();
          if (response.success) {
            toastr.success(response.message || "Periode deleted successfully!");
            loadPayrolls();
          } else {
            toastr.error(response.message || "Failed to delete periode.");
          }
        },
        error: function(xhr, status, error) {
          hideLoading();
          toastr.error("Server error while deleting periode.");
        }
          });
        }
      });
    });

    $('#schedulePayroll').blur(function() {
      var trimmedSchedule = $(this).val().replace(/-/g, '').slice(0, 6);
      $('#periodePayroll').val(trimmedSchedule);
    });

    $(document).on("submit", "#formDuplicate", function (e) {
      e.preventDefault();
      const form = $(this);
      const formDataDuplicate = new FormData();
      let schedule = $('#schedulePayroll').val();
      let scheduleVarchar = schedule.toString();
      formDataDuplicate.append('periode', $('#periodePayroll').val());
      formDataDuplicate.append('jadwal_pembayaran', scheduleVarchar);
      formDataDuplicate.append('keterangan', $('#descPayroll').val() ?? "");
      formDataDuplicate.append('is_regular', 1);
      formDataDuplicate.append('status', 0);
      formDataDuplicate.append('_method', 'POST');
      showLoading();
      $.ajax({
          type: "POST",
          url: apiUrl +'/periode-penggajian/' + $('#prevId').val() + '/duplicate',
          data: formDataDuplicate,
          contentType: false,
          processData: false,
          success: function (res) {
              if (res.success === true) {
                // close modal
                $("#duplicateModal").modal("hide");
                hideLoading();

                // reload datatable
                loadPayrolls();

                toastr.success(res.message || "Duplicated successfully!");
              } else {
                  toastr.error(res.message || "Something went wrong!");
              }
          },
          error: function (xhr) {
              toastr.error("Server error!");
          }
      });
    });

    // pertama kali load
    loadPayrolls();
});
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Financial Employees') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Setup Payroll') }}</li>
  </ol>
</nav>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="card-title mb-0">{{ lang('Setup Payroll') }}</h5>
    <div>
      <a class="btn btn-sm btn-primary"href="{{ route('payroll.create-payroll') }}"><i class="fa-solid fa-plus"></i></a>
      <button id="btnDelete" class="btn btn-sm btn-danger d-none"><i class="fa-solid fa-trash"></i></button>
    </div>
  </div>
  <div class="card-datatable table-responsive pt-0">
    <table class="table table-bordered" id="tablePayroll">
      <thead class="table-maritime">
        <tr>
          <th>#</th>
          <th>{{ lang('Periode') }}</th>
          <th>{{ lang('Success').' '.lang('Generate') }}</th>
          <th>{{ lang('Failed').' '.lang('Generate') }}</th>
          <th>{{ lang('Total').' '.lang('Generate') }}</th>
          <th>{{ lang('Description') }}</th>
          <th>{{ lang('Created At') }}</th>
          <th>{{ lang('Status') }}</th>
          <th width="7%">{{ lang('Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>

<!-- Modal for duplicating period -->
<div class="modal fade" id="duplicateModal" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header align-items-baseline pt-2" style="margin-bottom: -10px;">
        <h5>{{ lang('Duplicate Periode') }}</h5>
      </div>
      <form id="formDuplicate">
        @csrf
        <input type="text" id="prevId" hidden>
        <div class="modal-body" style="padding-top: 0px;">
          <div class="row">
            <div class="col-md-6">
              <div>
                <label class="form-label">{{ lang('Periode') }}</label>
                <input class="form-control" type="text" name="periode" id="periodePayroll" placeholder="{{ lang('Periode') }}" readonly>
              </div>
            </div>
            <div class="col-md-6">
              <div>
                <label class="form-label"></label>{{ lang('Schedule') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="date" name="jadwal_pembayaran" id="schedulePayroll" placeholder="{{ lang('Periode') }}">
              </div>
            </div>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Description') }}</label>
            <input class="form-control" type="text" placeholder="{{ lang('Example').': Penggajian Januari 2024' }}" name="keterangan" id="descPayroll">
          </div>
          <div class="text-center">
            <button class="btn btn-sm btn-success" type="submit">{{ lang('Save') }}</button>
            <button type="button" class="btn btn-sm btn-light shadow-none" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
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
                  <h3>Process Generate Payroll</h3>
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
    <video src="{{ asset('logo/Loading-UIII.gif') }}" autoplay loop muted playsinline style="width:200px;object-fit:contain;" playbackRate="2"></video>
    <noscript>
      <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="200">
    </noscript>
  </div>
</div>
@endsection

