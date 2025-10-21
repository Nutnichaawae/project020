<div class="table-responsive">
  <table class="table table-sm align-middle mb-0">
    <thead class="table-light">
      <tr>
        <th style="width:36px;">#</th>
        <th>ชื่อผู้ป่วย</th>
        <th style="width:72px;">อายุ</th>
        <th style="min-width:140px;">โรค</th>
        <th>ที่อยู่</th>
        <th style="width:140px;">เริ่มป่วย (พ.ศ.)</th>
        <th style="width:120px;">สถานะ</th>
      </tr>
    </thead>
    <tbody>
      @forelse($people as $p)
        @php
          // แปลงวันเป็นปี พ.ศ.
          $start = $p->start_date ? \Carbon\Carbon::parse($p->start_date) : null;
          $start_th = $start ? $start->format('d/m/') . ($start->year + 543) : '-';

          // แมพสถานะให้เป็นสี (ไม่แคร์ตัวพิมพ์เล็กใหญ่)
          $statusRaw = trim((string)($p->status ?? 'กักตัว'));
          $statusKey = mb_strtolower($statusRaw);
          $map = [
            'กักตัว'   => 'warning',
            'รักษาแล้ว' => 'info',
            'หายแล้ว'  => 'success',
          ];
          $color = $map[$statusKey] ?? 'secondary';
        @endphp
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td class="fw-semibold">{{ $p->patient_name ?? '-' }}</td>
          <td>{{ $p->age_years ?? '-' }}</td>
          <td>{{ $p->disease ?? '-' }}</td>
          <td class="text-muted">{{ $p->address ?? '-' }}</td>
          <td>{{ $start_th }}</td>
          <td><span class="badge bg-{{ $color }}">{{ $statusRaw }}</span></td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="text-center text-muted py-4">
            ไม่พบรายการผู้ป่วยติดเชื้อ{{ !empty($disease) ? ' สำหรับโรค '.$disease : '' }}
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
