<table style="border-collapse: collapse;">
  @if (request('periode_penggajian_id'))
  <thead>
    <tr>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">No</th>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Nama</th>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Jabatan</th>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Golongan</th>
      @foreach ($komponen_gaji as $komponen)
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ $komponen->keterangan }}</th>
      @endforeach
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Total</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($response->data as $item)
    <tr>
      <td style="border: 1px solid black;">{{ no($response,$loop) }}</td>
      <td style="border: 1px solid black;">{{ $item->user->name }}</td>
      <td style="border: 1px solid black;">{{ $item->user->mapping_employee_user->employee->position_history->position->detail_name ? ucwords(strtolower($item->user->mapping_employee_user->employee->position_history->position->detail_name)) : '' }}</td>
      <td style="border: 1px solid black;">{{ $item->user->mapping_employee_user->employee->employment_rank_function_history ? ($item->user->mapping_employee_user->employee->employment_rank_function_history->employment_rank ? str_replace('Gol. ','',$item->user->mapping_employee_user->employee->employment_rank_function_history->employment_rank->group) : '') : '' }}</td>
      @php
          $total = 0;
      @endphp
      {{-- @foreach ($komponen_gaji as $komponen)
        @php
            $gaji = array_filter($item->gaji, function($g) use ($komponen){
                return $g->nama == $komponen->nama;
            });
            $total += isset($gaji[0]) ? $gaji[0]->nominal : 0;
        @endphp
        <td style="border: 1px solid black;">{{ isset($gaji[0]) ? round($total) : 0 }}</td>
      @endforeach --}}
      @foreach ($item->gaji as $item)
          <td style="border: 1px solid black;">{{ round($item->nominal) }}</td>
          @php
              $total += $item->nominal;
          @endphp
      @endforeach
      <td style="border: 1px solid black;">{{ round($total) }}</td>
    </tr>
    @endforeach
  </tbody>
  @endif
</table>
