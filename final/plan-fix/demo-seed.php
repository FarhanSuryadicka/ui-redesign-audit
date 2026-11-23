<?php
// Data demo LOKAL untuk audit visual. Dijalankan lewat: php artisan tinker --execute='require "<path ini>";'
// Hanya menulis ke database SQLite lokal. Tidak mengubah file repo.

use App\Models\{Announcement, Attendance, AttendanceCorrection, Company, Department, Employee, EmployeeSalary, LeaveQuota, LeaveRequest, Overtime, Payroll, PayrollDetail, PayrollPeriod, Position, Reimbursement, Role, User};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

Model::unguard();
mt_srand(42);

if (Employee::where('email', 'hrd@demo.local')->exists()) {
    echo "Sudah di-seed, lewati.\n";
    return;
}

$company = Company::first();
$cid = $company->id;
$today = Carbon::today();
$pw = Hash::make('password');

// Karyawan mobile bawaan repo (employee@aranus.co)
(new Database\Seeders\MobileEmployeeSeeder())->run();
$arya = Employee::where('email', 'employee@aranus.co')->first();

$pos = fn (string $n) => Position::where('name', $n)->first();
$dept = fn (string $n) => Department::where('name', $n)->first();

$mkEmp = function (string $name, string $email, string $dName, string $posName, string $type = 'permanent', array $extra = []) use ($cid, $dept, $pos) {
    static $n = 100;
    $n++;
    $p = $pos($posName);
    return Employee::create(array_merge([
        'company_id' => $cid,
        'employee_code' => 'EMP-'.$n,
        'name' => $name,
        'email' => $email,
        'phone' => '08'.mt_rand(11, 99).mt_rand(1000000, 9999999),
        'department_id' => $dept($dName)->id,
        'position_id' => $p->id,
        'join_date' => Carbon::today()->subDays(mt_rand(60, 1100))->toDateString(),
        'employment_type' => $type,
        'status' => 'active',
        'photo_version' => 1,
        'leave_balance_minutes' => 12 * 480,
        'bank_name' => 'BCA',
        'bank_account_number' => (string) mt_rand(1000000000, 9999999999),
        'bank_account_holder' => $name,
        'gender' => mt_rand(0, 1) ? 'male' : 'female',
    ], $extra));
};

$roleId = fn (string $r) => Role::where('name', $r)->value('id');
$mkUser = function (string $name, string $email, string $role, ?Employee $e = null, array $extra = []) use ($pw, $roleId, $cid) {
    return User::create(array_merge([
        'company_id' => $cid, 'role_id' => $roleId($role), 'employee_id' => $e?->id,
        'name' => $name, 'email' => $email, 'password' => $pw, 'status' => 'active',
        'email_verified_at' => now(),
    ], $extra));
};

// --- Pimpinan & approver ---
$siti = $mkEmp('Siti Nurhaliza', 'hrd@demo.local', 'Management', 'General Manager');
$hendra = $mkEmp('Hendra Wijaya', 'ceo@demo.local', 'Management', 'General Manager');
$budi = $mkEmp('Budi Santoso', 'rdleader@demo.local', 'Technology', 'R&D Software Engineering Leader');
$mkUser('Siti Nurhaliza', 'hrd@demo.local', 'manager_hrd', $siti);
$mkUser('Hendra Wijaya', 'ceo@demo.local', 'ceo', $hendra);
$mkUser('Budi Santoso', 'rdleader@demo.local', 'rd_leader', $budi);
$mkUser('Chen Wei-Lin', 'taiwan@demo.local', 'taiwan_account', null, ['timezone' => 'Asia/Taipei', 'locale' => 'en']);
$mkUser('Admin Demo', 'companyadmin@demo.local', 'company_admin', null);
Employee::where('id', $arya->id)->update(['company_id' => $cid, 'direct_manager_id' => $budi->id, 'leave_balance_minutes' => 12 * 480, 'bank_name' => 'BCA', 'bank_account_number' => '1234567890', 'bank_account_holder' => $arya->name]);
User::where('email', 'employee@aranus.co')->update(['company_id' => $cid]);

