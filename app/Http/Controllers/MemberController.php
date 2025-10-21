<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class MemberController extends Controller
{
    // หน้า dashboard
    public function index()
    {
        $members = Member::all();
        $countAll = Member::count();

        // ถ้ามี column status ใช้ query จริง
        if (Schema::hasColumn('members', 'status')) {
            $countTraining = Member::where('status', 'training')->count();
            $countSick     = Member::where('status', 'sick')->count();
        } else {
            // ถ้ายังไม่มี column status → mock ค่า
            $countTraining = 25;
            $countSick     = 4;
        }

        $countForward = 8; // mockup

        return view('auth.login', compact(
    'members', 'countAll', 'countTraining', 'countSick', 'countForward'
));

        
    }

    // สมัครสมาชิกใหม่
    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'member_code' => 'required|unique:members',
            'name'        => 'required|string|max:255',
            'phone'       => 'required|string|max:20',
            'village'     => 'required|string|max:50',
            'join_date'   => 'required|date',
        ]);

        Member::create($request->only([
            'member_code', 'name', 'phone', 'village', 'join_date'
        ]));

        return redirect()->route('login')->with('success','เพิ่มสมาชิกเรียบร้อย');
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'phone'     => 'required|string|max:20',
            'village'   => 'required|string|max:50',
            'join_date' => 'required|date',
        ]);

        $member->update($request->only([
            'name', 'phone', 'village', 'join_date'
        ]));

        return redirect()->route('dashboard')->with('success','แก้ไขข้อมูลเรียบร้อย');
    }

    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('dashboard')->with('success','ลบข้อมูลเรียบร้อย');
    }
} 