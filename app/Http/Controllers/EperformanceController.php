<?php

namespace App\Http\Controllers;

class EperformanceController extends Controller
{
    private $personal;
    private $supervisor;

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $identity_card_number = session('user')->mapping_employee_user->employee->identity_card_number;
            $this->personal = json_decode(http_request('get', config('api.ema') . '/employees/' . $identity_card_number, array_merge(['include' => 'mapping_employee_user.employee,position_structural_history.position.position_parent.position_history.employee,position_structural_history.position.position_parent.position_structural_history.employee,position_structural_history.position.position_children,position_history.position.position_children,position_history.position.work_location,position_structural_history.position.work_location,position_history.position.position_parent.position_history.position,position_history.position.position_parent.position_structural_history.position,position_history.position.position_parent.position_history.employee,position_history.position.position_parent.position_structural_history.employee,employment_rank_function_history.employment_rank,employment_status_history.employment_category,employment_status_history.employment_status.employment_type,position_structural_history.position,position_delegation_history.position.work_location,position_delegation_history.position_type'], request()->all())))->data;
            
            $supervisor_identity_card_number = $this->personal->position_history?->position?->position_parent?->position_history?->employee_identity_number ?? $this->personal->position_history?->position?->position_parent?->position_structural_history?->employee_identity_number ?? $this->personal->position_structural_history?->position?->position_parent?->position_history?->employee_identity_number ?? $this->personal->position_structural_history?->position?->position_parent?->position_structural_history?->employee_identity_number;
            $this->supervisor = json_decode(http_request('get', config('api.ema') . '/employees/' . $supervisor_identity_card_number, array_merge(['include' => 'mapping_employee_user.employee,position_history.position.position_parent.position_history.position.work_location,position_history.position.position_parent.position_structural_history.position.work_location,position_history.position.position_parent.position_history.employee,position_history.position.position_parent.position_structural_history.employee,employment_rank_function_history.employment_rank,employment_status_history.employment_category,employment_status_history.employment_status.employment_type,position_structural_history.position.work_location,position_delegation_history.position,position_delegation_history.position_type'], request()->all())))->data;
            
                return $next($request);
        });
    }


    public function individual()
    {
        return view('content.e-performance.individual', [
            'personal' => $this->personal,
            'supervisor' => $this->supervisor
        ]);
    }

    public function detail_plan()
    {
        return view('content.e-performance.detail', [
            'personal' => $this->personal,
            'supervisor' => $this->supervisor
        ]);
    }

    public function matrix_role_result()
    {
        return view('content.e-performance.matriks');
    }

    public function team_plan()
    {
        return view('content.e-performance.team_plan');
    }

    public function assessments()
    {
        return view('content.e-performance.assessments', [
            'personal' => $this->personal,
        ]);
    }

    public function edit_plan()
    {
        return view('content.e-performance.edit_plan');
    }
}
