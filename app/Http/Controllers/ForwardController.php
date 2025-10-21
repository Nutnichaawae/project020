<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Forward;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;

class ForwardController extends Controller
{
    /* ====== ตัวเลือกคงที่สำหรับฟอร์ม ====== */
    private array $DISEASES = ['ไข้หวัดใหญ่','ไข้เลือดออก','โควิด-19','มือเท้าปาก','ท้องเสีย','อื่น ๆ'];
    private array $TARGETS  = ['รพ.สต.','สสอ.','สสจ.'];
    private array $STATUSES = ['กักตัว','รักษาแล้ว','หายแล้ว'];
    private array $PROCESS_STATUSES = ['รอดำเนินการ','รับเรื่องแล้ว','ติดตาม'];

    /**
     * 🔹 หน้า อสม. — รายการ/ฟอร์มส่งต่อ + ตารางแสดงผล (ค้นหา/กรอง/แบ่งหน้า)
     * Route: vhv.forward (GET /dashboard/vhv/forward)
     */
    public function vhvIndex(Request $request)
    {
        // ===== ตัวกรองจาก query string =====
        $q            = $request->query('q');                 // คำค้น: ชื่อ/ที่อยู่/อาการ
        $statusFilter = $request->query('status');            // กักตัว/รักษาแล้ว/หายแล้ว
        $diseaseFilter= $request->query('filter_disease');    // โรค
        $from         = $request->query('from');              // เริ่มต้นช่วงวันที่สร้าง (Y-m-d)
        $to           = $request->query('to');                // สิ้นสุดช่วงวันที่สร้าง (Y-m-d)

        // ===== Query หลัก + eager load ผู้รายงาน =====
        $forwards = Forward::query()
            ->when($q, function ($qr) use ($q) {
                $qr->where(function ($w) use ($q) {
                    $w->where('patient_name', 'like', "%{$q}%")
                      ->orWhere('address', 'like', "%{$q}%")
                      ->orWhere('symptoms', 'like', "%{$q}%");
                });
            })
            ->when($statusFilter, fn($qr) => $qr->where('status', $statusFilter))
            ->when($diseaseFilter, fn($qr) => $qr->where('disease', $diseaseFilter))
            ->when($from, fn($qr) => $qr->whereDate('created_at', '>=', $from))
            ->when($to,   fn($qr) => $qr->whereDate('created_at', '<=', $to))
            ->with('reporter')
            ->latest()
            ->paginate(20)
            ->appends($request->query()); // คงพารามิเตอร์เวลาเปลี่ยนหน้า

        // ===== สรุปจำนวนตามสถานะ (ไว้แสดง badge/ตัวเลขหัวตาราง) =====
        $counts = [
            'all'       => Forward::count(),
            'isolate'   => Forward::where('status','กักตัว')->count(),
            'treated'   => Forward::where('status','รักษาแล้ว')->count(),
            'recovered' => Forward::where('status','หายแล้ว')->count(),
        ];

        // รายการ อสม. สำหรับ dropdown
        $vhvs     = $this->tryGetVhvs();
        $diseases = $this->DISEASES;
        $targets  = $this->TARGETS;
        $statuses = $this->STATUSES;

        return view('dashboard.vhv_forward', compact(
            'diseases', 'targets', 'statuses', 'forwards', 'vhvs', 'counts'
        ));
    }

    /**
     * 🔹 แสดงฟอร์มสร้าง (ถ้าคุณมีหน้าแยก)
     * Route: vhv.forward.create
     */
    public function create()
    {
        $vhvs     = $this->tryGetVhvs();
        $diseases = $this->DISEASES;
        $targets  = $this->TARGETS;
        $statuses = $this->STATUSES;

        return view('dashboard.vhv_forward_create', compact('diseases','targets','statuses','vhvs'));
    }

