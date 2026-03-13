<?php

use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use GuzzleHttp\Exception\GuzzleException;
use setasign\Fpdi\PdfParser\StreamReader;
use Symfony\Component\HttpKernel\Exception\HttpException;

if (!function_exists('appClasses')) {
  function appClasses()
  {

    $data = config('custom.custom');


    // default data array
    $DefaultData = [
      'myLayout' => 'vertical',
      'myTheme' => 'theme-default',
      'myStyle' => 'light',
      'myRTLSupport' => true,
      'myRTLMode' => true,
      'hasCustomizer' => true,
      'showDropdownOnHover' => true,
      'displayCustomizer' => true,
      'menuFixed' => true,
      'menuCollapsed' => false,
      'navbarFixed' => true,
      'footerFixed' => false,
      'customizerControls' => [
        'rtl',
        'style',
        'layoutType',
        'showDropdownOnHover',
        'layoutNavbarFixed',
        'layoutFooterFixed',
        'themes',
      ],
      //   'defaultLanguage'=>'en',
    ];

    // if any key missing of array from custom.php file it will be merge and set a default value from dataDefault array and store in data variable
    $data = array_merge($DefaultData, $data);

    // All options available in the template
    $allOptions = [
      'myLayout' => ['vertical', 'horizontal', 'blank'],
      'menuCollapsed' => [true, false],
      'hasCustomizer' => [true, false],
      'showDropdownOnHover' => [true, false],
      'displayCustomizer' => [true, false],
      'myStyle' => ['light', 'dark'],
      'myTheme' => ['theme-default', 'theme-bordered', 'theme-semi-dark'],
      'myRTLSupport' => [true, false],
      'myRTLMode' => [true, false],
      'menuFixed' => [true, false],
      'navbarFixed' => [true, false],
      'footerFixed' => [true, false],
      'customizerControls' => [],
      // 'defaultLanguage'=>array('en'=>'en','fr'=>'fr','de'=>'de','pt'=>'pt'),
    ];

    //if myLayout value empty or not match with default options in custom.php config file then set a default value
    foreach ($allOptions as $key => $value) {
      if (array_key_exists($key, $DefaultData)) {
        if (gettype($DefaultData[$key]) === gettype($data[$key])) {
          // data key should be string
          if (is_string($data[$key])) {
            // data key should not be empty
            if (isset($data[$key]) && $data[$key] !== null) {
              // data key should not be exist inside allOptions array's sub array
              if (!array_key_exists($data[$key], $value)) {
                // ensure that passed value should be match with any of allOptions array value
                $result = array_search($data[$key], $value, 'strict');
                if (empty($result) && $result !== 0) {
                  $data[$key] = $DefaultData[$key];
                }
              }
            } else {
              // if data key not set or
              $data[$key] = $DefaultData[$key];
            }
          }
        } else {
          $data[$key] = $DefaultData[$key];
        }
      }
    }
    //layout classes
    $layoutClasses = [
      'layout' => $data['myLayout'],
      'theme' => $data['myTheme'],
      'style' => $data['myStyle'],
      'rtlSupport' => $data['myRTLSupport'],
      'rtlMode' => $data['myRTLMode'],
      'textDirection' => $data['myRTLMode'],
      'menuCollapsed' => $data['menuCollapsed'],
      'hasCustomizer' => $data['hasCustomizer'],
      'showDropdownOnHover' => $data['showDropdownOnHover'],
      'displayCustomizer' => $data['displayCustomizer'],
      'menuFixed' => $data['menuFixed'],
      'navbarFixed' => $data['navbarFixed'],
      'footerFixed' => $data['footerFixed'],
      'customizerControls' => $data['customizerControls'],
    ];

    // sidebar Collapsed
    if ($layoutClasses['menuCollapsed'] == true) {
      $layoutClasses['menuCollapsed'] = 'layout-menu-collapsed';
    }

    // Menu Fixed
    if ($layoutClasses['menuFixed'] == true) {
      $layoutClasses['menuFixed'] = 'layout-menu-fixed';
    }

    // Navbar Fixed
    if ($layoutClasses['navbarFixed'] == true) {
      $layoutClasses['navbarFixed'] = 'layout-navbar-fixed';
    }

    // Footer Fixed
    if ($layoutClasses['footerFixed'] == true) {
      $layoutClasses['footerFixed'] = 'layout-footer-fixed';
    }

    // RTL Supported template
    if ($layoutClasses['rtlSupport'] == true) {
      $layoutClasses['rtlSupport'] = '/rtl';
    }

    // RTL Layout/Mode
    if ($layoutClasses['rtlMode'] == true) {
      $layoutClasses['rtlMode'] = 'rtl';
      $layoutClasses['textDirection'] = 'rtl';
    } else {
      $layoutClasses['rtlMode'] = 'ltr';
      $layoutClasses['textDirection'] = 'ltr';
    }

    // Show DropdownOnHover for Horizontal Menu
    if ($layoutClasses['showDropdownOnHover'] == true) {
      $layoutClasses['showDropdownOnHover'] = 'true';
    } else {
      $layoutClasses['showDropdownOnHover'] = 'false';
    }

    // To hide/show display customizer UI, not js
    if ($layoutClasses['displayCustomizer'] == true) {
      $layoutClasses['displayCustomizer'] = 'true';
    } else {
      $layoutClasses['displayCustomizer'] = 'false';
    }

    return $layoutClasses;
  }
}

