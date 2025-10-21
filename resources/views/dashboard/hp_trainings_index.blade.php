@extends('layouts.hp')

@section('title','การอบรม')
@section('m_trainings','active')

@push('head')
<style>
  .badge-soft{border-radius:999px;padding:.25rem .6rem;font-weight:700;font-size:.8rem}
  .bdg-draft{background:#eef2ff;color:#4338ca}
  .bdg-scheduled{background:#ecfeff;color:#0e7490}
  .bdg-done{background:#ecfdf5;color:#047857}
  .bdg-canceled{background:#fee2e2;color:#b91c1c}
  .table td,.table th{vertical-align:middle}
  .filter-bar .form-control,.filter-bar .form-select{border-radius:10px}
</style>
@endpush

@section('content')
@php
  use Illuminate\Support\Facades\Route as RouteFacade;

  // mapping สถานะ
  $statusMap = [
    'draft'     => ['label'=>'ฉบับร่าง','class'=>'bdg-draft'],
    'scheduled' => ['label'=>'กำหนดการแล้ว','class'=>'bdg-scheduled'],
    'done'      => ['label'=>'เสร็จสิ้น','class'=>'bdg-done'],
    'canceled'  => ['label'=>'ยกเลิก','class'=>'bdg-canceled'],
  ];
@endphp

<div class="d-flex align-items-center justify-content-between mb-3">
  <h4 class="mb-0">📅 การอบรม</h4>
  <div class="d-flex gap-2">
    @if(RouteFacade::has('hp.trainings.create'))
      <a href="{{ route('hp.trainings.create') }}" class="btn btn-primary">＋ สร้างการอบรม</a>
    @endif
    <a href="{{ route('hp.dashboard') }}" class="btn btn-outline-secondary">⬅ กลับแดชบอร์ด</a>
  </div>
</div>

{{-- ฟิลเตอร์ --}}
<form method="get" class="filter-bar row g-2 mb-3">
  <div class="col-md-4">
    <input type="text" name="q" value="{{ request('q') }}" class="form-control"
           placeholder="ค้นหา: ชื่อหัวข้อ / สถานที่ / รายละเอียด">
  </div>
  <div class="col-md-3">
    <select name="status" class="form-select">
      <option value="">-- สถานะทั้งหมด --</option>
      <option value="draft"     @selected(request('status')==='draft')>ฉบับร่าง</option>
      <option value="scheduled" @selected(request('status')==='scheduled')>กำหนดการแล้ว</option>
      <option value="done"      @selected(request('status')==='done')>เสร็จสิ้น</option>
      <option value="canceled"  @selected(request('status')==='canceled')>ยกเลิก</option>
    </select>
  </div>
  <div class="col-md-4">
    <div class="d-flex gap-2">
      <input type="date" name="from" value="{{ request('from') }}" class="form-control" aria-label="ตั้งแต่วันที่">
      <input type="date" name="to"   value="{{ request('to')   }}" class="form-control" aria-label="ถึงวันที่">
    </div>
  </div>
  <div class="col-md-1 d-grid">
    <button class="btn btn-primary">ค้นหา</button>
  </div>
</form>

{{-- ตาราง --}}
<div class="card border-0 shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th style="width:120px">วันที่</th>
            <th>หัวข้อ</th>
            <th>สถานที่</th>
            <th style="width:120px">ผู้เข้าร่วม</th>
            <th style="width:130px">สถานะ</th>
            <th style="width:260px">การจัดการ</th>
          </tr>
        </thead>
        <tbody>
        @forelse($trainings ?? [] as $t)
          @php
            $s = $statusMap[$t->status ?? 'draft'] ?? $statusMap['draft'];
            $invited  = $t->invited_count  ?? $t->invited  ?? 0;
            $accepted = $t->accepted_count ?? $t->accepted ?? 0;
            $capacity = $t->capacity ?? null;
          @endphp
          <tr>
            <td>
              @if(!empty($t->start_datetime))
                {{ \Carbon\Carbon::parse($t->start_datetime)->format('d/m/Y H:i') }}
              @else
                -
              @endif
            </td>
            <td class="fw-semibold">
              {{ $t->title ?? '-' }}
              @if(!empty($t->detail))
                <div class="text-muted small">{{ \Illuminate\Support\Str::limit($t->detail, 80) }}</div>
              @endif
            </td>
            <td>{{ $t->location ?? '-' }}</td>
            <td>
              @if(!is_null($capacity))
                {{ number_format($accepted) }} / {{ number_format($capacity) }}
                <div class="text-muted small">เชิญ {{ number_format($invited) }}</div>
              @else
                ยืนยัน {{ number_format($accepted) }} <span class="text-muted small">(เชิญ {{ number_format($invited) }})</span>
              @endif
            </td>
            <td><span class="badge-soft {{ $s['class'] }}">{{ $s['label'] }}</span></td>
            <td>
              <div class="d-flex flex-wrap gap-2">
                @if(RouteFacade::has('hp.trainings.edit'))
                  <a class="btn btn-sm btn-info text-white" href="{{ route('hp.trainings.edit',$t->id) }}">แก้ไข</a>
                @endif

                @if(RouteFacade::has('hp.trainings.invite'))
                  <a class="btn btn-sm btn-warning text-dark" href="{{ route('hp.trainings.invite',$t->id) }}">เชิญ อสม.</a>
                @endif

                @if(RouteFacade::has('hp.trainings.destroy'))
                  <form action="{{ route('hp.trainings.destroy',$t->id) }}" method="POST"
                        onsubmit="return confirm('ยืนยันลบการอบรมนี้?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" type="submit">ลบ</button>
                  </form>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted py-4">ยังไม่มีรายการอบรม</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>

  @if(($trainings ?? null) instanceof \Illuminate\Pagination\AbstractPaginator && $trainings->hasPages())
    <div class="card-footer d-flex justify-content-end">
      {{ $trainings->withQueryString()->onEachSide(1)->links('pagination::bootstrap-5') }}
    </div>
  @endif
</div>
@endsection
