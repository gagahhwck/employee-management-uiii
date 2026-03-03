<table>
  <thead>
      <tr>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">No</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('NRP') }}</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('Name') }}</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('Position') }}</th>
          @foreach ($response->dates as $date)
              <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ date('d-m-y', strtotime($date->date)) }}</th>
          @endforeach

          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('Total Work Hours') }}</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('Total Absent') }}</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('Total Business Trip') }}</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('Total Leave') }}</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('Total Full Board') }}</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('Total Full Day') }}</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('Total Meeting in Office') }}</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('Total Permission') }}</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('Total Sick Leave') }}</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('Total Overtime') }}</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('Total Holiday') }}</th>
          <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">{{ lang('Total Present') }}</th>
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
          @php
              $total_working_hours = 0;
              $total_absents = 0;
              $total_perjadin = 0;
              $total_cuti = 0;
              $total_fullboard = 0;
              $total_fullday = 0;
              $total_meeting_in_office = 0;
              $total_izin = 0;
              $total_sakit = 0;
              $total_lembur = 0;
              $total_kehadiran = 0;
              $total_presents = 0;
              $total_libur = 0;
              $total = 0;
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
                              if ($present->present_status_id == 1) {
                                  $total_absents += 1;
                              }
                              if ($present->present_status_id == 2) {
                                  $total_cuti += 1;
                              }
                              if ($present->present_status_id == 3) {
                                  $total_perjadin += 1;
                              }
                              if ($present->present_status_id == 4) {
                                  $total_fullboard += 1;
                              }
                              if ($present->present_status_id == 5) {
                                  $total_fullday += 1;
                              }
                              if ($present->present_status_id == 15) {
                                  $total_meeting_in_office += 1;
                              }
                              if ($present->present_status_id == 6) {
                                  $total_izin += 1;
                              }
                              if ($present->present_status_id == 7) {
                                  $total_lembur += 1;
                              }
                              if ($present->present_status_id == 8) {
                                  $total_libur += 1;
                              }
                              if ($present->present_status_id == 10) {
                                  $total_sakit += 1;
                              }
                              if (!in_array($present->present_status_id, [7,8])) {
                                $total += 1;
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
                              if (!$date->is_holiday) {
                                  $total += 1;
                                  $total_absents += 1;
                              }
                          }
                      @endphp
                      {{ $present_status ? $present_status->status : ($date->is_holiday ? 'L' : 'TK') }}
                  </td>
              @endforeach
              <td style="border: 1px solid black;">{{ floor($total_working_hours / 3600) }}</td>
              <td style="border: 1px solid black;">{{ $total_absents }}</td>
              <td style="border: 1px solid black;">{{ $total_perjadin }}</td>
              <td style="border: 1px solid black;">{{ $total_cuti }}</td>
              <td style="border: 1px solid black;">{{ $total_fullboard }}</td>
              <td style="border: 1px solid black;">{{ $total_fullday }}</td>
              <td style="border: 1px solid black;">{{ $total_meeting_in_office }}</td>
              <td style="border: 1px solid black;">{{ $total_izin }}</td>
              <td style="border: 1px solid black;">{{ $total_sakit }}</td>
              <td style="border: 1px solid black;">{{ $total_lembur }}</td>
              <td style="border: 1px solid black;">{{ $total_libur }}</td>
              <td style="border: 1px solid black;">{{ $total_presents }}</td>
              <td style="border: 1px solid black;">{{ $total }}</td>
              <td style="border: 1px solid black;">{{ number_format($food_money, 0, ',', '.') }}</td>
              <td style="border: 1px solid black;">{{ number_format($received_food_money, 0, ',', '.') }}</td>
          </tr>
      @endforeach
  </tbody>
</table>
