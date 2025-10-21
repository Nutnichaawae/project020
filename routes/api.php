<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| ตรงนี้คือที่ใช้สำหรับเขียน API (เช่น REST API, Mobile App)
| Routes ในนี้จะถูก prefix ด้วย "/api"
| และใช้ middleware "api" อัตโนมัติ
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
