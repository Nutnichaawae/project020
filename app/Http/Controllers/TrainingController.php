<?php

namespace App\Http\Controllers;

use App\Models\Training;
use App\Models\User; // ใช้ users แทน VHV (หากคุณมีตาราง vhv แยก ให้เปลี่ยนโมเดล/ตารางให้ตรง)
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class TrainingController extends Controller
{
    /** รายการ + ฟอร์มสร้าง */
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $trainings = Training::query()
            ->when($q !== '', fn($qq) => $qq->where('title','like',"%{$q}%"))
            ->latest('scheduled_at')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('dashboard.hp_trainings_index', compact('trainings','q'));
    }

    public function create()
    {
        // ใช้ฟอร์มในหน้า index (modal) ก็ได้ — ไม่จำเป็นต้องมี create แยก
        return redirect()->route('hp.trainings.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'        => ['required','string','max:200'],
            'description'  => ['nullable','string','max:2000'],
            'scheduled_at' => ['nullable','date'],   // วัน-เวลาอบรม
            'location'     => ['nullable','string','max:255'],
        ]);

        Training::create($data);
        return back()->with('success','สร้างหลักสูตรอบรมเรียบร้อย');
    }

    /** ฟอร์มเชิญ อสม. */
    public function inviteForm($id)
    {
        $training = Training::findOrFail($id);

        // ดึงรายชื่อผู้ใช้ที่เป็น อสม.
        $vhvs = User::query()
            ->when(Schema::hasColumn('users','role'), fn($q)=>$q->where('role','VHV'))
            ->when(Schema::hasColumn('users','role_id'), fn($q)=>$q->orWhere('role_id', 2)) // ถ้า role_id=2 คือ VHV
            ->orderBy('name')
            ->get(['id','name','village']);

        // ดึงรายการที่เชิญไปแล้ว (pivot)
        $invited = $training->vhvs()
            ->withPivot(['status','responded_at'])
            ->get();

        return view('dashboard.hp_trainings_invite', compact('training','vhvs','invited'));
    }

    /** บันทึกการเชิญ อสม. (sync) */
    public function inviteStore(Request $request, $id)
    {
        $training = Training::findOrFail($id);
        $ids = $request->input('vhv_ids', []); // array ของ user id

        // sync โดยเก็บสถานะเริ่มต้นเป็น invited
        $syncData = [];
        foreach ((array)$ids as $uid) {
            $syncData[$uid] = ['status' => 'invited'];
        }
        $training->vhvs()->syncWithoutDetaching($syncData);

        return redirect()->route('hp.trainings.invite', $training->id)->with('success', 'ส่งคำเชิญให้ อสม. เรียบร้อย');
    }
}
