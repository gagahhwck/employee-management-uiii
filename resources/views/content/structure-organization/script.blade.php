<script>
  $(document).ready(function(){
    // ===================== initialization =====================
    let sotkData = @json($data);
    let currentTable = null;
    let currentConfig = null;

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

    $('#modal-structure').on('shown.bs.modal', function () {
      flatpickr(".flatpickr", {
        dateFormat: "Y-m-d",
        allowInput: true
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
      url: apiUrl + '/4c76e10c981326a6fa92231afd15d068',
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
          url: apiUrl + '/0f539ca0f07cc61ca4d8b8728be3abe0/' + sotkData.orgverid, // ViewWorklocation
          callback: (response) => response.data.map(function(item) {
              return {
                  id: item.worklocationid,
                  text: item.name,
              }
            })
        }));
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
          url: apiUrl + '/23ae2d0c8be40bf0fad561a554101644/' + sotkData.orgverid, // GetOrganizationalStructureVersionWorklocationPrev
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
      url: apiUrl + '/539377bbba3b257766056fe60bc04c98/' + sotkData.orgverid, // GetHumanresourceDocumentSotk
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
        url: apiUrl + '/26b10f3993d0149eef8027533a0a8050/0/1', // GetWorklocationCategory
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

    // ===================== function table inisiasi =====================
    function initDataTable(selector, url, columns, columnDefs, modalId) {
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
          {
            text: '<i class="bx bx-plus"></i> Add Structure',
            className: 'btn btn-sm btn-success add-structure-btn'
          }
        ],
        responsive: true
      });

      dt.on('xhr.dt', function (e, settings, json, xhr) {
        console.log("🔍 DataTables XHR Data untuk", selector, json);
      });

      $(document).on('click', selector + '_wrapper .add-structure-btn', function () {
        let modal = $('#modal-structure');
        modal.find('form')[0].reset();
        modal.find('form').attr('data-mode', 'add').removeAttr('data-id');
        modal.find('.modal-title').text('Add Structure');
        $(modalId).modal('show');
      });

      $(modalId).on('hide.bs.modal', function(e) {
        if ($('.select2-container--open').length) {
          e.preventDefault();
        }
      });

      return dt;
    }

    $(document).on('click', '.btn-edit-structure', function() {
      let json = $(this).data('json');
      let item = JSON.parse(decodeURIComponent(json));
      let modal = $('#modal-structure');
      console.log(item);

      modal.find('#workLocationCategory').val(item.category).trigger('change');
      if (item.parentid) {
        modal.find('#hasParentStructure').val('1').trigger('change');
        modal.find('#parentStructure').val(item.parentid).trigger('change');
      } else {
        modal.find('#hasParentStructure').val('0').trigger('change');
        modal.find('#parentStructure').val(null).trigger('change');
      }
      if (item.worklocationprevid) {
        modal.find('#hasPreviousStructure').val('1').trigger('change');
        modal.find('#previousStructure').val(item.worklocationprevid).trigger('change');
      } else {
        modal.find('#hasPreviousStructure').val('0').trigger('change');
        modal.find('#previousStructure').val(null).trigger('change');
      }
      if (item.docid) {
        modal.find('#humanResourceDoc').val(item.docid).trigger('change');
        modal.find('#humanResourceDoc').prop('disabled', false).prop('readonly', false);    $('.form-decree').addClass('d-none');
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
      modal.find('#structureName').val(item.name);
      modal.find('#structureDescription').val(item.desc);
      modal.find('#startDate').val(item.startdate);
      modal.find('#letterTitle').val(item.docname);
      modal.find('#letterNumber').val(item.docletternumber);
      modal.find('#displayOrder').val(item.subtier);
      modal.find('form').attr('data-mode', 'edit');
      modal.find('form').attr('data-id', item.worklocationid);

      // set mode
      modal.find('form').attr('data-mode', 'edit').attr('data-id', item.worklocationid);
      modal.find('.modal-title').text('Edit Structure');

      modal.modal('show');
    });

    // ===================== table struktur =====================
    let dt_structure = initDataTable(
      '#table-structure',
      apiUrl + '/0f539ca0f07cc61ca4d8b8728be3abe0/' + sotkData.orgverid, // ViewWorklocation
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
              <label class="switch">
                <input type="checkbox" class="switch-input switch-status">
                <span class="switch-toggle-slider"></span>
                <span class="switch-label">&nbsp;</span>
              </label>
              <button type="button" class="btn-edit-structure btn btn-sm"
                data-json='${json}' title="Edit">
                <i class="text-warning fas fa-pen"></i>
              </button>
            `;
          }
        }
      ],
      [],
      '#modal-structure'
    );


    // ===================== wizard validation =====================
    const wizardValidation = document.querySelector('#wizard-validation');
    if (typeof wizardValidation !== undefined && wizardValidation !== null) {
      // Wizard form
      const wizardValidationForm = wizardValidation.querySelector('#wizard-validation-form');
      // Wizard steps
      const wizardValidationFormStep1 = wizardValidationForm.querySelector('#sotk-data-validation');
      const wizardValidationFormStep2 = wizardValidationForm.querySelector('#structure-data-validation');
      const wizardValidationFormStep3 = wizardValidationForm.querySelector('#position-data-validation');
      // Wizard next prev button
      const wizardValidationNext = [].slice.call(wizardValidation.querySelectorAll('.btn-next'));
      const wizardValidationPrev = [].slice.call(wizardValidation.querySelectorAll('.btn-prev'));

      const validationStepper = new Stepper(wizardValidation, {
        linear: true
      });

      // SOTK Data
      const FormValidation1 = FormValidation.formValidation(wizardValidationFormStep1, {
        fields: {
          orgvername: {
            validators: {
              notEmpty: {
                message: 'The name is required'
              },
              stringLength: {
                min: 3,
                max: 100,
                message: 'The name must be more than 3 and less than 100 characters long'
              }
            }
          },
          orgverprevid: {
            validators: {
              notEmpty: {
                message: 'Please select a Previous SOTK'
              }
            }
          },
          orgverdesc: {
            validators: {
              notEmpty: {
                message: 'The description is required'
              },
              stringLength: {
                min: 5,
                max: 500,
                message: 'The description must be more than 5 and less than 500 characters long'
              }
            }
          },
          activestatus: {
            validators: {
              notEmpty: {
                message: 'Please select an active status'
              }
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
        },
        init: instance => {
          instance.on('plugins.message.placed', function (e) {
            if (e.element.parentElement.classList.contains('input-group')) {
              e.element.parentElement.insertAdjacentElement('afterend', e.messageElement);
            }
          });
        }
      }).on('core.form.valid', function () {
        const formData = new FormData(wizardValidationForm);
        showLoading();
        $.ajax({
          url: apiUrl + '/fffef812d73570c3f46a134e132d2342',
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
            Swal.close();
            Swal.fire({
              icon: 'error',
              title: 'Error!',
              text: xhr.responseJSON?.message || 'Failed to save SOTK data!'
            });
          }
        });
      });

      wizardValidationNext.forEach(item => {
        item.addEventListener('click', event => {
          // When click the Next button, we will validate the current step
          switch (validationStepper._currentIndex) {
            case 0:
              FormValidation1.validate();
              break;

            case 1:
              FormValidation2.validate();
              break;

            case 2:
              FormValidation3.validate();
              break;

            default:
              break;
          }
        });
      });

      wizardValidationPrev.forEach(item => {
        item.addEventListener('click', event => {
          switch (validationStepper._currentIndex) {
            case 2:
              validationStepper.previous();
              break;

            case 1:
              validationStepper.previous();
              break;

            case 0:

            default:
              break;
          }
        });
      });
    }


    // ===================== form ajax =====================
    // $(document).on('submit', '#form-structure', function(e){
    //   e.preventDefault();
    //   let form = $('#form-structure')[0];
    //   let formData = new FormData(form);
    //   let mode = $('#form-structure').attr('data-mode') || 'add';
    //   let worklocationid = $('#form-structure').attr('data-id') || null;

    //   formData.append('orgverid', sotkData.orgverid);
    //   formData.append('activestatus', 0);
    //   formData.append('enddate', moment($('#letterDate').val()).add(4, 'years').format('YYYY-MM-DD'));

    //   // cek apakah upload file baru
    //   let hasNewDoc =
    //     $('#letterNumber').val().trim() !== '' ||
    //     $('#letterTitle').val().trim() !== '' ||
    //     $('#letterDate').val().trim() !== '' ||
    //     $('#letterFile').val() !== '';

    //   let docid = $('#humanResourceDoc').val();

    //   if (hasNewDoc) {
    //     let docFormData = new FormData();
    //     docFormData.append('name', $('#letterTitle').val());
    //     docFormData.append('desc', $('#letterDesc').val());
    //     docFormData.append('letternumber', $('#letterNumber').val());
    //     if ($('#letterFile')[0].files[0]) {
    //       docFormData.append('url', $('#letterFile')[0].files[0]);
    //     }
    //     docFormData.append('startdate', moment().format('YYYY-MM-DD HH:mm:ss.SSS'));
    //     docFormData.append('enddate', moment().add(4, 'years').format('YYYY-MM-DD HH:mm:ss.SSS'));

    //     let docUrl = (mode === 'add')
    //     ? apiUrl + '/c5a27f890c837cbc63802ca3d6f06e40' // CreateHumanresourceDocumentOrganizationalStructureVersion
    //     : apiUrl + '/8b5d5ab2f56e9ad000f1e31b43f1a50b'; // UpdateHumanresourceDocumentOrganizationalStructureVersion

    //     if (mode === 'edit') {
    //       docFormData.append('docid', docid);
    //     }

    //     $.ajax({
    //       url: docUrl,
    //       type: 'POST',
    //       data: docFormData,
    //       contentType: false,
    //       processData: false,
    //       success: function(res){
    //         let newDocId = res.docid;
    //         formData.set('docid', mode === 'add' ? newDocId : docid);

    //         saveWorkLocation(mode, id, formData);
    //       },
    //       error: function (res) {
    //         let errorMsg = res.responseJSON?.message || 'Gagal membuat dokumen baru';
    //         let errorDetails = '';
    //         if (res.responseJSON?.data) {
    //           Object.keys(res.responseJSON.data).forEach(function(key) {
    //               res.responseJSON.data[key].forEach(function(msg) {
    //               errorDetails += `<div>${msg}</div>`;
    //             });
    //           });
    //         }
    //         Swal.fire('Error', errorMsg + (errorDetails ? '<br>' + errorDetails : ''), 'error');
    //       }
    //     });
    //   } else if (docid) {
    //     formData.set('docid', docid);
    //     saveWorkLocation(mode, id, formData);
    //   } else {
    //     Swal.fire('Error', 'Harus pilih dokumen atau isi dokumen baru', 'error');
    //   }
    // });

    // function saveWorkLocation(mode, id, formData) {
    //   let worklocationUrl = (mode === 'add')
    //   ? apiUrl + '/1c3a4349e3efb3fcdf8c63ac62028039' // CreateWorklocation
    //   : apiUrl + '/e1a663853af5b17b172990ce24b337e7'; // UpdateWorklocation

    //   if (mode === 'edit') {
    //     formData.append('worklocationid', id);
    //   }

    //   $.ajax({
    //     url: worklocationUrl,
    //     type: 'POST',
    //     data: formData,
    //     contentType: false,
    //     processData: false,
    //     success: function (res) {
    //       $('#modal-structure').modal('hide');

    //       // reload datatable
    //       if (typeof dt_structure !== 'undefined') {
    //         dt_structure.ajax.reload(null, false);
    //       }

    //       Swal.fire('Success', res.message, 'success');
    //     },
    //     error: function (xhr) {
    //       let res = xhr.responseJSON;
    //       Swal.fire('Error', res?.message || 'Terjadi kesalahan', 'error');
    //     }
    //   });
    // }
    $(document).on('submit', '#form-structure', function (e) {
      e.preventDefault();

      let form = this;
      let formData = new FormData(form);

      // extra fields
      formData.append('orgverid', sotkData.orgverid);
      formData.append('activestatus', 0);
      formData.append('enddate', moment($('#letterDate').val()).add(4, 'years').format('YYYY-MM-DD'));

      // cek mode
      let mode = $(form).attr('data-mode') || 'add';
      let id = $(form).attr('data-id') || null;

      // cek doc
      let hasNewDoc =
        $('#letterNumber').val().trim() !== '' ||
        $('#letterTitle').val().trim() !== '' ||
        $('#letterDate').val().trim() !== '' ||
        $('#letterFile').val() !== '';

      let docid = $('#humanResourceDoc').val();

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
          // inject docid ke formData
          formData.set('docid', newDocId);
          saveWorkLocation(mode, id, formData);
        });
      } else if (docid) {
        formData.set('docid', docid);
        saveWorkLocation(mode, id, formData);
      } else {
        Swal.fire('Error', 'Harus pilih dokumen atau isi dokumen baru', 'error');
      }
    });

    // Simpan Dokumen
    function saveDoc(mode, docFormData, callback) {
      let docUrl = (mode === 'add')
        ? apiUrl + '/c5a27f890c837cbc63802ca3d6f06e40'
        : apiUrl + '/8b5d5ab2f56e9ad000f1e31b43f1a50b';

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
        ? apiUrl + '/1c3a4349e3efb3fcdf8c63ac62028039'
        : apiUrl + '/e1a663853af5b17b172990ce24b337e7';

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
          Swal.fire('Success', res.message, 'success'); // langsung pakai dari backend
        },
        error: function (xhr) {
          let res = xhr.responseJSON;
          Swal.fire('Error', res?.message || 'Terjadi kesalahan saat simpan struktur', 'error');
        }
      });
    }

  });
</script>
