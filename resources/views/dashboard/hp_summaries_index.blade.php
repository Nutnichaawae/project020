@extends('layouts.hp')
@section('title','สรุปรายงานส่ง สสอ.')

@section('content')
<h4 class="fw-bold mb-3">สรุปรายงานรายเดือน (ตัวอย่าง)</h4>
<div class="card">
  <div class="card-body p-0">
    <table class="table mb-0">
      <thead class="table-light">
      <tr><th>เดือน</th><th class="text-end">จำนวนรายการส่งต่อ</th></tr>
      </thead>
      <tbody>
      @forelse($perMonth as $row)
        <tr>
          <td>{{ $row->ym }}</td>
          <td class="text-end">{{ number_format($row->cnt) }}</td>
        </tr>
      @empty
        <tr><td colspan="2" class="text-center text-muted py-4">ไม่มีข้อมูล</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
