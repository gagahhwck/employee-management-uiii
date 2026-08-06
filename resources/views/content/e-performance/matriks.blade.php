@extends('layouts.layoutMaster')

@section('title', lang('Role-Outcome Matrix'))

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
<style>
  .custom-gap {
    gap: 10rem;
    margin-bottom: 10px;
  }
</style>
@endsection

@section('page-script')
<script>
  $(document).ready(function(){
    $('.detail-outcome').on('click', function() {
      $('#outcomeModal').modal('show');
    });
  });
</script>
@endsection

@section('content')
<div class="d-flex justify-content-between">
  <div>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb breadcrumb-style1">
        <li class="breadcrumb-item">
          <a href="{{ route('home') }}">{{ lang('Home') }}</a>
        </li>
        <li class="breadcrumb-item">
          <a href="javascript:void(0)">{{ lang('Performance Reports') }}</a>
        </li>
        <li class="breadcrumb-item">
          <a href="{{ route('performance-reports.e-performance.individual') }}">{{ lang('Employee Performance Plan') }}</a>
        </li>
        <li class="breadcrumb-item active">
          <a href="{{ route('performance-reports.e-performance.matrix-role-result') }}">{{ lang('Role-Outcome Matrix') }}</a>
        </li>
      </ol>
    </nav>
  </div>
  <div>
    <a href="{{ route('performance-reports.e-performance.individual') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> {{ lang('Back') }}</a>
  </div>
</div>
<div class="card">
  <div class="card-body">
    <h5 class="text-center">{{ lang('Role-Outcome Matrix') }}</h5>
    <div class="d-flex custom-gap">
      <div>
        <label class="form-label">{{ lang('Periode') }}</label>
        <p class="text-primary">1 January 2025 - 30 June 2025</p>
      </div>
      <div>
        <label class="form-label">{{ lang('Approach') }}</label>
        <p class="text-primary">{{ lang('Quantitative') }}</p>
      </div>
      <div>
        <label class="form-label">{{ lang('Status') }}</label>
        <p class="text-warning">{{ lang('Pending') }}</p>
      </div>
    </div>
    <table class="table table-bordered mb-3">
      <thead class="text-center align-middle table-maritime">
        <tr>
          <th class="px-2">{{ lang('No') }}</th>
          <th class="px-2">{{ lang('Work Team') }}</th>
          <th class="px-2">{{ lang('Team Leader') }}</th>
          <th class="px-2">{{ lang('Actions') }}</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="px-2 text-center" style="width: 20px;">1</td>
          <td class="px-2">Annisa Aulia Rahma</td>
          <td class="px-2">Yanuar Firdaus Arie Wibowo</td>
          <td class="text-center px-2" style="width: 130px;">
            <button class="btn px-0 detail-outcome"><i class="text-primary fas fa-info-circle"></i></button>
          </td>
        </tr>
        <tr>
          <td class="px-2 text-center" style="width: 20px;">2</td>
          <td class="px-2">Nur Alief Gagah Wicaksono</td>
          <td class="px-2">Yanuar Firdaus Arie Wibowo</td>
          <td class="text-center px-2" style="width: 130px;">
            <button class="btn px-0 detail-outcome"><i class="text-primary fas fa-info-circle"></i></button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="outcomeModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-body">
        <table class="table table-bordered">
          <tr>
            <td>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eligendi dolorem fugit expedita corrupti quasi, optio reprehenderit praesentium ipsa. Voluptatem praesentium consequuntur nemo, quisquam iste, debitis similique doloribus et dignissimos iusto rem nihil! Assumenda aperiam dolore commodi laboriosam non expedita ipsam, cumque obcaecati nostrum maxime modi vitae vero accusamus aspernatur reprehenderit?</td>
            <td>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eligendi dolorem fugit expedita corrupti quasi, optio reprehenderit praesentium ipsa. Voluptatem praesentium consequuntur nemo, quisquam iste, debitis similique doloribus et dignissimos iusto rem nihil! Assumenda aperiam dolore commodi laboriosam non expedita ipsam, cumque obcaecati nostrum maxime modi vitae vero accusamus aspernatur reprehenderit?</td>
            <td>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eligendi dolorem fugit expedita corrupti quasi, optio reprehenderit praesentium ipsa. Voluptatem praesentium consequuntur nemo, quisquam iste, debitis similique doloribus et dignissimos iusto rem nihil! Assumenda aperiam dolore commodi laboriosam non expedita ipsam, cumque obcaecati nostrum maxime modi vitae vero accusamus aspernatur reprehenderit?</td>
          </tr>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">{{ lang('Cancel') }}</button>
      </div>
    </div>
  </div>
</div>
@endsection
