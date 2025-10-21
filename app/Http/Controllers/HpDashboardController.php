<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Forward;
use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class HpDashboardController extends Controller
{
    /* ---------- Helpers: พื้นที่รับผิดชอบของผู้ใช้ ---------- */
    private function villagesForUser($user): array
    {
        $raw = trim((string)($user->area_villages ?? ''));
        if ($raw === '') return [];
        return array_values(array_filter(array_map('trim', preg_split('/[,;|]+/u', $raw))));
    }

    private function applyAreaFilterToMembers($q, array $villages)
    {
        if (!empty($villages)) $q->whereIn('village', $villages);
        return $q;
    }

    private function applyAreaFilterToForwards($q, array $villages)
    {
        if (!empty($villages)) {
            $q->where(function ($qq) use ($villages) {
                foreach ($villages as $v) {
                    $qq->orWhere('address', 'like', "%{$v}%");
                }
            });
        }
        return $q;
    }

    /** คำนวณอายุ (ปี) จากวันเกิด โดยใช้อ้างอิงเป็นวันที่ป่วย ถ้าไม่ระบุจะใช่วันนี้ */
    private function calcAgeYears(?string $dob, ?string $refDate = null): ?int
    {
        if (!$dob) return null;
        try {
            $birth = Carbon::parse($dob);
            $ref   = $refDate ? Carbon::parse($refDate) : Carbon::now();
        } catch (\Exception $e) {
            return null;
        }
        $age = $birth->diffInYears($ref, false);
        return $age >= 0 ? $age : null;
    }

    /* ---------- helpers: cross-DB date expressions ---------- */

    /** คืน SQL สำหรับเลขเดือน 1..12 ของคอลัมน์วันที่ */
    private function monthExpr(string $column = 'created_at'): string
    {
        return match (DB::getDriverName()) {
            'sqlite' => "CAST(strftime('%m', $column) AS INTEGER)",
            'pgsql'  => "EXTRACT(MONTH FROM $column)",
            default  => "MONTH($column)", // mysql / mariadb
        };
    }

    /** คืน SQL สำหรับ year-month (เช่น 2025-10) ของคอลัมน์วันที่ */
    private function ymExpr(string $column = 'created_at'): string
    {
        return match (DB::getDriverName()) {
            'sqlite' => "strftime('%Y-%m', $column)",
            'pgsql'  => "to_char($column, 'YYYY-MM')",
            default  => "DATE_FORMAT($column, '%Y-%m')", // mysql / mariadb
        };
    }

    /* ---------- Dashboard ---------- */
    public function index(Request $request)
    {
        $villages = $this->villagesForUser($request->user());

        $membersQ = Member::query();
        $this->applyAreaFilterToMembers($membersQ, $villages);
        $totalMembers = (clone $membersQ)->count();
        $trainedCount = (clone $membersQ)->where('has_training', 1)->count();

        $fQ = Forward::query();
        $this->applyAreaFilterToForwards($fQ, $villages);
        $forwardsCount = (clone $fQ)->count();
        $infectedCount = (clone $fQ)
            ->where(fn($w) => $w->whereNotNull('disease')->orWhereNotNull('symptoms'))
            ->count();

        $members = $membersQ->orderBy('name')->paginate(10);

        return view('dashboard.hp_dashboard', compact(
            'totalMembers', 'trainedCount', 'infectedCount', 'forwardsCount', 'members'
        ));
    }

    /* ---------- รายการสมาชิก ---------- */
    public function membersIndex(Request $request)
    {
        $villages = $this->villagesForUser($request->user());
        $q = Member::query();
        $this->applyAreaFilterToMembers($q, $villages);
        $members = $q->orderBy('name')->paginate(20);

        return view('dashboard.hp_members_index', compact('members'));
    }
    public function membersCreate() { abort(404); }
    public function membersStore()  { abort(404); }
    public function membersEdit()   { abort(404); }
    public function membersUpdate() { abort(404); }
    public function membersDestroy(){ abort(404); }

    /* ---------- รับรายงานจาก อสม. ---------- */
    public function reportsIndex(Request $request)
    {
        $villages = $this->villagesForUser($request->user());
        $q = Forward::query()->latest();
        $this->applyAreaFilterToForwards($q, $villages);
        $items = $q->paginate(20);
        return view('dashboard.hp_reports_index', compact('items'));
    }

    /* ---------- ผู้ป่วยในพื้นที่ ---------- */
    public function patientsIndex(Request $request)
    {
        $villages = $this->villagesForUser($request->user());
        $q = Forward::query()
            ->where(fn($w) => $w->whereNotNull('disease')->orWhereNotNull('symptoms'))
            ->latest();
        $this->applyAreaFilterToForwards($q, $villages);
        $patients = $q->paginate(20);
        return view('dashboard.hp_patients_index', compact('patients'));
    }

    /* ---------- ประสานงานท้องถิ่น (ตัวอย่าง) ---------- */
    public function coordinationIndex()
    {
        $alerts = Alert::latest()->limit(10)->get();
        return view('dashboard.hp_coordination_index', compact('alerts'));
    }

    /* ---------- สรุปรายงานต่อ สสอ. (รายเดือน 12 เดือนล่าสุด) ---------- */
    public function summariesIndex()
    {
        $ym = $this->ymExpr('created_at');

        $perMonth = Forward::selectRaw("$ym as ym, COUNT(*) as cnt")
            ->groupBy('ym')
            ->orderBy('ym', 'desc')
            ->limit(12)
            ->get();

        return view('dashboard.hp_summaries_index', compact('perMonth'));
    }

    /* ---------- มอบหมายงาน & ประเมินผล ---------- */
    public function tasksIndex(Request $request)
    {
        $villages = $this->villagesForUser($request->user());
        $members = Member::query()
            ->when(!empty($villages), fn($q) => $q->whereIn('village', $villages))
            ->withCount(['visits'])
            ->orderByDesc('visits_count')
            ->paginate(20);

        return view('dashboard.hp_tasks_index', compact('members'));
    }

    /* ---------- การแจ้งเตือน: แสดงผล ---------- */
    public function alertsIndex(Request $request)
    {
        $alerts = Alert::query()->latest()->get();

        // ตารางผู้ติดเชื้อ (flatten)
        $infectedRows = collect();
        foreach ($alerts as $a) {
            if (!($a->is_outbreak ?? false)) continue;

            $patients = is_array($a->patient_names)
                ? $a->patient_names
                : (json_decode((string) $a->patient_names, true) ?: []);

            foreach ($patients as $p) {
                $infectedRows->push([
                    'name'     => $p['name']    ?? '-',
                    'cid'      => $p['cid']     ?? '-',
                    'sex'      => $p['sex']     ?? '-',
                    'age'      => $p['age']     ?? '-',
                    'ill_date' => $p['ill_date']?? null,
                    'disease'  => $a->disease_name ?? '-',
                    'address'  => $p['house_no'] ?? ($a->affected_area ?? '-'),
                ]);
            }
        }
        $infectedRows = $infectedRows->values()->map(function($r, $i){
            $r['no'] = $i+1; return $r;
        });

        // ตารางอบรม/กิจกรรม
        $trainingRows = $alerts->where('type', 'training')->values()->map(function ($a, $i) {
            return [
                'no'          => $i+1,
                'title'       => $a->title,
                'target'      => $a->target_role ?? 'vhv',
                'trainee'     => $a->trainee_name ?? '-',
                'location'    => $a->location ?? '-',
                'scheduled_at'=> $a->scheduled_at,
                'created_at'  => $a->created_at,
                'id'          => $a->id,
            ];
        });

        return view('dashboard.hp_alerts_index', compact('infectedRows','trainingRows'));
    }

    public function alertsCreate()
    {
        return view('dashboard.hp_alerts_create');
    }

    /** บันทึกการแจ้งเตือน + ผู้ป่วยหลายคน (patients[]) เป็น JSON */
    public function alertsStore(Request $request)
    {
        $data = $request->validate([
            // พื้นฐาน
            'type'              => ['nullable','in:general,training'],
            'title'             => ['required','string','max:255'],
            'detail'            => ['nullable','string'],
            'meeting_datetime'  => ['nullable','date'],
            'target_role'       => ['nullable','string','max:50'],

            // การอบรม
            'trainee_name'      => ['nullable','string','max:1000'],
            'location'          => ['nullable','string','max:255'],
            'scheduled_at'      => ['nullable','date'],

            // โรคระบาด
            'is_outbreak'       => ['nullable'],
            'disease_name'      => ['nullable','string','max:255'],
            'affected_area'     => ['nullable','string','max:255'],
            'approx_cases'      => ['nullable','integer','min:0'],

            // ผู้ป่วยหลายคน
            'patients'                  => ['nullable','array'],
            'patients.*.name'           => ['required_with:patients','string','max:255'],
            'patients.*.dob'            => ['nullable','date'],
            'patients.*.sex'            => ['nullable','in:M,F,X'],
            'patients.*.house_no'       => ['nullable','string','max:100'],
            'patients.*.ill_date'       => ['nullable','date'],
            'patients.*.symptoms'       => ['nullable','string','max:500'],
        ]);

        // defaults
        $data['is_outbreak'] = $request->boolean('is_outbreak');
        $data['target_role'] = $data['target_role'] ?? 'vhv';
        $data['type']        = $data['type'] ?? 'general';

        // สร้างโครงผู้ป่วย + คำนวณอายุ
        $patients = [];
        foreach ((array) $request->input('patients', []) as $p) {
            if (!isset($p['name']) || trim((string)$p['name']) === '') continue;
            $dob     = $p['dob']      ?? null;
            $illDate = $p['ill_date'] ?? null;
            $patients[] = [
                'name'      => trim((string)$p['name']),
                'cid'       => $p['cid']      ?? null,
                'dob'       => $dob,
                'age'       => $this->calcAgeYears($dob, $illDate),
                'sex'       => $p['sex']      ?? null,
                'house_no'  => $p['house_no'] ?? null,
                'ill_date'  => $illDate,
                'symptoms'  => $p['symptoms'] ?? null,
            ];
        }

        if (!empty($patients)) {
            $data['patient_names'] = json_encode($patients, JSON_UNESCAPED_UNICODE);
            if (empty($data['approx_cases'])) $data['approx_cases'] = count($patients);
        } else {
            unset($data['patient_names']);
        }

        // กันล้ม ถ้าตาราง alerts ยังไม่มีบางคอลัมน์
        $maybeCols = [
            'type','meeting_datetime','target_role',
            'trainee_name','location','scheduled_at',
            'is_outbreak','disease_name','affected_area','approx_cases',
            'patient_names',
        ];
        foreach ($maybeCols as $col) {
            if (!Schema::hasColumn('alerts', $col)) unset($data[$col]);
        }

        Alert::create($data);

        return redirect()->route('hp.alerts')->with('success', 'สร้างการแจ้งเตือนเรียบร้อยแล้ว');
    }

    /* ---------- รายการ “การส่งต่อจาก อสม.” ---------- */
    public function forwardsIndex(Request $request)
    {
        $villages = $this->villagesForUser($request->user());

        $q      = trim((string) $request->get('q',''));
        $status = $request->get('status');
        $date   = $request->get('date');

        $forwardsQ = Forward::query()->latest();
        $this->applyAreaFilterToForwards($forwardsQ, $villages);

        $forwardsQ
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('patient_name', 'like', "%{$q}%")
                      ->orWhere('disease', 'like', "%{$q}%")
                      ->orWhere('disease_other', 'like', "%{$q}%")
                      ->orWhere('symptoms', 'like', "%{$q}%")
                      ->orWhere('referral_to', 'like', "%{$q}%");
                });
            })
            ->when($status, fn($qq) => $qq->where('process_status', $status))
            ->when($date,   fn($qq) => $qq->whereDate('created_at', $date));

        $forwards = $forwardsQ->paginate(12)->withQueryString();

        return view('dashboard.hp_forwards_index', compact('forwards'));
    }
}