if (!function_exists('updatePageConfig')) {
  function updatePageConfig($pageConfigs)
  {
    $demo = 'custom';
    if (isset($pageConfigs)) {
      if (count($pageConfigs) > 0) {
        foreach ($pageConfigs as $config => $val) {
          Config::set('custom.' . $demo . '.' . $config, $val);
        }
      }
    }
  }
}

// function month name
if (!function_exists('monthSelect')) {
  function monthSelect($month = null)
  {
      $bulan = [
          null => 'Select Month',
          '1' => 'Januari',
          '2' => 'Februari',
          '3' => 'Maret',
          '4' => 'April',
          '5' => 'Mei',
          '6' => 'Juni',
          '7' => 'Juli',
          '8' => 'Agustus',
          '9' => 'September',
          '10' => 'Oktober',
          '11' => 'November',
          '12' => 'Desember'
      ];

      if ($month === 'list') {
          return $bulan;
      }

      return $bulan[$month] ?? null;
  }
}

// function year from 2020 to current year
if (!function_exists('yearSelect')) {
  function yearSelect($year = null)
  {
      $currentYear = date('Y');
      $years = [null => 'Select Year'];
      for ($i = 2020; $i <= $currentYear; $i++) {
          $years[$i] = $i;
      }

      if ($year === 'list') {
          return $years;
      }

      return $years[$year] ?? null;
  }
}

