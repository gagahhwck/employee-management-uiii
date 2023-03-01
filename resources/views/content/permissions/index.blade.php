@extends('layouts/layoutMaster')

@section('title', 'Permission Management')

@section('vendor-style')
@endsection

@section('vendor-script')
@endsection

@section('page-script')
<script>
  $(document).ready(function() {
      ajax_submit('#form-permissions', function(response) {
          if (response.success) {
              location.reload();
          }
      });

      $(".edit").click(function () {
        $(".offcanvas-title").text("Edit Permission");
        $("#form-permissions").attr('action', $(this).data('action'));
        $("[name='_method']").val("PUT");
        $("#name").val($(this).data('name'));
        $("#name").removeClass('is-invalid');
        $(".invalid-feedback").html('')
      });

      $(".add").click(function () {
        $(".offcanvas-title").text("Add New Permission");
        $("#form-permissions").attr('action', $(this).data('action'));
        $("[name='_method']").val("POST");
        $("#name").val('');
        $("#name").removeClass('is-invalid');
        $(".invalid-feedback").html('')
      });
  });
</script>
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div class="">
                <h5>
                    Permission Management
                </h5>
            </div>
            <div class="">
                <form class="d-inline">
                    <div class="input-group">
                        <input type="text" class="form-control" name="q" placeholder="Search" value="{{ request()->q }}">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            @permission('permission-create')
                                <a class="btn btn-primary add" data-bs-toggle="offcanvas" data-action="{{ route('permissions.store') }}" title="Add New Permission" href="#offcanvasPermission">
                                    <i class="fas fa-plus"></i>
                                </a>
                            @endpermission
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-datatable table-responsive">
            <div class="table-responsive">
                <table class="table table-striped table-hover border-top">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Created At</th>
                            <th>Updated At</th>
                            <th>Action</ths>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $permission)
                            <tr>
                                <td>{{ $permission->name }}</td>
                                <td>{{ $permission->created_at ? tgl(date('Y-m-d', strtotime($permission->created_at))) . ' ' . date('H:i', strtotime($permission->created_at)) : '-' }}
                                </td>
                                <td>{{ $permission->updated_at ? tgl(date('Y-m-d', strtotime($permission->updated_at))) . ' ' . date('H:i', strtotime($permission->updated_at)) : '-' }}
                                </td>
                                <td>
                                    @permission('permission-edit')
                                        <a class="btn btn-icon edit" data-bs-toggle="offcanvas" title="Edit" href="#offcanvasPermission" data-action="{{ route('permissions.update', $permission->id) }}" data-name="{{ $permission->name }}">
                                            <i class="fas fa-pen text-warning"></i>
                                        </a>
                                    @endpermission
                                    @permission('permission-delete')
                                        <form action="{{ route('permissions.destroy', $permission->id) }}" method="post"
                                            class="d-inline">
                                            @method('delete')
                                            @csrf
                                            <button class="btn btn-icon" data-bs-toggle="tooltip" title="Delete" onclick="return confirm('Are you sure want delete this permission?')">
                                                <i class="fas fa-trash text-danger"></i>
                                            </button>
                                        </form>
                                    @endpermission
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasPermission" aria-labelledby="offcanvasPermissionLabel">
        <div class="offcanvas-header">
            <h5 id="offcanvasPermissionLabel" class="offcanvas-title">Add Permission</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mx-0 flex-grow-0">
            <form class="pt-0" id="form-permissions">
              @csrf @method('POST')
                <div class="mb-3">
                      <label for="name">Name</label>
                      <input type="text" class="form-control" id="name" name="name" placeholder="Enter Permission Name">
                      <span class="invalid-feedback"></span>
                </div>
                <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit">Save</button>
                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
            </form>
        </div>
    </div>
@endsection