    /**
     * 🔹 บันทึกส่งต่อ (VHV -> HP/DHO/PHO)
     * Route: vhv.forward.store (POST)
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_name'       => ['required','string','max:255'],
            'gender'             => ['nullable','in:ชาย,หญิง'],
            'age'                => ['nullable','integer','min:0','max:120'], // ถ้ากรอกเอง
            'birth_date'         => ['nullable','date'],   // ค.ศ. จาก <input type=date>
            'birth_date_th'      => ['nullable','string','max:20'], // พ.ศ. (dd/mm/yyyy) ถ้ามีช่องกรอกแบบ พ.ศ.
            'address'            => ['nullable','string','max:255'],
            'phone'              => ['nullable','string','max:20'],

            'start_date'         => ['nullable','date'],   // ค.ศ.
            'start_date_th'      => ['nullable','string','max:20'], // พ.ศ. (dd/mm/yyyy)
            'status'             => ['nullable','in:กักตัว,รักษาแล้ว,หายแล้ว'],

            'disease'            => ['required','string','max:100'],
            'symptoms'           => ['nullable','string','max:1000'],
            'contact_history'    => ['nullable','string','max:255'],
            'travel_history'     => ['nullable','string','max:255'],
            'family_symptoms'    => ['nullable','string','max:255'],

            'quarantine_place'   => ['nullable','string','max:255'],

            'referral_to'        => ['required','string','max:50'],

            'reporter_vhv_id'    => ['nullable','exists:users,id'],  // ปรับให้ตรง schema คุณ
            'reporter_vhv_name'  => ['nullable','string','max:150'],
        ]);

        // รองรับวันที่ พ.ศ. -> แปลงเป็น ค.ศ.
        if (empty($data['birth_date']) && !empty($data['birth_date_th'])) {
            $data['birth_date'] = $this->thToCeDate($data['birth_date_th']);
        }
        if (empty($data['start_date']) && !empty($data['start_date_th'])) {
            $data['start_date'] = $this->thToCeDate($data['start_date_th']);
        }

        // คำนวณอายุ (ถ้ามี birth_date) หรือใช้ age ที่กรอกมา
        $data['age_years'] = $this->computeAgeYears($data['birth_date'] ?? null, $data['age'] ?? null);

        // ตั้งค่าเริ่มต้นของคอลัมน์ที่อาจมีในตาราง
        if (!isset($data['status']) && Schema::hasColumn('forwards','status')) {
            $data['status'] = 'กักตัว';
        }
        if (Schema::hasColumn('forwards','report_status') && !isset($data['report_status'])) {
            $data['report_status'] = 'pending'; // pending|sent|cancelled
        }
        if (Schema::hasColumn('forwards','process_status') && !isset($data['process_status'])) {
            $data['process_status'] = 'รอดำเนินการ';
        }

        // เก็บเฉพาะฟิลด์ที่มีอยู่จริงในตาราง
        $payload = $this->filterColumnsForCreate($data);
        Forward::create($payload);

        return back()->with('success', 'ส่งต่อข้อมูลเรียบร้อย');
    }

    /**
     * 🔹 ฟอร์มแก้ไข
     * Route: vhv.forward.edit
     */
    public function edit($id)
    {
        $forward  = Forward::findOrFail($id);
        $vhvs     = $this->tryGetVhvs();
        $diseases = $this->DISEASES;
        $targets  = $this->TARGETS;
        $statuses = $this->STATUSES;

        return view('dashboard.vhv_forward_edit', compact('forward','diseases','targets','statuses','vhvs'));
    }

    /**
     * 🔹 อัปเดตข้อมูล
     * Route: vhv.forward.update (PUT)
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'patient_name'       => ['required','string','max:255'],
            'gender'             => ['nullable','in:ชาย,หญิง'],
            'age'                => ['nullable','integer','min:0','max:120'],
            'birth_date'         => ['nullable','date'],
            'birth_date_th'      => ['nullable','string','max:20'],
            'address'            => ['nullable','string','max:255'],
            'phone'              => ['nullable','string','max:20'],

            'start_date'         => ['nullable','date'],
            'start_date_th'      => ['nullable','string','max:20'],
            'status'             => ['nullable','in:กักตัว,รักษาแล้ว,หายแล้ว'],

            'disease'            => ['required','string','max:100'],
            'symptoms'           => ['nullable','string','max:1000'],
            'contact_history'    => ['nullable','string','max:255'],
            'travel_history'     => ['nullable','string','max:255'],
            'family_symptoms'    => ['nullable','string','max:255'],

            'quarantine_place'   => ['nullable','string','max:255'],

            'referral_to'        => ['required','string','max:50'],

            'reporter_vhv_id'    => ['nullable','exists:users,id'],
            'reporter_vhv_name'  => ['nullable','string','max:150'],
        ]);

        if (empty($data['birth_date']) && !empty($data['birth_date_th'])) {
            $data['birth_date'] = $this->thToCeDate($data['birth_date_th']);
        }
        if (empty($data['start_date']) && !empty($data['start_date_th'])) {
            $data['start_date'] = $this->thToCeDate($data['start_date_th']);
        }

        $data['age_years'] = $this->computeAgeYears($data['birth_date'] ?? null, $data['age'] ?? null);

        $forward = Forward::findOrFail($id);
        $payload = $this->filterColumnsForUpdate($data, $forward);
        $forward->update($payload);

        return redirect()->route('vhv.forward')->with('success', 'อัปเดตข้อมูลเรียบร้อยแล้ว');
    }

    /**
     * 🔹 ลบข้อมูล
     * Route: vhv.forward.destroy (DELETE)
     */
    public function destroy($id)
    {
        $forward = Forward::findOrFail($id);
        $forward->delete();

        return redirect()->route('vhv.forward')->with('success', 'ลบข้อมูลเรียบร้อยแล้ว');
    }

