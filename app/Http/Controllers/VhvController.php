<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;

class VhvController extends Controller
{
    /** แสดงรายการ + ค้นหา */
    public function info(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $members = Member::query()
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                      ->orWhere('phone', 'like', "%{$q}%")
                      ->orWhere('village', 'like', "%{$q}%")
                      ->orWhere('household_range', 'like', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $total = Member::count();

        // ถ้าหน้าคุณชื่อ dashboard.vhv_info ให้คงตามนี้
        return view('dashboard.vhv_info', compact('members', 'q', 'total'));
    }

    /** บันทึกสมาชิกใหม่: POST /dashboard/vhv/info  -> route: vhv.info.store */
    public function store(Request $request)
    {
        $data = $this->validated($request);
        Member::create($data);

        return back()->with('success', 'บันทึกข้อมูล อสม. แล้ว');
    }

    /** แก้ไขสมาชิก: PUT /dashboard/vhv/info/{id} -> route: vhv.info.update */
    public function update(Request $request, int $id)
    {
        $member = Member::findOrFail($id);
        $data   = $this->validated($request);
        $member->update($data);

        return back()->with('success', 'อัปเดตข้อมูลเรียบร้อย');
    }

    /** ลบสมาชิก: DELETE /dashboard/vhv/info/{id} -> route: vhv.info.destroy */
    public function destroy(int $id)
    {
        Member::findOrFail($id)->delete();
        return back()->with('success', 'ลบข้อมูลแล้ว');
    }

    /** กฎ validate ใช้ร่วมกันทั้ง create/update */
    private function validated(Request $r): array
    {
        return $r->validate([
            'name'            => 'required|string|max:255',
            'phone'           => 'nullable|string|max:50',
            'village'         => 'nullable|string|max:50',  // ถ้าเก็บเป็นตัวเลข ให้เปลี่ยนเป็น integer|min:0
            'household_range' => 'nullable|string|max:255',
            // ฟิลด์เสริม (มีในบางตาราง/ฟอร์ม คงไว้แบบ optional)
            'code'            => 'nullable|string|max:50',
            'age'             => 'nullable|integer|min:0|max:120',
            'address'         => 'nullable|string|max:255',
            'household_size'  => 'nullable|integer|min:0|max:50',
        ]);
    }
}
