<?php

use App\Http\Controllers\Api\Admin\RoleController;
use App\Http\Controllers\Api\Admin\UserController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// 登录注册路由
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 需要中间件验证
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

// 用户列表路由
Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->middleware('can:users.view'); // 用户列表
    Route::post('/users', [UserController::class, 'store'])->middleware('can:users.create'); // 创建
    Route::put('/users/{user}', [UserController::class, 'update'])->middleware('can:users.edit'); // 编辑
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->middleware('can:users.delete'); // 删除
    Route::post('/users/batch-delete', [UserController::class, 'batchDestroy'])->middleware('can:roles.batchDelect'); // 批量删除
    // 角色权限
    Route::post('/roles', [RoleController::class, 'store']); // 新增权限
    Route::get('/roles', [RoleController::class, 'index']); // 查看老板
    Route::get('/permissions/tree', [RoleController::class, 'permissionTree']); // 权限树
    Route::put('/roles/{role}', [RoleController::class, 'update']); // 编辑
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->middleware('can:roles.delete'); // 删除
    Route::post('/roles/batch-permissions', [RoleController::class, 'batchPermissions'])->middleware('can:roles.batchPermissions'); // 批量授权
});
