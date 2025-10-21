<?php

namespace App\Http\Controllers;

use App\Models\Forward;
use App\Models\Member;
use App\Models\Household;
use App\Models\Alert;

class DhoDashboardController extends Controller
{
    public function index()
    {
        // รวมยอดส่งต่อทั้งหมด + แยกตามสถานะการดำเนินการ (ของ รพ.สต.)
        $forwardCounts = [
            'all'       => Forward::count(),
            'pending'   => Forward::where('process_status', 'รอดำเนินการ')->count(),
            'received'  => Forward::where('process_status', 'รับเรื่องแล้ว')->count(),
            'tracking'  => Forward::where('process_status', 'ติดตาม')->count(),
        ];

        // สเตตัสการรายงานจากฝั่ง อสม. (optional ใช้ได้ถ้าต้องการ)
        $reportCounts = [
            'sent'      => Forward::where('report_status', 'sent')->count(),
            'pending'   => Forward::where('report_status', 'pending')->count(),
            'cancelled' => Forward::where('report_status', 'cancelled')->count(),
        ];

        // จำนวน อสม. และครัวเรือน/พื้นที่
        $totalVhv        = Member::count();
        $totalHouseholds = Household::count();

        // รายการส่งต่อล่าสุด
        $latestForwards = Forward::latest()->take(10)->get();

        // การแจ้งเตือนล่าสุด (ที่ส่งถึง อสม.)
        $latestAlerts = Alert::where('target_role', 'vhv')
            ->latest()->take(5)->get();

        return view('dashboard.dho', compact(
            'forwardCounts',
            'reportCounts',
            'totalVhv',
            'totalHouseholds',
            'latestForwards',
            'latestAlerts'
        ));
    }
}
