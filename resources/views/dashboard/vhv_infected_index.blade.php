@extends('layouts.app')
@section('title','รายชื่อผู้ติดเชื้อ (อสม.)')
@section('content')
<div class="container-xxl py-3">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h4 class="mb-0">🦠 รายชื่อผู้ติดเชื้อ (อสม.)</h4>
    <a href="{{ route('vhv.dashboard') }}" class="btn btn-outline-secondary">← กลับแดชบอร์ด</a>
  </div>

  <form method="GET" class="row g-2 mb-3">
    <div class="col-md-6">
      <input type="text" name="q" value="{{ $q }}"
             class="form-control" placeholder="ค้นหา (ชื่อ / เลขบัตร / เบอร์โทร / หมู่บ้าน)">
    </div>
    <div class="col-md-2 d-grid">
      <button class="btn btn-primary">ค้นหา</button>
    </div>
    @if($q !== '')
      <div class="col-md-2 d-grid">
        <a href="{{ route('vhv.infected.list') }}" class="btn btn-outline-secondary">ล้างตัวกรอง</a>
      </div>
    @endif
  </form>

  <div class="card shadow-sm">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th style="width:70px">#</th>
              <th>ชื่อ-นามสกุล</th>
              <th style="width:160px">เลขบัตร</th>
              <th style="width:120px">เบอร์โทร</th>
              <th style="width:160px">หมู่บ้าน/พื้นที่</th>
              <th style="width:140px">วันที่ยืนยัน</th>
              <th style="width:120px">การจัดการ</th>
            </tr>
          </thead>
          <tbody>
            @forelse($patients as $i => $p)
              <tr>
                <td class="text-muted">{{ $patients->firstItem() + $i }}</td>
                <td class="fw-semibold">{{ $p->name ?? '-' }}</td>
                <td>{{ $p->cid ?? '-' }}</td>
                <td>{{ $p->phone ?? '-' }}</td>
                <td>{{ $p->village ?? '-' }}</td>
                <td>{{ optional($p->infected_at)->format('d/m/Y') ?? '-' }}</td>
                <td>
                  {{-- ปุ่มที่ต้องการ เช่น ส่งต่อ / ดูประวัติ --}}
                  {{-- <a href="..." class="btn btn-sm btn-outline-primary">ส่งต่อ</a> --}}
                </td>
              </tr>
            @empty
              <tr><td colspan="7" class="text-center text-muted py-4">ไม่มีข้อมูล</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    @if($patients->hasPages())
      <div class="card-footer">
        {{ $patients->links() }}
      </div>
    @endif
  </div>
</div>
@endsection
