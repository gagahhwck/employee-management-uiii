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
    <div class="container-p-y background-image">
        <div class="misc-wrapper">
            <div class="card" style="background-color: rgba(0, 119, 139, 0.8)">
                <div class="card-body">
                    <div class="mb-4">
                        @if ($performance_report->sign->conclusion == 'VALID' && $performance_report->status == 2)
                            <i class="fas fa-circle-check text-success fa-3x"></i>
                        @endif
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
                    <a href="{{ minio_url($performance_report->file_pdf) }}" data-fancybox class="btn btn-primary mt-3">View Document</a>
                    @if ($performance_report->sign)
                        <a href="#modal-signature-informations" data-bs-toggle="modal" class="btn btn-success mt-3">Signature Informations</a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if ($performance_report->sign)
        <div class="modal fade" id="modal-signature-informations" tabindex="-1" aria-labelledby="modal-signature-informationsLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal-signature-informationsLabel">Signature Informations</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th class="text-center">Signer Name</th>
                                        <th class="text-center">Signature Date</th>
                                        <th class="text-center">Server Timestamp</th>
                                        <th class="text-center">Reason</th>
                                        <th class="text-center">Subject</th>
                                        <th class="text-center">Publisher</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($performance_report->sign->signatureInformations as $item)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td class="text-center">{{ $item->signerName }}</td>
                                            <td class="text-center">{{ tgl(date('Y-m-d',strtotime($item->signatureDate))) }} <br> {{ date('H:i:s',strtotime($item->signatureDate)) }}</td>
                                            <td class="text-center">{{ tgl(date('Y-m-d',strtotime($item->timestampInfomation->timestampDate))) }} <br> {{ date('H:i:s',strtotime($item->timestampInfomation->timestampDate)) }}</td>
                                            <td class="text-center">{{ $item->reason ?? '' }}</td>
                                            <td class="text-center">{{ $item->certificateDetails[0]->issuerName }}</td>
                                            <td class="text-center">{{ $item->certificateDetails[1]->issuerName }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
