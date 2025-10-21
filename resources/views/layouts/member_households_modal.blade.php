{{-- resources/views/layouts/member_households_modal.blade.php --}}
@php
  use Carbon\Carbon;

  /** ฟังก์ชันช่วย: แปลงวันเกิดเป็นอายุ (ปี) */
  $ageFromDob = function($dob) {
    if (!$dob) return null;
    try { return Carbon::parse($dob)->age; } catch (\Throwable $e) { return null; }
  };

  /** ปกติเราจะได้ $member->households มาจาก controller */
  $raw = collect($member->households ?? []);

  /**
   * สร้างโครงสร้างการ์ดครัวเรือนมาตรฐาน:
   * [
   *   house_no, village,
   *   head => [name,cid,dob,age,education,occupation,chronic],
   *   members => [[...], ...], total
   * ]
   */
  $cards = collect();

  if ($raw->isNotEmpty() && (data_get($raw->first(), 'members') !== null || array_key_exists('members', (array)$raw->first()))) {
    // ---- แบบบ้านละเรคอร์ด (มี head/members อยู่แล้ว) ----
    $cards = $raw->map(function($h) use ($ageFromDob) {
      $head = (array) data_get($h, 'head', []);
      $normHead = [
        'name'       => data_get($head,'name','-'),
        'cid'        => data_get($head,'cid',''),
        'dob'        => data_get($head,'dob',''),
        'age'        => data_get($head,'age') ?? $ageFromDob(data_get($head,'dob')),
        'education'  => data_get($head,'education',''),
        'occupation' => data_get($head,'occupation',''),
        'chronic'    => data_get($head,'chronic',''),
      ];

      $members = collect(data_get($h,'members',[]))->map(function($m) use ($ageFromDob){
        $m = (array) $m;
        return [
          'name'       => $m['name'] ?? '-',
          'cid'        => $m['cid'] ?? '',
          'dob'        => $m['dob'] ?? '',
          'age'        => $m['age'] ?? $ageFromDob($m['dob'] ?? null),
          'education'  => $m['education'] ?? '',
          'occupation' => $m['occupation'] ?? '',
          'chronic'    => $m['chronic'] ?? '',
        ];
      })->values();

      return [
        'house_no' => data_get($h,'house_no','-'),
        'village'  => data_get($h,'village','-'),
        'head'     => $normHead,
        'members'  => $members->take(10)->all(),
        'total'    => max( count($members), 1 ),
      ];
    });

  } else {
    // ---- แบบเป็นรายชื่อบุคคล (จัดกลุ่มบ้านเลขที่/หมู่เอง) ----
    $grouped = $raw->groupBy(function($p){
      $v = data_get($p,'village','-');
      $h = data_get($p,'house_no','-');
      return "{$v}|{$h}";
    });

    $cards = $grouped->map(function($people, $key) use ($ageFromDob) {
      [$village,$houseNo] = explode('|', $key, 2);

      // หา head จาก is_head==1; หากไม่มี ใช้คนแรก
      $headRow = $people->firstWhere('is_head', 1) ?? $people->first();

      $norm = function($row) use ($ageFromDob) {
        $r = (array) $row;
        return [
          'name'       => $r['full_name'] ?? $r['name'] ?? $r['fullname'] ?? '-',
          'cid'        => $r['id_card'] ?? $r['citizen_id'] ?? $r['cid'] ?? '',
          'dob'        => $r['dob'] ?? '',     // ควรเป็น yyyy-mm-dd
          'age'        => $r['age_years'] ?? $r['age'] ?? $ageFromDob($r['dob'] ?? null),
          'education'  => $r['education'] ?? '',
          'occupation' => $r['occupation'] ?? '',
          'chronic'    => $r['chronic_disease'] ?? $r['congenital_disease'] ?? $r['chronic'] ?? '',
        ];
      };

      $head = $norm($headRow);
      $members = $people->map($norm)->values()->take(10);

      return [
        'house_no' => $houseNo ?? '-',
        'village'  => $village ?? '-',
        'head'     => $head,
        'members'  => $members->all(),
        'total'    => $people->count(),
      ];
    })->values();
  }

  // กรณีไม่มีข้อมูลเลย เติมตัวอย่างให้ UI แสดงผลได้
  if ($cards->isEmpty()) {
    $cards = collect([[
      'house_no' => '123/4',
      'village'  => 'หมู่ที่ 3 บ้านคลอง',
      'head'     => [
        'name'=>'นายสมชาย ใจดี','cid'=>'1234567890123','dob'=>'1985-05-10','age'=>$ageFromDob('1985-05-10'),
        'education'=>'ม.6','occupation'=>'เกษตรกร','chronic'=>'เบาหวาน'
      ],
      'members'  => [
        ['name'=>'นางสายฝน ใจดี','cid'=>'1234567890124','dob'=>'1986-08-12','age'=>$ageFromDob('1986-08-12'),'education'=>'ปวช.','occupation'=>'ค้าขาย','chronic'=>'-'],
        ['name'=>'ด.ช.สดใส ใจดี','cid'=>'','dob'=>'2012-01-01','age'=>$ageFromDob('2012-01-01'),'education'=>'กำลังศึกษา','occupation'=>'-','chronic'=>'-'],
      ],
      'total'    => 3,
    ]]);
  }
