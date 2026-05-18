<?php

use App\Http\Controllers\AbsencesController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AttendanceConfigController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComponentHistoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DischargeManagementController;
use App\Http\Controllers\EmployeeDataApprovalController;
use App\Http\Controllers\EmploymentPositionController;
use App\Http\Controllers\EmploymentStatusController;
use App\Http\Controllers\EmploymentTaxController;
use App\Http\Controllers\EperformanceController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\LocalizationController;
use App\Http\Controllers\ManageEmployeeDocumentController;
use App\Http\Controllers\ManagementDocumentTypeController;
use App\Http\Controllers\ManagementEmployeeController;
use App\Http\Controllers\ManagementLecturerController;
use App\Http\Controllers\ManagementPayrollController;
use App\Http\Controllers\PerformanceReportController;
use App\Http\Controllers\PersonalEmployeeController;
use App\Http\Controllers\PersonalEmployeeDocumentController;
use App\Http\Controllers\RequestEmailController;
use App\Http\Controllers\ResetDeviceController;
use App\Http\Controllers\SAMLController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StructurOrganizationController;
use Illuminate\Support\Facades\Route;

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
Route::post('/saml/acs', [SAMLController::class, 'acs'])->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
Route::get('/saml/metadata', [SAMLController::class, 'metadata']);
Route::get('/saml/logout', [SAMLController::class, 'logout']);

Route::group(['middleware' => ['web', 'guest']], function () {
  Route::get('/login', [AuthController::class, 'index'])->name('login');
});

