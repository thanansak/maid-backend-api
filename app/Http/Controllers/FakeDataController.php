<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerProperty;
use App\Models\Employee;
use App\Models\GroupEmployee;
use App\Models\WorkAssignment;
use App\Models\Prefix;
use App\Models\Gender;
use App\Models\Position;
use App\Models\EducationLevel;
use Illuminate\Http\JsonResponse;

class FakeDataController extends Controller
{
    // ── Thai Names Pool ──────────────────────────────────
    private const FIRST_NAMES = [
        'สมชาย', 'สมหญิง', 'มานะ', 'มานี', 'วิชัย',
        'สุดา', 'ประยุทธ์', 'กมลา', 'ณัฐพล', 'พิมพา',
        'อนุชา', 'ศิริพร', 'ธนากร', 'จันทร์จิรา', 'ภาคิน',
        'ปรียา', 'กิตติ', 'สุกัญญา', 'วรรณา', 'เกียรติศักดิ์',
        'วิทยา', 'นิภา', 'ชัยวัฒน์', 'รัตนา', 'อภิชาติ',
        'สายฝน', 'ปราโมทย์', 'จุฑาทิพย์', 'พงศกร', 'นันทนา',
        'อัครพล', 'สุวรรณี', 'ธนวัฒน์', 'ปิยะดา', 'กฤษดา',
        'ลัดดา', 'สราวุธ', 'อรทัย', 'ธีรพงศ์', 'มณีรัตน์',
        'วีรชัย', 'ขนิษฐา', 'พิษณุ', 'องอาจ', 'บุษบา',
        'สมบัติ', 'จำปา', 'วิษณุ', 'แก้วตา', 'ชาตรี',
    ];

    private const LAST_NAMES = [
        'ใจดี', 'รักสกุล', 'มีสุข', 'ทองคำ', 'แสนสุข',
        'ดีใจ', 'สุขสันต์', 'วงศ์สกุล', 'พลเดช', 'ศรีสุข',
        'สมบูรณ์', 'แก้วใส', 'ชัยวัฒน์', 'บุญมา', 'เจริญผล',
        'ศรีวิลัย', 'ปัญญาดี', 'ทรัพย์มาก', 'ยิ้มแย้ม', 'ชื่นชม',
        'รุ่งเรือง', 'สว่างจิต', 'ดวงดี', 'อารีย์', 'บุญเรือง',
        'ทวีสุข', 'วัฒนศิริ', 'เพียรดี', 'ประเสริฐ', 'เฟื่องฟู',
    ];

    private const NICKNAMES = [
        'น้อย', 'แก้ว', 'ตุ้ม', 'หนึ่ง', 'ปุ้ย',
        'เอ', 'บี', 'ก้อย', 'ป้อม', 'ต้น',
        'มด', 'ปลา', 'ฟ้า', 'แอน', 'นก',
        'เอ็ม', 'เจ', 'โอ', 'พี', 'กิ๊ก',
    ];

    private const PROJECT_NAMES = [
        'โครงการบ้านสวนริมน้ำ', 'คอนโด เดอะ ไลน์ สุขุมวิท',
        'หมู่บ้านพฤกษา ประชาอุทิศ', 'ออฟฟิศ ทาวเวอร์ สีลม',
        'โครงการ ลุมพินี วิลล์', 'อาคาร สยามพาร์ค',
        'หมู่บ้าน เพอร์เฟค พาร์ค', 'คอนโด ไอดีโอ รัชดา',
        'โครงการ ศุภาลัย ปาร์ค', 'อาคาร เอ็มไพร์ ทาวเวอร์',
        'หมู่บ้าน แกรนด์ บางกอก', 'คอนโด แอสปาย สาทร',
        'โครงการ เดอะ ฟอเรสเทียส์', 'อาคาร ซีพี ทาวเวอร์',
        'หมู่บ้าน บ้านกลางเมือง', 'คอนโด ดิ เอส สุขุมวิท',
    ];