if (!function_exists('tgl')) {
  function tgl($tanggal)
  {
    $bulan = array(
      1 =>   'Januari',
      'Februari',
      'Maret',
      'April',
      'Mei',
      'Juni',
      'Juli',
      'Agustus',
      'September',
      'Oktober',
      'November',
      'Desember'
    );
    $pecahkan = explode('-', $tanggal);

    // variabel pecahkan 0 = tanggal
    // variabel pecahkan 1 = bulan
    // variabel pecahkan 2 = tahun

    return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
  }
}
if (!function_exists('setting')) {
  function setting()
  {
    return json_decode(http_request('post', config('api.gw') . '/setting'))->data;
  }
}
if (!function_exists('is_holiday')) {
  function is_holiday($date = null)
  {
      if (date('l', strtotime($date)) == 'Saturday' || date('l', strtotime($date)) == 'Sunday') {
          return true;
      }
      $response = json_decode(http_request('get', config('api.sipres') . "/holidays/$date"));
      if ($response->success) {
          return true;
      }
      return false;
  }
}
if (!function_exists('day_work')) {
  function day_work($date_start, $date_end)
  {
      $date_start = Carbon::parse($date_start);
      $date_end = Carbon::parse($date_end);
      $day_work = 0;
      while ($date_start <= $date_end) {
          if (!is_holiday($date_start->toDateString())) {
              $day_work++;
          }
          $date_start->addDay();
      }
      return $day_work;
  }
}
if (!function_exists('sso')) {
  function sso($url)
  {
    return $url . '?token=' . Str::random(352) . '&ict=' . session('token');
  }
}
if (!function_exists('api_url')) {
  function api_url($app, $value)
  {
    return config('api.' . $app) . (substr($value, 0, 1) == '/' ? $value : '/' . $value);
  }
}
if (!function_exists('minio_url')) {
  function minio_url($value)
  {
    if (empty($value)) {
      return '';
    }

    if (preg_match('/^https?:\/\//i', $value)) {
      return $value;
    }

    $normalized = ltrim($value, '/');
    $encodedString = implode('/', array_map(fn($segment) => rawurlencode(rawurldecode($segment)), explode('/', $normalized)));
    return rtrim(config('filesystems.disks.s3.endpoint'), '/') . '/' . trim(config('filesystems.disks.s3.bucket'), '/') . '/' . $encodedString;
  }
}
if (!function_exists('http_request')) {
  function http_request($method, $url, $data = [], $file = [])
  {
    $response = Http::withOptions(['verify' => false])->withToken(session('token'))->withHeaders([
      'key'       => config('setting.api_key'),
      'user-agent'=> request()->userAgent(),
      'ip'        => request()->ip(),
      'log-name'  => config('app.name')
    ])->timeout(30000);
    $file_names = [];
    foreach ($file as $key => $item) {
      if (is_array($item)) {
        foreach ($item as $key2 => $item2) {
          if ($item2 != null) {
            $data[$key][$key2] = Http::withOptions(['verify' => false])->withToken(session('token'))->withHeaders(['key' => config('setting.api_key')])
              ->attach('attachment', file_get_contents($item2->getRealPath()), $item2->getClientOriginalName())
              ->attach('path', config('app.name') . '/' . $key )
              ->post(config('api.gw') . '/file')->json()['data'];
              $file_names[] = $data[$key][$key2];
          }
        }
      } else {
        if ($item != null) {
          $data[$key] = Http::withOptions(['verify' => false])->withToken(session('token'))->withHeaders(['key' => config('setting.api_key')])
              ->attach('attachment', file_get_contents($item->getRealPath()), $item->getClientOriginalName())
              ->attach('path', config('app.name') . '/' . $key )
              ->post(config('api.gw') . '/file')->json()['data'];
          $file_names[] = $data[$key];
        }
      }
    }
    $response = $response->$method($url, $data);
    if ($response->failed()) {
        foreach ($file_names as $key => $item) {
          Http::withOptions(['verify' => false])->withToken(session('token'))->withHeaders(['key' => config('setting.api_key')])
              ->delete(config('api.gw') . '/file', ['path' => $item])->json()['data'];
        }
    }
    if ($response->status() == 401) {
      session()->flush();
      return redirect('login');
    }
    if ($response->status() == 403) {
      throw new HttpException(403, isset($response->json()['message']) ? $response->json()['message'] : '');
    }
    if ($response->status() == 404) {
      throw new HttpException(404, isset($response->json()['message']) ? $response->json()['message'] : '');
    }
    return $response;
  }
}

