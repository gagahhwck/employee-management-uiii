@extends('layouts.layoutMaster')

@section('title', lang('Checking Tax'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
<script src="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('page-style')
<style>
  .sticky-cols-container {
      overflow-x: auto;
  }

  .sticky-cols-table th,
  .sticky-cols-table td {
      white-space: nowrap;
  }

  .sticky-cols-table th.sticky,
  .sticky-cols-table td.sticky {
      position: sticky;
      left: 0;
      z-index: 2; /* Ensure it's above other columns */
  }
  .sticky-cols-table th.sticky-1,
  .sticky-cols-table td.sticky-1 {
      position: sticky;
      left: 30px;
      z-index: 2; /* Ensure it's above other columns */
  }

  table thead th {
      padding: 3px;
      position: sticky;
      top: 0;
      z-index: 1;
      width: 25vw;
  }
</style>
@endsection

@section('page-script')
<script>
  $('.thousand').toArray().forEach(function (field) {
      new Cleave(field, {numeral: true, numeralDecimalMark: ',', delimiter: '.'});
  });

  $(document).ready(function(){
    $('.edit').change(function(e){
      e.preventDefault();
      const form = $(this);
      const formData = new FormData();
      formData.append('id', $(this).data('id'));
      formData.append('penggajian_id', $(this).data('penggajian_id'));
      formData.append('nama', $(this).data('name'));
      formData.append('tipe_gaji_id', $(this).data('tipe_gaji_id'));
      formData.append('persentase_gaji', $(this).data('persentase'));
      formData.append('nominal', $(this).val().replace(/\./g, ''));
      $.ajax({
        url: apiUrl + '/gaji',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response){
          toastr.success(response.message);
        },
        error: function(response){
          toastr.error(JSON.parse(response.responseText).message);
        }
      })
    });

    $('#btn-next').click(function(){
      const periodePenggajianId = $(this).data('id');
      Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, proceed!"
      }).then((result) => {
        if (result.isConfirmed) {
          $.ajax({
            url: apiUrl + '/send-reminder-sign_payslip/' + periodePenggajianId,
            type: 'POST',
            success: function(response){
              toastr.success(response.message);
              window.location.href = baseUrl;
            },
            error: function(response){
              toastr.error(JSON.parse(response.responseText).message);
            }
          })
        }
      });
    })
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
      <a href="javascript:void(0);">{{ lang('Employment Tax') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Checking Tax') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex align-items-center justify-content-between align-items-baseline">
    <h5 class="card-title">{{ lang('Checking Tax') }}</h5>
    <div>
      <form>
        <div class="input-group">
          <input type="text" name="q" class="form-control" placeholder="{{ lang('Search') }}" value="{{ request('q') }}">
          <input type="hidden" name="periode_penggajian_id" value="{{ request('periode_penggajian_id') }}">
          <button class="btn btn-primary" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </div>
      </form>
    </div>
  </div>
  <div class="card-body px-0">
    <div class="table-responsive">
      <table class="table table-striped table-bordered sticky-cols-table">
        <thead class="table-dark">
          <tr>
            <th class="sticky">{{ lang('Employee') }}</th>
            <th>{{ lang('Unsigned Payslip') }}</th>
              @foreach ($columns as $column)
                <th>{{ $column->keterangan }}</th>
              @endforeach
            <th>{{ lang('Total') }}</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($response->data as $item)
            <tr>
              <td class="sticky align-middle" style="background: white;">{{ Str::limit($item->nama, 20, '...') }} <span class="badge bg-info">{{ $item->golongan }}</span></td>
              <td class="text-center"><a href="{{ minio_url($item->url_pdf) }}" data-fancybox="not-signed" data-bs-toggle="tooltip" class="btn btn-secondary" title="{{ lang('View Payslip Not Signed') }}"><i class="fa-solid fa-file-pdf"></i></a></td>
              @php
                  $total = 0;
              @endphp
              @foreach ($columns as $g)
                @php
                  $gaji = collect($item->gaji)->firstWhere('keterangan', $g->keterangan);
                  if ($gaji) {
                    if ($gaji->tipe_gaji_id == 1) {
                      $total += $gaji->nominal;
                    } else {
                      $total -= $gaji->nominal;
                    }
                    echo '<td class="text-end"><input type="text" style="width:100px;" name="nominal thousand" data-id="'.$gaji->id.'" data-name="'.$gaji->nama.'" data-penggajian_id="'.$gaji->penggajian_id.'" data-tipe_gaji_id="'.$gaji->tipe_gaji_id.'" data-persentase="'.number_format($gaji->persentase_gaji, 0, '', '').'" data-desc="'.$gaji->keterangan.'" value="'.number_format($gaji->nominal, 0, ',', '.').'" class="form-control text-end thousand edit" '.($gaji->tipe_gaji_id == 1 ? 'disabled' : '').'></td>';
                  } else {
                    echo '<td>0</td>';
                  }
                @endphp
              @endforeach
              <td class="text-end">{{ number_format($total, 0, ',','.') }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="{{ count($columns) + 2 }}" class="text-center">{{ lang('No data available') }}</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="text-end p-3">
      <button id="btn-next" data-id="{{request('periode_penggajian_id')}}" class="btn btn-sm btn-primary">{{ lang('Next')}}</button>
    </div>
  </div>
  <div class="card-footer clearfix py-0">
    @include('_partials.pagination', ['paginator' => $response])
  </div>
</div>
@endsection

