<?php
// Demo data untuk audit visual. Jalankan: php seed.php <web-base-path>
$base = $argv[1];
require $base.'/vendor/autoload.php';
$app = require $base.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\{Company, Department, Position, Employee, User, Role, Attendance, LeaveRequest, LeaveQuota, Overtime, Reimbursement, ReimbursementItem, ApprovalDecision, Payroll, Announcement, UserNotification, EmployeeFace};
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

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

// Riwayat absen Haryanto bulan November (kecuali hari ini) + semua orang hari ini.
$att = function ($k, $date, $in, $out = null, $late = 0, $extra = []) use ($E, $cid) {
    Attendance::create(array_merge([
        'company_id' => $cid, 'employee_id' => $E[$k]->id, 'attendance_date' => $date, 'type' => 'check-in',
        'check_in' => "$date $in:00", 'check_out' => $out ? "$date $out:00" : null, 'recorded_at' => "$date $in:00",
        'latitude' => -3.8128574, 'longitude' => 102.2876062, 'location_status' => 'verified', 'face_status' => 'verified',
        'office_distance_meters' => 42, 'late_minutes' => $late, 'late_status' => $late ? 'late' : 'on_time', 'review_status' => 'approved',
    ], $extra));
};
Attendance::query()->delete();
$d = Carbon::parse('2026-11-02');
$plan = ['2026-11-10' => [8, 14], '2026-11-17' => [9, 0, 'leave'], '2026-11-18' => [9, 0, 'leave'], '2026-11-20' => [8, 0, 'out']];
while ($d->lt($today)) {
    if (! $d->isWeekend()) {
        $ds = $d->toDateString();
        $p = $plan[$ds] ?? null;
        if (($p[2] ?? null) !== 'leave') {
            $late = $ds === '2026-11-10' ? 14 : 0;
            $in = $late ? '09:14' : sprintf('08:%02d', 40 + ($d->day % 15));
            $att('har', $ds, $in, sprintf('17:%02d', ($d->day * 7) % 30), $late, ($p[2] ?? null) === 'out' ? ['location_status' => 'outside_office', 'outside_office_confirmed' => 1, 'office_distance_meters' => 380, 'notes' => 'Dinas luar · PT Sinar'] : []);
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

// Slip gaji Haryanto
Payroll::query()->delete();
foreach ([[10, '2026-10-25 09:00:00'], [9, '2026-09-25 09:00:00'], [8, '2026-08-25 09:00:00']] as [$m, $paid]) {
    Payroll::create(['company_id' => $cid, 'employee_id' => $E['har']->id, 'period_month' => $m, 'period_year' => 2026, 'basic_salary' => 9200000, 'total_allowance' => 1350000, 'total_deduction' => 482000, 'net_salary' => 10068000, 'status' => 'paid', 'generated_at' => $paid, 'paid_at' => $paid, 'working_days' => 22, 'absent_days' => 0]);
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