if (!function_exists('http_post')) {
  function http_post($url, $request)
  {
    $http = new \GuzzleHttp\Client(['verify'=>false]);
    $headers =[
      'key'           => config('setting.api_key'),
      'Authorization' => 'Bearer '. session('token'),
      'user-agent'    => request()->userAgent(),
      'user'          => session('user') ? session('user')->email : '',
      'ip'            => request()->ip(),
      'log-name'      => config('app.name')
    ];
    $multipart = [];
    try {
        $i = 0;
        foreach ($request->all() as $key => $item) {
            if (is_array($item)) {
                foreach($item as $multiKey => $multiValue){
                    if (is_array($multiValue)) {
                        foreach ($multiValue as $tripleKey => $tripleValue) {
                            $multipart[$i]['name']      = $key . '['. $multiKey .']['. $tripleKey .']';
                            $multipart[$i]['contents']  = (is_array($tripleValue) ? reset($tripleValue) : $tripleValue);
                            $i++;
                        }
                    } else {
                        $multipart[$i]['name']  = $key . '['. $multiKey .']';
                        if ($request->hasFile($key)){
                            $multipart[$i]['contents'] = fopen($request->file($key[$multiKey])->getPathname(), 'r');
                            $multipart[$i]['filename'] = $request->file($key[$multiKey])->getClientOriginalName();
                        } else {
                            $multipart[$i]['contents'] = $multiValue;
                        }
                        $i++;
                    }
                }
            } else {
                $multipart[$i]['name'] = $key;
                if ($request->hasFile($key)){
                    $multipart[$i]['contents'] = fopen($request->file($key)->getPathname(), 'r');
                    $multipart[$i]['filename'] = $request->file($key)->getClientOriginalName();
                } else {
                    $multipart[$i]['contents'] = $item;
                }
                $i++;
            }
        }
        // foreach ($data as $key => $item) {
        //     if (is_array($item)) {
        //         foreach($item as $multiKey => $multiValue){
        //             if (is_array($multiValue)) {
        //                 foreach ($multiValue as $tripleKey => $tripleValue) {
        //                     $multipart[$i]['name']      = $key . '['. $multiKey .']['. $tripleKey .']';
        //                     $multipart[$i]['contents']  = (is_array($tripleValue) ? reset($tripleValue) : $tripleValue);
        //                     $i++;
        //                 }
        //             } else {
        //                 $multipart[$i]['name']  = $key . '['. $multiKey .']';
        //                 if (is_file($key)){
        //                     $multipart[$i]['contents'] = fopen($key[$multiKey]->getPathname(), 'r');
        //                     $multipart[$i]['filename'] = $key[$multiKey]->getClientOriginalName();
        //                 } else {
        //                     $multipart[$i]['contents'] = $multiValue;
        //                 }
        //                 $i++;
        //             }
        //         }
        //     } else {
        //         $multipart[$i]['name'] = $key;
        //         if (is_file($key)){
        //             $multipart[$i]['contents'] = fopen($key->getPathname(), 'r');
        //             $multipart[$i]['filename'] = $key->getClientOriginalName();
        //         } else {
        //             $multipart[$i]['contents'] = $item;
        //         }
        //         $i++;
        //     }
        // }
        $send = $http->request('POST', $url, ['multipart' => $multipart, 'headers'  => $headers]);
        return $send->getBody();
    } catch (GuzzleException $e) {
      if ($e->getCode() == 401) {
        session()->flush();
        return redirect('login');
      } else {
        throw new HttpException($e->getCode(), $e->getResponse()->getBody(true));
      }
    }
  }
}

if (!function_exists('no')) {
  function no($response, $loop)
  {
    if (isset($response->current_page) && $response->current_page != 'all') {
      return ($response->current_page - 1) * $response->per_page + $loop->iteration;
    }
    return $loop->iteration;
  }
}

