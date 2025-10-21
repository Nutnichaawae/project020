@extends('layouts.vhv')

@section('title','การตั้งค่า')

@section('content')
<div class="container-xxl py-3">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h4 class="mb-0">⚙️ การตั้งค่า / แก้ไขข้อมูลส่วนตัว</h4>
    <a href="{{ route('vhv.dashboard') }}" class="btn btn-outline-secondary">⬅ กลับแดชบอร์ด</a>
  </div>

  @if (session('status') === 'profile-updated')
    <div class="alert alert-success alert-dismissible fade show">
      อัปเดตข้อมูลเรียบร้อยแล้ว
      <button class="btn-close" data-bs-dismiss="alert"></button>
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

  <div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
      <form method="POST" action="{{ route('profile.update') }}" class="row g-3">
        @csrf
        @method('PATCH')

        <div class="col-md-6">
          <label class="form-label fw-semibold">ชื่อ-สกุล <span class="text-danger">*</span></label>
          <input type="text" name="name" value="{{ old('name',$user->name) }}" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label class="form-label fw-semibold">อีเมล <span class="text-danger">*</span></label>
          <input type="email" name="email" value="{{ old('email',$user->email) }}" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label class="form-label fw-semibold">เบอร์โทรศัพท์</label>
          <input type="text" name="phone" value="{{ old('phone',$user->phone) }}" class="form-control" placeholder="เช่น 0812345678">
        </div>

        <div class="col-md-6">
          <label class="form-label fw-semibold">หมู่บ้าน/พื้นที่</label>
          <input type="text" name="village" value="{{ old('village',$user->village) }}" class="form-control" placeholder="เช่น หมู่ที่ 1 บ้านดอน">
        </div>

        <div class="col-12 d-flex gap-2 mt-2">
          <button class="btn btn-primary px-4" type="submit">บันทึกการเปลี่ยนแปลง</button>
          <a class="btn btn-outline-secondary" href="{{ route('vhv.dashboard') }}">ยกเลิก</a>
        </div>
      </form>
    </div>
  </div>

  {{-- ลบบัญชี (ไม่บังคับใช้) --}}
  <div class="card border-0 shadow-sm">
    <div class="card-body">
      <h6 class="fw-bold text-danger mb-2">ลบบัญชีผู้ใช้</h6>
      <p class="text-muted mb-2">การลบบัญชีจะทำให้คุณออกจากระบบและข้อมูลผู้ใช้ถูกลบ ไม่สามารถกู้คืนได้</p>
      <form method="POST" action="{{ route('profile.destroy') }}"
            onsubmit="return confirm('ยืนยันลบบัญชีผู้ใช้? การดำเนินการนี้ไม่สามารถยกเลิกได้');">
        @csrf
        @method('DELETE')

        <div class="row g-2 align-items-end">
          <div class="col-md-4">
            <label class="form-label">ยืนยันด้วยรหัสผ่าน</label>
            <input type="password" name="password" class="form-control" required>
            @error('userDeletion.password')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-auto">
            <button class="btn btn-outline-danger">ลบบัญชี</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
