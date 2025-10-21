{{-- resources/views/dashboard/partials/vhv_classic_dashboard.blade.php --}}

@push('head')
  @once
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  @endonce
  <style>
    .legacy-kpi{border-radius:14px;color:#fff;padding:26px 22px;display:flex;flex-direction:column;gap:8px}
    .legacy-kpi h3{font-size:20px;font-weight:700;margin:0}
    .legacy-kpi .num{font-size:48px;font-weight:800;line-height:1;margin:0}
    .legacy-blue{background:#1e74ff}
    .legacy-green{background:#198754}
    .legacy-red{background:#d63c44}
    .legacy-amber{background:#f4b000}
    .legacy-card{border-radius:16px;border:1px solid #eef0f4;box-shadow:0 2px 6px rgba(16,24,40,.04)}
    .legacy-card .card-header{border-top-left-radius:16px;border-top-right-radius:16px}
  </style>
@endpush

<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="legacy-kpi legacy-blue">
      <h3>จำนวน อสม.</h3>
      <div class="num">{{ number_format($totalMembers ?? 0) }}</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="legacy-kpi legacy-green">
      <h3>ครัวเรือนที่ดูแล</h3>
      <div class="num">{{ number_format($householdsCount ?? 0) }}</div>
    </div>
  </div>
  
  </div>
  <div class="col-md-3">
    <div class="legacy-kpi legacy-amber">
      <h3>การส่งต่อ</h3>
      <div class="num">{{ number_format($forwards ?? 0) }}</div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-6">
    <div class="card legacy-card">
      <div class="card-header bg-white fw-bold">จำนวนผู้ป่วยรายเดือน (แบบเดิม)</div>
      <div class="card-body">
        <canvas id="legacyLine"></canvas>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card legacy-card">
      <div class="card-header bg-white fw-bold">สัดส่วนโรคที่พบ (แบบเดิม)</div>
      <div class="card-body">
        <canvas id="legacyPie"></canvas>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
  (function(){
    const months          = {!! json_encode($months ?? ['ม.ค.','ก.พ.','มี.ค.','เม.ย.','พ.ค.','มิ.ย.','ก.ค.','ส.ค.','ก.ย.','ต.ค.','พ.ย.','ธ.ค.']) !!};
    const patientsMonthly = {!! json_encode($patientsPerMonth ?? array_fill(0,12,0)) !!};
    const symptomLabels   = {!! json_encode($symptomLabels ?? []) !!};
    const symptomCounts   = {!! json_encode($symptomCounts ?? []) !!};

    new Chart(document.getElementById('legacyLine'), {
      type: 'line',
      data: {
        labels: months,
        datasets: [{
          label: 'จำนวนผู้ป่วย',
          data: patientsMonthly,
          borderColor: '#d63c44',
          backgroundColor: 'rgba(214,60,68,.12)',
          tension: .35,
          fill: true,
          pointRadius: 3
        }]
      },
      options: {
        responsive:true,
        scales:{y:{beginAtZero:true,ticks:{precision:0}}},
        plugins:{legend:{display:false}}
      }
    });

    new Chart(document.getElementById('legacyPie'), {
      type: 'pie',
      data: {
        labels: symptomLabels.length ? symptomLabels : ['ไม่มีข้อมูล'],
        datasets: [{
          data: symptomCounts.length ? symptomCounts : [1],
          backgroundColor: ['#1976ff','#22c55e','#ffb020','#ef4444','#6f42c1','#0ea5e9']
        }]
      },
      options: {responsive:true}
    });
  })();
</script>
@endpush
