<script>
  const monthsID = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
  ];


  $(document).ready(function() {
    let dt_classification;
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
      $('.employee-position').text(p.positionname ?? '-');
      $('.employee-delegation').text(
        p.position_delegation_history
          ? `${p.position_delegation_history.position_type.abbreviation} - ${p.position_delegation_history.position.detail_name}`
          : '-'
      );
      $('.employee-status-name').text(p.employee_status ?? '-');
      $('.employment-period').text(p.lamakerja ?? '-');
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

    function renderEmploymentRankFunctionHistory(data) {
      $('.inpassing').text(data.employmentrankname ?? '-');
    }

    function renderEmploymentStatusHistories(classification) {
      dt_classification = initDataTable('#classificationDetails', classification || []);
    }

    $(document).on('click', '.btn-classification-detail', function(){
      showLoading();
      const encoded = $(this).attr('data-classification');
      try {
        const classificationData = JSON.parse(decodeURIComponent(encoded));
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

    // ==========================
    // FETCH FUNCTIONS (RETURN PROMISE)
    // ==========================
    function fetchEmployee() {
      let url = "{{ config('api.ema') }}" + '/77a5b48a29591d1639eb4d02ed7fc07b/' + employeeIdentity; // GetEmployee
      return $.getJSON(url);
    }

    function fetchPositionHistory() {
      let url = "{{ config('api.ema') }}" + '/54a1ed72613fe023c6d66921ee66844f/1/' + employeeIdentity; // GetEmployeePositionHistory
      return $.getJSON(url)
        .done(res => console.log('Position History:', res))
        .fail(err => console.error('Position History:', err));
    }

    function fetchEducationHistory() {
      let url = "{{ config('api.ema') }}" + '/2e029f22248e8141d6cdb669198d51be/' + employeeIdentity + '/0/0/0/1/0/1'; // GetEmployeeEducationHistory
      return $.getJSON(url)
        .done(res => console.log('Education History:', res))
        .fail(err => console.error('Education History:', err));
    }

    function fetchEmployeeCode()
    {
      let url = "{{ config('api.ema') }}" + '/b2f46c462f2755c4362d2db4822fea6a/' + employeeIdentity; // GetEmployeeLecturerCode
      return $.getJSON(url)
        .done(res => console.log('Lecturer Code:', res))
        .fail(err => console.error('Lecturer Code:', err));
    }

    function fetchEmploymentStatusHistories()
    {
      let url = "{{ config('api.ema') }}" + '/d07209edfe3cc7eff70dee0985469658/' + employeeIdentity; // GetEmploymentStatusHistory loop table
      return $.getJSON(url);
    }

    function fetchEmploymentStatusHistory()
    {
      let url = "{{ config('api.ema') }}" + '/d07209edfe3cc7eff70dee0985469658/' + employeeIdentity + '/0/1'; // GetEmploymentStatusHistory
      return $.getJSON(url)
        .done(res => console.log('Employment Status History:', res))
        .fail(err => console.error('Employment Status History:', err));
    }

    function fetchEmploymentFunctionHistory()
    {
      let url = "{{ config('api.ema') }}" + '/97e741e5c02ee4098ed4cf5c5cabbd01/' + employeeIdentity + '/0/1'; // GetEmploymentFunctionHistory
      return $.getJSON(url)
        .done(res => console.log('Employment Function History:', res))
        .fail(err => console.error('Employment Function History:', err));
    }

    function fetchEmploymentRankFunctionHistory()
    {
      let url = "{{ config('api.ema') }}" + '/af242c955b79a62d78df57ea84168e42/' + employeeIdentity + '/0/1'; // GetEmploymentRankFunctionHistory
      return $.getJSON(url)
        .done(res => console.log('Employment Rank Function History:', res))
        .fail(err => console.error('Employment Rank Function History:', err));
    }

    function initEmployeePage() {
      showLoading();

      Promise.allSettled([
        fetchEmployee(),
        fetchPositionHistory(),
        fetchEducationHistory(),
        fetchEmploymentStatusHistories(),
        fetchEmploymentStatusHistory(),
        fetchEmploymentFunctionHistory(),
        fetchEmploymentRankFunctionHistory()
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

        // Employment Status Histories
        if (results[3].status === 'fulfilled') {
          renderEmploymentStatusHistories(results[3].value.data);
        } else {
          console.warn('Employment Status Histories gagal diambil:', results[3].reason);
        }

        // Employment Rank Function History
        if (results[6].status === 'fulfilled') {
          renderEmploymentRankFunctionHistory(results[6].value.data[0]);
        } else {
          console.warn('Employment Rank Function History gagal diambil:', results[6].reason);
        }
      })
      .finally(() => {
        hideLoading();
      });
    }

    function initDataTable(selector, data) {
      const defaultOrderMap = {
        '#classificationDetails': [[5, 'asc']],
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
        ]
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
        if (selector === '#classificationDetails') {
          showLoading();
          $.ajax({
            url: "{{ config('api.ema') }}" + '/77a5b48a29591d1639eb4d02ed7fc07b/' + employeeIdentity, // GetEmployee
            type: 'get',
            success: function(res){
              console.log(res);
              $('#employeeName').val(res.Data[0].name);
              $('#employeeIdentifyNumber').val(res.Data[0].identify_number);
              if (res.Data[0].identify_number) {
                $('#employeeIdentityNumber').val(res.Data[0].employee_identity_number);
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
                $('#employeeIdentityNumber').val(res.Data[0].employee_identity_number);
                $('#employeeIdentifyNumber').attr('readonly', false);
                $('.nrp-availablity').text('');
              }
              $('#formModeStatus').val('add');
              hideLoading();
              $('#employeeStatusModal').modal('show');
            },
            error: function(err){
              console.log(err);
              $('#employeeStatusModal').modal('show');
            }
          });
        } else if (selector === '#academicPositions') {
          console.log('Add Academic Position button clicked');
        } else if (selector === '#functionalPositions') {
          console.log('Add Functional Position button clicked');
        } else if (selector === '#inpassingPromotions') {
          console.log('Add Inpassing Promotion button clicked');
        }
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
    });

    $('#employeeStatus').change(function() {
      const selectedStatus = $(this).find('option:selected').text();
      if (selectedStatus === 'PNS') {
        $('.civil-servant-nip').html(`{{ lang('Civil Servant NIP') }} <span class="text-danger">*</span>`).attr('required', true);
      } else if (selectedStatus === 'Non PNS' || selectedStatus === 'PPPK') {
        $('.civil-servant-nip').html(`{{ lang('Civil Servant NIP') }}`).removeAttr('required');
        $('.civil-servant-nip').val('');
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

    async function storeEmploymentStatus() {
      try {
        const empNumber = $('#employeeIdentityNumber').val();

        // 1️⃣ Cek status aktif sebelumnya
        const check = await $.get("{{ config('api.ema') }}" +  `/d07209edfe3cc7eff70dee0985469658/${empNumber}/0/1`); //GetEmploymentStatusHistory
        if (check.data && check.data.length > 0) {
          const currentActive = check.data[0];

          // 2️⃣ Nonaktifkan status aktif sebelumnya
          await $.post("{{ config('api.ema') }}" + '/54cf91b5670fd7c3e85332beff4bbcbc', { // UpdateEmploymentStatusHistoryNonActive
            employmentstatushistoryid: currentActive.employmentstatushistoryid,
            activestatus: 0,
            enddate: new Date().toISOString().split('T')[0]
          });
        }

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
            approvalcomment: statusApproval == '1' ? 'APPROVED' : 'DECLINED',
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
        }

        // Hubungkan dokumen ke status kepegawaian
        await $.post("{{ config('api.ema') }}" + '/5c99d26b5320d28a5893593d34b244ee', { // CreateEmploymentStatusDocument
          employmentstatushistoryid: empHistoryId,
          docid: docRes.docid
        });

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

  });
</script>
