<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Alert;
use Carbon\Carbon;

class AlertController extends Controller
{
    /**
     * 📣 การแจ้งเตือน (ฝั่ง อสม.)
     * แสดงการ์ดสรุป, กราฟ, และรายการล่าสุด
     */
    public function index(Request $request)
    {
        // ฐานการค้นหา: ส่งถึง อสม. (vhv) หรือไม่ได้ระบุ
        $base = Alert::query()
            ->where(function ($q) {
                $q->whereNull('target_role')
                  ->orWhere('target_role', 'vhv');
            });

        // การ์ดสรุป
        $total      = (clone $base)->count();
        $outbreaks  = (clone $base)->where('is_outbreak', true)->count();
        $trainings  = (clone $base)->where('type', 'training')->count();
        $recent7    = (clone $base)->where('created_at', '>=', now()->subDays(7))->count();

        // สรุปรายเดือน 12 เดือนล่าสุด
        $from = now()->subMonths(11)->startOfMonth();
        $perMonth = (clone $base)
            ->where('created_at', '>=', $from)
            ->select(
                DB::raw("DATE_FORMAT(created_at,'%Y-%m') as ym"),
                DB::raw('COUNT(*) as cnt')
            )
            ->groupBy('ym')
            ->orderBy('ym')
            ->pluck('cnt', 'ym');   // ['2025-02' => 3, ...]

        // labels / series ครบทุกเดือน
        $labels = [];
        $series = [];
        $cursor = (clone $from);
        for ($i = 0; $i < 12; $i++) {
            $ym = $cursor->format('Y-m');
            $labels[] = $cursor->isoFormat('MMM YY');   // ตัวอย่าง: มิ.ย. 68
            $series[] = (int)($perMonth[$ym] ?? 0);
            $cursor->addMonth();
        }

        // Pie chart
        $pieOutbreak = $outbreaks;
        $pieTraining = $trainings;
        $pieGeneral  = max(0, $total - $outbreaks - $trainings);

        // รายการล่าสุด (โชว์ตาราง)
        $alerts = (clone $base)->latest()->paginate(15);

        return view('dashboard.vhv_alerts', compact(
            'alerts',
            'total', 'outbreaks', 'trainings', 'recent7',
            'labels', 'series', 'pieOutbreak', 'pieTraining', 'pieGeneral'
        ));
    }
}
