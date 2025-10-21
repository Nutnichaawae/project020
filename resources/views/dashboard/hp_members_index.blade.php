{{-- resources/views/dashboard/hp_members_index.blade.php --}}
@extends('layouts.hp')

@section('title','ข้อมูลสมาชิก')
@section('page_title','ข้อมูลสมาชิก')

@push('head')
<style>
  /* กล่อง/การ์ด */
  .village-title{
    font-weight:800;color:#1e40af;margin:18px 0 8px
  }
  .member-card{
    background:#fff;border:1px solid #eef0f4;border-radius:16px;
    box-shadow:0 6px 16px rgba(16,24,40,.06);
    padding:14px 16px;margin-bottom:14px; position:relative;
  }
  .member-name{font-weight:800;font-size:1.125rem}
  .muted{color:#667085}
  .avatar{
    width:38px;height:38px;border-radius:999px;background:#1e74ff;
    display:grid;place-items:center;color:#fff;font-weight:700;
    position:absolute;right:14px;top:14px;
    box-shadow:0 8px 14px rgba(30,116,255,.25);
  }
  .chip{display:inline-flex;align-items:center;gap:6px;
    background:#eff6ff;color:#1d4ed8;border:1px solid #dbeafe;
    padding:4px 10px;border-radius:999px;font-weight:700;font-size:.85rem}
  /* ช่องค้นหา */
  .search-row .form-control{border-radius:12px}
  .search-row .btn{border-radius:12px}
</style>
@endpush

@section('content')

  {{-- แถบหัวและปุ่มเพิ่ม --}}
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h4 class="mb-0">📋 ข้อมูลสมาชิก</h4>
    @if(\Illuminate\Support\Facades\Route::has('hp.members.create'))
      <a href="{{ route('hp.members.create') }}" class="btn btn-success">+ เพิ่มสมาชิกใหม่</a>
    @endif
  </div>

  {{-- ฟอร์มค้นหา/กรอง (เก็บไว้ใช้งานได้ปกติ) --}}
  <form method="get" class="row g-2 mb-3 search-row">
    <div class="col-md-4">
      <input type="text" name="q" value="{{ request('q') }}" class="form-control"
             placeholder="ค้นหา: ชื่อ / เบอร์ / ที่อยู่ / ครัวเรือน">
    </div>
    <div class="col-md-3">
      <input type="text" name="village" value="{{ request('village') }}" class="form-control"
             placeholder="หมู่บ้าน (เช่น หมู่ที่ 1 บ้านดอน)">
    </div>
    <div class="col-md-3">
      <input type="text" name="owner" value="{{ request('owner') }}" class="form-control"
             placeholder="อสม.ผู้รับผิดชอบ">
    </div>
    <div class="col-auto">
      <button class="btn btn-primary">ค้นหา</button>
      @if(request()->hasAny(['q','village','owner']))
        <a href="{{ route('hp.members.index') }}" class="btn btn-outline-secondary">ล้าง</a>
      @endif
    </div>
  </form>

  {{-- Flash / Errors --}}
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger">
      <strong>ผิดพลาด:</strong>
      <ul class="mb-0">
        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  @php
    use Illuminate\Pagination\AbstractPaginator;
    // 1) แปลงเป็น collection เสมอ
    $membersCol = $members instanceof AbstractPaginator
        ? $members->getCollection()
        : collect($members);

    // 2) กันค่าที่ไม่ใช่ object/array
    $membersCol = $membersCol->filter(fn($x) => is_object($x) || is_array($x));

    // 3) จัดกลุ่มตามหมู่บ้าน
    $grouped = $membersCol->groupBy(fn($m) => data_get($m,'village') ?: '-');

    // ฟังก์ชันดึง "คีย์ตัวเลขหมู่" เพื่อเรียงลำดับหัวข้อหมู่บ้าน
    $villageKey = function($label){
        if ($label === '-' || $label === null) return PHP_INT_MAX; // ไม่มีข้อมูล ไปท้ายสุด
        if (preg_match('/หมู่ที่\s*(\d+)/u', $label, $m)) return (int)$m[1]; // รูปแบบปกติ
        if (preg_match('/(\d+)/u', $label, $m)) return (int)$m[1];            // เอาตัวเลขชุดแรก
        return mb_strtolower($label);                                        // เทียบตัวอักษร
    };

    // เรียงหัวข้อหมู่บ้านตามเลขหมู่
    $grouped = $grouped->sortKeysUsing(function($a,$b) use($villageKey){
        $ka = $villageKey($a); $kb = $villageKey($b);
        if (is_int($ka) && is_int($kb)) return $ka <=> $kb;
        return $ka <=> $kb;
    });

    // 4) เรียงสมาชิกในแต่ละหมู่ตามชื่อ
    $grouped = $grouped->map(fn($g) => $g->sortBy(fn($m) => mb_strtolower(data_get($m,'name',''))));
  @endphp

  {{-- แสดงเป็น “หัวข้อหมู่บ้าน → การ์ดสมาชิก” --}}
  @forelse($grouped as $village => $list)
    <h5 class="village-title">
      {{ $village === '-' ? 'ไม่ระบุหมู่บ้าน' : $village }}
    </h5>

    @foreach($list as $m)
      @php
        $name   = data_get($m,'name','-');
        $phone  = data_get($m,'phone') ?: '-';
        $addr   = data_get($m,'address') ?: (
                    // เผื่อใช้โครง: house_no + หมู่ + ตำบล/อำเภอ/จังหวัด
                    trim(implode(' ', array_filter([
                      data_get($m,'house_no') ? 'บ้านเลขที่ '.data_get($m,'house_no') : null,
                      data_get($m,'village'),
                      data_get($m,'subdistrict') ? 'ต.'.data_get($m,'subdistrict') : null,
                      data_get($m,'district')    ? 'อ.'.data_get($m,'district')    : null,
                      data_get($m,'province')    ? 'จ.'.data_get($m,'province')    : null,
                    ]))) ?: '-'
                  );
      @endphp

      <div class="member-card">
        <div class="avatar">👤</div>
        <div class="member-name">{{ $name }}</div>

        <div class="mt-1 muted">
          <div>📞 <span class="ms-1">{{ $phone }}</span></div>
          <div>📍 <span class="ms-1">{{ $addr }}</span></div>
        </div>

        @if(data_get($m,'owner_name'))
          <div class="mt-2">
            <span class="chip">👩‍⚕️ อสม.: {{ data_get($m,'owner_name') }}</span>
          </div>
        @endif
      </div>
    @endforeach
  @empty
    <div class="text-center text-muted py-5">ไม่พบข้อมูลสมาชิก</div>
  @endforelse

  {{-- หน้าเพจ (ยังใช้งานได้ถ้า Controller ส่ง paginator มา) --}}
  @if($members instanceof \Illuminate\Pagination\AbstractPaginator)
    <div class="mt-3">
      {{ $members->withQueryString()->links() }}
    </div>
  @endif
@endsection
