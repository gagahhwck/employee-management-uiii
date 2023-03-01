@extends('layouts/layoutMaster')

@section('title', 'Role Management - Create')

@section('vendor-style')
@endsection

@section('vendor-script')
@endsection

@section('page-script')
<script>
  $(document).ready(function() {
      ajax_submit('#form-roles', function(response) {
          if (response.success) {
              window.location.href = baseUrl + '/roles';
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
                    Create Role
                </h5>
            </div>
        </div>
        <div class="card-body">
          <form id="form-roles" action="{{ route('roles.store') }}" method="post">
              @csrf
              <div class="card-body">
                  <div class="mb-3">
                      <label for="name">Name role</label>
                      <input type="text" class="form-control" id="name" name="name" placeholder="Enter rolename">
                          <span class="invalid-feedback"></span>
                  </div>
                  <div class="mb-3">
                      <label for="name">Permission</label>
                      <div class="form-check">
                          <div class="row">
                              @foreach ($permission as $value)
                                  <div class="col-lg-3 col-md-4 col-sm-6">
                                      <label>{{ Form::checkbox('permission[]', $value->id, false, ['class' => 'name']) }}
                                          {{ $value->name }}
                                      </label>
                                  </div>
                              @endforeach
                          </div>
                      </div>
                      <span class="invalid-feedback"></span>
                  </div>
                  <div class="text-end mt-4">
                    <a class="btn btn-outline-dark" href="{{ route('roles.index') }}">Back</a>
                      <button type="submit" class="btn btn-primary">Create</button>
                  </div>
              </div>
          </form>
        </div>
    </div>
@endsection

@section('scripts')
@endsection
