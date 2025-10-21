@extends('layouts.app')

@section('content')
<div class="mt-4">
    <div class="card shadow">
        <div class="card-body">
            <h2 class="mb-3">📊 แดชบอร์ด</h2>
            <p>สวัสดีคุณ <b>{{ Auth::user()->name }}</b> คุณได้เข้าสู่ระบบเรียบร้อยแล้ว 🎉</p>

            <!-- ตัวอย่างเมนู -->
            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title">👩‍⚕️ ข้อมูล อสม.</h5>
                            <p class="card-text">จัดการข้อมูล อสม. ในพื้นที่</p>
                            <a href="{{ url('/dashboard/vhv') }}" class="btn btn-primary btn-sm">ไปยังหน้า อสม.</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title">🏥 รพ.สต.</h5>
                            <p class="card-text">ดูแลผู้ป่วยและประสานงาน</p>
                            <a href="{{ url('/dashboard/hp') }}" class="btn btn-primary btn-sm">ไปยังหน้า รพ.สต.</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title">📑 สสอ.</h5>
                            <p class="card-text">ติดตามรายงานจาก รพ.สต.</p>
                            <a href="{{ url('/dashboard/dho') }}" class="btn btn-primary btn-sm">ไปยังหน้า สสอ.</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title">🏛️ สสจ.</h5>
                            <p class="card-text">วิเคราะห์ข้อมูลระดับจังหวัด</p>
                            <a href="{{ url('/dashboard/pho') }}" class="btn btn-primary btn-sm">ไปยังหน้า สสจ.</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 
@endsection
