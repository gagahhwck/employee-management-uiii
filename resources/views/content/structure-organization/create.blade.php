@extends('layouts.layoutMaster')

@section('title', 'Add SOTK')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bootstrap-select/bootstrap-select.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css')}}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.js')}}"></script>
<script src="{{asset('assets/vendor/libs/bootstrap-select/bootstrap-select.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/FormValidation.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/AutoFocus.min.js')}}"></script>
@endsection

@section('page-style')
<style>
.bs-stepper .step-trigger[disabled] {
  opacity: 0.5;
  cursor: not-allowed;
  pointer-events: none;
}

.bs-stepper .step-trigger[disabled] .bs-stepper-circle {
  background-color: #d1d5db;
  color: #9ca3af;
}

.bs-stepper .step-trigger[disabled] .bs-stepper-label {
  color: #9ca3af;
}
</style>
@endsection

@section('page-script')
<script>
  $(document).ready(function(){
    let sotkId = null;
    let structureId = null;
    let positionId = null;

    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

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

    // Initialize Wizard Stepper
    const wizardValidation = document.querySelector('#wizard-validation');
    if (typeof wizardValidation !== undefined && wizardValidation !== null) {
      // Wizard forms - hanya step 1 yang aktif
      const wizardValidationForm1 = wizardValidation.querySelector('#wizard-sotk-form');

      // Wizard steps
      const wizardValidationFormStep1 = wizardValidation.querySelector('#sotk-data-validation');

      // Wizard next prev buttons
      const wizardValidationNext = [].slice.call(wizardValidation.querySelectorAll('.btn-next'));
      const wizardValidationPrev = [].slice.call(wizardValidation.querySelectorAll('.btn-prev'));

      const validationStepper = new Stepper(wizardValidation, {
        linear: true
      });

      // Step 1: SOTK Data Validation
      const FormValidation1 = FormValidation.formValidation(wizardValidationForm1, {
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
        const formData = new FormData(wizardValidationForm1);

        showLoading();

        $.ajax({
          url: "{{ config('api.ema') }}" + '/578aeca6b8baf066974d9ffcaf2bf448',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function (response) {
            hideLoading();
            Swal.fire({
              icon: 'success',
              title: 'Saved!',
              text: response.message || 'SOTK data successfully saved.',
              timer: 1500,
              showConfirmButton: false
            }).then(() => {
              location.href = baseUrl + '/struktur-organisasi/' + response.orgverid + '/edit'
            });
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

      // Handle Next button clicks - hanya untuk step 1
      wizardValidationNext.forEach(item => {
        item.addEventListener('click', event => {
          // Cegah default behavior
          event.preventDefault();

          // Hanya validate step 1 (SOTK Data)
          if (validationStepper._currentIndex === 0) {
            FormValidation1.validate();
          }
        });
      });
    }
  });
</script>
@endsection

@section('content')
<div id="wizard-validation" class="bs-stepper">
  <div class="bs-stepper-header">
    <div class="step" data-target="#sotk-data-validation">
      <button type="button" class="step-trigger">
        <span class="bs-stepper-circle">1</span>
        <span class="bs-stepper-label">{{ lang('SOTK Data') }}</span>
      </button>
    </div>
    <div class="line"></div>
    <div class="step" data-target="#structure-data-validation">
      <button type="button" class="step-trigger" disabled>
        <span class="bs-stepper-circle">2</span>
        <span class="bs-stepper-label">{{ lang('Structure Data') }}</span>
      </button>
    </div>
    <div class="line"></div>
    <div class="step" data-target="#position-data-validation">
      <button type="button" class="step-trigger" disabled>
        <span class="bs-stepper-circle">3</span>
        <span class="bs-stepper-label">{{ lang('Position Data') }}</span>
      </button>
    </div>
  </div>

  <div class="bs-stepper-content">
    <div id="sotk-data-validation" class="content">
      <div class="content-header mb-3">
        <h6 class="mb-0">{{ lang('SOTK Data') }}</h6>
        <small class="text-muted">Enter the basic SOTK information</small>
      </div>
      <form id="wizard-sotk-form" onSubmit="return false">
        <div class="row g-3">
          <div class="col-sm-6">
            <label class="form-label" for="orgvername">{{ lang('Name') }} <span class="text-danger">*</span></label>
            <input type="text" name="orgvername" id="orgvername" class="form-control" placeholder="{{ lang('Enter SOTK name') }}" oninput="this.value = this.value.toUpperCase()" />
          </div>
          <div class="col-sm-6">
            <label class="form-label" for="orgverprevid">{{ lang('Previous SOTK') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="orgverprevid" id="orgverprevid"></select>
          </div>
          <div class="col-sm-6">
            <label class="form-label" for="orgverdesc">{{ lang('Description') }} <span class="text-danger">*</span></label>
            <textarea class="form-control" name="orgverdesc" id="orgverdesc" rows="3" placeholder="{{ lang('Enter description') }}" oninput="this.value = this.value.toUpperCase()"></textarea>
          </div>
          <div class="col-sm-6">
            <label class="form-label" for="">{{ lang('Active Status') }} <span class="text-danger">*</span></label>
            <select class="form-select" disabled>
              <option selected>{{ lang('No') }}</option>
              <option>{{ lang('Yes') }}</option>
            </select>
            <input type="hidden" name="activestatus" id="activestatus" value="0">
          </div>
            <div class="col-12 d-flex justify-content-end">
            <button class="btn btn-sm btn-primary btn-next">
              <span class="d-sm-inline-block d-none me-sm-1">Next</span>
              <i class="bx bx-chevron-right bx-sm me-sm-n2"></i>
            </button>
          </div>
        </div>
      </form>
    </div>

    <!-- Step 2: Structure Data Form -->
    <div id="structure-data-validation" class="content">
    </div>

    <!-- Step 3: Position Data Form -->
    <div id="position-data-validation" class="content">
    </div>
  </div>
</div>

<div id="loadingOverlay"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
  <div style="position:relative; top:40%;">
    <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="200">
  </div>
</div>
@endsection

