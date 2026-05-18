<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;

class SettingsController extends Controller
{
    public function users()
    {   
        return view('content.settings.users');
    }

    public function getUsers()
    {
        $draw = request()->input('draw', 1);
        $start = request()->input('start', 0);
        $length = request()->input('length', 10);
        $search = request()->q ?? '';
        $orderColumn = request()->input('order.0.column', 0);
        $orderDir = request()->input('order.0.dir', 'asc');
        
        $columns = ['nik', 'name', 'email', 'status', 'created_at', 'updated_at'];
        $orderBy = $columns[$orderColumn] ?? 'name';

        $queryParams = [
            'include' => 'mapping_employee_user.employee.employment_status_history',
            'employee' => 'true',
            'page' => intval($start / $length) + 1,
            'per_page' => $length,
        ];

        if ($search) {
            $queryParams['q'] = $search;
        }

        if (in_array($orderBy, $columns)) {
            $queryParams['sort_by'] = $orderBy;
            $queryParams['sort_dir'] = strtolower($orderDir);
        }

        try {
            Log::info('Fetching users from API', [
                'queryParams' => $queryParams,
                'search' => $search,
                'page' => intval($start / $length) + 1,
            ]);
            
            $response = json_decode(http_request('get', config('api.gw') . '/users', $queryParams));
            
            if ($response && property_exists($response, 'data')) {
                Log::info('Users API response', [
                    'total' => $response->total ?? 0,
                    'data_count' => count($response->data ?? []),
                    'search' => $search,
                ]);
                
                return response()->json([
                    'draw' => intval($draw),
                    'recordsTotal' => $response->total ?? 0,
                    'recordsFiltered' => $response->total ?? 0,
                    'data' => $response->data,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to fetch users for DataTable', [
                'error' => $e->getMessage(),
                'queryParams' => $queryParams,
            ]);
        }

        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => 0,
            'recordsFiltered' => 0,
            'data' => [],
        ]);
    }

    public function wop_types()
    {
        return view('content.settings.wop-types');
    }

    public function aspect_types()
    {
        return view('content.settings.aspect-types');
    }

    public function target_types()
    {
        return view('content.settings.target-types');
    }

    public function work_behavior()
    {
        return view('content.settings.work-behavior');
    }

    public function attachment_types()
    {
        return view('content.settings.attachment-types');
    }

    public function cut_off_period()
    {
        return view('content.settings.cut-off-period');
    }
}
