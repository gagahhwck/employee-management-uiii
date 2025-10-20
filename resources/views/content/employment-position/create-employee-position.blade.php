@extends('layouts.layoutMaster')

@section('title', lang('Employee Position Data'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
<script>
  $(document).ready(function() {
    const orgverid = @json(isset($orgverid) ? $orgverid : null);
    let currentPositionHistoryId = null;
    let currentPositionHistoryName = null;
    let selectedUsrId = null;
    let homebaseEvidanceFiles = [];

    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

    // ===================================== section select and change =====================================
    $('#employees').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/1353810d1a39470bf97548c0999801d0', // GetEmployeeActive
      callback: (response) => response.data.map(function (item) {
        return {
          id: item.userid,
          text: item.fullname
        };
      })
    }));

    $('#employees').on('change', function () {
      showLoading();
      selectedUsrId = $(this).val();

      $.get(apiUrl + '/1353810d1a39470bf97548c0999801d0/' + selectedUsrId, function (response) { // GetEmploymentStatusHistory
        if (response.data.length === 0) {
          // Handle no data case
          hideLoading();
          Swal.fire({
            position: "center",
            icon: "question",
            title: "{{ lang('Confirmation') }}",
            text: "{{ lang('This employee does not yet have professional data. Do you want to add your profession first to the employee status menu') }}?",
            showConfirmButton: true,
            showCancelButton: true,
            confirmButtonText: "{{ lang('OK') }}",
            cancelButtonText: "{{ lang('Cancel') }}",
            allowOutsideClick: false,
            confirmButtonColor: "#007bff",
            cancelButtonColor: "#dc3545"
          }).then((result) => {
            if (result.isConfirmed) {
              window.location.href = baseUrl + "/status-pegawai/kelola-status/detail-status-pegawai/" + selectedUsrId;
            } else {
              location.reload();
            }
          });
        } else {
          $.get(apiUrl + '/77a5b48a29591d1639eb4d02ed7fc07b/' + selectedUsrId, function (res) { // GetEmployee
            hideLoading();
            const emp = res.Data[0];
            console.log(emp);


            $('.position-delegation').removeClass('d-none');
            $('.expanded-card-trigger').removeClass('d-none');
            if (emp.positionname) {
              $('.structure-option-1').removeClass('d-none');
              $('.structure-option-2').addClass('d-none');
            } else {
              $('.structure-option-1').addClass('d-none');
              $('.structure-option-2').removeClass('d-none');
            }
            if (emp.stucturalpositionid) {
              $('#employee-list').removeClass('col-md-12');
              $('.structural-position').removeClass('d-none');
              $('.functional-academic').removeClass('disabled');
              $('.functional-employment').addClass('disabled');
            } else {
              $('#employee-list').addClass('col-md-12');
              $('.structural-position').addClass('d-none');
              $('.functional-academic').addClass('disabled');
              $('.functional-employment').removeClass('disabled');
            }

            $('#employeePositionHistory').attr('href', baseUrl + '/struktur-organisasi/kelola-posisi/sotk-pegawai/' + emp.identify_number);
            $('#employeePositionHistory').removeClass('disabled');
            $('#employee-classification').val(emp.employee_status);
            $('#employee-position').val(emp.positionname);
            $('#employee-work-location').val(emp.worklocationname);
            $('#employee-nrp').val(emp.identify_number);
            $('#structural-position').val(emp.stucturalpositionname);
            $('.employeeIdentify').val(selectedUsrId);
          });
        }
      });
    });

    $('#homebasePositionCategory').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/d707940521a9c64579d7c70d7bf5089b', // GetPositionCategory
      callback: (response) => response.data.map(function (item) {
        return {
          id: item.id,
          text: item.name
        };
      })
    }));

    $('#structuralPositionCategory').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/d707940521a9c64579d7c70d7bf5089b', // GetPositionCategory
      callback: (response) => response.data.map(function (item) {
        return {
          id: item.id,
          text: item.name
        };
      })
    }));

    $('#homebasePositionCategory').change(function () {
      $('#homebasePosition').select2(data_select2({
        placeholder: 'Select',
        url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e' + (orgverid != null ? '/' + orgverid : '') + '/0/' + $(this).val() + '/0/1', // GetPosition
        callback: (response) => response.data.map(function (item) {
          return {
            id: item.positionid,
            text: item.name,
            worklocationname: item.worklocationname
          };
        })
      }));
    });

    $('#structuralPositionCategory').change(function () {
      $('#structuralPosition').select2(data_select2({
        placeholder: 'Select',
        url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e' + (orgverid != null ? '/' + orgverid : '') + '/0/' + $(this).val() + '/0/1', // GetPosition
        callback: (response) => response.data.map(function (item) {
          return {
            id: item.positionid,
            text: item.name,
            worklocationname: item.worklocationname
          };
        })
      }));
    });

    $('#homebasePosition').on('select2:select', function (e) {
      let data = e.params.data;
      $('#homebaseWorkLocationName').val(data.worklocationname);
    });

    $('#structuralPosition').on('select2:select', function (e) {
      let data = e.params.data;
      $('#structuralWorkLocationName').val(data.worklocationname);
    });

    // EVIDANCE HOMEBASE TYPE
    $('#homebaseEvidenceType').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#homebaseEvidenceModal',
      url: apiUrl + '/9ceb82c25327fa265a4212fa4d07711e/2/0/4',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.docsubtypemappingid,
              text: item.docsubtypename,
          }
      })
    }));

    $('#delegationPositionType').select2(data_select2({
        placeholder: 'Select',
        url: apiUrl + '/bef29120a07c9c92cd0199599ae8f593',
        callback: (response) => response.data.map(function(item) {
            return {
                id: item.id,
                text: item.name + ' - ' + item.abbreviation,
            }
        })
      }));

      $('#delegationPositionCategory').select2(data_select2({
        placeholder: 'Select',
        url: apiUrl + '/d707940521a9c64579d7c70d7bf5089b/0/1',
        callback: (response) => response.data.map(function(item) {
            return {
                id: item.id,
                text: item.name,
            }
        })
      }));

      $('#delegationPositionCategory').change(function(){
        $('#delegationPosition').select2(data_select2({
          placeholder: 'Select',
          url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e' + (orgverid != null ? '/' + orgverid : '') + '/0/' + $(this).val() + '/0/1', // GetPosition
          callback: (response) => response.data.map(function(item) {
            return {
                id: item.positionid,
                text: item.name,
                worklocationname: item.worklocationname
            }
          })
        }));
      });

      $('#delegationPosition').change(function(){
        $('#delegationWorkLocationName').val($(this).select2("data")[0].worklocationname);
      });

    // ========== form ajax submit ==========
    function initEvidenceForm(formId, modalId) {
      $(`#${formId}`).on('submit', function (e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
          url: apiUrl + '/1706a7aaeeacd72074f364243a271dd9', // CreateHumanresourceDocumentPositionHistory
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false
        }).done(function (response) {
          window.docId = response.docid; // simpan sementara
          $(`#${modalId}`).modal('hide');
          Swal.fire({
            icon: 'success',
            title: response.message,
          });
        });
      });
    }

    function initPositionForm(formId, redirectUrl) {
      $(`#${formId}`).on('submit', function (e) {
        e.preventDefault();

        let formData = $(this).serialize();
        let homebaseStatus = $(`#${formId} input[name="homebasestatus"]`).val();
        showLoading();

        $.get(apiUrl + '/dc7f49463e40fc35a72fc6b606afa206/0/' + selectedUsrId, function (response) { // GetEmployeePositionHistoryCategory
          console.log(response);
          let activePosition = response.data.find(item => item.homebasestatus == homebaseStatus && item.activestatus == 1);
          console.log(activePosition);

          if (activePosition) {
            hideLoading();
            let currentPositionHistoryName = activePosition.positionname;
            let currentPositionHistoryId   = activePosition.positionhistoryid;

            Swal.fire({
              position: "center",
              icon: "question",
              title: "{{ lang('Confirmation') }}",
              text: "{{ lang('This employee currently has an active position:') }} " + currentPositionHistoryName + "{{ lang('. If you proceed, the position') }} '" + currentPositionHistoryName + "'{{ lang(' will be deactivated.') }}",
              showConfirmButton: true,
              showCancelButton: false,
              confirmButtonText: "{{ lang('OK') }}",
              allowOutsideClick: false,
              confirmButtonColor: "#007bff"
            }).then((result) => {
              showLoading();
              if (result.isConfirmed) {
                $.post(apiUrl + '/2a6c9948e4750924c0f8b37063f5b81d', { // UpdatePositionHistoryNonActivePosition
                  positionhistoryid: currentPositionHistoryId,
                  enddate: new Date().toISOString().slice(0, 10),
                  activestatus: 0
                }).done(() => createPosition(formData, redirectUrl))
                  .fail(() => hideLoading());
              }
            });
          } else {
            createPosition(formData, redirectUrl);
          }
        }).fail(() => hideLoading());
      });
    }

    function createPosition(data, redirectUrl) {
      $.post(apiUrl + '/8156e5d87e6526ec96b2f15fc1881917', data).done(function (response) { // CreatePositionHistory
        hideLoading();
        let positionHistoryId = response.positionhistoryid;

        if (window.docId) {
          $.post(apiUrl + '/fe2c95096b1913e64661a5add605dd70', { // CreatePositionHistoryDocument
            positionhistoryid: positionHistoryId,
            docid: window.docId
          }).always(hideLoading);
        } else {
          hideLoading();
        }

        Swal.fire({
          icon: "success",
          title: "{{ lang('Saved!') }}",
          text: response.message,
        }).then(() => {
          window.location.href = redirectUrl;
        });
      });
    }

    // Untuk Homebase
    initEvidenceForm("formHomebaseEvidence", "homebaseEvidenceModal");
    initPositionForm("formHomebase", baseUrl + "/struktur-organisasi/kelola-posisi");

    // Untuk Structural
    initEvidenceForm("formStructuralEvidence", "structuralEvidenceModal");
    initPositionForm("formStructural", baseUrl + "/struktur-organisasi/kelola-posisi");

    // Untuk Delegation
    // $('#formDelegation').on('submit', function(e){
    //   e.preventDefault();

    //   let formData = $(this).serialize();
    //   showLoading();

    //   $.get(apiUrl + '/dc7f49463e40fc35a72fc6b606afa206/0/' + selectedUsrId, function (response) {
    //     let activePosition = response.data.find(item =>
    //       item.homebasestatus == homebaseStatus && item.activestatus == 1
    //     );

    //     if (activePosition) {
    //       hideLoading();
    //       let currentPositionHistoryName = activePosition.positionname;
    //       let currentPositionHistoryId   = activePosition.positionhistoryid;

    //       Swal.fire({
    //         position: "center",
    //         icon: "question",
    //         title: "{{ lang('Confirmation') }}",
    //         text: "{{ lang('This employee currently has an active position:') }} "
    //               + currentPositionHistoryName
    //               + "{{ lang('. If you proceed, the position') }} '"
    //               + currentPositionHistoryName
    //               + "'{{ lang(' will be deactivated.') }}",
    //         showConfirmButton: true,
    //         showCancelButton: false,
    //         confirmButtonText: "{{ lang('OK') }}",
    //         allowOutsideClick: false,
    //         confirmButtonColor: "#007bff"
    //       }).then((result) => {
    //         if (result.isConfirmed) {
    //           showLoading();
    //           $.post(apiUrl + '/2a6c9948e4750924c0f8b37063f5b81d', {
    //             positionhistoryid: currentPositionHistoryId,
    //             enddate: new Date().toISOString().slice(0, 10),
    //             activestatus: 0
    //           }).done(() => {
    //             createDelegation(formData, baseUrl + '/struktur-organisasi/kelola-posisi');
    //           }).fail(() => hideLoading());
    //         }
    //       });
    //     } else {
    //       createDelegation(formData, baseUrl + '/struktur-organisasi/kelola-posisi');
    //     }
    //   }).fail(() => hideLoading());
    // });

    // function createDelegation(data, redirectUrl) {
    //   $.post(apiUrl + '/8156e5d87e6526ec96b2f15fc1881917', data).done(function (response) {
    //     hideLoading();
    //     let positionHistoryId = response.positionhistoryid;

    //     if (window.docId) {
    //       $.post(apiUrl + '/fe2c95096b1913e64661a5add605dd70', {
    //         positionhistoryid: positionHistoryId,
    //         docid: window.docId
    //       }).always(hideLoading);
    //     }

    //     Swal.fire({
    //       icon: "success",
    //       title: "{{ lang('Saved!') }}",
    //       text: response.message,
    //     }).then(() => {
    //       window.location.href = redirectUrl;
    //     });
    //   });
    // }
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
      <a href="javascript:void(0);">{{ lang('Organizational Structure') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('organizational-structure.struktur-organisasi') }}">{{ lang('Manage Employee Positions') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Employee Position Data') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
        <a class="btn btn-sm btn-secondary" href="{{ route('organizational-structure.struktur-organisasi') }}">{{ lang('Back') }}</a>
    </div>
    <div>
      <a class="btn btn-sm btn-primary disabled" id="employeePositionHistory" href="">{{ lang('View Employee Position History') }}</a>
    </div>
  </div>
  <div class="card-body">
    <div class="card">
      <div class="card-header border-bottom mb-3 pb-3">
        <h5 class="mb-0">{{ lang('Employee Data') }}</h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6 col-md-12" id="employee-list">
            <div class="mb-3">
              <label class="form-label">{{ lang('Employee Name') }} <span class="text-danger">*</span></label>
              <select class="form-select" id="employees"></select>
            </div>
          </div>
          <div class="structural-position col-md-6 d-none">
            <div class="mb-3">
              <label class="form-label">{{ lang('Structural Position') }} <span class="text-danger">*</span></label>
              <input class="form-control" type="text" id="structural-position" readonly>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">{{ lang('NRP') }}</label>
              <input type="text" class="form-control" id="employee-nrp" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Position') }}</label>
              <textarea class="form-control" id="employee-position" readonly></textarea>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">{{ lang('Employee Classification Details') }}</label>
              <input type="text" class="form-control" id="employee-classification" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Work Location') }}</label>
              <textarea class="form-control" id="employee-work-location" readonly></textarea>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card expanded-card-trigger d-none mt-4">
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#homebase">{{ lang('Homebase') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#structure">{{ lang('Structure Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link functional-academic" role="tab" data-bs-toggle="tab" data-bs-target="#functional-academic">{{ lang('Functional Academic Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link functional-employment" role="tab" data-bs-toggle="tab" data-bs-target="#functional">{{ lang('Functional Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#delegation">{{ lang('Delegation') }}</button>
        </li>
      </ul>
      <div class="tab-content">
        {{-- HOMEBASE --}}
        <div class="tab-pane fade show active" id="homebase" role="tabpanel">
          <form id="formHomebase" method="post">
            @csrf
            <input type="hidden" name="homebasestatus" value="1">
            <input type="hidden" name="activestatus" value="1">
            <input type="hidden" name="employeeidentitynumber" class="employeeIdentify">
            <div class="mb-3">
              <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
              <select class="form-select" id="homebasePositionCategory"></select>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Position') }} <span class="text-danger">*</span></label>
              <select class="form-select" id="homebasePosition" name="positionid"></select>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Work Location') }}</label>
              <input class="form-control" id="homebaseWorkLocationName" type="text" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
              <input class="form-control" type="date" name="startdate" id="homebaseStartdate" value="{{ date('Y-m-d') }}">
            </div>
            <div class="mb-3 d-flex justify-content-between">
              <label class="form-label align-content-center">{{ lang('Evidence Upload') }}</label>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#homebaseEvidenceModal" type="button">{{ lang('Add File') }}</button>
            </div>
            <div class="text-center">
              <button class="btn btn-sm btn-success" type="submit">{{ lang('Save') }}</button>
            </div>
          </form>
        </div>
        {{-- STRUCTURE POSITION --}}
        <div class="tab-pane fade" id="structure" role="tabpanel">
          <div class="structure-option-1">
            <form id="formStructural" method="post">
              @csrf
              <input type="hidden" name="homebasestatus" value="0">
              <input type="hidden" name="activestatus" value="1">
              <input type="hidden" name="employeeidentitynumber" class="employeeIdentify">
              <div class="mb-3">
                <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="structuralPositionCategory"></select>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Position') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="structuralPosition" name="positionid"></select>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Work Location') }}</label>
                <input class="form-control" type="text" id="structuralWorkLocationName" disabled>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="date" name="startdate" id="structuralStartdate" value="{{ date('Y-m-d') }}">
              </div>
              <div class="mb-3 d-flex justify-content-between">
                <label class="form-label align-content-center">{{ lang('Evidence Upload') }}</label>
                <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#structuralEvidanceModal" type="button">{{ lang('Add File') }}</button>
              </div>
              <div class="text-center">
                <button class="btn btn-sm btn-success" type="submit">{{ lang('Save') }}</button>
              </div>
            </form>
          </div>
          <div class="structure-option-2 badge bg-warning text-dark p-3 d-none">
            <h5>{{ lang('Attention') }}</h5>
            <p>{{ lang('This employee does not yet have original position data, please add the original position data first before adding the structural position data.') }}</p>
          </div>
        </div>
        {{-- FUNCTIONAL POSITION --}}
        <div class="tab-pane fade" id="functional-academic" role="tabpanel">
          @include('content.employment-position.navs.functional-academic')
        </div>
        {{-- FUNCTIONAL POSITION --}}
        <div class="tab-pane fade" id="functional" role="tabpanel">
          @include('content.employment-position.navs.functional')
        </div>
        {{-- DELEGATION --}}
        <div class="tab-pane fade" id="delegation" role="tabpanel">
          <form id="formDelegation" method="post">
            @csrf
            <div class="mb-3">
              <label class="form-label">{{ lang('Delegation Type') }} <span class="text-danger">*</span></label>
              <select class="form-select" id="delegationPositionType" name="positiontypeid"></select>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
              <select class="form-select" id="delegationPositionCategory"></select>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Position') }} <span class="text-danger">*</span></label>
              <select class="form-select" id="delegationPosition" name="positionid"></select>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Work Location') }}</label>
              <input class="form-control" type="text" id="delegationWorkLocationName" disabled>
            </div>
            <div class="d-inline-flex">
              <div class="mb-3 me-4">
                <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="date" name="startdate" id="delegationStartdate">
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('End Date') }}</label>
                <input class="form-control" type="date" name="enddate" id="delegationEnddate">
              </div>
            </div>
            <div class="mb-3 d-flex justify-content-between">
              <label class="form-label align-content-center">{{ lang('Evidence Upload') }}</label>
              <button class="btn btn-sm btn-success" id="evidance-delegation-btn" data-bs-toggle="modal" data-bs-target="#delegationEvidanceModal" type="button">add file</button>
            </div>
            <div class="text-center">
              <button class="btn btn-sm btn-success disabled" id="btn-add-delegation" type="submit">{{ lang('Save') }}</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- MODAL HOMEBASE EVIDENCE --}}
