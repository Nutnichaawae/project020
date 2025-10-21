{{-- resources/views/dashboard/admin.blade.php --}}
@php
  use Illuminate\Support\Facades\Route as R;

  /** ป้องกัน route หาย */
  $href = fn(string $name, string $fallback) => R::has($name) ? route($name) : url($fallback);

  /** ปุ่มท็อปบาร์ */
  $urlSendData   = $href('hp.forwards','/dashboard/hp/forwards');
  $urlAlerts     = $href('hp.alerts','/dashboard/hp/alerts');
  $urlSettings   = $href('admin.dashboard','/dashboard/admin');  // ตั้งค่า/หน้าแอดมินเอง
  $urlHome       = $href('home','/');

  /** เมนูซ้าย */
  $urlAdminDash  = $href('admin.dashboard','/dashboard/admin');
  $urlUsers      = $href('admin.users.index','/dashboard/admin/users');
  $urlRoles      = $href('admin.roles.index','/dashboard/admin/roles');
  $urlBroadcast  = $href('admin.broadcast','/dashboard/admin/broadcast');
  $urlReports    = $href('hp.trainings.index','/dashboard/hp/trainings'); // สมมติใช้แทนรายงาน
  $urlSystem     = $href('hp.members.index','/dashboard/hp/members');     // สมมติใช้แทนข้อมูลระบบ

  /** ค่าที่ controller อาจยังไม่ส่ง ก็มี fallback ให้แสดงได้ทันที */
  $kpi = [
    'users'        => $totalUsers       ?? 0,
    'roles'        => $totalRoles       ?? 0,
    'infected'     => $infectedTotal    ?? 12, // สมมติ
    'forwards'     => $totalRecords     ?? 13, // สมมติ
    'alerts'       => $activeAlerts     ?? 2,
  ];

  $months        = $months        ?? ['ม.ค.','ก.พ.','มี.ค.','เม.ย.','พ.ค.','มิ.ย.','ก.ค.','ส.ค.','ก.ย.','ต.ค.','พ.ย.','ธ.ค.'];
  $usersPerMonth = $usersPerMonth ?? [1,0,2,4,3,2,6,0,1,0,0,0];
  $roleLabels    = $roleLabels    ?? ['Admin','HP','VHV','อื่นๆ'];
  $roleCounts    = $roleCounts    ?? [3,7,20,2];

  $latestUsers      = $latestUsers      ?? [];
  $latestActivities = $latestActivities ?? [];
