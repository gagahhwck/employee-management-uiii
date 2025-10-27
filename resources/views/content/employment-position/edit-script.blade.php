<script>
  // =============== LOADING OVERLAY ===============
  function showLoading() {
    $('#loadingOverlay').fadeIn(200);
  }

  function hideLoading() {
    $('#loadingOverlay').fadeOut(200);
  }

  $(document).ready(function(){
    // =============== VARIABLE GLOBAL ===============
    const userid = @json($userid);
    const months = {
      'januari': 1, 'februari': 2, 'maret': 3, 'april': 4, 'mei': 5, 'juni': 6,
      'juli': 7, 'agustus': 8, 'september': 9, 'oktober': 10, 'november': 11, 'desember': 12,
      'january': 1, 'february': 2, 'march': 3, 'april': 4, 'may': 5, 'june': 6,
      'july': 7, 'august': 8, 'september': 9, 'october': 10, 'november': 11, 'december': 12,
      'apr': 4
    };
    let orgverid = null;
    let currentDisabledButton = null;

    // =============== FUNCTION ORGANIZATION STRUCTURE ACTIVE ===============
    function fetchOrgVerId() {
      return new Promise((resolve, reject) => {
        $.get("{{ config('api.ema') }}" + '/4c76e10c981326a6fa92231afd15d068/0/1', function(response) { // GetOrganizationalStructureVersion
          orgverid = response.data[0].orgverid;
          resolve(orgverid);
        }).fail(function() {
          reject('Failed to fetch SOTK Versions');
        });
      });
    }

    showLoading();
    // ============== FETCH EMPLOYEE DATA ===============
    fetchOrgVerId().then(id => {
      $.get("{{ config('api.ema') }}" + '/1353810d1a39470bf97548c0999801d0/' + userid, function(response){ // GetEmployeeActive
        const employee = response.data[0];
        console.log('Employee: ', employee);
        $('.btn-disabled[data-type="homebase"]').attr('data-positionhistoryid', employee.positionhistoryid || '');
        $('#employee').val(employee.fullname);
        if (employee.structuralworklocationid) {
          $('#structural-position').val(employee.stucturalpositionname);
          $('#employee-list').removeClass('col-md-12');
          $('.structural-position').removeClass('d-none');
        } else {
          $('#employee-list').addClass('col-md-12');
          $('.structural-position').addClass('d-none');
        }
        $('#employee-nrp').val(employee.identifynumber);
        $('#employee-position').val(employee.positionname);
        $('#employee-classification').val(employee.employmentstatusname);
        $('#employee-work-location').val(employee.worklocationname);
        $('#employeePositionHistory').attr('href', baseUrl + '/struktur-organisasi/kelola-posisi/sotk-pegawai/' + userid);
        $('.employeeIdentify').val(employee.userid);
        // ====================== FETCH HOMEBASE POSITION =====================
        if (employee.positionhistoryid) {
          $('#homebaseId').val(employee.positionhistoryid);
          $.get("{{ config('api.ema') }}" + '/3dc0984f96abc8947f046c225c87e47e/' + orgverid + '/' + employee.worklocationid + '/0/' + employee.positionid)
            .done(function (homebaseResponse) {
              const homebasePosition = homebaseResponse.data[0];
              console.log('Homebase Position:', homebasePosition);
              const getCategory = $.get("{{ config('api.ema') }}" + '/d707940521a9c64579d7c70d7bf5089b/' + homebasePosition.category + '/1');
              const getDocuments = $.get("{{ config('api.ema') }}" + '/adeed74755a2e3adb6589e6c96e656d2/0/' + employee.positionhistoryid);

              $.when(getCategory, getDocuments).done(function (categoryResponse, documentResponse) {
                const positionCategory = categoryResponse[0].data[0];
                const documents = documentResponse[0].data;

                if ($('#homebasePositionCategory option[value="' + positionCategory.id + '"]').length === 0) {
                  $('#homebasePositionCategory').append(
                    new Option(positionCategory.name, positionCategory.id, true, true)
                  );
                }
                loadHomebasePosition(positionCategory.id);
                $('#homebasePosition')
                  .append(new Option(homebasePosition.name, homebasePosition.positionid, true, true))
                  .trigger('change');
                $('#homebaseWorkLocationName').val(homebasePosition.worklocationname);
                $('#homebaseStartdate').val(homebasePosition.startdate);
                $('#homebaseActiveStatus').val(homebasePosition.positionactivestatus);
                $('#homebasePositionHistoryId').val(employee.positionhistoryid);
                $('#homebaseDocuments').empty();
                documents.forEach(homebaseDoc => {
                  const docData = encodeURIComponent(JSON.stringify(homebaseDoc));
                  $('#homebaseDocId').val(homebaseDoc.docid || '');
                  $('#homebaseDocuments').append(`
                    <div class="card me-2 mb-2 position-relative" style="width: 12rem;">
                      <div class="card-body">
                        <h6 class="card-title mb-2">
                          <a href="${homebaseDoc.docurl}" class="text-decoration-none text-primary" data-fancybox>
                            ${homebaseDoc.docsubtypename || 'Evidence Document'}
                          </a>
                        </h6>
                        <div class="mt-2 text-end">
                          <button type="button" class="btn btn-sm btn-warning edit-homebase-evidence"
                            data-doc="${docData}">
                            <i class="fa fa-edit"></i>
                          </button>
                        </div>
                      </div>
                    </div>
                  `);
                });

                $(document).on('click', '.edit-homebase-evidence', function (e) {
                  e.preventDefault();
                  e.stopPropagation();

                  try {
                    const homebaseDoc = JSON.parse(decodeURIComponent($(this).attr('data-doc')));

                    $('.homebase-title').text(`{{ lang('Edit Homebase Evidence')}}`);
                    $('#homebaseEvidanceTitle').val(homebaseDoc.docname || '');
                    $('#homebaseEvidanceNumber').val(homebaseDoc.docnumber || '');
                    try {
                      $('#homebaseEvidenceType').append(new Option(homebaseDoc.docsubtypename || '', homebaseDoc.docsubtypemappingid || '', true, true)).trigger('change');
                    } catch (e) {
                      $('#homebaseEvidenceType').val(homebaseDoc.docsubtypemappingid || '');
                    }
                    const rawDate = homebaseDoc.docstartdate || homebaseDoc.startdate || '';

                    function toISODate(input) {
                      if (!input) return '';
                      if (typeof input === 'number' || /^\d+$/.test(String(input))) {
                        const d = new Date(Number(input));
                        if (!isNaN(d)) return d.toISOString().slice(0, 10);
                      }
                      const s = String(input).trim();
                      if (/^\d{4}-\d{2}-\d{2}/.test(s)) return s.slice(0, 10);

                      const m = s.toLowerCase().match(/(\d{1,2})\s+([a-z\u00C0-\u017F]+)\s+(\d{4})/);
                      if (m) {
                        const day = parseInt(m[1], 10);
                        const monName = m[2];
                        const year = parseInt(m[3], 10);
                        const mon = months[monName] || parseInt(monName, 10);
                        if (mon && !isNaN(day) && !isNaN(year)) {
                          const mm = String(mon).padStart(2, '0');
                          const dd = String(day).padStart(2, '0');
                          return `${year}-${mm}-${dd}`;
                        }
                      }
                      // fallback to Date parsing
                      const d = new Date(s);
                      if (!isNaN(d)) return d.toISOString().slice(0, 10);
                      return '';
                    }
                    $('#homebaseEvidanceDate').val(toISODate(rawDate));
                    $('#homebaseEvidanceDesc').val(homebaseDoc.docdesc || '');
                    if (homebaseDoc.docurl) {
                      $('#homebaseEvidence').attr('href', homebaseDoc.docurl).removeClass('d-none');
                    } else {
                      $('#homebaseEvidence').addClass('d-none').attr('href', '');
                    }
                    new bootstrap.Modal(document.getElementById('homebaseEvidenceModal')).show();
                  } catch (err) {
                    console.error('Failed to open edit modal', err);
                  }
                });
              }).fail(function () {
                console.error('Failed to fetch category or documents');
              }).always(function () {
                hideLoading();
              });
            })
            .fail(function () {
              hideLoading();
              console.error('Failed to fetch Homebase Position');
            });
        } else {
          hideLoading();
          $('.homebase-option-2').removeClass('d-none');
          $('.homebase-option-1').addClass('d-none');
        }
        // ====================== FETCH STRUCTURAL POSITION =====================
        if (employee.structuralworklocationid) {
          $('.structure-option-2').addClass('d-none');
          $('.structure-option-1').removeClass('d-none');
          $.get("{{ config('api.ema') }}" + '/dc7f49463e40fc35a72fc6b606afa206/2/' + employee.userid, function(structuralResponse){
            const structuralPosition = structuralResponse.data[0];
            console.log('Structural Position:', structuralPosition);
            $('.btn-disabled[data-type="structural"]').attr('data-positionhistoryid', structuralPosition.positionhistoryid || '');
            const getStructuralCategory = $.get("{{ config('api.ema') }}" + '/d707940521a9c64579d7c70d7bf5089b/' + structuralPosition.category + '/1');
            const getStructuralDocuments = $.get("{{ config('api.ema') }}" + '/adeed74755a2e3adb6589e6c96e656d2/0/' + structuralPosition.positionhistoryid);

            $.when(getStructuralCategory, getStructuralDocuments).done(function (categoryResponse, documentResponse) {
              const structuralCategory = categoryResponse[0].data[0];
              const structuralDocuments = documentResponse[0].data;
              if ($('#structuralPositionCategory option[value="' + structuralCategory.id + '"]').length === 0) {
                $('#structuralPositionCategory').append(
                  new Option(structuralCategory.name, structuralCategory.id, true, true)
                );
              }
              loadStructuralPosition(structuralCategory.id);
              $('#structuralPosition').append(new Option(structuralPosition.positionname, structuralPosition.positionid, true, true)).trigger('change');
              $('#structuralWorkLocationName').val(structuralPosition.worklocationname);
              $('#structuralActiveStatus').val(structuralPosition.activestatus);
              $('#structuralId').val(structuralPosition.positionhistoryid);
              $('#structuralPositionHistoryId').val(employee.stucturalpositionid || '');
              (function() {
                const structuralRawDate = structuralPosition.positionhistorystartdate || '';

                function toISODate(input) {
                if (!input) return '';
                if (typeof input === 'number' || /^\d+$/.test(String(input))) {
                  const d = new Date(Number(input));
                  if (!isNaN(d)) return d.toISOString().slice(0, 10);
                }
                const s = String(input).trim();
                if (/^\d{4}-\d{2}-\d{2}/.test(s)) return s.slice(0, 10);

                const m = s.toLowerCase().match(/(\d{1,2})\s+([a-z\u00C0-\u017F]+)\s+(\d{4})/);
                if (m) {
                  const day = parseInt(m[1], 10);
                  const monName = m[2];
                  const year = parseInt(m[3], 10);
                  const mon = months[monName] || parseInt(monName, 10);
                  if (mon && !isNaN(day) && !isNaN(year)) {
                  const mm = String(mon).padStart(2, '0');
                  const dd = String(day).padStart(2, '0');
                  return `${year}-${mm}-${dd}`;
                  }
                }

                const d = new Date(s);
                if (!isNaN(d)) return d.toISOString().slice(0, 10);
                return '';
                }

                $('#structuralStartdate').val(toISODate(structuralRawDate));
              })();

              $('#structuralDocuments').empty();
              structuralDocuments.forEach(structuralDoc => {
                const StructuraldocData = encodeURIComponent(JSON.stringify(structuralDoc));
                $('#structuralDocId').val(structuralDoc.docid || '');
                $('#structuralDocuments').append(`
                  <div class="card me-2 mb-2 position-relative" style="width: 12rem;">
                    <div class="card-body">
                      <h6 class="card-title mb-2">
                        <a href="${structuralDoc.docurl}" class="text-decoration-none text-primary" data-fancybox>
                          ${structuralDoc.docsubtypename || 'Evidence Document'}
                        </a>
                      </h6>
                      <div class="mt-2 text-end">
                        <button type="button" class="btn btn-sm btn-warning btn-edit-structural-doc"
                          data-structuraldoc="${StructuraldocData}">
                          <i class="fa fa-edit"></i>
                        </button>
                      </div>
                    </div>
                  </div>
                `);
              });

              $(document).on('click', '.btn-edit-structural-doc', function (e) {
                e.preventDefault();
                e.stopPropagation();

                try {
                  const structuralDoc = JSON.parse(decodeURIComponent($(this).attr('data-structuraldoc')));
                  if (structuralDoc.docurl) {
                    $('#structuralEvidence').attr('href', structuralDoc.docurl).removeClass('d-none');
                  } else {
                    $('#structuralEvidence').addClass('d-none').attr('href', '');
                  }

                  $('.title-structural').text(`{{ lang('Edit Structural Evidence')}}`);
                  $('#structuralEvidanceTitle').val(structuralDoc.docname || '');
                  $('#structuralEvidanceNumber').val(structuralDoc.docnumber || '');
                  try {
                    $('#structuralEvidenceType').append(new Option(structuralDoc.docsubtypename || '', structuralDoc.docsubtypemappingid || '', true, true)).trigger('change');
                  } catch (e) {
                    $('#structuralEvidenceType').val(structuralDoc.docsubtypemappingid || '');
                  }
                  const rawDate = structuralDoc.docstartdate || structuralDoc.startdate || '';

                  function toISODate(input) {
                    if (!input) return '';
                    // numeric timestamp
                    if (typeof input === 'number' || /^\d+$/.test(String(input))) {
                      const d = new Date(Number(input));
                      if (!isNaN(d)) return d.toISOString().slice(0, 10);
                    }
                    const s = String(input).trim();
                    // already ISO-ish
                    if (/^\d{4}-\d{2}-\d{2}/.test(s)) return s.slice(0, 10);

                    const m = s.toLowerCase().match(/(\d{1,2})\s+([a-z\u00C0-\u017F]+)\s+(\d{4})/);
                    if (m) {
                      const day = parseInt(m[1], 10);
                      const monName = m[2];
                      const year = parseInt(m[3], 10);
                      const mon = months[monName] || parseInt(monName, 10);
                      if (mon && !isNaN(day) && !isNaN(year)) {
                        const mm = String(mon).padStart(2, '0');
                        const dd = String(day).padStart(2, '0');
                        return `${year}-${mm}-${dd}`;
                      }
                    }

                    // fallback to Date parsing
                    const d = new Date(s);
                    if (!isNaN(d)) return d.toISOString().slice(0, 10);
                    return '';
                  }

                  $('#structuralEvidanceDate').val(toISODate(rawDate));
                  $('#structuralEvidanceDesc').val(structuralDoc.docdesc || '');

                  if (structuralDoc.docurl) {
                    $('#structuralEvidence').attr('href', structuralDoc.docurl).removeClass('d-none');
                  } else {
                    $('#structuralEvidence').addClass('d-none').attr('href', '');
                  }

                  $('#formStructuralEvidence').data('doc-id', structuralDoc.docid);

                  new bootstrap.Modal(document.getElementById('structuralEvidenceModal')).show();

                } catch (err) {
                  console.error('Failed to open edit modal', err);
                }
              });
            }).fail(function () {
              console.error('Failed to fetch category or documents');
            }).always(function () {
              hideLoading();
            });
          });
        } else {
          $('.structure-option-2').removeClass('d-none');
          $('.structure-option-1').addClass('d-none');
        }
        // ====================== FETCH FUNCTIONAL ACADEMIC POSITION =====================
        $.get("{{ config('api.ema') }}" + '/employee-functional-history?include=functional,functionalCategory,functionalType&filters[academic_status]=1&filters[active_status]=1&employeeidentitynumber=' + employee.userid, function(functionalAcaResponse){
          if (functionalAcaResponse.data.length > 0) {
            const functionalAcaPosition = functionalAcaResponse.data[0];
            console.log('Functional Academic Position:', functionalAcaPosition);
            $('#functionalCategoryAcademic').append(new Option(functionalAcaPosition.functional_category.name || '', functionalAcaPosition.functional_category.id || '', true, true)).trigger('change');
            $('#disabled-func-academic').attr('data-functional-id', functionalAcaPosition.id || '');
            (function () {
              const rawFunctionalAca = functionalAcaPosition.start_date || '';
              const $input = $('#functionalAcStartDate');
              const pad = (n) => String(n).padStart(2, '0');

              if (!rawFunctionalAca) {
                $input.val('');
                return;
              }

              let dateObj = null;
              if (typeof rawFunctionalAca === 'number' || /^\d+$/.test(String(rawFunctionalAca))) {
                dateObj = new Date(Number(rawFunctionalAca));
              }

              if (!dateObj || isNaN(dateObj)) {
                dateObj = new Date(String(rawFunctionalAca).replace(' ', 'T'));
              }

              if (isNaN(dateObj)) {
                try {
                  const onlyDate = String(rawFunctionalAca).trim().split(' ')[0];
                  dateObj = new Date(onlyDate);
                } catch {
                  dateObj = null;
                }
              }

              if (dateObj && !isNaN(dateObj)) {
                const formatted = `${dateObj.getFullYear()}-${pad(dateObj.getMonth() + 1)}-${pad(dateObj.getDate())}`;
                $input.val(formatted);
              } else {
                $input.val('');
              }
            })();
          } else {
            hideLoading();
            $('.functional-aca-option-2').removeClass('d-none');
            $('.functional-aca-option-1').addClass('d-none');
          }
        });
        // ====================== FETCH FUNCTIONAL POSITION =====================
        $.get("{{ config('api.ema') }}" + '/employee-functional-history?include=functional,functionalCategory,functionalType&filters[academic_status]=0&filters[active_status]=1&employeeidentitynumber=' + employee.userid, function(functionalResponse){
          if (functionalResponse.data.length > 0) {
            const functionalPosition = functionalResponse.data[0];
            $('#disabledFunctional').attr('data-functional-id', functionalPosition.id || '');
            $('#functionalType').append(new Option(functionalPosition.functional_type.name || '', functionalPosition.functional_type.id || '', true, true)).trigger('change');
            if (functionalPosition.functional_type_id == '1') {
              $('#functionalSkill').removeClass('d-none');
              $('#functionalTalent').addClass('d-none');
              $('#functionalCategoryEmployee').append(new Option(functionalPosition.functional_category.name || '', functionalPosition.functional_category.id || '', true, true)).trigger('change');
              $('#functionalPositionSkill').append(new Option(functionalPosition.functional.name || '', functionalPosition.functional.id || '', true, true)).trigger('change');
            } else {
              $('#functionalSkill').addClass('d-none');
              $('#functionalTalent').removeClass('d-none');
              $('#functionalPositionTalent').append(new Option(functionalPosition.functional.name || '', functionalPosition.functional.id || '', true, true)).trigger('change');
            }
            (function () {
              const rawFunctional = functionalPosition.start_date || '';
              const $input = $('#functionalStartDate');
              const pad = (n) => String(n).padStart(2, '0');

              if (!rawFunctional) {
                $input.val('');
                return;
              }

              let dateObj = null;
              if (typeof rawFunctional === 'number' || /^\d+$/.test(String(rawFunctional))) {
                dateObj = new Date(Number(rawFunctional));
              }

              if (!dateObj || isNaN(dateObj)) {
                dateObj = new Date(String(rawFunctional).replace(' ', 'T'));
              }

              if (isNaN(dateObj)) {
                try {
                  const onlyDate = String(rawFunctional).trim().split(' ')[0];
                  dateObj = new Date(onlyDate);
                } catch {
                  dateObj = null;
                }
              }

              if (dateObj && !isNaN(dateObj)) {
                const formatted = `${dateObj.getFullYear()}-${pad(dateObj.getMonth() + 1)}-${pad(dateObj.getDate())}`;
                $input.val(formatted);
              } else {
                $input.val('');
              }
            })();
          } else {
            hideLoading();
            $('.functional-option-2').removeClass('d-none');
            $('.functional-option-1').addClass('d-none');
          }
        });
        // ====================== DELEGATION POSITION =====================
        $.get("{{ config('api.ema') }}" + '/2200e114e171737b3588a912a77db23d/0/' + employee.userid + '/1', function(delegationResponse){
          if (delegationResponse.data.length > 0) {
            const delegationPosition = delegationResponse.data[0];
            const getDocuments = $.get("{{ config('api.ema') }}" + '/0cff7074847d7349d584a59d83be55f2/0/' + delegationPosition.id + '/' + employee.userid);
            const title = (delegationPosition.positiontypename || '') + (delegationPosition.positiontypeabbreviation ? ' - ' + delegationPosition.positiontypeabbreviation : '');
            console.log('Delegation: ', delegationPosition);

            $('#disabledDelegation').attr('data-delegation-id', delegationPosition.id || '');
            $('#delegationPositionType').append(new Option(title, delegationPosition.delegationtypeid || '', true, true)).trigger('change');
            $('#delegationPositionCategory').append(new Option(delegationPosition.positioncategoryname || '', delegationPosition.positioncategoryid || '', true, true)).trigger('change');
            $('#delegationPosition').append(new Option(delegationPosition.positionname || '', delegationPosition.positionid || '', true, true)).trigger('change');
            $('#delegationWorkLocationName').val(delegationPosition.worklocationname || '');
            $('#delegationId').val(delegationPosition.id || '');
            $('#delegationActiveStatus').val(delegationPosition.activestatus || '');
            $('#delegationPositionId').val(delegationPosition.id || '');
            $('#delegationHistoryId').val(delegationPosition.id || '');
            (function () {
              const raw = delegationPosition.startdate || '';
              const $input = $('#delegationStartdate');
              const pad = (n) => String(n).padStart(2, '0');

              if (!raw) {
                $input.val('');
                return;
              }

              let dateObj = null;
              if (typeof raw === 'number' || /^\d+$/.test(String(raw))) {
                dateObj = new Date(Number(raw));
              }

              if (!dateObj || isNaN(dateObj)) {
                dateObj = new Date(String(raw).replace(' ', 'T'));
              }

              if (isNaN(dateObj)) {
                try {
                  const onlyDate = String(raw).trim().split(' ')[0];
                  dateObj = new Date(onlyDate);
                } catch {
                  dateObj = null;
                }
              }

              if (dateObj && !isNaN(dateObj)) {
                const formatted = `${dateObj.getFullYear()}-${pad(dateObj.getMonth() + 1)}-${pad(dateObj.getDate())}`;
                $input.val(formatted);
              } else {
                $input.val('');
              }
            })();
            $.when(getDocuments).done(function (delegationDocumentResponse) {
                const delegationDoc = delegationDocumentResponse[0].data;
                $('#delegationDocuments').empty();
                delegationDoc.forEach(homebaseDoc => {
                  const docData = encodeURIComponent(JSON.stringify(homebaseDoc));
                  $('#delegationDocId').val(delegationDoc.docid || '');
                  $('#delegationDocuments').append(`
                    <div class="card me-2 mb-2 position-relative" style="width: 12rem;">
                      <div class="card-body">
                        <h6 class="card-title mb-2">
                          <a href="${homebaseDoc.docurl}" class="text-decoration-none text-primary" data-fancybox>
                            ${homebaseDoc.doctypename || 'Evidence Document'}
                          </a>
                        </h6>
                        <div class="mt-2 text-end">
                          <button type="button" class="btn btn-sm btn-warning edit-delegation-evidence"
                            data-doc="${docData}">
                            <i class="fa fa-edit"></i>
                          </button>
                        </div>
                      </div>
                    </div>
                  `);
                });

                $(document).on('click', '.edit-delegation-evidence', function (e) {
                  e.preventDefault();
                  e.stopPropagation();

                  try {
                    const delegationDoc = JSON.parse(decodeURIComponent($(this).attr('data-doc')));

                    $('.title-delegation').text(`{{ lang('Edit Delegation Evidence')}}`);
                    $('#delegationEvidanceTitle').val(delegationDoc.docname || '');
                    $('#delegationEvidanceNumber').val(delegationDoc.docnumber || '');
                    const rawDate = delegationDoc.docstartdate  ||'';

                    function toISODate(input) {
                      if (!input) return '';
                      if (typeof input === 'number' || /^\d+$/.test(String(input))) {
                        const d = new Date(Number(input));
                        if (!isNaN(d)) return d.toISOString().slice(0, 10);
                      }
                      const s = String(input).trim();
                      if (/^\d{4}-\d{2}-\d{2}/.test(s)) return s.slice(0, 10);

                      const m = s.toLowerCase().match(/(\d{1,2})\s+([a-z\u00C0-\u017F]+)\s+(\d{4})/);
                      if (m) {
                        const day = parseInt(m[1], 10);
                        const monName = m[2];
                        const year = parseInt(m[3], 10);
                        const mon = months[monName] || parseInt(monName, 10);
                        if (mon && !isNaN(day) && !isNaN(year)) {
                          const mm = String(mon).padStart(2, '0');
                          const dd = String(day).padStart(2, '0');
                          return `${year}-${mm}-${dd}`;
                        }
                      }
                      const d = new Date(s);
                      if (!isNaN(d)) return d.toISOString().slice(0, 10);
                      return '';
                    }
                    $('#delegationEvidanceDate').val(toISODate(rawDate));
                    $('#delegationEvidanceDesc').val(delegationDoc.docdesc || '');
                    new bootstrap.Modal(document.getElementById('delegationEvidenceModal')).show();
                  } catch (err) {
                    console.error('Failed to open edit modal', err);
                  }
                });
              }).fail(function () {
                console.error('Failed to fetch category or documents');
              }).always(function () {
                hideLoading();
              });
          } else {
            hideLoading();
            $('.delegation-option-2').removeClass('d-none');
            $('.delegation-option-1').addClass('d-none');
          }
        });
      }).fail(function() {
        hideLoading();
        console.error('Failed to fetch Employee Data');
      });
    }).catch(err => console.error(err));

    // ====================== FUNCTION SELECT2 =====================
    $('#homebasePositionCategory').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/d707940521a9c64579d7c70d7bf5089b', // GetPositionCategory
      callback: (response) => response.data.map(function (item) {
        return {
          id: item.id,
          text: item.name
        };
      })
    }));

    $('#homebasePositionCategory').change(function () {
      const categoryId = $(this).val();
      if (categoryId) {
        loadHomebasePosition(categoryId);
      }
    });

    $('#structuralPositionCategory').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/d707940521a9c64579d7c70d7bf5089b', // GetPositionCategory
      callback: (response) => response.data.map(function (item) {
        return {
          id: item.id,
          text: item.name
        };
      })
    }));

    function loadHomebasePosition(categoryId) {
      $('#homebasePosition').select2(data_select2({
        placeholder: 'Select',
        url: "{{ config('api.ema') }}" + '/3dc0984f96abc8947f046c225c87e47e'
          + (orgverid != null ? '/' + orgverid : '')
          + '/0/' + categoryId + '/0/1', // GetPosition
        callback: (response) => response.data.map(item => ({
          id: item.positionid,
          text: item.name,
          worklocationname: item.worklocationname
        }))
      }));

      $('#homebasePosition').on('select2:select', function (e) {
        let data = e.params.data;
        $('#homebaseWorkLocationName').val(data.worklocationname);
      });
    }

    $('#structuralPositionCategory').change(function () {
      const structuralCategoryId = $(this).val();
      if (structuralCategoryId) {
        loadStructuralPosition(structuralCategoryId);
      }
    });

    function loadStructuralPosition(structuralCategoryId) {
      $('#structuralPosition').select2(data_select2({
        placeholder: 'Select',
        url: "{{ config('api.ema') }}" + '/3dc0984f96abc8947f046c225c87e47e'
          + (orgverid != null ? '/' + orgverid : '')
          + '/0/' + structuralCategoryId + '/0/1', // GetPosition
        callback: (response) => response.data.map(item => ({
          id: item.positionid,
          text: item.name,
          worklocationname: item.worklocationname
        }))
      }));

      $('#structuralPosition').on('select2:select', function (e) {
        let data = e.params.data;
        $('#structuralWorkLocationName').val(data.worklocationname);
      });
    }

    // EVIDANCE HOMEBASE TYPE
    $('#homebaseEvidenceType').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#homebaseEvidenceModal',
      url: "{{ config('api.ema') }}" + '/9ceb82c25327fa265a4212fa4d07711e',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.docsubtypemappingid,
              text: item.docsubtypename,
          }
      })
    }));

    // EVIDANCE STRUCTURAL TYPE
    $('#structuralEvidanceType').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#structuralEvidenceModal',
      url: "{{ config('api.ema') }}" + '/9ceb82c25327fa265a4212fa4d07711e',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.docsubtypemappingid,
              text: item.docsubtypename,
          }
      })
    }));

    $('#functionalType').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/functional-type',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.name,
          }
      })
    }));

    $('#functionalType').change(function(){
      $('#functionalCategoryEmployee').select2(data_select2({
        placeholder: 'Select',
        url: "{{ config('api.ema') }}" + '/functional-category?functional_type_id=' + $(this).val(),
        callback: (response) => response.data.map(function(item) {
            return {
                id: item.id,
                text: item.name,
            }
        })
      }));
      if ($(this).val() == 1) {
        $('#functionalPositionSkill').select2(data_select2({
          placeholder: 'Select',
          url: "{{ config('api.ema') }}" + '/jabatan-fungsional',
          callback: (response) => response.data.map(function(item) {
              return {
                  id: item.id,
                  text: item.name,
              }
          })
        }));
        $('#functionalSkill').removeClass('d-none');
        $('#functionalTalent').addClass('d-none');
        $('#functionalPositionTalent').html('');
      } else {
        $('#functionalPositionTalent').select2(data_select2({
          placeholder: 'Select',
          url: "{{ config('api.ema') }}" + '/functional-category?functional_type_id=' + $(this).val(),
          callback: (response) => response.data.map(function(item) {
              return {
                  id: item.id,
                  text: item.name,
              }
          })
        }));
        $('#functionalSkill').addClass('d-none');
        $('#functionalTalent').removeClass('d-none');
        $('#functionalPositionSkill').html('');
        $('#functionalCategoryEmployee').html('');
      }
    });

    $('#functionalCategoryAcademic').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/functional-category?functional_type_id=3',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.name,
          }
      })
    }));

    $('#delegationPositionType').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/bef29120a07c9c92cd0199599ae8f593',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.name + ' - ' + item.abbreviation,
          }
      })
    }));

    $('#delegationPositionCategory').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/d707940521a9c64579d7c70d7bf5089b/0/1',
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
        url: "{{ config('api.ema') }}" + '/3dc0984f96abc8947f046c225c87e47e' + (orgverid != null ? '/' + orgverid : '') + '/0/' + $(this).val() + '/0/1', // GetPosition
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

    // jika hasil hanya 1 item, langsung select
    $.get("{{ config('api.ema') }}" + '/9ceb82c25327fa265a4212fa4d07711e/1/0/3/18', function(response){
      if (response && Array.isArray(response.data) && response.data.length === 1) {
      const item = response.data[0];
      const option = new Option(item.docsubtypename, item.docsubtypemappingid, true, true);
      $('#disabledEvidenceType').append(option).trigger('change');
      }
    });

    // ====================== FUNCTION DISABLED =====================
    $('.btn-disabled').click(function() {
      currentDisabledButton = $(this);
      const type = currentDisabledButton.data('type');
      $('.disabled-position-title').text(`Disable ${type.charAt(0).toUpperCase() + type.slice(1)} Position`);
      new bootstrap.Modal(document.getElementById('disabledPositionModal')).show();
    });

    // ====================== FORM SUBMIT DISABLED =====================
    $('#formdisabledPosition').submit(function(e) {
      e.preventDefault();
      showLoading();

      if (!currentDisabledButton) {
        hideLoading();
        Swal.fire({ icon: 'error', title: 'Error', text: 'No position selected.' });
        return;
      }

      const positionhistoryid = currentDisabledButton.data('positionhistoryid');
      const endDate = $('#disabledEndDate').val();
      const fileInput = document.getElementById('disabledFile');
      const file = fileInput && fileInput.files.length ? fileInput.files[0] : null;

      // Data untuk endpoint #1
      const disableData = {
        positionhistoryid: positionhistoryid,
        enddate: endDate,
        activestatus: 0
      };

      // === 1️⃣ Disable Position ===
      $.ajax({
        url: "{{ config('api.ema') }}" + '/2a6c9948e4750924c0f8b37063f5b81d',
        type: 'POST',
        data: disableData
      })
      .done(function(res1) {
        if (!res1 || res1.status.toLowerCase() !== 'success') {
          throw new Error(res1.message || 'Failed to disable position.');
        }

        // === 2️⃣ Create Document ===
        const formData = new FormData();
        formData.append('docsubtypemappingid', $('#disabledEvidenceType').val());
        formData.append('name', $('#disabledName').val());
        formData.append('desc', $('#disabledDescription').val());
        formData.append('number', $('#disabledLetterNumber').val());
        formData.append('url', file || '');
        formData.append('start_date', endDate);
        formData.append('end_date', endDate);

        return $.ajax({
          url: "{{ config('api.ema') }}" + '/1706a7aaeeacd72074f364243a271dd9',
          type: 'POST',
          processData: false,
          contentType: false,
          data: formData
        });
      })
      .done(function(res2) {
        if (res2.status !== 'success') {
          throw new Error('Failed to save document position history.');
        }

        // === 3️⃣ Link Document to Position History ===
        return $.ajax({
          url: "{{ config('api.ema') }}" + '/fe2c95096b1913e64661a5add605dd70',
          type: 'POST',
          data: {
            positionhistoryid: currentDisabledButton.data('positionhistoryid'),
            docid: res2.docid
          }
        });
      })
      .done(function(res3) {
        hideLoading();

        if (res3.status === 'success') {
          Swal.fire({
            icon: 'success',
            title: '{{ lang("Success") }}',
            text: '{{ lang("Position disabled and document linked successfully.") }}',
            confirmButtonText: '{{ lang("OK") }}'
          }).then(() => location.reload());
        } else {
          Swal.fire({
            icon: 'warning',
            title: '{{ lang("Partial Success") }}',
            text: '{{ lang("Position disabled but document linking failed.") }}'
          });
        }
      })
      .fail(function(err) {
        hideLoading();
        console.error(err);
        Swal.fire({
          icon: 'error',
          title: '{{ lang("Error") }}',
          text: err.responseJSON?.message || err.message || 'An error occurred while processing the request.'
        });
      });
    });

    $('#disabledDelegation').on('click', function() {
      const delegationId = $(this).data('delegation-id');
      Swal.fire({
        title: "{{ lang('Are you sure?') }}",
        text: "{{ lang('You are about to disabled this delegation position.') }}",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "{{ lang('Yes') }}"
      }).then((result) => {
        if (result.isConfirmed) {
          showLoading();
          $.ajax({
            url: "{{ config('api.ema') }}" + '/6ec9505b9658033133974104a6275a7b',
            type: 'POST',
            data: {
              activestatus: 0,
              delegationhistoryid: delegationId,
              enddate: new Date().toISOString().split('T')[0]
            },
            success: function(res){
              hideLoading();
              Swal.fire({
                title: "{{ lang('Disabled') }}",
                text: res.message || "{{ lang('Delegation position has been disabled.') }}",
                icon: "success"
              });
              location.reload();
            },
            error: function(err){
              hideLoading();
              console.error(err);
              Swal.fire({
                icon: 'error',
                title: '{{ lang("Error") }}',
                text: err.responseJSON?.message || err.message || 'An error occurred while processing the request.'
              });
            }
          })
        }
      });
    });

    $('#disabled-func-academic').on('click', function(){
      const functionalId = $(this).data('functional-id');
      Swal.fire({
        title: "{{ lang('Are you sure?') }}",
        text: "{{ lang('You are about to disabled this Functional Academic position.') }}",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "{{ lang('Yes') }}"
      }).then((result) => {
        if (result.isConfirmed) {
          showLoading();
          $.ajax({
            url: "{{ config('api.ema') }}" + '/nonactive-functional-history',
            type: 'POST',
            data: {
              activestatus: 0,
              functionalhistoryid: functionalId,
              enddate: new Date().toISOString().split('T')[0]
            },
            success: function(res){
              hideLoading();
              Swal.fire({
                title: "{{ lang('Disabled') }}",
                text: res.message || "{{ lang('Delegation position has been disabled.') }}",
                icon: "success"
              });
              location.reload();
            },
            error: function(err){
              hideLoading();
              console.error(err);
              Swal.fire({
                icon: 'error',
                title: '{{ lang("Error") }}',
                text: err.responseJSON?.message || err.message || 'An error occurred while processing the request.'
              });
            }
          })
        }
      });
    });

    $('#disabledFunctional').on('click', function(){
      const functionalId = $(this).data('functional-id');
      Swal.fire({
        title: "{{ lang('Are you sure?') }}",
        text: "{{ lang('You are about to disabled this Functional position.') }}",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "{{ lang('Yes') }}"
      }).then((result) => {
        if (result.isConfirmed) {
          showLoading();
          $.ajax({
            url: "{{ config('api.ema') }}" + '/nonactive-functional-history',
            type: 'POST',
            data: {
              activestatus: 0,
              functionalhistoryid: functionalId,
              enddate: new Date().toISOString().split('T')[0]
            },
            success: function(res){
              hideLoading();
              Swal.fire({
                title: "{{ lang('Disabled') }}",
                text: res.message || "{{ lang('Delegation position has been disabled.') }}",
                icon: "success"
              });
              location.reload();
            },
            error: function(err){
              hideLoading();
              console.error(err);
              Swal.fire({
                icon: 'error',
                title: '{{ lang("Error") }}',
                text: err.responseJSON?.message || err.message || 'An error occurred while processing the request.'
              });
            }
          })
        }
      });
    });

    // ====================== FORM SUBMIT EDIT HOMEBASE & STRUCTURAL =====================
    $('#formHomebase').on('submit', function(e) {
      e.preventDefault();
      let formData = $(this).serialize();
      showLoading();
      $.post("{{ config('api.ema') }}" + '/c113d920fca25d02d24aaf7cdb1d419c', formData).done(function(res){
        hideLoading();
        Swal.fire({
          icon: 'success',
          title: '{{ lang("Success") }}',
          text: res.message || '{{ lang("Homebase position updated successfully.") }}',
          confirmButtonText: '{{ lang("OK") }}'
        }).then(() => location.reload());
      }).fail(function(res){
        hideLoading();
        console.error(res);
        Swal.fire({
          icon: 'error',
          title: '{{ lang("Error") }}',
          text: res.responseJSON?.message || res.message || 'An error occurred while updating homebase position.'
        });
      })
    });

    $('#formStructural').on('submit', function(e) {
      e.preventDefault();
      let formData = $(this).serialize();
      showLoading();
      $.post("{{ config('api.ema') }}" + '/c113d920fca25d02d24aaf7cdb1d419c', formData).done(function(res){
        hideLoading();
        Swal.fire({
          icon: 'success',
          title: '{{ lang("Success") }}',
          text: res.message || '{{ lang("Homebase position updated successfully.") }}',
          confirmButtonText: '{{ lang("OK") }}'
        }).then(() => location.reload());
      }).fail(function(res){
        hideLoading();
        console.error(res);
        Swal.fire({
          icon: 'error',
          title: '{{ lang("Error") }}',
          text: res.responseJSON?.message || res.message || 'An error occurred while updating homebase position.'
        });
      })
    });

    // ======================= FORM SUBMIT EDIT FUNCTIONAL =====================
    // ======================= FORM SUBMIT EDIT DELEGATION =====================
    $('#formDelegation').on('submit', function(e){
      e.preventDefault();
      let formData = $(this).serialize();
      showLoading();
      $.post("{{ config('api.ema') }}" + '/d417bf44c52ed2c9c0993ce3e10eb78a', formData).done(function(res){
        hideLoading();
        Swal.fire({
          icon: 'success',
          title: '{{ lang("Success") }}',
          text: res.message || '{{ lang("Delegation position updated successfully.") }}',
          confirmButtonText: '{{ lang("OK") }}'
        }).then(() => location.reload());
      }).fail(function(res){
        hideLoading();
        console.error(res);
        Swal.fire({
          icon: 'error',
          title: '{{ lang("Error") }}',
          text: res.responseJSON?.message || res.message || 'An error occurred while updating delegation position.'
        });
      })
    });

    $('#formHomebaseEvidence').on('submit', function (e) {
      e.preventDefault();
      showLoading();

      const formData = new FormData(this);
      const docid = $('#homebaseDocId').val();
      const positionhistoryid = $('#homebasePositionHistoryId').val();

      // Tentukan mode: create / edit
      const isEdit = !!docid;

      // Tentukan endpoint utama
      const url = "{{ config('api.ema') }}" + (isEdit ? '/29dad9d8030be5ebc6fadede80457fb6' : '/1706a7aaeeacd72074f364243a271dd9');

      $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function (res) {
          if (!isEdit) {
            const mappingPayload = {
              docid: res.docid,
              positionhistoryid: positionhistoryid
            };

            $.post("{{ config('api.ema') }}" + '/fe2c95096b1913e64661a5add605dd70', mappingPayload)
              .done(function (resp) {
                hideLoading();
                Swal.fire({
                  icon: 'success',
                  title: '{{ lang("Success") }}',
                  text: resp.message || '{{ lang("Homebase evidence added successfully.") }}',
                  confirmButtonText: '{{ lang("OK") }}'
                }).then(() => location.reload());
              })
              .fail(function (err) {
                hideLoading();
                console.error(err);
                Swal.fire({
                  icon: 'error',
                  title: '{{ lang("Error") }}',
                  text: err.responseJSON?.message || 'Error mapping document to position history.'
                });
              });

          } else {
            hideLoading();
            Swal.fire({
              icon: 'success',
              title: '{{ lang("Success") }}',
              text: res.message || '{{ lang("Homebase evidence updated successfully.") }}',
              confirmButtonText: '{{ lang("OK") }}'
            }).then(() => location.reload());
          }
        },
        error: function (res) {
          hideLoading();
          console.error(res);
          Swal.fire({
            icon: 'error',
            title: '{{ lang("Error") }}',
            text: res.responseJSON?.message || res.message || 'An error occurred while saving homebase evidence.'
          });
        }
      });
    });

    $('#formStructuralEvidence').on('submit', function (e) {
      e.preventDefault();
      showLoading();

      const formData = new FormData(this);
      const docid = $('#structuralDocId').val();
      const positionhistoryid = $('#structuralPositionHistoryId').val();

      const isEdit = !!docid;

      const url = "{{ config('api.ema') }}" + (isEdit ? '/29dad9d8030be5ebc6fadede80457fb6' : '/1706a7aaeeacd72074f364243a271dd9');

      $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function (res) {
          if (!isEdit) {
            const mappingPayload = {
              docid: res.docid,
              positionhistoryid: positionhistoryid
            };

            $.post("{{ config('api.ema') }}" + '/fe2c95096b1913e64661a5add605dd70', mappingPayload)
              .done(function (resp) {
                hideLoading();
                Swal.fire({
                  icon: 'success',
                  title: '{{ lang("Success") }}',
                  text: resp.message || '{{ lang("Structural evidence added successfully.") }}',
                  confirmButtonText: '{{ lang("OK") }}'
                }).then(() => location.reload());
              })
              .fail(function (err) {
                hideLoading();
                console.error(err);
                Swal.fire({
                  icon: 'error',
                  title: '{{ lang("Error") }}',
                  text: err.responseJSON?.message || 'Error mapping document to position history.'
                });
              });

          } else {
            // Kalau EDIT, langsung tampilkan sukses
            hideLoading();
            Swal.fire({
              icon: 'success',
              title: '{{ lang("Success") }}',
              text: res.message || '{{ lang("Structural evidence updated successfully.") }}',
              confirmButtonText: '{{ lang("OK") }}'
            }).then(() => location.reload());
          }
        },
        error: function (res) {
          hideLoading();
          console.error(res);
          Swal.fire({
            icon: 'error',
            title: '{{ lang("Error") }}',
            text: res.responseJSON?.message || res.message || 'An error occurred while saving structural evidence.'
          });
        }
      });
    });

    $('#formDelegationEvidence').on('submit', function (e) {
      e.preventDefault();
      showLoading();

      const formData = new FormData(this);
      const docid = $('#delegationDocId').val();
      const delegationid = $('#delegationHistoryId').val();

      const isEdit = !!docid;

      const url = "{{ config('api.ema') }}" + (isEdit ? '/29dad9d8030be5ebc6fadede80457fb6' : '/e59c590b94400a3e35d13a35fcce58af');

      $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function (res) {
          if (!isEdit) {
            const mappingPayload = {
              docid: res.docid,
              delegationhistoryid: delegationid
            };

            $.post("{{ config('api.ema') }}" + '/99f411b3f19e6f880849cccea0536150', mappingPayload)
              .done(function (resp) {
                hideLoading();
                Swal.fire({
                  icon: 'success',
                  title: '{{ lang("Success") }}',
                  text: resp.message || '{{ lang("Delegation evidence added successfully.") }}',
                  confirmButtonText: '{{ lang("OK") }}'
                }).then(() => location.reload());
              })
              .fail(function (err) {
                hideLoading();
                console.error(err);
                Swal.fire({
                  icon: 'error',
                  title: '{{ lang("Error") }}',
                  text: err.responseJSON?.message || 'Error mapping document to position history.'
                });
              });

          } else {
            // Kalau EDIT, langsung tampilkan sukses
            hideLoading();
            Swal.fire({
              icon: 'success',
              title: '{{ lang("Success") }}',
              text: res.message || '{{ lang("Delegation evidence updated successfully.") }}',
              confirmButtonText: '{{ lang("OK") }}'
            }).then(() => location.reload());
          }
        },
        error: function (res) {
          hideLoading();
          console.error(res);
          Swal.fire({
            icon: 'error',
            title: '{{ lang("Error") }}',
            text: res.responseJSON?.message || res.message || 'An error occurred while saving structural evidence.'
          });
        }
      });
    });
  });
</script>
