<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\Member;
use App\Models\Household;
use App\Models\HouseholdVisit;
// ✔ โมเดลสมาชิกในครัวเรือน (ถ้ามีตาราง household_people)
use App\Models\HouseholdPerson;

class AreaController extends Controller
{
    /**
     * รายชื่อ อสม. แยกตามพื้นที่ (เช่น หมู่บ้าน)
     */
    public function index()
    {
        if (! Schema::hasTable('members')) {
            $groups = collect();
            $total  = 0;
            return view('dashboard.vhv_area', compact('groups', 'total'));
        }

        $query = Member::select('id','name','phone','address','village')
            ->orderBy('village')
            ->orderBy('name');

        // ถ้ามีตาราง households และมี FK member_id → นับจำนวนครัวเรือน
        if (Schema::hasTable('households') && Schema::hasColumn('households','member_id')) {
            $query->withCount('households');
        }

        $members = $query->get();
        $groups  = $members->groupBy(fn ($m) => $m->village ?: 'ไม่ระบุหมู่บ้าน');
        $total   = $members->count();

        return view('dashboard.vhv_area', compact('groups', 'total'));
    }

    /**
     * แสดงครัวเรือนทั้งหมดของ อสม. คนหนึ่ง
     * GET /dashboard/vhv/area/{member}/households
     * view: resources/views/dashboard/vhv_area_households.blade.php
     *
     * ส่งให้วิว:
     * - $member
     * - $households (Collection)
     * - $household  (ครัวเรือนตัวแรก/หรือ null)
     * - $people     (สมาชิกในครัวเรือน)
     * - $vhvMemberId
     */
    public function showHouseholds(Member $member)
    {
        $vhvMemberId = $member->id;

        if (! Schema::hasTable('households') || ! Schema::hasColumn('households','member_id')) {
            $households = collect();
            $household  = null;
            $people     = collect();

            return view('dashboard.vhv_area_households', compact(
                'member', 'vhvMemberId', 'households', 'household', 'people'
            ));
        }

        // โหลด households + visits ถ้ามี
        if (Schema::hasTable('household_visits') && Schema::hasColumn('household_visits','household_id')) {
            $member->load(['households.visits' => fn($q) => $q->orderByDesc('visit_date')->orderByDesc('id')]);
        } else {
            $member->load('households');
        }

        $households = $member->households;
        $household  = $households->first();

        // ดึง people จาก relation หรือจากตาราง household_people
        $people = collect();
        if ($household) {
            if (method_exists($household, 'people')) {
                $people = $household->people ?? collect();
            } elseif (Schema::hasTable('household_people') && Schema::hasColumn('household_people','household_id')) {
                $people = HouseholdPerson::where('household_id', $household->id)->get();
            }
        }

        return view('dashboard.vhv_area_households', compact(
            'member', 'vhvMemberId', 'households', 'household', 'people'
        ));
    }

    /**
     * เพิ่มครัวเรือนใหม่
     * POST /dashboard/vhv/area/{member}/households
     * route name: vhv.area.households.store
     */
    public function storeHousehold(Request $request, Member $member)
    {
        if (! Schema::hasTable('households') || ! Schema::hasColumn('households','member_id')) {
            return back()->with('error', 'ยังไม่ได้เตรียมตาราง households หรือคอลัมน์ member_id');
        }

        $data = $request->validate([
            'house_number' => ['required','string','max:100'],
            'name'         => ['required','string','max:255'],     // ชื่อหัวหน้าครัวเรือนเริ่มต้น (ถ้าคุณใช้)
            'village'      => ['nullable','string','max:100'],
            'phone'        => ['nullable','string','max:50'],
            'address'      => ['nullable','string','max:255'],
            'people_count' => ['nullable','integer','min:0'],
            'notes'        => ['nullable','string','max:1000'],
        ]);

        $data['member_id'] = $member->id;
        Household::create($data);

        return redirect()
            ->route('vhv.area.households', $member->id)
            ->with('success', 'เพิ่มครัวเรือนเรียบร้อย');
    }

    /**
     * ลบครัวเรือน
     * DELETE /dashboard/vhv/area/{member}/households/{household}
     * route name: vhv.area.households.destroy
     */
    public function destroyHousehold(Member $member, $householdId)
    {
        if (! Schema::hasTable('households') || ! Schema::hasColumn('households','member_id')) {
            return back()->with('error', 'ยังไม่ได้เตรียมตาราง households หรือคอลัมน์ member_id');
        }

        $household = Household::where('member_id', $member->id)
            ->where('id', $householdId)
            ->first();

        if (! $household) {
            return back()->with('error', 'ไม่พบข้อมูลครัวเรือน');
        }

        $household->delete();
        return back()->with('success', 'ลบครัวเรือนเรียบร้อย');
    }

    /**
     * บันทึกการเยี่ยมบ้าน
     * POST /dashboard/vhv/area/{member}/households/{household}/visits
     * route name: vhv.area.households.visits.store
     */
    public function storeHouseholdVisit(Member $member, Household $household, Request $request)
    {
        if ((int)$household->member_id !== (int)$member->id) {
            abort(404);
        }

        if (! Schema::hasTable('household_visits') || ! Schema::hasColumn('household_visits','household_id')) {
            return back()->with('error', 'ยังไม่ได้เตรียมตาราง household_visits');
        }

        $data = $request->validate([
            'visit_date'     => ['required','date'],
            'caregiver_name' => ['nullable','string','max:255'],
            'result'         => ['nullable','string','max:1000'],
            'next_plan'      => ['nullable','string','max:1000'],
        ]);

        $household->visits()->create($data);

        return back()->with('success', 'บันทึกการเยี่ยมบ้านเรียบร้อย');
    }

