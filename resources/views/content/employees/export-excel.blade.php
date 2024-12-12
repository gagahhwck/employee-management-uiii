<table style="border-collapse: collapse;">
  <thead>
    <tr>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">NRP</th>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Name</th>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Place and Date of Birth</th>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Employee Classification</th>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Position</th>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Structural Position</th>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Delegation Position</th>
      <th style="font-weight: bold; text-align: center; background-color: lightgray; border: 1px solid black;">Periode Employment</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($employees as $employee)
    <tr>
      <td style="border: 1px solid black;">{{ $employee['nrp'] }}</td>
      <td style="border: 1px solid black;">{{ $employee['fullname'] }}</td>
      <td style="border: 1px solid black;">{{ $employee['place_and_birth_date'] }}</td>
      <td style="border: 1px solid black;">{{ $employee['employee_classification'] }}</td>
      <td style="border: 1px solid black;">{{ $employee['position'] }}</td>
      <td style="border: 1px solid black;">{{ $employee['structural_position'] }}</td>
      <td style="border: 1px solid black;">{{ $employee['delegation_position'] }}</td>
      <td style="border: 1px solid black;">{{ $employee['periode_employment'] }}</td>
    </tr>
    @endforeach
  </tbody>
</table>
