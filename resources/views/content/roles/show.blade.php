@extends('layouts/layoutMaster')

@section('title', 'Role Management - Detail')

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
                    Detail Role
                </h5>
            </div>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label>Name</label>
                <input type="text" class="form-control" value="{{ $role->name }}" disabled>
            </div>
            <div class="mb-3">
                <label>Role : </label>
                <div class="row">
                  @foreach ($permissions as $value)
                      <div class="col-lg-3 col-md-4 col-sm-6">
                          <label>{{ Form::checkbox('permissions[]', $value->name, in_array($value->name, Arr::pluck($role->permissions, 'name')) ? true : false, ['class' => 'name', 'disabled']) }}
                              {{ $value->name }}
                          </label>
                      </div>
                  @endforeach
                </div>
            </div>
            <div class="text-end mt-4">
                <a class="btn btn-outline-dark" href="{{ route('roles.index') }}">Back</a>
            </div>
        </div>
    </div>
</div>
@endsection
