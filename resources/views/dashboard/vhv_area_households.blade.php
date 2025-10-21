{{-- ======= STYLE (เหมือนหน้าแบบฟอร์มส่งต่อ) ======= --}}
@push('head')
<style>
  :root{
    --c-primary:#1565d8;
    --c-muted:#667085;
    --c-bg:#f6f8fb;
    --c-card:#ffffff;
    --shadow:0 8px 28px rgba(16,24,40,.08);
    --soft:0 4px 16px rgba(16,24,40,.06);
  }
  body{ background:var(--c-bg); }
  .page-wrap{ max-width:1060px; margin:0 auto; }
  .page-title{
    display:flex; align-items:center; gap:10px;
    font-weight:800; color:#111827;
  }
  .page-title .badge-soft{ background:#ecf2ff; color:#2b5bd7; border:1px solid #dfe6ff; border-radius:999px; padding:4px 10px; font-weight:700; font-size:.85rem }
  .panel{
    background:var(--c-card); border:1px solid #eef0f4; border-radius:14px;
    box-shadow:var(--soft);
  }
  .panel .panel-body{ padding:18px; }
  .panel.section{ background:#fbfcfe; border-color:#eff3f9 }
  .section-title{ font-weight:800; color:#111827; display:flex; align-items:center; gap:8px; }
  .section-title .desc{ color:var(--c-muted); font-weight:600; font-size:.95rem }
  .field{ margin-bottom:14px }
  .field .label{ font-weight:700; color:#111827; margin-bottom:6px }
  .viewbox{
    background:#fff; border:1px solid #e7ebf3; border-radius:10px;
    padding:10px 12px; min-height:42px; display:flex; align-items:center;
  }
  .muted{ color:var(--c-muted) }
  .cid{ font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono","Courier New", monospace; }
  .hr-soft{ border:0; border-top:1px dashed #e5e7eb; margin:14px 0 }
  .actionbar{ display:flex; gap:10px; }
  .btn-soft{ border-radius:10px; box-shadow:var(--soft) }
  .table-card{
    background:#fff; border:1px solid #e7ebf3; border-radius:12px;
    overflow:hidden; box-shadow:var(--soft);
  }
  .table thead th{ background:#f6f9ff; font-weight:800; color:#111827; position:sticky; top:0; z-index:1 }
  .table tbody td{ vertical-align:middle }
  .table-hover tbody tr:hover{ background:#fbfdff }
</style>
@endpush

@php
  use Carbon\Carbon;
  $maskCid = function (?string $cid) {
    $c = preg_replace('/\D/','', (string)$cid);
    return $c ? preg_replace('/(\d{1})(\d{4})(\d{5})(\d{2})(\d{1})/','$1-$2-$3-$4-$5',$c) : '-';
  };
  $fmtDate = fn($d) => $d ? Carbon::parse($d)->format('d/m/Y') : '-';
  $ageOf   = fn($d) => $d ? Carbon::parse($d)->age : '-';

  // กัน null
  $household = $household ?? null;
  $people    = collect($people ?? ($household?->people ?? $household?->persons ?? []));
@endphp

<div class="page-wrap mt-3 mb-5">
  {{-- หัวข้อ --}}
  <div class="d-flex align-items-center justify-content-between mb-2">
    <div class="page-title">
      <span style="font-size:22px">🏡</span>
      <span>การจัดการครัวเรือน อสม.</span>
      @if($household)
        <span class="badge-soft">ID: {{ $household->id }}</span>
      @endif
    </div>
    <div class="actionbar">
      @if($household)
        <button class="btn btn-warning btn-soft" data-bs-toggle="modal" data-bs-target="#editHeadModal">✎ แก้ไขหัวหน้า</button>
        <button class="btn btn-primary btn-soft" data-bs-toggle="modal" data-bs-target="#addPersonModal">＋ เพิ่มสมาชิก</button>
      @endif
    </div>
  </div>

  {{-- แฟลช/ข้อผิดพลาด --}}
  @if(session('success'))
    <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger shadow-sm">
      <div class="fw-semibold">กรอกไม่ครบ/ไม่ถูกต้อง</div>
      <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  @if(!$household)
    {{-- ยังไม่มีครัวเรือน -> การ์ดสร้างครัวเรือนแรก --}}
    <div class="panel">
      <div class="panel-body">
        <div class="section-title mb-2">
          <span style="font-size:18px">ℹ️</span><span>ยังไม่มีข้อมูลครัวเรือน</span>
        </div>
        <div class="muted mb-3">เพิ่มครัวเรือนแรกสำหรับ อสม. รายนี้</div>

        @if($vhvMemberId)
          <form class="row g-3" method="POST" action="{{ route('vhv.area.households.store', $vhvMemberId) }}">
            @csrf
            <div class="col-md-6 field">
              <div class="label">ชื่อ–สกุลหัวหน้าครัวเรือน <span class="text-danger">*</span></div>
              <input class="form-control" name="head_name" required>
            </div>
            <div class="col-md-6 field">
              <div class="label">เลขบัตร ปชช.</div>
              <input class="form-control" name="head_cid">
            </div>
            <div class="col-md-4 field">
              <div class="label">ว/ด/ป เกิด</div>
              <input type="date" class="form-control" name="head_dob">
            </div>
            <div class="col-md-4 field">
              <div class="label">การศึกษา</div>
              <input class="form-control" name="head_education">
            </div>
            <div class="col-md-4 field">
              <div class="label">อาชีพ</div>
              <input class="form-control" name="head_occupation">
            </div>
            <div class="col-12 field">
              <div class="label">โรคประจำตัว</div>
              <input class="form-control" name="head_chronic">
            </div>
            <div class="col-12">
              <button class="btn btn-primary btn-soft">+ สร้างครัวเรือนแรก</button>
            </div>
          </form>
        @endif
      </div>
    </div>

  @else
    {{-- ===== แผง: ข้อมูลหัวหน้าครัวเรือน (แสดงแบบ viewbox) ===== --}}
    <div class="panel mb-3">
      <div class="panel-body">
        <div class="section-title mb-1">
          <span style="font-size:18px">👤</span><span>หัวหน้าครัวเรือน</span>
          <span class="desc ms-2">หมู่บ้าน: {{ $household->village ?? '-' }} • ที่อยู่: {{ $household->address ?? '-' }}</span>
        </div>
        <hr class="hr-soft">
        <div class="row">
          <div class="col-md-6 field">
            <div class="label">ชื่อ–สกุล</div>
            <div class="viewbox fw-semibold">{{ $household->head_name ?? '-' }}</div>
          </div>
          <div class="col-md-6 field">
            <div class="label">เลขบัตร ปชช.</div>
            <div class="viewbox cid">{{ $maskCid($household->head_cid ?? null) }}</div>
          </div>

          <div class="col-md-3 field">
            <div class="label">ว/ด/ป เกิด</div>
            <div class="viewbox">{{ $fmtDate($household->head_dob ?? null) }}</div>
          </div>
          <div class="col-md-3 field">
            <div class="label">อายุ (ปี)</div>
            <div class="viewbox">{{ $ageOf($household->head_dob ?? null) }}</div>
          </div>
          <div class="col-md-3 field">
            <div class="label">การศึกษา</div>
            <div class="viewbox">{{ $household->head_education ?? '-' }}</div>
          </div>
          <div class="col-md-3 field">
            <div class="label">อาชีพ</div>
            <div class="viewbox">{{ $household->head_occupation ?? '-' }}</div>
          </div>

          <div class="col-12 field">
            <div class="label">โรคประจำตัว</div>
            <div class="viewbox">{{ $household->head_chronic ?? '-' }}</div>
          </div>
        </div>
      </div>
    </div>

    {{-- ===== แผง: สมาชิกในครัวเรือน (ตาราง) ===== --}}
    <div class="panel section mb-3">
      <div class="panel-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="section-title">
            <span style="font-size:18px">👥</span><span>สมาชิกในครัวเรือน</span>
            <span class="desc ms-2">รวม {{ number_format($people->count()) }} คน</span>
          </div>
          <button class="btn btn-primary btn-soft" data-bs-toggle="modal" data-bs-target="#addPersonModal">＋ เพิ่มสมาชิก</button>
        </div>

        <div class="table-card">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead>
                <tr>
                  <th>ชื่อ–สกุล</th>
                  <th>เลขบัตร ปชช.</th>
                  <th>ว/ด/ป เกิด</th>
                  <th>อายุ</th>
                  <th>การศึกษา</th>
                  <th>อาชีพ</th>
                  <th>โรคประจำตัว</th>
                  <th class="text-end" style="width:140px">การจัดการ</th>
                </tr>
              </thead>
              <tbody>
              @forelse($people as $p)
                @php $modalId = "editPersonModal-{$p->id}"; @endphp
                <tr>
                  <td class="fw-semibold">{{ $p->name }}</td>
                  <td class="cid">{{ $maskCid($p->cid ?? null) }}</td>
                  <td>{{ $fmtDate($p->dob ?? null) }}</td>
                  <td>{{ $ageOf($p->dob ?? null) }}</td>
                  <td>{{ $p->education ?? '-' }}</td>
                  <td>{{ $p->occupation ?? '-' }}</td>
                  <td>{{ $p->chronic ?? '-' }}</td>
                  <td class="text-end">
                    <button class="btn btn-sm btn-warning btn-soft me-1" data-bs-toggle="modal" data-bs-target="#{{ $modalId }}">แก้ไข</button>
                    <form action="{{ route('vhv.area.households.persons.destroy', [$vhvMemberId, $household->id, $p->id]) }}"
                          method="POST" class="d-inline"
                          onsubmit="return confirm('ยืนยันลบสมาชิกนี้?')">
                      @csrf @method('DELETE')
                      <button class="btn btn-sm btn-danger btn-soft">ลบ</button>
                    </form>
                  </td>
                </tr>

                {{-- Modal: แก้ไขสมาชิก --}}
                <div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog">
                    <form class="modal-content" method="POST"
                          action="{{ route('vhv.area.households.persons.update', [$vhvMemberId, $household->id, $p->id]) }}">
                      @csrf @method('PUT')
                      <div class="modal-header">
                        <h5 class="modal-title">แก้ไขสมาชิก</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <div class="mb-2">
                          <label class="form-label">ชื่อ–สกุล</label>
                          <input name="name" class="form-control" value="{{ $p->name }}" required>
                        </div>
                        <div class="mb-2">
                          <label class="form-label">เลขบัตร ปชช.</label>
                          <input name="cid" class="form-control" value="{{ $p->cid }}">
                        </div>
                        <div class="mb-2">
                          <label class="form-label">ว/ด/ป เกิด</label>
                          <input type="date" name="dob" class="form-control"
                                 value="{{ $p->dob ? \Carbon\Carbon::parse($p->dob)->format('Y-m-d') : '' }}">
                        </div>
                        <div class="row g-2">
                          <div class="col-md-6">
                            <label class="form-label">การศึกษา</label>
                            <input name="education" class="form-control" value="{{ $p->education }}">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">อาชีพ</label>
                            <input name="occupation" class="form-control" value="{{ $p->occupation }}">
                          </div>
                        </div>
                        <div class="mt-2">
                          <label class="form-label">โรคประจำตัว</label>
                          <input name="chronic" class="form-control" value="{{ $p->chronic }}">
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button class="btn btn-primary btn-soft">บันทึก</button>
                        <button type="button" class="btn btn-outline-secondary btn-soft" data-bs-dismiss="modal">ปิด</button>
                      </div>
                    </form>
                  </div>
                </div>
              @empty
                <tr>
                  <td colspan="8" class="text-center text-muted py-3">ยังไม่มีสมาชิกในครัวเรือนนี้</td>
                </tr>
              @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    {{-- Modal: แก้ไขหัวหน้า --}}
    <div class="modal fade" id="editHeadModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <form class="modal-content" method="POST"
              action="{{ route('vhv.area.households.head.update', [$vhvMemberId, $household->id]) }}">
          @csrf @method('PUT')
          <div class="modal-header">
            <h5 class="modal-title">แก้ไขหัวหน้าครัวเรือน</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-2">
              <label class="form-label">ชื่อ–สกุล</label>
              <input name="name" class="form-control" value="{{ $household->head_name }}" required>
            </div>
            <div class="mb-2">
              <label class="form-label">เลขบัตร ปชช.</label>
              <input name="cid" class="form-control" value="{{ $household->head_cid }}">
            </div>
            <div class="mb-2">
              <label class="form-label">ว/ด/ป เกิด</label>
              <input type="date" name="dob" class="form-control"
                     value="{{ $household->head_dob ? \Carbon\Carbon::parse($household->head_dob)->format('Y-m-d') : '' }}">
            </div>
            <div class="row g-2">
              <div class="col-md-6">
                <label class="form-label">การศึกษา</label>
                <input name="education" class="form-control" value="{{ $household->head_education }}">
              </div>
              <div class="col-md-6">
                <label class="form-label">อาชีพ</label>
                <input name="occupation" class="form-control" value="{{ $household->head_occupation }}">
              </div>
            </div>
            <div class="mt-2">
              <label class="form-label">โรคประจำตัว</label>
              <input name="chronic" class="form-control" value="{{ $household->head_chronic }}">
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-primary btn-soft">บันทึก</button>
            <button type="button" class="btn btn-outline-secondary btn-soft" data-bs-dismiss="modal">ปิด</button>
          </div>
        </form>
      </div>
    </div>

    {{-- Modal: เพิ่มสมาชิก --}}
    <div class="modal fade" id="addPersonModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <form class="modal-content" method="POST"
              action="{{ route('vhv.area.households.persons.store', [$vhvMemberId, $household->id]) }}">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title">เพิ่มสมาชิก</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-2">
              <label class="form-label">ชื่อ–สกุล</label>
              <input name="name" class="form-control" required>
            </div>
            <div class="mb-2">
              <label class="form-label">เลขบัตร ปชช.</label>
              <input name="cid" class="form-control">
            </div>
            <div class="mb-2">
              <label class="form-label">ว/ด/ป เกิด</label>
              <input type="date" name="dob" class="form-control">
            </div>
            <div class="row g-2">
              <div class="col-md-6">
                <label class="form-label">การศึกษา</label>
                <input name="education" class="form-control">
              </div>
              <div class="col-md-6">
                <label class="form-label">อาชีพ</label>
                <input name="occupation" class="form-control">
              </div>
            </div>
            <div class="mt-2">
              <label class="form-label">โรคประจำตัว</label>
              <input name="chronic" class="form-control">
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-primary btn-soft">บันทึก</button>
            <button type="button" class="btn btn-outline-secondary btn-soft" data-bs-dismiss="modal">ปิด</button>
          </div>
        </form>
      </div>
    </div>
  @endif
</div>
