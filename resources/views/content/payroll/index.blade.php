@extends('layouts.layoutMaster')

@section('title', 'Manage Payroll')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')
    <style>
    </style>
@endsection

@section('page-script')
    <script>
      $('document').ready(function(){
        table_datatable('#table-component');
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
    <li class="breadcrumb-item active">{{ lang('Management Component Payroll') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <table class="table table-bordered" id="table-component">
      <thead class="table-dark text-center">
        <tr>
          <th>{{ lang('No') }}</th>
          <th>{{ lang('Component Name') }}</th>
          <th>{{ lang('Component Type') }}</th>
          <th>{{ lang('Percentage').' '.'(%)' }}</th>
          <th>{{ lang('Description') }}</th>
          <th>{{ lang('Action') }}</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($response as $item)
        <tr>
          <td class="text-center">{{ no($response,$loop) }}</td>
          <td class="text-center">{{ $item->periode }}</td>
          <td>{!! $item->keterangan ?? '-' !!}</td>
          <td class="p-0">
            <a class="btn" href="{{ route('payroll.detail-payroll', $item->id) }}" data-bs-toggle="tooltip" title="{{ lang('detail periode') }}"><i class="text-info fa-solid fa-circle-info"></i></a>
            <button class="btn px-1 edit-periode"
            data-bs-target="#periodeModal"
            data-bs-toggle="modal"
            data-bs-toggle="tooltip"
            data-periode_id="{{ $item->id }}"
            title="{{ lang('Edit Periode') }}"><i class="text-warning fa-solid fa-pen-to-square"></i></button>
            <button class="btn remove" data-bs-toggle="tooltip" title="{{ lang('Delete Periode') }}" data-url="{{ api_url('payroll', '/periode-penggajian/' . $item->id) }}"><i class="text-danger fa-solid fa-trash"></i></button>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
