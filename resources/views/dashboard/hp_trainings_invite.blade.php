@extends('layouts.hp')

@section('title','เชิญ อสม. เข้าร่วมอบรม')

@section('content')
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h4 class="mb-0">📨 เชิญ อสม. — {{ $training->title }}</h4>
    <a href="{{ route('hp.trainings.index') }}" class="btn btn-outline-secondary">ย้อนกลับ</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="row g-3">
    <div class="col-lg-6">
      <div class="card">
        <div class="card-header bg-white fw-bold">เลือก อสม. เพื่อเชิญ</div>
        <div class="card-body">
          <form action="{{ route('hp.trainings.invite.store', $training->id) }}" method="post">
            @csrf
            <div class="mb-2">
              <small class="text-muted">ค้นหาด้วย Ctrl/Cmd + F ในรายการ</small>
            </div>
            <div class="border rounded p-2" style="max-height:360px;overflow:auto">
              @forelse($vhvs as $u)
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="vhv_ids[]" value="{{ $u->id }}" id="vhv-{{ $u->id }}">
                  <label class="form-check-label" for="vhv-{{ $u->id }}">
                    {{ $u->name }} <small class="text-muted">{{ $u->village }}</small>
                  </label>
                </div>
              @empty
                <div class="text-muted">ไม่พบบัญชี อสม.</div>
              @endforelse
            </div>
            <div class="mt-3">
              <button class="btn btn-primary">ส่งคำเชิญ</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card">
        <div class="card-header bg-white fw-bold">ผู้ที่ถูกเชิญแล้ว</div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover align-middle">
              <thead class="table-light">
                <tr>
                  <th>ชื่อ</th>
                  <th>หมู่บ้าน</th>
                  <th>สถานะ</th>
                  <th>ตอบรับเมื่อ</th>
                </tr>
              </thead>
              <tbody>
                @forelse($invited as $iv)
                  <tr>
                    <td>{{ $iv->name }}</td>
                    <td>{{ $iv->village }}</td>
                    <td>
                      @php
                        $st = $iv->pivot->status;
                        $badge = $st === 'accepted' ? 'success' : ($st === 'declined' ? 'danger' : 'secondary');
                      @endphp
                      <span class="badge bg-{{ $badge }}">{{ $st }}</span>
                    </td>
                    <td>{{ $iv->pivot->responded_at ? \Carbon\Carbon::parse($iv->pivot->responded_at)->format('d/m/Y H:i') : '-' }}</td>
                  </tr>
                @empty
                  <tr><td colspan="4" class="text-muted text-center py-3">ยังไม่มีผู้ถูกเชิญ</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </div>
@endsection
