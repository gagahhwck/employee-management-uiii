@extends('layouts/layoutMaster')

@section('title', 'Daily Performance - Create')

@section('vendor-style')
@endsection

@section('vendor-script')
@endsection

@section('content')
<form action="{{ route('performance-reports.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div class="">
                <h5>
                    Daily Performance - Create
                </h5>
            </div>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label for="date">Date</label>
                <input type="date" class="form-control " id="date" name="date">
                <div class="invalid-feedback"></div>
            </div>
            <div class="kegiatan my-3">

            </div>
            <div class="text-end">
              <button type="button" id="add-activity" class="btn btn-success btn-block">Add Activity</button>
            </div>
        </div>
        <div class="card-footer text-end">
            <a class="btn btn-outline-dark" href="{{ route('performance-reports.index') }}">Back</a>
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </form>
</div>
@endsection

@section('page-script')
<script>
    $(document).ready(function() {
        $("#add-activity").click(function () {
            $(".kegiatan").append(`
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-3 col-md-6">
                                <div class="mb-3">
                                    <label for="activity">Activity</label>
                                    <input type="text" name="activity[]" class="form-control" placeholder="Entry Activity">
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="mb-3">
                                    <label for="volume">Volume</label>
                                    <input type="text" name="volume[]" class="form-control" placeholder="Entry Volume">
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="mb-3">
                                    <label for="attachment">Attachment</label>
                                    <input type="file" name="attachment[]" accept=".pdf" class="form-control" placeholder="Entry Attachment">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="description">Description</label>
                                    <textarea name="description[]" class="form-control" placeholder="Entry Description"></textarea>
                                </div>
                            </div>
                            <div class="col-12 text-center">
                                <button type="button" class="btn btn-danger btn-block remove-activity">Hapus</button>
                            </div>
                        </div>
                    </div>
                </div>
            `);
        });

        $(document).on('click','.remove-activity',function(){
            $(this).closest('.card').remove();
        });

        ajax_submit('form', function (response) {
            if (response.success) {
                location.href = baseUrl + '/performance-reports'
            }
        });
    });
</script>
@endsection
