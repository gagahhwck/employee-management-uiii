@extends('layouts/layoutMaster')

@section('title', 'User Management - Detail')

@section('vendor-style')
@endsection

@section('vendor-script')
@endsection

@section('page-style')
    <style>
    </style>
@endsection

@section('page-script')
    <script>
        $(document).ready(function() {

        });
    </script>
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div class="">
                <h5>
                    Edit User
                </h5>
            </div>
        </div>
        <div class="card-body">
            <form id="form-user" action="{{ route('users.update', $user->id) }}" method="post" enctype="multipart/form-data">
                @method('put')
                @csrf
                <div class="text-center mb-5">
                    <img class="change-profile img-fluid img-circle"
                        src="{{ $user->avatar ? api_asset($user->avatar) : 'https://bootdey.com/img/Content/avatar/avatar7.png' }}"
                        alt="User profile picture" style="max-width: 250px" title="Change Avatar" data-toggle="tooltip">
                </div>
                <div class="row">
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="name">Nama</label>
                            <div type="text" class="form-control">{{ $user->name }}</div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <div type="text" class="form-control">{{ $user->username }}</div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <div type="email" class="form-control " id>{{ $user->email }}</div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                        <div class="form-group">
                            <label>Role</label>
                            <div class="form-control">{{ implode(', ', $user->role_names) }}</div>
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        <div class="form-group">
                            <label for="email">Permission</label>
                            <div class="row">
                                @foreach ($permission as $value)
                                    <div class="col-lg-3 col-md-4 col-sm-6">
                                        <label>{{ Form::checkbox('permissions[]', $value->name, in_array($value->name, $user->permission_names) ? true : false, ['class' => 'name', 'disabled']) }}
                                            {{ $value->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            <span class="invalid-feedback"></span>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <div class="form-control">{{ $user->status == 1 ? 'Active' : 'Deactive' }}</div>
                </div>
                <div class="mt-5 text-end">
                    <a class="btn btn-outline-dark" href="{{ route('users.index') }}">Back</a>
                </div>
            </form>
        </div>
        <!-- /.card-body -->
    </div>
@endsection
