<?php
// Demo data untuk audit visual. Jalankan: php seed.php <web-base-path>
$base = $argv[1];
require $base.'/vendor/autoload.php';
$app = require $base.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\{Company, Department, Position, Employee, User, Role, Attendance, AttendancePeriodLock, LeaveRequest, LeaveQuota, Overtime, Reimbursement, ReimbursementItem, ApprovalDecision, Payroll, PayrollDetail, EmployeeSalary, Announcement, UserNotification, EmployeeFace, SharedFile, SharedFileVersion};
use App\Services\{AttendancePeriodLockService, PayrollService};
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\{Hash, Storage};

Carbon::setTestNow('2026-11-26 08:20:00');
$today = Carbon::parse('2026-11-26');
$co = Company::first();
$co->update(['central_request_enabled' => true, 'code' => $co->code ?: 'PTI']);
$cid = $co->id;
$photo = fn ($n) => $n ? "http://127.0.0.1:8090/0{$n}.webp" : null;
$dept = Department::withoutGlobalScopes()->pluck('id', 'name');
Position::withoutGlobalScopes()->firstOrCreate(['name' => 'Chief Executive Officer', 'department_id' => $dept['Management']], ['company_id' => $cid, 'status' => 'active']);
$pos = Position::withoutGlobalScopes()->pluck('id', 'name');
$role = Role::pluck('id', 'name');
$pw = Hash::make('password');

$people = [
  // key, name, email, dept, position, role, photo
  ['har', 'Haryanto', 'haryanto@demo.local', 'Technology', 'Software Engineer', 'employee', 1],
  ['far', 'Farhan Suryadicka', 'farhan@demo.local', 'Technology', 'R&D Software Engineering Leader', 'rd_leader', 2],
  ['sar', 'Sari Oktavia', 'sari@demo.local', 'Management', 'General Manager', 'manager_hrd', 4],
  ['ahm', 'Ahmad Habibi', 'ahmad@demo.local', 'Management', 'Chief Executive Officer', 'ceo', 3],
  ['dim', 'Dimas Pratama', 'dimas@demo.local', 'Technology', 'Embedded System Engineer', 'employee', 5],
  ['riz', 'Rizky Maulana', 'rizky@demo.local', 'Technology', 'Software Engineer', 'employee', null],
  ['fau', 'Ahmad Fauzi', 'fauzi@demo.local', 'Technology', 'Software Engineer', 'employee', null],
  ['mar', 'Mareta Aliana', 'mareta@demo.local', 'Technology', 'Software Engineer', 'employee', 8],
  ['val', 'Valleryan Virgil', 'valleryan@demo.local', 'Technology', 'Embedded System Engineer', 'employee', 7],
  ['rin', 'Rina Hapsari', 'rina@demo.local', 'Operational', 'Teknisi', 'employee', null],
  ['put', 'Putri Ayuningtyas', 'putri@demo.local', 'Marketting', 'Content Creator', 'employee', null],
  ['may', 'Maya Anggraini', 'maya@demo.local', 'Marketting', 'Marketting', 'employee', null],
  ['bag', 'Bagas Pratomo', 'bagas@demo.local', 'Operational', 'Teknisi', 'employee', null],
  ['lin', 'Lina Marlina', 'lina@demo.local', 'Marketting', 'Marketting', 'employee', null],
  ['sel', 'Sella Anjani', 'sella@demo.local', 'Marketting', 'Marketting', 'employee', 6],
  ['azi', 'Azilzah Putri', 'azilzah@demo.local', 'Operational', 'Teknisi', 'employee', null],
  ['yog', 'Yoga Saputra', 'yoga@demo.local', 'Operational', 'Teknisi', 'employee', null],
  ['nur', 'Nurul Hidayah', 'nurul@demo.local', 'Technology', 'Software Engineer', 'employee', null],
];
$E = []; $U = [];
foreach ($people as $i => [$k, $name, $email, $d, $p, $r, $ph]) {
    $e = Employee::withoutGlobalScopes()->updateOrCreate(['email' => $email], [
        'company_id' => $cid, 'employee_code' => sprintf('PTI-%03d', 21 + $i), 'name' => $name,
        'department_id' => $dept[$d], 'position_id' => $pos[$p], 'phone' => '0812 3456 '.sprintf('%04d', 1000 + $i),
        'join_date' => '2023-03-01', 'status' => 'active', 'employment_type' => 'permanent', 'photo_path' => $photo($ph), 'photo_version' => 1,
        'address' => 'Jl. Merdeka No. '.(10 + $i).', Bengkulu', 'bank_name' => 'BCA', 'bank_account_number' => '8890'.sprintf('%06d', 120000 + $i), 'bank_account_holder' => $name,
        'default_shift_id' => 1,
    ]);
    $E[$k] = $e;
    $U[$k] = User::updateOrCreate(['email' => $email], ['company_id' => $cid, 'name' => $name, 'password' => $pw, 'role_id' => $role[$r], 'employee_id' => $e->id, 'status' => 'active']);
    LeaveQuota::updateOrCreate(['employee_id' => $e->id, 'year' => 2026], ['initial_quota' => 12, 'adjustment_days' => 0]);
    if ($k !== 'ahm') {
        EmployeeFace::updateOrCreate(['employee_id' => $e->id], ['status' => 'approved', 'consent_version' => 1, 'embeddings' => json_encode([]), 'photo_paths' => json_encode([]), 'reviewed_at' => Carbon::parse('2023-03-03')]);
    }
}

