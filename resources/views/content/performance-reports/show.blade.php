@extends('layouts/layoutMaster')

@section('title', 'Daily Performance - Detail')

@section('vendor-style')
@endsection

@section('vendor-script')
  <script src="{{ asset('js/jquery.fancybox.js') }}"></script>
@endsection

@section('page-style')
    <link rel="stylesheet" href="{{ asset('css/jquery.fancybox.css') }}">
    <style>
        .image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: all 0.3s ease-in-out;
        }

        .image:hover {
            box-shadow: 0 0 20px 0 rgba(0, 0, 0, 0.1);
        }
    </style>
@endsection

@section('content')
    <div class="card card-primary">
        <div class="card-body">
            <div class="form-group">
                <label for="date">Date</label>
                <input readonly type="date" class="form-control" id="date" name="date"
                    value="{{ $performance_report->date }}">
                <div class="invalid-feedback"></div>
            </div>
            {!! $performance_report->display_status !!}
            <div class="form-group {{ $performance_report->revision ? '' : 'd-none' }}">
                <input type="hidden" id="revision" name="revision" value="{{ old('revision', $performance_report->revision) }}">
                <label for="revision_description">Revision</label>
                <textarea type="text" class="form-control" id="revision_description" name="revision_description" placeholder="Entry Revision">{{ old('revision_description', $performance_report->revision_description) }}</textarea>
            </div>
        </div>
        <div class="card-footer">
            <a class="btn btn-outline-dark" href="{{ route('performance-reports.index') }}">Back</a>
            <a class="btn btn-primary" target="_blank" href="{{ url('storage/performance-reports/Laporan Kinerja - ' . $performance_report->created_by->username . ' - ' . $performance_report->created_by->name . ' - ' . $performance_report->date . '.pdf') }}"><i class="fas fa-file-pdf"></i></a>
        </div>
    </div>
    <div class="card mb-2">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Activity</th>
                            <th>Output</th>
                            <th>Volume</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($performance_report->activities as $activity)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $activity->activity }}</td>
                                <td>
                                    @if ($activity->attachment)
                                        <div class="text center">
                                            <embed src="{{ $activity->attachment }}" type="application/pdf" width="100%"
                                                height="200px"></embed>
                                            <a href="{{ $activity->attachment }}" data-fancybox="attachment"
                                                class="btn btn-outline-primary btn-sm"><i class="fas fa-eye"></i>
                                                Attachment</a>
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $activity->volume }}</td>
                                <td>{{ $activity->description }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Data Not Found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
