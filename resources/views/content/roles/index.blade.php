@extends('layouts/layoutMaster')

@section('title', 'Role Management')

@section('vendor-style')
@endsection

@section('vendor-script')
@endsection

@section('page-script')
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div class="">
                <h5>
                    Role Management
                </h5>
            </div>
            <div class="">
                <form class="d-inline">
                    <div class="input-group">
                        <input type="text" class="form-control" name="q" placeholder="Search"
                            value="{{ request()->q }}">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            @permission('role-create')
                                <a class="btn btn-primary" data-bs-toggle="tooltip" title="Add New Role" href="{{ route('roles.create') }}">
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
                        @foreach ($data as $role)
                            <tr>
                                <td>{{ $role->name }}</td>
                                <td>{{ $role->created_at ? tgl(date('Y-m-d', strtotime($role->created_at))) . ' ' . date('H:i', strtotime($role->created_at)) : '-' }}
                                </td>
                                <td>{{ $role->updated_at ? tgl(date('Y-m-d', strtotime($role->updated_at))) . ' ' . date('H:i', strtotime($role->updated_at)) : '-' }}
                                </td>
                                <td>
                                    <a class="btn btn-icon" data-bs-toggle="tooltip" title="Detail" href="{{ route('roles.show',$role->id) }}">
                                        <i class="fas fa-eye text-info"></i>
                                    </a>
                                    @permission('role-edit')
                                        <a class="btn btn-icon" data-bs-toggle="tooltip" title="Edit" href="{{ route('roles.edit',$role->id) }}">
                                            <i class="fas fa-pen text-warning"></i>
                                        </a>
                                    @endpermission
                                    @permission('role-delete')
                                        <form action="{{ route('roles.destroy', $role->id) }}" method="post" class="d-inline">
                                            @method('delete')
                                            @csrf
                                            <button class="btn btn-icon" data-bs-toggle="tooltip" title="Delete" onclick="return confirm('Are you sure want delete this role?')">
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
@endsection
