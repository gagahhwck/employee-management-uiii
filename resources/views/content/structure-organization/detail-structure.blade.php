@extends('layouts.layoutMaster')
@section('title', lang('SOTK Data'))


@section('vendor-style')

@endsection

@section('vendor-script')
@endsection

@section('page-style')
@endsection

@section('page-script')
@endsection

@section('content')
<div class="d-flex justify-content-between">
  <div>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb breadcrumb-style">
        <li class="breadcrumb-item">
          <a href="{{ route('home') }}">{{ lang('Home') }}</a>
        </li>
        <li class="breadcrumb-item">
          <a href="javascript:void(0);">{{ lang('Organizational Structure') }}</a>
        </li>
        <li class="breadcrumb-item">
          <a href="{{ route('organizational-structure.data-sotk.index') }}">{{ lang('SOTK Data') }}</a>
        </li>
        <li class="breadcrumb-item active">{{ lang('Chart') }}</li>
      </ol>
    </nav>
  </div>
  <div>
    <a href="{{ route('organizational-structure.data-sotk.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> {{ lang('Back') }}</a>
  </div>
</div>

<iframe src="{{ url('sotk/index.html') }}" frameborder="0" width="100%" style="height: calc(100vh - 180px); min-height: 400px;"></iframe>
@endsection