    private const PROVINCES = ['กรุงเทพมหานคร', 'นนทบุรี', 'ปทุมธานี', 'สมุทรปราการ'];
    private const DISTRICTS = ['เมือง', 'บางกะปิ', 'ลาดพร้าว', 'จตุจักร', 'บางซื่อ'];
    private const SUB_DISTRICTS = ['คลองตัน', 'หัวหมาก', 'บางกะปิ', 'ลาดยาว', 'จอมพล'];

    /**
     * GET /api/seed-fake-data
     * สร้าง fake data ครบ flow ต่อการเรียก 1 ครั้ง (**ไม่ซ้ำ**)
     */
    public function seed(): JsonResponse
    {
        $counts = [
            'customers'        => 0,
            'properties'       => 0,
            'work_assignments' => 0,
            'employees'        => 0,
            'group_employees'  => 0,
        ];

        // ── Existing data: ดึงชื่อที่มีอยู่แล้ว ─────────────
        $existingEmployeeNames = Employee::all(['first_name', 'last_name'])
            ->map(fn ($e) => $e->first_name . ' ' . $e->last_name)
            ->toArray();

        $existingCustomerNames = Customer::all(['first_name', 'last_name'])
            ->map(fn ($c) => $c->first_name . ' ' . $c->last_name)
            ->toArray();

        $existingProjectNames = CustomerProperty::pluck('project_name')->toArray();

        // ── 1) Customers (2 คน — ชื่อไม่ซ้ำ) ─────────────
        $customers = [];
        $newCustomerNames = $this->generateUniqueFullNames(2, $existingCustomerNames);
        foreach ($newCustomerNames as $name) {
            $customers[] = Customer::create([
                'first_name'   => $name['first'],
                'last_name'    => $name['last'],
                'nickname'     => $this->pick(self::NICKNAMES),
                'phone_number' => $this->fakePhone(),
                'line_id'      => 'line_' . strtolower($this->pick(self::NICKNAMES)) . rand(10, 99),
            ]);
            $counts['customers']++;
        }

        // ── 2) CustomerProperties (3 โครงการ — ชื่อไม่ซ้ำ) ─
        $properties = [];
        $availableProjects = array_diff(self::PROJECT_NAMES, $existingProjectNames);
        if (count($availableProjects) < 3) {
            // ถ้าชื่อโครงการหมด → ต่อเลขให้ไม่ซ้ำ
            $counter = count($existingProjectNames) + 1;
            while (count($availableProjects) < 3) {
                $base = self::PROJECT_NAMES[array_rand(self::PROJECT_NAMES)];
                $candidate = $base . ' #' . $counter;
                if (!in_array($candidate, $existingProjectNames) && !in_array($candidate, $availableProjects)) {
                    $availableProjects[] = $candidate;
                }
                $counter++;
            }
        }
        $projectNames = array_values(array_slice($availableProjects, 0, 3));

        foreach ($projectNames as $idx => $name) {
            $properties[] = CustomerProperty::create([
                'project_name'  => $name,
                'house_no'      => rand(1, 999) . '/' . rand(1, 50),
                'province'      => $this->pick(self::PROVINCES),
                'district'      => $this->pick(self::DISTRICTS),
                'sub_district'  => $this->pick(self::SUB_DISTRICTS),
                'zip_code'      => (string) rand(10100, 10900),
                'customer_id'   => $customers[$idx % 2]->id,
            ]);
            $counts['properties']++;
        }

        // ── 3) WorkAssignments (3 สถานที่) ────────────────
        $workAssignments = [];
        foreach ($properties as $prop) {
            $workAssignments[] = WorkAssignment::create([
                'supervisor_wage' => rand(400, 600),
                'employee_wage'   => rand(300, 450),
                'headcount'       => rand(3, 8),
                'property_id'     => $prop->id,
            ]);
            $counts['work_assignments']++;
        }

        // ── 4) FK references ──────────────────────────────
        $prefixId   = Prefix::value('id');
        $genderId   = Gender::value('id');
        $positionId = Position::value('id');
        $eduId      = EducationLevel::value('id');

        // ── 5) Employees (10 คน — ชื่อไม่ซ้ำ) ────────────
        $employees = [];
        $newEmployeeNames = $this->generateUniqueFullNames(10, $existingEmployeeNames);
        foreach ($newEmployeeNames as $name) {
            $employees[] = Employee::create([
                'first_name'                     => $name['first'],
                'last_name'                      => $name['last'],
                'nickname'                       => $this->pick(self::NICKNAMES),
                'birthday'                       => now()->subYears(rand(22, 55))->subDays(rand(0, 365))->toDateString(),
                'phone_number'                   => $this->fakePhone(),
                'citizen_id'                     => $this->fakeCitizenId(),
                'type'                           => $this->pick(['permanent', 'temporary', 'reserve']),
                'social_security_fund'           => (bool) rand(0, 1),
                'emergency_contact_name'         => $this->pick(self::FIRST_NAMES) . ' ' . $this->pick(self::LAST_NAMES),
                'emergency_phone_number'         => $this->fakePhone(),
                'emergency_contact_relationship' => $this->pick(['พ่อ', 'แม่', 'พี่', 'น้อง', 'สามี', 'ภรรยา']),
                'prefix_id'                      => $prefixId,
                'gender_id'                      => $genderId,
                'position_id'                    => $positionId,
                'education_level_id'             => $eduId,
                'publish'                        => true,
            ]);
            $counts['employees']++;
        }

        // ── 6) GroupEmployees (10 คน → round-robin work assignment) ─
        foreach ($employees as $idx => $emp) {
            $wa = $workAssignments[$idx % count($workAssignments)];
            GroupEmployee::create([
                'work_assignment_id' => $wa->id,
                'employee_id'       => $emp->id,
            ]);
            $counts['group_employees']++;
        }

        return response()->json([
            'message' => '✅ สร้างข้อมูลจำลองเรียบร้อย (ไม่ซ้ำ)',
            'created' => $counts,
        ]);
    }

