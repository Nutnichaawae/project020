{{-- resources/views/dashboard/vhv_area.blade.php --}}
@extends('layouts.vhv')

@section('title','พื้นที่รับผิดชอบ อสม.')
@section('m_area','active')

@push('head')
<style>
  /* ===== Header ===== */
  .section-title{
    font-weight:800;color:#111827;margin-bottom:.35rem;
    display:flex;align-items:center;gap:.5rem
  }
  .section-title .pin{font-size:20px}
  .section-sub{color:#667085}

  /* ===== Group header (หมู่บ้าน) ===== */
  .group-head{
    background:#f1f5ff;border:1px solid #e5edff;color:#1e3a8a;
    padding:.65rem .9rem;border-radius:12px;font-weight:800;
    display:flex;align-items:center;gap:.5rem
  }

  /* ===== Card grid ===== */
  .card-grid{row-gap:12px}

  /* ===== Person card ===== */
  .person-card{
    position:relative;background:#fff;border:1px solid #eef0f4;border-radius:16px;
    padding:14px 14px 12px;box-shadow:0 2px 6px rgba(16,24,40,.04);
    transition:transform .12s ease, box-shadow .12s ease
  }
  .person-card:hover{
    transform:translateY(-2px);box-shadow:0 10px 22px rgba(16,24,40,.10)
  }
  .pc-title{font-weight:800;color:#111827;margin:0}
  .pc-sub{color:#667085;font-size:13px}
  .pc-meta{display:flex;gap:10px;flex-wrap:wrap;margin-top:6px;color:#475569;font-size:13px}
  .chip{display:inline-block;padding:4px 8px;border-radius:999px;background:#f2f4f7;color:#344054;font-size:12px}

  .pc-icon{
    position:absolute;right:12px;top:12px;width:32px;height:32px;border-radius:999px;
    display:grid;place-items:center;background:#1e74ff;color:#fff;font-weight:800
  }

  /* clickable all card */
  .stretched-link{position:absolute;inset:0;z-index:1}

  .empty-box{
    border:1px dashed #e5e7eb;border-radius:14px;padding:22px;text-align:center;color:#94a3b8
  }
</style>
@endpush

@section('content')
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <div class="section-title"><span class="pin">📍</span> พื้นที่รับผิดชอบของ อสม.</div>
      <div class="section-sub">รายชื่อครัวเรือน/สมาชิก แยกตามหมู่บ้าน</div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('vhv.dashboard') }}" class="btn btn-outline-secondary">⬅ กลับแดชบอร์ด</a>
    </div>
  </div>

  {{-- $groups = [หมู่ => Collection<Member>]  --}}
  @forelse($groups as $village => $members)
    <div class="group-head mb-2">
      หมู่ที่ {{ $village }}
      @if(isset($villageNames[$village]) && $villageNames[$village])
        — {{ $villageNames[$village] }}
      @endif
    </div>

    <div class="row card-grid mb-4">
      @forelse($members as $m)
        <div class="col-12 col-md-6 col-xl-4">
          <div class="person-card">
            <div class="pc-icon">👤</div>

            <h6 class="pc-title">
              {{ $m->full_name ?? ($m->name ?? 'ไม่ระบุชื่อ') }}
              @if(!empty($m->code))
                <span class="chip">ID: {{ $m->code }}</span>
              @endif
            </h6>

            <div class="pc-meta">
              @if(!empty($m->phone))
                <div class="chip">📞 {{ $m->phone }}</div>
              @endif
              @if(!empty($m->age))
                <div class="chip">🎂 {{ $m->age }} ปี</div>
              @endif
              @if(!empty($m->household_size))
                <div class="chip">👪 {{ $m->household_size }} คน</div>
              @endif
            </div>

            @if(!empty($m->address))
              <div class="pc-sub mt-2">📍 {{ $m->address }}</div>
            @endif

            {{-- ลิงก์ไปหน้ารายละเอียด/ครัวเรือน (ถ้ามี route นี้) --}}
            @if(Route::has('vhv.area.households'))
              <a class="stretched-link" href="{{ route('vhv.area.households', $m->id) }}"></a>
            @endif
          </div>
        </div>
      @empty
        <div class="col-12"><div class="empty-box">ยังไม่มีข้อมูลในหมู่บ้านนี้</div></div>
      @endforelse
    </div>
  @empty
    <div class="empty-box">ยังไม่มีข้อมูลพื้นที่รับผิดชอบ</div>
  @endforelse
@endsection
