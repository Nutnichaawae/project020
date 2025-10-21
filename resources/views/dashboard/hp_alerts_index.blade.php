@extends('layouts.hp')

@section('title','การแจ้งเตือน')
@section('content')

@push('head')
<style>
  .hp-card{background:#fff;border:1px solid #eef0f4;border-radius:14px;box-shadow:0 4px 16px rgba(16,24,40,.06)}
  .hp-card .card-header{background:#fff;border-bottom:1px solid #eef0f4;border-top-left-radius:14px;border-top-right-radius:14px;font-weight:800}
  .section-title{display:flex;align-items:center;gap:8px;font-weight:800}
  .badge-soft{background:#ecf2ff;color:#2b5bd7;border:1px solid #dfe6ff;border-radius:999px;padding:2px 10px;font-weight:700}
  .table thead th{background:#f6f9ff;font-weight:800}
  .muted{color:#667085}
</style>
@endpush

<div class="d-flex align-items-center justify-content-between mb-3">
  <div class="section-title">
    <span style="font-size:22px">📣</span>
    <span>การแจ้งเตือน</span>
    <span class="muted">ศูนย์รวมแจ้งเตือนโรคระบาด & กิจกรรมการอบรม</span>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('hp.alerts.create') }}" class="btn btn-primary">+ เพิ่มการแจ้งเตือน/อบรม</a>
    <a href="{{ route('hp.dashboard') }}" class="btn btn-outline-secondary">🏠 กลับแดชบอร์ด</a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if($errors->any())
  <div class="alert alert-danger">
    <div class="fw-semibold">บันทึกไม่สำเร็จ</div>
    <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
  </div>
@endif

{{-- กล่องสรุป (ว่างไว้ก่อน) --}}
<div class="hp-card mb-3">
  <div class="card-body">
    <span class="muted">ยังไม่มีการ์ดสรุปโรคระบาด</span>
  </div>
</div>

{{-- ผู้ติดเชื้อ --}}
<div class="hp-card mb-4">
  <div class="card-header">
    <div class="d-flex align-items-center gap-2">
      <span class="badge bg-danger">ผู้ติดเชื้อ</span>
      <span class="muted">แสดงตามข้อมูลในแจ้งเตือนโรคระบาด</span>
    </div>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <th style="width:60px">#</th>
            <th>ชื่อ–สกุล</th>
            <th>เลขบัตรประชาชน</th>
            <th>เพศ</th>
            <th>อายุ</th>
            <th>วันที่ป่วย (พ.ศ.)</th>
            <th>ติดโรคอะไร</th>
            <th>ที่อยู่/พื้นที่</th>
          </tr>
        </thead>
        <tbody>
          @forelse($infectedRows as $i => $r)
            <tr>
              <td>{{ $r['no'] }}</td>
              <td class="fw-semibold">{{ $r['name'] }}</td>
              <td>{{ $r['cid'] }}</td>
              <td>{{ $r['sex'] }}</td>
              <td>{{ $r['age'] }}</td>
              <td>
                @if(!empty($r['ill_date']))
                  {{ \Carbon\Carbon::parse($r['ill_date'])->addYears(543)->format('d/m/Y') }}
                @else - @endif
              </td>
              <td>{{ $r['disease'] }}</td>
              <td>{{ $r['address'] }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center text-muted py-4">ยังไม่มีรายการผู้ติดเชื้อ</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- การอบรม/กิจกรรม --}}
<div class="hp-card">
  <div class="card-header">
    <span class="badge-soft">การอบรม/กิจกรรม</span>
    <span class="muted ms-2">ทั้งหมด {{ number_format($trainingRows->count()) }} รายการ</span>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <th style="width:60px">#</th>
            <th>หัวข้อ</th>
            <th>กลุ่มเป้าหมาย</th>
            <th>ผู้เข้าร่วม</th>
            <th>สถานที่</th>
            <th>วัน–เวลานัด</th>
            <th>สร้างเมื่อ</th>
            <th class="text-end" style="width:140px">การจัดการ</th>
          </tr>
        </thead>
        <tbody>
          @forelse($trainingRows as $r)
            <tr>
              <td>{{ $r['no'] }}</td>
              <td class="fw-semibold">{{ $r['title'] }}</td>
              <td>{{ strtoupper($r['target']) }}</td>
              <td>{{ $r['trainee'] }}</td>
              <td>{{ $r['location'] }}</td>
              <td>
                @if(!empty($r['scheduled_at']))
                  {{ \Carbon\Carbon::parse($r['scheduled_at'])->addYears(543)->format('d/m/Y H:i') }}
                @else - @endif
              </td>
              <td>{{ optional($r['created_at'])->addYears(543)->format('d/m/Y H:i') }}</td>
              <td class="text-end">
                <div class="btn-group btn-group-sm">
                  <button class="btn btn-outline-secondary" disabled>แก้ไข</button>
                  <button class="btn btn-outline-danger" disabled>ลบ</button>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center text-muted py-4">ยังไม่มีกิจกรรมการอบรม</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@endsection
