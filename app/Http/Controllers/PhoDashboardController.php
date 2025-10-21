<?php

namespace App\Http\Controllers;

use App\Models\Forward;
use App\Models\Member;
use App\Models\Household;
use App\Models\Alert;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PhoDashboardController extends Controller
{
    public function index()
    {
        // รวมยอดภาพรวมทั้งจังหวัด
        $totals = [
            'forwards'   => Forward::count(),
            'vhv'        => Member::count(),
            'households' => Household::count(),
            'alerts'     => Alert::where('target_role', 'vhv')->count(),
        ];

        // แยกสถานะการดำเนินการของ รพ.สต.
        $forwardByProcess = [
            'pending'  => Forward::where('process_status', 'รอดำเนินการ')->count(),
            'received' => Forward::where('process_status', 'รับเรื่องแล้ว')->count(),
            'tracking' => Forward::where('process_status', 'ติดตาม')->count(),
        ];

        // แนวโน้มการส่งต่อ 14 วันล่าสุด
        $days = collect(range(13, 0))->map(fn($i) => Carbon::today()->subDays($i)->format('Y-m-d'));
        $raw = Forward::select(DB::raw('DATE(created_at) as d'), DB::raw('COUNT(*) as c'))
            ->whereDate('created_at', '>=', Carbon::today()->subDays(13))
            ->groupBy('d')
            ->orderBy('d')
            ->pluck('c', 'd');

        $trendLabels = $days->map(fn($d) => Carbon::parse($d)->format('d/m'));
        $trendCounts = $days->map(fn($d) => (int)($raw[$d] ?? 0));

        // รายการส่งต่อล่าสุด / การแจ้งเตือนล่าสุด
        $latestForwards = Forward::latest()->take(10)->get();
        $latestAlerts   = Alert::where('target_role', 'vhv')->latest()->take(6)->get();

        return view('dashboard.pho', compact(
            'totals',
            'forwardByProcess',
            'trendLabels',
            'trendCounts',
            'latestForwards',
            'latestAlerts'
        ));
    }
}
