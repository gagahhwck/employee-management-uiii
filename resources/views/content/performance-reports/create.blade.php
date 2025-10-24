@extends('layouts.layoutMaster')

@section('title', lang('Daily Performance'))
@section('vendor-style')
@endsection

@section('vendor-script')
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Daily Performance') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('performance-reports.index') }}">{{ lang('Personal Daily Performance') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('performance-reports.store') }}">{{ lang('Create Personal Daily Performance') }}</a>
    </li>
  </ol>
</nav>
<form action="{{ api_url('lkh', 'performance-reports') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div class="">
                <h5>
                    {{ lang('Personal Daily Performance') }} - {{ lang('Create') }}
                </h5>
            </div>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label for="date">{{ lang('Date') }}</label>
                <input type="date" class="form-control " id="date" name="date">
                <div class="invalid-feedback"></div>
            </div>
        </div>
        <div class="card-footer text-end">
            <a class="btn btn-outline-dark" href="{{ route('performance-reports.index') }}">{{ lang('Back') }}</a>
            <button type="submit" class="btn btn-primary">{{ lang('Next') }}</button>
        </div>
    </form>
</div>
@endsection

@section('page-script')
<script>
    $(document).ready(function() {
        ajax_submit('form', function (response) {
            if (response.success) {
                location.href = baseUrl + '/performance-reports/' + response.data.id + '/edit';
            }
        });
    });
</script>
@endsection
