<script>
    let employeeIdentity = @json($employeeIdentifyNumber);
    let currentStep = 1;
    let employeeType = '';
    let employeeStatus = '';

    // ========================== STEPPER FUNCTION ==========================
    function initStepper(container, options = {}) {
      const $container = $(container);
      const $form = $container.find('form');
      const totalSteps = $container.find('.step').length;
      let currentStep = options.startStep || 1;

      function showStep(step) {
        $container.find('.step').addClass('d-none');
        $container.find(`.step-${step}`).removeClass('d-none');

        $container.find('.btn-prev').toggleClass('d-none', step === 1);
        $container.find('.btn-next').toggleClass('d-none', step === totalSteps);
        $container.find('.btn-submit').toggleClass('d-none', step !== totalSteps);

        // Indicator
        $container.find('.stepper-item').each(function () {
          const s = $(this).data('step');
          $(this)
            .toggleClass('active', s === step)
            .toggleClass('completed', s < step);
        });

        currentStep = step;
      }

      // NEXT
      $container.on('click', '.btn-next', function () {
        if ($form[0].checkValidity()) {
          showStep(currentStep + 1);
        } else {
          $form[0].reportValidity();
        }
      });

      // PREV
      $container.on('click', '.btn-prev', function () {
        showStep(currentStep - 1);
      });

      showStep(currentStep);
    }

    initStepper('#classificationModal');
    initStepper('#academicModal');
    initStepper('#inpassingModal');
    // ========================== END STEPPER FUNCTION ==========================

    // ========================== LOADING FUNCTIONS ==========================
    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }
    // ========================== END LOADING FUNCTIONS ==========================

    // ==========================
    // RENDER FUNCTIONS
    // ==========================
    function renderLecturer(p) {
      employeeType = p.employment_type_id;
      console.log(employeeType);
      
      employeeStatus = p.employee_status_id;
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
      $('#addClassificationData').data('identity_number', p.employee_identity_number).data('identify_number', p.identify_number).data('name', p.name);
    }

    function renderPositionHistory(data) {
      
    }

    function renderEducationHistory(data) {

    }

    function renderEmploymentRankFunctionHistory(data) {
      $('.inpassing').text(data.employmentrankname ?? '-');
    }

    function renderEmploymentStatusHistories(res) {
      $('#classificationTable').DataTable({
        destroy: true,
        processing: false,
        serverSide: false,
        searching: true,
        data: res.data,
        columns: [
          {data: null, title: '{{ lang("No") }}', render: (data, type, row, meta) => meta.row + 1},
          {data: 'employmentstatusname', title: '{{ lang("Employee Classification Details") }}'},
          {data: 'employmentcategoryname', title: '{{ lang("Employee Status") }}'},
          {data: 'startdate', title: '{{ lang("Start Date") }}', render:
            (data) => data ? new Date(data).toLocaleDateString('id-ID') : ''
          },
          {data: 'duration', title: '{{ lang("Duration") }}'},
          {data: 'activestatus', title: '{{ lang("Active Status") }}', render:
            (data) => {
              let badgeClass = 'bg-secondary';
              let text = '{{ lang("Unknown") }}';
              if (data === "1") badgeClass = 'bg-success', text = '{{ lang("Active") }}';
              else if (data === null) badgeClass = 'bg-warning' , text = '{{ lang("Pending") }}';
              else if (data === "0") badgeClass = 'bg-danger' , text = '{{ lang("Inactive") }}';
              return `<span class="badge ${badgeClass}">${text}</span>`;
            }
          },
          {data: 'approvalstatus', title: '{{ lang("Approval Status") }}', render:
            (data) => {
              let badgeClass = 'bg-secondary';
              let text = '{{ lang("New Submission") }}';
              if (data === "1") badgeClass = 'bg-success' , text = '{{ lang("Approved") }}';
              else if (data === null) badgeClass = 'bg-warning', text = '{{ lang("New Submission") }}';
              else if (data === "0") badgeClass = 'bg-danger', text = '{{ lang("Rejected") }}';
              return `<span class="badge ${badgeClass}">${text}</span>`;
            }
          },
          {data: null, title: '{{ lang("Actions") }}', render:
            (data, type, row) => `
              <button class="btn editClassificationData"><i class="text-warning fas fa-pen-to-square"></i></button>
            `
          }
        ]
      });
    }

    function renderEmploymentAcademicHistories(res){
      $('#academicTable').DataTable({
        destroy: true,
        processing: false,
        serverSide: false,
        searching: true,
        data: res.data,
        columns: [
          {data: null, title: '{{ lang("No") }}', render: (data, type, row, meta) => meta.row + 1},
          {data: 'employmentfunctionname', title: '{{ lang("Academic Position") }}'},
          {data: 'startdate', title: '{{ lang("Work Start Date") }}', render:
            (data) => data ? new Date(data).toLocaleDateString('id-ID') : ''
          },
          {data: 'duration', title: '{{ lang("Duration") }}'},
          {data: 'functionalpromotion', title: '{{ lang("Functional Promotion") }}'},
          {data: 'approvalstatus', title: '{{ lang("Approval Status") }}', render:
            (data) => {
              let badgeClass = 'bg-secondary';
              let text = '{{ lang("Active") }}';
              if (data === true) badgeClass = 'bg-success' , text = '{{ lang("Approved") }}';
              else if (data === null) badgeClass = 'bg-warning', text = '{{ lang("New Submission") }}';
              else if (data === false) badgeClass = 'bg-danger', text = '{{ lang("Rejected") }}';
              return `<span class="badge ${badgeClass}">${text}</span>`;
            }
          },
          {data: 'activestatus', title: '{{ lang("Active Status") }}', render:
            (data) => {
              let badgeClass = 'bg-secondary';
              let text = '{{ lang("Unknown") }}';
              if (data === true) badgeClass = 'bg-success', text = '{{ lang("Active") }}';
              else if (data === null) badgeClass = 'bg-warning' , text = '{{ lang("Pending") }}';
              else if (data === false) badgeClass = 'bg-danger' , text = '{{ lang("Inactive") }}';
              return `<span class="badge ${badgeClass}">${text}</span>`;
            }
          },
          {data: null, title: '{{ lang("Actions") }}', render:
            (data, type, row) => `
              <button class="btn"><i class="text-warning fas fa-pen-to-square"></i></button>
            `
          }
        ]
      });
    }

    function renderEmploymentInpassingHistories(res){
      $('#inpassingTable').DataTable({
        destroy: true,
        processing: false,
        serverSide: false,
        searching: true,
        data: res.data,
        columns: [
          {data: null, title: '{{ lang("No") }}', render: (data, type, row, meta) => meta.row + 1},
          {data: 'employmentrankname', title: '{{ lang("Inpassing and Rank") }}'},
          {data: 'startdate', title: '{{ lang("Start Date") }}', render:
            (data) => data ? new Date(data).toLocaleDateString('id-ID') : ''
          },
          {data: 'duration', title: '{{ lang("Duration") }}'},
          {data: 'rankpromotion', title: '{{ lang("Class Promotion") }}'},
          {data: 'activestatus', title: '{{ lang("Active Status") }}', render:
            (data) => {
              let badgeClass = 'bg-secondary';
              let text = '{{ lang("Unknown") }}';
              if (data === "1") badgeClass = 'bg-success', text = '{{ lang("Active") }}';
              else if (data === null) badgeClass = 'bg-warning' , text = '{{ lang("Pending") }}';
              else if (data === "0") badgeClass = 'bg-danger' , text = '{{ lang("Inactive") }}';
              return `<span class="badge ${badgeClass}">${text}</span>`;
            }
          },
          {data: 'approvalstatus', title: '{{ lang("Approval Status") }}', render:
            (data) => {
              let badgeClass = 'bg-secondary';
              let text = '{{ lang("New Submission") }}';
              if (data === "1") badgeClass = 'bg-success' , text = '{{ lang("Approved") }}';
              else if (data === null) badgeClass = 'bg-warning', text = '{{ lang("New Submission") }}';
              else if (data === "0") badgeClass = 'bg-danger', text = '{{ lang("Rejected") }}';
              return `<span class="badge ${badgeClass}">${text}</span>`;
            }
          },
          {data: null, title: '{{ lang("Actions") }}', render:
            (data, type, row) => `
              <button class="btn"><i class="text-warning fas fa-pen-to-square"></i></button>
            `
          }
        ]
      });
    }


    // ==========================
    // FETCH FUNCTIONS (RETURN PROMISE)
    // ==========================
    function fetchLecturer() {
      let url = "{{ config('api.ema') }}" + '/77a5b48a29591d1639eb4d02ed7fc07b/' + employeeIdentity; // GetEmployee
      return $.getJSON(url).fail(err => console.error('Lecturer:', err));
    }

    function fetchPositionHistory() {
      let url = "{{ config('api.ema') }}" + '/54a1ed72613fe023c6d66921ee66844f/1/' + employeeIdentity; // GetEmployeePositionHistory
      return $.getJSON(url).fail(err => console.error('Position History:', err));
    }

    function fetchEducationHistory() {
      let url = "{{ config('api.ema') }}" + '/2e029f22248e8141d6cdb669198d51be/' + employeeIdentity + '/0/0/0/1/0/1'; // GetEmployeeEducationHistory
      return $.getJSON(url).fail(err => console.error('Education History:', err));
    }

    function fetchEmploymentStatusHistories()
    {
      let url = "{{ config('api.ema') }}" + '/d07209edfe3cc7eff70dee0985469658/' + employeeIdentity; // GetEmploymentStatusHistory loop table
      return $.getJSON(url).fail(err => console.error('Employment Status Histories:', err));
    }

    function fetchEmploymentStatusHistory()
    {
      let url = "{{ config('api.ema') }}" + '/d07209edfe3cc7eff70dee0985469658/' + employeeIdentity + '/0/1'; // GetEmploymentStatusHistory
      return $.getJSON(url).fail(err => console.error('Employment Status History:', err));
    }

    function fetchEmploymentFunctionalHistories()
    {
      let url = "{{ config('api.ema') }}" + '/97e741e5c02ee4098ed4cf5c5cabbd01/' + employeeIdentity; // GetEmploymentFunctionHistory loop table
      return $.getJSON(url).fail(err => console.error('Employment Functional Histories:', err));
    }

    function fetchEmploymentFunctionHistory()
    {
      let url = "{{ config('api.ema') }}" + '/97e741e5c02ee4098ed4cf5c5cabbd01/' + employeeIdentity + '/0/1'; // GetEmploymentFunctionHistory
      return $.getJSON(url).fail(err => console.error('Employment Function History:', err));
    }

    function fetchEmploymentRankFunctionHistory()
    {
      let url = "{{ config('api.ema') }}" + '/af242c955b79a62d78df57ea84168e42/' + employeeIdentity + '/0/1'; // GetEmploymentRankFunctionHistory
      return $.getJSON(url).fail(err => console.error('Employment Rank Function History:', err));
    }

    function fetchEmploymentInpassingHistories()
    {
      let url = "{{ config('api.ema') }}" + '/af242c955b79a62d78df57ea84168e42/' + employeeIdentity; // GetEmploymentRankFunctionHistory loop table
      return $.getJSON(url).fail(err => console.error('Employment Rank Function Histories:', err));
    }

    // ==========================
    // INIT PAGE
    // ==========================
    function initEmployeePage() {
      showLoading();

      Promise.allSettled([
        fetchLecturer(),
        fetchPositionHistory(),
        fetchEducationHistory(),
        fetchEmploymentStatusHistories(),
        fetchEmploymentFunctionalHistories(),
        fetchEmploymentStatusHistory(),
        fetchEmploymentFunctionHistory(),
        fetchEmploymentRankFunctionHistory(),
        fetchEmploymentInpassingHistories()
      ])
      .then(results => {
        // Lecturer
        if (results[0].status === 'fulfilled') {
          renderLecturer(results[0].value.Data[0]);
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
          renderEmploymentStatusHistories(results[3].value);
        } else {
          console.warn('Employment Status Histories gagal diambil:', results[3].reason);
        }

        if (results[4].status === 'fulfilled') {
          renderEmploymentAcademicHistories(results[4].value);
        } else {
          console.warn('Employment Academic Histories gagal diambil:', results[4].reason);
        }

        if (results[5].status === 'fulfilled') {
          $('#lastEmploymentStatusHistoryId').val(results[5].value.data[0]?.employmentstatushistoryid);
        } else {
          console.warn('Employment Status History gagal diambil:', results[5].reason);
        }

        // Employment Rank Function History
        if (results[7].status === 'fulfilled') {
          renderEmploymentRankFunctionHistory(results[7].value.data[0]);
        } else {
          console.warn('Employment Rank Function History gagal diambil:', results[7].reason);
        }

        // employment rank histories
        if (results[8].status === 'fulfilled') {
          renderEmploymentInpassingHistories(results[8].value);
        } else {
          console.warn('Employment Inpassing Histories gagal diambil:', results[8].reason);
        }
      })
      .finally(() => {
        hideLoading();
      });
    }


    // ==========================
    // AUTO RUN
    // ==========================
    $(document).ready(function() {
      initEmployeePage();

      $('#selectClassificationDetails').select2(data_select2({
        placeholder: "{{ lang('Employee Classification Details') }}",
        dropdownParent: $('#classificationModal'),
        url: "{{ config('api.ema') }}" + '/b26a98ce2dcf27a19d94ffc201d1b328/0/0/1',
        callback: (response) => response.data.map(item => ({
          id: item.id,
          text: item.name
        }))
      }));
  
      $('#selectEmployeeStatus').select2(data_select2({
        placeholder: "{{ lang('Employee Status') }}",
        dropdownParent: $('#classificationModal'),
        url: "{{ config('api.ema') }}" + '/d71df24d732f13050f0b2b3fab395786',
        callback: (response) => response.data.map(item => ({
          id: item.id,
          text: item.name
        }))
      }));

      $('#selectAcademicPosition').select2(data_select2({
        placeholder: "{{ lang('Lecturer Academic Position') }}",
        dropdownParent: $('#academicModal'),
        url: "{{ config('api.ema') }}" + '/79663a73db8d080be13ee387c057585d/0/0/1',
        callback: (response) => response.data.map(item => ({
          id: item.id,
          text: item.name
        }))
      }));

      $('#selectLecturerRank').select2(data_select2({
        placeholder: "{{ lang('Lecturer Rank') }}",
        dropdownParent: $('#inpassingModal'),
        url: "{{ config('api.ema') }}" + '/06142ac7337f51ef376672a4ffc45338',
        callback: (response) => response.data.map(item => ({
          id: item.rankid,
          text: item.rankname
        }))
      }));

      $('#addClassificationData').click(function() {
        $('#classificationModal').modal('show');
      });

      $('#addAcademicData').click(function() {
        $('#academicModal').modal('show');
      });

      $('#addInpassingData').click(function() {
        $('#inpassingModal').modal('show');
      });
    });
</script>