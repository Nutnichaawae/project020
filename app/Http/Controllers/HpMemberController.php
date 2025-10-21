<?php

// app/Http/Controllers/HpMemberController.php
namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class HpMemberController extends Controller
{
    // รายการสมาชิก
    public function index(Request $request)
    {
        $members = Member::orderByDesc('created_at')->paginate(15);

        return view('dashboard.hp_members_index', compact('members'));
    }

    // หน้าเพิ่ม
    public function create()
    {
        return view('dashboard.hp_members_form', [
            'member' => new Member(),
            'mode'   => 'create',
        ]);
    }

    // บันทึกใหม่
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => ['required','string','max:255'],
            'phone'           => ['nullable','string','max:50'],
            'village'         => ['nullable','string','max:255'],
            'address'         => ['nullable','string','max:500'],
            'vhv_name'        => ['nullable','string','max:255'],
            'household_range' => ['nullable','string','max:255'],
            'has_training'    => ['nullable','boolean'],
        ]);

        $data['has_training'] = (bool)($request->boolean('has_training'));

        // สร้าง code อัตโนมัติ (รูปแบบ C-YY + running)
        $data['code'] = $this->makeCode();

        $member = Member::create($data);

        return redirect()->route('hp.members.index')->with('success', 'เพิ่มสมาชิกเรียบร้อย');
    }

    // หน้าแก้ไข
    public function edit(Member $member)
    {
        return view('dashboard.hp_members_form', [
            'member' => $member,
            'mode'   => 'edit',
        ]);
    }

    // อัปเดต
    public function update(Request $request, Member $member)
    {
        $data = $request->validate([
            'name'            => ['required','string','max:255'],
            'phone'           => ['nullable','string','max:50'],
            'village'         => ['nullable','string','max:255'],
            'address'         => ['nullable','string','max:500'],
            'vhv_name'        => ['nullable','string','max:255'],
            'household_range' => ['nullable','string','max:255'],
            'has_training'    => ['nullable','boolean'],
        ]);
        $data['has_training'] = (bool)$request->boolean('has_training');

        $member->update($data);

        return redirect()->route('hp.members.index')->with('success', 'อัปเดตข้อมูลเรียบร้อย');
    }

    // ลบ
    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('hp.members.index')->with('success', 'ลบข้อมูลแล้ว');
    }

    private function makeCode(): string
    {
        $yy = Carbon::now()->format('y');         // เช่น 25
        $run = str_pad((string)(Member::max('id') + 1), 4, '0', STR_PAD_LEFT); // 0001
        return "C-{$yy}{$run}";
    }
}
