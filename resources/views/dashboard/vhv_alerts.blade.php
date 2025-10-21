@extends('layouts.app')

@section('content')
<style>
  /* ซ่อนแถบเก่าจาก layout ให้เหลือแถบใหม่สีน้ำเงินเท่านั้น */
  .container-fluid > .row > aside:not(.vhv-sidebar):first-of-type { display: none !important; }
  .container-fluid > .row > .col-lg-2:not(.vhv-sidebar):first-of-type { display: none !important; }
  .sidebar:not(.vhv-sidebar) { display: none !important; }

  /* การ์ด/ปุ่ม โทนอ่อน */
  .soft-card{ background:#fff; border-radius:18px; box-shadow:0 6px 18px rgba(13,110,253,.08); }
  .soft-card .title{ font-weight:700; color:#1f2937; }
  .kpi{ padding:16px; }
  .kpi .sub{ color:#6b7280; font-size:.9rem; }
  .kpi .big{ font-size:34px; font-weight:900; line-height:1; }
  .badge-soft{ font-size:.75rem; padding:.25rem .5rem; border-radius:999px; }
  .badge-green{ background:#e9fbe7; color:#209243; }
  .badge-purple{ background:#f0e9ff; color:#6d28d9; }
  .badge-pink{ background:#ffe8ea; color:#b4234d; }
  .badge-orange{ background:#fff1e6; color:#b45309; }
  .btn-soft{ border-radius:12px; padding:.6rem .9rem; font-weight:600; }
  .btn-green{ background:#16a34a; color:#fff; border:0; }
  .btn-red{ background:#dc2626; color:#fff; border:0; }
  .btn-gray{ background:#f3f4f6; color:#111827; border:1px solid #e5e7eb; }

  .panel-soft         { border-radius:14px; border:1px solid transparent; }
  .panel-danger-soft  { background:#f8d7da; border-color:#f5c2c7; }
  .panel-warning-soft { background:#fff3cd; border-color:#ffe69c; }
  .panel-info-soft    { background:#d1f0f9; border-color:#b6e7f5; }

  /* แถบเมนูใหม่สีน้ำเงิน */
  .vhv-sidebar {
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
  use Carbon\Carbon;

  // helper ลิงก์: ถ้ามี route ใช้ route, ถ้าไม่มีกลับไป url สำรอง
  function safe_href($name, $fallback){
      return RouteFacade::has($name) ? route($name) : url($fallback);
  }

  /* ====== กรองเฉพาะแจ้งเตือน HP → VHV/ALL และเรียงล่าสุดก่อน (ทำใน view เท่านั้น) ====== */
  $items = ($alerts instanceof \Illuminate\Contracts\Pagination\Paginator)
      ? $alerts->getCollection()
      : collect($alerts);

  $vhvAlerts = $items->filter(function($a){
      $from = strtolower((string)($a->source_role ?? $a->from_role ?? $a->from_org ?? $a->sender_role ?? ''));
      $to   = strtolower((string)($a->target_role ?? $a->to_role ?? $a->receiver_role ?? ''));
      $toOk = ($to === 'vhv' || $to === 'all' || $to === ''); // เผื่อไม่ได้ระบุผู้รับ
      return ($from === 'hp') && $toOk;
  })->sortByDesc(function($a){
      return $a->created_at ?? $a->meeting_datetime ?? now();
  })->values();

  /* ====== สถิติบนการ์ด ====== */
  $total = $vhvAlerts->count();
  $outbreakCount = $vhvAlerts->where(fn($a)=> !empty($a->is_outbreak))->count();
  $meetingCount  = $vhvAlerts->where(fn($a)=> !empty($a->meeting_datetime))->count();
  $recent7 = $vhvAlerts->filter(function($a){
      $d = $a->created_at ?? $a->meeting_datetime ?? null;
      try { $c = $d ? Carbon::parse($d) : null; } catch (\Exception $e) { $c = null; }
      return $c && $c->gte(Carbon::now()->subDays(7));
  })->count();

  /* ====== ข้อมูลกราฟ (6 เดือนล่าสุด) ====== */
  $months = collect();
  for($i=5; $i>=0; $i--){
    $m = Carbon::now()->subMonths($i);
    $months->push(['key'=>$m->format('Y-m'),'label'=>$m->translatedFormat('M y')]);
  }
  $byMonth = $months->map(function($m) use ($vhvAlerts){
    return $vhvAlerts->filter(function($a) use ($m){
      $d = $a->created_at ?? $a->meeting_datetime ?? null;
      try { $c = $d ? Carbon::parse($d) : null; } catch (\Exception $e) { $c = null; }
      return $c && $c->format('Y-m') === $m['key'];
    })->count();
  });

  $typeCounts = [
    'โรคระบาด' => $outbreakCount,
    'นัด/อบรม' => $meetingCount,
    'ทั่วไป'   => max($total - $outbreakCount - $meetingCount, 0),
  ];

  $latest10 = $vhvAlerts->take(10);
@endphp

<div class="container-fluid">
  <div class="row">
    {{-- ====== แถบเมนูใหม่ (กดได้แน่นอนด้วย fallback URL) ====== --}}
    <aside class="col-lg-2 vhv-sidebar d-none d-lg-block">
      <div class="d-flex align-items-center mb-2" style="gap:8px;">
        <span style="font-size:20px;">👩‍⚕️</span>
        <span class="fw-bold">อสม.</span>
      </div>
      <hr class="border-light opacity-25">
      <div class="menu-title">เมนู</div>
      <nav class="d-grid gap-1">
        <a href="{{ safe_href('vhv.dashboard', '/dashboard/vhv') }}">📊 แดชบอร์ด</a>
        <a href="{{ safe_href('vhv.info.index', '/dashboard/vhv/info') }}">🧑‍⚕️ ข้อมูล อสม.</a>
        <a href="{{ safe_href('vhv.areas.index', '/dashboard/vhv/areas') }}">🗺️ พื้นที่รับผิดชอบ</a>
        <a href="{{ safe_href('vhv.alerts.index', '/dashboard/vhv/alerts') }}" class="active-link">🔔 การแจ้งเตือน</a>
        <a href="{{ safe_href('vhv.forwards.index', '/dashboard/vhv/forwards') }}">📤 การส่งต่อข้อมูล</a>
        <a href="{{ safe_href('home', '/') }}">🏠 หน้าหลัก</a>
      </nav>
    </aside>

    {{-- ====== เนื้อหาหลัก: แดชบอร์ดการแจ้งเตือน ====== --}}
    <main class="col-lg-10 p-4" style="background:#f5f8ff;">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="mb-0 fw-bold">แดชบอร์ด <span class="text-muted fs-5">การแจ้งเตือน</span></h2>
        <div class="d-flex gap-2">
          <a href="{{ safe_href('vhv.forwards.create', '/dashboard/vhv/forwards/create') }}" class="btn btn-soft btn-green">📤 ส่งต่อข้อมูล</a>
          <a href="{{ safe_href('vhv.alerts.create', '/dashboard/vhv/alerts/create') }}" class="btn btn-soft btn-red">🔔 สร้างการแจ้งเตือน</a>
          <a href="{{ safe_href('vhv.settings', '/dashboard/vhv/settings') }}" class="btn btn-soft btn-gray">⚙️ ตั้งค่า</a>
        </div>
      </div>

      {{-- KPI --}}
      <div class="row g-3 mb-3">
        <div class="col-md-3"><a class="text-decoration-none" href="{{ safe_href('vhv.alerts.index', '/dashboard/vhv/alerts') }}"><div class="soft-card kpi"><div class="d-flex justify-content-between"><div><div class="title">การแจ้งเตือน</div><div class="sub">ทั้งหมด</div></div><div>🔔</div></div><div class="big mt-2">{{ $total }}</div><span class="badge-soft badge-purple">Alerts</span></div></a></div>
        <div class="col-md-3"><a class="text-decoration-none" href="{{ safe_href('vhv.alerts.index', '/dashboard/vhv/alerts?type=meeting') }}"><div class="soft-card kpi"><div class="d-flex justify-content-between"><div><div class="title">นัด/อบรม</div><div class="sub">ทั้งหมด</div></div><div>📅</div></div><div class="big mt-2">{{ $meetingCount }}</div><span class="badge-soft badge-green">Schedule</span></div></a></div>
        <div class="col-md-3"><a class="text-decoration-none" href="{{ safe_href('vhv.alerts.index', '/dashboard/vhv/alerts?type=outbreak') }}"><div class="soft-card kpi"><div class="d-flex justify-content-between"><div><div class="title">โรคระบาด</div><div class="sub">แจ้งเตือน</div></div><div>🦠</div></div><div class="big mt-2">{{ $outbreakCount }}</div><span class="badge-soft badge-pink">Watchlist</span></div></a></div>
        <div class="col-md-3"><a class="text-decoration-none" href="{{ safe_href('vhv.alerts.index', '/dashboard/vhv/alerts?range=7d') }}"><div class="soft-card kpi"><div class="d-flex justify-content-between"><div><div class="title">ล่าสุด</div><div class="sub">ใน 7 วัน</div></div><div>⏱️</div></div><div class="big mt-2">{{ $recent7 }}</div><span class="badge-soft badge-orange">Recent</span></div></a></div>
      </div>

      {{-- กราฟ --}}
      <div class="row g-3">
        <div class="col-lg-7">
          <div class="soft-card p-3">
            <div class="fw-bold mb-2">จำนวนการแจ้งเตือนรายเดือน</div>
            <canvas id="alertsLine"></canvas>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="soft-card p-3">
            <div class="fw-bold mb-2">สัดส่วนประเภทแจ้งเตือน</div>
            <canvas id="alertsPie"></canvas>
          </div>
        </div>
      </div>

      {{-- รายการล่าสุด --}}
      <div class="soft-card p-3 mt-3">
        <div class="fw-bold mb-2">รายการล่าสุด</div>
        @forelse($latest10 as $alert)
          @php
            $panelClass = 'panel-warning-soft'; $icon='⚠️'; $titlePrefix='แจ้งเตือน:';
            if(!empty($alert->is_outbreak)){ $panelClass='panel-danger-soft'; $icon='⚠️'; $titlePrefix='แจ้งเตือน:'; }
            elseif(!empty($alert->meeting_datetime)){ $panelClass='panel-info-soft'; $icon='📌'; $titlePrefix='การอบรม/นัดหมาย:'; }
          @endphp

          {{-- คลิกที่การ์ดเพื่อดูรายละเอียด (fallback ไปหน้ารายการรวมถ้าไม่มี show route) --}}
          <a class="text-decoration-none d-block" href="{{ safe_href('vhv.alerts.show', '/dashboard/vhv/alerts') }}">
            <div class="panel-soft {{ $panelClass }} p-3 mb-2">
              <div class="fw-semibold mb-1">{{ $icon }} <span class="me-1">{{ $titlePrefix }}</span>{{ $alert->title }}</div>
              <div class="text-muted">
                @if(!empty($alert->is_outbreak))
                  @if(!empty($alert->disease_name)) 🦠 โรค: <strong>{{ $alert->disease_name }}</strong>@endif
                  @if(!empty($alert->affected_area)) <span class="ms-2">พื้นที่: <strong>{{ $alert->affected_area }}</strong></span>@endif
                  @if(!empty($alert->approx_cases)) <span class="ms-2">ผู้ป่วยโดยประมาณ: <strong>{{ $alert->approx_cases }}</strong> ราย</span>@endif
                @elseif(!empty($alert->meeting_datetime))
                  <div>วันที่: <strong>{{ \Carbon\Carbon::parse($alert->meeting_datetime)->format('d/m/Y') }}</strong>
                    <span class="ms-2">เวลา: <strong>{{ \Carbon\Carbon::parse($alert->meeting_datetime)->format('H:i') }}</strong></span></div>
                  @if(!empty($alert->detail))<div>รายละเอียด: <em>{{ $alert->detail }}</em></div>@endif
                @else
                  @if(!empty($alert->detail))<div>{{ $alert->detail }}</div>@else<div>-</div>@endif
                @endif
              </div>
              <div class="small text-muted mt-1">วันที่สร้าง: {{ optional($alert->created_at)->format('d/m/Y H:i') }}</div>
            </div>
          </a>
        @empty
          <div class="text-muted">ไม่มีรายการ</div>
        @endforelse
      </div>
    </main>
  </div>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Line: alerts per month
  const lineCtx = document.getElementById('alertsLine').getContext('2d');
  new Chart(lineCtx, {
    type: 'line',
    data: {
      labels: {!! json_encode($months->pluck('label')) !!},
      datasets: [{
        label: 'Alerts',
        data: {!! json_encode($byMonth) !!},
        fill: true,
        tension: .35
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true, ticks: { precision:0 } } }
    }
  });

  // Pie: type proportions
  const pieCtx = document.getElementById('alertsPie').getContext('2d');
  new Chart(pieCtx, {
    type: 'pie',
    data: {
      labels: {!! json_encode(array_keys($typeCounts)) !!},
      datasets: [{ data: {!! json_encode(array_values($typeCounts)) !!} }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
  });
</script>
@endsection
