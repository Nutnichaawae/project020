@extends('layouts.hp')
@section('title','มอบหมายงาน / ประเมินผล')

@section('content')
<h4 class="fw-bold mb-3">มอบหมายงาน & ประเมินผล (เรียงตามจำนวนเยี่ยมบ้าน)</h4>
<div class="card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead class="table-light">
        <tr>
          <th>รหัส</th>
          <th>ชื่อ อสม.</th>
          <th>หมู่บ้าน</th>
          <th class="text-end">จำนวนเยี่ยมบ้าน</th>
        </tr>
        </thead>
        <tbody>
        @forelse($members as $m)
          <tr>
            <td>{{ $m->code ?? ('V-'.str_pad($m->id,3,'0',STR_PAD_LEFT)) }}</td>
            <td>{{ $m->name }}</td>
            <td>{{ $m->village ?? '-' }}</td>
            <td class="text-end">{{ $m->visits_count ?? 0 }}</td>
          </tr>
        @empty
          <tr><td colspan="4" class="text-center text-muted py-4">ไม่มีข้อมูล</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
  <div class="card-footer bg-white">
    {{ $members->links() }}
  </div>
</div>
@endsection
