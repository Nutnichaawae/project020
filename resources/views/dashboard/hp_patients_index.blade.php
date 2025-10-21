@extends('layouts.hp')
@section('title','ผู้ป่วยในพื้นที่')
@section('m_patients','active')

@section('content')
<h4 class="mb-3">🧑‍⚕️ ผู้ป่วยในพื้นที่รับผิดชอบ</h4>
<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th>ชื่อผู้ป่วย</th>
          <th>โรค</th>
          <th>อาการ</th>
          <th>ที่อยู่</th>
          <th style="width:160px;">บันทึกเมื่อ</th>
        </tr>
      </thead>
      <tbody>
      @forelse(($patients ?? collect()) as $p)
        <tr>
          <td>{{ $p->patient_name ?? '-' }}</td>
          <td>{{ $p->disease ?? '-' }}</td>
          <td>{{ $p->symptoms ?? '-' }}</td>
          <td>{{ $p->address ?? '-' }}</td>
          <td>{{ $p->created_at?->format('d/m/Y H:i') }}</td>
        </tr>
      @empty
        <tr><td colspan="5" class="text-center text-muted py-4">ยังไม่มีผู้ป่วยในพื้นที่</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  <div class="card-footer bg-white">
    {{ ($patients ?? collect())->links() }}
  </div>
</div>
@endsection