// --- Karyawan lain ---
$rows = [
    ['Dimas Pratama', 'Technology', 'Software Engineer', 'permanent'],
    ['Putri Ayuningtyas', 'Marketting', 'Marketting', 'permanent'],
    ['Ahmad Fauzi', 'Technology', 'Embedded System Engineer', 'permanent'],
    ['Nadia Rahmawati', 'Marketting', 'Content Creator', 'permanent'],
    ['Eko Saputra', 'Operational', 'Teknisi', 'contract'],
    ['Maya Anggraini', 'Technology', 'Software Engineer', 'permanent'],
    ['Rina Kartika', 'Marketting', 'Head of Marketing Division', 'permanent'],
    ['Sri Wahyuni', 'Operational', 'Head of Technician Division', 'permanent'],
    ['Bayu Aditya', 'Operational', 'Teknisi', 'contract'],
    ['Galih Ramadhan', 'Technology', 'Software Engineer', 'internship'],
    ['Fajar Nugroho', 'Technology', 'Head of Embedded Division', 'permanent'],
    ['Lestari Dewi', 'Technology', 'Software Engineer', 'permanent'],
    ['Rizky Maulana', 'Operational', 'Teknisi', 'contract'],
    ['Anisa Putri', 'Marketting', 'Content Creator', 'internship'],
    ['Yoga Pranata', 'Technology', 'Embedded System Engineer', 'permanent'],
    ['Wulan Sari', 'Technology', 'Software Engineer', 'contract'],
    ['Hadi Kurniawan', 'Operational', 'Teknisi', 'permanent'],
    ['Intan Permata', 'Marketting', 'Marketting', 'permanent'],
    ['Teguh Prasetyo', 'Technology', 'Head of External Division', 'permanent'],
    ['Citra Lestari', 'Technology', 'Software Engineer', 'internship'],
    ['Doni Setiawan', 'Operational', 'Teknisi', 'contract'],
];
$emps = collect([$siti, $hendra, $budi, $arya]);
foreach ($rows as [$name, $d, $p, $t]) {
    $extra = ['direct_manager_id' => $d === 'Technology' ? $budi->id : $siti->id];
    if ($name === 'Bayu Aditya') $extra['contract_end_date'] = $today->copy()->addDays(3)->toDateString();
    if ($name === 'Galih Ramadhan') $extra['probation_end_date'] = $today->copy()->addDays(8)->toDateString();
    if ($name === 'Anisa Putri') $extra['probation_end_date'] = $today->copy()->addDays(12)->toDateString();
    $emps->push($mkEmp($name, Str::slug($name, '.').'@demo.local', $d, $p, $t, $extra));
}
Employee::query()->update(['company_id' => $cid]);
Position::withoutGlobalScopes()->whereNull('company_id')->update(['company_id' => $cid]);
Department::withoutGlobalScopes()->whereNull('company_id')->update(['company_id' => $cid]);

foreach ($emps as $e) {
    EmployeeSalary::create(['employee_id' => $e->id, 'basic_salary' => mt_rand(55, 130) * 100000, 'fixed_allowance' => 1000000, 'variable_allowance' => 500000, 'fixed_deduction' => 0, 'effective_date' => $today->copy()->startOfYear()->toDateString()]);
    LeaveQuota::create(['employee_id' => $e->id, 'year' => $today->year, 'initial_quota' => 12, 'adjustment_days' => 0]);
}

// Karyawan yang dipakai untuk akun login sendiri tidak ikut kena cuti/absen acak
$eko = $emps->firstWhere('name', 'Eko Saputra');

// --- Absensi 25 hari kerja terakhir ---
$days = collect();
for ($i = 0; $days->count() < 25; $i++) {
    $d = $today->copy()->subDays($i);
    if ($d->isWeekday()) $days->push($d);
}
foreach ($emps as $e) {
    foreach ($days as $d) {
        $isToday = $d->isSameDay($today);
        if ($e->id === $eko->id && $isToday) continue; // Eko cuti hari ini
        if (! $isToday && mt_rand(1, 40) === 1) continue; // sesekali tidak hadir
        $late = mt_rand(1, 6) === 1;
        $inMin = $late ? mt_rand(10, 55) : mt_rand(-20, 5);
        $in = $d->copy()->setTime(9, 0)->addMinutes($inMin);
        $checkedOut = ! ($isToday);
        if ($e->id === $arya->id && $isToday) { $in = $d->copy()->setTime(8, 55); $late = false; }
        Attendance::create([
            'company_id' => $cid, 'employee_id' => $e->id, 'attendance_date' => $d->toDateString(),
            'check_in' => $in, 'check_out' => $checkedOut ? $d->copy()->setTime(17, mt_rand(0, 40)) : null,
            'recorded_at' => $in, 'type' => 'check_in',
            'latitude' => -3.7928 + mt_rand(-20, 20) / 100000, 'longitude' => 102.2608 + mt_rand(-20, 20) / 100000,
            'location_status' => 'verified', 'face_status' => 'verified', 'wifi_verified' => true,
            'office_distance_meters' => mt_rand(3, 60), 'location_accuracy' => mt_rand(5, 15),
            'face_score' => mt_rand(80, 93) / 100,
            'late_minutes' => $late ? $inMin : 0, 'late_status' => $late ? 'late' : 'on_time',
            'review_status' => ($isToday && $late && mt_rand(0, 1)) ? 'pending' : null,
            'review_reason' => null,
        ]);
    }
}