    /**
     * ลบบันทึกการเยี่ยมบ้าน
     * DELETE /dashboard/vhv/area/{member}/households/{household}/visits/{visit}
     * route name: vhv.area.households.visits.destroy
     */
    public function destroyHouseholdVisit(Member $member, Household $household, HouseholdVisit $visit)
    {
        if ((int)$household->member_id !== (int)$member->id || (int)$visit->household_id !== (int)$household->id) {
            abort(404);
        }

        $visit->delete();
        return back()->with('success', 'ลบบันทึกการเยี่ยมบ้านเรียบร้อย');
    }

    /* ============================================================
     |   █ เพิ่ม/แก้/ลบ “หัวหน้าครัวเรือน” และ “สมาชิกครัวเรือน”
     * ============================================================*/

    /**
     * อัปเดต "หัวหน้าครัวเรือน"
     * PUT /dashboard/vhv/area/{member}/households/{household}/head
     * route name: vhv.area.households.head.update
     */
    public function updateHouseholdHead(Request $request, Member $member, Household $household)
    {
        if ((int)$household->member_id !== (int)$member->id) abort(404);

        // ฟิลด์ตัวอย่าง: ปรับชื่อคอลัมน์ให้ตรง schema ของคุณ
        $data = $request->validate([
            'name'       => ['required','string','max:255'],
            'cid'        => ['nullable','string','max:50'],
            'dob'        => ['nullable','date'],
            'education'  => ['nullable','string','max:255'],
            'occupation' => ['nullable','string','max:255'],
            'chronic'    => ['nullable','string','max:1000'],
        ]);

        // mapping ไปยังคอลัมน์ที่มีอยู่จริงในตาราง households
        $household->head_name       = $data['name'];
        $household->head_cid        = $data['cid']        ?? null;
        $household->head_dob        = $data['dob']        ?? null;
        $household->head_education  = $data['education']  ?? null;
        $household->head_occupation = $data['occupation'] ?? null;
        $household->head_chronic    = $data['chronic']    ?? null;
        $household->save();

        return back()->with('success', 'อัปเดตหัวหน้าครัวเรือนเรียบร้อย');
    }

    /**
     * เพิ่ม "สมาชิกในครัวเรือน"
     * POST /dashboard/vhv/area/{member}/households/{household}/persons
     * route name: vhv.area.households.persons.store
     */
    public function storePerson(Request $request, Member $member, Household $household)
    {
        if ((int)$household->member_id !== (int)$member->id) abort(404);

        if (! Schema::hasTable('household_people') || ! Schema::hasColumn('household_people','household_id')) {
            return back()->with('error', 'ยังไม่ได้เตรียมตาราง household_people');
        }

        $data = $request->validate([
            'name'       => ['required','string','max:255'],
            'cid'        => ['nullable','string','max:50'],
            'dob'        => ['nullable','date'],
            'education'  => ['nullable','string','max:255'],
            'occupation' => ['nullable','string','max:255'],
            'chronic'    => ['nullable','string','max:1000'],
        ]);

        $data['household_id'] = $household->id;

        HouseholdPerson::create($data);

        return back()->with('success', 'เพิ่มสมาชิกเรียบร้อย');
    }

    /**
     * แก้ไข "สมาชิกในครัวเรือน"
     * PUT /dashboard/vhv/area/{member}/households/{household}/persons/{person}
     * route name: vhv.area.households.persons.update
     */
    public function updatePerson(Request $request, Member $member, Household $household, $personId)
    {
        if ((int)$household->member_id !== (int)$member->id) abort(404);

        if (! Schema::hasTable('household_people') || ! Schema::hasColumn('household_people','household_id')) {
            return back()->with('error', 'ยังไม่ได้เตรียมตาราง household_people');
        }

        $person = HouseholdPerson::where('household_id', $household->id)->where('id', $personId)->first();
        if (! $person) abort(404);

        $data = $request->validate([
            'name'       => ['required','string','max:255'],
            'cid'        => ['nullable','string','max:50'],
            'dob'        => ['nullable','date'],
            'education'  => ['nullable','string','max:255'],
            'occupation' => ['nullable','string','max:255'],
            'chronic'    => ['nullable','string','max:1000'],
        ]);

        $person->update($data);

        return back()->with('success', 'แก้ไขสมาชิกเรียบร้อย');
    }

    /**
     * ลบ "สมาชิกในครัวเรือน"
     * DELETE /dashboard/vhv/area/{member}/households/{household}/persons/{person}
     * route name: vhv.area.households.persons.destroy
     */
    public function destroyPerson(Member $member, Household $household, $personId)
    {
        if ((int)$household->member_id !== (int)$member->id) abort(404);

        if (! Schema::hasTable('household_people') || ! Schema::hasColumn('household_people','household_id')) {
            return back()->with('error', 'ยังไม่ได้เตรียมตาราง household_people');
        }

        $person = HouseholdPerson::where('household_id', $household->id)->where('id', $personId)->first();
        if (! $person) abort(404);

        $person->delete();

        return back()->with('success', 'ลบสมาชิกเรียบร้อย');
    }
}
