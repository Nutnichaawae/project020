{{-- resources/views/dashboard/hp_alerts_create.blade.php --}}
@extends('layouts.hp')

@section('title','เพิ่มการแจ้งเตือน')
@section('m_alerts','active')

@push('head')
<style>
  :root { --hp:#2f5ea3; }
  .section-title{ font-weight:700; border-left:4px solid var(--hp); padding-left:10px; }
  .form-hint{ font-size:.875rem; color:#6c757d; }
  fieldset[disabled] .form-control,
  fieldset[disabled] .form-select,
  fieldset[disabled] .form-check-input,
  fieldset[disabled] textarea{ background:#e9ecef !important; }
  .btn-soft{ border-radius:10px }
  .table thead th{ white-space:nowrap }
</style>
@endpush

@section('content')
@php
  use Illuminate\Support\Facades\Route as RouteFacade;
  $href = function(string $name, string $fallback){
      return RouteFacade::has($name) ? route($name) : url($fallback);
  };
  // สำหรับ repopulate ผู้ป่วยจาก old()
  $oldPatients = collect(old('patients', []))
                  ->map(fn($p)=>[
                    'name'     => $p['name']     ?? '',
                    'dob'      => $p['dob']      ?? '',
                    'age'      => $p['age']      ?? '',
                    'sex'      => $p['sex']      ?? '',
                    'house_no' => $p['house_no'] ?? '',
                    'ill_date' => $p['ill_date'] ?? '',
                    'symptoms' => $p['symptoms'] ?? '',
                  ])->values()->all();
@endphp

  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h4 class="mb-0">⚠️ เพิ่มการแจ้งเตือนให้ อสม.</h4>
      <div class="text-muted small">บันทึกได้ทั้ง “ทั่วไป/โรคระบาด” และ “การอบรม”</div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ $href('hp.dashboard','/dashboard/hp') }}" class="btn btn-outline-secondary btn-soft">🏠 กลับแดชบอร์ด</a>
      <a href="{{ $href('hp.alerts','/dashboard/hp/alerts') }}" class="btn btn-outline-primary btn-soft">📣 ไปหน้าการแจ้งเตือน</a>
    </div>
  </div>

  {{-- Flash success --}}
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  {{-- Validation errors --}}
  @if($errors->any())
    <div class="alert alert-danger">
      <div class="fw-semibold mb-2">กรอกข้อมูลไม่ครบหรือไม่ถูกต้อง</div>
      <ul class="mb-0">
        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <div class="card shadow-sm">
    <div class="card-body p-4">
      <form action="{{ $href('hp.alerts.store','/dashboard/hp/alerts') }}" method="POST" novalidate>
        @csrf

        {{-- ประเภทการแจ้งเตือน --}}
        <h5 class="section-title mb-3">ประเภทการแจ้งเตือน</h5>
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label class="form-label">เลือกประเภท</label>
            <select name="type" id="alert_type" class="form-select">
              <option value="general"  {{ old('type','general')==='general' ? 'selected' : '' }}>ทั่วไป</option>
              <option value="training" {{ old('type')==='training' ? 'selected' : '' }}>การอบรม</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">ส่งถึงกลุ่ม</label>
            <select name="target_role" class="form-select">
              <option value="vhv" {{ old('target_role','vhv')==='vhv'?'selected':'' }}>อสม. (vhv)</option>
            </select>
          </div>
        </div>

        {{-- รายละเอียดทั่วไป --}}
        <h5 class="section-title mb-3">รายละเอียดทั่วไป</h5>
        <div class="mb-3">
          <label class="form-label">หัวข้อการแจ้งเตือน <span class="text-danger">*</span></label>
          <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>
        <div class="mb-3">
          <label class="form-label">รายละเอียด</label>
          <textarea name="detail" rows="4" class="form-control" placeholder="ใส่รายละเอียดประกอบ เช่น วัตถุประสงค์ รายการวาระ ฯลฯ">{{ old('detail') }}</textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">วัน-เวลานัดประชุม (ถ้ามี)</label>
          <input type="datetime-local" name="meeting_datetime" class="form-control" value="{{ old('meeting_datetime') }}">
        </div>

        {{-- การอบรม --}}
        <div id="training_section" class="mt-4">
          <h5 class="section-title mb-3">รายละเอียดการอบรม</h5>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">ชื่อผู้เข้าอบรม (หลายชื่อคั่นด้วย ,)</label>
              <input type="text" name="trainee_name" class="form-control" value="{{ old('trainee_name') }}" placeholder="เช่น นายสมชาย ใจดี, นางสาวสายฝน ใจดี">
            </div>
            <div class="col-md-6">
              <label class="form-label">สถานที่อบรม</label>
              <input type="text" name="location" class="form-control" value="{{ old('location') }}" placeholder="เช่น ห้องประชุม รพ.สต.">
            </div>
            <div class="col-md-6">
              <label class="form-label">วัน-เวลาอบรม</label>
              <input type="datetime-local" name="scheduled_at" class="form-control" value="{{ old('scheduled_at') }}">
            </div>
          </div>
          <div class="form-hint mt-2">ฟิลด์เหล่านี้จะแสดง/ใช้ก็ต่อเมื่อเลือกประเภท “การอบรม”</div>
        </div>

        <hr class="my-4">

        {{-- โรคระบาด --}}
        <h5 class="section-title mb-3">แจ้งเตือนโรคระบาด (ถ้ามี)</h5>
        <div class="form-check form-switch mb-3">
          <input class="form-check-input" type="checkbox" role="switch" id="is_outbreak"
                 name="is_outbreak" value="1" {{ old('is_outbreak') ? 'checked' : '' }}>
          <label class="form-check-label" for="is_outbreak">เป็นการแจ้งเตือน <strong>โรคระบาด</strong></label>
        </div>

        <fieldset id="outbreak_fields">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">ชื่อโรคที่ระบาด</label>
              <input type="text" name="disease_name" class="form-control" value="{{ old('disease_name') }}" placeholder="เช่น ไข้หวัดใหญ่, ไข้เลือดออก">
            </div>
            <div class="col-md-6">
              <label class="form-label">พื้นที่/หมู่บ้านที่ได้รับผลกระทบ</label>
              <input type="text" name="affected_area" class="form-control" value="{{ old('affected_area') }}" placeholder="เช่น หมู่ 3 บ้านสวน, ชุมชนท่าศาลา">
            </div>
            <div class="col-md-6">
              <label class="form-label">จำนวนผู้ป่วยโดยประมาณ</label>
              <input type="number" min="0" name="approx_cases" class="form-control" value="{{ old('approx_cases') }}" placeholder="ตัวเลขโดยประมาณ">
            </div>

            {{-- ▼▼ รายชื่อผู้ป่วยหลายคน (ตาราง) ▼▼ --}}
            <div class="col-12">
              <label class="form-label fw-semibold">รายชื่อผู้ป่วย</label>

              <div class="table-responsive hp-card p-2">
                <table class="table align-middle mb-2">
                  <thead class="table-light">
                    <tr>
                      <th style="min-width:180px">ชื่อ-นามสกุล</th>
                      <th style="min-width:140px">วันเกิด</th>
                      <th style="min-width:80px">อายุ</th>
                      <th style="min-width:120px">เพศ</th>
                      <th style="min-width:140px">บ้านเลขที่</th>
                      <th style="min-width:160px">วันที่ป่วย</th>
                      <th style="min-width:220px">อาการที่พบ</th>
                      <th style="width:60px"></th>
                    </tr>
                  </thead>
                  <tbody id="patientRows"></tbody>
                </table>

                <button type="button" id="addPatient" class="btn btn-primary btn-sm">
                  ＋ เพิ่มผู้ป่วย
                </button>
              </div>

              <div class="form-hint mt-2">
                • อายุคำนวณอัตโนมัติจาก “วันเกิด” (ถ้ามี “วันที่ป่วย” จะใช้อ้างอิงคำนวณ)<br>
                • เพิ่มได้หลายรายการ
              </div>

              {{-- errors เฉพาะฟิลด์ patients --}}
              @error('patients')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
              @foreach ($errors->get('patients.*') as $errs)
                @foreach ($errs as $e)<div class="text-danger small">{{ $e }}</div>@endforeach
              @endforeach
            </div>
            {{-- ▲▲ รายชื่อผู้ป่วยหลายคน (ตาราง) ▲▲ --}}

          </div>
          <div class="form-hint mt-2">ถ้าไม่ใช่การแจ้งเตือนโรคระบาด สามารถปล่อยว่างได้</div>
        </fieldset>

        <div class="d-flex gap-2 mt-4">
          <button class="btn btn-primary btn-soft">✅ บันทึกและส่ง</button>
          <a href="{{ $href('hp.alerts','/dashboard/hp/alerts') }}" class="btn btn-outline-secondary btn-soft">↩️ ย้อนกลับ</a>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  const typeSel = document.getElementById('alert_type');
  const trainingSec = document.getElementById('training_section');
  const isOutbreakSwitch = document.getElementById('is_outbreak');
  const outbreakFs = document.getElementById('outbreak_fields');

  function toggleTrainingSection() {
    const isTraining = typeSel.value === 'training';
    trainingSec.style.display = isTraining ? '' : 'none';
    trainingSec.querySelectorAll('input,select,textarea').forEach(el => el.disabled = !isTraining);
  }
  function toggleOutbreakFields(){
    if (isOutbreakSwitch.checked) outbreakFs.removeAttribute('disabled');
    else outbreakFs.setAttribute('disabled','disabled');
  }
  toggleTrainingSection();
  toggleOutbreakFields();
  typeSel.addEventListener('change', toggleTrainingSection);
  isOutbreakSwitch.addEventListener('change', toggleOutbreakFields);

  // ---------- รายชื่อผู้ป่วย (ตารางเพิ่ม/ลบ + คำนวณอายุ) ----------
  const TBODY   = document.getElementById('patientRows');
  const BTN_ADD = document.getElementById('addPatient');

  // ข้อมูลจาก old() เพื่อ repopulate
  const OLD_PATIENTS = @json($oldPatients);

  function calcAge(dob, ref){
    if(!dob) return '';
    const dDob = new Date(dob);
    const dRef = ref ? new Date(ref) : new Date();
    if(isNaN(dDob.getTime())) return '';
    let age = dRef.getFullYear() - dDob.getFullYear();
    const m = dRef.getMonth() - dDob.getMonth();
    if (m < 0 || (m === 0 && dRef.getDate() < dDob.getDate())) age--;
    return age >= 0 ? age : '';
  }

  function reindex(){
    Array.from(TBODY.children).forEach((tr, i)=>{
      tr.querySelectorAll('input,select,textarea').forEach(el=>{
        el.name = el.name.replace(/patients\[\d+\]/, `patients[${i}]`);
      });
    });
  }

  function addRow(data={name:'',dob:'',age:'',sex:'',house_no:'',ill_date:'',symptoms:''}){
    const idx = TBODY.children.length;
    const tr  = document.createElement('tr');
    tr.innerHTML = `
      <td><input type="text" class="form-control form-control-sm" name="patients[${idx}][name]" placeholder="ชื่อ-นามสกุล" required></td>
      <td><input type="date" class="form-control form-control-sm" name="patients[${idx}][dob]"></td>
      <td style="max-width:90px"><input type="text" class="form-control form-control-sm text-center" name="patients[${idx}][age]" readonly></td>
      <td>
        <select class="form-select form-select-sm" name="patients[${idx}][sex]">
          <option value="">-</option>
          <option value="M">ชาย</option>
          <option value="F">หญิง</option>
          <option value="X">ไม่ระบุ</option>
        </select>
      </td>
      <td><input type="text" class="form-control form-control-sm" name="patients[${idx}][house_no]" placeholder="เลขที่/หมู่/ซอย"></td>
      <td><input type="date" class="form-control form-control-sm" name="patients[${idx}][ill_date]"></td>
      <td><input type="text" class="form-control form-control-sm" name="patients[${idx}][symptoms]" placeholder="เช่น ไข้สูง ไอ เจ็บคอ"></td>
      <td class="text-center"><button type="button" class="btn btn-outline-danger btn-sm btn-del">ลบ</button></td>
    `;

    // set values
    tr.querySelector(`input[name="patients[${idx}][name]"]`).value     = data.name     ?? '';
    tr.querySelector(`input[name="patients[${idx}][dob]"]`).value      = data.dob      ?? '';
    tr.querySelector(`select[name="patients[${idx}][sex]"]`).value     = data.sex      ?? '';
    tr.querySelector(`input[name="patients[${idx}][house_no]"]`).value = data.house_no ?? '';
    tr.querySelector(`input[name="patients[${idx}][ill_date]"]`).value = data.ill_date ?? '';
    tr.querySelector(`input[name="patients[${idx}][symptoms]"]`).value = data.symptoms ?? '';
    const ageInp = tr.querySelector(`input[name="patients[${idx}][age]"]`);
    ageInp.value = data.age || calcAge(data.dob, data.ill_date);

    // age auto update
    const dobInp = tr.querySelector(`input[name="patients[${idx}][dob]"]`);
    const illInp = tr.querySelector(`input[name="patients[${idx}][ill_date]"]`);
    function updateAge(){ ageInp.value = calcAge(dobInp.value, illInp.value); }
    dobInp.addEventListener('change', updateAge);
    illInp.addEventListener('change', updateAge);

    // delete
    tr.querySelector('.btn-del').addEventListener('click', ()=>{
      tr.remove(); reindex();
    });

    TBODY.appendChild(tr);
  }

  BTN_ADD?.addEventListener('click', ()=>addRow());

  // initial rows
  if (OLD_PATIENTS && OLD_PATIENTS.length){
    OLD_PATIENTS.forEach(p=>addRow(p));
  }else{
    addRow(); // 1 แถวเริ่มต้น
  }
</script>
@endpush
