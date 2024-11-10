<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\AbsencesController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ResetDeviceController;
use App\Http\Controllers\LocalizationController;
use App\Http\Controllers\RequestEmailController;
use App\Http\Controllers\EmploymentTaxController;
use App\Http\Controllers\AttendanceConfigController;
use App\Http\Controllers\EmployeeDocumentController;
use App\Http\Controllers\EmploymentStatusController;
use App\Http\Controllers\PersonalEmployeeController;
use App\Http\Controllers\ManagementPayrollController;
use App\Http\Controllers\PerformanceReportController;
use App\Http\Controllers\EmploymentPositionController;
use App\Http\Controllers\ManagementEmployeeController;
use App\Http\Controllers\EmployeeDataApprovalController;
use App\Http\Controllers\StructurOrganizationController;
use App\Http\Controllers\ManageEmployeeDocumentController;
use App\Http\Controllers\ManagementDocumentTypeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['middleware' => ['web', 'guest']], function () {
  Route::get('/login', [AuthController::class, 'index'])->name('login');
});

Route::group(['middleware' => ['web', 'auth']], function () {
  Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
  Route::get('/', [DashboardController::class, 'index'])->name('home');
  Route::get('/reset-session', [AuthCOntroller::class, 'reset_session'])->name('reset-session');
  Route::get('lang/{locale}', [LocalizationController::class, 'index']);

  Route::get('/performance-reports/approval', [PerformanceReportController::class, 'approval'])->name('performance-reports.approval');
  Route::get('/performance-reports/archive', [PerformanceReportController::class, 'archive'])->name('performance-reports.archive');
  Route::get('/performance-reports/{id}/pdf', [PerformanceReportController::class, 'pdf'])->name('performance-reports.pdf');
  Route::resource('performance-reports', PerformanceReportController::class);

  Route::resource('data-pegawai', ManagementEmployeeController::class)->name('index', 'employee-data.data-pegawai');
  Route::delete('/activites/{id}/attachment', [ActivityController::class, 'destroy_attachment'])->name('activities.destroy_attachment');
  Route::resource('activities', ActivityController::class);
  Route::resource('/data-pribadi-pegawai', PersonalEmployeeController::class)->name("index", "employee-data.personal");
  Route::get('/absensi', [AttendanceController::class, 'index'])->name('absents.index');
Route::get('/absensi/show', [AttendanceController::class, 'show'])->name('absents.attendance');
  Route::get('/absensi/reports', [AttendanceController::class, 'reports'])->name('attendance.reports');
  Route::get('/absensi/reports-excel', [AttendanceController::class, 'reports_excel'])->name('attendance.reports-excel');
  Route::get('/absensi/{user}/cari', [AttendanceController::class, 'cari'])->name('attendance.cari');
  Route::get('/absensi/excel-users', [AttendanceController::class, 'excelUsers'])->name('attendance.excel-users');
  Route::get('/absensi/{user}/excel-user', [AttendanceController::class, 'excelUser'])->name('attendance.excel-user');
  Route::get('/absensi/user/{id}', [AttendanceController::class, 'user'])->name('presents.user');
  Route::resource('/ketidakhadiran', AbsencesController::class)->name('index', 'absents.Absences')->except('store', 'update', 'destroy', 'show');
  Route::get('/laporan-aplikasi-bermasalah', [AbsencesController::class, 'problem'])->name('absents.problem');
  Route::get('/laporan-aplikasi-bermasalah/create', [AbsencesController::class, 'problem_create'])->name('absents.problem.create');
  Route::get('/laporan-aplikasi-bermasalah/{id}/edit', [AbsencesController::class, 'problem_edit'])->name('absents.problem.edit');
  Route::get('/persetujuan-ketidakhadiran', [AbsencesController::class, 'application'])->name('absents.approval');

  Route::get('/status-pegawai/data-status', [EmploymentStatusController::class, 'data_status'])->name('employment-status.data-status');
  Route::get('/status-pegawai/data-status-pegawai', [EmploymentStatusController::class, 'employee_status'])->name('employment-status.employee-status');
  Route::get('/status-pegawai/kelola-status', [EmploymentStatusController::class, 'manage_status'])->name('employment-status.manage-status');
  Route::get('/status-pegawai/kelola-status/detail-status-pegawai/{employee_indentity}', [EmploymentStatusController::class, 'detail_status'])->name('employment-status.detail-status');
  Route::get('/status-pegawai/persetujuan-data-history', [EmploymentStatusController::class, 'approval_history'])->name('employment-status.approval-history');

  Route::get('/struktur-organisasi/kelola-posisi', [EmploymentPositionController::class, 'index'])->name('organizational-structure.struktur-organisasi');
  Route::get('/struktur-organisasi/kelola-posisi/kelola-data-pegawai', [EmploymentPositionController::class, 'create'])->name('organizational-structure.create-employee-position');

  Route::resource('/manage-dokumen-pribadi', EmployeeDocumentController::class)->name('index', 'employee-document.manage-dokumen-pribadi.index');
  Route::resource('data-pegawai', ManagementEmployeeController::class)->name('index', 'employee-data.data-pegawai');
  Route::post('/employee-education', [ManagementEmployeeController::class, 'employee_education'])->name('employee-education.store');
  Route::post('/employee-bank', [ManagementEmployeeController::class, 'store_bank_doc'])->name('store-bank');
  Route::get('/mapping-employee-user/{email}', [ManagementEmployeeController::class, 'mapping_employee_user'])->name('mapping-employee-user');
  Route::delete('/activites/{id}/attachment', [ActivityController::class, 'destroy_attachment'])->name('activities.destroy_attachment');
  Route::resource('activities', ActivityController::class);
  Route::resource('/data-pribadi-pegawai', PersonalEmployeeController::class)->name("index", "employee-data.personal");


  Route::get('/absensi', [AttendanceController::class, 'index'])->name('absents.index');
  Route::get('/absensi/show', [AttendanceController::class, 'show'])->name('absents.attendance');
  Route::get('/absensi/reports', [AttendanceController::class, 'reports'])->name('absents.reports');
  Route::get('/absensi/reports-excel', [AttendanceController::class, 'reports_excel'])->name('attendance.reports-excel');
  Route::get('/absensi/{user}/cari', [AttendanceController::class, 'cari'])->name('attendance.cari');
  Route::get('/absensi/excel-users', [AttendanceController::class, 'excelUsers'])->name('attendance.excel-users');
  Route::get('/absensi/{user}/excel-user', [AttendanceController::class, 'excelUser'])->name('attendance.excel-user');
  Route::get('/absensi/user/{id}', [AttendanceController::class, 'user'])->name('presents.user');
  Route::resource('ketidakhadiran', AbsencesController::class)->name('index', 'absents.Absences')->except('store', 'update', 'destroy', 'show');
  Route::get('/aplikasi-error', [AbsencesController::class, 'problem'])->name('absents.problem');
  Route::get('/aplikasi-error/create', [AbsencesController::class, 'problem_create'])->name('absents.problem.create');
  Route::get('/aplikasi-error/{id}/edit', [AbsencesController::class, 'problem_edit'])->name('absents.problem.edit');
  Route::get('/persetujuan-ketidakhadiran', [AbsencesController::class, 'application'])->name('absents.approval');
  Route::resource('/manage-dokumen-pribadi', EmployeeDocumentController::class)->name('index', 'employee-document.manage-dokumen-pribadi.index');
  Route::resource('/hari-libur', HolidayController::class)->name('index', 'absents.holiday');
  Route::get('/approval', [EmployeeDataApprovalController::class, 'index'])->name('employee-data.approval');
  Route::get('/reset-device', [ResetDeviceController::class, 'index'])->name('absents.reset-device');
  Route::post('/reset-device', [ResetDeviceController::class, 'store'])->name('absents.reset-device.store');
  Route::get('/pengaturan', [AttendanceConfigController::class, 'index'])->name('absents.configuration');

  Route::get('/struktur-organisasi/sotk-pegawai', [StructurOrganizationController::class, 'personal_position_sotk'])->name('organizational-structure.personal-position-sotk');
  Route::resource('struktur-organisasi', StructurOrganizationController::class)->name('index', 'organizational-structure.data-sotk.index');
  Route::get('/struktur-organisasi/data-sotk/detail-bagan', [StructurOrganizationController::class, 'detail_chart'])->name('organizational-structure.detail-chart');
  // Route::get('/kelola-posisi', [StructurOrganizationController::class, 'employee_position'])->name('organizational-structure.struktur-organisasi');
  // Route::get('/kelola-posisi/kelola-data-pegawai', [StructurOrganizationController::class, 'create_employee_position'])->name('organizational-structure.create-employee-position');
  Route::get('/kelola-posisi/kelola-data-pegawai/{employee_identify}', [StructurOrganizationController::class, 'update_employee_position'])->name('organizational-structure.update-employee-position');
  Route::get('/kelola-posisi/sotk-pegawai/{employee_identify}', [StructurOrganizationController::class, 'employee_position_sotk'])->name('organizational-structure.employee-position-sotk');

  Route::resource('/kelola-komponen-pegawai', ManagementPayrollController::class)->name('index', 'payroll.configuration.manage-component-employee');
  Route::get('/pengaturan-penggajian', [ManagementPayrollController::class, 'setup_payroll'])->name('payroll.setup-payroll');
  Route::get('/kelola-penggajian-pegawai', [ManagementPayrollController::class, 'manage_employee_payroll'])->name('payroll.manage-employee-salary');
  Route::get('/reports-penggajian', [ManagementPayrollController::class, 'reports_payroll'])->name('payroll.reports-payroll');
  Route::get('/data-pribadi-penggajian', [ManagementPayrollController::class, 'personal_payroll'])->name('payroll.personal-payroll');
  Route::get('/penggajian/detail-payroll/detail-komponen-pegawai/{id}', [ManagementPayrollController::class, 'detail_component'])->name('payroll.detail-component-employee');
  Route::get('/penggajian/detail-payroll/{period_payroll}', [ManagementPayrollController::class, 'detail_payroll'])->name('payroll.detail-payroll');
  Route::get('/penggajian/kenaikan-gaji-pegawai', [ManagementPayrollController::class, 'salary_increase'])->name('payroll.configuration.salary-increase');
  Route::get('/kelola-referensi-pendapatan', [ManagementPayrollController::class, 'income_reference'])->name('payroll.configuration.income-reference');
  Route::get('/kelola-komponen-penggajian', [ManagementPayrollController::class, 'manage_component'])->name('payroll.configuration.manage-component');
  Route::get('/jalankan-penggajian', [ManagementPayrollController::class, 'run_payroll'])->name('payroll.run-payroll');
  Route::get('/penggajian/report-penggajian', [ManagementPayrollController::class, 'reports'])->name('payroll.reports');
  Route::get('/penggajian/detail-report-penggajian/{id}', [ManagementPayrollController::class, 'report_detail'])->name('payroll.report-detail');
  Route::get('/export-excel-penggajian/{id}', [ManagementPayrollController::class, 'export_excel'])->name('payroll.export-excel');
  Route::get('/export-excel-tax', [ManagementPayrollController::class, 'export_excel_tax'])->name('payroll.export-excel-tax');

  Route::get('/pengaturan-pajak', [EmploymentTaxController::class, 'index'])->name('tax.configure-tax');

  Route::get('/request-sso', [RequestEmailController::class, 'index'])->name('request-email');

  Route::get('/dokumen-pegawai', [ManageEmployeeDocumentController::class, 'index'])->name('employee-document.index');

  Route::get('/kategori-dokumen', [ManagementDocumentTypeController::class, 'document_types'])->name('employee-document.document-types');
  Route::get('/kategori-dokumen-penunjang', [ManagementDocumentTypeController::class, 'document_support_types'])->name('employee-document.document-support-types');
});
