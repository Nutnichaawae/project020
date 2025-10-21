<?php

use Illuminate\Support\Facades\Route;

/* ===== Controllers (มีตัวไฟล์อยู่จริงแล้ว) ===== */
use App\Http\Controllers\DashboardController;       // VHV Dashboard
use App\Http\Controllers\HpDashboardController;     // HP Dashboard
use App\Http\Controllers\VhvController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\ForwardController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\DhoDashboardController;
use App\Http\Controllers\PhoDashboardController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\ProfileController;

/* ❗️ ส่วน Admin: อย่าดึง use ล่วงหน้า — กัน error ตอนยังไม่มีไฟล์คอนโทรลเลอร์ */
// use App\Http\Controllers\Admin\UserController;        // <-- ตัดออกเพื่อกัน autoload
// use App\Http\Controllers\Admin\RoleController;
// use App\Http\Controllers\Admin\PermissionController;
// use App\Http\Controllers\Admin\BroadcastController;

/* ========================= Public ========================= */
Route::get('/', fn () => view('home'))->name('home');

require __DIR__.'/auth.php';

/* ========================= Protected ========================= */
Route::middleware('auth')->group(function () {

    /* -------- Breeze Profile (หน้าโปรไฟล์กลาง) -------- */
    Route::get   ('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch ('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /* ========================= อสม. (VHV) ========================= */
    Route::prefix('dashboard/vhv')->as('vhv.')->group(function () {

        /* ---- Dashboard / สถานการณ์ ---- */
        Route::get('/', [DashboardController::class, 'vhvDashboard'])->name('dashboard');

        // รายชื่อผู้ติดเชื้อ (โหลดแยก/ใช้ใน modal)
        Route::get('/outbreak/infected', [DashboardController::class, 'infectedList'])->name('infected.list');

        /* ---- Settings (ภายใต้ prefix นี้) ---- */
        Route::get   ('/settings', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch ('/settings', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/settings', [ProfileController::class, 'destroy'])->name('profile.destroy');

        /* ---- ข้อมูล อสม. (CRUD) ---- */
        Route::get   ('/info',      [VhvController::class, 'info'])->name('info');
        Route::post  ('/info',      [VhvController::class, 'store'])->name('info.store');
        Route::put   ('/info/{id}', [VhvController::class, 'update'])->whereNumber('id')->name('info.update');
        Route::delete('/info/{id}', [VhvController::class, 'destroy'])->whereNumber('id')->name('info.destroy');

        /* ---- พื้นที่รับผิดชอบ + ครัวเรือน/เยี่ยมบ้าน ---- */
        Route::get('/area', [AreaController::class, 'index'])->name('area');

        Route::get   ('/area/{member}/households',             [AreaController::class, 'showHouseholds'])
              ->whereNumber('member')->name('area.households');

        Route::post  ('/area/{member}/households',             [AreaController::class, 'storeHousehold'])
              ->whereNumber('member')->name('area.households.store');

        Route::delete('/area/{member}/households/{household}', [AreaController::class, 'destroyHousehold'])
              ->whereNumber('member')->whereNumber('household')->name('area.households.destroy');

        Route::post  ('/area/{member}/households/{household}/visits', [AreaController::class, 'storeHouseholdVisit'])
              ->whereNumber('member')->whereNumber('household')->name('area.households.visits.store');

        Route::delete('/area/{member}/households/{household}/visits/{visit}', [AreaController::class, 'destroyHouseholdVisit'])
              ->whereNumber('member')->whereNumber('household')->whereNumber('visit')->name('area.households.visits.destroy');

        /* ---- ครัวเรือน: หัวหน้า + สมาชิก (เพิ่ม/แก้ไข/ลบ) ---- */
        Route::put('/area/{member}/households/{household}/head',
            [AreaController::class, 'updateHead']
        )->whereNumber('member')->whereNumber('household')
         ->name('area.households.head.update');

        Route::post('/area/{member}/households/{household}/persons',
            [AreaController::class, 'storePerson']
        )->whereNumber('member')->whereNumber('household')
         ->name('area.households.persons.store');

        Route::put('/area/{member}/households/{household}/persons/{person}',
            [AreaController::class, 'updatePerson']
        )->whereNumber('member')->whereNumber('household')->whereNumber('person')
         ->name('area.households.persons.update');

        Route::delete('/area/{member}/households/{household}/persons/{person}',
            [AreaController::class, 'destroyPerson']
        )->whereNumber('member')->whereNumber('household')->whereNumber('person')
         ->name('area.households.persons.destroy');

        /* ---- แจ้งเตือน ---- */
        Route::get('/alerts', [AlertController::class, 'index'])->name('alerts');

        /* ---- ส่งต่อ (VHV → HP) ---- */
        Route::get   ('/forward',            [ForwardController::class, 'vhvIndex'])->name('forward');
        Route::get   ('/forward/create',     [ForwardController::class, 'create'])->name('forward.create');
        Route::post  ('/forward',            [ForwardController::class, 'store'])->name('forward.store');
        Route::get   ('/forward/{id}/edit',  [ForwardController::class, 'edit'])->whereNumber('id')->name('forward.edit');
        Route::put   ('/forward/{id}',       [ForwardController::class, 'update'])->whereNumber('id')->name('forward.update');
        Route::delete('/forward/{id}',       [ForwardController::class, 'destroy'])->whereNumber('id')->name('forward.destroy');
        Route::put   ('/forward/{id}/status',[ForwardController::class, 'updateStatus'])->whereNumber('id')->name('forward.updateStatus');

        /* ---- อบรม (VHV เห็นรายการ + ตอบรับ) ---- */
        Route::get ('/trainings', [TrainingController::class, 'index'])->name('trainings.index');
        Route::post('/trainings/{id}/respond', [TrainingController::class, 'respond'])->whereNumber('id')->name('trainings.respond');

        /* ===== ALIAS / FALLBACK ===== */
        Route::get('/areas', fn () => redirect()->route('vhv.area'))->name('areas.index');

        Route::get('/areas/{member}/households', fn ($member) =>
            redirect()->route('vhv.area.households', ['member' => $member])
        )->whereNumber('member')->name('areas.households');

        Route::post('/areas/{member}/households', fn ($member) =>
            redirect()->route('vhv.area.households.store', ['member' => $member])
        )->whereNumber('member')->name('areas.households.store');

        Route::delete('/areas/{member}/households/{household}', fn ($member, $household) =>
            redirect()->route('vhv.area.households.destroy', ['member' => $member, 'household' => $household])
        )->whereNumber('member')->whereNumber('household')->name('areas.households.destroy');

        Route::post('/areas/{member}/households/{household}/visits', fn ($member, $household) =>
            redirect()->route('vhv.area.households.visits.store', ['member' => $member, 'household' => $household])
        )->whereNumber('member')->whereNumber('household')->name('areas.households.visits.store');

        Route::delete('/areas/{member}/households/{household}/visits/{visit}', fn ($member, $household, $visit) =>
            redirect()->route('vhv.area.households.visits.destroy', [
                'member' => $member, 'household' => $household, 'visit' => $visit
            ])
        )->whereNumber('member')->whereNumber('household')->whereNumber('visit')->name('areas.households.visits.destroy');

        Route::get('/alerts/index', fn () => redirect()->route('vhv.alerts'))->name('alerts.index');
    });

    /* ========================= รพ.สต. (HP) ========================= */
    Route::prefix('dashboard/hp')->as('hp.')->group(function () {

        Route::get('/', [HpDashboardController::class, 'index'])->name('dashboard');

        Route::get('/vhv',       fn () => redirect()->route('hp.dashboard'))->name('vhv');
        Route::get('/vhv-info',  fn () => redirect()->route('hp.dashboard'))->name('vhv.info');
        Route::get('/vhv/index', fn () => redirect()->route('hp.dashboard'))->name('vhv.index');

        // สมาชิก
        Route::get   ('/members',           [HpDashboardController::class, 'membersIndex'])->name('members.index');
        Route::get   ('/members/create',    [HpDashboardController::class, 'membersCreate'])->name('members.create');
        Route::post  ('/members',           [HpDashboardController::class, 'membersStore'])->name('members.store');
        Route::get   ('/members/{id}/edit', [HpDashboardController::class, 'membersEdit'])->whereNumber('id')->name('members.edit');
        Route::put   ('/members/{id}',      [HpDashboardController::class, 'membersUpdate'])->whereNumber('id')->name('members.update');
        Route::delete('/members/{id}',      [HpDashboardController::class, 'membersDestroy'])->whereNumber('id')->name('members.destroy');

        // แจ้งเตือน
        Route::get ('/alerts',        [HpDashboardController::class, 'alertsIndex'])->name('alerts');
        Route::get ('/alerts/create', [HpDashboardController::class, 'alertsCreate'])->name('alerts.create');
        Route::post('/alerts',        [HpDashboardController::class, 'alertsStore'])->name('alerts.store');

        // ข้อมูลส่งต่อ
        Route::get ('/forwards',       [HpDashboardController::class, 'forwardsIndex'])->name('forwards');
        Route::get ('/forwards-index', [HpDashboardController::class, 'forwardsIndex'])->name('forwards.index');

        // อัปเดตสถานะการส่งต่อ
        Route::put('/forward/{id}/status',  [ForwardController::class, 'updateProcessStatus'])
              ->whereNumber('id')->name('forward.updateStatus');

        // อบรม (HP จัดการ + เชิญ อสม.)
        Route::get ('/trainings',             [TrainingController::class, 'index'])->name('trainings.index');
        Route::post('/trainings',             [TrainingController::class, 'store'])->name('trainings.store');

        // เชิญ อสม.
        Route::get ('/trainings/{id}/invite', [TrainingController::class, 'inviteForm'])
              ->whereNumber('id')->name('trainings.invite');
        Route::post('/trainings/{id}/invite', [TrainingController::class, 'inviteStore'])
              ->whereNumber('id')->name('trainings.invite.store');
    });

    /* ========================= DHO / PHO ========================= */
    Route::prefix('dashboard/dho')->as('dho.')->group(function () {
        Route::get('/', [DhoDashboardController::class, 'index'])->name('dashboard');
    });

    Route::prefix('dashboard/pho')->as('pho.')->group(function () {
        Route::get('/', [PhoDashboardController::class, 'index'])->name('dashboard');
    });

    /* ========================= Admin (จัดการระบบรวม) ========================= */
    Route::prefix('dashboard/admin')->as('admin.')->group(function () {

        // ตรวจว่าไฟล์คอนโทรลเลอร์ admin มีครบหรือยัง
        $hasAdmin = class_exists(\App\Http\Controllers\Admin\UserController::class)
            && class_exists(\App\Http\Controllers\Admin\RoleController::class)
            && class_exists(\App\Http\Controllers\Admin\PermissionController::class)
            && class_exists(\App\Http\Controllers\Admin\BroadcastController::class);

        if ($hasAdmin) {
            // ✅ ใช้คอนโทรลเลอร์จริง เมื่อไฟล์พร้อมแล้ว
            Route::get('/', fn () => view('dashboard.admin'))->name('dashboard');

            Route::get   ('/users',           [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
            Route::get   ('/users/create',    [\App\Http\Controllers\Admin\UserController::class, 'create'])->name('users.create');
            Route::post  ('/users',           [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('users.store');
            Route::get   ('/users/{id}/edit', [\App\Http\Controllers\Admin\UserController::class, 'edit'])->whereNumber('id')->name('users.edit');
            Route::put   ('/users/{id}',      [\App\Http\Controllers\Admin\UserController::class, 'update'])->whereNumber('id')->name('users.update');
            Route::delete('/users/{id}',      [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->whereNumber('id')->name('users.destroy');

            Route::get   ('/roles',           [\App\Http\Controllers\Admin\RoleController::class, 'index'])->name('roles.index');
            Route::post  ('/roles',           [\App\Http\Controllers\Admin\RoleController::class, 'store'])->name('roles.store');
            Route::put   ('/roles/{id}',      [\App\Http\Controllers\Admin\RoleController::class, 'update'])->whereNumber('id')->name('roles.update');
            Route::delete('/roles/{id}',      [\App\Http\Controllers\Admin\RoleController::class, 'destroy'])->whereNumber('id')->name('roles.destroy');

            Route::get   ('/permissions',           [\App\Http\Controllers\Admin\PermissionController::class, 'index'])->name('permissions.index');
            Route::post  ('/permissions',           [\App\Http\Controllers\Admin\PermissionController::class, 'store'])->name('permissions.store');
            Route::put   ('/permissions/{id}',      [\App\Http\Controllers\Admin\PermissionController::class, 'update'])->whereNumber('id')->name('permissions.update');
            Route::delete('/permissions/{id}',      [\App\Http\Controllers\Admin\PermissionController::class, 'destroy'])->whereNumber('id')->name('permissions.destroy');

            Route::get ('/broadcast',  [\App\Http\Controllers\Admin\BroadcastController::class, 'index'])->name('broadcast');
            Route::post('/broadcast',  [\App\Http\Controllers\Admin\BroadcastController::class, 'send'])->name('broadcast.send');

            Route::get('/home', fn () => redirect()->route('home'))->name('home');
        } else {
            // 🟡 ยังไม่มีไฟล์คอนโทรลเลอร์ → ให้ route ชั่วคราวเป็น closure เพื่อกันพัง
            Route::get('/', fn () => response()->view('dashboard.admin', [
                'message' => 'Admin module is not ready (controllers missing).'
            ], 200))->name('dashboard');

            // ให้ path สำคัญ ๆ ตอบ 501 ชั่วคราว แต่ยังมีชื่อ route ให้ Blade อ้างได้
            Route::match(['get','post','put','delete'], '/users/{any?}', fn () =>
                abort(501, 'Admin controllers missing.')
            )->where('any','.*')->name('users.index');

            Route::match(['get','post','put','delete'], '/roles/{any?}', fn () =>
                abort(501, 'Admin controllers missing.')
            )->where('any','.*')->name('roles.index');

            Route::match(['get','post','put','delete'], '/permissions/{any?}', fn () =>
                abort(501, 'Admin controllers missing.')
            )->where('any','.*')->name('permissions.index');

            Route::match(['get','post'], '/broadcast', fn () =>
                abort(501, 'Admin controllers missing.')
            )->name('broadcast');

            Route::get('/home', fn () => redirect()->route('home'))->name('home');
        }
    });
});
