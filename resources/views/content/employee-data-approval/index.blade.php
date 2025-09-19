@extends('layouts.layoutMaster')

@section('title', lang('Employee Data Approval'))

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
    let nullable = null;
    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

    // format datetime EMA
    function formatDateTime(dtString) {
      if (!dtString) return '';
      // coba parse jadi Date; kalau gagal, fallback ke potongan string tanpa ms
      try {
        const d = new Date(dtString.replace(' ', 'T'));
        if (!isNaN(d)) return d.toLocaleString(); // browser locale
      } catch (e) {}
      return (dtString.split('.')[0] || dtString);
    }

    // function reusable untuk inisialisasi DataTable
    function loadApprovalData(tableSelector, apiEndpoint, detailApiUrl, additionalParam, docApiUrl, type) {
      let dt_instance; // instance DataTable untuk tabel ini

      function fetchData() {
        showLoading();
        $.ajax({
          url: apiEndpoint,
          type: 'GET',
          dataType: 'json',
          success: function (response) {
            hideLoading();

            if (!$.fn.DataTable.isDataTable(tableSelector)) {
              dt_instance = $(tableSelector).DataTable({
                autoWidth: true,
                data: response.Data,
                columns: [
                  { data: 'identify_number' },
                  { data: 'employee_identity_number' },
                  { data: 'fullname' },
                  { data: 'maxdates' },
                  { data: 'sumofapprovaldoc' },
                  {
                    data: 'employee_identity_number',
                    orderable: false,
                    searchable: false,
                    render: function (data) {
                      return `<button class="btn btn-sm btn-detail" data-id="${data}" data-detail-api="${detailApiUrl}" data-param-api="${additionalParam}" data-doc-api="${docApiUrl}" data-type="${type}"><i class="fa-solid fa-list-ul"></i></button>`;
                    }
                  },
                ],
                order: [[5, 'desc']],
                displayLength: 10,
                lengthMenu: [10, 25, 50, 75, 100]
              });
            } else {
              // reload data
              dt_instance.clear().rows.add(response.Data).draw();
            }
          },
          error: function (xhr, status, error) {
            hideLoading();
            console.error('Error fetching employees:', error);
          }
        });
      }
      window[`reload_${tableSelector.replace('#','')}`] = fetchData; // buat fungsi reload global

      fetchData(); // panggil pertama kali
    }

    // Handler modal reusable
    $(document).on("click", ".btn-detail", function () {
        let id = $(this).data("id");
        let apiDetail = $(this).data("detail-api");
        let param = $(this).data("param-api") || "";
        let type = ($(this).attr("data-type") || "").toLowerCase();
        console.log(`Fetching detail for ID: ${id}, Param: ${param}, Type: ${type}, API Detail: ${apiDetail}`);


      let $modal = $("#employeeModal");
      $modal.modal("show");
      $modal.find(".modal-body").html("<div class='text-center text-muted'>Loading...</div>");

      // Hit API sesuai tombol yg diklik
      $.get(param ? (apiDetail + "/" + id + param) : (apiDetail + "/" + id))
      .done(function (res) {
        console.log("Detail response:", res);
        let html = "";
        const items = [].concat(res.Data || []); // pastikan array

        if (!items.length) {
          $modal.find(".modal-body").html("<div class='text-muted'>No data available</div>");
          return;
        }

        switch (type) {
          case 'education':
            html = `
              <h6>Education History</h6>
              <div class="row g-3">
                ${items.map(e => `
                  <div class="col-12">
                    <div class="card shadow-sm border">
                      <div class="card-body d-flex justify-content-between align-items-center">
                        <!-- Info bank di kiri -->
                        <div>
                          <p class="mb-1"><b>Education Category:</b> ${e.education_categories}</p>
                          <p class="mb-1"><b>Educational Institution:</b> ${e.school_name}</p>
                          <p class="mb-1"><b>Study Program:</b> ${e.program_name}</p>
                          <p class="mb-1"><b>Final Score:</b> ${e.final_score}</p>
                          <p class="mb-1"><b>Start Date:</b> ${e.start_date ? new Date(e.start_date.replace(' ', 'T')).toLocaleDateString('en-GB', { day: '2-digit', month: 'long', year: 'numeric' }) : ''}</p>
                          <p class="mb-1"><b>End Date:</b> ${e.end_date ? new Date(e.end_date.replace(' ', 'T')).toLocaleDateString('en-GB', { day: '2-digit', month: 'long', year: 'numeric' }) : ''}</p>
                          <p class="mb-1"><b>Academic Decree:</b> ${e.academic_title ? e.academic_title : ''}</p>
                        </div>

                        <!-- Tombol aksi di kanan -->
                        <div class="ms-3">
                          <button
                            class="btn btn-sm btn-success btn-approval"
                            data-id="${e.education_history_id}"
                            data-status="1"
                            data-api="/40efa6b2092e0a769d8692b400e47591"
                            data-type="education"
                            data-table="table-appr-education">
                            Approve
                          </button>
                          <button
                            class="btn btn-sm btn-danger btn-approval"
                            data-id="${e.education_history_id}"
                            data-status="0"
                            data-api="/40efa6b2092e0a769d8692b400e47591"
                            data-type="education"
                            data-table="table-appr-education">
                            Decline
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                `).join("")}
              </div>
            `;
            break;

          case "marital":
            html = `
              <h6>Marital Detail</h6>
              <div class="row g-3">
                ${items.map(m => `
                  <div class="col-12">
                    <div class="card shadow-sm border">
                      <div class="card-body d-flex justify-content-between align-items-center">
                        <!-- Info bank di kiri -->
                        <div>
                          <p class="mb-1"><b>Marital Status:</b> ${m.marital_status}</p>
                          <p class="mb-1"><b>Spouse Name:</b> ${m.spouse_name}</p>
                            <p class="mb-1"><b>Date:</b> ${m.marital_status_time ? new Date(m.marital_status_time.replace(' ', 'T')).toLocaleDateString('en-GB', { day: '2-digit', month: 'long', year: 'numeric' }) : ''}</p>
                            <p class="mb-0"><b>Document:</b>
                              ${m.document_url
                                ? `<a href="${m.document_url}" target="_blank"><i class="fas fa-file-alt"></i> Document</a>`
                                : 'Document not available'}
                            </p>
                        </div>

                        <!-- Tombol aksi di kanan -->
                        <div class="ms-3">
                          <button
                            class="btn btn-sm btn-success btn-approval"
                            data-id="${m.employee_marital_id}"
                            data-status="1"
                            data-api="/9a8057936e47d8a04d1bc06055434212"
                            data-type="marital"
                            data-table="table-appr-marital">
                            Approve
                          </button>
                          <button
                            class="btn btn-sm btn-danger btn-approval"
                            data-id="${m.employee_marital_id}"
                            data-status="0"
                            data-api="/9a8057936e47d8a04d1bc06055434212"
                            data-type="marital"
                            data-table="table-appr-marital">
                            Decline
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                `).join("")}
              </div>
            `;
            break;

          case "bank":
            html = `
              <h6>Bank Detail</h6>
              <div class="row g-3">
                ${items.map(b => `
                  <div class="col-12">
                    <div class="card shadow-sm border">
                      <div class="card-body d-flex justify-content-between align-items-center">
                        <!-- Info bank di kiri -->
                        <div>
                          <p class="mb-1"><b>Bank:</b> ${b.bank_name}</p>
                          <p class="mb-1"><b>Account Name:</b> ${b.account_name}</p>
                          <p class="mb-1"><b>Account Number:</b> ${b.account_number}</p>
                          <p class="mb-0"><b>Main Priority:</b> ${b.main_priority_status == 1 ? "Yes" : "No"}</p>
                        </div>

                        <!-- Tombol aksi di kanan -->
                        <div class="ms-3">
                          <button
                            class="btn btn-sm btn-success btn-approval"
                            data-id="${b.employee_bank_id}"
                            data-status="1"
                            data-api="/4f6a147213ad8e3368c9f049ca8bc024"
                            data-type="bank"
                            data-table="table-appr-bank">
                            Approve
                          </button>
                          <button
                            class="btn btn-sm btn-danger btn-approval"
                            data-id="${b.employee_bank_id}"
                            data-status="0"
                            data-api="/4f6a147213ad8e3368c9f049ca8bc024"
                            data-type="bank"
                            data-table="table-appr-bank">
                            Decline
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                `).join("")}
              </div>
            `;
            break;

          case "family":
            html = `
              <h6>Family Detail</h6>
              <ul>
                ${items.map(f => `
                  <li>
                    <b>Fullname:</b> ${f.fullname} <br>
                    <b>Relation:</b> ${f.relation || "-"} <br>
                    <b>Identity No:</b> ${f.identify_number}
                  </li>
                `).join("")}
              </ul>
            `;
            break;

          default:
            html = `<pre>${JSON.stringify(items, null, 2)}</pre>`;
        }

        $modal.find(".modal-body").html(html);
      })
      .fail(function () {
        $modal.find(".modal-body").html("<div class='text-danger'>Failed to load data</div>");
      });
    });

    $(document).on("click", ".btn-approval", function () {
      let $btn    = $(this);
      let id      = $btn.data("id");
      let status  = $btn.data("status");
      let api     = $btn.data("api");
      let tableId = $btn.data("table");
      let type    = $btn.data("type");

      let today = new Date().toISOString().slice(0, 10);

      let payload = {
        id: id,
        approvalstatus: status,
        approveddate: today,
        approvalcomment: "APPROVED"
      };

      console.log("Posting approval:", { tableId, api, type, payload });

      $.post(apiUrl + api, payload)
        .done(res => {
          toastr.success(res.Message || "Approval processed successfully");

          // Tutup modal
          $("#employeeModal").modal("hide");

          // Reload DataTable jika ada
          if (tableId) {
            console.log("Attempting to reload table:", tableId);
            let fn = window[`reload_${tableId}`];
            if (typeof fn === "function") {
              console.log("Reloading table:", tableId);
              fn(); // panggil fetchData ulang
            }
          }
        })
        .fail(err => {
          toastr.error(err.responseJSON?.Message || "Failed to process approval");
        });
    });

    // contoh pemanggilan untuk 4 datatable berbeda
    // id, api endpoint, api detail, tambahan param (jika perlu), api dokumen (jika perlu), type
    loadApprovalData('#table-appr-education', apiUrl + '/f86412702842aef491ddbe6614ba075a', apiUrl + '/2e029f22248e8141d6cdb669198d51be','/0/0/0/null', apiUrl + '/4d445686022c1896439b81fd6fb2a6c5', 'education');
    loadApprovalData('#table-appr-bank', apiUrl + '/b0112fd8319adb32dd627a46f272eca9/0', apiUrl + '/149662757a4ffa04448303b4b4715ede', null, null,  'bank');
    loadApprovalData('#table-appr-marital', apiUrl + '/0a82b6c39cdebe530c570701b3276847', apiUrl + '/ce615625f27ad8a56a45037ab2364141' , null, null, 'marital');
    loadApprovalData('#table-appr-family', apiUrl + '/faf1eab46f1bca6cd4e5e301003a0196', apiUrl + '/5e6349f1b583f0b529f1a466faca7175', null, null, 'family');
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
      <a href="javascript:void(0);">{{ lang('Employee Data') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('employee-data.approval') }}">{{ lang('Employee Data Approval') }}</a>
    </li>
  </ol>
