<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laporan Kinerja Harian - {{ $data->created_by->name }} - {{ tgl($data->date) }}</title>
    <style>
        .page-break {
            page-break-after: always;
        }

        @font-face {
            font-family: "Halyard Text";
            src: url({{ storage_path("fonts/halyard/HalyardText-Reg 2.otf") }}) format("truetype");
        }


        @font-face {
          font-family: "Halyard Text";
          src: url({{ storage_path("fonts/halyard/HalyardText-Bd 2.otf") }}) format("truetype");
          font-weight: bold;
        }

        @font-face {
          font-family: "Halyard Text";
          src: url({{ storage_path("fonts/halyard/HalyardText-It 2.otf") }}) format("truetype");
          font-style: italic, oblique;
        }

        @font-face {
          font-family: "Halyard Text";
          src: url({{ storage_path("fonts/halyard/HalyardText-Bd-It 2.otf") }}) format("truetype");
          font-weight: bold;
          font-style: italic, oblique;
        }

        html {
            -webkit-text-size-adjust: 100%;
            -webkit-tap-highlight-color: rgba(0, 0, 0, 0);
        }

        body {
            margin-top: 2.5cm;
            margin-left: 1cm;
            margin-right: 1cm;
            font-family: "Halyard Text";
            line-height: 1;
            font-size: 11pt;
        }

        /** Define the header rules **/
        header {
            position: fixed;
            top: 0cm;
            left: 0cm;
            right: 0cm;
            height: 2cm;
        }

        .font-weight-bold {
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-left {
            text-align: left;
        }

        .table {
            width: 100%;
            font-size: 13px;
        }

        .table th {
            padding: 5px;
        }

        .table td {
            padding: 5px;
            vertical-align: text-top;
        }

        .table-bordered {
            border: 1px solid #000;
            border-collapse: collapse;
        }

        .table-bordered td, .table-bordered th {
            border: 1px solid #000;
        }

        .mt-3 {
            margin-top: 1rem;
        }

        .mt-5 {
            margin-top: 3rem;
        }

        .w-100 {
            width: 100%;
        }

        /** Define the footer rules **/
        footer {
            position: fixed;
            bottom: 0cm;
            left: 0cm;
            right: 0cm;
            margin-left: 1cm;
            margin-right: 1cm;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <header>
        <img src="{{ public_path('assets/img/header.png') }}" alt="Header">
    </header>
    <div class="text-center mt-3">
        <h4>LAPORAN KINERJA HARIAN<br>PEGAWAI UNIVERSITAS ISLAM INTERNASIONAL INDONESIA</h4>
    </div>
    <div class="mt-3">
        <table>
            <tr>
                <td style="width: 100px">Nama</td>
                <td style="width: 5px">:</td>
                <td>{{ $data->created_by->name }}</td>
            </tr>
            <tr>
                <td style="width: 100px">Jabatan</td>
                <td style="width: 5px">:</td>
                <td>{{ $data->created_by->mapping_employee_user->employee->position_history->position ? $data->created_by->mapping_employee_user->employee->position_history->position->detail_name : '' }}</td>
            </tr>
            <tr>
                <td style="width: 100px">Hari, Tanggal</td>
                <td style="width: 5px">:</td>
                <td>{{ hari(date('N', strtotime($data->date))) }}, {{ tgl($data->date) }}</td>
            </tr>
        </table>
    </div>
    <div class="mt-3">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kegiatan</th>
                    <th>Volume</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data->activities as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->activity }}</td>
                        <td>{{ $item->volume }}</td>
                        <td>{{ $item->description }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-5">
        <table class="w-100">
            <tr>
                <td width="50%"></td>
                @if ($data->status == 1)
                    <td width="50%" class="text-center"><br>Pemimpin Penilai<br>
                        {{ $data->created_by->mapping_employee_user->employee->position_history->position->position_parent ? (isset($data->created_by->mapping_employee_user->employee->position_history->position->position_parent->employees[0]) ? $data->created_by->mapping_employee_user->employee->position_history->position->position_parent->employees[0]->fullname : ($data->created_by->mapping_employee_user->employee->position_history->position->position_parent->position_delgation_history ? $data->created_by->mapping_employee_user->employee->position_history->position->position_parent->position_delegation_history->employee->fullname : '')) : '' }}<br>
                        <p>{!! $qrcode !!}</p>
                        <b><u>{{ $data->created_by->mapping_employee_user->employee->position_history->position->position_parent ? (isset($data->created_by->mapping_employee_user->employee->position_history->position->position_parent->employees[0]) ? $data->created_by->mapping_employee_user->employee->position_history->position->position_parent->employees[0]->fullname : ($data->created_by->mapping_employee_user->employee->position_history->position->position_parent->position_delgation_history ? $data->created_by->mapping_employee_user->employee->position_history->position->position_parent->position_delegation_history->position_type->abbreviation . '. ' : '')) : '' }}{{ $data->created_by->mapping_employee_user->employee->position_history->position->position_parent ? $data->created_by->mapping_employee_user->employee->position_history->position->position_parent->detail_name : '' }}</u></b>
                    </td>
                @endif
            </tr>
        </table>
    </div>
    @if ($data->status == 1)
        <footer>
            <img src="{{ public_path('/logo/bsre-logo-full.png') }}" style="width: 100px; float: left; padding-right: 10px;" alt="">
            <p style="margin-top: 0; margin-bottom: 0; margin-left: 10px;">
                Dokumen ini telah terverifikasi oleh Balai Sertifikasi Elektronik (BSrE) Badan Sandi dan Siber Negara (BSSN) Republik Indonesia
            </p>
        </footer>
    @endif
</body>
</html>