// --- Cuti ---
$mkLeave = fn (Employee $e, string $type, int $s, int $len, string $status, array $x = []) => LeaveRequest::create(array_merge([
    'company_id' => $cid, 'employee_id' => $e->id, 'leave_type' => $type,
    'start_date' => $today->copy()->addDays($s)->toDateString(), 'end_date' => $today->copy()->addDays($s + $len - 1)->toDateString(),
    'reason' => 'Keperluan keluarga', 'status' => $status, 'sync_status' => 'synced',
], $x));
$mkLeave($eko, 'Cuti Tahunan', -2, 5, 'approved', ['approved_by' => $siti->id, 'approved_at' => now()->subDays(4)]);
foreach (['Dimas Pratama', 'Putri Ayuningtyas', 'Ahmad Fauzi', 'Maya Anggraini', 'Rina Kartika', 'Lestari Dewi'] as $i => $n) {
    $mkLeave($emps->firstWhere('name', $n), $i % 3 === 2 ? 'Cuti Sakit' : 'Cuti Tahunan', 3 + $i, 2, 'pending');
}
$mkLeave($arya, 'Cuti Tahunan', 20, 3, 'pending', ['reason' => 'Liburan akhir tahun']);
$mkLeave($arya, 'Cuti Tahunan', -40, 2, 'approved', ['approved_by' => $siti->id, 'approved_at' => now()->subDays(45)]);
$mkLeave($arya, 'Cuti Sakit', -15, 1, 'rejected', ['rejection_reason' => 'Surat dokter belum dilampirkan', 'approved_by' => $siti->id, 'approved_at' => now()->subDays(14)]);
$mkLeave($emps->firstWhere('name', 'Nadia Rahmawati'), 'Cuti Tahunan', 8, 2, 'cancelled');

// --- Lembur ---
$mkOt = function (Employee $e, int $dayOffset, string $s, string $en, float $h, string $status, array $x = []) use ($cid) {
    return Overtime::create(array_merge([
        'company_id' => $cid, 'employee_id' => $e->id, 'overtime_date' => Carbon::today()->addDays($dayOffset)->toDateString(),
        'start_time' => $s, 'end_time' => $en, 'duration' => $h, 'reason' => 'Penyelesaian rilis fitur',
        'status' => $status, 'hourly_rate' => 40000, 'estimated_pay' => $h * 40000 * 1.5,
    ], $x));
};
foreach (['Dimas Pratama', 'Maya Anggraini', 'Lestari Dewi', 'Yoga Pranata'] as $n) $mkOt($emps->firstWhere('name', $n), -1, '18:00', '21:00', 3, 'pending');
$mkOt($arya, -6, '18:00', '20:30', 2.5, 'approved', ['approved_by' => $siti->id, 'approved_at' => now()->subDays(5)]);
$mkOt($arya, -12, '18:00', '19:00', 1, 'rejected', ['rejection_reason' => 'Tidak ada tugas mendesak', 'approved_by' => $siti->id, 'approved_at' => now()->subDays(11)]);
$mkOt($arya, 2, '18:00', '21:00', 3, 'pending');

// --- Koreksi absen ---
foreach (['Putri Ayuningtyas', 'Eko Saputra'] as $n) {
    $e = $emps->firstWhere('name', $n);
    AttendanceCorrection::create(['company_id' => $cid, 'employee_id' => $e->id, 'attendance_date' => $today->copy()->subDays(3)->toDateString(),
        'requested_check_in' => $today->copy()->subDays(3)->setTime(8, 55), 'requested_check_out' => $today->copy()->subDays(3)->setTime(17, 10),
        'reason' => 'Lupa absen karena sinyal buruk di lokasi proyek', 'status' => 'pending', 'submitted_by' => null]);
}

