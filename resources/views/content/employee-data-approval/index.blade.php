@extends('layouts.layoutMaster')

@section('title', lang('Employee Data Approval'))

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
<!-- Row Group CSS -->
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css')}}">
<!-- Form Validation -->
<link rel="stylesheet" href="{{asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css')}}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
@endsection

@section('vendor-script')
@endsection

@section('page-style')
@endsection

@section('page-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script>
function approval_data(element,element_check, endpoint_get, endpoint_put, id){
  $(element).click(function(e){
    e.preventDefault();
    Swal.fire({
      title: 'Please Wait !',
      html: 'Processing...',
      allowOutsideClick: false,
      allowEscapeKey: false,
      didOpen: () => {
          Swal.showLoading();
      },
    });
    let count = 0;
    let len = $(element_check+':checked').length;
    $(element_check+':checked').each(function(key,item){
      $.ajax({
        url: apiUrl + endpoint_get + item.value,
        type: 'get',
        success: function(response){
          $.each(response.Data, function(k, value){
            if (value.approval_status == null) {
              $.ajax({
                url: apiUrl + endpoint_put,
                type: 'post',
                data: {
                  id: value[id],
                  approvalstatus: 1,
                  approveddate: new Date().toISOString().slice(0, 19).replace('T', ' '),
                  _method: 'put',
                  approvalcomment: 'APPROVED',
                },
                success: function(res){
                  count++;
                  if (count == len) {
                    Swal.close();
                    Swal.fire({
                      position: "center",
                      icon: "success",
                      title: "All data successfully approved",
                      showConfirmButton: false,
                      timer: 1500
                    });
                    location.reload();
                  }
                },
              })
            }
          });
        }
      })
    });
  });
}

function check_all(el_check_all, check_each, id_button){
  $(el_check_all).click(function() {
    $(check_each).prop('checked', this.checked);
    if ($(check_each+':checked').length > 0) {
      $(id_button).removeClass('disabled');
    } else {
      $(id_button).addClass('disabled');
    }
  });
}

function check_each(el_check_each, id_button){
  $(el_check_each).click(function() {
    if ($(el_check_each+':checked').length > 0) {
      $(id_button).removeClass('disabled');
    } else {
      $(id_button).addClass('disabled');
    }
  });
}

function format_date(item){
  let date = new Date(item);
  let formattedDate = date.getDate() + '-' + (date.getMonth() + 1) + '-' + date.getFullYear();
  return formattedDate;
}
$(document).ready(function() {

  // check education
  check_all('#checkAllEdu','.checkEachEdu','#approveEducation');
  check_each('.checkEachEdu','#approveEducation');
  // check bank account
  check_all('#checkAllBank','.checkEachBank','#approveBank');
  check_each('.checkEachBank','#approveBank');
  // check marital status
  check_all('#checkAllMarital','.checkEachMarital','#approveMarital');
  check_each('.checkEachMarital','#approveMarital');
  // check family member
  check_all('#checkAllFamily','.checkEachFamily','#approveFamily');
  check_each('.checkEachFamily','#approveFamily');


  // form approve education
  approval_data('#approveEducation','.checkEachEdu','/2e029f22248e8141d6cdb669198d51be/','/40efa6b2092e0a769d8692b400e47591','education_history_id');
  // form approve bank account
  approval_data('#approveBank','.checkEachBank','/149662757a4ffa04448303b4b4715ede/','/4f6a147213ad8e3368c9f049ca8bc024','employee_bank_id');
  // form approve marital status
  approval_data('#approveMarital','.checkEachMarital','/ce615625f27ad8a56a45037ab2364141/','/9a8057936e47d8a04d1bc06055434212','employee_marital_id');
  // form approve family member
  approval_data('#approveFamily','.checkEachFamily','/9a01bca1e20f48f736f8238943518334/','/221ba0ae06ab005525d6d078a6f306a1','employee_family_id');

  // table education
  table_datatable('#table-education-approve');
  // table bank account
  table_datatable('#table-bank-approve');
  // table marital status
  table_datatable('#table-marital-approve');
  // table family member
  table_datatable('#table-family-approve');

  $('.detail-edu').click(function(){
    $('#title-edu').html('Detail Education Document');
    $('.modal-body-edu').html('');
    Swal.fire({
      title: 'Please Wait !',
      html: 'Processing...',
      allowOutsideClick: false,
      allowEscapeKey: false,
      didOpen: () => {
          Swal.showLoading();
      },
    });
    $.ajax({
      url: apiUrl + '/2e029f22248e8141d6cdb669198d51be/'+$(this).data('employee_indentity_number')+'/0/0/0/null',
      type: 'GET',
      success: function(response){
        Swal.close();
        response.Data.map(
          (item, index) => {
            $('.modal-body-edu').append(`
              <div class="card mb-3 mx-3">
                <div class="card-header border-bottom d-flex justify-content-between align-items-baseline mb-3">
                  <div>
                    <h5 class="card-title">${index+1}</h5>
                  </div>
                  <div>
                    <div class="input-group">
                      <button class="btn py-0 px-2"><i class="text-success fas fa-check-circle"></i></button>
                      <button class="btn py-0 px-2"><i class="text-danger fas fa-times-circle"></i></button>
                    </div>
                  </div>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3">
                        <div class="form-group">
                          <label class="mb-0">Education Category</label>
                          <div class="py-2">
                            <label>${item.education_categories}</label>
                          </div>
                        </div>
                      </div>
                      <div class="mb-3">
                        <div class="form-group">
                          <label class="mb-0">Institution</label>
                          <div class="py-2">
                            <label>${item.school_name}</label>
                          </div>
                        </div>
                      </div>
                      <div class="mb-3">
                        <div class="form-group">
                          <label class="mb-0">Departement</label>
                          <div class="py-2">
                            <label>${item.program_name ?? '-'}</label>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="mb-3">
                        <div class="form-group">
                          <label class="mb-0">GPA</label>
                          <div class="py-2">
                            <label>${item.final_score}</label>
                          </div>
                        </div>
                      </div>
                      <div class="mb-3">
                        <div class="form-group">
                          <label class="mb-0">Start Date</label>
                          <div class="py-2">
                            <label>${format_date(item.start_date)}</label>
                          </div>
                        </div>
                      </div>
                      <div class="mb-3">
                        <div class="form-group">
                          <label class="mb-0">End Date</label>
                          <div class="py-2">
                            <label>${format_date(item.end_date)}</label>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            `);
          }
        )
      }
    })
  });

  $('.detail-bank').click(function(){
    $('#title-bank').html('Detail Bank Account');
    $('.modal-body-bank').html('');
    Swal.fire({
      title: 'Please Wait !',
      html: 'Processing...',
      allowOutsideClick: false,
      allowEscapeKey: false,
      didOpen: () => {
          Swal.showLoading();
      },
    });
    $.ajax({
      url: apiUrl + '/149662757a4ffa04448303b4b4715ede/'+$(this).data('employee_indentity_number')+'/0/null',
      type: 'GET',
      success: function(response){
        Swal.close();
        response.Data.map(
          (item, index) => {
            $('.modal-body-bank').append(`
            <div class="card mb-3 mx-3">
              <div class="card-header border-bottom d-flex justify-content-between align-items-baseline mb-3">
                <div>
                  <h5 class="card-title
                  ">${index+1}</h5>
                </div>
                <div>
                  <div class="input-group">
                    <button class="btn py-0 px-2"><i class="text-success fas fa-check-circle"></i></button>
                    <button class="btn py-0 px-2"><i class="text-danger fas fa-times-circle"></i></button>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <div class="form-group">
                        <label class="mb-0">Bank Name</label>
                        <div class="py-2">
                          <label>${item.bank_name}</label>
                        </div>
                      </div>
                    </div>
                    <div class="mb-3">
                      <div class="form-group">
                        <label class="mb-0">Account Number</label>
                        <div class="py-2">
                          <label>${item.account_number}</label>
                        </div>
                      </div>
                    </div>
                    <div class="mb-3">
                      <div class="form-group">
                        <label class="mb-0">Account Name</label>
                        <div class="py-2">
                          <label>${item.account_name}</label>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <div class="form-group">
                        <label class="mb-0">Document</label>
                        <div class="py-2">
                          ${item.document_url == null ? '-' : '<a href="'+item.document_url+'" data-fancybox><i class="text-info fa-solid fa-cloud-arrow-down"></i></a>'}
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            `);
          }
        )
      }
    })
  });

  $('.detail-marital').click(function(){
    $('#title-marital').html('Detail Marital Status');
    $('.modal-body-marital').html('');
    Swal.fire({
      title: 'Please Wait !',
      html: 'Processing...',
      allowOutsideClick: false,
      allowEscapeKey: false,
      didOpen: () => {
          Swal.showLoading();
      },
    });
    $.ajax({
      url: apiUrl + '/ce615625f27ad8a56a45037ab2364141/'+$(this).data('employee_indentity_number')+'/0/null',
      type: 'GET',
      success: function(response){
        family_id = response.Data[0].family_id;
        status_marital = response.Data[0].marital_status;
        document_marital = response.Data[0].document_url;
        $.ajax({
          url: apiUrl + '/9a01bca1e20f48f736f8238943518334/'+response.Data[0].employee_identity_number,
          type: 'get',
          success: function(response){
            Swal.close();
            let marital = response.Data.filter((item)=> item.employee_family_id == family_id);
            marital.map(
              (item, index) => {
              $('.modal-body-marital').append(`
                  <div class="card mb-3 mx-3">
                    <div class="card-header border-bottom d-flex justify-content-between align-items-baseline mb-3">
                      <div>
                        <h5 class="card-title">
                          ${index+1}
                        </h5>
                      </div>
                      <div>
                        <div class="input-group">
                          <button class="btn py-0 px-2"><i class="text-success fas fa-check-circle"></i></button>
                          <button class="btn py-0 px-2"><i class="text-danger fas fa-times-circle"></i></button>
                        </div>
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-6">
                          <div class="mb-3">
                            <div class="form-group
                            ">
                              <label class="mb-0">Marital Status</label>
                              <div class="py-2">
                                <label>${status_marital}</label>
                              </div>
                            </div>
                          </div>
                          <div class="mb-3">
                            <div class="form-group
                            ">
                              <label class="mb-0">Spouse Name</label>
                              <div class="py-2">
                                <label>${item.fullname_family}</label>
                              </div>
                            </div>
                          </div>
                          <div class="mb-3">
                            <div class="form-group
                            ">
                              <label class="mb-0">Spouse Identity Number</label>
                              <div class="py-2">
                                <label>${item.identity_number}</label>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <div class="form-group
                            ">
                              <label class="mb-0">Document</label>
                              <div class="py-2">
                                ${document_marital == null ? '-' : '<a href="'+document_marital+'" data-fancybox><i class="text-info fa-solid fa-cloud-arrow-down"></i></a>'}
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                `);
              }
            )
          }
        });
      }
    });
  });

  $('.detail-family').click(function(){
    $('#title-family').html('Detail Family Member');
    $('.modal-body-family').html('');
    Swal.fire({
      title: 'Please Wait !',
      html: 'Processing...',
      allowOutsideClick: false,
      allowEscapeKey: false,
      didOpen: () => {
          Swal.showLoading();
      },
    });
    $.ajax({
      url: apiUrl + '/9a01bca1e20f48f736f8238943518334/'+$(this).data('employee_indentity_number')+'/0/null',
      type: 'get',
      success: function(response){
        Swal.close();
        console.log(response);
        response.Data.map(
          (item, index) => {
            $('.modal-body-family').append(`
              <div class="card mb-3 mx-3">
                <div class="card-header border-bottom d-flex justify-content-between align-items-baseline mb-3">
                  <div>
                    <h5 class="card-title
                    ">${index+1}</h5>
                  </div>
                  <div>
                    <div class="input-group">
                      <button class="btn py-0 px-2"><i class="text-success fas fa-check-circle"></i></button>
                      <button class="btn py-0 px-2"><i class="text-danger fas fa-times-circle"></i></button>
                    </div>
                  </div>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3">
                        <div class="form-group
                        ">
                          <label class="mb-0">Family Name</label>
                          <div class="py-2">
                            <label>${item.fullname_family}</label>
                          </div>
                        </div>
                      </div>
                      <div class="mb-3">
                        <div class="form-group
                        ">
                          <label class="mb-0">Identity Number</label>
                          <div class="py-2">
                            <label>${item.identity_number}</label>
                          </div>
                        </div>
                      </div>
                      <div class="mb-3">
                        <div class="form-group
                        ">
                          <label class="mb-0">Relationship</label>
                          <div class="py-2">
                            <label>${item.relations}</label>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="mb-3">
                        <div class="form-group
                        ">
                          <label class="mb-0">Document</label>
                          <div class="py-2">
                            ${item.document_url == null ? '-' : '<a href="'+item.document_url+'" data-fancybox><i class="text-info fa-solid fa-cloud-arrow-down"></i></a>'}
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            `);
          }
        )
      }
    })
  });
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
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-education-history">{{ lang('Education History') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-bank-account">{{ lang('Bank Account') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-marital-status">{{ lang('Marital Status') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-family-members">{{ lang('Family Member') }}</button>
        </li>
      </ul>
      <div class="tab-content px-0">
        <div class="tab-pane fade show active" id="navs-education-history" role="tabpanel">
          @include('content.employee-data-approval.tabs.education-history')
        </div>
        <div class="tab-pane fade" id="navs-bank-account" role="tabpanel">
          @include('content.employee-data-approval.tabs.bank-account')
        </div>
        <div class="tab-pane fade" id="navs-marital-status" role="tabpanel">
          @include('content.employee-data-approval.tabs.marital-status')
        </div>
        <div class="tab-pane fade" id="navs-family-members" role="tabpanel">
          @include('content.employee-data-approval.tabs.family-members')
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
