<table>
  <thead>
      <tr>
          <th>No</th>
          <th>NRP</th>
          <th>Name</th>
          <th>Position</th>
          @foreach ($response->dates as $date)
              <th>{{ date('d-m-y', strtotime($date->date)) }}</th>
          @endforeach
          <th>Total Working Hours</th>
          <th>Total Present</th>
          <th>Meal Allowances per Day</th>
          <th>Received Meal Allowances per Day</th>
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
              <td>{{ $loop->iteration }}</td>
              <td><a href="{{ route('presents.user', $user->id) }}">{{ $user->username }}</a></td>
              <td>{{ $user->name }}</td>
              <td>{{ ucwords(strtolower($user->position)) }}</td>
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
              <td>{{ floor($total_working_hours / 3600) }}</td>
              <td>{{ $total_presents }}</td>
              <td>{{ number_format($food_money, 0, ',', '.') }}</td>
              <td>{{ number_format($received_food_money, 0, ',', '.') }}</td>
          </tr>
      @endforeach
  </tbody>
</table>