@endphp
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>แดชบอร์ด ผู้ดูแลระบบ</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    :root{
      --hp-blue:#1166ff; --hp-blue-dark:#0b4bd6; --hp-bg:#f6f8fb; --hp-card:#ffffff;
      --hp-shadow:0 10px 24px rgba(16,24,40,.08); --hp-soft:0 4px 14px rgba(16,24,40,.06);
    }
    body{ background:var(--hp-bg); }
    .wrap{ display:flex; min-height:100vh; }
    /* Sidebar */
    .side{ width:260px; background:var(--hp-blue); color:#fff; padding:16px 14px; }
    .brand{ font-weight:800; display:flex; align-items:center; gap:8px; }
    .menu-title{ font-weight:700; opacity:.95; margin:10px 0 12px; }
    .nav-linkx{ display:flex; align-items:center; gap:10px; color:#fff; text-decoration:none;
      padding:10px 12px; border-radius:10px; margin:4px 0; font-weight:600; }
    .nav-linkx:hover{ background:rgba(255,255,255,.18); }
    .nav-linkx.active{ background:var(--hp-blue-dark); box-shadow: inset 0 0 0 1px rgba(255,255,255,.15); }

    /* Main */
    .main{ flex:1; padding:18px; }
    .topbar{ background:var(--hp-blue); color:#fff; padding:10px 16px; border-radius:12px;
      margin-bottom:16px; display:flex; align-items:center; justify-content:space-between; }
    .title{ display:flex; align-items:center; gap:10px; font-weight:800; }

    /* KPI */
    .kpi{ background:var(--hp-card); border:1px solid #eef0f4; border-radius:16px; padding:16px; box-shadow:var(--hp-soft); }
    .k-title{ font-weight:700; color:#111827; }
    .k-num{ font-size:34px; font-weight:900; color:#111827; }
    .badge-soft{ display:inline-block; padding:4px 10px; border-radius:999px; font-size:12px; font-weight:700; }
    .b-green{ background:#ecfdf3; color:#16a34a; } .b-indigo{ background:#eef2ff; color:#4f46e5; }
    .b-red{ background:#fee2e2; color:#b91c1c; } .b-amber{ background:#fff7ed; color:#b45309; }

    .cardx{ background:#fff; border:1px solid #eef0f4; border-radius:16px; box-shadow:var(--hp-soft); }
    .cardx .card-header{ background:#fff; border-bottom:1px solid #eef0f4; border-top-left-radius:16px; border-top-right-radius:16px; font-weight:800; }
    .table td,.table th{ vertical-align:middle; }
    @media (max-width: 991.98px){ .side{ display:none; } .main{ padding:10px; } }
  </style>
</head>
<body>
<div class="wrap">
  {{-- Sidebar --}}
  <aside class="side">
    <div class="brand mb-3">
      <span>🛡️</span> <span>แอดมิน</span>
    </div>
    <div class="menu-title">เมนู</div>
    <a class="nav-linkx active" href="{{ $urlAdminDash }}">📊 แดชบอร์ด</a>
    <a class="nav-linkx" href="{{ $urlSystem }}">📁 ข้อมูลระบบ</a>
    <a class="nav-linkx" href="{{ $urlUsers }}">👥 ผู้ใช้</a>
    <a class="nav-linkx" href="{{ $urlRoles }}">🔑 บทบาท/สิทธิ์</a>
    <a class="nav-linkx" href="{{ $urlBroadcast }}">📣 ประกาศ/บรอดแคสต์</a>
    <a class="nav-linkx" href="{{ $urlReports }}">📑 รายงาน</a>
    <a class="nav-linkx" href="{{ $urlHome }}">🏠 หน้าหลัก</a>
  </aside>

  {{-- Main --}}
  <main class="main">
    {{-- Topbar --}}
    <div class="topbar">
      <div class="title">
        <span style="font-size:20px">📚</span>
        <span>แดชบอร์ด ผู้ดูแลระบบ</span>
      </div>
      <div class="d-flex gap-2">
        <a class="btn btn-success btn-sm" href="{{ $urlSendData }}">📤 ส่งต่อข้อมูล</a>
        <a class="btn btn-warning btn-sm" href="{{ $urlAlerts }}">🔔 การแจ้งเตือน</a>
        <a class="btn btn-outline-light btn-sm" href="{{ $urlSettings }}">⚙️ ตั้งค่า</a>
      </div>
    </div>

    {{-- KPIs --}}
    <div class="row g-3 mb-3">
      <div class="col-12 col-md-6 col-xl-3">
        <div class="kpi h-100">
          <div class="d-flex justify-content-between"><div class="k-title">จำนวนผู้ใช้</div><div>👥</div></div>
          <div class="k-num">{{ number_format($kpi['users']) }}</div>
          <span class="badge-soft b-green">Active</span>
        </div>
      </div>
      <div class="col-12 col-md-6 col-xl-3">
        <div class="kpi h-100">
          <div class="d-flex justify-content-between"><div class="k-title">บทบาท/สิทธิ์</div><div>🔑</div></div>
          <div class="k-num">{{ number_format($kpi['roles']) }}</div>
          <span class="badge-soft b-indigo">Roles</span>
        </div>
      </div>
      <div class="col-12 col-md-6 col-xl-3">
        <div class="kpi h-100">
          <div class="d-flex justify-content-between"><div class="k-title">ผู้ป่วยติดเชื้อ</div><div>🦠</div></div>
          <div class="k-num text-danger">{{ number_format($kpi['infected']) }}</div>
          <span class="badge-soft b-red">Watchlist</span>
        </div>
      </div>
      <div class="col-12 col-md-6 col-xl-3">
        <div class="kpi h-100">
          <div class="d-flex justify-content-between"><div class="k-title">การส่งต่อ</div><div>📤</div></div>
          <div class="k-num">{{ number_format($kpi['forwards']) }}</div>
          <span class="badge-soft b-amber">Queue</span>
        </div>
      </div>
      <div class="col-12 col-md-6 col-xl-3">
        <div class="kpi h-100">
          <div class="d-flex justify-content-between"><div class="k-title">การแจ้งเตือน</div><div>🔔</div></div>
          <div class="k-num">{{ number_format($kpi['alerts']) }}</div>
          <span class="badge-soft b-indigo">Alerts</span>
        </div>
      </div>
    </div>

    {{-- Charts --}}
    <div class="row g-3">
      <div class="col-lg-6">
        <div class="cardx">
          <div class="card-header">จำนวนผู้ใช้รายเดือน</div>
          <div class="card-body">
            <canvas id="lineChart"></canvas>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="cardx">
          <div class="card-header">สัดส่วนบทบาทผู้ใช้</div>
          <div class="card-body">
            <canvas id="pieChart"></canvas>
          </div>
        </div>
      </div>
    </div>

    {{-- Tables --}}
    <div class="row g-3 mt-1">
      <div class="col-lg-6">
        <div class="cardx">
          <div class="card-header">ผู้ใช้ที่เพิ่มล่าสุด</div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr><th>ชื่อ</th><th>อีเมล</th><th>บทบาท</th><th>เมื่อ</th></tr>
                </thead>
                <tbody>
                  @forelse($latestUsers as $u)
                    <tr>
                      <td>{{ $u->name }}</td>
                      <td>{{ $u->email }}</td>
                      <td>{{ $u->role ?? '-' }}</td>
                      <td>{{ optional($u->created_at)->format('d/m/Y H:i') }}</td>
                    </tr>
                  @empty
                    <tr><td colspan="4" class="text-center text-muted py-3">ไม่มีข้อมูล</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="cardx">
          <div class="card-header">กิจกรรมล่าสุด</div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr><th>เหตุการณ์</th><th>โดย</th><th>รายละเอียด</th><th>เมื่อ</th></tr>
                </thead>
                <tbody>
                  @forelse($latestActivities as $a)
                    <tr>
                      <td>{{ $a->event ?? '-' }}</td>
                      <td>{{ $a->actor_name ?? '-' }}</td>
                      <td class="text-truncate" style="max-width:260px">{{ $a->detail ?? '-' }}</td>
                      <td>{{ optional($a->created_at)->format('d/m/Y H:i') }}</td>
                    </tr>
                  @empty
                    <tr><td colspan="4" class="text-center text-muted py-3">ไม่มีข้อมูล</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

  </main>
</div>

<script>
  const months        = {!! json_encode($months) !!};
  const usersPerMonth = {!! json_encode($usersPerMonth) !!};
  const roleLabels    = {!! json_encode($roleLabels) !!};
  const roleCounts    = {!! json_encode($roleCounts) !!};

  new Chart(document.getElementById('lineChart'), {
    type: 'line',
    data: {
      labels: months,
      datasets: [{
        label: 'ผู้ใช้ใหม่',
        data: usersPerMonth,
        borderColor: '#ef4444',
        backgroundColor: 'rgba(239,68,68,0.12)',
        tension: .35, fill: true, pointRadius: 3
      }]
    },
    options: { responsive:true, scales:{ y:{ beginAtZero:true, ticks:{ precision:0 } } }, plugins:{ legend:{ display:false } } }
  });

  new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
      labels: roleLabels.length? roleLabels : ['ไม่มีข้อมูล'],
      datasets: [{
        data: roleCounts.length? roleCounts : [1],
        backgroundColor: ['#1976ff','#22c55e','#ffb020','#ef4444','#6f42c1','#0ea5e9']
      }]
    },
    options: { responsive:true }
  });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