User::where('email', 'admin@aranustech.co.id')->update(['company_id' => $cid]);
$U['tw'] = User::updateOrCreate(['email' => 'taiwan@demo.local'], [
    'company_id' => $cid, 'name' => 'Chen Wei', 'password' => $pw, 'role_id' => $role['taiwan_account'], 'employee_id' => null, 'status' => 'active',
]);

Department::withoutGlobalScopes()->where('id', $dept['Technology'])->update(['head_employee_id' => $E['far']->id]);
Department::withoutGlobalScopes()->where('id', $dept['Management'])->update(['head_employee_id' => $E['ahm']->id]);
Department::withoutGlobalScopes()->whereIn('id', array_filter([$dept['Operational'] ?? null, $dept['Marketting'] ?? null]))->update(['head_employee_id' => null]);

// Riwayat absen hari kerja 2-25 Nov untuk semua karyawan aktif (sesuai cuti disetujui) + hari ini.
$att = function ($k, $date, $in, $out = null, $late = 0, $extra = []) use ($E, $cid) {
    Attendance::create(array_merge([
        'company_id' => $cid, 'employee_id' => $E[$k]->id, 'attendance_date' => $date, 'type' => 'check-in',
        'check_in' => "$date $in:00", 'check_out' => $out ? "$date $out:00" : null, 'recorded_at' => "$date $in:00",
        'latitude' => -3.8128574, 'longitude' => 102.2876062, 'location_status' => 'verified', 'face_status' => 'verified',
        'office_distance_meters' => 42, 'late_minutes' => $late, 'late_status' => $late ? 'late' : 'on_time', 'review_status' => 'approved',
    ], $extra));
};
Attendance::query()->delete();
$approvedLeaves = [
    'har' => ['2026-11-17', '2026-11-18'],
    'val' => ['2026-11-25', '2026-11-26', '2026-11-27'],
    'mar' => ['2026-11-26'],
    'fau' => ['2026-11-26'],
];
$d = Carbon::parse('2026-11-02');
while ($d->lt($today)) {
    if (! $d->isWeekend()) {
        $ds = $d->toDateString();
        foreach ($people as $i => [$k]) {
            if (in_array($ds, $approvedLeaves[$k] ?? [], true)) {
                continue;
            }
            if ($k === 'har' && $ds === '2026-11-20') {
                $att('har', $ds, '08:45', '17:12', 0, ['location_status' => 'outside_office', 'outside_office_confirmed' => 1, 'office_distance_meters' => 380, 'notes' => 'Dinas luar · PT Sinar']);
                continue;
            }
            if ($k === 'har' && $ds === '2026-11-10') {
                $att('har', $ds, '09:14', '17:18', 14);
                continue;
            }
            $offset = ($i * 7 + $d->day * 3) % 41; // 08:40..09:20
            $late = $offset > 20 ? $offset - 20 : 0;
            $in = $late > 0 ? sprintf('09:%02d', $late) : sprintf('08:%02d', 40 + $offset);
            $out = sprintf('17:%02d', ($d->day * 7 + $i * 5) % 30);
            $att($k, $ds, $in, $out, $late);
        }
    }
    $d->addDay();
}
$t = $today->toDateString();
foreach (['far' => '08:11', 'sar' => '08:05', 'dim' => '08:48', 'riz' => '08:52', 'rin' => '08:39', 'put' => '08:55', 'may' => '08:44', 'lin' => '08:50', 'nur' => '08:46', 'bag' => '08:57'] as $k => $in) {
    $att($k, $t, $in);
}
$att('sel', $t, '09:42', null, 42, ['late_reason' => 'Ban motor bocor']);
$att('azi', $t, '09:18', null, 18, ['late_reason' => 'Antar anak sekolah']);
$att('yog', $t, '09:09', null, 9);
// har & ahm belum absen hari ini.

