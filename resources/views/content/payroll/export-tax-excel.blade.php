<table style="border-collapse: collapse;">
  @if (request('periode_penggajian_id'))
  <thead>
    <tr>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">No</th>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">ID</th>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Nama</th>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Email</th>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Jabatan</th>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Golongan</th>
      @if (isset($response->data[0]->gaji))
        @foreach ($response->data[0]->gaji as $gaji)
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ $gaji->keterangan }}</th>
        @endforeach
      @endif
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Total Gross</th>
      <td style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">BPJS Kesehatan</td>
      <td style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">PPh 21 Tunjangan Pajak</td>
      <td style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">PPh 21 Tunjangan PLT</td>
      <td style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">PPh 21 Honorarium</td>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Gaji Pokok Net</th>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Tunjangan Net</th>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Potongan Net</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($response->data as $item)
    <tr>
      <td style="border: 1px solid black;">{{ no($response,$loop) }}</td>
      <td style="border: 1px solid black;">{{ $item->id }}</td>
      <td style="border: 1px solid black;">{{ ucwords(strtolower($item->nama)) }}</td>
      <td style="border: 1px solid black;">{{ $item->user_id }}</td>
      <td style="border: 1px solid black;">{{ ucwords(strtolower($item->jabatan)) }}</td>
      <td style="border: 1px solid black;">{{ $item->golongan }}</td>
      @php
          $total = 0;
      @endphp
      @foreach ($item->gaji as $item)
          <td style="border: 1px solid black;">{{ number_format($item->nominal, 0, ',', '.') }}</td>
          @php
              $total += $item->nominal;
          @endphp
      @endforeach
      <td style="border: 1px solid black;">{{ number_format($total, 0, ',','.') }}</td>
      <td style="border: 1px solid black;"></td>
      <td style="border: 1px solid black;"></td>
      <td style="border: 1px solid black;"></td>
      <td style="border: 1px solid black;"></td>
      <td style="border: 1px solid black;"></td>
      <td style="border: 1px solid black;"></td>
      <td style="border: 1px solid black;"></td>
    </tr>
    @endforeach
  </tbody>
  @endif
</table>