if (!function_exists('generate_pdf')) {
  function generate_pdf($fpdi, $performance_report)
  {
    $qrcode = '<img src="data:image/png;base64,' . http_request('get', config('api.gw') . '/generate-qr-code', ['text' => route('performance-reports.pdf', $performance_report->id)])->json() . '" alt="QR Code" />';
    $pdf = Pdf::loadView('content.performance-reports.pdf', ['data' => $performance_report, 'qrcode' => $qrcode]);
    $fpdi->setSourceFile(StreamReader::createByString($pdf->output()));
    $tplIdx = $fpdi->importPage(1);
    $fpdi->addPage();
    $fpdi->useTemplate($tplIdx, 0, 0);
    foreach ($performance_report->activities as $key => $activity) {
      if ($activity->attachment && substr($activity->attachment, -3) == 'pdf') {
        try {
          preg_match('/storage\/(.*)/', $activity->attachment, $matches);
          if (isset($matches[1])) {
            $fpdi->setSourceFile(storage_path('app/public/' . $matches[1]));
            $count = $fpdi->setSourceFile(storage_path('app/public/' . $matches[1]));
            for ($i = 1; $i <= $count; $i++) {
              $tplIdx = $fpdi->importPage($i);
              $size = $fpdi->getTemplateSize($tplIdx);
              if ($size[0] > $size[1]) {
                $fpdi->AddPage('L', array($size[0], $size[1]));
              } else {
                $fpdi->AddPage('P', array($size[0], $size[1]));
              }
              $fpdi->useTemplate($tplIdx);
              $fpdi->SetFont('Helvetica', 'B', 10);
              $fpdi->SetTextColor(0, 0, 0);
              $fpdi->Text(10, 10, 'Lampiran Kegiatan ' . ($key + 1));
              $fpdi->_out('Q');
            }
          }
        } catch (\Throwable $th) {
        }
      }
    }
  }
}
if (!function_exists('hasRole')) {
  function hasRole($role)
  {
    $explode = explode('|', $role);
    if (count($explode) > 1) {
      foreach ($explode as $item) {
        if (in_array($item, session('user')->role_names)) {
          return true;
        }
      }
      return false;
    } else {
      return in_array($role, session('user')->role_names);
    }
  }
}
if (!function_exists('hasPermission')) {
  function hasPermission($permission)
  {
    $explode = explode('|', $permission);
    if (count($explode) > 1) {
      foreach ($explode as $item) {
        if (in_array($item, session('user')->permission_names)) {
          return true;
        }
      }
      return false;
    } else {
      return in_array($permission, session('user')->permission_names);
    }
  }
}
if (!function_exists('hasPosition')) {
  function hasPosition($position)
  {
    $explode = explode('|', $position);
    if (count($explode) > 1) {
      foreach ($explode as $item) {
        if (session('user')->mapping_employee_user && session('user')->mapping_employee_user->employee && session('user')->mapping_employee_user->employee->position_history && session('user')->mapping_employee_user->employee->position_history->position->detail_name == $item) {
          return true;
        }
      }
      return false;
    } else {
      return session('user')->mapping_employee_user && session('user')->mapping_employee_user->employee && session('user')->mapping_employee_user->employee->position_history && session('user')->mapping_employee_user->employee->position_history->position->detail_name == $position;
    }
  }
}
if (!function_exists('lang')) {
  function lang($lang)
  {
    $trans = file_get_contents(lang_path((session('locale') ?? 'en') . '.json'));
    $trans = json_decode($trans, true);
    return $trans[$lang] ?? $lang;
  }
}
if (!function_exists('bulan')) {
  function bulan($bulan)
  {
    $data = array(
      '01'    =>  'Januari',
      '02'    =>  'Februari',
      '03'    =>  'Maret',
      '04'    =>  'April',
      '05'    =>  'Mei',
      '06'    =>  'Juni',
      '07'    =>  'Juli',
      '08'    =>  'Agustus',
      '09'    =>  'September',
      '10'    =>  'Oktober',
      '11'    =>  'November',
      '12'    =>  'Desember'
    );
    return $data[$bulan];
  }
}
if (!function_exists('hari')) {
  function hari($hari)
  {
    $data = array(
      '1'    =>  'Senin',
      '2'    =>  'Selasa',
      '3'    =>  'Rabu',
      '4'    =>  'Kamis',
      '5'    =>  'Jum\'at',
      '6'    =>  'Sabtu',
      '7'    =>  'Minggu',
    );
    return $data[$hari];
  }
}
