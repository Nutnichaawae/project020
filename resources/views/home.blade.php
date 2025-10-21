<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ระบบรายงานโรคระบาด</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .hero{
      position:relative;
      background:url('https://images.unsplash.com/photo-1584036561566-baf8f5f1b144?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
      color:#fff; text-align:center; padding:120px 20px;
    }
    .hero::before{
      content:""; position:absolute; inset:0; background:rgba(0,0,0,.35);
    }
    .hero > *{ position:relative; z-index:1; }
    .hero h1{ font-size:3rem; font-weight:bold; text-shadow:2px 2px 5px rgba(0,0,0,.7); }
    .hero p{ font-size:1.3rem; text-shadow:1px 1px 3px rgba(0,0,0,.7); }
    .feature-box{ background:#fff; border-radius:12px; box-shadow:0 8px 24px rgba(0,0,0,.12); padding:30px; text-align:center; transition:.25s; height:100%; }
    .feature-box:hover{ transform:translateY(-4px); }
    .feature-box img{ width:64px; margin-bottom:12px; }
    a.box-link{ text-decoration:none; color:inherit; display:block; height:100%; }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">ระบบรายงานโรคระบาด</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="#">หน้าหลัก</a></li>
          <li class="nav-item"><a class="nav-link" href="#">เกี่ยวกับ</a></li>
          <li class="nav-item"><a class="nav-link" href="#">เอกสาร</a></li>
          <li class="nav-item"><a class="nav-link" href="#">ติดต่อ</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <section class="hero">
    <h1>ระบบรายงานโรคระบาด</h1>
    <p>ติดตาม ตรวจสอบ และจัดการข้อมูลโรคระบาดในชุมชน</p>

    <!-- Dropdown เลือกหน่วยงาน -->
    <div class="dropdown mt-3">
      <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
        เลือกหน่วยงาน
      </button>
      <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
        <li><a class="dropdown-item" href="{{ url('/dashboard/vhv') }}">อสม.</a></li>
        <li><a class="dropdown-item" href="{{ url('/dashboard/hp') }}">รพ.สต.</a></li>
        <li><a class="dropdown-item" href="{{ url('/dashboard/admin') }}">แอดมิน</a></li>
      </ul>
    </div>
  </section>

  <!-- Features -->
  <section class="container py-5">
    <div class="row text-center g-4 justify-content-center">
      <!-- อสม. -->
      <div class="col-md-4">
        <a href="{{ url('/dashboard/vhv') }}" class="box-link" aria-label="ไปยังแดชบอร์ด อสม.">
          <div class="feature-box">
            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="">
            <h5 class="mt-2">อสม.</h5>
            <p class="mb-0">รายงานผู้ป่วยและข้อมูลในพื้นที่</p>
          </div>
        </a>
      </div>

      <!-- รพ.สต. -->
      <div class="col-md-4">
        <a href="{{ url('/dashboard/hp') }}" class="box-link" aria-label="ไปยังแดชบอร์ด รพ.สต.">
          <div class="feature-box">
            <img src="https://cdn-icons-png.flaticon.com/512/1995/1995574.png" alt="">
            <h5 class="mt-2">รพ.สต.</h5>
            <p class="mb-0">ตรวจสอบและยืนยันข้อมูลจาก อสม.</p>
          </div>
        </a>
      </div>

      <!-- แอดมิน -->
      <div class="col-md-4">
        <a href="{{ url('/dashboard/admin') }}" class="box-link" aria-label="ไปยังแดชบอร์ดแอดมิน">
          <div class="feature-box">
            <img src="https://cdn-icons-png.flaticon.com/512/3593/3593444.png" alt="">
            <h5 class="mt-2">แอดมิน</h5>
            <p class="mb-0">ภาพรวมทั้งระบบ รายงาน และการตั้งค่า</p>
          </div>
        </a>
      </div>
    </div>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
