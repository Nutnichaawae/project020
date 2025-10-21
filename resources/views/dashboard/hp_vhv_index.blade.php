{{-- resources/views/dashboard/hp_members_index.blade.php --}}
@extends('layouts.hp')

@section('title','ข้อมูลสมาชิก')

@push('head')
  <style>
    .table td, .table th { vertical-align: middle; }
  </style>
@endpush

@section('content')
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h4 class="mb-0">📋 ข้อมูลสมาชิก</h4>
    <a href="{{ route('hp.members.create') }}" class="btn btn-success">
      + เพิ่มสมาชิกใหม่
    </a>
  </div>

  {{-- ฟอร์มค้นหา/กรอง --}}
  <form method="get" class="row g-2 mb-3">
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

  <div class="card">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>ชื่อ</th>
              <th>เบอร์</th>
              <th>หมู่บ้าน</th>
              <th>วันที่</th>
              <th>อสม.ผู้รับผิดชอบ</th>
              <th class="text-center">ครัวเรือนที่ดูแล</th>
              <th class="text-end">การจัดการ</th>
            </tr>
          </thead>
          <tbody>
            @forelse($members as $m)
              @php
                // รองรับทั้ง withCount('households') และกรณีโหลดสัมพันธ์เฉย ๆ
                $hhCount = $m->households_count ?? ($m->households?->count() ?? 0);
                $modalId = 'hhModal-'.$m->id;
              @endphp
              <tr>
                <td class="fw-semibold">{{ $m->name }}</td>
                <td>{{ $m->phone ?? '-' }}</td>
                <td>{{ $m->village ?? '-' }}</td>
                <td>{{ optional($m->created_at)->format('d/m/Y') ?? '-' }}</td>
                <td>{{ $m->owner_name ?? '-' }}</td>

                <td class="text-center">
                  <button type="button"
                          class="btn btn-sm btn-outline-primary"
                          data-bs-toggle="modal"
                          data-bs-target="#{{ $modalId }}">
                    ดู ({{ $hhCount }})
                  </button>
                </td>

                <td class="text-end">
                  <a href="{{ route('hp.members.edit', $m->id) }}" class="btn btn-sm btn-warning">แก้ไข</a>
                  <form action="{{ route('hp.members.destroy', $m->id) }}" method="POST"
                        class="d-inline" onsubmit="return confirm('ยืนยันการลบ?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">ลบ</button>
                  </form>
                </td>
              </tr>

              