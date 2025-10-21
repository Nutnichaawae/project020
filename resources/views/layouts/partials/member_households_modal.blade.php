{{-- resources/views/layouts/member_households_modal.blade.php --}}
@php
    // เตรียมคอลเลกชันครัวเรือน (รองรับทั้ง relation และ array)
    $households = collect($member->households ?? []);
    $count = $households->count();
@endphp

<div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}Label" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="{{ $modalId }}Label">
          ครัวเรือนที่ดูแล — <span class="fw-bold">{{ $member->name }}</span>
          <small class="text-muted ms-2">ทั้งหมด {{ number_format($count) }} ราย</small>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="ปิด"></button>
      </div>

      <div class="modal-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th style="min-width: 220px;">ชื่อ–นามสกุล</th>
                <th style="min-width: 90px;">เพศ</th>
                <th style="min-width: 80px;">อายุ</th>
                <th style="min-width: 160px;">เลขบัตร ปชช.</th>
                <th style="min-width: 140px;">เบอร์โทร</th>
                <th style="min-width: 160px;">โรคประจำตัว</th>
              </tr>
            </thead>
            <tbody>
              @forelse($households as $h)
                @php
                  // map ฟิลด์ให้ยืดหยุ่นกับสคีมาที่ต่างกัน
                  $fullName   = $h->full_name ?? $h->name ?? $h->fullname ?? '-';
                  $gender     = $h->gender    ?? $h->sex   ?? '-';
                  $age        = $h->age_years ?? $h->age   ?? '-';
                  $idCard     = $h->id_card   ?? $h->citizen_id ?? $h->cid ?? '-';
                  $phone      = $h->phone     ?? $h->tel   ?? $h->mobile ?? '-';
                  $chronic    = $h->chronic_disease ?? $h->congenital_disease ?? $h->chronic ?? '-';
                @endphp
                <tr>
                  <td class="fw-semibold">{{ $fullName ?: '-' }}</td>
                  <td>{{ $gender ?: '-' }}</td>
                  <td>{{ $age !== '' ? $age : '-' }}</td>
                  <td class="text-nowrap">{{ $idCard ?: '-' }}</td>
                  <td class="text-nowrap">{{ $phone ?: '-' }}</td>
                  <td>{{ $chronic ?: '-' }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="text-center text-muted py-4">
                    ไม่พบข้อมูลครัวเรือนที่ดูแล
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
      </div>

    </div>
  </div>
</div>
