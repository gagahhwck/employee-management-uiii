@extends('layouts/layoutMaster')

@section('title', 'User Management - Create')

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
                placeholder: "Select Role",
                allowClear: true,
                width: '100%',
            });
            setTimeout(() => {
                $(".select2-container .select2-search--inline .select2-search__field").css('height',
                    '28px');
                $(".select2-container--default .select2-selection--multiple .select2-selection__choice")
                    .css('color', 'black')
            }, 500);
            ajax_submit('#form-user', function(response) {
                if (response.success) {
                    window.location.href = baseUrl + '/users';
                }
            });
        });
    </script>
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div class="">
                <h5>
                    Create User
                </h5>
            </div>
        </div>
        <div class="card-body">
            <form id="form-user" action="{{ route('users.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="text-center mb-5">
                    <img class="change-profile img-fluid img-circle"
                        src="https://bootdey.com/img/Content/avatar/avatar7.png" alt="User profile picture"
                        style="max-width: 250px" title="Change Avatar" data-toggle="tooltip">
                    <input accept="image/*" type="file" name="avatar" id="avatar" style="display: none">
                </div>
                <div class="row">
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" id="name" name="name"
                                placeholder="Enter fullname">
                            <span class="invalid-feedback"></span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" class="form-control" id="username" name="username"
                                placeholder="Enter username">
                            <span class="invalid-feedback"></span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control " id="email" name="email"
                                placeholder="Enter Email">
                            <span class="invalid-feedback"></span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                        <div class="form-group">
                            <label>Role</label>
                            {!! Form::select('roles[]', $roles, [], ['class' => 'form-control', 'id' => 'roles', 'multiple']) !!}
                            <span class="invalid-feedback"></span>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="name">Permission</label>
                            <div class="form-check">
                                <div class="row">
                                    @foreach ($permission as $value)
                                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                            <label>{{ Form::checkbox('permissions[]', $value->id, false, ['class' => 'name']) }}
                                                {{ $value->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <span class="invalid-feedback"></span>
                        </div>
                    </div>
                </div>
                <div class="mt-5 text-end">
                  <a class="btn btn-outline-dark" href="{{ route('users.index') }}">Back</a>
                  <button type="submit" class="btn btn-primary">Create</button>
                </div>
            </form>
        </div>
        <!-- /.card-body -->
    </div>
@endsection
