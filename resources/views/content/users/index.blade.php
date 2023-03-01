@extends('layouts/layoutMaster')

@section('title', 'User Management')

@section('vendor-style')
@endsection

@section('vendor-script')
@endsection

@section('page-script')
@endsection

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span>Users</span>
                            <div class="d-flex align-items-end mt-2">
                                <h3 class="mb-0 me-2">{{ $result->total }}</h3>
                            </div>
                            <small>Total Users</small>
                        </div>
                        <span class="badge bg-label-primary rounded p-2">
                            <i class="fas fa-users fa-2x"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span>Students</span>
                            <div class="d-flex align-items-end mt-2">
                                <h3 class="mb-0 me-2">{{ $result->total_student }}</h3>
                            </div>
                            <small>Total Students</small>
                        </div>
                        <span class="badge bg-label-success rounded p-2">
                            <i class="fas fa-user-graduate fa-2x"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span>Lecturers</span>
                            <div class="d-flex align-items-end mt-2">
                                <h3 class="mb-0 me-2">{{ $result->total_lecturer }}</h3>
                            </div>
                            <small>Total Lecturers</small>
                        </div>
                        <span class="badge bg-label-success rounded p-2">
                            <i class="fas fa-chalkboard-teacher fa-2x"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span>Employees</span>
                            <div class="d-flex align-items-end mt-2">
                                <h3 class="mb-0 me-2">{{ $result->total_employee }}</h3>
                            </div>
                            <small>Total Employees</small>
                        </div>
                        <span class="badge bg-label-info rounded p-2">
                            <i class="fas fa-user-tie fa-2x"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div class="">
                <h5>
                    User Management
                </h5>
            </div>
            <div class="">
                <form>
                    <div class="input-group">
                        <input type="text" class="form-control" name="q" placeholder="Search"
                            value="{{ request()->q }}">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            @permission('user-create')
                                <a class="btn btn-primary" data-bs-toggle="tooltip" title="Add New User" href="{{ route('users.create') }}">
                                    <i class="fas fa-plus"></i>
                                </a>
                            @endpermission
                            {{-- @permission('user-import')
                                <button type="button" class="btn btn-outline-success" title="Import" data-toggle="modal"
                                    data-target="#modal-import">
                                    <i class="far fa-file-excel"></i>
                                </button>
                            @endpermission
                            @permission('user-export')
                                <form action="{{ route('users.export') }}" class="d-inline" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-info" title="Export">
                                        <i class="fas fa-file-export"></i>
                                    </button>
                                </form>
                            @endpermission --}}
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
                            <th>Username</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Created At</th>
                            <th>Updated At</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($result->data as $user)
                            <tr>
                                <td>{{ $user->username }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    {{ $user->created_at ? date('F d, Y - H:i', strtotime($user->created_at)) : '-' }}
                                </td>
                                <td>
                                    {{ $user->updated_at ? date('F d, Y - H:i', strtotime($user->updated_at)) : '-' }}
                                </td>
                                <td>
                                    @if ($user->status == 1)
                                        <span class="badge bg-success">Active</span>
                                    @elseif ($user->status == 0)
                                        <span class="badge bg-danger">Passive</span>
                                    @endif
                                </td>
                                <td>
                                    <a class="btn btn-icon" data-toggle="tooltip" title="Detail" href="{{ route('users.show', $user->username) }}">
                                        <i class="fas fa-eye text-info"></i>
                                    </a>
                                    @permission('user-edit')
                                        <a class="btn btn-icon" data-toggle="tooltip" title="Edit" href="{{ route('users.edit', $user->username) }}">
                                          <i class="fas fa-pen text-success"></i>
                                        </a>
                                    @endpermission
                                    @permission('user-delete')
                                        <form action="{{ route('users.destroy', $user->id) }}" method="post" class="d-inline">
                                            @method('delete')
                                            @csrf
                                            <button class="btn btn-icon" data-toggle="tooltip" title="Delete"
                                                onclick="return confirm('Are you sure want delete this user?')">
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
        <!-- /.card-body -->
        <div class="card-footer clearfix">
            @include('_partials.pagination', ['paginator' => $result])
        </div>
    </div>

    {{-- import xlsx --}}
    <div class="modal fade" id="modal-import">
        <div class="modal-dialog">
            <form action="{{ route('users.import') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Import user</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="file">File input</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input accept=".xlsx" type="file" class="custom-file-input" id="file"
                                        name="file">
                                    <label class="custom-file-label" for="file">Choose file</label>
                                </div>
                                @error('file')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="reset" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Import</button>
                    </div>
                </div>
            </form>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
@endsection
