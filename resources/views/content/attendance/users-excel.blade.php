<table>
    <thead>
        <tr>
            <th>#</th>
            <th>NRP</th>
            <th>Nama</th>
            <th>Nama Bank</th>
            <th>Rekening</th>
            <th>Nama Rekening</th>
            <th>Keterangan</th>
            <th>Jam Masuk</th>
            <th>Jam Keluar</th>
            <th>Total Jam</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($response->data as $present)
            <tr>
                <th>{{ $loop->iteration }}</th>
                <td>{{ $present->user->username }}</td>
                <td>{{ $present->user->name }}</td>
                <td>{{ $present->user->bank }}</td>
                <td>{{ $present->user->bank_account_number }}</td>
                <td>{{ $present->user->bank_account_name }}</td>
                <td>{{ $present->present_status->name }}</td>
                @if ($present->check_in)
                    <td>{{ date('H:i:s', strtotime($present->check_in)) }}</td>
                @else
                    <td>-</td>
                @endif
                @if($present->check_out)
                    <td>{{ date('H:i:s', strtotime($present->check_out)) }}</td>
                    <td>
                        {{ $present->working_hours_frmtd }}
                    </td>
                @else
                    <td>-</td>
                    <td>-</td>
                @endif
            </tr>
        @endforeach
    </tbody>
</table>
