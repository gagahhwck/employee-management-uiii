<script>
  const monthsID = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
  ];


  $(document).ready(function() {
    let dt_classification;
    let dt_inpassing;
    let dt_functional;
    let dt_function;
    let employeeIdentity = @json($employeeidentitynumber);

    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

    // ==========================
    // RENDER FUNCTIONS
    // ==========================
    function renderEmployee(p) {
      console.log('employee', p);
      
      let $output;
      if (p.photo_url) {
        $output = `<img src="${p.photo_url}" alt="Avatar" class="profile-pic">`;
      } else {
        let states = ['success','danger','warning','info','dark','primary','secondary'];
        let $state = states[Math.floor(Math.random() * states.length)];
        let initials = (p.fullname?.match(/\b\w/g) || [])
          .join('')
          .toUpperCase()
          .slice(0, 2);

        $output = `
          <span class="avatar-initial profile-pic bg-label-${$state} d-flex align-items-center justify-content-center"
                style="width:150px;height:150px;font-size:2rem;">
            ${initials}
          </span>`;
      }

      $('.profile-pic').parent().html($output);

      $('.fullname').text([p.fronttitle, p.name, p.backtitle].filter(Boolean).join(' '));
      $('.employee-number').text(p.identify_number ?? '-');
      $('.employee-position').text(p.positionname ?? `{{ lang('No Position') }}`);
      if (p.stucturalpositionid) {$('.employee-structural-position').text(`*${p.stucturalpositionname || '-'}`).addClass('fw-bold');
      } else {
        $('.employee-structural-position').text(`{{ lang('No Structural Position') }}`).removeClass('fw-bold');
      }
      $('.employee-status-name').text(p.employee_status ?? '-');
      if (p.work_start_date) {
        const start = new Date(p.work_start_date);
        const now = new Date();
        let years = now.getFullYear() - start.getFullYear();
        let months = now.getMonth() - start.getMonth();
        let days = now.getDate() - start.getDate();
        if (days < 0) {
          months--;
          days += new Date(now.getFullYear(), now.getMonth(), 0).getDate();
        }
        if (months < 0) {
          years--;
          months += 12;
        }
        const period = '{{ session("locale") }}' === 'id'
          ? `${years} TAHUN ${months} BULAN ${days} HARI`
          : `${years} YEAR ${months} MONTH ${days} DAY`;
        $('.employment-period').text('{{ lang("PERIOD OF EMPLOYMENT") }} ' + period);
      } else {
        $('.employment-period').text('-');
      }
      $('.employee-age').text(p.age ? p.age + ` {{ lang('Years') }}` : '-');
      $('.employee-education').text(
        p.education_history
          ? `${p.education_history.school.name} - ${p.education_history.education_program.program_name.toUpperCase()}`
          : '-'
      );

      $('.cv-link').attr('href', '/employee-data/cv-employee/' + p.identity_card_number);
      $('.edit-link').attr('href', '/data-pegawai/edit/' + p.identity_card_number);
    }

    function renderPositionHistory(data) {

    }

    function renderEducationHistory(data) {

    }

    function renderEmploymentStatusHistories(classification) {
      console.log('status history', classification);
      dt_classification = initDataTable('#classificationDetails', classification || []);
    }

    function renderEmploymentFunctionalHistories(functionPositions) {
      dt_functional = initDataTable('#functionalPositions', functionPositions || []);
    }

    function renderEmploymentFunctionHistories(functional) {
      dt_function = initDataTable('#academicPositions', functional || []);
    }

    function renderEmploymentRankFunctionHistories(rank) {
      dt_inpassing = initDataTable('#inpassingPromotions', rank || []);
    }

    function renderDelegationHistory(delegation) {
      if (delegation && delegation.length > 0) {
        $('.employee-delegation').text((active.positiontypeabbreviation ?? '') + ' - ' + (active.positionname ?? ''));
      } else {
        $('.employee-delegation').text('{{ lang("No Delegation Position") }}');
      }
      
    }

    //  edit classification detail
    $(document).on('click', '.btn-classification-detail', function(){
      showLoading();
      const encoded = $(this).attr('data-classification');
      try {
        const classificationData = JSON.parse(decodeURIComponent(encoded));
        console.log(classificationData);
        
        const statusStartDate = toDateInputFormat(classificationData.startdate);
        const statusEndDate = toDateInputFormat(classificationData.enddate);
        $('#employmentStatusHistoryId').val(classificationData.employmentstatushistoryid);
        $('#employeeName').val(classificationData.fullname);
        $('#employeeClassification').append(new Option(classificationData.employmentstatusname, classificationData.employmentstatusid, true, true)).trigger('change');
        $('#employeeStatus').append(new Option(classificationData.employmentcategoryname, classificationData.employmentcategoryid, true, true)).trigger('change');
        $('#employeeIdentifyNumber').val(classificationData.employeeidentifynumber).attr('readonly', true);
        $('#employeeIdentityNumber').val(classificationData.employeeidentitynumber);
        $('#workStartDate').val(classificationData.startdate);
        $('#employeeCivilServantNIP').val(classificationData.civilservantnumber);
        $('#instidentitynumber').val(classificationData.instidentitynumber);
        $('#statusApproval').val(classificationData.approvalstatus);
        $('#statusActive').val(classificationData.activestatus);
        $('#startDateStatus').val(statusStartDate);
        $('#endDateStatus').val(statusEndDate);
        $('#formModeStatus').val('edit');
        if (classificationData.employeeidentifynumber) {
          $('.nrp-availablity').text('{{ lang("NRP is available") }}').css('color', 'green');
        }
        if (classificationData.approvalby && classificationData.approvaldate) {
          $('.approval-information').removeClass('d-none');
          $('#statusApprovalBy').html(classificationData.approvalby);
          const dateStr = classificationData.approvaldate;
          const dateObj = new Date(dateStr);
          const day = dateObj.getDate();
          const month = monthsID[dateObj.getMonth()];
          const year = dateObj.getFullYear();
          const formattedDate = `${day} ${month} ${year}`;
          $('#statusApproveDate').html(formattedDate);
          $('#statusNotes').html(classificationData.approvalcomment ?? '-');
        }
        $.get("{{ config('api.ema') }}" + '/f0ea47a99c8f6b9d420bbfa284ba5c2d/0/' + classificationData.employmentstatushistoryid, function(res) {
          hideLoading();
          console.log(res.data);
          if (res.data.length > 0) {
            const statusDoc = res.data[0];
            console.log(statusDoc);
            const statusEvidenceDate = DatetoInputFormat(statusDoc.docstartdate);
            $('#docStatusId').val(statusDoc.docid);
            $('#evidenceTitle').val(statusDoc.docname);
            $('#evidenceNumber').val(statusDoc.docnumber);
            $('#evidenceType').append(new Option(statusDoc.docsubtypename, statusDoc.docsubtypemappingid, true, true)).trigger('change');
            $('#evidenceDescription').val(statusDoc.docdesc);
            $('#evidenceFile').attr('href', statusDoc.docurl).removeClass('d-none');
            $('#evidenceDate').val(statusEvidenceDate);
            $('#employeeStatusModal').modal('show');
          } else {
            $('#employeeStatusModal').modal('show');
            $('#evidenceTitle').val('');
            $('#evidenceNumber').val('');
            $('#evidenceType').val('').trigger('change');
            $('#evidenceDescription').val('');
            $('#evidenceFile').attr('href', '').addClass('d-none');
            $('#evidenceDate').val('');
          }
        });
      } catch (err) {
        console.error('Gagal parse data-classification', err, encoded);
      }
    });

    //  edit inpassing detail
    $(document).on('click', '.btn-inpassing-detail', function(){
      showLoading();
      const encoded = $(this).attr('data-inpassing');
      try {
        const inpassingData = JSON.parse(decodeURIComponent(encoded));
        const inpassingStartDate = toDateInputFormat(inpassingData.startdate);
        const inpassingEndDate = toDateInputFormat(inpassingData.enddate);
        console.log(inpassingData);
        
        $.ajax({
          url: "{{ config('api.ema') }}" + '/06142ac7337f51ef376672a4ffc45338/0/' + inpassingData.employmentrankid,
          type: 'GET',
          dataType: 'json',
          success: function(response) {
            hideLoading();
            const rank = response.data[0];
            $('#employeeRank').append(new Option(rank.rankname + ' (' + rank.rankgroup + ')', rank.rankid, true, true)).trigger('change');
            $('#employeeRankModal').modal('show');
          },
          error: function(err) {
            hideLoading();
            console.log(err);
            $('#employeeRankModal').modal('show');
          }
        })
        $('#employmentRankFunctionHistoryId').val(inpassingData.employmentrankfunctionhistoryid);
        $('#employeeNameRank').val(inpassingData.fullname);
        $('#employeeIdentityNumberRank').val(inpassingData.employeeidentifynumber);
        $('#employeeIdentityNumberRankHidden').val(inpassingData.employeeidentitynumber);
        $('#inpassingRank').val(inpassingData.employmentrankname);
        $('#startDateRank').val(inpassingStartDate);
        $('#endDateRank').val(inpassingEndDate);
        $('#statusApprovalRank').val(inpassingData.approvalstatus);
        $('#statusActiveRank').val(inpassingData.activestatus);
        $('#formModeStatusRank').val('edit');
        hideLoading();
      } catch (err) {
        console.error('Gagal parse data-inpassing', err, encoded);
      }
    });

    // edit academic position detail
    $(document).on('click', '.btn-academic-detail', function(){
      const encoded = $(this).attr('data-academic');
      try {
        const academicData = JSON.parse(decodeURIComponent(encoded));
        console.log(academicData);
        const academicStartDate = toDateInputFormat(academicData.startdate);
        const academicEndDate = toDateInputFormat(academicData.enddate);
        const academicApproveDate = academicData.approvaldate ? toDateInputFormat(academicData.approvaldate) : '';
        $('#employmentFunctionHistoryId').val(academicData.employmentfunctionhistoryid);
        $('#employeeNameAcademic').val(academicData.fullname);
        $('#employeeIdentityNumberAcademic').val(academicData.employeeidentifynumber);
        $('#employeeAcademicPosition').append(new Option(academicData.employmentfunctionname, academicData.employmentfunctionid, true, true)).trigger('change');
        $('#startDateAcademicPosition').val(academicStartDate);
        $('#endDateAcademicPosition').val(academicEndDate);
        $('#formModeAcademic').val('edit');
        $('.approval-academic-area').removeClass('d-none');
        $('.approval-academic-information').removeClass('d-none');
        $('#statusApprovalAcademic').val(academicData.approvalstatus);
        $('#statusActiveAcademic').val(academicData.activestatus);
        if (academicData.activestatus === '0' || academicData.approvalstatus === '0') {
          $('#statusActiveAcademic').prop('disabled', true);
          $('#statusApprovalAcademic').prop('disabled', true);
        }
        $('#statusApproveDateAcademic').text(academicApproveDate);
        $('#statusApprovalByAcademic').text(academicData.approvalby);
        $('#statusNotesAcademic').text(academicData.approvalcomment);
        $('#employeeAcademicModal').modal('show');
      } catch (err) {
        console.error('Gagal parse data-academic', err, encoded);
      }
    });

    // ==========================
    // FETCH FUNCTIONS (RETURN PROMISE)
    // ==========================
    function fetchEmployee() {
      let url = "{{ config('api.ema') }}" + '/77a5b48a29591d1639eb4d02ed7fc07b/' + employeeIdentity; // GetEmployee
      return $.getJSON(url);
    }

    function fetchPositionHistory() {
      let url = "{{ config('api.ema') }}" + '/54a1ed72613fe023c6d66921ee66844f/1/' + employeeIdentity; // GetEmployeePositionHistory
      return $.getJSON(url);
    }

    function fetchEducationHistory() {
      let url = "{{ config('api.ema') }}" + '/2e029f22248e8141d6cdb669198d51be/' + employeeIdentity + '/0/0/0/1/0/1'; // GetEmployeeEducationHistory
      return $.getJSON(url);
    }

    function fetchEmpDelegationHistory() {
      let url = "{{ config('api.ema') }}" + '/2200e114e171737b3588a912a77db23d/0/' + employeeIdentity + '/1'; // GetPositionDelegationHistory
      return $.getJSON(url);
    }

    function fetchEmploymentStatusHistory()
    {
      let url = "{{ config('api.ema') }}" + '/d07209edfe3cc7eff70dee0985469658/' + employeeIdentity + '/0/1'; // GetEmploymentStatusHistory
      return $.getJSON(url);
    }


    function fetchEmploymentFunctionHistory()
    {
      let url = "{{ config('api.ema') }}" + '/97e741e5c02ee4098ed4cf5c5cabbd01/' + employeeIdentity + '/0/1'; // GetEmploymentFunctionHistory
      return $.getJSON(url);
    }

    function fetchEmploymentRankFunctionHistory()
    {
      let url = "{{ config('api.ema') }}" + '/af242c955b79a62d78df57ea84168e42/' + employeeIdentity + '/0/1'; // GetEmploymentRankFunctionHistory
      return $.getJSON(url);
    }

    function fetchEmploymentStatusHistories()
    {
      let url = "{{ config('api.ema') }}" + '/d07209edfe3cc7eff70dee0985469658/' + employeeIdentity; // GetEmploymentStatusHistory loop table
      return $.getJSON(url);
    }

    function fetchEmploymentFunctionHistories()
    {
      let url = "{{ config('api.ema') }}" + '/97e741e5c02ee4098ed4cf5c5cabbd01/' + employeeIdentity; // GetEmploymentFunctionHistory loop table
      return $.getJSON(url);
    }

    function fetchEmploymentRankFunctionHistories()
    {
      let url = "{{ config('api.ema') }}" + '/af242c955b79a62d78df57ea84168e42/' + employeeIdentity; // GetEmploymentRankFunctionHistory loop table
      return $.getJSON(url);
    }

    function fetchEmploymentFunctionalHistories()
    {
      let url = "{{ config('api.ema') }}" + '/employee-functional-history?employeeidentitynumber=' + employeeIdentity + '&include=functional_document.humanresource_document'; // getEmployeeFunctionalHistory loop table
      return $.getJSON(url);
    }


    function initEmployeePage() {
      showLoading();

      Promise.allSettled([
        fetchEmployee(), // 0
        fetchPositionHistory(), // 1
        fetchEducationHistory(), // 2
        fetchEmploymentStatusHistory(), // 3
        fetchEmploymentFunctionHistory(), // 4
        fetchEmploymentRankFunctionHistory(), // 5
        fetchEmploymentStatusHistories(), // 6
        fetchEmploymentRankFunctionHistories(), // 7
        fetchEmploymentFunctionHistories(), // 8
        fetchEmploymentFunctionalHistories(), // 9
        fetchEmpDelegationHistory(), // 10
      ])
      .then(results => {
        // Lecturer
        if (results[0].status === 'fulfilled') {
          renderEmployee(results[0].value.Data[0]);
        } else {
          console.warn('Lecturer gagal diambil:', results[0].reason);
        }

        // Position History
        if (results[1].status === 'fulfilled') {
          renderPositionHistory(results[1].value.Data);
        } else {
          console.warn('Position History gagal diambil:', results[1].reason);
        }

        // Education History
        if (results[2].status === 'fulfilled') {
          renderEducationHistory(results[2].value.Data);
        } else {
          console.warn('Education History gagal diambil:', results[2].reason);
        }

        // Employment Function History
        if (results[4].status === 'fulfilled') {
          $('.academic-position').text(
            results[4].value.data && results[4].value.data.length > 0 ? results[4].value.data[0].employmentfunctionname : '-'
          );
        } else {
          console.warn('Employment Function History gagal diambil:', results[4].reason);
        }

        // Employment Rank Function History
        if (results[5].status === 'fulfilled') {
          $('.inpassing').text(results[5].value.data && results[5].value.data.length > 0 ? results[5].value.data[0].employmentrankname : '-');
        } else {
          console.warn('Employment Rank Function History gagal diambil:', results[5].reason);
        }

        // Employment Status Histories
        if (results[6].status === 'fulfilled') {
          renderEmploymentStatusHistories(results[6].value.data);
        } else {
          console.warn('Employment Status Histories gagal diambil:', results[6].reason);
        }

        // employment functional histories
        if (results[9].status === 'fulfilled') {
          renderEmploymentFunctionalHistories(results[9].value.data);
        } else {
          console.warn('Employment Functional Histories gagal diambil:', results[9].reason);
        }

        // Employment Function Histories
        if (results[8].status === 'fulfilled') {
          renderEmploymentFunctionHistories(results[8].value.data);
        } else {
          console.warn('Employment Function Histories gagal diambil:', results[8].reason);
        }

        // Employment Rank Function Histories
        if (results[7].status === 'fulfilled') {
          renderEmploymentRankFunctionHistories(results[7].value.data);
        } else {
          console.warn('Employment Rank Function Histories gagal diambil:', results[7].reason);
        }

        // Employment Delegation History
        if (results[10].status === 'fulfilled') {
          renderDelegationHistory(results[10].value.data);
        } else {
          console.warn('Employment Delegation History gagal diambil:', results[10].reason);
        }
      })
      .finally(() => {
        hideLoading();
      });
    }

    function initDataTable(selector, data) {
      const defaultOrderMap = {
        '#classificationDetails': [[5, 'asc']],
        '#inpassingPromotions': [[4, 'asc']],
        '#academicPositions': [[4, 'asc']],
        '#functionalPositions': [[3, 'asc']],
      };

      const columnMap = {
        '#classificationDetails': [
          { data: 'employmentstatusname',
            title: '{{ lang("Employee Classification Details") }}'
          },
          { data: 'employmentcategoryname',
            title: '{{ lang("Employee Status") }}'
          },
          {
            data: null,
            title: '{{ lang("Work Start Date") }}',
            render: function (data, type, row) {
              if (!row.startdate) return '-';

              const date = new Date(row.startdate);
              const day = String(date.getDate()).padStart(2, '0');
              const month = monthsID[date.getMonth()];
              const year = date.getFullYear();

              return `${day} ${month} ${year}`;
            }
          },
          {
            data: 'duration',
            title: '{{ lang("Duration") }}'
          },
          {
            data: null,
            title: '{{ lang("Approval Status") }}',
            render: function (data, type, row) {
              if (row.approvalstatus === null) {
                return '<span class="badge bg-secondary">-</span>';
              } else if (row.approvalstatus == '1') {
                return '<span class="badge bg-success">Approved</span>';
              } else {
                return '<span class="badge bg-danger">Decline</span>';
              }
            }
          },
          {
            data: 'activestatus',
            title: '{{ lang("Active Status") }}',
            render: function (data, type, row) {
              if (data === null) {
                return '<span class="badge bg-secondary">-</span>';
              } else if (data == '1') {
                return '<span class="badge bg-success">Active</span>';
              } else {
                return '<span class="badge bg-danger">Not Active</span>';
              }
            }
          },
          {
            data: null,
            title: '{{ lang("Action") }}',
            render: function (data, type, row) {
              const classificationJSON = encodeURIComponent(JSON.stringify(row));
              return `
                <button type="button" class="btn btn-classification-detail"
                        data-classification="${classificationJSON}">
                  <i class="text-warning fa-solid fa-pen-to-square"></i>
                </button>
              `;
            }
          }
        ],
        '#functionalPositions': [
          { data: 'functional.name', title : '{{ lang("Functional Position") }}' },
          {
            data: null,
            title: '{{ lang("Work Start Date") }}',
            render: function (data, type, row) {
              if (!row.startdate) return '-';

              const date = new Date(row.startdate);
              const day = String(date.getDate()).padStart(2, '0');
              const month = monthsID[date.getMonth()];
              const year = date.getFullYear();

              return `${day} ${month} ${year}`;
            }
          },
          {
            data: null,
            title: '{{ lang("Approval Status") }}',
            render: function (data, type, row) {
              if (row.approvalstatus === null) {
                return '<span class="badge bg-secondary">-</span>';
              } else if (row.approvalstatus == '1') {
                return '<span class="badge bg-success">Approved</span>';
              } else {
                return '<span class="badge bg-danger">Decline</span>';
              }
            }
          },
          {
            data: 'activestatus',
            title: '{{ lang("Active Status") }}',
            render: function (data, type, row) {
              if (data === null) {
                return '<span class="badge bg-secondary">-</span>';
              } else if (data == '1') {
                return '<span class="badge bg-success">Active</span>';
              } else {
                return '<span class="badge bg-danger">Not Active</span>';
              }
            }
          },
          {
            data: null,
            title: '{{ lang("Action") }}',
            render: function (data, type, row) {
              const inpassingJSON = encodeURIComponent(JSON.stringify(row));
              return `
                <button type="button" class="btn btn-inpassing-detail"
                        data-inpassing="${inpassingJSON}">
                  <i class="text-warning fa-solid fa-pen-to-square"></i>
                </button>
              `;
            }
          }
        ],
        '#academicPositions': [
          { data: 'employmentfunctionname', title: '{{ lang("Academic Position") }}'},
          {
            data: null,
            title: '{{ lang("Work Start Date") }}',
            render: function (data, type, row) {
              if (!row.startdate) return '-';

              const date = new Date(row.startdate);
              const day = String(date.getDate()).padStart(2, '0');
              const month = monthsID[date.getMonth()];
              const year = date.getFullYear();

              return `${day} ${month} ${year}`;
            }
          },
          { data: 'duration', title: '{{ lang("Duration")}}'},
          {
            data: null,
            title: '{{ lang("Approval Status") }}',
            render: function (data, type, row) {
              if (row.approvalstatus === null) {
                return '<span class="badge bg-secondary">-</span>';
              } else if (row.approvalstatus == '1') {
                return '<span class="badge bg-success">Approved</span>';
              } else {
                return '<span class="badge bg-danger">Decline</span>';
              }
            }
          },
          {
            data: 'activestatus',
            title: '{{ lang("Active Status") }}',
            render: function (data, type, row) {
              if (data === null) {
                return '<span class="badge bg-secondary">-</span>';
              } else if (data == '1') {
                return '<span class="badge bg-success">Active</span>';
              } else {
                return '<span class="badge bg-danger">Not Active</span>';
              }
            }
          },
          {
            data: null,
            title: '{{ lang("Action") }}',
            render: function (data, type, row) {
              const academicJSON = encodeURIComponent(JSON.stringify(row));
              return `
                <button type="button" class="btn btn-academic-detail"
                        data-academic="${academicJSON}">
                  <i class="text-warning fa-solid fa-pen-to-square"></i>
                </button>
              `;
            }
          }
        ],
        '#inpassingPromotions': [
          { data: 'employmentrankname', title: '{{ lang("Rank") }}'},
          {
            data: null,
            title: '{{ lang("Work Start Date") }}',
            render: function (data, type, row) {
              if (!row.startdate) return '-';

              const date = new Date(row.startdate);
              const day = String(date.getDate()).padStart(2, '0');
              const month = monthsID[date.getMonth()];
              const year = date.getFullYear();

              return `${day} ${month} ${year}`;
            }
          },
          { data: 'duration', title: '{{ lang("Duration")}}'},
          {
            data: null,
            title: '{{ lang("Approval Status") }}',
            render: function (data, type, row) {
              if (row.approvalstatus === null) {
                return '<span class="badge bg-secondary">-</span>';
              } else if (row.approvalstatus == '1') {
                return '<span class="badge bg-success">Approved</span>';
              } else {
                return '<span class="badge bg-danger">Decline</span>';
              }
            }
          },
          {
            data: 'activestatus',
            title: '{{ lang("Active Status") }}',
            render: function (data, type, row) {
              if (data === null) {
                return '<span class="badge bg-secondary">-</span>';
              } else if (data == '1') {
                return '<span class="badge bg-success">Active</span>';
              } else {
                return '<span class="badge bg-danger">Not Active</span>';
              }
            }
          },
          {
            data: null,
            title: '{{ lang("Action") }}',
            render: function (data, type, row) {
              const inpassingJSON = encodeURIComponent(JSON.stringify(row));
              return `
                <button type="button" class="btn btn-inpassing-detail"
                        data-inpassing="${inpassingJSON}">
                  <i class="text-warning fa-solid fa-pen-to-square"></i>
                </button>
              `;
            }
          }
        ],
      };

      const order = defaultOrderMap[selector] || [[0, 'asc']];
      const columns = columnMap[selector] || [];
      const btnId = `btn-add-${selector.replace('#', '')}`;

      // === Buat tombol Add jika belum ada ===
      if ($(`#${btnId}`).length === 0) {
        $(selector).before(`
          <div class="d-flex justify-content-end mb-3">
            <button id="${btnId}" class="btn btn-sm btn-success">
              <i class="fa-solid fa-plus"></i> {{ lang('Add Data') }}
            </button>
          </div>
        `);
      }

      let table;
      if (!$.fn.DataTable.isDataTable(selector)) {
        table = $(selector).DataTable({
          autoWidth: true,
          data: data,
          columns: columns,
          order: order,
          dom: '<<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0">><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
          displayLength: 10,
          lengthMenu: [10, 25, 50, 75, 100],
          responsive: {
            details: {
              display: $.fn.dataTable.Responsive.display.modal({
                header: function (row) {
                  const data = row.data();
                  return 'Details of ' + (data['fullname'] ?? '');
                }
              }),
              type: 'column',
              renderer: function (api, rowIdx, columns) {
                const data = $.map(columns, function (col) {
                  return col.title !== ''
                    ? `<tr data-dt-row="${col.rowIndex}" data-dt-column="${col.columnIndex}">
                        <td>${col.title}:</td>
                        <td>${col.data}</td>
                      </tr>`
                    : '';
                }).join('');
                return data ? $('<table class="table"/><tbody />').append(data) : false;
              }
            }
          }
        });
      } else {
        table = $(selector).DataTable();
        table.clear();
        if (Array.isArray(data) && data.length) {
            table.rows.add(data);
        }
        table.draw();
      }

      $(document).off('click', `#${btnId}`).on('click', `#${btnId}`, function () {
        let EmployeeData = null;
        showLoading();
        $.ajax({
          url: "{{ config('api.ema') }}" + '/77a5b48a29591d1639eb4d02ed7fc07b/' + employeeIdentity, // GetEmployee
          type: 'get',
          success: function(res){
            hideLoading();
            EmployeeData = res.Data[0];
            console.log(EmployeeData);
            
            if (selector === '#classificationDetails') {
              $('#employeeName').val(EmployeeData.name);
              $('#employeeIdentifyNumber').val(EmployeeData.identify_number);
              if (EmployeeData.identify_number) {
                $('#employeeIdentityNumber').val(EmployeeData.employee_identity_number);
                $('#employeeIdentifyNumber').attr('readonly', true);
                $('#employeeStatus').val('').trigger('change');
                $('#employeeClassification').val('').trigger('change');
                $('#evidenceTitle').val('');
                $('#evidenceNumber').val('');
                $('#evidenceType').val('').trigger('change');
                $('#evidenceDescription').val('');
                $('#evidenceFile').attr('href', '').addClass('d-none');
                $('#evidenceDate').val('');
                $('#startDateStatus').val('');
                $('#endDateStatus').val('');
                $('#statusApproval').val('');
                $('#statusActive').val('');
                $('.nrp-availablity').text('{{ lang("NRP is available") }}').css('color', 'green');
              } else {
                $('#employeeIdentityNumber').val(EmployeeData.employee_identity_number);
                $('#employeeIdentifyNumber').attr('readonly', false);
                $('.nrp-availablity').text('');
              }
              $('#formModeStatus').val('add');
              $('#employeeStatusModal').modal('show');
            } else if (selector === '#academicPositions') {
              $('#employeeNameAcademic').val(EmployeeData.name);
              $('#employeeIdentityNumberAcademic').val(EmployeeData.employee_identity_number);
              $('#employeeAcademicPosition').val('').trigger('change');
              $('#startDateAcademicPosition').val('');
              $('#endDateAcademicPosition').val('');
              $('.approval-academic-area').addClass('d-none');
              $('#statusApprovalAcademic').val('');
              $('#statusActiveAcademic').val('');
              $(".approval-academic-information").addClass('d-none');
              $("#statusApproveDateAcademic").text('');
              $("#statusApprovalByAcademic").text('');
              $("#statusNotesAcademic").text('');
              $('#formModeAcademic').val('add');
              $('#employeeAcademicModal').modal('show');
            } else if (selector === '#functionalPositions') {
              $('#employeeNameFunctional').val(EmployeeData.name);
              $('#employeeIdentityNumberFunctional').val(EmployeeData.employee_identity_number);
              $('#employeeFunctionalPosition').val('').trigger('change');
              $('#startDateFunctionalPosition').val('');
              $('#endDateFunctionalPosition').val('');
              $('#statusApprovalFunctional').val('');
              $('#statusActiveFunctional').val('');
              $('#formModeFunctional').val('add');
              $('#employeeFunctionalModal').modal('show');
            } else if (selector === '#inpassingPromotions') {
              $('#employeeNameRank').val(EmployeeData.name);
              $('#employeeIdentityNumberRank').val(EmployeeData.identify_number);
              $('#employeeIdentityNumberRankHidden').val(EmployeeData.identifynumber);
              $('#employeeRank').val('').trigger('change');
              $('#startDateRank').val('');
              $('#endDateRank').val('');
              $('#statusApprovalRank').val('');
              $('#statusActiveRank').val('');
              $('#formModeStatusRank').val('add');
              $('#employeeRankModal').modal('show');
            }
          },
          error: function(err){
            hideLoading();
            console.log(err);
          }
        });
      });
      return table;
    }


    // ==========================
    // AUTO RUN
    // ==========================
    $(document).ready(function() {
      initEmployeePage();

      $('#employeeClassification').select2(data_select2({
        placeholder: 'Select',
        dropdownParent: $('#employeeStatusModal'),
        url: "{{ config('api.ema') }}" + '/b26a98ce2dcf27a19d94ffc201d1b328/0/0/1', // GetEmploymentStatus
        callback: (response) => response.data.map(function (item) {
          return {
            id: item.id,
            text: item.name
          };
        })
      }));

      $('#employeeStatus').select2(data_select2({
        placeholder: 'Select',
        dropdownParent: $('#employeeStatusModal'),
        url: "{{ config('api.ema') }}" + '/d71df24d732f13050f0b2b3fab395786', // GetEmploymentCategory
        callback: (response) => response.data.map(function (item) {
          return {
            id: item.id,
            text: item.name
          };
        })
      }));

      $('#employeeRank').select2(data_select2({
        placeholder: 'Select',
        dropdownParent: $('#employeeRankModal'),
        url: "{{ config('api.ema') }}" + '/06142ac7337f51ef376672a4ffc45338/0/0/1', // GetEmploymentCategory
        callback: (response) => response.data.map(function (item) {
          return {
            id: item.rankid,
            text: item.rankgroup + ' (' + item.rankname + ')'
          };
        })
      }));

      $('#employeeAcademicPosition').select2(data_select2({
        placeholder: 'Select',
        dropdownParent: $('#employeeAcademicModal'),
        url: "{{ config('api.ema') }}" + '/79663a73db8d080be13ee387c057585d/1/0/1', // GetEmploymentFunction
        callback: (response) => response.data.map(function (item) {
          return {
            id: item.id,
            text: item.name
          };
        })
      }));

      $('#employeeStatus').change(function() {
        const selectedStatus = $(this).find('option:selected').text();
        console.log();

        if (selectedStatus === 'PNS') {
          $('.civil-servant-nip').html(`{{ lang('Civil Servant NIP') }} <span class="text-danger">*</span>`).attr('required', true);
        } else {
          $('.civil-servant-nip').html(`{{ lang('Civil Servant NIP') }}`).removeAttr('required');
          $('#employeeCivilServantNIP').val('');
        }
      });

      $('#employeeIdentifyNumber').on('change keyup', function() {
        const nrp = $(this).val().trim();
        if (nrp === '') {
          $('.nrp-availablity').text('');
          return;
        }

        $.get("{{ config('api.ema') }}" + '/4ee986d2697c56f3366aea371ddd8c91/' + nrp, function(res) {
          if (res.Data.status === true) {
            $('.nrp-availablity').text(res.Data.message).css('color', 'red');
          } else {
            $('.nrp-availablity').text(res.Data.message).css('color', 'green');
          }
        });
      });

      $('#startDateRank').on('change', function () {
        const start = this.value;
        if (!start) return;

        const d = new Date(start);
        d.setFullYear(d.getFullYear() + 4);

        const endFormatted = d.toISOString().split('T')[0]; // yyyy-mm-dd
        $('#endDateRank').val(endFormatted).removeAttr('readonly');
      });

      $('#startDateAcademicPosition').on('change', function () {
        const start = this.value;
        if (!start) return;

        const d = new Date(start);
        d.setFullYear(d.getFullYear() + 4);

        const endFormatted = d.toISOString().split('T')[0]; // yyyy-mm-dd
        $('#endDateAcademicPosition').val(endFormatted).removeAttr('readonly');
      });


      $('#evidenceType').select2(data_select2({
        placeholder: 'Select',
        dropdownParent: $('#employeeStatusModal'),
        url: "{{ config('api.ema') }}" + '/cc19f6e0694086f8288e60000159b80e', // GetDocumentSubtypeForEmploymentStatus
        callback: (response) => response.data.map(function (item) {
          return {
            id: item.docsubtypemappingid,
            text: item.docsubtypename
          };
        })
      }));

      $('#formEmployeeStatus').on('submit', function (e) {
        e.preventDefault();

        const formMode = $('#formModeStatus').val(); // 'add' atau 'edit'
        $('#employeeStatusModal').modal('hide');
        showLoading();
        if (formMode === 'add') {
          storeEmploymentStatus();
        } else {
          updateEmploymentStatus();
        }
      });

      $('#formEmployeeRank').on('submit', function (e) {
        e.preventDefault();

        const formMode = $('#formModeStatusRank').val(); // 'add' atau 'edit'
        $('#employeeRankModal').modal('hide');
        showLoading();
        if (formMode === 'add') {
          storeEmploymentRank();
        } else {
          updateEmploymentRank();
        }
      });

      $('#formEmployeeAcademic').on('submit', function (e) {
        e.preventDefault();

        const formMode = $('#formModeAcademic').val(); // 'add' atau 'edit'
        $('#employeeAcademicModal').modal('hide');
        showLoading();
        if (formMode === 'add') {
          storeEmploymentAcademic();
        } else {
          updateEmploymentAcademic();
        }
      });
    });

    async function storeEmploymentStatus() {
      try {
        const empNumber = $('#employeeIdentityNumber').val();
        // 3️⃣ Simpan data status kepegawaian baru
        const formData = new FormData(document.getElementById('formEmployeeStatus'));
        const resStatus = await $.ajax({
          url: "{{ config('api.ema') }}" + '/264e2674d0df7a97d6613775e5d50de4', // CreateEmploymentStatusHistory
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false
        });

        // 4️⃣ Update approval dan active status jika ada perubahan
        const statusApproval = $('#statusApproval').val();
        const activestatus = $('#statusActive').val();

        if (statusApproval !== '') {
          await $.post("{{ config('api.ema') }}" + '/4b341b52e3424df25a5f173a01e421c2', {  // UpdateEmploymentStatusHistoryApproval
            employmentstatushistoryid: resStatus.employmentstatushistoryid,
            approvalstatus: statusApproval,
            activestatus: activestatus,
            approvaldate: new Date().toISOString().split('T')[0],
            approvalcomment: statusApproval == null ? '' : (statusApproval == '1' ? 'APPROVED' : 'DECLINED'),
          });
        }

        // 4️⃣ Jika ada evidence, upload & simpan dokumen
        const evidenceFields = ['#evidenceTitle', '#evidenceNumber', '#evidenceType', '#evidenceDate', '#evidenceUpload'];
        const hasEvidence = evidenceFields.some(sel => {
          const el = $(sel);
          // pastikan elemen ada dan punya value
          return el.length && el.val() && el.val().trim() !== '';
        });

        if (hasEvidence) {
          const docForm = new FormData();
          docForm.append('name', $('#evidenceTitle').val());
          docForm.append('letternumber', $('#evidenceNumber').val());
          docForm.append('docsubtypemappingid', $('#evidenceType').val());
          docForm.append('startdate', $('#evidenceDate').val());
          docForm.append('url', $('#evidenceUpload')[0].files[0]);
          docForm.append('employeeidentitynumber', empNumber);

          const resDoc = await $.ajax({
            url: "{{ config('api.ema') }}" + '/d0d381539195952bebe3518c56db64da', // CreateHumanresourceDocumentEmploymentStatusHistory
            type: 'POST',
            data: docForm,
            processData: false,
            contentType: false
          });

          // 5️⃣ Hubungkan status dan dokumen
          await $.post("{{ config('api.ema') }}" + '/5c99d26b5320d28a5893593d34b244ee', { // CreateEmploymentStatusDocument
            employmentstatushistoryid: resStatus.employmentstatushistoryid,
            docid: resDoc.docid
          });
        }

        // 6️⃣ Tutup modal & reload data
        hideLoading();
        toastr.success('Employment status added successfully');
        location.reload();

      } catch (err) {
        console.error(err);
        hideLoading();
        $('#employeeStatusModal').modal('show');
        toastr.error('Failed to save employment status');
      }
    }

    async function updateEmploymentStatus() {
      try {
        const empHistoryId = $('#employmentStatusHistoryId').val();
        const docId = $('#docStatusId').val();  // Dapatkan docId yang sudah ada

        // 1️⃣ Update status kepegawaian
        const formData = new FormData(document.getElementById('formEmployeeStatus'));
        formData.append('employmentstatushistoryid', empHistoryId);

        await $.ajax({
          url: "{{ config('api.ema') }}" + '/48a5284dd87feb48941873c18eef3f54', // UpdateEmploymentStatusHistory
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false
        });

        // 2️⃣ Update approval jika ada perubahan
        const statusApproval = $('#statusApproval').val();
        const activestatus = $('#statusActive').val();
        if (statusApproval !== '') {
          await $.post("{{ config('api.ema') }}" + '/4b341b52e3424df25a5f173a01e421c2', { // UpdateEmploymentStatusHistoryApproval
            employmentstatushistoryid: empHistoryId,
            approvalstatus: statusApproval,
            activestatus: activestatus
          });
        }

        // 3️⃣ Cek apakah dokumen baru perlu dibuat atau hanya diperbarui
        const newFile = $('#evidenceUpload')[0].files[0];
        const docForm = new FormData();
        docForm.append('name', $('#evidenceTitle').val());
        docForm.append('letternumber', $('#evidenceNumber').val());
        docForm.append('startdate', $('#evidenceDate').val());
        docForm.append('desc', $('#evidenceDescription').val());
        docForm.append('employeeidentitynumber', $('#employeeIdentityNumber').val());
        docForm.append('docsubtypemappingid', $('#evidenceType').val());
        if (newFile) {
          docForm.append('url', newFile);
        }
        let docRes;
        if (docId) {
          // Selalu update dokumen kalau sudah ada docId
          docForm.append('docid', docId);
          docRes = await $.ajax({
            url: "{{ config('api.ema') }}" + '/b9a9439be9bdf379c1779f598f78dbe8', // UpdateHumanresourceDocumentEmploymentStatusHistory
            type: 'POST',
            data: docForm,
            processData: false,
            contentType: false
          });
          // Dokumen sudah terhubung, tidak perlu create link lagi
        } else {
          // Buat dokumen baru (wajib ada file)
          if (!newFile) {
            hideLoading();
            $('#employeeStatusModal').modal('show');
            toastr.error('Silakan upload file dokumen baru.');
            return;
          }
          docRes = await $.ajax({
            url: "{{ config('api.ema') }}" + '/d0d381539195952bebe3518c56db64da', // CreateHumanresourceDocumentEmploymentStatusHistory
            type: 'POST',
            data: docForm,
            processData: false,
            contentType: false
          });

          // Hubungkan dokumen ke status kepegawaian (hanya untuk dokumen baru)
          await $.post("{{ config('api.ema') }}" + '/5c99d26b5320d28a5893593d34b244ee', { // CreateEmploymentStatusDocument
            employmentstatushistoryid: empHistoryId,
            docid: docRes.docid
          });
        }

        // 5️⃣ Tutup modal & reload data
        hideLoading();
        toastr.success('Employment status updated successfully');
        location.reload();

      } catch (err) {
        console.error(err);
        hideLoading();
        $('#employeeStatusModal').modal('show');
        toastr.error('Failed to update employment status');
      }
    }

    async function storeEmploymentRank() {
      try {
        const empNRP = $('#employeeIdentityNumberRank').val();

        // 3️⃣ Simpan data status kepegawaian baru
        const formData = new FormData(document.getElementById('formEmployeeRank'));
        const resRank = await $.ajax({
          url: "{{ config('api.ema') }}" + '/0ddc7b631a09aeef5ab174d68be236f2', // CreateEmploymentRankFunctionHistory
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false
        });

        // 4️⃣ Update approval dan active status jika ada perubahan
        const statusApprovalRank = $('#statusApprovalRank').val();
        const activestatusRank = $('#statusActiveRank').val();

        if (statusApprovalRank !== '') {
          await $.post("{{ config('api.ema') }}" + '/aa33ab4b1cf41ccf5a366b33026e8536', {  // UpdateEmploymentRankFunctionHistoryApproval
            employmentrankfunctionhistoryid: resRank.employmentrankfunctionhistoryid,
            approvalstatus: statusApprovalRank,
            activestatus: activestatusRank,
            approvaldate: new Date().toISOString().split('T')[0],
            approvalcomment: statusApprovalRank == null ? '' : (statusApprovalRank == '1' ? 'APPROVED' : 'DECLINED'),
          });
        }

        // 5️⃣  Tutup modal & reload data
        hideLoading();
        toastr.success(resRank.message || 'Employment rank added successfully');
        location.reload();
      } catch (err) {
        console.error(err);
        hideLoading();
        $('#employeeRankModal').modal('show');
        toastr.error(err.responseJSON?.message || 'Failed to save employment rank');
      }
    }

    async function updateEmploymentRank() {
      try {
        // 1️⃣ Update status kepegawaian
        const formData = new FormData(document.getElementById('formEmployeeRank'));
        formData.append('employmentrankfunctionhistoryid', $('#employmentRankFunctionHistoryId').val());

        await $.ajax({
          url: "{{ config('api.ema') }}" + '/7a305b1eaa8df33f4696bfe3a0182635', // UpdateEmploymentRankFunctionHistory
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false
        });

        // 5️⃣  Tutup modal & reload data
        hideLoading();
        toastr.success(formData.message || 'Employment rank added successfully');
        location.reload();
      } catch (err) {
        console.error(err);
        hideLoading();
        $('#employeeRankModal').modal('show');
        toastr.error(err.responseJSON?.message || 'Failed to save employment rank');
      }
    }

    async function storeEmploymentAcademic() {
      try {
        // 3️⃣ Simpan data status kepegawaian baru
        const formData = new FormData(document.getElementById('formEmployeeAcademic'));
        const resAcademic = await $.ajax({
          url: "{{ config('api.ema') }}" + '/7564bbe8a5a2a4db7f9aecb2010fc4c1', // CreateEmploymentFunctionHistory
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false
        });

        hideLoading();
        toastr.success(formData.message || 'Employment rank added successfully');
        location.reload();
      } catch (error) {
        console.error(error);
        hideLoading();
        $('#employeeAcademicModal').modal('show');
        toastr.error(error.responseJSON?.message || 'Failed to save employment academic position');
      }
    }

    async function updateEmploymentAcademic() {
      try {
        const employeeFunctionHistoryId = $('#employmentFunctionHistoryId').val();
        // 1️⃣ Update status academic position
        const formData = new FormData(document.getElementById('formEmployeeAcademic'));
        const resAcademic = await $.ajax({
          url: "{{ config('api.ema') }}" + '/10516c773cb7f88dc14e00e111346cdc', // UpdateEmploymentFunctionHistory
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false
        });

        const statusApprovalAcademicPosition = $('#statusApprovalAcademic').val();
        const activestatusAcademicPosition = $('#statusActiveAcademic').val();

        // 2️⃣ Update approval dan active status jika ada perubahan
        await $.post("{{ config('api.ema') }}" + '/aa33ab4b1cf41ccf5a366b33026e8536', {  // UpdateEmploymentRankFunctionHistoryApproval
          employmentrankfunctionhistoryid: employeeFunctionHistoryId,
          approvalstatus: statusApprovalAcademicPosition,
          activestatus: activestatusAcademicPosition,
          approvaldate: new Date().toISOString().split('T')[0],
          approvalcomment: statusApprovalAcademicPosition == null ? '' : (statusApprovalAcademicPosition == '1' ? 'APPROVED' : 'DECLINED'),
        });

        hideLoading();
        toastr.success(resAcademic.message || 'Employment rank added successfully');
        // location.reload();
      } catch (error) {
        console.error(error);
        hideLoading();
        $('#employeeAcademicModal').modal('show');
        toastr.error(error.responseJSON?.message || 'Failed to update employment academic position');
      }
    }

  });
</script>
