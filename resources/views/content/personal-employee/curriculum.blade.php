@extends('layouts/layoutMaster')
@section('title', lang('Curriculum Vitae'))

@section('vendor-style')

@endsection

@section('vendor-script')

@endsection

@section('page-style')
<style>
  .hrtext {
  display: flex;
  flex-direction: row;
  align-items: center;
  }
  .hrtext p {
    font-size: 30px;
    flex-grow: 0;
  }

  .headerhr {
    flex-grow: 1;
    height: 2px;
    margin: 0 0 10px 0.8rem;
    background-color: black;
  }
</style>
@endsection

@section('page-script')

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
    <li class="breadcrumb-item">
      <a href="{{ route('employee-data.personal') }}">{{ lang('Employee Personal Data') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Curriculum Vitae') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header text-center">
    <p class="mb-0">HELLO! I A'M</p>
    <p class="m-0" style="font-size: 30px;">{{ $personal->name }}</p>
  </div>
  <div class="card-body">
    <table class="table table-bordered mb-4">
      <tr>
        <td width=30%>{{ $email->account_value }}</td>
        <td>{{ '-' }}</td>
        <td width=30%>{{ $contact->account_value ?? '-' }}</td>
      </tr>
    </table>
    <div class="hrtext">
      <p>ABOUT ME</p>
      <div class="headerhr"></div>
    </div>
    <table class="table table-borderless">
      <tr class="fw-bold fs-4">
        <td width=25%>EDUCATION</td>
        <td>WORK EXPERIANCE</td>
      </tr>
      @foreach ($educations as $item)
      <tr>
        <td>
          <p class="m-0">{{ date('Y', strtotime($item->start_date)).'-'.date('Y', strtotime($item->end_date)) }}</p>
          <p class="m-0">{{ $item->school_name }}</p>
          <ul>
            <li>{{ $item->program_name.' ('.$personal->backtitle.')' }}</li>
            <li>{!! lang('GPA').' '.'<b>'.$item->final_score.'</b>'.'/4.00' !!}</li>
          </ul>
        </td>
      </tr>
      @endforeach
    </table>
  </div>
</div>
@endsection