// Cuti
LeaveRequest::query()->delete();
$lv = fn ($k, $type, $s, $e, $st, $reason, $extra = []) => LeaveRequest::create(array_merge(['company_id' => $cid, 'employee_id' => $E[$k]->id, 'leave_type' => $type, 'start_date' => $s, 'end_date' => $e, 'status' => $st, 'reason' => $reason, 'created_at' => Carbon::now()->subDays(2)], $extra));
$lv('har', 'annual', '2026-12-14', '2026-12-16', 'pending', 'Acara keluarga di Palembang');
$lv('har', 'annual', '2026-11-17', '2026-11-18', 'approved', 'Liburan keluarga', ['approved_by' => $U['sar']->id, 'approved_at' => '2026-11-12 10:00:00']);
$lv('har', 'sick', '2026-09-09', '2026-09-09', 'rejected', 'Demam', ['rejection_reason' => 'Surat dokter belum diunggah']);
$lv('val', 'annual', '2026-11-25', '2026-11-27', 'approved', 'Cuti tahunan', ['approved_by' => $U['sar']->id, 'approved_at' => '2026-11-20 09:00:00']);
$lv('mar', 'sick', '2026-11-26', '2026-11-26', 'approved', 'Sakit', ['approved_by' => $U['sar']->id, 'approved_at' => '2026-11-26 07:30:00']);
$lv('fau', 'important', '2026-11-26', '2026-11-26', 'approved', 'Urusan keluarga', ['approved_by' => $U['sar']->id, 'approved_at' => '2026-11-25 15:00:00']);
// Antrean GM (lokal)
$lv('fau', 'sick', '2026-11-30', '2026-12-01', 'pending', 'Rawat jalan, surat dokter terlampir', ['created_at' => Carbon::now()->subDays(3)]);
$lv('nur', 'annual', '2026-11-30', '2026-11-30', 'approved', 'Cuti', ['approved_by' => $U['sar']->id]);
$lv('put', 'annual', '2026-11-28', '2026-11-29', 'pending', 'Ke luar kota', ['created_at' => Carbon::now()->subDays(1)]);
$lv('dim', 'annual', '2026-12-03', '2026-12-04', 'pending', 'Pernikahan saudara', ['created_at' => Carbon::now()->subDays(1)]);
$lv('bag', 'sick', '2026-11-26', '2026-11-26', 'pending', 'Demam, surat dokter terlampir', ['created_at' => Carbon::now()->subHours(1)]);

