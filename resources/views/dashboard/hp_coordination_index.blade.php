@extends('layouts.hp')
@section('title','ประสานงานท้องถิ่น')

@section('content')
<h4 class="fw-bold mb-3">ประสานงานกับหน่วยงานท้องถิ่น</h4>

<div class="card">
  <div class="card-header bg-white fw-bold">ประกาศ/แจ้งเตือนล่าสุด</div>
  <div class="card-body p-0">
    <ul class="list-group list-group-flush">
      @forelse($alerts as $a)
        <li class="list-group-item d-flex justify-content-between">
          <span>{{ $a->title ?? 'แจ้งเตือน' }}</span>
          <small class="text-muted">{{ $a->created_at?->format('d/m/Y H:i') }}</small>
        </li>
      @empty
        <li class="list-group-item text-muted text-center py-4">ยังไม่มีข้อมูล</li>
      @endforelse
    </ul>
  </div>
</div>
@endsection
