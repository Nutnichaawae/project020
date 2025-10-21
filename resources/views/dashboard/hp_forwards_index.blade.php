{{-- resources/views/dashboard/hp_forwards_index.blade.php --}}
@extends('layouts.hp')

@section('title','การส่งต่อจาก อสม.')
@section('m_forwards','active')

@push('head')
<style>
  .badge-soft{border-radius:999px;padding:.25rem .6rem;font-weight:700;font-size:.8rem}
  .bdg-new{background:#e0f2fe;color:#0369a1}
  .bdg-received{background:#eafbea;color:#166534}
  .bdg-inprogress{background:#fff7ed;color:#b45309}
  .bdg-treated{background:#ecfdf5;color:#047857}
  .bdg-closed{background:#f1f5f9;color:#334155}
  .table td,.table th{vertical-align:middle}
  .filter-bar .form-control,.filter-bar .form-select{border-radius:10px}

  /* กันพลาด: ถ้ายังใช้ template tailwind อยู่ ให้ซ่อน summary ของ pagination */
  nav[role="navigation"] > div:first-child { display:none !important; }
</style>
@endpush

@section('content')
@php
  use Illuminate\Support\Facades\Route as RouteFacade;
  $statusMap = [
    'new'         => ['label'=>'ใหม่','class'=>'bdg-new'],
    'received'    => ['label'=>'รับเรื่องแล้ว','class'=>'bdg-received'],
    'in_progress' => ['label'=>'ส่งไปรักษา/กำลังดำเนินการ','class'=>'bdg-inprogress'],
    'treated'     => ['label'=>'รักษาแล้ว','class'=>'bdg-treated'],
    'closed'      => ['label'=>'ปิดเคส','class'=>'bdg-closed'],
  ];
@endphp

<div class="d-flex align-items-center justify-content-between mb-3">
  <h4 class="mb-0">📤 การส่งต่อจาก อสม.</h4>
  <a href="{{ route('hp.dashboard') }}" class="btn btn-outline-secondary">⬅ กลับแดชบอร์ด</a>
</div>

{{-- ฟิลเตอร์ --}}
<form method="get" class="filter-bar row g-2 mb-3">
  <div class="col-md-4">
    <input type="text" name="q" value="{{ request('q') }}" class="form-control"
           placeholder="ค้นหา: ชื่อผู้ป่วย / โรค / อาการ / หน่วยงานปลายทาง">
  </div>
  <div class="col-md-3">
    <select name="status" class="form-select">
      <option value="">-- สถานะทั้งหมด --</option>
      <option value="new"         @selected(request('status')==='new')>ใหม่</option>
      <option value="received"    @selected(request('status')==='received')>รับเรื่องแล้ว</option>
      <option value="in_progress" @selected(request('status')==='in_progress')>ส่งไปรักษา/กำลังดำเนินการ</option>
      <option value="treated"     @selected(request('status')==='treated')>รักษาแล้ว</option>
      <option value="closed"      @selected(request('status')==='closed')>ปิดเคส</option>
    </select>
  </div>
  <div class="col-md-3">
    <input type="date" name="date" value="{{ request('date') }}" class="form-control">
  </div>
  <div class="col-md-2 d-grid">
    <button class="btn btn-primary">ค้นหา</button>
  </div>
</form>

{{-- ตาราง --}}
<div class="card border-0 shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th style="width:110px">วันที่ส่ง</th>
            <th>ผู้ป่วย</th>
            <th style="width:80px">เพศ</th>
            <th style="width:80px">อายุ</th>
            <th>โรค/อาการ</th>
            <th>ส่งต่อไป</th>
            <th>ผู้รายงาน (อสม.)</th>
            <th style="width:130px">สถานะ</th>
            <th style="width:240px">ปรับสถานะ</th>
          </tr>
        </thead>
        <tbody>
        @forelse($forwards as $f)
          @php $s = $statusMap[$f->process_status ?? 'new'] ?? $statusMap['new']; @endphp
          <tr>
            <td>{{ optional($f->created_at)->format('d/m/Y') }}</td>
            <td class="fw-semibold">
              {{ $f->patient_name }}
              @if(!empty($f->address))
                <div class="text-muted small">{{ $f->address }}</div>
              @endif
            </td>
            <td>{{ $f->gender ?? '-' }}</td>
            <td>{{ $f->age_years ?? $f->age ?? '-' }}</td>
            <td>
              <div>
                <strong>{{ $f->disease }}</strong>
                @if($f->disease === 'อื่น ๆ' && !empty($f->disease_other))
                  : {{ $f->disease_other }}
                @endif
              </div>
              @if(!empty($f->symptoms))
                <div class="text-muted small">{{ $f->symptoms }}</div>
              @endif
            </td>
            <td>{{ $f->referral_to }}</td>
            <td>{{ $f->reporter_vhv_name ?? $f->vhv_name ?? '-' }}</td>
            <td><span class="badge-soft {{ $s['class'] }}">{{ $s['label'] }}</span></td>
            <td>
              @php
                $route = RouteFacade::has('hp.forward.updateStatus')
                  ? route('hp.forward.updateStatus',$f->id)
                  : (RouteFacade::has('forward.updateStatus') ? route('forward.updateStatus',$f->id) : '#');
              @endphp
              <form action="{{ $route }}" method="POST" class="d-flex gap-2">
                @csrf @method('PUT')
                <select name="process_status" class="form-select form-select-sm" required>
                  <option value="new"         @selected(($f->process_status ?? 'new')==='new')>ใหม่</option>
                  <option value="received"    @selected(($f->process_status ?? '')==='received')>รับเรื่องแล้ว</option>
                  <option value="in_progress" @selected(($f->process_status ?? '')==='in_progress')>ส่งไปรักษา/กำลังดำเนินการ</option>
                  <option value="treated"     @selected(($f->process_status ?? '')==='treated')>รักษาแล้ว</option>
                  <option value="closed"      @selected(($f->process_status ?? '')==='closed')>ปิดเคส</option>
                </select>
                <button class="btn btn-sm btn-primary">บันทึก</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="9" class="text-center text-muted py-4">ยังไม่มีรายการส่งต่อ</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>

  @if ($forwards instanceof \Illuminate\Pagination\AbstractPaginator && $forwards->hasPages())
    <div class="card-footer d-flex justify-content-end">
      {{-- ใช้ Bootstrap-5 เพื่อตัด summary "Showing … results" ออก --}}
      {{ $forwards->withQueryString()->onEachSide(1)->links('pagination::bootstrap-5') }}
    </div>
  @endif
</div>
@endsection
