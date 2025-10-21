<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ข้อมูล อสม. (รพ.สต.)</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{background:#f6f8fb}
    .sidebar{min-height:100vh;background:#3f48ae;color:#fff;padding:16px}
    .sidebar a{color:#fff;text-decoration:none;display:block;margin:.35rem 0}
    .sidebar a.active,.sidebar a:hover{background:rgba(255,255,255,.15);border-radius:6px;padding-left:8px}
    .kpi{border-radius:12px;color:#fff;padding:18px 16px}
    .kpi h2{margin:4px 0 0 0;font-weight:700}
    .kpi-blue{background:#45719e}
    .kpi-green{background:#22c55e}
    .kpi-amber{background:#ffb020}
    .card{border-radius:12px}
  </style>
</head>
<body>
<div class="container-fluid">
  <div class="row">
    {{-- Sidebar --}}
    <aside class="col-12 col-md-2 sidebar">
      <h5 class="mb-3">🏥 รพ.สต.</h5>
      <a href="{{ route('hp.dashboard') }}">📊 แดชบอร์ด</a>
      <a href="{{ route('hp.vhv.info') }}" class="active">🧑‍⚕️ ข้อมูล อสม.</a>
      <a href="{{ route('hp.forwards') }}">📤 ข้อมูลจาก อสม.</a>
      <a href="{{ route('hp.alerts.create') }}">⚠️ สร้างการแจ้งเตือน</a>
      <a href="{{ route('home') }}">🏠 กลับหน้าหลัก</a>
    </aside>

    {{-- Main --}}
    <main class="col-12 col-md-10 p-4">
      <h3 class="mb-3">🧑‍⚕️ ข้อมูล อสม. ทั้งหมด</h3>
      <p class="text-muted">หน้ารวบรวมรายชื่อ อสม. สำหรับเจ้าหน้าที่ รพ.สต. พร้อมค้นหา/กรองข้อมูล</p>

      {{-- KPIs --}}
      <div class="row g-3 mb-4">
        <div class="col-md-4">
          <div class="kpi kpi-blue">
            <div>สมาชิกทั้งหมด</div>
            <h2>{{ number_format($stats['total']) }}</h2>
          </div>
        </div>
        <div class="col-md-4">
          <div class="kpi kpi-green">
            <div>ผ่านการอบรม</div>
            <h2>{{ number_format($stats['trained']) }}</h2>
          </div>
        </div>
        <div class="col-md-4">
          <div class="kpi kpi-amber">
            <div>ยังไม่อบรม</div>
            <h2>{{ number_format($stats['untrained']) }}</h2>
          </div>
        </div>
      </div>

      {{-- Filters --}}
      <div class="card mb-3">
        <div class="card-body">
          <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
              <label class="form-label">ค้นหา (ชื่อ/เบอร์/ที่อยู่)</label>
              <input type="text" class="form-control" name="q" value="{{ $q }}" placeholder="พิมพ์คำค้น...">
            </div>
            <div class="col-md-3">
              <label class="form-label">หมู่บ้าน</label>
              <select name="village" class="form-select">
                <option value="">— ทุกหมู่บ้าน —</option>
                @foreach($villages as $v)
                  <option value="{{ $v }}" @selected($village === $v)>{{ $v }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">การอบรม</label>
              <select name="training" class="form-select">
                <option value="">— ทั้งหมด —</option>
                <option value="1" @selected($training==='1')>ผ่านอบรม</option>
                <option value="0" @selected($training==='0')>ยังไม่อบรม</option>
              </select>
            </div>
            <div class="col-md-2 d-grid">
              <button class="btn btn-primary">ค้นหา</button>
            </div>
          </form>
        </div>
      </div>

      {{-- Table --}}
      <div class="card">
        <div class="card-header bg-dark text-white">
          รายชื่อ อสม.
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr class="text-center">
                  <th style="width:70px;">#</th>
                  <th class="text-start">ชื่อ - นามสกุล</th>
                  <th>เบอร์โทร</th>
                  <th>หมู่บ้าน</th>
                  <th class="text-start">ที่อยู่</th>
                  <th>การอบรม</th>
                </tr>
              </thead>
              <tbody>
              @forelse($members as $i => $m)
                <tr>
                  <td class="text-center">
                    {{ ($members->currentPage()-1)*$members->perPage() + $i + 1 }}
                  </td>
                  <td class="text-start">{{ $m->name }}</td>
                  <td class="text-center">{{ $m->phone ?? '-' }}</td>
                  <td class="text-center">{{ $m->village ?? '-' }}</td>
                  <td class="text-start">
                    {{ trim(($m->address ?? ''), ' ') ?: '-' }}
                  </td>
                  <td class="text-center">
                    @if($m->has_training)
                      <span class="badge bg-success">ผ่านอบรม</span>
                    @else
                      <span class="badge bg-secondary">ยังไม่อบรม</span>
                    @endif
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

        @if($members->hasPages())
          <div class="card-footer">
            {{ $members->links() }}
          </div>
        @endif
      </div>
    </main>
  </div>
</div>
</body>
</html>
