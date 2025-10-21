@extends('layouts.hp')

@section('title','แดชบอร์ด รพ.สต.')
@section('page_title','แดชบอร์ด รพ.สต.')

@section('content')
@php
  // ===== ค่าเริ่มต้นกันตัวแปรหาย =====
  // ฝั่งคอนโทรลเลอร์ส่งมา: totalMembers, trainedCount, infectedCount, forwardsCount, members (Paginator)
  $summary = [
    'totalMembers'    => isset($totalMembers)    ? (int)$totalMembers    : 0,
    'trainedThisYear' => isset($trainedCount)    ? (int)$trainedCount    : 0,
    'infectedCount'   => isset($infectedCount)   ? (int)$infectedCount   : 0,
    'forwardsCount'   => isset($forwardsCount)   ? (int)$forwardsCount   : 0,
  ];

  // ชุดข้อมูลกราฟ (หากยังไม่มีจาก Controller อื่น ให้ใช้ค่า mock)
  $months           = $months           ?? ['ม.ค.','ก.พ.','มี.ค.','เม.ย.','พ.ค.','มิ.ย.','ก.ค.','ส.ค.','ก.ย.','ต.ค.','พ.ย.','ธ.ค.'];
  $patientsPerMonth = $patientsPerMonth ?? [1,0,2,4,3,0,13,0,0,0,0,0];
  $symptomLabels    = $symptomLabels    ?? ['ไข้สูง','มีไอ เจ็บคอ อ่อนเพลีย','ไอ เจ็บคอ เสียงแหบ','ไอหนัก หายใจติดขัด','ไข้ต่ำ ปวดหัว'];
  $symptomCounts    = $symptomCounts    ?? [18,9,7,5,4];

  // พิกัดศูนย์ รพ.สต. + จุดตัวอย่าง (หากยังไม่มี)
  $hpc = $hpc ?? ['lat'=>6.5395,'lng'=>101.7335];
  $vhvsMap = $vhvsMap ?? [
    ['code'=>'V-005','name'=>'นางสมศรี อุ่นภก','phone'=>'0882233445','village'=>'หมู่ 5 บ้านใต้','lat'=>6.5312,'lng'=>101.7308],
    ['code'=>'V-001','name'=>'นางสาวสายฝน ใจดี','phone'=>'0812345678','village'=>'หมู่ 1 บ้านดอน','lat'=>6.5403,'lng'=>101.7241],
    ['code'=>'V-003','name'=>'นางสาวอารี ศริมงคล','phone'=>'0861234567','village'=>'หมู่ 3 บ้านคลอง','lat'=>6.5385,'lng'=>101.7367],
    ['code'=>'V-002','name'=>'นายประยุทธ์ ขยันดี','phone'=>'0897654321','village'=>'หมู่ 2 บ้านทุ่ง','lat'=>6.5349,'lng'=>101.7412],
    ['code'=>'V-004','name'=>'นายสุชาติ สุขใจ','phone'=>'0849876543','village'=>'หมู่ 4 บ้านเหนือ','lat'=>6.5450,'lng'=>101.7330],
  ];

  use Illuminate\Support\Facades\Route as R;
  $urlMembersIndex   = R::has('hp.members.index')   ? route('hp.members.index')   : url('/dashboard/hp/members');
  $urlTrainingsIndex = R::has('hp.trainings.index') ? route('hp.trainings.index') : url('/dashboard/hp/trainings');
  $urlPatients       = R::has('hp.patients')        ? route('hp.patients')        : url('/dashboard/hp/patients');
  $urlForwards       = R::has('hp.forwards')        ? route('hp.forwards')        : url('/dashboard/hp/forwards');
@endphp

<div class="container-fluid px-0">

  {{-- KPI Row --}}
  <div class="row g-3 mb-3">
    <div class="col-12 col-md-6 col-xl-3">
      <div class="kpi h-100 position-relative">
        <div class="d-flex justify-content-between"><div><div class="k-title">สมาชิกทั้งหมด</div></div><div style="font-size:22px">🫂</div></div>
        <div class="k-num">{{ number_format($summary['totalMembers']) }}</div>
        <span class="kpi-badge kpi-active">Active</span>
        <a class="stretched-link" href="{{ $urlMembersIndex }}"></a>
      </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
      <div class="kpi h-100 position-relative">
        <div class="d-flex justify-content-between"><div><div class="k-title">เข้าร่วมอบรม</div></div><div style="font-size:22px">📅</div></div>
        <div class="k-num">{{ number_format($summary['trainedThisYear']) }}</div>
        <span class="kpi-badge kpi-cov">Coverage</span>
        <a class="stretched-link" href="{{ $urlTrainingsIndex }}"></a>
      </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
      <div class="kpi h-100 position-relative">
        <div class="d-flex justify-content-between"><div><div class="k-title">ผู้ป่วยติดเชื้อ</div></div><div style="font-size:22px">🦠</div></div>
        <div class="k-num text-danger">{{ number_format($summary['infectedCount']) }}</div>
        <span class="kpi-badge kpi-red">Watchlist</span>
        <a class="stretched-link" href="{{ $urlPatients }}"></a>
      </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
      <div class="kpi h-100 position-relative">
        <div class="d-flex justify-content-between"><div><div class="k-title">การส่งต่อ</div></div><div style="font-size:22px">📤</div></div>
        <div class="k-num">{{ number_format($summary['forwardsCount']) }}</div>
        <span class="kpi-badge kpi-amber">Queue</span>
        <a class="stretched-link" href="{{ $urlForwards }}"></a>
      </div>
    </div>
  </div>

  {{-- ตารางรายชื่อ อสม. (มาจาก $members ที่ paginate ใน Controller) --}}
  <div class="hp-card mb-3">
    <div class="card-header">ข้อมูลสมาชิกในพื้นที่</div>
    <div class="table-responsive">
      <table class="table table-hover mb-0 align-middle">
        <thead class="table-light">
          <tr><th>ชื่อ-นามสกุล</th><th>เบอร์โทร</th><th>หมู่บ้าน</th></tr>
        </thead>
        <tbody>
          @forelse($members as $m)
            <tr class="position-relative">
              <td>{{ $m->name }}</td>
              <td>{{ $m->phone }}</td>
              <td>{{ $m->village }}</td>
              <a class="stretched-link" href="{{ $urlMembersIndex }}?q={{ urlencode($m->name) }}"></a>
            </tr>
          @empty
            <tr><td colspan="3" class="text-center text-muted">ยังไม่มีข้อมูล</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="p-2">{!! $members->links() !!}</div>
  </div>

  

</div>
@endsection

@push('scripts')

@endpush
