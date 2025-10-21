@extends('layouts.app')

@section('content')
<style>
  .hp-topbar{background:#dc3545;color:#fff;padding:16px 20px;margin-bottom:18px;border-radius:6px}
  .table-head-pink th{background:#f8d7da}
  .badge-status{padding:.35rem .6rem;border-radius:.5rem;font-weight:600;font-size:.9rem}
  .badge-infected{background:#dc3545;color:#fff}
  .badge-muted{background:#e9ecef;color:#6c757d}
</style>

@php
  // รับค่า $forwards อย่างปลอดภัย (ถ้า controller ลืมส่งมา จะได้ไม่พัง)
  $rawForwards = $forwards ?? collect();

  // เช็กว่าเป็น Paginator ไหม (จะได้แสดง links() ได้ถูก)
  $isPaginator = $rawForwards instanceof \Illuminate\Contracts\Pagination\Paginator
              || $rawForwards instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;

  // ดึง collection สำหรับ map ต่อ
  $list = $isPaginator ? $rawForwards->getCollection() : collect($rawForwards);

  // แปลงข้อมูลให้เข้ากับ UI
  $rows = $list->map(function($f){
      // รองรับกรณีที่ $f เป็น object ของ Eloquent หรือ array
      $id           = is_array($f) ? ($f['id'] ?? null) : ($f->id ?? null);
      $patient_name = is_array($f) ? ($f['patient_name'] ?? null) : ($f->patient_name ?? null);
      $address      = is_array($f) ? ($f['address'] ?? null) : ($f->address ?? null);
      $symptoms     = is_array($f) ? ($f['symptoms'] ?? null) : ($f->symptoms ?? null);
      $created_at   = is_array($f) ? ($f['created_at'] ?? null) : ($f->created_at ?? null);

      // หา “หมู่ X” จาก address (เช่น "หมู่ 3")
      $village = '-';
      if (!empty($address) && preg_match('/หมู่\s*([0-9]+)/u', $address, $m)) {
          $village = 'หมู่ '.$m[1];
      }

      // กำหนดสถานะ: ถ้ามีอาการถือว่า "ติดเชื้อ" (จนกว่าจะมีคอลัมน์ disease จริง)
      $status = !empty($symptoms) ? 'ติดเชื้อ' : '-';

      return (object)[
          'id'           => $id,
          'patient_name' => $patient_name ?: '-',
          'village'      => $village,
          'status'       => $status,
          'last_follow'  => optional($created_at)->format('d/m/Y'),
      ];
  });
@endphp

<div class="container-fluid">
  <div class="hp-topbar d-flex align-items-center justify-content-between">
    <h5 class="mb-0">🧾 การติดตามผู้ป่วย</h5>
    <div class="small">
      <a href="{{ route('hp.dashboard') }}" class="text-white text-decoration-underline">แดชบอร์ด</a>
      <span class="mx-1">/</span>
      <span class="opacity-75">การติดตาม</span>
    </div>
  </div>

  <div class="card shadow-sm">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-head-pink">
            <tr class="text-center">
              <th style="width:120px">ID</th>
              <th class="text-start">ชื่อผู้ป่วย</th>
              <th style="width:140px">หมู่บ้าน</th>
              <th style="width:140px">สถานะ</th>
              <th style="width:200px">การติดตามล่าสุด</th>
            </tr>
          </thead>
          <tbody>
            @forelse($rows as $r)
              <tr>
                <td class="text-center">P-{{ str_pad((string)$r->id, 3, '0', STR_PAD_LEFT) }}</td>
                <td class="text-start">{{ $r->patient_name }}</td>
                <td class="text-center">{{ $r->village }}</td>
                <td class="text-center">
                  @if($r->status === 'ติดเชื้อ')
                    <span class="badge-status badge-infected">ติดเชื้อ</span>
                  @else
                    <span class="badge-status badge-muted">-</span>
                  @endif
                </td>
                <td class="text-center">{{ $r->last_follow ?? '-' }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center text-muted py-4">ยังไม่มีข้อมูลการติดตาม</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    @if($isPaginator)
      <div class="card-footer">
        {{ $rawForwards->links() }}
      </div>
    @endif
  </div>
</div>
@endsection
