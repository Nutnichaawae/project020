{{-- resources/views/dashboard/vhv.blade.php --}}
@php


  /* ลิงก์หลัก (มี fallback) */
  $toDashboard     = Route::has('vhv.dashboard')      ? route('vhv.dashboard')      : url('/dashboard/vhv');
  $toInfo          = Route::has('vhv.info')           ? route('vhv.info')           : url('/dashboard/vhv/info');
  $toArea          = Route::has('vhv.area')           ? route('vhv.area')           : url('/dashboard/vhv/area');
  $toAlerts        = Route::has('vhv.alerts')         ? route('vhv.alerts')         : url('/dashboard/vhv/alerts');
  $toForward       = Route::has('vhv.forward')        ? route('vhv.forward')        : url('/dashboard/vhv/forward');
  $toForwardCreate = Route::has('vhv.forward.create') ? route('vhv.forward.create') : url('/dashboard/vhv/forward/create');
  $toHome          = Route::has('home')               ? route('home')               : url('/');

  /* ค่ากราฟเริ่มต้น */
  $months = $months ?? ['ม.ค.','ก.พ.','มี.ค.','เม.ย.','พ.ค.','มิ.ย.','ก.ค.','ส.ค.','ก.ย.','ต.ค.','พ.ย.','ธ.ค.'];
  $patientsPerMonth = $patientsPerMonth ?? array_fill(0,12,0);
  $symptomLabels = $symptomLabels ?? [];
  $symptomCounts = $symptomCounts ?? [];
