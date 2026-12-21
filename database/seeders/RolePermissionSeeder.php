<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Seed roles and permissions.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ── Permissions ──

        $permissions = [
            // จัดการผู้ใช้งาน
            ['name' => 'users.view',    'description' => 'ดูรายการผู้ใช้งาน',    'group' => 'users',       'group_label' => 'จัดการผู้ใช้งาน'],
            ['name' => 'users.create',  'description' => 'เพิ่มผู้ใช้งาน',        'group' => 'users',       'group_label' => 'จัดการผู้ใช้งาน'],
            ['name' => 'users.edit',    'description' => 'แก้ไขผู้ใช้งาน',        'group' => 'users',       'group_label' => 'จัดการผู้ใช้งาน'],
            ['name' => 'users.delete',  'description' => 'ลบผู้ใช้งาน',          'group' => 'users',       'group_label' => 'จัดการผู้ใช้งาน'],

            // จัดการบทบาท
            ['name' => 'roles.view',    'description' => 'ดูรายการบทบาท',       'group' => 'roles',       'group_label' => 'จัดการบทบาท'],
            ['name' => 'roles.create',  'description' => 'เพิ่มบทบาท',          'group' => 'roles',       'group_label' => 'จัดการบทบาท'],
            ['name' => 'roles.edit',    'description' => 'แก้ไขบทบาท',          'group' => 'roles',       'group_label' => 'จัดการบทบาท'],
            ['name' => 'roles.delete',  'description' => 'ลบบทบาท',             'group' => 'roles',       'group_label' => 'จัดการบทบาท'],

            // จัดการสิทธิ์
            ['name' => 'permissions.view',   'description' => 'ดูรายการสิทธิ์',   'group' => 'permissions', 'group_label' => 'จัดการสิทธิ์'],
            ['name' => 'permissions.create', 'description' => 'เพิ่มสิทธิ์',      'group' => 'permissions', 'group_label' => 'จัดการสิทธิ์'],
            ['name' => 'permissions.edit',   'description' => 'แก้ไขสิทธิ์',      'group' => 'permissions', 'group_label' => 'จัดการสิทธิ์'],
            ['name' => 'permissions.delete', 'description' => 'ลบสิทธิ์',         'group' => 'permissions', 'group_label' => 'จัดการสิทธิ์'],

            // แดชบอร์ด
            ['name' => 'dashboard.view', 'description' => 'เข้าถึงหน้า Dashboard', 'group' => 'dashboard', 'group_label' => 'แดชบอร์ด'],

            // จัดการคำนำหน้าชื่อ
            ['name' => 'prefixes.view',   'description' => 'ดูรายการคำนำหน้าชื่อ',  'group' => 'prefixes', 'group_label' => 'จัดการคำนำหน้าชื่อ'],
            ['name' => 'prefixes.create', 'description' => 'เพิ่มคำนำหน้าชื่อ',     'group' => 'prefixes', 'group_label' => 'จัดการคำนำหน้าชื่อ'],
            ['name' => 'prefixes.edit',   'description' => 'แก้ไขคำนำหน้าชื่อ',     'group' => 'prefixes', 'group_label' => 'จัดการคำนำหน้าชื่อ'],
            ['name' => 'prefixes.delete', 'description' => 'ลบคำนำหน้าชื่อ',        'group' => 'prefixes', 'group_label' => 'จัดการคำนำหน้าชื่อ'],

            // จัดการเพศ
            ['name' => 'genders.view',   'description' => 'ดูรายการเพศ',   'group' => 'genders', 'group_label' => 'จัดการเพศ'],
            ['name' => 'genders.create', 'description' => 'เพิ่มเพศ',      'group' => 'genders', 'group_label' => 'จัดการเพศ'],
            ['name' => 'genders.edit',   'description' => 'แก้ไขเพศ',      'group' => 'genders', 'group_label' => 'จัดการเพศ'],
            ['name' => 'genders.delete', 'description' => 'ลบเพศ',         'group' => 'genders', 'group_label' => 'จัดการเพศ'],

            // จัดการธนาคาร
            ['name' => 'banks.view',   'description' => 'ดูรายการธนาคาร',   'group' => 'banks', 'group_label' => 'จัดการธนาคาร'],
            ['name' => 'banks.create', 'description' => 'เพิ่มธนาคาร',      'group' => 'banks', 'group_label' => 'จัดการธนาคาร'],
            ['name' => 'banks.edit',   'description' => 'แก้ไขธนาคาร',      'group' => 'banks', 'group_label' => 'จัดการธนาคาร'],
            ['name' => 'banks.delete', 'description' => 'ลบธนาคาร',         'group' => 'banks', 'group_label' => 'จัดการธนาคาร'],

            // จัดการระดับการศึกษา
            ['name' => 'education_levels.view',   'description' => 'ดูรายการระดับการศึกษา',   'group' => 'education_levels', 'group_label' => 'จัดการระดับการศึกษา'],
            ['name' => 'education_levels.create', 'description' => 'เพิ่มระดับการศึกษา',      'group' => 'education_levels', 'group_label' => 'จัดการระดับการศึกษา'],
            ['name' => 'education_levels.edit',   'description' => 'แก้ไขระดับการศึกษา',      'group' => 'education_levels', 'group_label' => 'จัดการระดับการศึกษา'],
            ['name' => 'education_levels.delete', 'description' => 'ลบระดับการศึกษา',         'group' => 'education_levels', 'group_label' => 'จัดการระดับการศึกษา'],

            // จัดการตำแหน่ง
            ['name' => 'positions.view',   'description' => 'ดูรายการตำแหน่ง',   'group' => 'positions', 'group_label' => 'จัดการตำแหน่ง'],
            ['name' => 'positions.create', 'description' => 'เพิ่มตำแหน่ง',      'group' => 'positions', 'group_label' => 'จัดการตำแหน่ง'],
            ['name' => 'positions.edit',   'description' => 'แก้ไขตำแหน่ง',      'group' => 'positions', 'group_label' => 'จัดการตำแหน่ง'],
            ['name' => 'positions.delete', 'description' => 'ลบตำแหน่ง',         'group' => 'positions', 'group_label' => 'จัดการตำแหน่ง'],
            // จัดการพนักงาน
            ['name' => 'employees.view',   'description' => 'ดูรายการพนักงาน',   'group' => 'employees', 'group_label' => 'จัดการพนักงาน'],
            ['name' => 'employees.create', 'description' => 'เพิ่มพนักงาน',      'group' => 'employees', 'group_label' => 'จัดการพนักงาน'],
            ['name' => 'employees.edit',   'description' => 'แก้ไขพนักงาน',      'group' => 'employees', 'group_label' => 'จัดการพนักงาน'],
            ['name' => 'employees.delete', 'description' => 'ลบพนักงาน',         'group' => 'employees', 'group_label' => 'จัดการพนักงาน'],

            // จัดการวันหยุดนักขัตฤกษ์
            ['name' => 'public_holidays.view',   'description' => 'ดูรายการวันหยุดนักขัตฤกษ์',   'group' => 'public_holidays', 'group_label' => 'จัดการวันหยุดนักขัตฤกษ์'],
            ['name' => 'public_holidays.create', 'description' => 'เพิ่มวันหยุดนักขัตฤกษ์',      'group' => 'public_holidays', 'group_label' => 'จัดการวันหยุดนักขัตฤกษ์'],
            ['name' => 'public_holidays.edit',   'description' => 'แก้ไขวันหยุดนักขัตฤกษ์',      'group' => 'public_holidays', 'group_label' => 'จัดการวันหยุดนักขัตฤกษ์'],
            ['name' => 'public_holidays.delete', 'description' => 'ลบวันหยุดนักขัตฤกษ์',         'group' => 'public_holidays', 'group_label' => 'จัดการวันหยุดนักขัตฤกษ์'],

            // จัดการประเภทการลา
            ['name' => 'leave_types.view',   'description' => 'ดูรายการประเภทการลา',   'group' => 'leave_types', 'group_label' => 'จัดการประเภทการลา'],
            ['name' => 'leave_types.create', 'description' => 'เพิ่มประเภทการลา',      'group' => 'leave_types', 'group_label' => 'จัดการประเภทการลา'],
            ['name' => 'leave_types.edit',   'description' => 'แก้ไขประเภทการลา',      'group' => 'leave_types', 'group_label' => 'จัดการประเภทการลา'],
            ['name' => 'leave_types.delete', 'description' => 'ลบประเภทการลา',         'group' => 'leave_types', 'group_label' => 'จัดการประเภทการลา'],

            // จัดการการแจ้งลา
            ['name' => 'leave_days.view',   'description' => 'ดูรายการแจ้งลา',   'group' => 'leave_days', 'group_label' => 'จัดการการแจ้งลา'],
            ['name' => 'leave_days.create', 'description' => 'เพิ่มการแจ้งลา',    'group' => 'leave_days', 'group_label' => 'จัดการการแจ้งลา'],
            ['name' => 'leave_days.edit',   'description' => 'แก้ไขการแจ้งลา',    'group' => 'leave_days', 'group_label' => 'จัดการการแจ้งลา'],
            ['name' => 'leave_days.delete', 'description' => 'ลบการแจ้งลา',        'group' => 'leave_days', 'group_label' => 'จัดการการแจ้งลา'],

            // จัดการลูกค้า
            ['name' => 'customers.view',   'description' => 'ดูรายการลูกค้า',   'group' => 'customers', 'group_label' => 'จัดการลูกค้า'],
            ['name' => 'customers.create', 'description' => 'เพิ่มลูกค้า',       'group' => 'customers', 'group_label' => 'จัดการลูกค้า'],
            ['name' => 'customers.edit',   'description' => 'แก้ไขลูกค้า',       'group' => 'customers', 'group_label' => 'จัดการลูกค้า'],
            ['name' => 'customers.delete', 'description' => 'ลบลูกค้า',           'group' => 'customers', 'group_label' => 'จัดการลูกค้า'],

            // จัดการที่พัก/ทรัพย์สินลูกค้า
            ['name' => 'customer_properties.view',   'description' => 'ดูทรัพย์สินลูกค้า',   'group' => 'customer_properties', 'group_label' => 'จัดการทรัพย์สินลูกค้า'],
            ['name' => 'customer_properties.create', 'description' => 'เพิ่มทรัพย์สินลูกค้า', 'group' => 'customer_properties', 'group_label' => 'จัดการทรัพย์สินลูกค้า'],
            ['name' => 'customer_properties.edit',   'description' => 'แก้ไขทรัพย์สินลูกค้า', 'group' => 'customer_properties', 'group_label' => 'จัดการทรัพย์สินลูกค้า'],
            ['name' => 'customer_properties.delete', 'description' => 'ลบทรัพย์สินลูกค้า',   'group' => 'customer_properties', 'group_label' => 'จัดการทรัพย์สินลูกค้า'],

            // จัดการสัญญาจ้างลูกค้า
            ['name' => 'customer_contracts.view',   'description' => 'ดูสัญญาจ้างลูกค้า',   'group' => 'customer_contracts', 'group_label' => 'จัดการสัญญาจ้างลูกค้า'],
            ['name' => 'customer_contracts.create', 'description' => 'เพิ่มสัญญาจ้างลูกค้า', 'group' => 'customer_contracts', 'group_label' => 'จัดการสัญญาจ้างลูกค้า'],
            ['name' => 'customer_contracts.edit',   'description' => 'แก้ไขสัญญาจ้างลูกค้า', 'group' => 'customer_contracts', 'group_label' => 'จัดการสัญญาจ้างลูกค้า'],
            ['name' => 'customer_contracts.delete', 'description' => 'ลบสัญญาจ้างลูกค้า',   'group' => 'customer_contracts', 'group_label' => 'จัดการสัญญาจ้างลูกค้า'],

            // จัดการสถานที่ปฏิบัติงาน
            ['name' => 'work_assignments.view',   'description' => 'ดูสถานที่ปฏิบัติงาน',   'group' => 'work_assignments', 'group_label' => 'จัดการสถานที่ปฏิบัติงาน'],
            ['name' => 'work_assignments.create', 'description' => 'เพิ่มสถานที่ปฏิบัติงาน', 'group' => 'work_assignments', 'group_label' => 'จัดการสถานที่ปฏิบัติงาน'],
            ['name' => 'social_security_contributions.view',   'description' => 'ดูข้อมูลเงินประกันสังคม',   'group' => 'social_security_contributions', 'group_label' => 'จัดการเงินประกันสังคม'],
            ['name' => 'social_security_contributions.create', 'description' => 'เพิ่มข้อมูลเงินประกันสังคม', 'group' => 'social_security_contributions', 'group_label' => 'จัดการเงินประกันสังคม'],
            ['name' => 'social_security_contributions.edit',   'description' => 'แก้ไขข้อมูลเงินประกันสังคม', 'group' => 'social_security_contributions', 'group_label' => 'จัดการเงินประกันสังคม'],
            ['name' => 'social_security_contributions.delete', 'description' => 'ลบข้อมูลเงินประกันสังคม',   'group' => 'social_security_contributions', 'group_label' => 'จัดการเงินประกันสังคม'],

            // จัดการค่าจ่าย (รายได้พนักงาน)
            ['name' => 'income_payments.view',   'description' => 'ดูรายได้พนักงาน',   'group' => 'income_payments', 'group_label' => 'จัดการรายได้พนักงาน'],
            ['name' => 'income_payments.create', 'description' => 'เพิ่มรายได้พนักงาน', 'group' => 'income_payments', 'group_label' => 'จัดการรายได้พนักงาน'],
            ['name' => 'income_payments.edit',   'description' => 'แก้ไขรายได้พนักงาน', 'group' => 'income_payments', 'group_label' => 'จัดการรายได้พนักงาน'],
            ['name' => 'income_payments.delete', 'description' => 'ลบรายได้พนักงาน',   'group' => 'income_payments', 'group_label' => 'จัดการรายได้พนักงาน'],

            // จัดการค่าหัก (รายการหักพนักงาน)
            ['name' => 'deduction_payments.view',   'description' => 'ดูรายการหักพนักงาน',   'group' => 'deduction_payments', 'group_label' => 'จัดการค่าหัก'],
            ['name' => 'deduction_payments.create', 'description' => 'เพิ่มรายการหักพนักงาน', 'group' => 'deduction_payments', 'group_label' => 'จัดการค่าหัก'],
            ['name' => 'deduction_payments.edit',   'description' => 'แก้ไขรายการหักพนักงาน', 'group' => 'deduction_payments', 'group_label' => 'จัดการค่าหัก'],
            ['name' => 'deduction_payments.delete', 'description' => 'ลบรายการหักพนักงาน',   'group' => 'deduction_payments', 'group_label' => 'จัดการค่าหัก'],

            // จัดการกลุ่มพนักงาน
            ['name' => 'group_employees.view',   'description' => 'ดูกลุ่มพนักงาน',   'group' => 'group_employees', 'group_label' => 'จัดการกลุ่มพนักงาน'],
            ['name' => 'group_employees.create', 'description' => 'เพิ่มกลุ่มพนักงาน', 'group' => 'group_employees', 'group_label' => 'จัดการกลุ่มพนักงาน'],
            ['name' => 'group_employees.edit',   'description' => 'แก้ไขกลุ่มพนักงาน', 'group' => 'group_employees', 'group_label' => 'จัดการกลุ่มพนักงาน'],
            ['name' => 'group_employees.delete', 'description' => 'ลบกลุ่มพนักงาน',   'group' => 'group_employees', 'group_label' => 'จัดการกลุ่มพนักงาน'],

            // จัดการเข้างาน
            ['name' => 'time_attendances.view',   'description' => 'ดูข้อมูลเข้างาน',   'group' => 'time_attendances', 'group_label' => 'จัดการเข้างาน'],
            ['name' => 'time_attendances.create', 'description' => 'เพิ่มข้อมูลเข้างาน', 'group' => 'time_attendances', 'group_label' => 'จัดการเข้างาน'],
            ['name' => 'time_attendances.edit',   'description' => 'แก้ไขข้อมูลเข้างาน', 'group' => 'time_attendances', 'group_label' => 'จัดการเข้างาน'],
            ['name' => 'time_attendances.delete', 'description' => 'ลบข้อมูลเข้างาน',   'group' => 'time_attendances', 'group_label' => 'จัดการเข้างาน'],

            // จัดการหมวดหมู่รายรับ-รายจ่าย
            ['name' => 'income_expense_categories.view',   'description' => 'ดูหมวดหมู่รายรับ-รายจ่าย',   'group' => 'income_expense_categories', 'group_label' => 'จัดการหมวดหมู่รายรับ-รายจ่าย'],
            ['name' => 'income_expense_categories.create', 'description' => 'เพิ่มหมวดหมู่รายรับ-รายจ่าย', 'group' => 'income_expense_categories', 'group_label' => 'จัดการหมวดหมู่รายรับ-รายจ่าย'],
            ['name' => 'income_expense_categories.edit',   'description' => 'แก้ไขหมวดหมู่รายรับ-รายจ่าย', 'group' => 'income_expense_categories', 'group_label' => 'จัดการหมวดหมู่รายรับ-รายจ่าย'],
            ['name' => 'income_expense_categories.delete', 'description' => 'ลบหมวดหมู่รายรับ-รายจ่าย',   'group' => 'income_expense_categories', 'group_label' => 'จัดการหมวดหมู่รายรับ-รายจ่าย'],

            // จัดการรายรับ
            ['name' => 'incomes.view',   'description' => 'ดูรายรับ',   'group' => 'incomes', 'group_label' => 'จัดการรายรับ'],
            ['name' => 'incomes.create', 'description' => 'เพิ่มรายรับ', 'group' => 'incomes', 'group_label' => 'จัดการรายรับ'],
            ['name' => 'incomes.edit',   'description' => 'แก้ไขรายรับ', 'group' => 'incomes', 'group_label' => 'จัดการรายรับ'],
            ['name' => 'incomes.delete', 'description' => 'ลบรายรับ',   'group' => 'incomes', 'group_label' => 'จัดการรายรับ'],

            // จัดการรายจ่าย
            ['name' => 'expenses.view',   'description' => 'ดูรายจ่าย',   'group' => 'expenses', 'group_label' => 'จัดการรายจ่าย'],
            ['name' => 'expenses.create', 'description' => 'เพิ่มรายจ่าย', 'group' => 'expenses', 'group_label' => 'จัดการรายจ่าย'],
            ['name' => 'expenses.edit',   'description' => 'แก้ไขรายจ่าย', 'group' => 'expenses', 'group_label' => 'จัดการรายจ่าย'],
            ['name' => 'expenses.delete', 'description' => 'ลบรายจ่าย',   'group' => 'expenses', 'group_label' => 'จัดการรายจ่าย'],

            // จัดการสลิปเงินเดือน
            ['name' => 'pay_slips.view',   'description' => 'ดูสลิปเงินเดือน',   'group' => 'pay_slips', 'group_label' => 'จัดการสลิปเงินเดือน'],
            ['name' => 'pay_slips.create', 'description' => 'เพิ่มสลิปเงินเดือน', 'group' => 'pay_slips', 'group_label' => 'จัดการสลิปเงินเดือน'],
            ['name' => 'pay_slips.edit',   'description' => 'แก้ไขสลิปเงินเดือน', 'group' => 'pay_slips', 'group_label' => 'จัดการสลิปเงินเดือน'],
            ['name' => 'pay_slips.delete', 'description' => 'ลบสลิปเงินเดือน',   'group' => 'pay_slips', 'group_label' => 'จัดการสลิปเงินเดือน'],

            // จัดการเงินประกันสังคม
            ['name' => 'social_security_contributions.view',   'description' => 'ดูข้อมูลเงินประกันสังคม',   'group' => 'social_security_contributions', 'group_label' => 'จัดการเงินประกันสังคม'],
            ['name' => 'social_security_contributions.create', 'description' => 'เพิ่มข้อมูลเงินประกันสังคม', 'group' => 'social_security_contributions', 'group_label' => 'จัดการเงินประกันสังคม'],
            ['name' => 'social_security_contributions.edit',   'description' => 'แก้ไขข้อมูลเงินประกันสังคม', 'group' => 'social_security_contributions', 'group_label' => 'จัดการเงินประกันสังคม'],
            ['name' => 'social_security_contributions.delete', 'description' => 'ลบข้อมูลเงินประกันสังคม',   'group' => 'social_security_contributions', 'group_label' => 'จัดการเงินประกันสังคม'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['name' => $permission['name'], 'guard_name' => 'web'],
                $permission,
            );
        }

        // ── Roles ──

        $developer = Role::updateOrCreate(
            ['name' => 'developer', 'guard_name' => 'web'],
            ['description' => 'ผู้พัฒนาระบบ'],
        );
        // developer ไม่ต้อง assign permissions — bypass ผ่าน Gate::before

        $superadmin = Role::updateOrCreate(
            ['name' => 'superadmin', 'guard_name' => 'web'],
            ['description' => 'เจ้าของระบบ'],
        );
        $superadmin->syncPermissions(
            Permission::where('group', '!=', 'permissions')->get()
        );

        $admin = Role::updateOrCreate(
            ['name' => 'admin', 'guard_name' => 'web'],
            ['description' => 'ผู้ดูแลระบบ'],
        );
        $admin->syncPermissions([
            'dashboard.view',
            'users.view',
            'users.create',
        ]);

        $user = Role::updateOrCreate(
            ['name' => 'user', 'guard_name' => 'web'],
            ['description' => 'ผู้ใช้งานทั่วไป'],
        );
        $user->syncPermissions([
            'dashboard.view',
        ]);
    }
}
