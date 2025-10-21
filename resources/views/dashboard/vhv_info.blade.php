@extends('layouts.app')

@section('content')
<style>
  .container-fluid > .row > aside:not(.vhv-sidebar):first-of-type { display:none !important; }
  .container-fluid > .row > .col-lg-2:not(.vhv-sidebar):first-of-type { display:none !important; }
  .sidebar:not(.vhv-sidebar) { display:none !important; }
  .vhv-sidebar{
    background: linear-gradient(180deg,#0d6efd,#1369ff 60%, #0b5ed7);
    color:#fff; min-height:100vh; padding:16px 14px;
    border-right:1px solid rgba(255,255,255,.15); border-radius:12px;
  }
  .vhv-sidebar .menu-title{ font-weight:700; margin:6px 0 10px; }
  .vhv-sidebar a{ display:block; color:#fff; text-decoration:none; padding:8px 10px; border-radius:10px; }
  .vhv-sidebar a:hover{ background:rgba(255,255,255,.12); }
  .vhv-sidebar .active-link{ background:rgba(255,255,255,.18); box-shadow: inset 0 0 0 1px rgba(255,255,255,.15); }
</style>

@php
  use Illuminate\Support\Facades\Route as RouteFacade;

  function _action($name, $fallback = '#', $params = []) {
      return RouteFacade::has($name) ? route($name, $params) : $fallback;
  }
  function _href($name, $fallback){
    return RouteFacade::has($name) ? route($name) : url($fallback);
  }

  // เตรียมแม่แบบ URL สำหรับอัปเดต (ถ้ามี route ใช้ route; ถ้าไม่มีใช้ fallback)
  $hasUpdateRoute = RouteFacade::has('vhv.info.update');
  // ใช้คำว่า ID_PLACEHOLDER แล้วค่อย replace ใน JS
  $updateUrlTemplate = $hasUpdateRoute
      ? route('vhv.info.update', ['id' => 'ID_PLACEHOLDER'])
      : url('/dashboard/vhv/info/ID_PLACEHOLDER'); // ปรับ fallback ตามโครง URL ของคุณได้
@endphp

<div class="container-fluid px-0">
  <div class="row g-0">
    {{-- Sidebar อสม. (ใหม่) --}}
    <aside class="col-lg-2 vhv-sidebar d-none d-lg-block">
      <div class="d-flex align-items-center mb-2" style="gap:8px;">
        <span style="font-size:20px;">👩‍⚕️</span>
        <span class="fw-bold">อสม.</span>
      </div>
      <hr class="border-light opacity-25">
      <div class="menu-title">เมนู</div>
      <nav class="d-grid gap-1">
        <a href="{{ _href('vhv.dashboard', '/dashboard/vhv') }}">📊 แดชบอร์ด</a>
        <a href="{{ _href('vhv.info', '/dashboard/vhv/info') }}" class="active-link">🧑‍⚕️ ข้อมูล อสม.</a>
        <a href="{{ _href('vhv.areas.index', '/dashboard/vhv/areas') }}">🗺️ พื้นที่รับผิดชอบ</a>
        <a href="{{ _href('vhv.alerts.index', '/dashboard/vhv/alerts') }}">🔔 การแจ้งเตือน</a>
        <a href="{{ _href('vhv.forward', '/dashboard/vhv/forward') }}">📤 การส่งต่อข้อมูล</a>
        <a href="{{ _href('home', '/') }}">🏠 หน้าหลัก</a>
      </nav>
    </aside>

    {{-- Main (เดิม + ปุ่มเพิ่ม/แก้/ลบ) --}}
    <main class="col-lg-10 p-4">
      <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
        <div class="d-flex align-items-center gap-3">
          <h3 class="mb-2 mb-lg-0">📋 ข้อมูล อสม. (รวม)</h3>
          <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#createModal">➕ เพิ่ม อสม.</button>
        </div>
        <div class="text-muted">จำนวนทั้งหมด: <strong>{{ number_format($total) }}</strong> คน</div>
      </div>

      <p class="text-muted">ตารางข้อมูล อสม. ที่ดูแลในพื้นที่ พร้อมค้นหา</p>

      {{-- ค้นหา --}}
      <form method="GET" class="row g-2 mb-3">
        <div class="col-md-6">
          <input type="text" name="q" value="{{ $q }}"
                 class="form-control" placeholder="ค้นหา (ชื่อ / เบอร์ / หมู่บ้าน / ครัวเรือน)">
        </div>
        <div class="col-md-2 d-grid">
          <button class="btn btn-primary">ค้นหา</button>
        </div>
        @if($q !== '')
          <div class="col-md-2 d-grid">
            <a href="{{ route('vhv.info') }}" class="btn btn-outline-secondary">ล้างตัวกรอง</a>
          </div>
        @endif
      </form>

      {{-- ตารางรายชื่อ --}}
      <div class="card shadow-sm">
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
              <thead class="table-primary">
                <tr class="text-center">
                  <th style="width:120px">ID</th>
                  <th class="text-start">ชื่อ-นามสกุล</th>
                  <th style="width:160px">เบอร์โทร</th>
                  <th style="width:120px">พื้นที่รับผิดชอบ</th>
                  <th style="width:240px">ครัวเรือนที่ดูแล</th>
                  <th style="width:220px">การจัดการ</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($members as $m)
                  <tr>
                    <td class="text-center">V-{{ str_pad($m->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td class="text-start">{{ $m->name }}</td>
                    <td class="text-center">{{ $m->phone ?? '-' }}</td>
                    <td class="text-center">{{ $m->village ?? '-' }}</td>
                    <td class="text-start">{{ $m->household_range ?? '-' }}</td>
                    <td class="text-center">
                      <div class="d-inline-flex gap-2">
                        {{-- รายละเอียด --}}
                        <button type="button"
                                class="btn btn-sm btn-info text-white"
                                data-bs-toggle="modal"
                                data-bs-target="#showModal"
                                data-id="{{ $m->id }}"
                                data-name="{{ $m->name }}"
                                data-phone="{{ $m->phone }}"
                                data-village="{{ $m->village }}"
                                data-household="{{ $m->household_range }}">
                          รายละเอียด
                        </button>

                        {{-- แก้ไข --}}
                        <button type="button"
                                class="btn btn-sm btn-warning text-dark"
                                data-bs-toggle="modal"
                                data-bs-target="#editModal"
                                data-id="{{ $m->id }}"
                                data-name="{{ $m->name }}"
                                data-phone="{{ $m->phone }}"
                                data-village="{{ $m->village }}"
                                data-household="{{ $m->household_range }}">
                          แก้ไข
                        </button>

                        {{-- ลบ --}}
                        <form action="{{ _action('vhv.info.destroy', '#', $m->id) }}"
                              method="POST" class="d-inline delete-form">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-sm btn-danger">ลบ</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6" class="text-center text-muted py-4">ไม่พบข้อมูล</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        @if ($members->hasPages())
          <div class="card-footer">
            {{ $members->links() }}
          </div>
        @endif
      </div>
    </main>
  </div>
</div>

{{-- ===================== Modals ===================== --}}

{{-- Create --}}
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="POST" action="{{ _action('vhv.info.store','#') }}">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">➕ เพิ่ม อสม.</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
          <label class="form-label">ชื่อ-นามสกุล <span class="text-danger">*</span></label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-2">
          <label class="form-label">เบอร์โทร</label>
          <input type="text" name="phone" class="form-control">
        </div>
        <div class="mb-2">
          <label class="form-label">พื้นที่รับผิดชอบ (หมู่บ้าน)</label>
          <input type="text" name="village" class="form-control">
        </div>
        <div class="mb-2">
          <label class="form-label">ครัวเรือนที่ดูแล</label>
          <input type="text" name="household_range" class="form-control" placeholder="เช่น บ้านเลขที่ 1-20">
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success">บันทึก</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">ยกเลิก</button>
      </div>
    </form>
  </div>
</div>

{{-- Edit --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="editForm" class="modal-content" method="POST" action="#">
      @csrf
      @method('PUT')
      <div class="modal-header">
        <h5 class="modal-title">✏️ แก้ไขข้อมูล อสม.</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="edit_id">
        <div class="mb-2">
          <label class="form-label">ชื่อ-นามสกุล <span class="text-danger">*</span></label>
          <input type="text" name="name" id="edit_name" class="form-control" required>
        </div>
        <div class="mb-2">
          <label class="form-label">เบอร์โทร</label>
          <input type="text" name="phone" id="edit_phone" class="form-control">
        </div>
        <div class="mb-2">
          <label class="form-label">พื้นที่รับผิดชอบ (หมู่บ้าน)</label>
          <input type="text" name="village" id="edit_village" class="form-control">
        </div>
        <div class="mb-2">
          <label class="form-label">ครัวเรือนที่ดูแล</label>
          <input type="text" name="household_range" id="edit_household" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-warning text-dark">อัปเดต</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">ยกเลิก</button>
      </div>
    </form>
  </div>
</div>

{{-- Show --}}
<div class="modal fade" id="showModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">รายละเอียด อสม.</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <dl class="row mb-0">
          <dt class="col-4">ชื่อ-นามสกุล</dt><dd class="col-8" id="show_name">-</dd>
          <dt class="col-4">เบอร์โทร</dt><dd class="col-8" id="show_phone">-</dd>
          <dt class="col-4">พื้นที่รับผิดชอบ</dt><dd class="col-8" id="show_village">-</dd>
          <dt class="col-4">ครัวเรือนที่ดูแล</dt><dd class="col-8" id="show_household">-</dd>
        </dl>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline-secondary" data-bs-dismiss="modal">ปิด</button>
      </div>
    </div>
  </div>
</div>

{{-- ===================== Scripts ===================== --}}
<script>
document.addEventListener('DOMContentLoaded', function(){

  // ยืนยันลบ
  document.querySelectorAll('form.delete-form').forEach(function(fm){
    fm.addEventListener('submit', function(e){
      if (!confirm('ยืนยันการลบข้อมูล อสม. นี้หรือไม่?')) e.preventDefault();
    });
  });

  // รายละเอียด
  const showModal = document.getElementById('showModal');
  showModal.addEventListener('show.bs.modal', function (ev) {
    const btn = ev.relatedTarget;
    document.getElementById('show_name').textContent      = btn.getAttribute('data-name') || '-';
    document.getElementById('show_phone').textContent     = btn.getAttribute('data-phone') || '-';
    document.getElementById('show_village').textContent   = btn.getAttribute('data-village') || '-';
    document.getElementById('show_household').textContent = btn.getAttribute('data-household') || '-';
  });

  // แก้ไข
  const editModal = document.getElementById('editModal');
  editModal.addEventListener('show.bs.modal', function (ev) {
    const btn = ev.relatedTarget;
    const id  = btn.getAttribute('data-id');

    // กรอกค่าลงฟอร์ม
    document.getElementById('edit_id').value        = id;
    document.getElementById('edit_name').value      = btn.getAttribute('data-name') || '';
    document.getElementById('edit_phone').value     = btn.getAttribute('data-phone') || '';
    document.getElementById('edit_village').value   = btn.getAttribute('data-village') || '';
    document.getElementById('edit_household').value = btn.getAttribute('data-household') || '';

    // ตั้ง action ของฟอร์มจากแม่แบบที่เตรียมใน Blade (ปลอดภัยแม้ไม่มี route)
    const form = document.getElementById('editForm');
    const template = @json($updateUrlTemplate); // e.g. "/vhv/info/ID_PLACEHOLDER" หรือ route จริง
    form.action = template.replace('ID_PLACEHOLDER', id);
  });

});
</script>
@endsection
