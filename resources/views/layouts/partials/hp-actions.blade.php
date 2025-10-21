@php
  use Illuminate\Support\Facades\Route as R;
  $urlAlerts   = R::has('hp.alerts') ? route('hp.alerts') : url('/dashboard/hp/alerts');
  $urlForwards = R::has('hp.forwards') ? route('hp.forwards')
               : (R::has('hp.forwards.index') ? route('hp.forwards.index') : url('/dashboard/hp/forwards'));
  $urlSettings = R::has('profile.edit') ? route('profile.edit') : url('/profile');
@endphp

<div class="d-flex gap-2">
  <a href="{{ $urlForwards }}" class="btn btn-success btn-soft"><span>📤</span> ส่งต่อข้อมูล</a>
  <a href="{{ $urlAlerts }}"   class="btn btn-danger  btn-soft"><span>🔔</span> การแจ้งเตือน</a>
</div>