Route::group(['middleware' => ['web', 'auth']], function () {
  Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
  Route::get('lang/{locale}', [LocalizationController::class, 'index']);

  Route::get('/', [DashboardController::class, 'index'])->name('home');

  Route::get('/performance-reports/approval', [PerformanceReportController::class, 'approval'])->name('performance-reports.approval')->middleware('permission:ema.performance-report-approval');
  Route::get('/performance-reports/archive', [PerformanceReportController::class, 'archive'])->name('performance-reports.archive');
  Route::get('/performance-reports/{id}/pdf', [PerformanceReportController::class, 'pdf'])->name('performance-reports.pdf');
  Route::get('/monthly-report', [PerformanceReportController::class, 'reports'])->name('performance-reports.report')->middleware('permission:ema.admin-performance-report');
  Route::resource('performance-reports', PerformanceReportController::class)->except(['create', 'edit']);

  Route::delete('/activites/{id}/attachment', [ActivityController::class, 'destroy_attachment'])->name('activities.destroy_attachment');
  Route::resource('activities', ActivityController::class);

  Route::resource('data-pegawai', ManagementEmployeeController::class)->name('index', 'employee-data.data-pegawai')->middleware('permission:ema.admin-employee');
  Route::post('/employee-education', [ManagementEmployeeController::class, 'employee_education'])->name('employee-education.store');
  Route::post('/employee-bank', [ManagementEmployeeController::class, 'store_bank_doc'])->name('store-bank');
  Route::get('/mapping-employee-user/{email}', [ManagementEmployeeController::class, 'mapping_employee_user'])->name('mapping-employee-user');
  Route::get('/employee-recap', [ManagementEmployeeController::class, 'export'])->name('employees.export');
  Route::get('/data-pegawai/cv-pegawai/{id}', [ManagementEmployeeController::class, 'cv_employee'])->name('employee-data.cv-employee');

  Route::resource('data-dosen', ManagementLecturerController::class)->name('index', 'lecturer-data')->middleware('permission:ema.admin-lecturer');

  Route::resource('/data-pribadi-pegawai', PersonalEmployeeController::class)->name("index", "employee-data.personal");
  Route::get('/profil-pegawai', [PersonalEmployeeController::class, 'profile'])->name("employee-data.profile");
  Route::get('/print-cv/{id}', [PersonalEmployeeController::class, 'print_cv'])->name('employee-data.print-cv');

  Route::get('/absensi', [AttendanceController::class, 'index'])->name('attendance.index');
  Route::get('/absensi/kehadiran-pegawai', [AttendanceController::class, 'employee_present'])->name('attendance.employee-present')->middleware('permission:ema.admin-employee-attendance');
  Route::get('/absensi/show', [AttendanceController::class, 'show'])->name('attendance.personal-attendance');
  Route::get('/laporan-kehadiran-harian', [AttendanceController::class, 'reports_daily'])->name('attendance.reports-daily')->middleware('permission:ema.admin-daily-report-attendance');
  Route::get('/laporan-kehadiran-tahunan', [AttendanceController::class, 'reports_yearly'])->name('attendance.reports-yearly')->middleware('permission:ema.yearly-report-attendance');
  Route::get('/laporan-kehadiran-tahunan-excel', [AttendanceController::class, 'reports_excel_yearly'])->name('attendance.reports-excel-yearly');
  Route::get('/absensi/reports-excel', [AttendanceController::class, 'reports_excel'])->name('attendance.reports-excel');
  Route::get('/absensi/{user}/cari', [AttendanceController::class, 'cari'])->name('attendance.cari');
  Route::get('/absensi/excel-users', [AttendanceController::class, 'excelUsers'])->name('attendance.excel-users');
  Route::get('/absensi/{user}/excel-user', [AttendanceController::class, 'excelUser'])->name('attendance.excel-user');
  Route::get('/absensi/user/{id}', [AttendanceController::class, 'user'])->name('presents.user')->middleware('permission:sipres.present.store');

  Route::get('/ketidakhadiran', [AbsencesController::class, 'my_leave'])->name('attendance.my-leave');
  Route::get('/ketidakhadiran/create', [AbsencesController::class, 'create'])->name('attendance.create')->middleware('permission:ema.personal-leave-create');
  Route::get('/ketidakhadiran/{id}/edit', [AbsencesController::class, 'edit'])->name('attendance.edit')->middleware('permission:ema.personal-leave-edit');
  Route::get('/ketidakhadiran-pegawai', [AbsencesController::class, 'index'])->name('attendance.employee-leave')->middleware('permission:ema.employee-leave');
  Route::get('/laporan-aplikasi-bermasalah', [AbsencesController::class, 'problem'])->name('attendance.problem');
  Route::get('/laporan-aplikasi-bermasalah/create', [AbsencesController::class, 'problem_create'])->name('attendance.problem.create');
  Route::get('/laporan-aplikasi-bermasalah/{id}/edit', [AbsencesController::class, 'problem_edit'])->name('attendance.problem.edit');
  Route::get('/persetujuan-ketidakhadiran', [AbsencesController::class, 'approval'])->name('attendance.approval')->middleware('permission:ema.employee-absent-approval');

  Route::resource('/hari-libur', HolidayController::class)->name('index', 'attendance.holiday')->middleware('permission:ema.admin-holiday');

  Route::get('/status-pegawai/data-status', [EmploymentStatusController::class, 'index'])->name('employment-status.data-status')->middleware('permission:ema.admin-status-data');
  Route::get('/status-pegawai/data-status-pegawai', [EmploymentStatusController::class, 'employee_status'])->name('employment-status.employee-status');
  Route::get('/status-pegawai/kelola-status', [EmploymentStatusController::class, 'manage_status'])->name('employment-status.manage-status')->middleware('permission:ema.admin-employee-status');
  Route::get('/status-pegawai/kelola-status/detail-status-pegawai/{employeeidentitynumber}', [EmploymentStatusController::class, 'detail_status'])->name('employment-status.detail-status');
  Route::get('/status-pegawai/persetujuan-riwayat', [EmploymentStatusController::class, 'approval_history'])->name('employment-status.approval-history')->middleware('permission:ema.admin-status-approval-data');

  Route::get('/struktur-organisasi/kelola-posisi', [EmploymentPositionController::class, 'index'])->name('organizational-structure.struktur-organisasi')->middleware('permission:ema.admin-employee-position');
  Route::get('/struktur-organisasi/kelola-posisi/kelola-data-pegawai', [EmploymentPositionController::class, 'create'])->name('organizational-structure.create-employee-position');
  Route::get('/struktur-organisasi/kelola-posisi/kelola-data-pegawai/{userid}', [EmploymentPositionController::class, 'edit'])->name('organizational-structure.edit-employee-position');
  Route::get('/struktur-organisasi/kelola-posisi/sotk-pegawai/{userid}', [EmploymentPositionController::class, 'show'])->name('organizational-structure.employee-position-sotk');

  Route::get('/approval', [EmployeeDataApprovalController::class, 'index'])->name('employee-data.approval')->middleware('permission:ema.admin-employee-approval-data');

  Route::get('/reset-device', [ResetDeviceController::class, 'index'])->name('attendance.reset-device')->middleware('permission:ema.admin-reset-device-report');
  Route::post('/reset-device', [ResetDeviceController::class, 'store'])->name('attendance.reset-device.store');

  Route::get('/pengaturan', [AttendanceConfigController::class, 'index'])->name('attendance.configuration')->middleware('permission:ema.admin-attendance-configuration');
  Route::get('/pengaturan/create', [AttendanceConfigController::class, 'create'])->name('attendance.configuration.create')->middleware('permission:sipres.setting-present.store');
  Route::get('/pengaturan/{id}/edit', [AttendanceConfigController::class, 'edit'])->name('attendance.configuration.edit')->middleware('permission:sipres.setting-present.store');

  Route::get('/struktur-organisasi/sotk-pegawai', [StructurOrganizationController::class, 'personal_structure'])->name('organizational-structure.personal-position-sotk');
  Route::resource('struktur-organisasi', StructurOrganizationController::class)->name('index', 'organizational-structure.data-sotk.index')->middleware('permission:ema.admin-sotk-data');
  Route::get('/struktur-organisasi/data-sotk/detail-bagan', [StructurOrganizationController::class, 'detail_chart'])->name('organizational-structure.detail-chart');
  Route::get('/struktur-organisasi/data-pegawai/detail-bagan', [StructurOrganizationController::class, 'worklocation_structure'])->name('organizational-structure.employee-chart');
  Route::get('/kelola-posisi/kelola-data-pegawai/{employee_identify}', [StructurOrganizationController::class, 'update_employee_position'])->name('organizational-structure.update-employee-position');

  Route::resource('/kelola-komponen-pegawai', ManagementPayrollController::class)->name('index', 'payroll.configuration.manage-component-employee');
  Route::get('/pengaturan-penggajian', [ManagementPayrollController::class, 'setup_payroll'])->name('payroll.setup-payroll')->middleware('permission:payroll.periode-penggajian.list');
  Route::get('/tambah-periode', [ManagementPayrollController::class, 'create_payroll'])->name('payroll.create-payroll')->middleware('permission:payroll.periode-penggajian.store');
  // Route::get('/edit-periode/{id}', [ManagementPayrollController::class, 'edit_payroll'])->name('payroll.edit-payroll');
  Route::get('/kelola-penggajian-pegawai', [ManagementPayrollController::class, 'manage_employee_payroll'])->name('payroll.manage-employee-salary');
  Route::get('/reports-penggajian', [ManagementPayrollController::class, 'reports_payroll'])->name('payroll.reports-payroll');
  Route::get('/data-pribadi-penggajian', [ManagementPayrollController::class, 'personal_payroll'])->name('payroll.personal-payroll');
  // Route::get('/penggajian/detail-payroll/detail-komponen-pegawai/{id}', [ManagementPayrollController::class, 'detail_component'])->name('payroll.detail-component-employee')->middleware('permission:payroll.periode-penggajian.list');
  Route::get('/penggajian/detail-payroll/{period_payroll}', [ManagementPayrollController::class, 'detail_payroll'])->name('payroll.detail-payroll')->middleware('permission:payroll.periode-penggajian.list');
  Route::get('/penggajian/kenaikan-gaji-pegawai', [ManagementPayrollController::class, 'salary_increase'])->name('payroll.configuration.salary-increase')->middleware('permission:payroll.setting-gaji.list');
  Route::get('/kelola-referensi-pendapatan', [ManagementPayrollController::class, 'income_reference'])->name('payroll.configuration.income-reference')->middleware('permission:payroll.pendapatan.list');
  Route::get('/kelola-komponen-penggajian', [ManagementPayrollController::class, 'manage_component'])->name('payroll.configuration.manage-component')->middleware('permission:payroll.komponen-gaji.list');
  Route::resource('/riwayat-komponen-pegawai', ComponentHistoryController::class)->name('index', 'payroll.configuration.component-history');
  // Route::get('/jalankan-penggajian', [ManagementPayrollController::class, 'run_payroll'])->name('payroll.run-payroll')->middleware('permission:payroll.penggajian.list');
  Route::get('/verifikasi-penggajian', [ManagementPayrollController::class, 'verify_payroll'])->name('payroll.verify-payroll')->middleware('permission:payroll.penggajian.list');
  Route::get('/penggajian/report-penggajian', [ManagementPayrollController::class, 'reports'])->name('payroll.reports')->middleware('permission:ema.admin-report-payroll');
  Route::get('/penggajian/detail-report-penggajian/{id}', [ManagementPayrollController::class, 'report_detail'])->name('payroll.report-detail')->middleware('permission:ema.admin-report-payroll');
  Route::get('/export-excel-penggajian/{id}', [ManagementPayrollController::class, 'export_excel'])->name('payroll.export-excel');
  Route::get('/export-excel-tax', [ManagementPayrollController::class, 'export_excel_tax'])->name('payroll.export-excel-tax');

  Route::get('/pengaturan-pajak', [EmploymentTaxController::class, 'index'])->name('tax.configure-tax')->middleware('permission:ema.admin-employee-tax');
  // Route::get('/pajak-pegawai', [EmploymentTaxController::class, 'check_tax'])->name('tax.checking')->middleware('permission:ema.admin-tax-checking');
  Route::get('/persetujuan-pajak', [EmploymentTaxController::class, 'approval_tax'])->name('tax.approval')->middleware('permission:ema.admin-tax-approval');
  Route::get('/kirim-slip-gaji', [EmploymentTaxController::class, 'blast_slip'])->name('blast-slip')->middleware('permission:ema.admin-blast-slip-tax');

  Route::get('/request-sso', [RequestEmailController::class, 'index'])->name('request-email');

  Route::get('/dokumen-pegawai', [ManageEmployeeDocumentController::class, 'index'])->name('employee-document.index')->middleware('permission:ema.admin-employee-document');
  // Route::get('/approval-dokumen-pegawai', [ManageEmployeeDocumentController::class, 'approval'])->name('employee-document.approval')->middleware('permission:ema.admin-employee-document');

  Route::get('/kategori-dokumen', [ManagementDocumentTypeController::class, 'document_types'])->name('employee-document.document-types')->middleware('permission:ema.admin-document-type');
  Route::get('/kategori-dokumen-penunjang', [ManagementDocumentTypeController::class, 'document_support_types'])->name('employee-document.document-support-types')->middleware('permission:ema.admin-document-supporting-type');

  Route::get('/manage-dokumen-pribadi', [PersonalEmployeeDocumentController::class, 'index'])->name('employee-document.manage-dokumen-pribadi.index');

  // Route::get('/pemberhentian-pribadi', [DischargeManagementController::class, 'personal_discharge'])->name('discharge.personal');
  Route::get('/kelola-pemberhentian', [DischargeManagementController::class, 'index'])->name('discharge.manage')->middleware('permission:ema.employee-discharge');
  Route::get('/riwayat-pemberhentian', [DischargeManagementController::class, 'history'])->name('discharge.history')->middleware('permission:ema.admin-discharge-data');

  Route::get('/performance-reports/e-performance/individual', [EperformanceController::class, 'individual'])->name('performance-reports.e-performance.individual');
  Route::get('/performance-reports/e-performance/detail-plan', [EperformanceController::class, 'detail_plan'])->name('performance-reports.e-performance.detail-plan');
  Route::get('/performance-reports/e-performance/matrix-role-result', [EperformanceController::class, 'matrix_role_result'])->name('performance-reports.e-performance.matrix-role-result');
  Route::get('/performance-reports/e-performance/assessments', [EperformanceController::class, 'assessments'])->name('performance-reports.e-performance.assessments');
  Route::get('/performance-reports/e-performance/team-plan', [EperformanceController::class, 'team_plan'])->name('performance-reports.e-performance.team-plan');

  Route::get('/pengaturan/kelola-users', [SettingsController::class, 'users'])->name('settings.users');
  Route::get('/pengaturan/kelola-users/data', [SettingsController::class, 'getUsers'])->name('settings.users.get');
  Route::get('/pengaturan/kelola-jenis-rhk', [SettingsController::class, 'wop_types'])->name('settings.wop-types');
  Route::get('/pengaturan/kelola-jenis-aspek', [SettingsController::class, 'aspect_types'])->name('settings.aspect-types');
  Route::get('/pengaturan/kelola-jenis-target', [SettingsController::class, 'target_types'])->name('settings.target-types');
  Route::get('/pengaturan/kelola-perilaku-kerja', [SettingsController::class, 'work_behavior'])->name('settings.work-behavior');
  Route::get('/pengaturan/kelola-jenis-lampiran', [SettingsController::class, 'attachment_types'])->name('settings.attachment-types');
  Route::get('/pengaturan/kelola-cut-off-period', [SettingsController::class, 'cut_off_period'])->name('settings.cut-off-period');
});
