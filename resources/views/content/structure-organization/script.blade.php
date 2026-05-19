<script>
  $(document).ready(function(){
    // ===================== initialization =====================
    let sotkData = @json($data);
    let currentTable = null;
    let currentConfig = null;
    let currentStepPosition = 1;
    let savedPositionId = null;
    let dt_jobdesc;
    console.log('SOTK Data:', sotkData.orgverid);

    $('#orgverid').val(sotkData.orgverid);
    $('#orgvername').val(sotkData.orgvername);
    $('#orgverdesc').val(sotkData.orgverdesc);
    $('#activestatus').val(sotkData.activestatus);
    if (sotkData.activestatus == 1) {
      $('#statusdisplay').empty().append(new Option('No', '0')).append(new Option('Yes', '1', true, true)).trigger('change');
    } else {
      $('#statusdisplay').empty().append(new Option('No', '0', true, true)).append(new Option('Yes', '1')).trigger('change');
    }
    if(sotkData.orgverprevid){
      let previousSotkOption = new Option(sotkData.orgverprevname, sotkData.orgverprevid, true, true);
      $('#orgverprevid').append(previousSotkOption).trigger('change');
    }

    $(document).on('shown.bs.modal', '.modal', function () {
      $(this).find('.flatpickr').each(function () {
        flatpickr(this, {
          dateFormat: "Y-m-d",
          allowInput: true
        });
      });
    });

    // ===================== loading overlay =====================
    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

    // ===================== select2 =====================
    $('#orgverprevid').select2(data_select2({
      placeholder: 'Select Previous SOTK',
      url: "{{ config('api.ema') }}" + '/4c76e10c981326a6fa92231afd15d068',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.orgverid,
              text: item.orgvername,
          }
        })
    }));

    $('#hasParentStructure').on('change', function() {
      if (this.value === '1') {
        $('#parentStructure').prop('disabled', false);
        $('#parentStructure').select2(data_select2({
          placeholder: 'Select Parent Structure',
          dropdownParent: $('#modal-structure'),
          url: "{{ config('api.ema') }}" + '/0f539ca0f07cc61ca4d8b8728be3abe0/' + sotkData.orgverid, // ViewWorklocation
          callback: (response) => response.data.map(function(item) {
              return {
                  id: item.worklocationid,
                  text: item.name,
                  tier: item.tier,
                  subtier: item.subtier
              }
            })
        }));

        $('#parentStructure').on('select2:select', function(e) {
          let selectedData = e.params.data;
          $('#structureTier').val(parseInt(selectedData.tier));
          $('#displayOrder').val(parseInt(selectedData.subtier));
        });
      } else {
        $('#parentStructure').prop('disabled', true).val(null).trigger('change');
      }
    });

    $('#hasPreviousStructure').on('change', function() {
      if (this.value === '1') {
        $('#previousStructure').prop('disabled', false);
        $('#previousStructure').select2(data_select2({
          placeholder: 'Select Previous Structure',
          dropdownParent: $('#modal-structure'),
          url: "{{ config('api.ema') }}" + '/23ae2d0c8be40bf0fad561a554101644/' + sotkData.orgverprevid, // GetOrganizationalStructureVersionWorklocationPrev
          callback: (response) => response.data.map(function(item) {
            return {
                  id: item.worklocationid,
                  text: item.worklocationname,
              }
            })
        }));
      } else {
        $('#previousStructure').prop('disabled', true).val(null).trigger('change');
      }
    });

    $('#humanResourceDoc').select2(data_select2({
      placeholder: 'Select Decree',
      dropdownParent: $('#modal-structure'),
      url: "{{ config('api.ema') }}" + '/539377bbba3b257766056fe60bc04c98/' + sotkData.orgverid, // GetHumanresourceDocumentSotk
      callback: (response) => response.data.map(function(item) {
          return {
            id: item.docid,
            text: item.docname,
          }
        })
      }));

    $('#workLocationCategory').select2(data_select2({
      placeholder: 'Select Structure Category',
      dropdownParent: $('#modal-structure'),
      url: "{{ config('api.ema') }}" + '/26b10f3993d0149eef8027533a0a8050/0/1', // GetWorklocationCategory
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.name,
          }
        })
    }));

    $('#positionCategory').select2(data_select2({
      placeholder: 'Select Position Category',
      dropdownParent: $('#modal-position'),
      url: "{{ config('api.ema') }}" + '/d707940521a9c64579d7c70d7bf5089b/0/1',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.name,
          }
        })
    }));

    // Position Boss logic
    $('#hasBoss').on('change', function() {
      if (this.value === '1') {
        $('#positionBoss').prop('disabled', false);
        $('#positionBoss').select2(data_select2({
      placeholder: 'Select Position Boss',
      dropdownParent: $('#modal-position'),
      url: "{{ config('api.ema') }}" + '/3dc0984f96abc8947f046c225c87e47e/' + sotkData.orgverid + '/0/0/0/1',
      callback: (response) => response.data.map(function(item) {
        return {
          id: item.positionid,
          text: item.name,
        }
      })
        }));
      } else {
        $('#positionBoss').prop('disabled', true).val(null).trigger('change');
      }
    });

    // Position Previous logic
    $('#hasPreviousPosition').on('change', function() {
      if (this.value === '1') {
        $('#positionPrevious').prop('disabled', false);
        $('#positionPrevious').select2(data_select2({
      placeholder: 'Select Position Previous',
      dropdownParent: $('#modal-position'),
      url: "{{ config('api.ema') }}" + '/3dc0984f96abc8947f046c225c87e47e/' + sotkData.orgverprevid,
      callback: (response) => response.data.map(function(item) {
        return {
          id: item.positionid,
          text: item.name,
        }
      })
        }));
      } else {
        $('#positionPrevious').prop('disabled', true).val(null).trigger('change');
      }
    });

    $('#positionOnStructure').select2(data_select2({
      placeholder: 'Select Position On Structure',
      dropdownParent: $('#modal-position'),
      url: "{{ config('api.ema') }}" + '/64d4f7003b9cc79b015f2abad3be857d/' + sotkData.orgverid, // GetWorklocation
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.worklocationid,
              text: item.name,
          }
        })
    }));

    $('#jobDescType').select2(data_select2({
      placeholder: 'Select Type',
      dropdownParent: $('#modal-jobdesc'),
      url: "{{ config('api.ema') }}" + '/ca78db7c378e2b83ca331e797f3371c0/0/1', // GetWorklocation
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.name,
          }
        })
    }));

    // ===================== logika pengkondisian =====================
    $('#add-doc-decree').on('click', function () {
      $('#humanResourceDoc').val(null).trigger('change');
      $('#humanResourceDoc').prop('disabled', true).prop('readonly', true);
      $('.form-decree').removeClass('d-none');

      $('#info-upload-decree').html(`
        <small>
          If the previous decree already exists, then you don't need to upload a new decree,
          <a href="#" id="choose-decree">click here to choose a decree</a>.
        </small>
      `);
    });

    // Delegasi event untuk dynamic element (#choose-decree)
    $(document).on('click', '#choose-decree', function (e) {
      e.preventDefault();
      $('#humanResourceDoc').prop('disabled', false).prop('readonly', false);
      $('#humanResourceDoc').val(null).trigger('change');
      $('#humanResourceDoc').focus();
      // Balikin kondisi awal
      $('.form-decree').addClass('d-none');

      $('#info-upload-decree').html(`
        <small>
          {{lang('If the previous decision letter does not exist or is not found then you can upload a new decision letter')}}
        </small>
        <button type="button" class="btn btn-decree btn-link fs-6 px-1" id="add-doc-decree">{{ lang('Here') }}</button>
      `);
    });

    $(document).on('click', '#add-doc-decree', function () {
      $('.form-decree').removeClass('d-none');
      $('#humanResourceDoc').prop('disabled', true).prop('readonly', true);
      $('#humanResourceDoc').val(null).trigger('change');
      $('#info-upload-decree').html(`
        <small>
          If the previous decree already exists, then you don't need to upload a new decree,
          <button type="button" class="btn btn-decree btn-link fs-6 px-1" id="add-doc-decree">{{ lang('Here') }}</button>
        </small>
      `);
    });

    function updateStepPosition() {
      // Sembunyikan semua step
      $("#modal-position .step-content").addClass("d-none");
      // Tampilkan step aktif
      $("#modal-position .step-" + currentStepPosition + "-position").removeClass("d-none");

      // Update header title sesuai step
      let titleText = currentStepPosition === 1 ? "Position Data" : "Job Description";
      $("#modal-position .step-title-position").text(titleText);

      // Atur tombol
      if (currentStepPosition === 1) {
        $("#modal-position .position-btn-prev").addClass("d-none");
        $("#modal-position .position-btn-next").removeClass("d-none");
        $("#modal-position .position-btn-submit").addClass("d-none");
      } else if (currentStepPosition === 2) {
        $("#modal-position .position-btn-prev").removeClass("d-none");
        $("#modal-position .position-btn-next").addClass("d-none");
        $("#modal-position .position-btn-submit").removeClass("d-none");
      }
    }

    function resetModalPosition() {
      // Reset step wizard
      currentStepPosition = 1;
      updateStepPosition();

      // Reset form step1
      if ($('#form-position-step1')[0]?.reset) {
        $('#form-position-step1')[0].reset();
      }
      $('#positionId').val('');
      $('#positionActiveStatus').val('');

      // Reset form step2
      if ($('#form-position-step2')[0]?.reset) {
        $('#form-position-step2')[0].reset();
      }

      // Kosongkan input teks & textarea manual (kalau ada yg tidak masuk form.reset)
      $('#form-position-step1 input[type=text], #form-position-step1 textarea').val('');
      $('#form-position-step2 input[type=text], #form-position-step2 textarea').val('');

      // Reset select / select2
      $('#positionCategory, #hasBoss, #hasPreviousPosition, #positionOnStructure, #positionBoss, #positionPrevious, #positionMainStatus')
        .val('')
        .trigger('change');

      // Reset flatpickr (jika dipakai)
      if ($('#positionStartDate')[0]?._flatpickr) {
        $('#positionStartDate')[0]._flatpickr.clear();
      } else {
        $('#positionStartDate').val('');
      }

      // Reset step2 field
      $('#jobdescPositionName').val('');

      // Reset DataTable
      if (typeof dt_jobdesc !== 'undefined' && $.fn.DataTable.isDataTable('#jobdesc-table')) {
        dt_jobdesc.clear().draw();
      }

      // Reset variabel global
      savedPositionId = null;

      // Balik ke step1 tampilan
      $('#form-position-step2').addClass('d-none');
      $('#form-position-step1').removeClass('d-none');
      $('.step-title').text('Position Data');
    }

    // Bind ke modal hidden
    $('#modal-position').on('hidden.bs.modal', function () {
      resetModalPosition();
    });

    // save modal position
    $(document).on('click', '.btn-save-position', function() {
      resetModalPosition();
      $('#modal-position').modal('hide');
      if (dt_position !== undefined) {
        dt_position.ajax.reload();
      }
    });

    // Saat modal dibuka (add/edit)
    $(document).on('shown.bs.modal', '#modal-position', function () {
      let positionId = $('#positionId').val() || savedPositionId;

      if (!positionId) return; // add mode, jangan load datatable

      if (!$.fn.DataTable.isDataTable('#jobdesc-table')) {
        dt_jobdesc = initDataTable(
          '#jobdesc-table',
          "{{ config('api.ema') }}" + '/05efc8706ecd2f452e4e09fdec0d5b6c/' + positionId,
          [
            { title: "No", data: null, render: (d,t,r,m) => m.row + 1 },
            { title: "Description Position", data: "desc" },
            { title: "Type", data: "typename" },
            { title: "Status", data: "activestatus", render: d => d == 1 ? "Active" : "Inactive" },
            {
              title: "Actions",
              data: null,
              orderable: false,
              render: function(data, type, full, meta) {
                let json = encodeURIComponent(JSON.stringify(full));
                return `
                  <button type="button" class="btn btn-sm btn-warning btn-edit-jobdesc" data-jobdesc-json='${json}'>
                    <i class="fas fa-edit"></i>
                  </button>
                `;
              }
            }
          ],
          [], // columnDefs opsional
          '#modal-jobdesc',
          [
            {
              text: '<i class="bx bx-plus"></i> Add Job Description',
              className: 'btn btn-sm btn-success add-jobdesc-btn'
            }
          ]
        );
      } else {
        dt_jobdesc.clear().draw(); // kosongin dulu biar data lama ga nongol
        dt_jobdesc.ajax.url("{{ config('api.ema') }}" + '/05efc8706ecd2f452e4e09fdec0d5b6c/' + positionId).load();
      }
    });

    // Next
    $("#modal-position .position-btn-next").on("click", function () {
      currentStepPosition++;
      updateStepPosition();
    });

    // Previous
    $("#modal-position .position-btn-prev").on("click", function () {
      currentStepPosition--;
      updateStepPosition();
    });

    // Init pertama
    updateStepPosition();

    // Sinkron nama position ke jobdesc
    $('#positionName').on('input', function() {
      let val = $(this).val();
      $('#jobdescPositionName').val(val);
    });

    // ===================== function table inisiasi =====================
    function initDataTable(selector, url, columns, columnDefs, modalId, customButtons = []) {
      let dt = $(selector).DataTable({
        ajax: url,
        columns: columns,
        columnDefs: columnDefs,
        order: [[0, 'asc']], // default order by first col
        dom: '<"card-header d-flex flex-wrap justify-content-between align-items-center mb-2"' +
          '<"head-label text-center mb-2 mb-md-0">' +
          '<"dt-action-buttons text-end"B>' +
          '>' +
          '<"row"' +
          '<"col-sm-12 col-md-6"l>' +
          '<"col-sm-12 col-md-6 d-flex justify-content-md-end"f>' +
          '>' +
          't' +
          '<"row"' +
          '<"col-sm-12 col-md-6"i>' +
          '<"col-sm-12 col-md-6"p>' +
          '>',
        displayLength: 10,
        lengthMenu: [10, 25, 50, 100],
        buttons: [
          {
            extend: 'csv',
            className: 'btn btn-sm btn-outline-success',
            text: '<i class="bx bx-spreadsheet me-1"></i> CSV'
          },
          {
            extend: 'pdf',
            className: 'btn btn-sm btn-danger',
            text: '<i class="bx bxs-file-pdf me-1"></i> PDF'
          },
          ...customButtons
        ],
        responsive: true
      });

      dt.on('xhr.dt', function (e, settings, json, xhr) {
        if (json && json.data) {
          // Cek apakah data kosong atau tidak
          if (json.data.length === 0) {
            $(modalId).find('.dataTables_empty').text('No data available');
          }
        }
      });

      $(modalId).on('hide.bs.modal', function(e) {
        if ($('.select2-container--open').length) {
          e.preventDefault();
        }
      });

      return dt;
    }

    // Untuk structure
    $(document).on('click', '#table-structure_wrapper .add-structure-btn', function () {
      let modal = $('#modal-structure');
      modal.find('form')[0].reset();
      modal.find('form').attr('data-mode', 'add').removeAttr('data-id');
      modal.find('.modal-title').text('Add Structure');
      $('#modal-structure').modal('show');
    });

    // Untuk position
    $(document).on('click', '#table-position_wrapper .add-position-btn', function () {
      let modal = $('#modal-position');
      modal.find('form')[0].reset();
      modal.find('form').attr('data-mode', 'add').removeAttr('data-id');
      modal.find('.modal-title').text('Add Position');
      modal.find('#positionCode').val('').attr('readonly', true);
      $('#modal-position').modal('show');
    });

    // untuk jobdesc
    $(document).on('click', '#jobdesc-table_wrapper .add-jobdesc-btn', function () {
      let modal = $('#modal-jobdesc');
      modal.find('form')[0].reset();
      modal.find('form').attr('data-mode', 'add').removeAttr('data-id');
      modal.find('.modal-title').text('Add Job Description');
      modal.find('#positionActiveStatus').val('0');
      $('#modal-jobdesc').modal('show');
    });

    // edit strukture
    $(document).on('click', '.btn-edit-structure', function() {
      let worklocationJson = $(this).data('worklocation-json');
      let worklocationItem = JSON.parse(decodeURIComponent(worklocationJson));
      let modal = $('#modal-structure');
      let titleModal = worklocationItem.worklocationid ? 'Edit Structure' : 'Add Structure';
      modal.find('.modal-title').text(titleModal);
      if (worklocationItem.categoryid) {
        $.ajax({
          url: "{{ config('api.ema') }}" + '/26b10f3993d0149eef8027533a0a8050/' + worklocationItem.categoryid + '/1',
          type: 'GET',
          success: function(res) {
            let structureCategory = res.data[0];
            modal.find('#workLocationCategory').empty();
            let option = new Option(structureCategory.name, structureCategory.id, true, true);
            modal.find('#workLocationCategory').append(option).trigger('change');
          }
        });
      }
      if (worklocationItem.parentid) {
        modal.find('#hasParentStructure').val('1').trigger('change');
        if (modal.find('#parentStructure option[value="' + worklocationItem.parentid + '"]').length === 0) {
          let option = new Option(worklocationItem.parentname, worklocationItem.parentid, true, true);
          modal.find('#parentStructure').append(option);
        }
        modal.find('#structureTier').val(worklocationItem.tier);
        modal.find('#parentStructure').val(worklocationItem.parentid).trigger('change');
      } else {
        modal.find('#hasParentStructure').val('0').trigger('change');
        modal.find('#parentStructure').val(null).trigger('change');
      }
      if (worklocationItem.worklocationprevid) {
        modal.find('#hasPreviousStructure').val('1').trigger('change');
        if (modal.find('#previousStructure option[value="' + worklocationItem.worklocationprevid + '"]').length === 0) {
          let option = new Option(worklocationItem.worklocationsprevname, worklocationItem.worklocationprevid, true, true);
          modal.find('#previousStructure').append(option);
        }
        modal.find('#previousStructure').val(worklocationItem.worklocationprevid).trigger('change');
      } else {
        modal.find('#hasPreviousStructure').val('0').trigger('change');
        modal.find('#previousStructure').val(null).trigger('change');
      }
      if (worklocationItem.docid) {
        modal.find('#humanResourceDoc').empty();
        let option = new Option(worklocationItem.docname, worklocationItem.docid, true, true);
        modal.find('#humanResourceDoc').append(option).trigger('change');
        modal.find('#humanResourceDoc').prop('disabled', false).prop('readonly', false);
        $('#info-upload-decree').html(`
          <small>
            {{lang('If the previous decision letter does not exist or is not found then you can upload a new decision letter')}}
          </small>
          <button type="button" class="btn btn-decree btn-link fs-6 px-1" id="add-doc-decree">{{ lang('Here') }}</button>
        `);
      } else {
        modal.find('#humanResourceDoc').val(null).trigger('change');
        modal.find('#humanResourceDoc').prop('disabled', true).prop('readonly', true);
        $('.form-decree').removeClass('d-none');
        $('#info-upload-decree').html(`
          <small>
            If the previous decree already exists, then you don't need to upload a new decree,
            <button type="button" class="btn btn-decree btn-link fs-6 px-1" id="add-doc-decree">{{ lang('Here') }}</button>
          </small>
        `);
      }
      modal.find('#structureName').val(worklocationItem.name);
      modal.find('#structureCode').val(worklocationItem.code);
      modal.find('#structureDescription').val(worklocationItem.desc);
      modal.find('#startDate').val(worklocationItem.startdate);
      modal.find('#letterTitle').val(worklocationItem.docname);
      modal.find('#letterNumber').val(worklocationItem.docletternumber);
      modal.find('#structureTier').val(worklocationItem.tier);
      modal.find('#displayOrder').val(worklocationItem.subtier);
      modal.find('#statusStructure').val(worklocationItem.activestatus);
      // set mode
      modal.find('form').attr('data-mode', 'edit');
      modal.find('form').attr('data-id', worklocationItem.worklocationid);
      modal.find('.modal-title').text('Edit Structure');

      modal.modal('show');
    });

    // edit posisi
    $(document).on('click', '.btn-edit-position', function(){
      let positionJson = $(this).data('position-json');
      let positionItem = JSON.parse(decodeURIComponent(positionJson));
      let modal = $('#modal-position');
      let titleModal = positionItem.positionid ? 'Edit Position' : 'Add Position';
      console.log(positionItem);
      if (positionItem.category){
        $.ajax({
          url: "{{ config('api.ema') }}" + '/d707940521a9c64579d7c70d7bf5089b/' + positionItem.category + '/1',
          type: 'GET',
          success: function(res) {
            let posCategory = res.data[0];
            modal.find('#positionCategory').empty();
            let option = new Option(posCategory.name, posCategory.id, true, true);
            modal.find('#positionCategory').append(option).trigger('change');
          }
        })
      }
      if (positionItem.positionparentid) {
        modal.find('#hasBoss').val('1').trigger('change');
        if (modal.find('#positionBoss option[value="' + positionItem.positionparentid + '"]').length === 0) {
          let option = new Option(positionItem.parentname, positionItem.positionparentid, true, true);
          modal.find('#positionBoss').append(option);
        } else {
          modal.find('#positionBoss').val(positionItem.positionparentid).trigger('change');
        }
      } else {
        modal.find('#hasBoss').val('0').trigger('change');
      }
      if (positionItem.positionprevid) {
        modal.find('#hasPreviousPosition').val('1').trigger('change');
        if (modal.find('#positionPrevious option[value="' + positionItem.positionprevid + '"]').length === 0) {
          let option = new Option(positionItem.positionprevname, positionItem.positionprevid, true, true);
          modal.find('#positionPrevious').append(option);
        }
        modal.find('#positionPrevious').val(positionItem.positionprevid).trigger('change');
      } else {
        modal.find('#hasPreviousPosition').val('0').trigger('change');
      }
      if (positionItem.worklocationid) {
        if (modal.find('#positionOnStructure option[value="' + positionItem.worklocationid + '"]').length === 0) {
          let option = new Option(positionItem.worklocationname, positionItem.worklocationid, true, true);
          modal.find('#positionOnStructure').append(option);
        }
        modal.find('#positionOnStructure').val(positionItem.worklocationid).trigger('change');
      } else {
        modal.find('#positionOnStructure').val(null).trigger('change');
      }
      modal.find('#positionName').val(positionItem.name);
      modal.find('#positionDescription').val(positionItem.desc);
      modal.find('#positionLevel').val(positionItem.tier);
      modal.find('#positionStartDate').val(positionItem.startdate);
      modal.find('#positionFormation').val(positionItem.quota);
      modal.find('#positionMainStatus').val(positionItem.positionmainstatus);
      modal.find('#positionActiveStatus').val(positionItem.positionactivestatus);
      modal.find('#jobdescPositionName').val(positionItem.name);
      modal.find('#positionId').val(positionItem.positionid);
      modal.find('#positionCode').val(positionItem.code).attr('readonly', false);
      // set mode
      modal.find('form').attr('data-mode', 'edit').attr('data-id', positionItem.positionid);
      modal.find('.modal-title').text(titleModal);
      modal.modal('show');
    });

    // edit jobdesc
    $(document).on('click', '.btn-edit-jobdesc', function(){
      let jobdescJson = $(this).data('jobdesc-json');
      let jobdescItem = JSON.parse(decodeURIComponent(jobdescJson));
      let modal = $('#modal-jobdesc');
      console.log(jobdescItem);
    })

    // ===================== table struktur =====================
    let dt_structure = initDataTable(
      '#table-structure',
      "{{ config('api.ema') }}" + '/0f539ca0f07cc61ca4d8b8728be3abe0/' + sotkData.orgverid, // ViewWorklocation
      [
        { title: "No", data: null, render: (data, type, row, meta) => meta.row + 1 },
        { title: "Nama Struktur", data: 'name' },
        { title: "Nama Struktur Kepala", data: 'parentname' },
        { title: "Nomor SK", data: 'docletternumber' },
        {
          title: "Active Status",
          data: 'activestatus',
          className: 'text-center',
          render: data => data == 1
        ? `<span class="badge bg-success">{{ lang('Active') }}</span>`
        : `<span class="badge bg-danger">{{ lang('Non Active') }}</span>`
        },
        {
          title: "Actions",
          data: null,
          orderable: false,
          render: function(data, type, full, meta) {
          let json = encodeURIComponent(JSON.stringify(full));
          return `
            <button type="button" class="btn-edit-structure btn btn-sm"
              data-worklocation-json='${json}' title="Edit">
              <i class="text-warning fas fa-pen"></i>
            </button>
          `;
          }
        }
      ],
      [],
      '#modal-structure',
      [
        {
          text: '<i class="bx bx-plus"></i> Add Structure',
          className: 'btn btn-sm btn-success add-structure-btn'
        }
      ]
    );

    // ===================== table posisi =====================
    let dt_position = initDataTable(
      '#table-position',
      "{{ config('api.ema') }}" + '/3dc0984f96abc8947f046c225c87e47e/' + sotkData.orgverid, // GetPosition
      [
        { title: "No", data: null, render: (data, type, row, meta) => meta.row + 1 },
        { title: "Position Name", data: 'name' },
        { title: "Parent Name", data: 'parentname' },
        { title: "Parent Structure", data: 'worklocationname' },
        {
          title: "Active Status",
          data: 'positionactivestatus',
          className: 'text-center',
          render: data => data == 1
        ? `<span class="badge bg-success">{{ lang('Active') }}</span>`
        : `<span class="badge bg-danger">{{ lang('Non Active') }}</span>`
        },
        {
          title: "Actions",
          data: null,
          orderable: false,
          render: function(data, type, full, meta) {
          let json = encodeURIComponent(JSON.stringify(full));
          return `
            <button type="button" class="btn-edit-position btn btn-sm"
              data-position-json='${json}' title="Edit">
              <i class="text-warning fas fa-pen"></i>
            </button>
          `;
          }
        }
      ],
      [
        {
          targets: 0,
          render: function(data, type, row, meta) {
          return row.positionid ? meta.row + 1 : '';
          }
        }
      ],
      '#modal-position',
      [
        {
          text: '<i class="bx bx-plus"></i> Add Position',
          className: 'btn btn-sm btn-success add-position-btn'
        }
      ]
    );

    // ===================== wizard validation =====================
    const wizardValidation = document.querySelector('#wizard-validation');
    if (wizardValidation !== null) {
      const wizardValidationForm = wizardValidation.querySelector('#wizard-validation-form');
      const wizardValidationFormStep1 = wizardValidationForm.querySelector('#sotk-data-validation');
      const wizardValidationFormStep2 = wizardValidationForm.querySelector('#structure-data-validation');
      const wizardValidationFormStep3 = wizardValidationForm.querySelector('#position-data-validation');

      const wizardValidationNext = [].slice.call(wizardValidation.querySelectorAll('.btn-next'));
      const wizardValidationPrev = [].slice.call(wizardValidation.querySelectorAll('.btn-prev'));

      const validationStepper = new Stepper(wizardValidation, {
      linear: true
      });

      // Step 1 Validation (Form)
      const FormValidation1 = FormValidation.formValidation(wizardValidationFormStep1, {
      fields: {
        orgvername: {
        validators: {
          notEmpty: { message: 'The name is required' },
          stringLength: {
          min: 3,
          max: 100,
          message: 'The name must be 3–100 chars long'
          }
        }
        },
        orgverprevid: {
        validators: {
          notEmpty: { message: 'Please select a Previous SOTK' }
        }
        },
        orgverdesc: {
        validators: {
          notEmpty: { message: 'The description is required' },
          stringLength: {
          min: 5,
          max: 500,
          message: 'The description must be 5-500 chars long'
          }
        }
        },
        activestatus: {
        validators: {
          notEmpty: { message: 'Please select an active status' }
        }
        }
      },
      plugins: {
        trigger: new FormValidation.plugins.Trigger(),
        bootstrap5: new FormValidation.plugins.Bootstrap5({
        eleValidClass: '',
        rowSelector: '.col-sm-6'
        }),
        autoFocus: new FormValidation.plugins.AutoFocus(),
        submitButton: new FormValidation.plugins.SubmitButton()
      }
      }).on('core.form.valid', function () {
        const formData = new FormData(wizardValidationForm);
        showLoading();
        $.ajax({
          url: "{{ config('api.ema') }}" + '/fffef812d73570c3f46a134e132d2342',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function (response) {
            hideLoading();
            toastr.success(response.message || 'SOTK data successfully saved.');
            validationStepper.next();
          },
          error: function (xhr) {
            hideLoading();
            Swal.fire({
              icon: 'error',
              title: 'Error!',
              text: xhr.responseJSON?.message || 'Failed to save SOTK data!'
            });
          }
        });
      });

      // Next button handler
      wizardValidationNext.forEach(item => {
        item.addEventListener('click', () => {
          switch (validationStepper._currentIndex) {
          case 0:
            FormValidation1.validate();
            break;

          case 1:
            if ($('#table-structure tbody tr').length === 0) {
            toastr.error('Please add at least one structure!');
            } else {
            validationStepper.next();
            }
            break;

          case 2:
            const structureOrg = $('#btn-save').data('sotk');
            if (structureOrg.activestatus === "1") {
              toastr.info('This SOTK is already active.');
              location.href = baseUrl + '/struktur-organisasi';
            } else {
              Swal.fire({
                title: "Are you sure?",
                text: "{{ lang('By enabling this SOTK, the currently active SOTK will be deactivated. Are you sure you want to activate this SOTK?')}}",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "##E1E1E2",
                confirmButtonText: "{{ lang('OK') }}",
                cancelButtonText: "{{ lang('Cancel') }}"
              }).then((result) => {
                if (result.isConfirmed) {
                  // activateSOTK(structureOrg);
                  $.ajax({
                    url: "{{ config('api.ema') }}" + '/9985cb1a26fb3c8de4742fe2aa99ea05', //  SwitchOrganizationalStructureVersion,
                    type: 'POST',
                    data: {
                      oldorgverid: structureOrg.orgverprevid,
                      neworgverid: structureOrg.orgverid,
                      startdate: moment().format('YYYY-MM-DD'),
                    },
                    success: function (response) {
                      hideLoading();
                      Swal.fire({
                        title: "Success!",
                        text: response.message || 'SOTK data successfully activated.',
                        icon: "success"
                      });
                      location.href = baseUrl + '/struktur-organisasi';
                    },
                  })
                } else {
                  toastr.info('SOTK Data is safe.');
                  location.href = baseUrl + '/struktur-organisasi';
                }
              });
            }
            break;
          }
        });
      });

      function activateSOTK(structureOrg) {
        function ajaxActivate() {
          return $.ajax({
            url: "{{ config('api.ema') }}" + '/fffef812d73570c3f46a134e132d2342', // UpdateOrganizationalStructureVersion
            type: 'POST',
            data: {
              activestatus: 1,
              orgverdesc: structureOrg.orgverdesc,
              orgverid: structureOrg.orgverid,
              orgvername: structureOrg.orgvername,
              orgverprevid: structureOrg.orgverprevid
            }
          });
        }
        if (structureOrg.orgverprevid === structureOrg.orgverid) {
          ajaxActivate()
            .done(function (res) {
              hideLoading();
              Swal.fire({
                title: "Success!",
                text: res.message || 'SOTK data successfully activated.',
                icon: "success"
              });
              location.href = baseUrl + '/struktur-organisasi';
            })
            .fail(function (xhr) {
              hideLoading();
              Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: xhr.responseJSON?.message || 'Failed to activate SOTK data!'
              });
            });
        } else {
          // nonaktifkan dulu previd
          $.ajax({
            url: "{{ config('api.ema') }}" + '/03923427980908b80954fec7be52daa8', // UpdateOrganizationalStructureVersionWorklocationPositionNonActive
            type: 'POST',
            data: {
              activestatus: 0,
              orgverid: structureOrg.orgverprevid
            }
          })
            .done(function () {
              ajaxActivate()
                .done(function (res) {
                  hideLoading();
                  Swal.fire({
                    title: "Success!",
                    text: res.message || 'SOTK data successfully activated.',
                    icon: "success"
                  });
                  location.href = baseUrl + '/struktur-organisasi';
                })
                .fail(function (xhr) {
                  hideLoading();
                  Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: xhr.responseJSON?.message || 'Failed to activate SOTK data!'
                  });
                });
            })
            .fail(function (xhr) {
              hideLoading();
              Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: xhr.responseJSON?.message || 'Failed to deactivate previous SOTK data!'
              });
            });
        }
      }

      // Prev button handler
      wizardValidationPrev.forEach(item => {
        item.addEventListener('click', () => {
          validationStepper.previous();
        });
      });
    }



    // ===================== form ajax =====================
    // Submit form struktur
    $(document).on('submit', '#form-structure', function (e) {
      e.preventDefault();

      let form = this;
      let formData = new FormData(form);

      // extra fields
      formData.append('orgverid', sotkData.orgverid);
      formData.append('activestatus',$('#statusStructure').val() || 0);
      formData.append('enddate', moment($('#letterDate').val()).add(4, 'years').format('YYYY-MM-DD'));

      // cek mode
      let mode = $(form).attr('data-mode') || 'add';
      let id = $(form).attr('data-id') || null;

      // function saveValue
      function safeVal(selector) {
        return $(selector).length ? ($(selector).val() || '').trim() : '';
      }

      // cek doc
      let hasNewDoc =
        safeVal('#letterNumber') !== '' ||
        safeVal('#letterTitle') !== '' ||
        safeVal('#letterDate') !== '' ||
        ($('#letterFile').length && $('#letterFile').val() !== '');

      let docid = $('#humanResourceDoc').val();

      showLoading();

      if (hasNewDoc) {
        // buat docFormData
        let docFormData = new FormData();
        docFormData.append('name', $('#letterTitle').val());
        docFormData.append('desc', $('#letterDesc').val());
        docFormData.append('letternumber', $('#letterNumber').val());
        if ($('#letterFile')[0].files[0]) {
          docFormData.append('url', $('#letterFile')[0].files[0]);
        }
        docFormData.append('startdate', moment().format('YYYY-MM-DD HH:mm:ss.SSS'));
        docFormData.append('enddate', moment().add(4, 'years').format('YYYY-MM-DD HH:mm:ss.SSS'));

        if (mode === 'edit') {
          docFormData.append('docid', docid);
        }

        saveDoc(mode, docFormData, function (newDocId) {
          formData.set('docid', newDocId);
          saveWorkLocation(mode, id, formData);
          hideLoading();
        });
      } else if (docid) {
        formData.set('docid', docid);
        saveWorkLocation(mode, id, formData);
        hideLoading();
      } else {
        // ga ada dokumen & ga ada docid → langsung save worklocation
        saveWorkLocation(mode, id, formData);
        hideLoading();
      }
    });

    // Simpan Dokumen
    function saveDoc(mode, docFormData, callback) {
      let docUrl = (mode === 'add')
        ? "{{ config('api.ema') }}" + '/c5a27f890c837cbc63802ca3d6f06e40'
        : "{{ config('api.ema') }}" + '/8b5d5ab2f56e9ad000f1e31b43f1a50b';

      $.ajax({
        url: docUrl,
        type: 'POST',
        data: docFormData,
        contentType: false,
        processData: false,
        success: function (res) {
          let newDocId = mode === 'add' ? res.docid : docFormData.get('docid');
          callback(newDocId);
        },
        error: function (xhr) {
          let res = xhr.responseJSON;
          Swal.fire('Error', res?.message || 'Terjadi kesalahan saat simpan dokumen', 'error');
        }
      });
    }

    // Simpan WorkLocation
    function saveWorkLocation(mode, id, formData) {
      let worklocationUrl = (mode === 'add')
        ? "{{ config('api.ema') }}" + '/1c3a4349e3efb3fcdf8c63ac62028039'
        : "{{ config('api.ema') }}" + '/e1a663853af5b17b172990ce24b337e7';

      if (mode === 'edit') {
        formData.append('worklocationid', id);
      }

      $.ajax({
        url: worklocationUrl,
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function (res) {
          $('#modal-structure').modal('hide');
          if (typeof dt_structure !== 'undefined') {
            dt_structure.ajax.reload(null, false);
          }
          Swal.fire({
            icon: 'success',
            title: 'Success',
            text: res.message,
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
          });
        },
        error: function (xhr) {
          let res = xhr.responseJSON;
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: res?.message || 'Terjadi kesalahan saat simpan struktur',
            showConfirmButton: false
          });
        }
      });
    }
    // end of submit form struktur
    // submit form posisi
    $(document).on('click', '.btn-next-step1', function (e) {
      e.preventDefault();
      let form = $('#form-position-step1');
      savedPositionId = form.find('#positionId').val();
      let formData = {
        worklocationid: $('#positionOnStructure').val(),
        parentid: $('#positionBoss').val() || null,
        positionprevid: $('#positionPrevious').val() || null,
        name: $('#positionName').val(),
        category: $('#positionCategory').val(),
        code: $('#positionCode').val(),
        positionmainstatus: $('#positionMainStatus').val(),
        positionactivestatus: $('#positionActiveStatus').val() || 0,
        tier: $('#positionLevel').val(),
        quota: $('#positionFormation').val() || 0,
        desc: $('#positionDescription').val(),
        startdate: $('#positionStartDate').val()
      };
      let url = "{{ config('api.ema') }}" + '/0daede0f4656cf5f309cbd16d32e620b'; // CreatePosition
      if (savedPositionId) {
        formData.positionid = savedPositionId;
        url = "{{ config('api.ema') }}" + '/be5e2d9120d0ba8790107771f2deccff'; // UpdatePosition
      }

      $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        success: function (res) {
          console.log('success', res);
          let positionId = res.positionid || formData.positionid;
          savedPositionId = positionId;
          $('#positionId').val(positionId);
          $('#jobDescPositionId').val(positionId);
          $('#form-position-step1 #positionId').val(savedPositionId);
          $('#form-position-step2 #positionId').val(savedPositionId);

          // switch tampilan step
          $('#form-position-step1').addClass('d-none');
          $('#form-position-step2').removeClass('d-none');
          $('.step-title').text(`{{ lang('Job Description') }}`);

          toastr.success(res.message);
        },
        error: function (res) {
          toastr.error(res.responseJSON?.message || 'Terjadi kesalahan saat simpan posisi');
        }
      });
    });

    $(document).on('submit', '#form-jobdesc', function(e){
      e.preventDefault();
      let form = this;
      let formData = new FormData(form);
      formData.append('positionid', $('#jobDescPositionId').val());

      // cek mode
      let mode = $(form).attr('data-mode') || 'add';
      let id = $(form).attr('data-id') || null;

      if (mode === 'edit') {
        formData.append('jobdescid', id);
      }

      $.ajax({
        url: (mode === 'add')
          ? "{{ config('api.ema') }}" + '/8403cfc517ed68c1cc3ff5f99b4a424f' // CreateJobDescription
          : "{{ config('api.ema') }}" + '/d1b1f3e2e4f0c8e3f3a5b6c7d8e9f0a1', //UpdateJobDescription
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(res) {
          $('#modal-jobdesc').modal('hide');
          $(form)[0].reset();
          $(form).attr('data-mode', 'add').removeAttr('data-id');
          toastr.success(res.message || 'Job description saved successfully');

          // 🔥 reload datatable
          if (typeof dt_jobdesc !== 'undefined') {
            dt_jobdesc.ajax.reload(null, false); // false biar stay di halaman sekarang
          } else if ($('#jobdesc-table').length) {
            $('#jobdesc-table').DataTable().ajax.reload(null, false);
          }
        },
        error: function(xhr) {
          let res = xhr.responseJSON;
          Swal.fire('Error', res?.message || 'Terjadi kesalahan saat simpan job description', 'error');
        }
      });
    });

    // end of submit form posisi
    // ==================== form ajax =====================
  });
</script>