@endphp
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>แดชบอร์ด อสม.</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body{background:#f6f9ff}
    .topbar{background:#1e74ff;color:#fff}
    .sidebar{min-height:100vh;background:#0d6efd;color:#fff;padding:18px}
    .sidebar a{color:#fff;text-decoration:none;display:block;margin:.45rem 0}
    .sidebar a:hover,.sidebar a.active{background:rgba(255,255,255,.15);border-radius:8px;padding-left:8px}
    .card{border-radius:14px}
    .deal-grid{row-gap:12px}
    .deal-card{
      position:relative;background:#fff;border:1px solid #eef0f4;border-radius:18px;
      padding:16px 16px 14px;box-shadow:0 2px 6px rgba(16,24,40,.04);
      transition:transform .12s ease, box-shadow .12s ease;min-height:104px; cursor:pointer;
    }
    .deal-card:hover{transform:translateY(-2px);box-shadow:0 10px 22px rgba(16,24,40,.10)}
    .deal-title{font-weight:700;color:#111827;margin-bottom:4px;line-height:1.2}
    .deal-amount{color:#667085;font-weight:600;font-size:14px}
    .deal-figure{font-size:32px;font-weight:800;color:#111827;line-height:1;margin-top:2px}
    .deal-badge{display:inline-block;padding:4px 10px;border-radius:999px;font-size:12px;font-weight:600;background:#ecfdf3;color:#16a34a}
    .deal-icon{position:absolute;right:12px;top:12px;width:32px;height:32px;border-radius:999px;display:grid;place-items:center;color:#fff;font-weight:800;font-size:16px}
    .ic-blue{background:#1e74ff}.ic-green{background:#22c55e}.ic-red{background:#ef4444}.ic-amber{background:#f59e0b}.ic-purple{background:#6f42c1}
  </style>
</head>
<body>

  {{-- Topbar --}}
  <div class="topbar py-3 mb-3">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <div class="fw-bold">🧑‍⚕️ อสม.</div>
      <div class="d-none d-md-flex gap-3">
        <a class="text-white text-decoration-none" href="{{ $toDashboard }}">แดชบอร์ด</a>
        <a class="text-white text-decoration-none" href="{{ $toInfo }}">ข้อมูล อสม.</a>
        <a class="text-white text-decoration-none" href="{{ $toArea }}">พื้นที่รับผิดชอบ</a>
        <a class="text-white text-decoration-none" href="{{ $toAlerts }}">การแจ้งเตือน</a>
        <a class="text-white text-decoration-none" href="{{ $toForward }}">การส่งต่อข้อมูล</a>
      </div>
    </div>
  </div>

  <div class="container-fluid">
    <div class="row">
      {{-- Sidebar --}}
      <aside class="col-lg-2 d-none d-lg-block sidebar">
        <h5 class="fw-bold mb-3">เมนู</h5>
        <a href="{{ $toDashboard }}" class="active">📊 แดชบอร์ด</a>
        <a href="{{ $toInfo }}">📋 ข้อมูล อสม.</a>
        <a href="{{ $toArea }}">🗺️ พื้นที่รับผิดชอบ</a>
        <a href="{{ $toAlerts }}">🔔 การแจ้งเตือน</a>
        <a href="{{ $toForward }}">📤 การส่งต่อข้อมูล</a>
        <a href="{{ $toHome }}">🏠 หน้าหลัก</a>
      </aside>

      {{-- Main --}}
      <main class="col-lg-10 p-3">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <h4 class="mb-0">📊 แดชบอร์ด อสม.</h4>
          <div class="d-flex gap-2">
            <a href="{{ $toForwardCreate }}" class="btn btn-success">📤 ส่งต่อข้อมูล</a>
            <a href="{{ $toAlerts }}" class="btn btn-danger">🔔 การแจ้งเตือน</a>
          </div>
        </div>

        {{-- KPI Cards (4 ใบ) --}}
        <div class="row deal-grid mb-4">
          <div class="col-12 col-sm-6 col-xl-3">
            <div class="deal-card" onclick="location.href='{{ $toInfo }}'">
              <div class="deal-icon ic-blue">👥</div>
              <div class="deal-title">จำนวน อสม.</div>
              <div class="deal-amount">ทั้งหมด</div>
              <div class="deal-figure">{{ number_format($totalMembers ?? 0) }}</div>
              <span class="deal-badge">Active</span>
            </div>
          </div>

          <div class="col-12 col-sm-6 col-xl-3">
            <div class="deal-card" onclick="location.href='{{ $toArea }}'">
              <div class="deal-icon ic-green">🏠</div>
              <div class="deal-title">ครัวเรือนที่ดูแล</div>
              <div class="deal-amount">ปัจจุบัน</div>
              <div class="deal-figure">{{ number_format($householdsCount ?? 0) }}</div>
              <span class="deal-badge" style="background:#eef2ff;color:#4f46e5;">Coverage</span>
            </div>
          </div>

          <div class="col-12 col-sm-6 col-xl-3">
            <div class="deal-card" onclick="location.href='{{ $toForward }}'">
              <div class="deal-icon ic-amber">📤</div>
              <div class="deal-title">การส่งต่อ</div>
              <div class="deal-amount">รายการทั้งหมด</div>
              <div class="deal-figure">{{ number_format($forwards ?? 0) }}</div>
              <span class="deal-badge" style="background:#fff7ed;color:#b45309;">Queue</span>
            </div>
          </div>

          <div class="col-12 col-sm-6 col-xl-3">
            <div class="deal-card" onclick="location.href='{{ $toAlerts }}'">
              <div class="deal-icon ic-purple">🔔</div>
              <div class="deal-title">การแจ้งเตือน</div>
              <div class="deal-amount">ทั้งหมด</div>
              <div class="deal-figure">{{ number_format($alertsCount ?? 0) }}</div>
              <span class="deal-badge" style="background:#f5f3ff;color:#6d28d9;">Alerts</span>
            </div>
          </div>
        </div>

        {{-- Charts --}}
       
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    /* กราฟ */
    const months = {!! json_encode($months) !!};
    const patientsMonthly = {!! json_encode($patientsPerMonth) !!};
    const symptomLabels   = {!! json_encode($symptomLabels) !!};
    const symptomCounts   = {!! json_encode($symptomCounts) !!};

    new Chart(document.getElementById('lineChart'), {
      type: 'line',
      data: { labels: months, datasets: [{
        label: 'จำนวนผู้ป่วย',
        data: patientsMonthly,
        borderColor: '#ef4444',
        backgroundColor: 'rgba(239,68,68,0.12)',
        tension: 0.35, fill: true, pointRadius: 3
      }]},
      options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }, plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('pieChart'), {
      type: 'pie',
      data: {
        labels: (symptomLabels && symptomLabels.length) ? symptomLabels : ['ไม่มีข้อมูล'],
        datasets: [{ data: (symptomCounts && symptomCounts.length) ? symptomCounts : [1],
          backgroundColor: ['#1976ff','#22c55e','#ffb020','#ef4444','#6f42c1','#0ea5e9'] }]
      },
      options: { responsive: true }
    });
  </script>
</body>
</html>