@endphp

<div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}Label" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="{{ $modalId }}Label">
          🏡 ครัวเรือนที่ดูแล — <span class="fw-bold">{{ $member->name }}</span>
          <small class="text-muted ms-2">ทั้งหมด {{ number_format($cards->count()) }} ครัวเรือน</small>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="ปิด"></button>
      </div>

      <div class="modal-body">
        <div class="row g-3">
          @foreach($cards as $h)
            <div class="col-12">
              <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <div class="fw-bold">
                    หัวหน้าครัวเรือน: {{ $h['head']['name'] ?? '-' }}
                    <div class="text-muted small">
                      บ้านเลขที่ {{ $h['house_no'] ?? '-' }} • {{ $h['village'] ?? '-' }}
                    </div>
                  </div>
                  <span class="badge text-bg-success">สมาชิก {{ $h['total'] }}</span>
                </div>

                <div class="card-body">
                  {{-- สรุปหัวหน้าครัวเรือน --}}
                  <div class="mb-2 small text-muted">ข้อมูลหัวหน้าครัวเรือน</div>
                  <div class="table-responsive">
                    <table class="table table-sm align-middle">
                      <thead class="table-light">
                        <tr>
                          <th>ชื่อ-สกุล</th>
                          <th>เลขบัตรปชช</th>
                          <th>ว/ด/ป เกิด</th>
                          <th>อายุ</th>
                          <th>การศึกษา</th>
                          <th>อาชีพ</th>
                          <th>โรคประจำตัว</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td class="fw-semibold">{{ $h['head']['name'] ?? '-' }}</td>
                          <td>{{ $h['head']['cid'] ?? '-' }}</td>
                          <td>{{ $h['head']['dob'] ?? '-' }}</td>
                          <td class="text-center">{{ $h['head']['age'] ?? '-' }}</td>
                          <td>{{ $h['head']['education'] ?? '-' }}</td>
                          <td>{{ $h['head']['occupation'] ?? '-' }}</td>
                          <td>{{ $h['head']['chronic'] ?? '-' }}</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  {{-- สมาชิกในครัวเรือน (สูงสุด 10 คน รวมถึงหัวหน้าถ้าคุณรวมไว้) --}}
                  <div class="mt-3 mb-2 small text-muted">สมาชิกในครัวเรือน (สูงสุด 10 คน)</div>
                  <div class="table-responsive">
                    <table class="table table-sm align-middle">
                      <thead class="table-light">
                        <tr>
                          <th style="width:40px">#</th>
                          <th>ชื่อ-สกุล</th>
                          <th>เลขบัตรปชช</th>
                          <th>ว/ด/ป เกิด</th>
                          <th>อายุ</th>
                          <th>การศึกษา</th>
                          <th>อาชีพ</th>
                          <th>โรคประจำตัว</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach(collect($h['members'])->take(10) as $i => $m)
                          <tr>
                            <td class="text-center">{{ $i+1 }}</td>
                            <td class="fw-semibold">{{ $m['name'] ?? '-' }}</td>
                            <td>{{ $m['cid'] ?? '-' }}</td>
                            <td>{{ $m['dob'] ?? '-' }}</td>
                            <td class="text-center">{{ $m['age'] ?? '-' }}</td>
                            <td>{{ $m['education'] ?? '-' }}</td>
                            <td>{{ $m['occupation'] ?? '-' }}</td>
                            <td>{{ $m['chronic'] ?? '-' }}</td>
                          </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>

                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
      </div>

    </div>
  </div>
</div>