<div class="modal fade" id="homebaseEvidenceModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5>{{ lang('Add Homebase Evidence') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="formHomebaseEvidence">
          @csrf
          <div class="modal-body">
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Title') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="name" id="homebaseEvidanceTitle" placeholder="{{ lang('EVIDENCE TITLE') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Number') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="letternumber" id="homebaseEvidanceNumber" placeholder="{{ lang('EVIDENCE NUMBER') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Type') }} <span class="text-danger">*</span></label>
                  <select class="form-select" name="docsubtypemappingid" id="homebaseEvidenceType"></select>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Date') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="date" name="start_date" id="homebaseEvidanceDate" value="{{ date('Y-m-d') }}">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence') }} <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <input class="form-control" type="file" name="url" id="homebaseEvidanceFile">
                    <a class="btn btn-primary d-none" href="" id="homebaseEvidence" data-fancybox><i class="fa-solid fa-file"></i></a>
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Description') }}</label>
                  <textarea class="form-control" name="desc" id="homebaseEvidanceDesc"></textarea>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-sm btn-primary" type="submit">{{ lang('Submit') }}</button>
            <button type="button" class="btn btn-outline-dark btn-sm" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
          </div>
        </form>
      </div>
  </div>
</div>

{{-- MODAL STRUCTURAL EVIDENCE --}}
<div class="modal fade" id="structuralEvidenceModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5 id="title-homebase">{{ lang('Add Homebase') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="formStructuralEvidence">
          @csrf
          <div class="modal-body">
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Title') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="name" id="structuralEvidanceTitle" placeholder="{{ lang('EVIDENCE TITLE') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Number') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="letternumber" id="structuralEvidanceNumber" placeholder="{{ lang('EVIDENCE NUMBER') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Type') }} <span class="text-danger">*</span></label>
                  <select class="form-select" name="docsubtypemappingid" id="structuralEvidanceType"></select>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Date') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="date" name="start_date" id="structuralEvidanceDate" value="{{ date('Y-m-d') }}">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence') }} <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <input class="form-control" type="file" name="url" id="structuralEvidanceFile">
                    <a class="btn btn-primary d-none" href="" id="homebaseEvidence" data-fancybox><i class="fa-solid fa-file"></i></a>
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Description') }}</label>
                  <textarea class="form-control" name="desc" id="structuralEvidanceDesc"></textarea>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-sm btn-primary" type="submit">{{ lang('Submit') }}</button>
            <button type="button" class="btn btn-outline-dark btn-sm" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
          </div>
        </form>
      </div>
  </div>
</div>


{{-- FUNCTIONAL ACADEMIC EVIDANCE MODAL --}}
@include('content.employment-position.modals.functional-ac-evidance')

{{-- FUNCTIONAL EVIDANCE MODAL --}}
@include('content.employment-position.modals.functional-evidance')

{{-- STRUKTURAL EVIDANCE MODAL --}}
@include('content.employment-position.modals.struktural-evidance')

{{-- DELEGATION EVIDANCE MODAL --}}
@include('content.employment-position.modals.delegation-evidance')

<div id="loadingOverlay"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
  <div style="position:relative; top:40%;">
    <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="200">
  </div>
</div>

@endsection
