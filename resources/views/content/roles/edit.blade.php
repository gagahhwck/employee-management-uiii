@extends('layouts/layoutMaster')

@section('title', 'Role Management - Edit')

@section('vendor-style')
@endsection

@section('vendor-script')
@endsection

@section('page-script')
    <script>
        $(document).ready(function() {
            ajax_submit('#form-roles', function(response) {});
        });
    </script>
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div class="">
                <h5>
                    Edit Role
                </h5>
            </div>
        </div>
        <div class="card-body">
            <form id="form-roles" action="{{ route('roles.update', $role->id) }}" method="post">
                @method('put')
                @csrf
                <div class="card-body">
                    <div class="mb-3">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" id="name" name="name"
                            value="{{ old('name', $role->name) }}">
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                        <label for="email">Permission</label>
                        <br>
                        <div class="row">
                            @foreach ($permission as $value)
                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <label>{{ Form::checkbox('permission[]', $value->name, in_array($value->name, Arr::pluck($role->permissions, 'name')) ? true : false, ['class' => 'name']) }}
                                        {{ $value->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        <span class="invalid-feedback"></span>
                    </div>
                </div>
                <div class="text-end mt-5">
                  <a class="btn btn-outline-dark" href="{{ route('roles.index') }}">Back</a>
                  <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
@endsection
