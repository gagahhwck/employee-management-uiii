@extends('layouts.layoutMaster')

@section('title', 'Add SOTK')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bootstrap-select/bootstrap-select.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.js')}}"></script>
<script src="{{asset('assets/vendor/libs/bootstrap-select/bootstrap-select.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/FormValidation.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/AutoFocus.min.js')}}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
<script>
  $(document).ready(function(){
    $('#orgverprevid').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/4c76e10c981326a6fa92231afd15d068',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.orgverid,
              text: item.orgvername,
          }
        })
    }));
  })
  /**
 *  Form Wizard
 */

  'use strict';

  (function () {
    const select2 = $('.select2'),
      selectPicker = $('.selectpicker');

    // Wizard Validation
    // --------------------------------------------------------------------
    const wizardValidation = document.querySelector('#wizard-validation');
    if (typeof wizardValidation !== undefined && wizardValidation !== null) {
      // Wizard form
      const wizardValidationForm = wizardValidation.querySelector('#wizard-structure-form');
      // Wizard steps
      const wizardValidationFormStep1 = wizardValidationForm.querySelector('#sotk-data-validation');
      const wizardValidationFormStep2 = wizardValidationForm.querySelector('#structure-data-validation');
      const wizardValidationFormStep3 = wizardValidationForm.querySelector('#position-data-validation');
      // Wizard next prev button
      const wizardValidationNext = [].slice.call(wizardValidationForm.querySelectorAll('.btn-next'));
      const wizardValidationPrev = [].slice.call(wizardValidationForm.querySelectorAll('.btn-prev'));

      const validationStepper = new Stepper(wizardValidation, {
        linear: true
      });

      // Account details
      const FormValidation1 = FormValidation.formValidation(wizardValidationFormStep1, {
        fields: {
          orgvername: {
            validators: {
              notEmpty: {
                message: 'The name is required'
              },
              stringLength: {
                min: 6,
                max: 30,
                message: 'The name must be more than 6 and less than 30 characters long'
              },
              regexp: {
                regexp: /^[a-zA-Z0-9 ]+$/,
                message: 'The name can only consist of alphabetical, number and space'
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
                min: 6,
                max: 30,
                message: 'The description must be more than 6 and less than 30 characters long'
              },
              regexp: {
                regexp: /^[a-zA-Z0-9 ]+$/,
                message: 'The description can only consist of alphabetical, number and space'
              }
            }
          },
        },
        plugins: {
          trigger: new FormValidation.plugins.Trigger(),
          bootstrap5: new FormValidation.plugins.Bootstrap5({
            // Use this for enabling/changing valid/invalid class
            // eleInvalidClass: '',
            eleValidClass: '',
            rowSelector: '.col-sm-6'
          }),
          autoFocus: new FormValidation.plugins.AutoFocus(),
          submitButton: new FormValidation.plugins.SubmitButton()
        },
        init: instance => {
          instance.on('plugins.message.placed', function (e) {
            //* Move the error message out of the `input-group` element
            if (e.element.parentElement.classList.contains('input-group')) {
              e.element.parentElement.insertAdjacentElement('afterend', e.messageElement);
            }
          });
        }
      }).on('core.form.valid', function () {
        // Jump to the next step when all fields in the current step are valid
        validationStepper.next();
      });

      // Personal info
      const FormValidation2 = FormValidation.formValidation(wizardValidationFormStep2, {
        fields: {
          formValidationFirstName: {
            validators: {
              notEmpty: {
                message: 'The first name is required'
              }
            }
          },
          formValidationLastName: {
            validators: {
              notEmpty: {
                message: 'The last name is required'
              }
            }
          },
          formValidationCountry: {
            validators: {
              notEmpty: {
                message: 'The Country is required'
              }
            }
          },
          formValidationLanguage: {
            validators: {
              notEmpty: {
                message: 'The Languages is required'
              }
            }
          }
        },
        plugins: {
          trigger: new FormValidation.plugins.Trigger(),
          bootstrap5: new FormValidation.plugins.Bootstrap5({
            // Use this for enabling/changing valid/invalid class
            // eleInvalidClass: '',
            eleValidClass: '',
            rowSelector: '.col-sm-6'
          }),
          autoFocus: new FormValidation.plugins.AutoFocus(),
          submitButton: new FormValidation.plugins.SubmitButton()
        }
      }).on('core.form.valid', function () {
        // Jump to the next step when all fields in the current step are valid
        validationStepper.next();
      });

      // Bootstrap Select (i.e Language select)
      if (selectPicker.length) {
        selectPicker.each(function () {
          var $this = $(this);
          $this.selectpicker().on('change', function () {
            FormValidation2.revalidateField('formValidationLanguage');
          });
        });
      }

      // select2
      if (select2.length) {
        select2.each(function () {
          var $this = $(this);
          $this.wrap('<div class="position-relative"></div>');
          $this
            .select2({
              placeholder: 'Select an country',
              dropdownParent: $this.parent()
            })
            .on('change.select2', function () {
              // Revalidate the color field when an option is chosen
              FormValidation2.revalidateField('formValidationCountry');
            });
        });
      }

      // Social links
      const FormValidation3 = FormValidation.formValidation(wizardValidationFormStep3, {
        fields: {
          formValidationTwitter: {
            validators: {
              notEmpty: {
                message: 'The Twitter URL is required'
              },
              uri: {
                message: 'The URL is not proper'
              }
            }
          },
          formValidationFacebook: {
            validators: {
              notEmpty: {
                message: 'The Facebook URL is required'
              },
              uri: {
                message: 'The URL is not proper'
              }
            }
          },
          formValidationGoogle: {
            validators: {
              notEmpty: {
                message: 'The Google URL is required'
              },
              uri: {
                message: 'The URL is not proper'
              }
            }
          },
          formValidationLinkedIn: {
            validators: {
              notEmpty: {
                message: 'The LinkedIn URL is required'
              },
              uri: {
                message: 'The URL is not proper'
              }
            }
          }
        },
        plugins: {
          trigger: new FormValidation.plugins.Trigger(),
          bootstrap5: new FormValidation.plugins.Bootstrap5({
            // Use this for enabling/changing valid/invalid class
            // eleInvalidClass: '',
            eleValidClass: '',
            rowSelector: '.col-sm-6'
          }),
          autoFocus: new FormValidation.plugins.AutoFocus(),
          submitButton: new FormValidation.plugins.SubmitButton()
        }
      }).on('core.form.valid', function () {
        // You can submit the form
        // wizardValidationForm.submit()
        // or send the form data to server via an Ajax request
        // To make the demo simple, I just placed an alert
        alert('Submitted..!!');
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
  })();
</script>
@endsection

@section('content')
<div id="wizard-validation" class="bs-stepper mt-2">
  <div class="bs-stepper-header">
    <div class="step" data-target="#sotk-data-validation">
      <button type="button" class="step-trigger">
        <span class="bs-stepper-circle">1</span>
        <span class="bs-stepper-label">{{ lang('SOTK Data') }}</span>
      </button>
    </div>
    <div class="line"></div>
    <div class="step" data-target="#structure-data-validation">
      <button type="button" class="step-trigger">
        <span class="bs-stepper-circle">2</span>
        <span class="bs-stepper-label">{{ lang('Structure Data') }}</span>
      </button>
    </div>
    <div class="line"></div>
    <div class="step" data-target="#position-data-validation">
      <button type="button" class="step-trigger">
        <span class="bs-stepper-circle">3</span>
        <span class="bs-stepper-label">{{ lang('Position Data') }}</span>
      </button>
    </div>
  </div>
  <div class="bs-stepper-content">
    <form id="wizard-structure-form" onSubmit="return false">
      <!-- Account Details -->
      <div id="sotk-data-validation" class="content">
        <div class="content-header mb-3">
          <h6 class="mb-0">{{ lang('SOTK Data') }}</h6>
        </div>
        <div class="row g-3">
          <div class="col-sm-6">
            <label class="form-label" for="orgvername">{{ lang('name') }}</label>
            <input type="text" name="orgvername" id="orgvername" class="form-control" placeholder="{{ lang('ENTER A NAME') }}" />
          </div>
          <div class="col-sm-6">
            <label class="form-label" for="orgverprevid">{{ lang('Previous SOTK') }}</label>
            <select class="form-select" name="orgverprevid" id="orgverprevid"></select>
          </div>
          <div class="col-sm-6">
            <label class="form-label" for="orgverdesc">{{ lang('Description') }}</label>
            <textarea class="form-control" name="orgverdesc" id="orgverdesc" placeholder="{{ lang('ENTER A DESCRIPTION') }}"></textarea>
          </div>
          <div class="col-sm-6">
            <label class="form-label" for="activestatus">{{ lang('Active Status') }}</label>
            <select class="form-select" name="activestatus" id="activestatus" disabled>
              <option value="0" selected>{{ lang('No') }}</option>
              <option value="1">{{ lang('Yes') }}</option>
            </select>
          </div>
          <div class="col-12 d-flex justify-content-between">
            <button class="btn btn-label-secondary btn-prev" disabled> <i class="bx bx-chevron-left bx-sm ms-sm-n2"></i>
              <span class="d-sm-inline-block d-none">Previous</span>
            </button>
            <button class="btn btn-primary btn-next"> <span class="d-sm-inline-block d-none me-sm-1">Next</span> <i class="bx bx-chevron-right bx-sm me-sm-n2"></i></button>
          </div>
        </div>
      </div>
      <!-- Personal Info -->
      <div id="structure-data-validation" class="content">
        <div class="content-header mb-3">
          <h6 class="mb-0">{{ lang('Structure Data') }}</h6>
        </div>
        <div class="row g-3">
          <div class="col-sm-6">
            <label class="form-label" for="formValidationFirstName">First Name</label>
            <input type="text" id="formValidationFirstName" name="formValidationFirstName" class="form-control" placeholder="John" />
          </div>
          <div class="col-sm-6">
            <label class="form-label" for="formValidationLastName">Last Name</label>
            <input type="text" id="formValidationLastName" name="formValidationLastName" class="form-control" placeholder="Doe" />
          </div>
          <div class="col-sm-6">
            <label class="form-label" for="formValidationCountry">Country</label>
            <select class="select2" id="formValidationCountry" name="formValidationCountry">
              <option label=" "></option>
              <option>UK</option>
              <option>USA</option>
              <option>Spain</option>
              <option>France</option>
              <option>Italy</option>
              <option>Australia</option>
            </select>
          </div>
          <div class="col-sm-6">
            <label class="form-label" for="formValidationLanguage">Language</label>
            <select class="selectpicker w-auto" id="formValidationLanguage" data-style="btn-transparent" data-icon-base="bx" data-tick-icon="bx-check text-white" name="formValidationLanguage" multiple>
              <option>English</option>
              <option>French</option>
              <option>Spanish</option>
            </select>
          </div>
          <div class="col-12 d-flex justify-content-between">
            <button class="btn btn-primary btn-prev"> <i class="bx bx-chevron-left bx-sm ms-sm-n2"></i>
              <span class="d-sm-inline-block d-none">Previous</span>
            </button>
            <button class="btn btn-primary btn-next"> <span class="d-sm-inline-block d-none me-sm-1">Next</span> <i class="bx bx-chevron-right bx-sm me-sm-n2"></i></button>
          </div>
        </div>
      </div>
      <!-- Social Links -->
      <div id="position-data-validation" class="content">
        <div class="content-header mb-3">
          <h6 class="mb-0">{{ lang('Position Data') }}</h6>
        </div>
        <div class="row g-3">
          <div class="col-sm-6">
            <label class="form-label" for="formValidationTwitter">Twitter</label>
            <input type="text" name="formValidationTwitter" id="formValidationTwitter" class="form-control" placeholder="https://twitter.com/abc" />
          </div>
          <div class="col-sm-6">
            <label class="form-label" for="formValidationFacebook">Facebook</label>
            <input type="text" name="formValidationFacebook" id="formValidationFacebook" class="form-control" placeholder="https://facebook.com/abc" />
          </div>
          <div class="col-sm-6">
            <label class="form-label" for="formValidationGoogle">Google+</label>
            <input type="text" name="formValidationGoogle" id="formValidationGoogle" class="form-control" placeholder="https://plus.google.com/abc" />
          </div>
          <div class="col-sm-6">
            <label class="form-label" for="formValidationLinkedIn">LinkedIn</label>
            <input type="text" name="formValidationLinkedIn" id="formValidationLinkedIn" class="form-control" placeholder="https://linkedin.com/abc" />
          </div>
          <div class="col-12 d-flex justify-content-between">
            <button class="btn btn-primary btn-prev"> <i class="bx bx-chevron-left bx-sm ms-sm-n2"></i>
              <span class="d-sm-inline-block d-none">Previous</span>
            </button>
            <button class="btn btn-success btn-next btn-submit">Submit</button>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

