@extends('layouts.vhv')

@section('title','บันทึกการเยี่ยมบ้าน')
@section('topbar','📝 บันทึกการเยี่ยมบ้าน & ผลการดูแล')
@section('m_area','active')

@push('head')
<style>
  .card h6 { margin: 0; }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="mb-1">📝 บันทึกการเยี่ยมบ้าน</h4>
    <div class="text-muted">
      👤 {{ $member->name }} · 🏠 {{ $household->house_number }}
      @if($household->village) ({{ $household->village }}) @endif
    </div>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('vhv.area.households', $member->id) }}" class="btn btn-link">← กลับ</a>
  </div>
</div>

@if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
@if($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
    </ul>
  </div>
@endif

<div class="card mb-3">
  <div class="card-header bg-white fw-bold">เพิ่มบันทึกการเยี่ยมบ้าน</div>
  <div class="card-body">
    <form class="row g-3" method="POST"
          action="{{ route('vhv.visits.store', [$member->id, $household->id]) }}">
      @csrf

      <div class="col-md-3">
        <label class="form-label">วันที่เยี่ยม <span class="text-danger">*</span></label>
        <input type="date" name="visit_date" class="form-control" required value="{{ old('visit_date', now()->toDateString()) }}">
      </div>

      <div class="col-md-3">
        <label class="form-label">ผลการดูแล</label>
        <select name="outcome" class="form-select">
          <option value="">- เลือก -</option>
          @foreach(['ปกติ','ให้คำแนะนำ','ให้ยาเบื้องต้น','ติดตามอาการ','ส่งต่อ รพ.'] as $o)
            <option value="{{ $o }}" @selected(old('outcome')==$o)>{{ $o }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label">อาการ</label>
        <input type="text" name="symptoms" class="form-control" value="{{ old('symptoms') }}">
      </div>

      <div class="col-md-1">
        <label class="form-label">อุณหภูมิ</label>
        <input type="text" name="temperature" class="form-control" placeholder="37.0" value="{{ old('temperature') }}">
      </div>

      <div class="col-md-2">
        <label class="form-label">BP</label>
        <input type="text" name="bp" class="form-control" placeholder="120/80" value="{{ old('bp') }}">
      </div>

      <div class="col-md-12">
        <label class="form-label">บันทึกเพิ่มเติม</label>
        <textarea name="notes" rows="2" class="form-control">{{ old('notes') }}</textarea>
      </div>

      <div class="col-md-3">
        <label class="form-label">นัดเยี่ยมครั้งถัดไป</label>
        <input type="date" name="next_visit" class="form-control" value="{{ old('next_visit') }}">
      </div>

      <div class="col-12">
        <button class="btn btn-primary">บันทึก</button>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header bg-white fw-bold">รายการเยี่ยมบ้านที่ผ่านมา ({{ $visits->count() }} ครั้ง)</div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr class="text-center">
          <th style="width:120px">วันที่</th>
          <th style="width:160px">ผลการดูแล</th>
          <th class="text-start">อาการ / บันทึก</th>
          <th style="width:120px">ไข้</th>
          <th style="width:120px">BP</th>
          <th style="width:150px">นัดถัดไป</th>
          <th style="width:100px">ลบ</th>
        </tr>
      </thead>
      <tbody>
        @forelse($visits as $v)
          <tr>
            <td class="text-center">{{ $v->visit_date?->format('d/m/Y') }}</td>
            <td class="text-center">{{ $v->outcome ?? '-' }}</td>
            <td class="text-start">
              <div class="fw-semibold">{{ $v->symptoms ?? '-' }}</div>
              @if($v->notes)
                <div class="small text-muted">{{ $v->notes }}</div>
              @endif
            </td>
            <td class="text-center">{{ $v->temperature ?? '-' }}</td>
            <td class="text-center">{{ $v->bp ?? '-' }}</td>
            <td class="text-center">{{ $v->next_visit?->format('d/m/Y') ?? '-' }}</td>
            <td class="text-center">
              <form method="POST" action="{{ route('vhv.visits.destroy', [$member->id, $household->id, $v->id]) }}"
                    onsubmit="return confirm('ลบรายการนี้?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">ลบ</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted py-4">ยังไม่มีบันทึกเยี่ยมบ้าน</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
