@extends('layouts.layoutMaster')

@section('title', lang('SOTK Data'))

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables/jquery.dataTables.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-responsive/datatables.responsive.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
<script>
  $(document).ready(function() {
    let dt_basic;

    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

    // ✅ Global function agar bisa diakses dari render
    window.switchStatusAjax = function(el) {
      const $el = $(el);
      const orgverid = $el.data('id');
      const newStatus = $el.is(':checked') ? 1 : 0;
      const oldStatus = newStatus === 1 ? 0 : 1;

      // tampilkan konfirmasi swal
      Swal.fire({
        title: '{{ lang("Nonactivated SOTK") }}',
        text: `{{ lang("Are you sure you want to disable SOTK") }}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: '{{ lang("Yes, change it!") }}',
        cancelButtonText: '{{ lang("Cancel") }}',
        reverseButtons: true,
        customClass: {
          confirmButton: 'btn btn-primary me-2',
          cancelButton: 'btn btn-label-secondary'
        },
        buttonsStyling: false
      }).then((result) => {
        if (result.isConfirmed) {
          // kirim AJAX POST
          $el.prop('disabled', true);
          $.ajax({
            url: "{{ config('api.ema') }}" + '/03923427980908b80954fec7be52daa8',
            type: 'POST',
            dataType: 'json',
            data: {
              orgverid: orgverid,
              activestatus: newStatus
            },
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
              toastr.success(response.message || 'Status berhasil diperbarui');
              $el.prop('checked', false).prop('disabled', true);
              loadStructure();
            },
            error: function (xhr, status, error) {
              console.error('Gagal update status:', error);
              toastr.error('Gagal memperbarui status');
              // rollback ke kondisi sebelumnya
              $el.prop('checked', oldStatus === 1);
            },
            complete: function () {
              $el.prop('disabled', false);
            }
          });
        } else {
          // user batal → rollback switch ke posisi semula
          $el.prop('checked', oldStatus === 1);
        }
      });
    };

    function loadStructure() {
      showLoading();
      $.ajax({
        url: "{{ config('api.ema') }}" + '/4c76e10c981326a6fa92231afd15d068',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
          hideLoading();
          const structures = response.data;
          if (!dt_basic) {
            dt_basic = $('.datatable-structure').DataTable({
              autoWidth: true,
              data: structures,
              columns: [
                {
                  data: null,
                  title: 'No',
                  orderable: false,
                  searchable: false,
                  render: (data, type, row, meta) => meta.row + 1
                },
                { data: 'orgvername', title: '{{ lang("SOTK Name") }}' },
                { data: 'orgverdesc', title: '{{ lang("SOTK Description") }}' },
                {
                  data: 'activestatus',
                  title: '{{ lang("Active Status") }}',
                  render: function (data, type) {
                    if (type === 'display') {
                      if (data == 1) {
                        return '<span class="badge rounded-pill bg-success">Active</span>';
                      } else if (data == 0) {
                        return '<span class="badge rounded-pill bg-danger">Nonactive</span>';
                      } else {
                        return data;
                      }
                    }
                    return data;
                  }
                },
                {
                  data: null,
                  title: '{{ lang("Actions") }}',
                  orderable: false,
                  searchable: false,
                  render: function (data, type, full) {
                  const editUrl = baseUrl + '/struktur-organisasi/' + full['orgverid'] + '/edit';
                  const isActive = parseInt(full['activestatus']) === 1;
                  const switchChecked = isActive ? 'checked' : '';
                  const switchDisabled = !isActive ? 'disabled' : '';
                  return `
                    <label class="switch">
                    <input type="checkbox" class="switch-input switch-status" data-id="${full['orgverid']}" ${switchChecked} ${switchDisabled}
                      onchange="switchStatusAjax(this)">
                    <span class="switch-toggle-slider"></span>
                    <span class="switch-label">&nbsp;</span>
                    </label>
                    <a href="${editUrl}" data-bs-toggle="tooltip" title="Edit">
                    <i class="text-warning fas fa-pen"></i>
                    </a>
                  `;
                  }
                }
              ],
              order: [[1, 'desc']],
              displayLength: 10,
              lengthMenu: [10, 25, 50, 75, 100],
              responsive: true
            });
          } else {
            dt_basic.clear().rows.add(structures).draw();
          }
        },
        error: function(xhr, status, error) {
          hideLoading();
          console.error('Error fetching structures:', error);
        }
      });
    }

    loadStructure();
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
  <div class="card-header d-flex align-items-center justify-content-between pb-0">
    <h5 class="card-title">{{ lang('SOTK List') }}</h5>
    <div>
      <a class="btn btn-sm btn-success" href="{{ route('struktur-organisasi.create') }}"><i class="fas fa-plus"></i> {{ lang('Add SOTK') }}</a>
      <a class="btn btn-sm btn-primary" href="{{ route('organizational-structure.detail-chart') }}"><i class="fas fa-bezier-curve"></i> {{ lang('View Chart') }}</a>
    </div>
  </div>
  <div class="card-body">
    <div class="card-datatable table-responsive pt-0">
      <table class="datatable-structure table table-bordered">
        <thead class="table-maritime">
        </thead>
      </table>
    </div>
  </div>
</div>

<div id="loadingOverlay"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
  <div style="position:relative; top:40%;">
    <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="200">
  </div>
</div>

@endsection
