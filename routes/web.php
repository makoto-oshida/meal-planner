<?php

use App\Http\Controllers\OnboardingController;
use App\Http\Middleware\EnsureOnboardingCompleted;
use App\Http\Middleware\EnsureOnboardingNotCompleted;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', EnsureOnboardingNotCompleted::class])->group(function () {
    // オンボーディング画面
    Route::get('/onboarding/index', function () {
        return view('onboarding.index');
    })->name('onboarding.index');
    // オンボーディング：家族メンバー登録画面
    Route::get('/onboarding/member-create', function () {
        return view('onboarding.member-create');
    })->name('onboarding.member-create');
    // オンボーディング：家族メンバー編集画面
    Route::get('/onboarding/member-edit', function () {
        return view('onboarding.member-edit');
    })->name('onboarding.member-edit');
    // オンボーディング：家族メンバー登録処理
    Route::post('/onboarding', [OnboardingController::class, 'store'])->name('onboarding.store');
    // オンボーディング完了判定を保存
    Route::post('/onboarding/completed', [OnboardingController::class, 'completed'])->name('onboarding.completed');
});

Route::middleware(['auth', 'verified', EnsureOnboardingCompleted::class])->group(function () {
    // オンボーディング完了画面
    Route::view('/onboarding/complete', 'onboarding.complete')->name('onboarding-complete');
    // アプリtop画面
    Route::view('/', 'welcome')->name('home');
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
