<?php

use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\FlagController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RebuttalController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TargetController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// 認証・メール認証必須
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/', [TargetController::class, 'index'])->name('home');
    Route::get('/targets/{target}', [TargetController::class, 'show'])->name('targets.show');

    Route::get('/reports/create', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');

    Route::post('/reports/{report}/rebuttal', [RebuttalController::class, 'store'])->name('rebuttals.store');
    Route::post('/reports/{report}/flag', [FlagController::class, 'store'])->name('flags.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/withdrawal', [ProfileController::class, 'confirmWithdrawal'])->name('withdrawal.confirm');
    Route::delete('/withdrawal', [ProfileController::class, 'destroy'])->name('withdrawal.destroy');
});

// 管理者専用
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->group(function () {
    Route::get('/reports', [AdminReportController::class, 'index'])->name('admin.reports.index');
    Route::patch('/reports/{report}/status', [AdminReportController::class, 'updateStatus'])->name('admin.reports.status');
    Route::delete('/reports/{report}', [AdminReportController::class, 'destroy'])->name('admin.reports.destroy');

    Route::get('/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::patch('/users/{user}/freeze', [AdminUserController::class, 'freeze'])->name('admin.users.freeze');
    Route::patch('/users/{user}/unfreeze', [AdminUserController::class, 'unfreeze'])->name('admin.users.unfreeze');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
});

// E2Eテスト用ヘルパー（local環境のみ）
if (app()->environment('local')) {
    Route::post('/test/create-verified-user', function () {
        $user = User::factory()->create(['email_verified_at' => now()]);

        return response()->json([
            'id' => $user->id,
            'email' => $user->email,
            'name' => $user->name,
            'password' => 'password',
        ]);
    });

    Route::delete('/test/users/{userId}', function (int $userId) {
        User::withTrashed()->where('id', $userId)->forceDelete();

        return response()->json(['ok' => true]);
    });

    Route::middleware(['auth'])->group(function () {
        Route::get('/test/clear-my-reports', function () {
            auth()->user()->reports()->delete();

            return response()->json(['ok' => true]);
        });

        Route::get('/test/clear-my-rebuttals', function () {
            auth()->user()->rebuttals()->delete();

            return response()->json(['ok' => true]);
        });

        Route::get('/test/clear-my-flags', function () {
            auth()->user()->flags()->delete();

            return response()->json(['ok' => true]);
        });

        Route::patch('/test/reset-profile', function () {
            auth()->user()->update([
                'name' => 'テストユーザー',
                'area' => '東京都',
                'instrument' => 'ギター',
                'sns_url' => null,
            ]);

            return response()->json(['ok' => true]);
        });
    });
}

require __DIR__.'/auth.php';
