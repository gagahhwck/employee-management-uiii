@extends('layouts/layoutMaster')

@section('title', lang('SOTK Data'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/datatables/jquery.dataTables.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-responsive/datatables.responsive.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons/datatables-buttons.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/jszip/jszip.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/pdfmake/pdfmake.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons/buttons.html5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons/buttons.print.js')}}"></script>
@endsection

@section('page-style')
<style>
.pdf-body {
      background-image: url('/assets/img/loading.gif');
      background-repeat: no-repeat;
      background-position: center;
  }
</style>
@endsection

@section('page-script')
<script>
  $(document).ready(function() {
    table_datatable('#table-sotk');
    $('.switch-status').click(function(){
      Swal.fire({
        title: 'Are you sure?',
        text: "You want to change the status of this SOTK?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes'
      }).then((result) => {
        if (result.isConfirmed) {
          let id = $(this).data('id');
          $.ajax({
            url: apiUrl + '/03923427980908b80954fec7be52daa8',
            type: 'POST',
            data: {
              orgverid: $(this).data('id'),
              activestatus: $(this).prop('checked') ? 1 : 0,
              _method: 'PUT'
            },
            success: function(response) {
              Swal.fire(
                'Success!',
                response.message,
                'success'
              );
              console.log(response);
              location.reload();
            },
            error: function(res){
              Swal.fire(
                'Error!',
                res.responseJSON.message,
                'error'
              );
              location.reload();
            }
          });
        }
      });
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
      <a href="javascript:void(0);">{{ lang('Organizational Structure') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('SOTK Data') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
        <h5>
            {{ lang('SOTK List') }}
        </h5>
    </div>
    <div>
      <form>
        <div>
          <a class="btn btn-sm btn-success" href="{{ route('organizational-structure.create-employee-position') }}"><i class="fas fa-plus"></i> {{ lang('Add Individual Data') }}</a>
        </div>
      </form>
    </div>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover table-striped" id="table-sotk">
        <thead class="table-dark">
          <tr>
            <th>{{ lang('No') }}</th>
            <th>{{ lang('NRP') }}</th>
            <th>{{ lang('Employee Name') }}</th>
            <th>{{ lang('Position') }}</th>
            <th>{{ lang('Structural Position of lecturer') }}</th>
            <th>{{ lang('Delegation') }}</th>
            <th>{{ lang('Start Date') }}</th>
            <th>{{ lang('Action') }}</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($response->data as $item)
          <tr>
            <td>{{ no($response, $loop) }}</td>
            <td>{{ $item->identifynumber }}</td>
            <td>{{ $item->fullname }}</td>
            <td>{{ $item->positionname }}</td>
            <td>{{ $item->stucturalpositionname }}</td>
            <td>{{ $item->positiontypeabbreviation ? '('. $item->positiontypeabbreviation .') ' . $item->delegatepositionname : ''  }}</td>
            <td>{{ $item->positionstartdate ? date('d M Y', strtotime($item->positionstartdate)) : '' }}</td>
            <td>
              <a class="btn" href="{{ route('organizational-structure.employee-position-sotk', $item->identifynumber) }}"><i class="text-info fas fa-info-circle"></i></a>
              {{-- <a href="{{ route('organizational-structure.update-employee-position' , $item->userid) }}" data-bs-toggle="tooltip" title="Edit">
                <i class="text-warning fas fa-pen"></i>
              </a> --}}
            </td>
          </tr>
          @empty

          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
