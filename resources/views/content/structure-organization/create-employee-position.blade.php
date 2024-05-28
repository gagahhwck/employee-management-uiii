@extends('layouts/layoutMaster')

@section('title', lang('SOTK Data'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
<script>
  $(document).ready(function() {
    $('#homebasePositionCategory').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/d707940521a9c64579d7c70d7bf5089b',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.name,
          }
      })
    }));

    $("#homebasePositionCategory").change(function () {
      $('#homebasePosition').select2(data_select2({
        placeholder: 'Select',
          url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e/0/0/' + $(this).val(),
          callback: (response) => response.data.map(function(item) {
            return {
                id: item.positionid,
                text: item.name,
                workLocation: item.worklocationname
              }
            })
          }));
          $('#homebasePosition').html('');
          $('#homebaseWorkLocationName').val('');
        });


    $('#homebasePosition').change(function(){
      $('#homebaseWorkLocationName').val($(this).select2("data")[0].workLocation);
    })

    $('.employee-select').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/1353810d1a39470bf97548c0999801d0/0/0',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.userid,
              text: item.fullname,
              usrid: item.userid,
              identify: item.identifynumber,
              employmentStatusName: item.employmentstatusname,
              positionName: item.positionname,
              workLocation: item.worklocationname
          }
      })
    }));

    $('.employee-select').change(function(){
      Swal.fire({
        title: 'Loading...',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading()
        },
      });
      var selectedUsrId = $(this).select2("data")[0].usrid;
      var selectedIndentify = $(this).select2("data")[0].identify;
      var selectedStatusName = $(this).select2("data")[0].employmentStatusName;
      var selectedPositionName = $(this).select2("data")[0].positionName;
      var selectedWorkLocation = $(this).select2("data")[0].workLocation;
      $.ajax({
        url : apiUrl + '/77a5b48a29591d1639eb4d02ed7fc07b/' + selectedUsrId,
        type: 'GET',
        success: function(response) {
          Swal.close();
          $('.position-delegation').removeClass('d-none');
          $('.expanded-card-trigger').removeClass('d-none');
          if (response.Data[0].employment_type_id == 1) {
            $('.employee-list').removeClass('col-md-12');
            $('.structural-position').removeClass('d-none');
          } else {
            $('.employee-list').addClass('col-md-12');
            $('.structural-position').addClass('d-none');
          }
          $('.employee-classification').val(selectedStatusName);
          $('.employee-position').val(selectedPositionName);
          $('.employee-work-location').val(selectedWorkLocation);
          $.ajax({
            url: apiUrl + '/54a1ed72613fe023c6d66921ee66844f/0/'+ selectedUsrId,
            type: 'GET',
            success: function(response){
              $('#homebaseHomebaseStatus').val(response.data[0].homebasestatus);
              if (response.data.length > 0) {
                $('.position-history').removeClass('disabled');
              } else {
                $('.position-history').addClass('disabled');
              }
            }
          })
        }
      })
      $('.employee-nrp').val(selectedIndentify);
    });

    $('#form-homebase').submit(function(event){
      event.preventDefault();
      const form = $(this);
      const formDataHomebase = new FormData();
      formDataHomebase.append('employeeidentitynumber', $('.employee-nrp').val());
      formDataHomebase.append('positionid', $('#homebasePosition').val());
      formDataHomebase.append('startdate', $('#homebaseStartdate').val());
      if ($('#homebaseEvidance')[0].files.length > 0) {
        formDataHomebase.append('file', $('#homebaseEvidance')[0].files[0]);
      }
      formDataHomebase.append('activestatus', $('#homebaseActiveStatus').val());
      formDataHomebase.append('homebasestatus', $('#homebaseHomebaseStatus').val());
      formDataHomebase.append('_method', 'post');
      Swal.fire({
        title: 'Loading...',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading()
        },
      });
      $.ajax({
        url: apiUrl + '/8156e5d87e6526ec96b2f15fc1881917',
        type: 'POST',
        data: formDataHomebase,
        contentType: false,
        processData: false,
        success: function(response){
          Swal.close();
          Swal.fire({
            title: 'Success',
            text: response.message,
            icon: 'success',
            showCancelButton: false,
            showConfirmButton: false,
            timer: 1500
          });
        },
        error: function(res){
          Swal.close();
          Swal.fire({
            title: 'Error',
            text: res.responseJSON.message,
            icon: 'error',
            showCancelButton: false,
            showConfirmButton: false,
            timer: 1500
          });
        }
      });
    })
  });
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Organizational Structure') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Employee Position Data') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
        <a class="btn btn-sm btn-secondary" href="{{ route('organizational-structure.struktur-organisasi') }}">{{ lang('Back') }}</a>
    </div>
    <div>
      <a class="btn btn-sm btn-primary position-history disabled" href="">{{ lang('View Employee Position History') }}</a>
    </div>
  </div>
  <div class="card-body">
    <div class="card">
      <div class="card-header border-bottom mb-3 pb-3">
        <h5 class="mb-0">{{ lang('Employee Data') }}</h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="employee-list col-md-6 col-md-12">
            <div class="mb-3">
              <label class="form-label">{{ lang('Employee Name') }} <span class="text-danger">*</span></label>
              <select class="form-select employee-select"></select>
            </div>
          </div>
          <div class="structural-position col-md-6 d-none">
            <div class="mb-3">
              <label class="form-label">{{ lang('Structural Position') }} <span class="text-danger">*</span></label>
              <input class="form-control" type="text" readonly>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">{{ lang('NRP') }}</label>
              <input type="text" class="form-control employee-nrp" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Position') }}</label>
              <textarea class="form-control employee-position" readonly></textarea>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">{{ lang('Employee Classification Details') }}</label>
              <input type="text" class="form-control employee-classification" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Work Location') }}</label>
              <textarea class="form-control employee-work-location" readonly></textarea>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card expanded-card-trigger d-none mt-4">
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#homebase">{{ lang('Homebase') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#structure-position">{{ lang('Structure Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#delegation">{{ lang('Delegation') }}</button>
        </li>
      </ul>
      <div class="tab-content">
        <div class="tab-pane fade show active" id="homebase" role="tabpanel">
          <form id="form-homebase" method="post">
            @csrf
            <input type="hidden" name="homebasestatus" id="homebaseHomebaseStatus">
            <input type="hidden" class="employee-nrp" name="employeeidentitynumber">
            <div class="mb-3">
              <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
              <select class="form-select" id="homebasePositionCategory"></select>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Position') }} <span class="text-danger">*</span></label>
              <select class="form-select" id="homebasePosition" name="positionid"></select>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Work Location') }}</label>
              <input class="form-control" id="homebaseWorkLocationName" type="text" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
              <input class="form-control" type="date" name="startdate" id="homebaseStartdate">
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Evidance') }} <span class="text-danger">*</span></label>
              <input class="form-control" type="file" name="file" id="homebaseEvidance">
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Active Status') }} <span class="text-danger">*</span></label>
              <select class="form-select" id="homebaseActiveStatus" name="activestatus">
                <option value="0">{{ lang('NO') }}</option>
                <option value="1">{{ lang('YES') }}</option>
              </select>
            </div>
            <div class="text-center">
              <button class="btn btn-sm btn-success" type="submit">{{ lang('Save') }}</button>
            </div>
          </form>
        </div>
        <div class="tab-pane fade show active" id="structure-position" role="tabpanel">

        </div>
        <div class="tab-pane fade" id="delegation" role="tabpanel">
          <div class="mb-3">
            <label class="form-label">{{ lang('Delegation Type') }} <span class="text-danger">*</span></label>
            <select class="form-select"></select>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
            <select class="form-select position-category"></select>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Position') }} <span class="text-danger">*</span></label>
            <select class="form-select position"></select>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Work Location') }}</label>
            <select class="form-select"></select>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
                    <select class="form-select"></select>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">{{ lang('End Date') }}</label>
                    <select class="form-select"></select>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6">&nbsp;</div>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Evidance') }} <span class="text-danger">*</span></label>
            <input class="form-control" type="file" name="" id="">
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