// Lembur
Overtime::query()->delete();
$ot = fn ($k, $date, $s, $e, $dur, $st, $reason, $ago = 1) => Overtime::create(['company_id' => $cid, 'employee_id' => $E[$k]->id, 'overtime_date' => $date, 'start_time' => $s, 'end_time' => $e, 'duration' => $dur, 'status' => $st, 'reason' => $reason, 'created_at' => Carbon::now()->subDays($ago)]);
$ot('har', '2026-11-21', '09:00', '11:30', 2.5, 'pending', 'Rilis aplikasi');
$ot('har', '2026-11-07', '17:00', '19:00', 2, 'approved', 'Perbaikan bug produksi', 10);
$ot('rin', '2026-11-21', '09:00', '15:00', 6, 'pending', 'Instalasi panel di gudang', 2);
$ot('rin', '2026-11-14', '08:00', '20:00', 12, 'approved', 'Pemeliharaan', 10);
$ot('rin', '2026-11-07', '08:00', '20:00', 12, 'approved', 'Pemeliharaan', 15);
$ot('rin', '2026-11-08', '08:00', '16:00', 8, 'approved', 'Pemeliharaan', 15);

// Reimburse lokal + ke pusat
ReimbursementItem::query()->delete(); ApprovalDecision::query()->delete(); Reimbursement::query()->delete();
$n = 0;
$rb = function ($k, $type, $purpose, $amt, $status, $extra = [], $ago = 1) use ($E, $cid, &$n) {
    $n++;
    $r = Reimbursement::create(array_merge(['company_id' => $cid, 'employee_id' => $E[$k]->id, 'type' => $type, 'reimbursement_number' => sprintf('RB-2611-%03d', $n), 'purpose' => $purpose, 'total_amount' => $amt, 'status' => $status, 'category' => $type === 'central_request' ? 'equipment' : 'transport', 'payment_method' => 'transfer', 'created_at' => Carbon::now()->subDays($ago)], $extra));
    ReimbursementItem::create(['reimbursement_id' => $r->id, 'line_no' => 1, 'description' => $purpose, 'quantity' => 1, 'unit_price' => $amt, 'subtotal' => $amt, 'expense_date' => Carbon::now()->subDays($ago)->toDateString()]);
    return $r;
};
$rb('har', 'reimbursement', 'Taksi ke klien', 412000, 'approved', ['decided_by' => $U['sar']->id, 'decided_at' => '2026-11-16 10:00:00'], 11);
$rb('put', 'reimbursement', 'Taksi klien', 412000, 'pending', [], 0);
$rb('lin', 'reimbursement', 'Tiket kereta', 1480000, 'pending', [], 1);
$dec = fn ($r, $step, $by, $note = null, $hrs = 20) => ApprovalDecision::create(['company_id' => $cid, 'subject_type' => 'central_request', 'subject_id' => $r->id, 'step' => $step, 'decision' => 'approved', 'decided_by' => $U[$by]->id, 'note' => $note, 'decided_at' => Carbon::now()->subHours($hrs)]);
$c1 = $rb('dim', 'central_request', 'Oscilloscope 2 kanal untuk uji firmware UART dan SPI', 2309000, 'pending_lead', ['current_tier' => 1], 3);
$c5 = $rb('val', 'central_request', 'Sensor suhu 20 unit untuk prototipe pemantauan gudang', 2750000, 'pending_lead', ['current_tier' => 1], 1);
$c3 = $rb('fau', 'central_request', 'Server uji cadangan', 4800000, 'pending_gm', ['current_tier' => 2, 'lead_approved_by' => $U['far']->id, 'lead_approved_at' => Carbon::now()->subHours(20)], 1);
$dec($c3, 1, 'far', 'Server lama rusak, perlu segera.');
$c2 = $rb('riz', 'central_request', 'Lisensi CAD tim mekanik, 5 kursi 1 tahun', 6200000, 'pending_ceo', ['current_tier' => 3, 'lead_approved_by' => $U['far']->id, 'gm_approved_by' => $U['sar']->id], 4);
$dec($c2, 1, 'far', null, 70); $dec($c2, 2, 'sar', 'Anggaran tersedia.', 50);
$c4 = $rb('mar', 'central_request', 'Laptop uji QA, 2 unit', 14200000, 'pending_ceo', ['current_tier' => 3, 'lead_approved_by' => $U['far']->id, 'gm_approved_by' => $U['sar']->id], 2);
$dec($c4, 1, 'far', null, 40); $dec($c4, 2, 'sar', null, 26);
$c6 = $rb('nur', 'central_request', 'Monitor 27 inci', 3400000, 'pending_taiwan', ['current_tier' => 4, 'ceo_approved_by' => $U['ahm']->id, 'ceo_approved_at' => Carbon::now()->subDays(3)], 9);
$dec($c6, 1, 'far', null, 200); $dec($c6, 2, 'sar', null, 150); $dec($c6, 3, 'ahm', null, 72);

