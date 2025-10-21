<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขข้อมูล อสม.</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">✏️ แก้ไขข้อมูล อสม.</h2>

    <form action="{{ route('vhv.info.update', $member->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">ชื่อ-นามสกุล</label>
            <input type="text" name="name" class="form-control" value="{{ $member->name }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">เบอร์โทรศัพท์</label>
            <input type="text" name="phone" class="form-control" value="{{ $member->phone }}">
        </div>
        <div class="mb-3">
            <label class="form-label">พื้นที่รับผิดชอบ</label>
            <input type="text" name="area" class="form-control" value="{{ $member->area }}">
        </div>
        <button type="submit" class="btn btn-success">บันทึกการแก้ไข</button>
        <a href="{{ route('vhv.info') }}" class="btn btn-secondary">ยกเลิก</a>
    </form>
</div>

</body>
</html>