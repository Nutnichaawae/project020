<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>รพ.สต.</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">รพ.สต.</a>
    </div>
  </nav>
  <div class="container-fluid mt-3">
    @yield('content')
  </div>
</body>
</html>
