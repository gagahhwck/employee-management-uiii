@extends('layouts/layoutMaster')
@section('title', 'Logs')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/animate-css/animate.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables/jquery.dataTables.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-responsive/datatables.responsive.js')}}"></script>
@endsection

@section('content')
<div class="card">
  <div class="card-header">
    <h5 class="card-title mb-0">Logs Activity</h5>
  </div>
  <div class="card-datatable table-responsive">
    <table id="table-log-activity" class="datatables-log-activity table table-striped table-hover border-top">
      <thead>
        <tr>
          <th></th>
          <th>User</th>
          <th>Peran</th>
          <th>Deskripsi</th>
          <th>Waktu</th>
        </tr>
    </thead>
    </table>
  </div>
</div>
<div id="modal-log" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modal-logLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
          <div class="modal-header bg-c-blue">
              <h5 class="modal-title text-white" id="modal-logLabel">Detail Log Aktivitas Pengguna</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <div class="row mt-4">
                  <div class="col-md-6">
                      <div class="table-responsive">
                          <table class="table table-sm table-hover table-striped">
                              <thead>
                                  <tr><th colspan="3" class="px-2">Data Lama</th></tr>
                              </thead>
                              <tbody id="table-data-lama">

                              </tbody>
                          </table>
                      </div>
                  </div>
                  <div class="col-md-6">
                      <div class="table-responsive">
                          <table class="table table-sm table-hover table-striped">
                              <thead>
                                  <tr><th colspan="3" class="px-2">Data Baru</th></tr>
                              </thead>
                              <tbody id="table-data-baru">

                              </tbody>
                          </table>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
</div>
@endsection


@section('page-script')
<script>
  $(document).ready(function () {
    $("#table-log-activity").dataTable({
      "processing": true,
      "serverSide": true,
      "ajax": baseUrl + 'logs',
      "columns": [
        {data: 'responsive',  name: 'responsive',             orderable: false,   searchable:false},
        {data: 'user',        name: 'users.name'},
        {data: 'role',        name: 'roles.name'},
        {data: 'deskripsi',   name: 'description',            orderable: false},
        {data: 'waktu',       name: 'activity_log.created_at',searchable: false},
      ],
      "columnDefs": [COLUMNRESPONSIVE],
      "order": [[ 4, "desc" ]],
      "language": LANGUAGE,
      "responsive": {
        details: {
          display: $.fn.dataTable.Responsive.display.modal({
            header: function (row) {
              var data = row.data();
              return 'Details of ' + data['name'];
            }
          }),
          type: 'column',
          renderer: function (api, rowIdx, columns) {
            var data = $.map(columns, function (col, i) {
              return col.title !== '' ? `<tr data-dt-row="${col.rowIndex}" data-dt-column="${col.columnIndex}"><td>${col.title}:</td><td>${col.data}</td></tr>`: '';
            }).join('');
            return data ? $('<table class="table"/><tbody />').append(data) : false;
          }
        }
      },
    });

    setTimeout(function () {
      $('.dataTables_filter .form-control').removeClass('form-control-sm');
      $('.dataTables_length .form-select').removeClass('form-select-sm');
    }, 300); // validating form and updating user's data

    // $(document).on('click',".detail-log",function () {
    //   const btn = this;
    //   $(btn).html(`<div class="spinner-border spinner-border-sm" role="status">
    //                   <span class="sr-only">Loading...</span>
    //               </div>`);
    //   $.get(baseUrl + 'log-activity/' + $(btn).data('id'), function (response) {
    //     $(btn).html('<i class="fas fa-eye"></i>');
    //     $("#modal-log").modal('show');
    //     $('#nama-detail-log').html(response.nama);
    //     $('#role-detail-log').html(response.role);
    //     $('#description-detail-log').html(response.description);
    //     $('#created_at-detail-log').html(response.created_at);
    //     $("#table-data-lama").html('');
    //     $("#table-data-baru").html('');
    //     $.each(response.data_lama, function (key, item) {
    //       $("#table-data-lama").append(`
    //         <tr>
    //           <td class="px-2">${key}</td>
    //           <td class="px-0" width="10px">:</td>
    //           <td class="pl-0 pr-3">${item}</td>
    //         </tr>
    //       `);
    //     });
    //     $.each(response.data_baru, function (key, item) {
    //       $("#table-data-baru").append(`
    //         <tr>
    //           <td class="px-2">${key}</td>
    //           <td class="px-0" width="10px">:</td>
    //           <td class="px-2">${item}</td>
    //         </tr>
    //       `);
    //     });
    //   });
    // });
  });
</script>
@endsection
