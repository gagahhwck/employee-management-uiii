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
      let id       = $(this).data("id");
      let apiDetail = $(this).data("detail-api");
      let apiDoc    = $(this).data("doc-api") || "";
      let param     = $(this).data("param-api") || "";
      let type      = ($(this).attr("data-type") || "").toLowerCase();

      console.log(`Fetching detail for ID: ${id}, Param: ${param}, Type: ${type}, API Detail: ${apiDetail}`);

      let $modal = $("#employeeModal");
      $modal.modal("show");
      $modal.find(".modal-body").html("<div class='text-center text-muted'>Loading...</div>");

      // Fetch data utama
      $.get(param ? `${apiDetail}/${id}${param}` : `${apiDetail}/${id}`)
        .done(function (res) {
          const items = [].concat(res.Data || []); // pastikan array
          if (!items.length) {
            $modal.find(".modal-body").html("<div class='text-muted'>No data available</div>");
            return;
          }

          switch (type) {
            case "education":
              $.get(`${apiDoc}/${id}`)
                .done(function (docRes) {
                  const eduDocRes = [].concat(docRes.Data || []);
                  $modal.find(".modal-body").html(renderEducation(items, eduDocRes));
                })
                .fail(() => {
                  $modal.find(".modal-body").html("<div class='text-danger'>Failed to load documents</div>");
                });
              break;

            case "marital":
              $modal.find(".modal-body").html(renderMarital(items));
              break;

            case "bank":
              $modal.find(".modal-body").html(renderBank(items));
              break;

            case "family":
              $.get(`${apiDoc}/${id}`)
                .done(function (docRes) {
                  const famDocRes = [].concat(docRes.Data || []);
                  $modal.find(".modal-body").html(renderFamily(items, famDocRes));
                })
                .fail(() => {
                  $modal.find(".modal-body").html("<div class='text-danger'>Failed to load documents</div>");
                });
              break;

            default:
              $modal.find(".modal-body").html(`<pre>${JSON.stringify(items, null, 2)}</pre>`);
          }
        })
        .fail(function () {
          $modal.find(".modal-body").html("<div class='text-danger'>Failed to load data</div>");
        });
    });

    // ---------- RENDER FUNCTIONS ---------- //

    function renderEducation(items, eduDocRes) {
      return `
        <h6>Education History</h6>
        <div class="row g-3">
          ${items.map(e => {
            const eduDocs = eduDocRes.filter(d => d.education_id == e.education_history_id);

            return `
              <div class="col-12">
                <div class="card p-3 mb-3">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    ${e.approval_status == null
                      ? '<span class="badge bg-secondary">Pending</span>'
                      : (e.approval_status == 1
                          ? '<span class="badge bg-success">Approved</span>'
                          : '<span class="badge bg-danger">Declined</span>')}
                    <div>
                      <button class="btn btn-sm btn-success btn-approval"
                        data-id="${e.education_history_id}"
                        data-status="1"
                        data-api="/40efa6b2092e0a769d8692b400e47591"
                        data-type="education"
                        data-table="table-appr-education">
                        <i class="fa-solid fa-check"></i>
                      </button>
                      <button class="btn btn-sm btn-danger btn-approval"
                        data-id="${e.education_history_id}"
                        data-status="0"
                        data-api="/40efa6b2092e0a769d8692b400e47591"
                        data-type="education"
                        data-table="table-appr-education">
                        <i class="fa-solid fa-x"></i>
                      </button>
                    </div>
                  </div>

                  <div class="row mb-2">
                    <div class="col-md-3 fw-bold">Education Category</div>
                    <div class="col-md-3">${e.education_categories}</div>
                    <div class="col-md-3 fw-bold">Educational Institution</div>
                    <div class="col-md-3">${e.school_name}</div>
                  </div>

                  <div class="row mb-2">
                    <div class="col-md-3 fw-bold">Study Program</div>
                    <div class="col-md-3">${e.program_name}</div>
                    <div class="col-md-3 fw-bold">Final Score</div>
                    <div class="col-md-3">${e.final_score}</div>
                  </div>

                  <div class="row mb-2">
                    <div class="col-md-3 fw-bold">Start Date</div>
                    <div class="col-md-3">${formatDate(e.start_date)}</div>
                    <div class="col-md-3 fw-bold">End Date</div>
                    <div class="col-md-3">${formatDate(e.end_date)}</div>
                  </div>

                  <div class="row mb-2">
                    <div class="col-md-3 fw-bold">Academic Degree</div>
                    <div class="col-md-9">${e.academic_title || "-"}</div>
                  </div>

                  <div class="row mb-2">
                    <div class="col-md-3 fw-bold">Document</div>
                    <div class="col-md-9">
                      ${eduDocs.length
                        ? eduDocs.map(d => `
                            <a href="${d.url}" target="_blank" class="d-block mb-1">
                              <i class="fas fa-file-alt"></i> ${d.detail_name || "Document"}
                            </a>
                          `).join("")
                        : "<span class='text-muted'>No document available</span>"}
                    </div>
                  </div>
                </div>
              </div>
            `;
          }).join("")}
        </div>
      `;
    }

    function renderMarital(items) {
      return `
        <h6>Marital Detail</h6>
        <div class="row g-3">
          ${items.map(m => `
            <div class="col-12">
              <div class="card p-3 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  ${m.approvement_status == null
                    ? '<span class="badge bg-secondary">Pending</span>'
                    : (m.approvement_status == 1
                        ? '<span class="badge bg-success">Approved</span>'
                        : '<span class="badge bg-danger">Declined</span>')}
                  <div>
                    <button class="btn btn-sm btn-success btn-approval"
                      data-id="${m.employee_marital_id}"
                      data-status="1"
                      data-api="/9a8057936e47d8a04d1bc06055434212"
                      data-type="marital"
                      data-table="table-appr-marital">
                      <i class="fa-solid fa-check"></i>
                    </button>
                    <button class="btn btn-sm btn-danger btn-approval"
                      data-id="${m.employee_marital_id}"
                      data-status="0"
                      data-api="/9a8057936e47d8a04d1bc06055434212"
                      data-type="marital"
                      data-table="table-appr-marital">
                      <i class="fa-solid fa-x"></i>
                    </button>
                  </div>
                </div>

                <!-- Row 1 -->
                <div class="row mb-2">
                  <div class="col-md-3 fw-bold">Marital Status</div>
                  <div class="col-md-3">${m.marital_status || "-"}</div>
                  <div class="col-md-3 fw-bold">Spouse Name</div>
                  <div class="col-md-3">${m.spouse_name || "-"}</div>
                </div>

                <!-- Row 2 -->
                <div class="row mb-2">
                  <div class="col-md-3 fw-bold">Date</div>
                  <div class="col-md-3">
                    ${m.marital_status_time
                      ? formatDate(m.marital_status_time)
                      : "-"}
                  </div>
                </div>

                <!-- Row 3 (Document) -->
                <div class="row mb-2">
                  <div class="col-md-3 fw-bold">Document</div>
                  <div class="col-md-9">
                    ${m.document_url
                      ? `<a href="${m.document_url}" target="_blank">
                          <i class="fas fa-file-alt"></i> Document
                        </a>`
                      : "<span class='text-muted'>No document available</span>"}
                  </div>
                </div>
              </div>
            </div>
          `).join("")}
        </div>
      `;
    }

    function renderBank(items) {
      return `
        <h6>Bank Detail</h6>
        <div class="row g-3">
          ${items.map(b => `
            <div class="col-12">
              <div class="card p-3 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  ${b.approvement_status == null
                    ? '<span class="badge bg-secondary">Pending</span>'
                    : (b.approvement_status == 1
                        ? '<span class="badge bg-success">Approved</span>'
                        : '<span class="badge bg-danger">Declined</span>')}
                  <div>
                    <button class="btn btn-sm btn-success btn-approval"
                      data-id="${b.employee_bank_id}"
                      data-status="1"
                      data-api="/4f6a147213ad8e3368c9f049ca8bc024"
                      data-type="bank"
                      data-table="table-appr-bank">
                      <i class="fa-solid fa-check"></i>
                    </button>
                    <button class="btn btn-sm btn-danger btn-approval"
                      data-id="${b.employee_bank_id}"
                      data-status="0"
                      data-api="/4f6a147213ad8e3368c9f049ca8bc024"
                      data-type="bank"
                      data-table="table-appr-bank">
                      <i class="fa-solid fa-x"></i>
                    </button>
                  </div>
                </div>

                <!-- Row 1 -->
                <div class="row mb-2">
                  <div class="col-md-3 fw-bold">Bank Name</div>
                  <div class="col-md-3">${b.bank_name || "-"}</div>
                  <div class="col-md-3 fw-bold">Account Number</div>
                  <div class="col-md-3">${b.account_number || "-"}</div>
                </div>

                <!-- Row 2 -->
                <div class="row mb-2">
                  <div class="col-md-3 fw-bold">Owner Name</div>
                  <div class="col-md-3">${b.account_name || "-"}</div>
                  <div class="col-md-3 fw-bold">Is this the main account for institutional affairs?</div>
                  <div class="col-md-3">${b.main_priority_status ? "Yes" : "No"}</div>
                </div>
              </div>
            </div>
          `).join("")}
        </div>
      `;
    }

    function renderFamily(items, famDocRes) {
      return `
      <h6>Family Detail</h6>
      <div class="row g-3">
        ${items.map(f => {
            const famDocs = famDocRes.filter(d => d.family_id == f.employee_family_id);
            return `
              <div class="col-12">
                <div class="card p-3 mb-3">
                  <!-- Status & Action -->
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    ${f.status_persetujuan == null
                      ? '<span class="badge bg-secondary">Pending</span>'
                      : (f.status_persetujuan == 1
                          ? '<span class="badge bg-success">Approved</span>'
                          : '<span class="badge bg-danger">Declined</span>')}
                    <div>
                      <button class="btn btn-sm btn-success btn-approval"
                        data-id="${f.employee_family_id}"
                        data-status="1"
                        data-api="/221ba0ae06ab005525d6d078a6f306a1"
                        data-type="family"
                        data-table="table-appr-family">
                        <i class="fa-solid fa-check"></i>
                      </button>
                      <button class="btn btn-sm btn-danger btn-approval"
                        data-id="${f.employee_family_id}"
                        data-status="0"
                        data-api="/221ba0ae06ab005525d6d078a6f306a1"
                        data-type="family"
                        data-table="table-appr-family">
                        <i class="fa-solid fa-x"></i>
                      </button>
                    </div>
                  </div>

                  <!-- Row 1 -->
                  <div class="row mb-2">
                    <div class="col-md-3 fw-bold">Family Status</div>
                    <div class="col-md-3">${f.relations || "-"}</div>
                    <div class="col-md-3 fw-bold">Identity Card</div>
                    <div class="col-md-3">${f.identity_number || "-"}</div>
                  </div>

                  <!-- Row 2 -->
                  <div class="row mb-2">
                    <div class="col-md-3 fw-bold">Full Name</div>
                    <div class="col-md-3">${f.fullname_family || "-"}</div>
                    <div class="col-md-3 fw-bold">Birthplace</div>
                    <div class="col-md-3">${f.birth_place || "-"}</div>
                  </div>

                  <!-- Row 3 -->
                  <div class="row mb-2">
                    <div class="col-md-3 fw-bold">Date of Birth</div>
                    <div class="col-md-3">
                      ${f.birth_date
                        ? new Date(f.birth_date).toLocaleDateString("en-GB", { day: "2-digit", month: "long", year: "numeric" })
                        : "-"}
                    </div>
                    <div class="col-md-3 fw-bold">Gender</div>
                    <div class="col-md-3">${f.gender || "-"}</div>
                  </div>

                  <!-- Row 4 -->
                  <div class="row mb-2">
                    <div class="col-md-3 fw-bold">Age</div>
                    <div class="col-md-3">${f.usia || "-"}</div>
                    <div class="col-md-3 fw-bold">Living Status</div>
                    <div class="col-md-3">${f.living_status ? "ALIVE" : "DEAD"}</div>
                  </div>

                  <div class="row mb-2">
                    <div class="col-md-3 fw-bold">Document</div>
                    <div class="col-md-9">
                      ${famDocs.length ? famDocs.map(d =>
                      `<a href="${d.url}" target="_blank" class="d-block mb-1">
                          <i class="fas fa-file-alt"></i> ${d.detail_name || "Document"}
                        </a>
                      `).join("")
                      : "<span class='text-muted'>No document available</span>"}
                    </div>
                  </div>
                </div>
              </div>
            `;
          }).join("")}
      `;
    }

