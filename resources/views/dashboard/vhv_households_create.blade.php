@extends('layouts.vhv')

@section('title','เพิ่มครัวเรือนที่รับผิดชอบ')
@section('topbar','➕ เพิ่มครัวเรือน')
@section('m_area','active')

@section('content')
<div class="mb-3">
  <a href="{{ route('vhv.area.households', $member->id) }}" class="btn btn-link">← กลับ</a>
</div>

<div class="card shadow-sm">
  <div class="card-header bg-white fw-bold">
    เพิ่มครัวเรือนของ: {{ $member->name }} <span class="text-muted">({{ $member->village ?? 'ไม่ระบุหมู่บ้าน' }})</span>
  </div>
  <div class="card-body">
    @if ($errors->any())
      <div class="alert alert-danger">
        <div class="fw-semibold mb-1">กรอกข้อมูลไม่ครบหรือไม่ถูกต้อง:</div>
        <ul class="mb-0">
          @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('vhv.area.households.store', $member->id) }}">
      @csrf

      <div class="row g-3">
        <div class="col-md-3">
          <label class="form-label">บ้านเลขที่ <span class="text-danger">*</span></label>
          <input type="text" name="house_number" class="form-control" value="{{ old('house_number') }}" required>
        </div>
        <div class="col-md-5">
          <label class="form-label">หัวหน้าครัวเรือน <span class="text-danger">*</span></label>
          <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">เบอร์โทร</label>
          <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
        </div>

        <div class="col-md-4">
          <label class="form-label">หมู่บ้าน</label>
          <input type="text" name="village" class="form-control" value="{{ old('village', $member->village) }}">
        </div>
        <div class="col-md-8">
          <label class="form-label">ที่อยู่</label>
          <input type="text" name="address" class="form-control" value="{{ old('address') }}">
        </div>

        <div class="col-md-3">
          <label class="form-label">จำนวนคน</label>
          <input type="number" name="people_count" class="form-control" value="{{ old('people_count') }}" min="0">
        </div>
        <div class="col-md-9">
          <label class="form-label">หมายเหตุ</label>
          <input type="text" name="notes" class="form-control" value="{{ old('notes') }}">
        </div>
      </div>

      <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary">บันทึก</button>
        <a class="btn btn-outline-secondary" href="{{ route('vhv.area.households', $member->id) }}">ยกเลิก</a>
      </div>
    </form>
  </div>
</div>
@endsection
