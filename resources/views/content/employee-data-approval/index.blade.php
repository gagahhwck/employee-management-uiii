@extends('layouts/layoutMaster')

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
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables/jquery.dataTables.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-responsive/datatables.responsive.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/datatables-buttons.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/jszip/jszip.js')}}"></script>
<script src="{{asset('assets/vendor/libs/pdfmake/pdfmake.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/buttons.html5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/buttons.print.js')}}"></script>
<!-- Flat Picker -->
<script src="{{asset('assets/vendor/libs/moment/moment.js')}}"></script>
<script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
<!-- Row Group JS -->
<script src="{{asset('assets/vendor/libs/datatables-rowgroup/datatables.rowgroup.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.js')}}"></script>
<!-- Form Validation -->
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/FormValidation.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/AutoFocus.min.js')}}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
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
$(document).ready(function() {
  $('#checkAllEdu').click(function() {
    $('.checkEachEdu').prop('checked', this.checked);
    if ($('.checkEachEdu:checked').length > 0) {
      $('#approveEducation').removeClass('disabled');
    } else {
      $('#approveEducation').addClass('disabled');
    }
  });
  $('#checkAllBank').click(function() {
    $('.checkEachBank').prop('checked', this.checked);
    if ($('.checkEachBank:checked').length > 0) {
      $('#approveBank').removeClass('disabled');
    } else {
      $('#approveBank').addClass('disabled');
    }
  });
  $('#checkAllMarital').click(function() {
    $('.checkEachMarital').prop('checked', this.checked);
    if ($('.checkEachMarital:checked').length > 0) {
      $('#approveMarital').removeClass('disabled');
    } else {
      $('#approveMarital').addClass('disabled');
    }
  });
  $('#checkAllFamily').click(function() {
    $('.checkEachFamily').prop('checked', this.checked);
    if ($('.checkEachFamily:checked').length > 0) {
      $('#approveFamily').removeClass('disabled');
    } else {
      $('#approveFamily').addClass('disabled');
    }
  });


  approval_data('#approveEducation','.checkEachEdu','/2e029f22248e8141d6cdb669198d51be','/40efa6b2092e0a769d8692b400e47591','education_history_id');
  approval_data('#approveBank','.checkEachBank','/2e029f22248e8141d6cdb669198d51be','/40efa6b2092e0a769d8692b400e47591','bank_account_id');
  approval_data('#approveMarital','.checkEachMarital','/2e029f22248e8141d6cdb669198d51be','/40efa6b2092e0a769d8692b400e47591','marital_status_id');
  approval_data('#approveFamily','.checkEachFamily','/2e029f22248e8141d6cdb669198d51be','/40efa6b2092e0a769d8692b400e47591','family_member_id');



  $('#table-education-approve').DataTable({
      lengthMenu: [
          [10, 25, 50, 100, -1],
          [10, 25, 50, 100, "All"]
      ],
      order: [[0, 'asc']],
      dom: 'Bfrtip',
      responsive: true,
      language: {
          searchPlaceholder: "{{ lang('Search') }}",
          search: "",
          lengthMenu: "MENU",
          paginate: {
              previous: "<i class='fa-solid fa-less-than'></i>",
              next: "<i class='fa-solid fa-greater-than'></i>"
          }
      },
  });

  $('#table-bank-approve').DataTable({
      lengthMenu: [
          [10, 25, 50, 100, -1],
          [10, 25, 50, 100, "All"]
      ],
      order: [[0, 'asc']],
      dom: 'Bfrtip',
      responsive: true,
      language: {
          searchPlaceholder: "{{ lang('Search') }}",
          search: "",
          lengthMenu: "MENU",
          paginate: {
              previous: "<i class='fa-solid fa-less-than'></i>",
              next: "<i class='fa-solid fa-greater-than'></i>"
          }
      },
  });

  $('#table-marital-approve').DataTable({
      lengthMenu: [
          [10, 25, 50, 100, -1],
          [10, 25, 50, 100, "All"]
      ],
      order: [[0, 'asc']],
      dom: 'Bfrtip',
      responsive: true,
      language: {
          searchPlaceholder: "{{ lang('Search') }}",
          search: "",
          lengthMenu: "MENU",
          paginate: {
              previous: "<i class='fa-solid fa-less-than'></i>",
              next: "<i class='fa-solid fa-greater-than'></i>"
          }
      },
  });

  $('#table-family-approve').DataTable({
      lengthMenu: [
          [10, 25, 50, 100, -1],
          [10, 25, 50, 100, "All"]
      ],
      order: [[0, 'asc']],
      dom: 'Bfrtip',
      responsive: true,
      language: {
          searchPlaceholder: "{{ lang('Search') }}",
          search: "",
          lengthMenu: "MENU",
          paginate: {
              previous: "<i class='fa-solid fa-less-than'></i>",
              next: "<i class='fa-solid fa-greater-than'></i>"
          }
      },
  });

  setTimeout(() => {
      $(".dt-button").removeClass('dt-button');
      $(".buttons-html5").addClass('btn');
      $(".buttons-html5").addClass('btn-secondary');
      $(".buttons-print").addClass('btn');
      $(".buttons-print").addClass('btn-secondary');
  }, 100);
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