// --- Reimburse & pengajuan ke pusat ---
(new Database\Seeders\ReimbursementSeeder())->run();
Reimbursement::query()->whereNull('company_id')->update(['company_id' => $cid]);
$stages = [['pending_lead', 'Laptop pengembangan', 18500000, 'Dimas Pratama'], ['pending_gm', 'Osiloskop digital', 7800000, 'Ahmad Fauzi'], ['pending_ceo', 'Server uji coba', 24000000, 'Maya Anggraini'], ['pending_taiwan', 'Lisensi perangkat lunak CAD', 15200000, 'Fajar Nugroho']];
foreach ($stages as $i => [$st, $purpose, $amt, $who]) {
    $e = $emps->firstWhere('name', $who);
    $r = Reimbursement::create(['company_id' => $cid, 'reimbursement_number' => 'REQ-2026-1'.($i + 10), 'type' => 'central_request', 'employee_id' => $e->id,
        'purpose' => $purpose, 'total_amount' => $amt, 'payment_method' => 'transfer', 'bank_name' => 'BCA', 'account_name' => $e->name,
        'account_number' => '1234567890', 'status' => $st, 'created_at' => now()->subDays($i + 1), 'category' => 'equipment']);
    $r->items()->create(['line_no' => 1, 'description' => $purpose, 'quantity' => 1, 'unit_price' => $amt, 'subtotal' => $amt, 'item_kind' => 'goods']);
}
$r = Reimbursement::create(['company_id' => $cid, 'reimbursement_number' => 'RMB-2026-200', 'type' => 'reimburse', 'employee_id' => $arya->id,
    'purpose' => 'Transport kunjungan klien', 'total_amount' => 185000, 'payment_method' => 'transfer', 'bank_name' => 'BCA', 'account_name' => $arya->name,
    'account_number' => '9988776655', 'status' => 'pending', 'category' => 'transport', 'created_at' => now()->subDays(2)]);
$r->items()->create(['line_no' => 1, 'description' => 'Taksi PP', 'quantity' => 1, 'unit_price' => 185000, 'subtotal' => 185000, 'item_kind' => 'expense']);

// --- Payroll: Oktober (dibayar) & November (draf) ---
$prevM = $today->copy()->subMonthNoOverflow();
PayrollPeriod::create(['company_id' => $cid, 'period_year' => $prevM->year, 'period_month' => $prevM->month, 'status' => 'locked', 'data_pulled_at' => now()->subDays(20), 'locked_at' => now()->subDays(18)]);
PayrollPeriod::create(['company_id' => $cid, 'period_year' => $today->year, 'period_month' => $today->month, 'status' => 'open']);
foreach ($emps as $e) {
    $sal = EmployeeSalary::where('employee_id', $e->id)->first();
    foreach ([[$prevM, 'paid'], [$today, 'draft']] as [$m, $st]) {
        $ded = (int) ($sal->basic_salary * 0.03);
        $pr = Payroll::create(['company_id' => $cid, 'employee_id' => $e->id, 'period_month' => $m->month, 'period_year' => $m->year,
            'basic_salary' => $sal->basic_salary, 'total_allowance' => $sal->fixed_allowance + $sal->variable_allowance, 'total_deduction' => $ded,
            'net_salary' => $sal->basic_salary + $sal->fixed_allowance + $sal->variable_allowance - $ded, 'status' => $st, 'working_days' => 21, 'absent_days' => 0,
            'generated_at' => $st === 'paid' ? now()->subDays(18) : null]);
        PayrollDetail::create(['payroll_id' => $pr->id, 'type' => 'allowance', 'name' => 'Tunjangan Tetap', 'amount' => $sal->fixed_allowance]);
        PayrollDetail::create(['payroll_id' => $pr->id, 'type' => 'allowance', 'name' => 'Tunjangan Transport', 'amount' => $sal->variable_allowance]);
        PayrollDetail::create(['payroll_id' => $pr->id, 'type' => 'deduction', 'name' => 'BPJS Kesehatan', 'amount' => $ded]);
    }
}

// --- Pengumuman ---
$adm = User::where('email', 'companyadmin@demo.local')->first();
foreach ([['Libur Akhir Tahun 2026', 'Kantor libur 25 Desember 2026 dan cuti bersama 24 & 26 Desember.', 'hr', 1, 0], ['Pembaruan Aplikasi Mobile', 'Mohon perbarui aplikasi HRMS ke versi terbaru dari Play Store.', 'info', 0, 0], ['Kebijakan Kerja Hybrid', 'Mulai Desember berlaku kebijakan kerja hybrid dua hari per minggu. Mohon dibaca dan dikonfirmasi.', 'policy', 0, 1]] as [$t, $c, $cat, $pin, $conf]) {
    Announcement::create(['company_id' => $cid, 'created_by' => $adm->id, 'title' => $t, 'content' => $c, 'category' => $cat, 'is_pinned' => $pin,
        'published_at' => now()->subDays(mt_rand(1, 5)), 'status' => 'published', 'send_push' => 0, 'require_read_confirmation' => $conf]);
}

echo "Selesai: ".Employee::count()." karyawan, ".User::count()." user, ".Attendance::count()." absensi, ".LeaveRequest::count()." cuti, ".Overtime::count()." lembur, ".Reimbursement::count()." reimburse/pusat, ".Payroll::count()." payroll.\n";