</nav>

<div class="card">
  <div class="card-body">
    <div>
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#education-history">{{ lang('Education History') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#bank-account">{{ lang('Bank Account') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#marital-status">{{ lang('Marital Status') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#family-members">{{ lang('Family Member') }}</button>
        </li>
      </ul>
      <div class="tab-content px-0">
        <div class="tab-pane fade show active" id="education-history" role="tabpanel">
          <div class="card-datatable table-responsive pt-0">
            <table class="table table-bordered" id="table-appr-education">
              <thead class="table-maritime">
                <tr>
                  <th>NRP</th>
                  <th>{{ lang('Identity Card or Passport') }}</th>
                  <th>{{ lang('Employee Name') }}</th>
                  <th>{{ lang('Update Date') }}</th>
                  <th>{{ lang('Total Data That Can Be Processed') }}</th>
                  <th>{{ lang('Actions') }}</th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
        <div class="tab-pane fade" id="bank-account" role="tabpanel">
          <div class="card-datatable table-responsive pt-0">
            <table class="table table-bordered" id="table-appr-bank">
              <thead class="table-maritime">
                <tr>
                  <th>NRP</th>
                  <th>{{ lang('Identity Card or Passport') }}</th>
                  <th>{{ lang('Employee Name') }}</th>
                  <th>{{ lang('Update Date') }}</th>
                  <th>{{ lang('Total Data That Can Be Processed') }}</th>
                  <th>{{ lang('Actions') }}</th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
        <div class="tab-pane fade" id="marital-status" role="tabpanel">
          <div class="card-datatable table-responsive pt-0">
            <table class="table table-bordered" id="table-appr-marital">
              <thead class="table-maritime">
                <tr>
                  <th>NRP</th>
                  <th>{{ lang('Identity Card or Passport') }}</th>
                  <th>{{ lang('Employee Name') }}</th>
                  <th>{{ lang('Update Date') }}</th>
                  <th>{{ lang('Total Data That Can Be Processed') }}</th>
                  <th>{{ lang('Actions') }}</th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
        <div class="tab-pane fade" id="family-members" role="tabpanel">
          <div class="card-datatable table-responsive pt-0">
            <table class="table table-bordered" id="table-appr-family">
              <thead class="table-maritime">
                <tr>
                  <th>NRP</th>
                  <th>{{ lang('Identity Card or Passport') }}</th>
                  <th>{{ lang('Employee Name') }}</th>
                  <th>{{ lang('Update Date') }}</th>
                  <th>{{ lang('Total Data That Can Be Processed') }}</th>
                  <th>{{ lang('Actions') }}</th>
                </tr>
              </thead>
            </table>
          </div>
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
    <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="120">
  </div>
</div>

<!-- Employee Detail Modal -->
<div class="modal fade" id="employeeModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Employee Detail</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
      </div>
    </div>
  </div>
</div>
@endsection
