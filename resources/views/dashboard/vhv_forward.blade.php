{{-- resources/views/dashboard/vhv_forward_create.blade.php --}}
@extends('layouts.app')

@section('content')
<style>
  /* ซ่อน sidebar เก่าจาก layout ให้เหลือเฉพาะแถบใหม่ของหน้านี้ */
  .container-fluid > .row > aside:not(.vhv-sidebar):first-of-type { display: none !important; }
  .container-fluid > .row > .col-lg-2:not(.vhv-sidebar):first-of-type { display: none !important; }
  .sidebar:not(.vhv-sidebar) { display: none !important; }

  /* แถบเมนูใหม่สีน้ำเงิน */
  .vhv-sidebar{
    background: linear-gradient(180deg,#0d6efd,#1369ff 60%, #0b5ed7);
    color:#fff; min-height:100vh; padding:16px 14px; border-right:1px solid rgba(255,255,255,.15);
    border-radius:12px;
  }
  .vhv-sidebar .menu-title{ font-weight:700; margin:6px 0 10px; }
  .vhv-sidebar a{ display:block; color:#fff; text-decoration:none; padding:8px 10px; border-radius:10px; }
  .vhv-sidebar a:hover{ background:rgba(255,255,255,.12); }
  .vhv-sidebar .active-link{ background:rgba(255,255,255,.18); box-shadow: inset 0 0 0 1px rgba(255,255,255,.15); }
</style>

@php
  use Illuminate\Support\Facades\Route as RouteFacade;
  // helper: มี route ใช้ route, ถ้าไม่มีก็ใช้ URL ตรง ๆ เพื่อให้กดได้เสมอ
  function _href($name, $fallback){
    return RouteFacade::has($name) ? route($name) : url($fallback);
  }
@endphp

<div class="container-fluid">
  <div class="row">
    {{-- ===== แถบใหม่สีน้ำเงิน (เฉพาะหน้านี้) ===== --}}
    <aside class="col-lg-2 vhv-sidebar d-none d-lg-block">
      <div class="d-flex align-items-center mb-2" style="gap:8px;">
        <span style="font-size:20px;">👩‍⚕️</span>
        <span class="fw-bold">อสม.</span>
      </div>
      <hr class="border-light opacity-25">
      <div class="menu-title">เมนู</div>
      <nav class="d-grid gap-1">
        <a href="{{ _href('vhv.dashboard', '/dashboard/vhv') }}">📊 แดชบอร์ด</a>
        <a href="{{ _href('vhv.info.index', '/dashboard/vhv/info') }}">🧑‍⚕️ ข้อมูล อสม.</a>
        <a href="{{ _href('vhv.areas.index', '/dashboard/vhv/areas') }}">🗺️ พื้นที่รับผิดชอบ</a>
        <a href="{{ _href('vhv.alerts.index', '/dashboard/vhv/alerts') }}">🔔 การแจ้งเตือน</a>
        {{-- หน้านี้: การส่งต่อข้อมูล (active) --}}
        <a href="{{ _href('vhv.forward', '/dashboard/vhv/forward') }}" class="active-link">📤 การส่งต่อข้อมูล</a>
        <a href="{{ _href('home', '/') }}">🏠 หน้าหลัก</a>
      </nav>
    </aside>

    {{-- ===== เนื้อหาเดิมทั้งหมด (คงเดิม 100%) ===== --}}
    <main class="col-lg-10">
      <div class="container-xxl py-3">

        <div class="d-flex justify-content-between align-items-center mb-3">
          <h3 class="fw-bold mb-0">📮 การส่งต่อข้อมูล</h3>
          <a href="{{ route('vhv.forward') }}" class="btn btn-outline-secondary">รายการส่งต่อทั้งหมด</a>
        </div>

        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
          <div class="alert alert-danger">
            <strong>บันทึกไม่สำเร็จ</strong>
            <ul class="mb-0">
              @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        {{-- ===== ฟอร์มส่งต่อ ===== --}}
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-body">
            <form action="{{ route('vhv.forward.store') }}" method="POST" class="row g-3" autocomplete="off">
              @csrf

              {{-- ชื่อ / วันเกิด --}}
              <div class="col-lg-6">
                <label class="form-label fw-semibold">ชื่อผู้ป่วย <span class="text-danger">*</span></label>
                <input type="text" name="patient_name" class="form-control" required>
              </div>
              <div class="col-lg-6">
                <label class="form-label fw-semibold">วันเกิด</label>
                <div class="input-group">
                  <span class="input-group-text">🎂</span>
                  <input type="date" name="birth_date" id="birth_date" class="form-control" placeholder="yyyy-mm-dd">
                </div>
                <small class="text-muted">ปี พ.ศ.: <span id="birth_th_year">-</span></small>
              </div>

              {{-- อายุ / เพศ --}}
              <div class="col-md-4">
                <label class="form-label fw-semibold">อายุ (ปี)</label>
                <div class="input-group">
                  <span class="input-group-text">👤</span>
                  <input type="number" name="age" id="age_year" class="form-control" placeholder="ระบบคำนวณอัตโนมัติ" readonly>
                </div>
                <small class="text-muted">ระบบจะคำนวณอายุจากวันเกิด</small>
              </div>
              <div class="col-md-4">
                <label class="form-label fw-semibold">เพศ <span class="text-danger">*</span></label>
                <select name="gender" class="form-select" required>
                  <option value="">-- เลือก --</option>
                  <option value="ชาย">ชาย</option>
                  <option value="หญิง">หญิง</option>
                </select>
              </div>

              {{-- โรค / อื่น ๆ --}}
              <div class="col-md-4">
                <label class="form-label fw-semibold">โรค <span class="text-danger">*</span></label>
                <select name="disease" id="disease_select" class="form-select" required>
                  <option value="">-- เลือกโรค --</option>
                  @foreach(($diseases ?? []) as $d)
                    <option value="{{ $d }}">{{ $d }}</option>
                  @endforeach
                  <option value="อื่น ๆ">อื่น ๆ</option>
                </select>
              </div>
              <div class="col-md-12 d-none" id="disease_other_group">
                <label class="form-label fw-semibold">ระบุโรค (เมื่อเลือก “อื่น ๆ”)</label>
                <input type="text" name="disease_other" id="disease_other_input" class="form-control" placeholder="ระบุโรคที่เป็น">
              </div>

              {{-- อาการ --}}
              <div class="col-md-12">
                <label class="form-label fw-semibold">อาการ</label>
                <input type="text" name="symptoms" class="form-control" placeholder="เช่น ไข้สูง ไอ หอบเหนื่อย">
              </div>

              {{-- ที่อยู่ / ส่งต่อไปที่ --}}
              <div class="col-md-6">
                <label class="form-label fw-semibold">บ้านเลขที่ / หมู่บ้าน</label>
                <input type="text" name="address" class="form-control" placeholder="เช่น บ้านเลขที่ 12 หมู่ 3 ต.ท่าศาลา">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">ส่งต่อไปที่ <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text">🏥</span>
                  <select name="referral_to" class="form-select" required>
                    <option value="">-- เลือกหน่วยงาน --</option>
                    @foreach(($targets ?? []) as $t)
                      <option value="{{ $t }}">{{ $t }}</option>
                    @endforeach
                  </select>
                </div>
              </div>

              {{-- ข้อมูลการดูแล --}}
              <div class="col-12">
                <div class="card bg-light-subtle border-0">
                  <div class="card-body">
                    <h6 class="fw-bold mb-3">📝 ข้อมูลการดูแล & การรายงาน</h6>
                    <div class="row g-3">
                      <div class="col-md-6">
                        <label class="form-label">วันที่เริ่มป่วย</label>
                        <div class="input-group">
                          <span class="input-group-text">📅</span>
                          <input type="date" name="start_date" id="start_date" class="form-control">
                        </div>
                        <small class="text-muted">ปี พ.ศ.: <span id="start_th_year">-</span></small>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">สถานะ</label>
                        <select name="status" class="form-select">
                          <option value="กักตัว">กักตัว</option>
                          <option value="รักษาแล้ว">รักษาแล้ว</option>
                          <option value="หายแล้ว">หายแล้ว</option>
                        </select>
                      </div>
                      <div class="col-12">
                        <label class="form-label">สถานที่กักตัว</label>
                        <input type="text" name="quarantine_place" class="form-control"
                               placeholder="เช่น บ้านเลขที่..., ศูนย์กักตัวตำบล..., โรงพยาบาล...">
                      </div>

                      @if(isset($vhvs) && count($vhvs))
                      <div class="col-md-6">
                        <label class="form-label">ผู้รายงาน (อสม.)</label>
                        <select name="reporter_vhv_id" class="form-select">
                          <option value="">-- เลือกอสม.ผู้รายงาน --</option>
                          @foreach($vhvs as $vhv)
                            @php $label = preg_replace('/\s*ตัวอย่าง.*$/u', '', $vhv->name); @endphp
                            <option value="{{ $vhv->id }}">{{ trim($label) }}</option>
                          @endforeach
                        </select>
                        <small class="text-muted">ถ้าไม่พบชื่อ ให้กรอกด้านล่าง</small>
                      </div>
                      @endif

                      <div class="col-md-6">
                        <label class="form-label">ชื่อ อสม. ผู้รายงาน (กรณีไม่ได้เลือกจากรายการ)</label>
                        <input type="text" name="reporter_vhv_name" class="form-control" placeholder="เช่น น.ส. กนกวรรณ ใจดี">
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              {{-- ปุ่ม --}}
              <div class="col-12 d-flex gap-2 mt-2">
                <button type="submit" class="btn btn-success px-4">✅ ส่งต่อข้อมูล</button>
                <a href="{{ route('vhv.forward') }}" class="btn btn-outline-secondary">⬅ กลับแดชบอร์ด</a>
              </div>
            </form>
          </div>
        </div>

        {{-- ===== รายการส่งต่อ + ฟิลเตอร์ค้นหา (มีเพศ) ===== --}}
        @isset($forwards)
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h5 class="fw-bold mb-0">🗂️ รายการส่งต่อ</h5>
            </div>

            <form method="get" class="row g-2 mb-3">
              <div class="col-md-4">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                       placeholder="ค้นหา: ชื่อผู้ป่วย / โรค / อาการ / ที่อยู่">
              </div>

              {{-- ✅ ฟิลเตอร์เพศ --}}
              <div class="col-md-3">
                <select name="gender" class="form-select">
                  <option value="">-- เพศ (ทั้งหมด) --</option>
                  <option value="ชาย"   @selected(request('gender')==='ชาย')>ชาย</option>
                  <option value="หญิง"  @selected(request('gender')==='หญิง')>หญิง</option>
                </select>
              </div>

              <div class="col-auto d-flex align-items-center">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="1" id="mine" name="mine"
                         @checked(request()->boolean('mine'))>
                  <label class="form-check-label" for="mine">เฉพาะของฉัน</label>
                </div>
              </div>

              <div class="col-auto">
                <button class="btn btn-primary">ค้นหา</button>
              </div>
            </form>

            @if($forwards->count())
              <div class="table-responsive">
                <table class="table table-hover align-middle">
                  <thead class="table-light">
                    <tr>
                      <th>วันที่ส่ง</th>
                      <th>ผู้ป่วย</th>
                      <th>เพศ</th> {{-- ✅ แสดงเพศในตาราง --}}
                      <th>อายุ</th>
                      <th>โรค</th>
                      <th>อาการ</th>
                      <th>ส่งต่อไป</th>
                      <th>สถานะ</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($forwards as $f)
                      <tr>
                        <td>{{ optional($f->created_at)->format('d/m/Y') }}</td>
                        <td>{{ $f->patient_name }}</td>
                        <td>{{ $f->gender ?? '-' }}</td> {{-- ✅ ค่าเพศ --}}
                        <td>{{ $f->age_years ?? $f->age ?? '-' }}</td>
                        <td>
                          {{ $f->disease }}
                          @if(!empty($f->disease_other) && $f->disease === 'อื่น ๆ')
                            : {{ $f->disease_other }}
                          @endif
                        </td>
                        <td class="text-truncate" style="max-width: 280px;">{{ $f->symptoms }}</td>
                        <td>{{ $f->referral_to }}</td>
                        <td>{{ $f->status ?? '-' }}</td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>

              <div class="mt-2">
                {{ $forwards->withQueryString()->links() }}
              </div>
            @else
              <div class="text-muted">ไม่มีรายการส่งต่อ</div>
            @endif
          </div>
        </div>
        @endisset

      </div> {{-- /container-xxl --}}
    </main>
  </div>
</div>

{{-- ===== Scripts: อายุอัตโนมัติ + ปี พ.ศ. + โรค "อื่น ๆ" ===== --}}
<script>
(function () {
  function parseAnyDate(raw){ if(!raw) return null; const s=String(raw).trim().replace(/\s/g,'');
    if(/^\d{4}-\d{2}-\d{2}$/.test(s)){ const [y,m,d]=s.split('-').map(Number); return new Date(y,m-1,d); }
    if(/^\d{1,2}[\/\-]\d{1,2}[\/\-]\d{4}$/.test(s)){ const [d,m,y]=s.split(/[\/\-]/).map(Number); return new Date(y,m-1,d); }
    const dt=new Date(s); return isNaN(dt.getTime())?null:dt; }
  function fmtThai(dateObj){ if(!dateObj) return '-'; const d=String(dateObj.getDate()).padStart(2,'0');
    const m=String(dateObj.getMonth()+1).padStart(2,'0'); const y=dateObj.getFullYear()+543; return `${d}/${m}/${y}`; }
  function calcAgeFromDob(dob){ if(!dob) return ''; const t=new Date(); let age=t.getFullYear()-dob.getFullYear();
    const mm=t.getMonth()-dob.getMonth(); if(mm<0||(mm===0&&t.getDate()<dob.getDate())) age--; return age>=0?age:''; }

  const birthInput=document.getElementById('birth_date');
  const ageInput=document.getElementById('age_year');
  const thBirth=document.getElementById('birth_th_year');
  const startInput=document.getElementById('start_date');
  const thStart=document.getElementById('start_th_year');

  function updateBirth(){ const dob=parseAnyDate(birthInput.value);
    if(thBirth) thBirth.textContent=fmtThai(dob); if(ageInput) ageInput.value=calcAgeFromDob(dob); }
  function updateStart(){ const dt=parseAnyDate(startInput.value); if(thStart) thStart.textContent=fmtThai(dt); }

  if(birthInput){ birthInput.addEventListener('input',updateBirth); birthInput.addEventListener('change',updateBirth); updateBirth(); }
  if(startInput){ startInput.addEventListener('input',updateStart); startInput.addEventListener('change',updateStart); updateStart(); }

  const diseaseSel=document.getElementById('disease_select');
  const otherGroup=document.getElementById('disease_other_group');
  const otherInput=document.getElementById('disease_other_input');
  function toggleOtherDisease(){ const isOther=diseaseSel && diseaseSel.value==='อื่น ๆ';
    if(otherGroup) otherGroup.classList.toggle('d-none',!isOther);
    if(otherInput){ otherInput.required=!!isOther; if(!isOther) otherInput.value=''; } }
  if(diseaseSel){ diseaseSel.addEventListener('change',toggleOtherDisease); toggleOtherDisease(); }
})();
</script>
@endsection