    // ── Helpers ───────────────────────────────────────────

    /**
     * สร้างชื่อ-นามสกุลที่ไม่ซ้ำกับที่มีอยู่แล้ว
     */
    private function generateUniqueFullNames(int $count, array $existing): array
    {
        $results = [];
        $attempts = 0;
        $maxAttempts = $count * 50; // ป้องกัน infinite loop

        while (count($results) < $count && $attempts < $maxAttempts) {
            $first = $this->pick(self::FIRST_NAMES);
            $last  = $this->pick(self::LAST_NAMES);
            $full  = $first . ' ' . $last;

            if (!in_array($full, $existing) && !in_array($full, array_map(fn ($r) => $r['first'] . ' ' . $r['last'], $results))) {
                $results[] = ['first' => $first, 'last' => $last];
            }
            $attempts++;
        }

        // ถ้าชื่อใน pool หมด → ต่อเลขให้ไม่ซ้ำ
        $counter = 1;
        while (count($results) < $count) {
            $first = $this->pick(self::FIRST_NAMES);
            $last  = $this->pick(self::LAST_NAMES) . $counter;
            $results[] = ['first' => $first, 'last' => $last];
            $counter++;
        }

        return $results;
    }

    private function pick(array $arr): mixed
    {
        return $arr[array_rand($arr)];
    }

    private function fakePhone(): string
    {
        return '0' . rand(6, 9) . str_pad((string) rand(0, 99999999), 8, '0', STR_PAD_LEFT);
    }

    private function fakeCitizenId(): string
    {
        return str_pad((string) rand(1000000000000, 9999999999999), 13, '0', STR_PAD_LEFT);
    }
}
