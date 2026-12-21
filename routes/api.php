<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PrefixController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GenderController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\EducationLevelController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeContractController;
use App\Http\Controllers\EmployeeSalaryController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\CustomerPropertyController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerContractController;
use App\Http\Controllers\PublicHolidayController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\LeaveDayController;
use App\Http\Controllers\WorkAssignmentController;
use App\Http\Controllers\TimeAttendanceController;
use App\Http\Controllers\GroupEmployeeController;
use App\Http\Controllers\IncomeExpenseCategoryController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ScheduleNotificationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FakeDataController;
use App\Http\Controllers\PaySlipController;
use App\Http\Controllers\SocialSecurityContributionController;
use App\Http\Controllers\IncomePaymentController;
use App\Http\Controllers\DeductionPaymentController;
use App\Enums\VatTypeEnum;
use App\Enums\WithholdingTaxPercentageEnum;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

// Fake data seeder (dev only)
Route::get('/seed-fake-data', [FakeDataController::class, 'seed']);

// Public settings (อ่านอย่างเดียว — ใช้แสดง title, logo, favicon ก่อน login)
Route::get('settings', [SettingController::class, 'index']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Profile
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar']);
    Route::put('/profile/password', [ProfileController::class, 'changePassword']);

    Route::post('permissions/batch', [PermissionController::class, 'batchStore']);
    Route::apiResource('permissions', PermissionController::class)->except(['show', 'store']);
    Route::apiResource('roles', RoleController::class)->except(['show']);
    Route::apiResource('users', UserController::class)->except(['show']);
    Route::post('users/{user}/avatar', [UserController::class, 'uploadAvatar']);
    Route::delete('users/{user}/avatar', [UserController::class, 'deleteAvatar']);

    Route::patch('prefixes/{prefix}/publish', [PrefixController::class, 'publish']);
    Route::post('prefixes/sort', [PrefixController::class, 'sort']);
    Route::apiResource('prefixes', PrefixController::class)->except(['show', 'update']);

    Route::patch('genders/{gender}/publish', [GenderController::class, 'publish']);
    Route::post('genders/sort', [GenderController::class, 'sort']);
    Route::apiResource('genders', GenderController::class)->except(['show', 'update']);

    Route::patch('banks/{bank}/publish', [BankController::class, 'publish']);
    Route::post('banks/sort', [BankController::class, 'sort']);
    Route::apiResource('banks', BankController::class)->except(['show', 'update']);

    Route::patch('education-levels/{educationLevel}/publish', [EducationLevelController::class, 'publish']);
    Route::post('education-levels/sort', [EducationLevelController::class, 'sort']);
    Route::apiResource('education-levels', EducationLevelController::class)->except(['show', 'update']);
    Route::patch('positions/{position}/publish', [PositionController::class, 'publish']);
    Route::post('positions/sort', [PositionController::class, 'sort']);
    Route::apiResource('positions', PositionController::class)->except(['show', 'update']);

    Route::patch('employees/{employee}/publish', [EmployeeController::class, 'publish']);
    Route::post('employees/sort', [EmployeeController::class, 'sort']);
    Route::post('employees/{employee}/photo', [EmployeeController::class, 'uploadPhoto']);
    Route::delete('employees/{employee}/photo', [EmployeeController::class, 'deletePhoto']);
    Route::apiResource('employees', EmployeeController::class)->except(['update']);

    // Employee Contracts (nested)
    Route::get('employees/{employee}/contracts', [EmployeeContractController::class, 'index']);
    Route::post('employees/{employee}/contracts', [EmployeeContractController::class, 'store']);
    Route::get('employees/{employee}/contracts/{contract}', [EmployeeContractController::class, 'show']);
    Route::post('employees/{employee}/contracts/{contract}', [EmployeeContractController::class, 'update']);
    Route::delete('employees/{employee}/contracts/{contract}', [EmployeeContractController::class, 'destroy']);

    // Employee Salaries (nested)
    Route::get('employees/{employee}/salaries', [EmployeeSalaryController::class, 'index']);
    Route::post('employees/{employee}/salaries', [EmployeeSalaryController::class, 'store']);
    Route::patch('employees/{employee}/salaries/{salary}', [EmployeeSalaryController::class, 'update']);
    Route::delete('employees/{employee}/salaries/{salary}', [EmployeeSalaryController::class, 'destroy']);

    Route::get('employee-types', fn() => \App\Enums\EmployeeTypeEnum::options());
    Route::get('employee-contract-statuses', fn() => \App\Enums\EmployeeStatusTypeEnum::getlist());

    // Settings (write operations — ต้อง login)
    Route::put('settings', [SettingController::class, 'update']);
    Route::post('settings/logo', [SettingController::class, 'uploadLogo']);
    Route::post('settings/favicon', [SettingController::class, 'uploadFavicon']);
    Route::post('settings/og-image', [SettingController::class, 'uploadOgImage']);
    Route::delete('settings/logo', [SettingController::class, 'deleteLogo']);
    Route::delete('settings/favicon', [SettingController::class, 'deleteFavicon']);
    Route::delete('settings/og-image', [SettingController::class, 'deleteOgImage']);

    // Social Security Contributions (เงินประกันสังคม)
    Route::get('social-security-contributions', [SettingController::class, 'socialSecurityIndex']);
    Route::post('social-security-contributions', [SettingController::class, 'socialSecurityStore']);
    Route::delete('social-security-contributions/{socialSecurityContribution}', [SettingController::class, 'socialSecurityDestroy']);
    Route::patch('social-security-contributions/{socialSecurityContribution}/publish', [SettingController::class, 'socialSecurityPublish']);
    Route::post('social-security-contributions/sort', [SettingController::class, 'socialSecuritySort']);

    Route::patch('public-holidays/{publicHoliday}/publish', [PublicHolidayController::class, 'publish']);
    Route::post('public-holidays/sort', [PublicHolidayController::class, 'sort']);
    Route::apiResource('public-holidays', PublicHolidayController::class)->except(['show', 'update']);

    Route::patch('leave-types/{leaveType}/publish', [LeaveTypeController::class, 'publish']);
    Route::post('leave-types/sort', [LeaveTypeController::class, 'sort']);
    Route::apiResource('leave-types', LeaveTypeController::class)->except(['show', 'update']);

    Route::apiResource('leave-days', LeaveDayController::class)->except(['show', 'update']);

    // Customers
    Route::patch('customers/{customer}/publish', [CustomerController::class, 'publish']);
    Route::post('customers/sort', [CustomerController::class, 'sort']);
    Route::apiResource('customers', CustomerController::class)->except(['show', 'update']);

    // Customer Properties
    Route::patch('customer-properties/{customerProperty}/publish', [CustomerPropertyController::class, 'publish']);
    Route::post('customer-properties/sort', [CustomerPropertyController::class, 'sort']);
    Route::apiResource('customer-properties', CustomerPropertyController::class)->except(['show', 'update']);

    // Customer Contracts
    Route::patch('customer-contracts/{customerContract}/publish', [CustomerContractController::class, 'publish']);
    Route::post('customer-contracts/sort', [CustomerContractController::class, 'sort']);
    Route::apiResource('customer-contracts', CustomerContractController::class)->except(['show', 'update']);

    // Work Assignments (สถานที่ปฏิบัติงาน)
    Route::apiResource('work-assignments', WorkAssignmentController::class)->except(['show', 'update']);

    // Group Employees (กลุ่มพนักงาน)
    Route::apiResource('group-employees', GroupEmployeeController::class)->except(['show', 'update']);
    Route::get('group-employee-transfer-histories', [GroupEmployeeController::class, 'transferHistories']);

    // Time Attendances (เข้างาน)
    Route::get('time-attendances/daily', [TimeAttendanceController::class, 'daily']);
    Route::get('time-attendances/history', [TimeAttendanceController::class, 'history']);
    Route::post('time-attendances/bulk-status', [TimeAttendanceController::class, 'bulkUpdateStatus']);
    Route::apiResource('time-attendances', TimeAttendanceController::class)->except(['show', 'update']);

    // Income & Expense (รายรับ/รายจ่าย)
    Route::apiResource('incomes', IncomeController::class)->except(['update']);
    Route::apiResource('expenses', ExpenseController::class)->except(['update']);
    Route::patch('income-expense-categories/{incomeExpenseCategory}/publish', [IncomeExpenseCategoryController::class, 'publish']);
    Route::post('income-expense-categories/sort', [IncomeExpenseCategoryController::class, 'sort']);
    Route::apiResource('income-expense-categories', IncomeExpenseCategoryController::class)->except(['show', 'update']);

    // Schedule Notifications (แจ้งเตือนความจำ)
    Route::patch('schedule-notifications/{scheduleNotification}/publish', [ScheduleNotificationController::class, 'publish']);
    Route::post('schedule-notifications/sort', [ScheduleNotificationController::class, 'sort']);
    Route::apiResource('schedule-notifications', ScheduleNotificationController::class)->except(['show', 'update']);

    // Pay Slips (สลิปเงินเดือน)
    Route::get('pay-slips/batch-defaults', [PaySlipController::class, 'batchDefaults']);
    Route::post('pay-slips/batch', [PaySlipController::class, 'batchStore']);
    Route::get('pay-slips/employee/{employee}/defaults', [PaySlipController::class, 'getDefaults']);
    Route::apiResource('pay-slips', PaySlipController::class)->except(['update']);
    Route::get('pay-slips/{paySlip}/pdf', [PaySlipController::class, 'downloadPdf']);
    Route::post('pay-slips/{paySlip}/send-mail', [PaySlipController::class, 'sendMail']);

    // Social Security Contributions (เงินประกันสังคม)
    Route::patch('social-security-contributions/{socialSecurityContribution}/publish', [SocialSecurityContributionController::class, 'publish']);
    Route::post('social-security-contributions/sort', [SocialSecurityContributionController::class, 'sort']);
    Route::apiResource('social-security-contributions', SocialSecurityContributionController::class)->except(['show', 'update']);

    // Income Payments (ค่าจ่าย)
    Route::apiResource('income-payments', IncomePaymentController::class)->except(['update']);

    // Deduction Payments (ค่าหัก)
    Route::apiResource('deduction-payments', DeductionPaymentController::class)->except(['update']);

    // Shifts
    Route::apiResource('shifts', \App\Http\Controllers\Api\ShiftController::class)->except(['update']);
    Route::post('shifts/{shift}', [\App\Http\Controllers\Api\ShiftController::class, 'update']);
    Route::patch('shifts/{shift}/publish', [\App\Http\Controllers\Api\ShiftController::class, 'publish']);

    // Employee Schedules
    Route::get('employee-schedules', [\App\Http\Controllers\Api\EmployeeScheduleController::class, 'index']);
    Route::post('employee-schedules/bulk', [\App\Http\Controllers\Api\EmployeeScheduleController::class, 'bulkUpdate']);

    // Enum options endpoints
    Route::get('vat-types', fn() => VatTypeEnum::options());
    Route::get('withholding-tax-types', fn() => WithholdingTaxPercentageEnum::options());
});
