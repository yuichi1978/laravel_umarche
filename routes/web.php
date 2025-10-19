<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComponentTestController;
use App\Http\Controllers\LifeCycleTestController;

// ゲストユーザー向け (トップページ)
Route::get('/', function () {
  return view('user.welcome');
});

// テスト用ルート (開発中のみ使用)
Route::get('/component-test1', [ComponentTestController::class, 'showComponent1']);
Route::get('/component-test2', [ComponentTestController::class, 'showComponent2']);
Route::get('/servicecontainertest', [LifeCycleTestController::class, 'showServiceContainerTest']);

// 一般ユーザー用のルート
Route::middleware(['auth', 'verified'])->group(function () {
  Route::get('/dashboard', function () {
    return view('user.dashboard');
  })->middleware(['auth:users'])->name('dashboard');

  Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
  Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
  Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// オーナ用ルート
Route::prefix('owner')->middleware(['auth:owners'])->group(function () {
  Route::get('/dashboard', function () {
    return view('owner.dashboard');
  })->name('owner.dashboard');
});

// 管理者用ルート
Route::prefix('admin')->middleware(['auth:admins'])->group(function () {
  Route::get('/dashboard', function () {
    return view('admin.dashboard');
  })->name('admin.dashboard');
});

require __DIR__ . '/auth.php';
