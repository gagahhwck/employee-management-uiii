<table>
  <thead>
      <tr>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">No</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('NRP') }}</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('Name') }}</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('Position') }}</th>
          @foreach ($response->present_statuses as $present_status)
            <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('Total') }} {{ lang($present_status->name) }}</th>
          @endforeach
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('Total Overall') }}</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('Total') }}</th>
      </tr>
  </thead>
  <tbody>
      @foreach ($response->data as $user)
          <tr>
              <td style="border: 1px solid black;">{{ $loop->iteration }}</td>
              <td style="border: 1px solid black;">{{ $user->nrp }}</td>
              <td style="border: 1px solid black;">{{ $user->name }}</td>
              <td style="border: 1px solid black;">{{ ucwords(strtolower($user->position)) }}</td>
              @php
                $total_overall = 0;
                $total = 0;
              @endphp
              @foreach ($user->presents as $present)
                <td style="border: 1px solid black;">
                  {{ $present->count }}
                  @php
                    if (!in_array($present->status, ['L', 'LM'])) {
                      $total_overall += $present->count;
                    }
                    $total += $present->count;
                  @endphp
                </td>
              @endforeach
              <td style="border: 1px solid black;">{{ $total_overall }}</td>
              <td style="border: 1px solid black;">{{ $total }}</td>
          </tr>
      @endforeach
  </tbody>
</table>
