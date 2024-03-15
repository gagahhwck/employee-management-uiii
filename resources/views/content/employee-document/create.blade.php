@extends('layouts/layoutMaster')
@section('title', lang('Employee Personal Documents'))

@section('page-style')
<style>
  .profile-pic {
    width: 150px; /* adjust as needed */
    height: 150px; /* adjust as needed */
    border-radius: 50%;
    object-fit: cover;
    object-position: top;
  }

  .radius-10 {
    border-radius: 10px;
  }
</style>
@endsection

@section('page-script')
  <script>
    $(document).ready(function(){
      // ajax_submit('#form-employee-data', (response) => location.href = baseUrl + '/data-pegawai/'+response.identity_card_number+'/edit?form-id=2');
      $('#documentCategory').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/1e1d846660e051003dc76dd5385e19cf',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item.id,
              text: item.name,
          }
        })
      }));

      $('#documentType').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/6e0a2791ef2515a50a5e2d76c2ad84c6',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item.type_id,
              text: item.description,
          }
        })
      }));
    });
  </script>
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection


@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Employee Documents') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('employee-document.manage-dokumen-pribadi.index') }}">{{ lang('Manage Personal Documents') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Create') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
      <h5>{{ lang('Add Personal Documents') }}</h5>
    </div>
  </div>
  <div class="card-body">
    <form action="" method="post">
      <div class="mb-3">
        <label class="form-label">{{ lang('Document Category') }} <span class="text-danger">*</span></label>
        <select class="form-select" name="" id="documentCategory"></select>
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Document Type') }} <span class="text-danger">*</span></label>
        <select class="form-select" name="" id="documentTyp~e"></select>
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Document Number') }} <span class="text-danger">*</span></label>
        <input type="number" class="form-control" name="identitycardnumber" placeholder="{{ lang('identity card number') }}" autofocus autocomplete="off">
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Document Name') }} <span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="identitycardnumber" placeholder="{{ lang('identity card number') }}" autofocus autocomplete="off">
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Document Date') }} <span class="text-danger">*</span></label>
        <input type="date" class="form-control" name="identitycardnumber" placeholder="{{ lang('identity card number') }}" autofocus autocomplete="off">
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Description') }}</label>
        <input type="date" class="form-control" name="identitycardnumber" placeholder="{{ lang('identity card number') }}" autofocus autocomplete="off">
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Upload Evidance') }}</label>
        <input type="file" class="form-control" name="identitycardnumber" placeholder="{{ lang('identity card number') }}" autofocus autocomplete="off">
      </div>
    </form>
  </div>
</div>
@endsection
