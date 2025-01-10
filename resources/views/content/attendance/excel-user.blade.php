<table>
    <tbody>
        <tr><td>NRP</td><td>: {{ $data->user->username }}</td></tr>
        <tr><td>Nama</td><td>: {{ $data->user->name }}</td></tr>
        <tr><td>Jabatan</td><td>: {{ $data->user->mapping_employee_user && isset($data->user->mapping_employee_user->employee->position_history) ? ($data->user->mapping_employee_user->employee->position_history->position->detail_name ?? '-') : '-' }}</td></tr>
    </tbody>
</table>
<table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Jam Masuk</th>
            <th>Jam Keluar</th>
            <th>Total Jam</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data->presents as $present)
            <tr>
                <td>{{ hari(date('N', strtotime($present->date))) }}, {{ tgl($present->date) }}</td>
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
