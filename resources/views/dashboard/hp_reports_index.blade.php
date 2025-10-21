@extends('layouts.hp')
@section('title','รับรายงานจาก อสม.')

@section('content')
<h4 class="fw-bold mb-3">รับรายงานจาก อสม.</h4>
<div class="card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-striped mb-0">
        <thead class="table-light">
        <tr>
          <th>ชื่อผู้ป่วย</th>
          <th>โรค</th>
          <th>อาการ</th>
          <th>ที่อยู่</th>
          <th>วันที่ส่ง</th>
        </tr>
        </thead>
        <tbody>
        @forelse($items as $f)
          <tr>
            <td>{{ $f->patient_name ?? '-' }}</td>
            <td>{{ $f->disease ?? '-' }}</td>
            <td>{{ $f->symptoms ?? '-' }}</td>
            <td>{{ $f->address ?? '-' }}</td>
            <td>{{ $f->created_at?->format('d/m/Y H:i') }}</td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center text-muted py-4">ยังไม่มีรายงาน</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
  <div class="card-footer bg-white">
    {{ $items->links() }}
  </div>
</div>
@endsection
