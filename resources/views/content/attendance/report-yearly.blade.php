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
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('Meal Allowances per Day') }}</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('Received Meal Allowances per Day') }}</th>
      </tr>
  </thead>
  <tbody>
      @php
          $food_money = setting()->food_money;
      @endphp
      @foreach ($response->data as $user)
          <tr>
              <td style="border: 1px solid black;">{{ $loop->iteration }}</td>
              <td style="border: 1px solid black;">{{ $user->nrp }}</td>
              <td style="border: 1px solid black;">{{ $user->name }}</td>
              <td style="border: 1px solid black;">{{ ucwords(strtolower($user->position)) }}</td>
              @php
                $total = 0;
                $received_food_money = 0;
              @endphp
              @foreach ($user->presents as $present)
                <td style="border: 1px solid black;">
                  {{ $present->count }}
                  @php
                    if (!in_array($present->status, ['L', 'LM'])) {
                      $total += $present->count;
                    }
                    if ($present->status == 1) {
                      $received_food_money += $present->count * $food_money;
                    }
                  @endphp
                </td>
              @endforeach
              <td style="border: 1px solid black;">{{ $total }}</td>
              <td style="border: 1px solid black;">{{ number_format($food_money, 0, ',', '.') }}</td>
              <td style="border: 1px solid black;">{{ number_format($received_food_money, 0, ',', '.') }}</td>
          </tr>
      @endforeach
  </tbody>
</table>