function formatDate(dateStr) {
  if (!dateStr) return "";
  return new Date(dateStr.replace(" ", "T"))
    .toLocaleDateString("en-GB", { day: "2-digit", month: "long", year: "numeric" });
}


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

      $.post("{{ config('api.ema') }}" + api, payload)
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
    loadApprovalData('#table-appr-education', "{{ config('api.ema') }}" + '/f86412702842aef491ddbe6614ba075a', "{{ config('api.ema') }}" + '/2e029f22248e8141d6cdb669198d51be','/0/0/0/null', "{{ config('api.ema') }}" + '/4d445686022c1896439b81fd6fb2a6c5', 'education');
    loadApprovalData('#table-appr-bank', "{{ config('api.ema') }}" + '/b0112fd8319adb32dd627a46f272eca9/0', "{{ config('api.ema') }}" + '/149662757a4ffa04448303b4b4715ede', null, null,  'bank');
    loadApprovalData('#table-appr-marital', "{{ config('api.ema') }}" + '/0a82b6c39cdebe530c570701b3276847', "{{ config('api.ema') }}" + '/ce615625f27ad8a56a45037ab2364141' , null, null, 'marital');
    loadApprovalData('#table-appr-family', "{{ config('api.ema') }}" + '/faf1eab46f1bca6cd4e5e301003a0196', "{{ config('api.ema') }}" + '/9a01bca1e20f48f736f8238943518334', '/0/null', "{{ config('api.ema') }}" + '/5e6349f1b583f0b529f1a466faca7175', 'family');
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
    <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="200">
  </div>
</div>

<!-- Employee Detail Modal -->
<div class="modal fade" id="employeeModal" tabindex="-1">
  <div class="modal-dialog modal-xl">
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
