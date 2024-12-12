<table>
  <thead>
      <tr>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">No</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">NRP</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Name</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Position</th>
          @foreach ($response->dates as $date)
              <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ date('d-m-y', strtotime($date->date)) }}</th>
          @endforeach
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Total Working Hours</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Total Present</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Meal Allowances per Day</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Received Meal Allowances per Day</th>
      </tr>
  </thead>
  <tbody>
      @php
          $food_money = setting()->food_money;
      @endphp
      @foreach ($response->data as $user)
          @php
              $total_working_hours = 0;
              $total_presents = 0;
              $received_food_money = 0;
          @endphp
          <tr>
              <td style="border: 1px solid black;">{{ $loop->iteration }}</td>
              <td style="border: 1px solid black;">{{ $user->nrp }}</td>
              <td style="border: 1px solid black;">{{ $user->name }}</td>
              <td style="border: 1px solid black;">{{ ucwords(strtolower($user->position)) }}</td>
              @foreach ($response->dates as $date)
                  <td>
                      @php
                          $present = array_filter($user->presents, function($present) use ($date) {
                              return $present->date == $date->date;
                          });
                          $present = array_values($present);

                          if (count($present) > 0) {
                              $present = $present[0];
                              $total_working_hours += $present->working_hours;
                              if ($present->present_status_id == 9 || $present->present_status_id == 11) {
                                  $total_presents += 1;
                                  $received_food_money += $food_money;
                              }
                          }

                          if (isset($present->present_status_id)) {
                              $present_status = array_filter($response->present_statuses, function($present_status) use ($present) {
                                  return $present_status->id == $present->present_status_id;
                              });
                              $present_status = array_values($present_status);
                              $present_status = $present_status[0];
                          } else {
                              $present_status = null;
                          }
                      @endphp
                      {{ $present_status ? $present_status->status : '-' }}
                  </td>
              @endforeach
              <td style="border: 1px solid black;">{{ floor($total_working_hours / 3600) }}</td>
              <td style="border: 1px solid black;">{{ $total_presents }}</td>
              <td style="border: 1px solid black;">{{ number_format($food_money, 0, ',', '.') }}</td>
              <td style="border: 1px solid black;">{{ number_format($received_food_money, 0, ',', '.') }}</td>
          </tr>
      @endforeach
  </tbody>
</table>
