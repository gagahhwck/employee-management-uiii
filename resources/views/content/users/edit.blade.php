@extends('layouts/layoutMaster')

@section('title', 'User Management - Edit')

@section('vendor-style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <!-- Or for RTL support -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.rtl.min.css" />
@endsection

@section('vendor-script')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.full.min.js"></script>
@endsection

@section('page-style')
    <style>
        .change-profile {
            cursor: pointer;
            transition: 0.3s;
        }

        .change-profile:hover {
            opacity: 0.7;
        }
    </style>
@endsection

@section('page-script')
    <script>
        $(document).ready(function() {
            $('.change-profile').click(function() {
                $('#avatar').click();
            });
            $('#avatar').change(function(event) {
                var reader = new FileReader();
                reader.onload = function() {
                    var output = document.querySelector('.change-profile');
                    output.src = reader.result;
                };
                reader.readAsDataURL(event.target.files[0]);
            });
            $("#roles").select2({
                placeholder: "Pilih Peran",
                allowClear: true,
                width: '100%',
            });
            setTimeout(() => {
                $(".select2-container .select2-search--inline .select2-search__field").css('height',
                    '28px');
                $(".select2-container--default .select2-selection--multiple .select2-selection__choice")
                    .css('color', 'black')
            }, 500);

            ajax_submit('#form-user', function(response) {});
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
                    <input type="file" class="d-none" name="avatar" id="avatar">
                </div>
                <div class="row">
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" id="name" name="name"
                                placeholder="Enter fullname" value="{{ old('name', $user->name) }}">
                            <span class="invalid-feedback"></span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" class="form-control" id="username" name="username"
                                placeholder="Enter username" value="{{ old('username', $user->username) }}">
                            <span class="invalid-feedback"></span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control " id="email" name="email"
                                placeholder="Enter Email" value="{{ old('email', $user->email) }}">
                            <span class="invalid-feedback"></span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                        <div class="form-group">
                            <label>Role</label>
                            <select name="roles[]" multiple class="form-control" id="roles">
                                @foreach ($roles as $role)
                                    <option value="{{ $role }}" {{ in_array($role, $userRole) ? 'selected' : '' }}>
                                        {{ $role }}</option>
                                @endforeach
                            </select>
                            <span class="invalid-feedback"></span>
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        <div class="form-group">
                            <label for="email">Permission</label>
                            <div class="row">
                                @foreach ($permission as $value)
                                    <div class="col-lg-3 col-md-4 col-sm-6">
                                        <label>{{ Form::checkbox('permissions[]', $value->name, in_array($value->name, $user->permission_names) ? true : false, ['class' => 'name']) }}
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
                    <select name="status" class="form-select" id="status">
                        <option value="1" {{ $user->status == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ $user->status == 0 ? 'selected' : '' }}>Deactive</option>
                    </select>
                    <span class="invalid-feedback"></span>
                </div>
                <div class="mt-5 text-end">
                    <a class="btn btn-outline-dark" href="{{ route('users.index') }}">Back</a>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
        <!-- /.card-body -->
    </div>
@endsection
