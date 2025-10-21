@php
  // หน้าไหนถูกเลือก จะส่งค่า $active มาจากหน้าแต่ละหน้า
  $active = $active ?? '';
  // class helper
  $is = fn($k) => $active === $k ? 'bg-primary bg-opacity-10 rounded-3 ps-2' : '';
@endphp

<aside class="vhv-sidebar h-100 p-3">
  <div class="fw-bold mb-3">เมนู</div>

  <nav class="d-flex flex-column gap-2">

    <a href="{{ route('vhv.dashboard') }}"
       class="text-decoration-none d-flex align-items-center gap-2 py-2 px-2 {{ $is('dashboard') }}">
      📊 <span>แดชบอร์ด</span>
    </a>

    <a href="{{ route('vhv.info') }}"
       class="text-decoration-none d-flex align-items-center gap-2 py-2 px-2 {{ $is('info') }}">
      📝 <span>ข้อมูล อสม.</span>
    </a>

    <a href="{{ route('vhv.area') }}"
       class="text-decoration-none d-flex align-items-center gap-2 py-2 px-2 {{ $is('area') }}">
      🌍 <span>พื้นที่รับผิดชอบ</span>
    </a>

    <a href="{{ route('vhv.alerts') }}"
       class="text-decoration-none d-flex align-items-center gap-2 py-2 px-2 {{ $is('alerts') }}">
      📣 <span>การแจ้งเตือน</span>
    </a>

    <a href="{{ route('vhv.forward') }}"
       class="text-decoration-none d-flex align-items-center gap-2 py-2 px-2 {{ $is('forward') }}">
      📤 <span>การส่งต่อข้อมูล</span>
    </a>

    <a href="{{ route('home') }}"
       class="text-decoration-none d-flex align-items-center gap-2 py-2 px-2">
      🏠 <span>กลับหน้าหลัก</span>
    </a>
  </nav>
</aside>

<style>
  .vhv-sidebar a { color:#0d6efd; }
  .vhv-sidebar a:hover { background: rgba(13,110,253,.08); border-radius:.5rem; }
  .vhv-sidebar a span { color:#212529; } /* ข้อความอ่านง่าย */
</style>