// Komponen gaji & Payroll (Agu-Okt Haryanto paid + Nov 2026 semua karyawan lewat PayrollService)
PayrollDetail::query()->delete();
Payroll::query()->delete();
EmployeeSalary::query()->delete();

$salaryMap = [
    'ahm' => [22000000, 4000000], 'sar' => [16000000, 2500000], 'far' => [13500000, 2000000],
    'har' => [9200000, 1350000], 'dim' => [9000000, 1200000], 'riz' => [8800000, 1200000],
    'fau' => [8800000, 1200000], 'mar' => [8500000, 1100000], 'val' => [9000000, 1200000],
    'nur' => [8500000, 1100000], 'rin' => [6500000, 800000], 'bag' => [6500000, 800000],
    'azi' => [6200000, 750000], 'yog' => [6200000, 750000], 'put' => [6800000, 900000],
    'may' => [6600000, 850000], 'lin' => [6600000, 850000], 'sel' => [6600000, 850000],
];
foreach ($E as $k => $emp) {
    [$basic, $allow] = $salaryMap[$k] ?? [7000000, 900000];
    EmployeeSalary::create([
        'employee_id' => $emp->id, 'basic_salary' => $basic, 'fixed_allowance' => $allow,
        'variable_allowance' => 0, 'fixed_deduction' => 0, 'effective_date' => '2026-01-01',
        'notes' => 'Gaji standar audit', 'created_by' => $U['sar']->id,
    ]);
}
foreach ([[10, '2026-10-25 09:00:00'], [9, '2026-09-25 09:00:00'], [8, '2026-08-25 09:00:00']] as [$m, $paid]) {
    Payroll::create(['company_id' => $cid, 'employee_id' => $E['har']->id, 'period_month' => $m, 'period_year' => 2026, 'basic_salary' => 9200000, 'total_allowance' => 1350000, 'total_deduction' => 482000, 'net_salary' => 10068000, 'status' => 'paid', 'generated_at' => $paid, 'paid_at' => $paid, 'working_days' => 22, 'absent_days' => 0]);
}
$payrollService = app(PayrollService::class);
foreach ($E as $k => $emp) {
    $sal = $emp->getSalaryForPeriod(11, 2026);
    $basic = (float) $sal->basic_salary;
    $bpjsTk = $payrollService->calculateBpjsTk($basic, true, $cid, '2026-11-01');
    $bpjsKes = $payrollService->calculateBpjsKes($basic, true, $cid, '2026-11-01');
    $pph21 = round($basic * 0.02, 0);
    $payrollService->processPayroll([
        'employee_id' => $emp->id,
        'period_month' => 11,
        'period_year' => 2026,
        'basic_salary' => $basic,
        'allowances' => [
            ['name' => 'Tunjangan Jabatan', 'amount' => (float) $sal->fixed_allowance],
        ],
        'deductions' => [
            ['name' => 'BPJS Ketenagakerjaan (2%)', 'amount' => $bpjsTk],
            ['name' => 'BPJS Kesehatan (1%)', 'amount' => $bpjsKes],
            ['name' => 'Potongan PPh21', 'amount' => $pph21],
        ],
        'status' => 'generated',
    ], $U['sar']);
}

