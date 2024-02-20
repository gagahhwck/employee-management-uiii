@extends('layouts/blankLayout')

@section('title', "LKH")

@section('page-style')
    <!-- Page -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-misc.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
    <style>
        .background-image {
            background-image: url('{{ asset('image/error.jpg') }}');
            background-repeat: no-repeat;
            background-size: cover;
            height: 100vh;
        }
    </style>
@endsection

@section('content')
    <!-- Error -->
    <div class="container-p-y background-image">
        <div class="misc-wrapper">
            <div class="card" style="background-color: rgba(0, 119, 139, 0.8)">
                <div class="card-body">
                    <div class="mb-4">
                        <img src="{{ asset('logo/verified.png') }}" width="20px" style="position: absolute; top: 10px; right: 10px;" title="Verified" data-bs-toggle="tooltip">
                    </div>
                    <table class="table table-sm border-0">
                        <tr>
                            <td class="align-top text-white border-0 text-start" width="110px">Nama</td>
                            <td class="align-top text-white border-0 text-start" width="5px">:</td>
                            <td class="align-top text-white border-0 text-start">{{ $performance_report->create_by->name }}</td>
                        </tr>
                        <tr>
                            <td class="align-top text-white border-0 text-start" width="110px">Jabatan</td>
                            <td class="align-top text-white border-0 text-start" width="5px">:</td>
                            <td class="align-top text-white border-0 text-start">{{ $performance_report->create_by->mapping_employee_user->employee->position_history->position ? ucwords(strtolower($performance_report->create_by->mapping_employee_user->employee->position_history->position->detail_name)) : '' }}</td>
                        </tr>
                        <tr>
                            <td class="align-top text-white border-0 text-start" width="110px">Hari, Tanggal</td>
                            <td class="align-top text-white border-0 text-start" width="5px">:</td>
                            <td class="align-top text-white border-0 text-start">{{ hari(date('N', strtotime($performance_report->date))) }}, {{ tgl($performance_report->date) }}</td>
                        </tr>
                        <tr>
                            <td class="align-top text-white border-0 text-start" width="110px">Status</td>
                            <td class="align-top text-white border-0 text-start" width="5px">:</td>
                            <td class="align-top text-white border-0 text-start text-wrap">{!! $performance_report->status_display !!}</td>
                        </tr>
                    </table>
                    <a href="{{ minio_url($performance_report->file_pdf) }}" data-fancybox class="btn btn-primary w-100 mt-3">View Document</a>
                </div>
            </div>
        </div>
    </div>
    <!-- /Error -->
@endsection
