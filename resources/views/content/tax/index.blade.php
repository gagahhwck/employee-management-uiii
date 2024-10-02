@extends('layouts/layoutMaster')

@section('title', lang('Tax Configuration'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/wizard-ex-checkout.css')}}" />
@endsection

@section('page-script')
<script>
  $('#document').ready(function(){
    $('#periodeList').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/periode-penggajian',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.periode + ' - ' + (item.keterangan ? item.keterangan : `{{ lang('No Description') }}`),
        }
      })
    }));

    $('#periodeList').change(function(){
      $('#periode').val($(this).val());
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
      <a href="javascript:void(0);">{{ lang('Payroll Data') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Tax Configuration') }}</li>
  </ol>
</nav>
<div class="card mb-3">
  <div class="card-header">
    <h5>{{ lang('Tax Configuration') }}</h5>
  </div>
  <div class="card-body">
    <form>
      <div class="col-md-6 mb-3">
        <label class="form-label" for="collapsible-state">{{ lang('Payroll').' '.lang('Period') }}</label>
        <select class="form-select" name="periode_penggajian_id" id="periodeList">
          @if (request('periode_penggajian_id'))
            <option value="{{ request('periode_penggajian_id') }}" selected>{{ request('periode') }}</option>
          @endif
          </select>
        <input type="hidden" name="periode" id="periode" value="{{ request('periode') }}">
      </div>
      <div class="text-end">
        <button class="btn btn-primary btn-sm" type="submit">{{ lang('Submit') }}</button>
      </div>
    </form>
  </div>
</div>
<div class="card {{ request('periode_penggajian_id') ? '' : 'd-none' }}">
  <div class="card-header">
    <h5>{{ $response->keterangan }}</h5>
  </div>
  <div class="card-body">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>#</th>
          <th>{{ lang('Employee') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection

