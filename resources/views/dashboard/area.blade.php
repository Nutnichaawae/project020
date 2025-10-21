@extends('layouts.app')

@section('content')
<div class="container-fluid">
    
            <h2>📍 พื้นที่รับผิดชอบของ อสม.</h2>
            <p class="text-muted">แสดงรายชื่ออสม.แยกตามหมู่บ้าน/ชุมชนที่รับผิดชอบ</p>

            @foreach($areas as $area)
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <strong>พื้นที่:</strong> {{ $area->area }}
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>ชื่อ - นามสกุล</th>
                                    <th>เบอร์โทรศัพท์</th>
                                    <th>ที่อยู่</th>
                                    <th>การจัดการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($members->where('area', $area->area) as $m)
                                    <tr>
                                        <td>{{ $m->id }}</td>
                                        <td>{{ $m->name }}</td>
                                        <td>{{ $m->phone }}</td>
                                        <td>{{ $m->address }}</td>
                                        <td>
                                            <a href="#" class="btn btn-info btn-sm text-white">ดู</a>
                                            <a href="#" class="btn btn-warning btn-sm">แก้ไข</a>
                                            <a href="#" class="btn btn-danger btn-sm">ลบ</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
