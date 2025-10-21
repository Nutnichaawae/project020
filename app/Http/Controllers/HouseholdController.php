<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\Household;
use App\Models\HouseholdVisit;
use App\Models\Member;

class HouseholdController extends Controller
{
    /**
     * 📋 แสดงรายการครัวเรือนทั้งหมด
     * GET /households
     */
    public function index()
    {
        // โหลดครัวเรือน + ความสัมพันธ์ visits ล่าสุด
        $households = Household::with(['member', 'visits' => function ($q) {
            $q->orderByDesc('visit_date')->orderByDesc('id');
        }])->orderBy('house_number')->get();

        return view('dashboard.vhv_area', compact('households'));
    }

    /**
     * ➕ ฟอร์มเพิ่มครัวเรือน
     * GET /households/create
     */
    public function create()
    {
        $members = Member::orderBy('name')->get();
        return view('households.create', compact('members'));
    }

    /**
     * 🏡 เพิ่มครัวเรือนใหม่
     * POST /households
     */
    public function store(Request $request)
    {
        $request->validate([
            'member_id'    => ['required','exists:members,id'],
            'house_number' => ['required','string','max:100'],
            'name'         => ['required','string','max:255'],
            'village'      => ['nullable','string','max:100'],
            'phone'        => ['nullable','string','max:50'],
            'address'      => ['nullable','string','max:255'],
            'people_count' => ['nullable','integer','min:0'],
            'notes'        => ['nullable','string','max:1000'],
        ]);

        Household::create($request->all());
        return redirect()->route('households.index')->with('success', 'เพิ่มครัวเรือนสำเร็จ');
    }

    /**
     * 🔍 แสดงรายละเอียดครัวเรือน
     * GET /households/{household}
     */
    public function show(Household $household)
    {
        $household->load(['member', 'visits' => function ($q) {
            $q->orderByDesc('visit_date')->orderByDesc('id');
        }]);

        return view('households.show', compact('household'));
    }

    /**
     * ✏️ ฟอร์มแก้ไข
     * GET /households/{household}/edit
     */
    public function edit(Household $household)
    {
        $members = Member::orderBy('name')->get();
        return view('households.edit', compact('household','members'));
    }

    /**
     * 🧾 อัปเดตข้อมูลครัวเรือน
     * PUT /households/{household}
     */
    public function update(Request $request, Household $household)
    {
        $request->validate([
            'member_id'    => ['required','exists:members,id'],
            'house_number' => ['required','string','max:100'],
            'name'         => ['required','string','max:255'],
            'village'      => ['nullable','string','max:100'],
            'phone'        => ['nullable','string','max:50'],
            'address'      => ['nullable','string','max:255'],
            'people_count' => ['nullable','integer','min:0'],
            'notes'        => ['nullable','string','max:1000'],
        ]);

        $household->update($request->all());
        return redirect()->route('households.index')->with('success', 'อัปเดตข้อมูลสำเร็จ');
    }

    /**
     * 🗑️ ลบครัวเรือน
     * DELETE /households/{household}
     */
    public function destroy(Household $household)
    {
        $household->delete();
        return redirect()->route('households.index')->with('success', 'ลบข้อมูลครัวเรือนสำเร็จ');
    }

    /**
     * 📝 บันทึกการเยี่ยมบ้าน
     * POST /households/{household}/visits
     */
    public function storeVisit(Household $household, Request $request)
    {
        if (! Schema::hasTable('household_visits')) {
            return back()->with('error','ยังไม่มีตาราง household_visits');
        }

        $request->validate([
            'visit_date'     => ['required','date'],
            'caregiver_name' => ['nullable','string','max:255'],
            'result'         => ['nullable','string','max:1000'],
            'next_plan'      => ['nullable','string','max:1000'],
        ]);

        $household->visits()->create($request->only(['visit_date','caregiver_name','result','next_plan']));
        return back()->with('success', 'บันทึกการเยี่ยมบ้านเรียบร้อย');
    }

    /**
     * 🗑️ ลบการเยี่ยมบ้าน
     * DELETE /households/{household}/visits/{visit}
     */
    public function destroyVisit(Household $household, HouseholdVisit $visit)
    {
        if ($visit->household_id !== $household->id) {
            abort(404);
        }

        $visit->delete();
        return back()->with('success', 'ลบบันทึกเยี่ยมบ้านเรียบร้อย');
    }
}
