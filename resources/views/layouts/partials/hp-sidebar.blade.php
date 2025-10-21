@php
  use Illuminate\Support\Facades\Route as R;
  $urlDashboard = R::has('hp.dashboard')       ? route('hp.dashboard')       : url('/dashboard/hp');
  $urlMembers   = R::has('hp.members.index')   ? route('hp.members.index')   : url('/dashboard/hp/members');
  $urlTrainings = R::has('hp.trainings.index') ? route('hp.trainings.index') : url('/dashboard/hp/trainings');
  $urlAlerts    = R::has('hp.alerts')          ? route('hp.alerts')          : url('/dashboard/hp/alerts');
  $urlForwards  = R::has('hp.forwards')        ? route('hp.forwards')
                : (R::has('hp.forwards.index') ? route('hp.forwards.index') : url('/dashboard/hp/forwards'));
@endphp

<aside class="hp-sidebar">
  <div class="hp-brand"><span style="font-size:20px">🏥</span><span>รพ.สต.</span></div>
  <div class="hp-menu-title">เมนู</div>
  <nav>
    <a class="hp-link {{ request()->routeIs('hp.dashboard') ? 'active' : '' }}" href="{{ $urlDashboard }}">📊 แดชบอร์ด</a>
    <a class="hp-link {{ request()->routeIs('hp.members.*') ? 'active' : '' }}" href="{{ $urlMembers }}">🧑‍⚕️ สมาชิก</a>
    <a class="hp-link {{ request()->routeIs('hp.trainings.*') ? 'active' : '' }}" href="{{ $urlTrainings }}">📅 การอบรม</a>
    <a class="hp-link {{ request()->routeIs('hp.alerts') ? 'active' : '' }}" href="{{ $urlAlerts }}">🔔 การแจ้งเตือน</a>
    <a class="hp-link {{ request()->routeIs('hp.forwards*') ? 'active' : '' }}" href="{{ $urlForwards }}">📤 การส่งต่อข้อมูล</a>
    <a class="hp-link" href="{{ url('/') }}">🏠 กลับหน้าหลัก</a>
  </nav>
</aside>
