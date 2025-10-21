<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title','รพ.สต.')</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Leaflet CSS (สำหรับแผนที่) -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

  <style>
    :root{
      --hp-blue:#1166ff; --hp-blue-dark:#0b4bd6; --hp-bg:#f6f8fb; --hp-card:#ffffff;
      --hp-shadow:0 10px 24px rgba(16,24,40,.08); --hp-soft:0 4px 14px rgba(16,24,40,.06);
    }
    body { background:var(--hp-bg); }
    .hp-wrap{ display:flex; min-height:100vh; gap:18px; padding:18px; }

    /* Sidebar */
    .hp-sidebar{
      width:260px; background:var(--hp-blue); color:#fff; padding:16px 14px;
      border-radius:14px; box-shadow:var(--hp-soft);
    }
    .hp-brand{ font-weight:800; margin-bottom:12px; display:flex; align-items:center; gap:8px; }
    .hp-menu-title{ font-weight:700; margin:8px 0 10px; opacity:.95; }
    .hp-link{
      display:flex; align-items:center; gap:10px; color:#fff; text-decoration:none;
      padding:10px 12px; border-radius:10px; margin:4px 0; font-weight:600;
    }
    .hp-link:hover{ background:rgba(255,255,255,.18); }
    .hp-link.active{ background:var(--hp-blue-dark); box-shadow: inset 0 0 0 1px rgba(255,255,255,.15); }

    /* Main */
    .hp-main{ flex:1; }
    .hp-topbar{
      background:var(--hp-blue); color:#fff; padding:10px 16px; border-radius:12px;
      margin-bottom:16px; display:flex; align-items:center; justify-content:space-between;
    }
    .hp-title{ display:flex; align-items:center; gap:10px; font-weight:800; }
    .btn-soft{ border-radius:12px; font-weight:700; box-shadow:var(--hp-soft); }
    .btn-soft i{ font-style:normal }

    /* Cards / components */
    .kpi{
      background:var(--hp-card); border:1px solid #eef0f4; border-radius:16px;
      padding:16px; box-shadow:var(--hp-soft);
    }
    .kpi .k-title{ font-weight:700; color:#111827; }
    .kpi .k-sub{ color:#667085; font-weight:600; font-size:14px; }
    .kpi .k-num{ font-size:34px; font-weight:900; margin-top:4px; color:#111827; }
    .kpi-badge{ display:inline-block; padding:4px 10px; border-radius:999px; font-size:12px; font-weight:700; }
    .kpi-active{ background:#ecfdf3; color:#16a34a; }
    .kpi-cov{ background:#eef2ff; color:#4f46e5; }
    .kpi-red{ background:#fee2e2; color:#b91c1c; }
    .kpi-amber{ background:#fff7ed; color:#b45309; }

    .hp-card{
      background:var(--hp-card); border:1px solid #eef0f4; border-radius:16px; box-shadow:var(--hp-soft);
    }
    .hp-card .card-header{
      background:#fff; border-bottom:1px solid #eef0f4;
      border-top-left-radius:16px; border-top-right-radius:16px; font-weight:800;
    }

    .stretched-link{ position:absolute; inset:0; z-index:1; }

    /* Responsive */
    @media (max-width: 991.98px){
      .hp-wrap{ padding:10px; }
      .hp-sidebar{ display:none; }
    }
  </style>

  @stack('head')
</head>
<body>
  <div class="hp-wrap">
    @include('layouts.partials.hp-sidebar')

    <main class="hp-main">
      @if (!View::hasSection('hp_actions_hide'))
        <div class="hp-topbar">
          <div class="hp-title">
            <span style="font-size:20px">📚</span>
            <span>@yield('page_title','แดชบอร์ด รพ.สต.')</span>
          </div>
          @include('layouts.partials.hp-actions')
        </div>
      @endif

      @yield('content')
    </main>
  </div>

 
  @stack('scripts')
  
</body>
</html>
