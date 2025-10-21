<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Forward;
use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    /** 📊 แดชบอร์ด (ฝั่ง อสม.) */
    public function vhvDashboard(Request $request)
    {
        $currentDisease = $request->query('disease');

        // KPIs
        $totalMembers    = Schema::hasTable('members')    ? Member::count() : 0;
        $householdsCount = Schema::hasTable('households') ? DB::table('households')->count() : 0;

        $infected = 0;
        $forwards = 0;

        if (Schema::hasTable('forwards')) {
            $infected = Forward::query()
                ->when($currentDisease, fn ($q) => $q->where('disease', $currentDisease))
                ->when(
                    Schema::hasColumn('forwards', 'status'),
                    fn ($q) => $q->where('status', '!=', 'หายแล้ว'),
                    fn ($q) => $q->whereNotNull('symptoms')
                )
                ->count();

            $forwards = Forward::count();
        }

        $alertsCount = Schema::hasTable('alerts') ? Alert::count() : 0;

        // กราฟรายเดือน (คำนวณด้วย PHP — ทำงานกับ SQLite แน่นอน)
        $months = ['ม.ค.','ก.พ.','มี.ค.','เม.ย.','พ.ค.','มิ.ย.','ก.ค.','ส.ค.','ก.ย.','ต.ค.','พ.ย.','ธ.ค.'];
        $patientsPerMonth = array_fill(0, 12, 0);

        if (Schema::hasTable('forwards')) {
            $year = (int) date('Y');

            // ดึงเฉพาะ created_at ของปีนี้ แล้วจัดกลุ่มด้วย PHP เป็นเดือน 1..12
            $rows = Forward::query()
                ->whereYear('created_at', $year)
                ->get(['created_at'])
                ->groupBy(fn ($f) => (int) date('n', strtotime($f->created_at)))  // 1..12
                ->map->count(); // [เดือน => จำนวน]

            foreach ($rows as $m => $c) {
                $idx = (int)$m - 1;
                if ($idx >= 0 && $idx < 12) {
                    $patientsPerMonth[$idx] = (int)$c;
                }
            }
        }

        // อันดับอาการที่พบ
        $symptomLabels = [];
        $symptomCounts = [];
        if (Schema::hasTable('forwards') && Schema::hasColumn('forwards', 'symptoms')) {
            $symptomsAgg = Forward::select('symptoms', DB::raw('COUNT(*) as c'))
                ->whereNotNull('symptoms')
                ->groupBy('symptoms')
                ->orderByDesc('c')
                ->limit(6)
                ->get();

            $symptomLabels = $symptomsAgg->pluck('symptoms')->toArray();
            $symptomCounts = $symptomsAgg->pluck('c')->map(fn ($v) => (int)$v)->toArray();
        }

        return view('dashboard.vhv', compact(
            'totalMembers',
            'householdsCount',
            'infected',
            'forwards',
            'alertsCount',
            'months',
            'patientsPerMonth',
            'symptomLabels',
            'symptomCounts',
            'currentDisease'
        ));
    }

    /** 📄 รายชื่อผู้ป่วยติดเชื้อ — โหลดในโมดัล */
    public function infectedList(Request $request)
    {
        if (!Schema::hasTable('forwards')) {
            return view('partials.infected_list', [
                'people'  => collect(),
                'disease' => null,
            ]);
        }

        $disease = $request->query('disease');

        $people = Forward::query()
            ->when($disease, fn ($q) => $q->where('disease', $disease))
            ->when(
                Schema::hasColumn('forwards', 'status'),
                fn ($q) => $q->where('status', '!=', 'หายแล้ว'),
                fn ($q) => $q->whereNotNull('symptoms')
            )
            ->latest()
            ->limit(500)
            ->get(['id','patient_name','age_years','disease','address','start_date','status','created_at']);

        return view('partials.infected_list', [
            'people'  => $people,
            'disease' => $disease,
        ]);
    }
}