    /**
     * 🔹 อัปเดตสถานะ "การรายงาน" (ฝั่ง VHV)
     * Route: vhv.forward.updateStatus (PUT)
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'report_status' => ['nullable','in:pending,sent,cancelled'],
            'status'        => ['nullable','in:กักตัว,รักษาแล้ว,หายแล้ว'],
        ]);

        $forward = Forward::findOrFail($id);

        if ($request->filled('report_status') && Schema::hasColumn('forwards','report_status')) {
            $forward->report_status = $request->report_status;
        }
        if ($request->filled('status') && Schema::hasColumn('forwards','status')) {
            $forward->status = $request->status;
        }

        $forward->save();

        return back()->with('success', 'อัปเดตสถานะเรียบร้อยแล้ว');
    }

    /**
     * 🔹 หน้า รพ.สต. — ดูรายการส่งต่อที่เข้ามา
     * Route: hp.forwards หรือ hp.forwards.index
     */
    public function hpIndex()
    {
        $forwards = Forward::latest()->get();
        return view('dashboard.hp_forwards', compact('forwards'));
    }

    /**
     * 🔹 อัปเดตสถานะ "การดำเนินการ" (ฝั่ง HP)
     * Route: hp.forward.updateStatus (PUT)
     */
    public function updateProcessStatus(Request $request, $id)
    {
        $request->validate([
            'process_status' => ['required','in:รอดำเนินการ,รับเรื่องแล้ว,ติดตาม'],
        ]);

        $forward = Forward::findOrFail($id);

        if (Schema::hasColumn('forwards','process_status')) {
            $forward->process_status = $request->process_status;
        }

        $forward->save();

        // รองรับชื่อ route ทั้งสองแบบ
        if ($this->routeHas('hp.forwards')) {
            return redirect()->route('hp.forwards')->with('success', 'อัปเดตสถานะการดำเนินการเรียบร้อยแล้ว');
        }
        return redirect()->route('hp.forwards.index')->with('success', 'อัปเดตสถานะการดำเนินการเรียบร้อยแล้ว');
    }

    /* ===================== Helpers ===================== */

    /** แปลง dd/mm/yyyy (พ.ศ.) -> 'Y-m-d' (ค.ศ.) */
    private function thToCeDate(?string $ddmmyyyy_th): ?string
    {
        if (!$ddmmyyyy_th) return null;
        $parts = explode('/', str_replace('-', '/', trim($ddmmyyyy_th)));
        if (count($parts) !== 3) return null;

        [$d, $m, $y] = array_map('trim', $parts);
        if (!ctype_digit($d) || !ctype_digit($m) || !ctype_digit($y)) return null;

        $d = (int)$d; $m = (int)$m; $y = (int)$y;
        if ($y > 2400) $y -= 543; // พ.ศ. -> ค.ศ.
        try {
            return Carbon::createFromDate($y, $m, $d)->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    /** คำนวณอายุ (ปี) จากวันเกิด ถ้าไม่มีให้ใช้ age ที่กรอกมา */
    private function computeAgeYears(?string $birthDate, ?int $ageInput): ?int
    {
        if (!empty($birthDate)) {
            try {
                return Carbon::parse($birthDate)->age;
            } catch (\Throwable $e) {
                // fall through
            }
        }
        return $ageInput !== null ? (int)$ageInput : null;
    }

    /**
     * ดึงรายการผู้ใช้ที่เป็น "อสม." ถ้ามี (optional)
     * - ปรับ logic ตรงนี้ให้ตรง schema ของโปรเจกต์คุณได้
     */
    private function tryGetVhvs()
    {
        try {
            if (class_exists(\App\Models\User::class) && Schema::hasTable('users')) {
                // ตัวอย่าง: มีคอลัมน์ role หรือ role_id
                $query = \App\Models\User::query();
                if (Schema::hasColumn('users', 'role')) {
                    $query->where('role', 'VHV');
                } elseif (Schema::hasColumn('users', 'role_id')) {
                    // สมมติ role_id=2 คือ VHV (ปรับตามจริง)
                    $query->where('role_id', 2);
                }
                return $query->orderBy('name')->get(['id','name']);
            }
        } catch (\Throwable $e) {
            // เงียบ ๆ ถ้าไม่มีตาราง/โมเดล
        }
        return collect(); // ว่าง
    }

    /** เช็คว่ามี route ชื่อนี้หรือไม่ */
    private function routeHas(string $name): bool
    {
        try {
            return app('router')->has($name);
        } catch (\Throwable $e) {
            return false;
        }
    }

    /** เก็บเฉพาะคอลัมน์ที่มีอยู่จริงในตารางขณะ create */
    private function filterColumnsForCreate(array $data): array
    {
        if (!Schema::hasTable('forwards')) return $data;

        $columns = Schema::getColumnListing('forwards');
        return collect($data)->only($columns)->toArray();
    }

    /** เก็บเฉพาะคอลัมน์ที่มีอยู่จริงในตารางขณะ update */
    private function filterColumnsForUpdate(array $data, Forward $forward): array
    {
        if (!Schema::hasTable('forwards')) return $data;

        $columns = Schema::getColumnListing('forwards');
        // กันไม่ให้แก้ id/timestamps โดยตรง
        $guard = ['id','created_at','updated_at','deleted_at'];
        return collect($data)->only(array_diff($columns, $guard))->toArray();
    }
}