// Kunci rekap absen Oktober untuk layar Taiwan
AttendancePeriodLock::withoutGlobalScopes()->where('company_id', $cid)->where('period', '2026-10')->delete();
app(AttendancePeriodLockService::class)->lock('2026-10', $U['sar']);

// 3 berkas di shared_files
SharedFileVersion::query()->delete();
SharedFile::query()->delete();
$docs = [
    ['Panduan Karyawan 2026.pdf', 'policy', 'Tata tertib, jam kerja, dan etika perusahaan.', 'shared_files/panduan-karyawan-2026.pdf'],
    ['Kebijakan Cuti & Lembur.pdf', 'hr', 'Prosedur pengajuan cuti tahunan, sakit, dan lembur.', 'shared_files/kebijakan-cuti-lembur.pdf'],
    ['SOP Pengajuan ke Pusat.pdf', 'sop', 'Alur persetujuan berjenjang Lead, GM, CEO, dan Taiwan.', 'shared_files/sop-pengajuan-pusat.pdf'],
];
foreach ($docs as [$docName, $cat, $desc, $path]) {
    $dummy = "%PDF-1.4\n% Dummy audit file: $docName\n";
    Storage::disk('local')->put($path, $dummy);
    $sf = SharedFile::create([
        'company_id' => $cid, 'employee_id' => $E['sar']->id, 'name' => $docName,
        'category' => $cat, 'description' => $desc, 'mime_type' => 'application/pdf',
        'size' => strlen($dummy), 'storage_path' => $path, 'owner_name' => 'Sari Oktavia',
        'uploaded_by' => $U['sar']->id, 'sync_status' => 'synced', 'access_scope' => 'all',
        'current_version' => 1,
    ]);
    SharedFileVersion::create([
        'company_id' => $cid, 'shared_file_id' => $sf->id, 'version' => 1,
        'storage_path' => $path, 'size' => strlen($dummy), 'mime_type' => 'application/pdf',
        'uploaded_by' => $U['sar']->id, 'note' => 'Versi awal audit',
    ]);
}

// Pengumuman & notifikasi
Announcement::query()->delete();
Announcement::create(['company_id' => $cid, 'created_by' => $U['sar']->id, 'title' => 'Libur 25 Desember', 'content' => 'Kantor tutup pada 25 Desember. Absen tidak diperlukan.', 'category' => 'general', 'status' => 'published', 'published_at' => Carbon::now()->subDay(), 'is_pinned' => true]);
UserNotification::query()->delete();
$nt = fn ($k, $type, $title, $msg, $ago, $read) => UserNotification::create(['user_id' => $U[$k]->id, 'type' => $type, 'title' => $title, 'message' => $msg, 'created_at' => Carbon::now()->subMinutes($ago), 'read_at' => $read ? Carbon::now() : null, 'source_key' => uniqid()]);
$nt('har', 'leave', 'Cuti 14–16 Des menunggu GM', 'Pengajuan Anda sedang ditinjau.', 40, false);
$nt('har', 'payroll', 'Slip Oktober siap', 'Gaji bersih sudah ditransfer 25 Okt.', 120, false);
$nt('har', 'announcement', 'Pengumuman: libur 25 Desember', 'Kantor tutup. Absen tidak diperlukan.', 60 * 17, true);
$nt('har', 'overtime', 'Lembur 2,5 jam tercatat', 'Menunggu persetujuan Management.', 60 * 14, true);
echo "seeded: ".Employee::withoutGlobalScopes()->count()." employees\n";
