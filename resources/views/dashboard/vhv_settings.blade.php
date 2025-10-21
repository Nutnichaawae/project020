@extends('layouts.vhv') {{-- ใช้ layout เดียวกับหน้า อสม. --}}

@section('title','การตั้งค่า')

@section('content')
<div class="container-xxl py-3">

  <div class="d-flex align-items-center justify-content-between mb-3">
    <h4 class="mb-0">⚙️ การตั้งค่า / แก้ไขข้อมูลส่วนตัว</h4>
    <a href="{{ route('vhv.dashboard') }}" class="btn btn-outline-secondary">⬅ กลับแดชบอร์ด</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger">
      <div class="fw-bold mb-1">ไม่สามารถบันทึกได้:</div>
      <ul class="mb-0">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="card shadow-sm border-0">
    <div class="card-body">
      <form method="POST" action="{{ route('vhv.settings.update') }}" class="row g-3">
        @csrf
        @method('PUT')

        <div class="col-md-6">
          <label class="form-label fw-semibold">ชื่อ-สกุล <span class="text-danger">*</span></label>
          <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label class="form-label fw-semibold">อีเมล <span class="text-danger">*</span></label>
          <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label class="form-label fw-semibold">เบอร์โทรศัพท์</label>
          <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" placeholder="เช่น 0812345678">
        </div>

        <div class="col-md-6">
          <label class="form-label fw-semibold">หมู่บ้าน/พื้นที่</label>
          <input type="text" name="village" value="{{ old('village', $user->village) }}" class="form-control" placeholder="เช่น หมู่ที่ 1 บ้านดอน">
        </div>

        <div class="col-12">
          <hr>
          <h6 class="fw-bold mb-2">🔐 เปลี่ยนรหัสผ่าน (ถ้าต้องการ)</h6>
        </div>

        <div class="col-md-6">
          <label class="form-label">รหัสผ่านใหม่</label>
          <input type="password" name="password" class="form-control" placeholder="อย่างน้อย 8 ตัวอักษร">
        </div>

        <div class="col-md-6">
          <label class="form-label">ยืนยันรหัสผ่านใหม่</label>
          <input type="password" name="password_confirmation" class="form-control">
        </div>

        <div class="col-12 d-flex gap-2 mt-2">
          <button type="submit" class="btn btn-primary px-4">บันทึกการเปลี่ยนแปลง</button>
          <a href="{{ route('vhv.dashboard') }}" class="btn btn-outline-secondary">ยกเลิก</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
