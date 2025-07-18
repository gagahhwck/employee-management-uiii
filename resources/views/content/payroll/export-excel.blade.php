<table style="border-collapse: collapse;">
  @if (request('periode_penggajian_id'))
  <thead>
    <tr>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">No</th>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">NRP</th>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Nama</th>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Jabatan</th>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Golongan</th>
      @if (isset($columns))
        @foreach ($columns as $column)
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ $column->keterangan }}</th>
        @endforeach
      @endif
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Total</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($response->data as $item)
    <tr>
      <td style="border: 1px solid black;">{{ no($response,$loop) }}</td>
      <td style="border: 1px solid black;">{{ ucwords(strtolower($item->nrp)) }}</td>
      <td style="border: 1px solid black;">{{ ucwords(strtolower($item->nama)) }}</td>
      <td style="border: 1px solid black;">{{ ucwords(strtolower($item->jabatan)) }}</td>
      <td style="border: 1px solid black;">{{ $item->golongan }}</td>
      @php
          $total = 0;
      @endphp
      @foreach ($columns as $g)
        @php
          $gaji = collect($item->gaji)->firstWhere('keterangan', $g->keterangan);
          if ($gaji) {
            if ($gaji->tipe_gaji_id == 1) {
              $total += $gaji->nominal;
            } else {
              $total -= $gaji->nominal;
            }
            echo '<td style="text-align: right; border: 1px solid black; '.($gaji->tipe_gaji_id == 2 ? 'background-color: yellow;' : '').'">'.number_format($gaji->nominal, 0, '', '').'</td>';
          } else {
            echo '<td style="border: 1px solid black;">0</td>';
          }
        @endphp
      @endforeach
      <td style="text-align: right; border: 1px solid black;">{{ number_format($total, 0, '','') }}</td>
    </tr>
    @endforeach
  </tbody>
  @endif
</table>
