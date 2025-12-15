<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

require __DIR__.'/auth.php';

// Main dashboard redirect after login
Route::get('/dashboard', function () {
    $user = auth()->user();

    if (!$user) {
        return redirect()->route('login');
    }

    // If account not approved
    if ($user->status !== 'approved') {
        return redirect()->route('pending.approval');
    }

    // Explicit redirect based on role
    switch ($user->role) {
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'teacher':
            return redirect()->route('teacher.dashboard');
        case 'student':
            return redirect()->route('student.dashboard');
        default:
            return redirect('/');
    }
})->middleware(['auth'])->name('dashboard');

// Pending approval page
Route::middleware(['auth'])->get('/pending-approval', function () {
    return view('auth.pending');
})->name('pending.approval');

// Grouped routes for approved users
Route::middleware(['auth', 'approved'])->group(function () {

    // Student routes
    Route::middleware(['role:student'])->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');

        Route::get('/parts', [StudentController::class, 'parts'])->name('parts');
        Route::get('/parts/{id}', [StudentController::class, 'showPart'])->name('parts.show');
        Route::post('/parts/{id}/borrow', [StudentController::class, 'borrowPart'])->name('parts.borrow');
        Route::post('/parts/{id}/return', [StudentController::class, 'returnPart'])->name('parts.return');

        Route::get('/my-usage', [StudentController::class, 'myUsage'])->name('usage');

        Route::post('/lab/entry', [StudentController::class, 'labEntry'])->name('lab.entry');
        Route::post('/lab/exit', [StudentController::class, 'labExit'])->name('lab.exit');
    });

    // Teacher routes
    Route::middleware(['role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
        Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('dashboard');

        Route::get('/parts', [TeacherController::class, 'parts'])->name('parts');
        Route::get('/parts/{id}', [TeacherController::class, 'showPart'])->name('parts.show');
        Route::post('/parts/{id}/report-lost', [TeacherController::class, 'reportLost'])->name('parts.report-lost');

        Route::post('/observer/start', [TeacherController::class, 'startObserver'])->name('observer.start');
        Route::post('/observer/stop', [TeacherController::class, 'stopObserver'])->name('observer.stop');

        Route::get('/usage-logs', [TeacherController::class, 'usageLogs'])->name('usage.logs');

        Route::post('/alerts/{id}/acknowledge', [TeacherController::class, 'acknowledgeAlert'])->name('alerts.acknowledge');

        Route::get('/students', [TeacherController::class, 'students'])->name('students');
    });

    // Admin routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::get('/users/pending', [AdminController::class, 'pendingUsers'])->name('users.pending');
        Route::post('/users/{id}/approve', [AdminController::class, 'approveUser'])->name('users.approve');
        Route::post('/users/{id}/reject', [AdminController::class, 'rejectUser'])->name('users.reject');
        Route::get('/users', [AdminController::class, 'allUsers'])->name('users.index');
        Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');

        Route::get('/parts', [AdminController::class, 'parts'])->name('parts');
        Route::get('/parts/create', [AdminController::class, 'createPart'])->name('parts.create');
        Route::post('/parts', [AdminController::class, 'storePart'])->name('parts.store');
        Route::get('/parts/{id}/edit', [AdminController::class, 'editPart'])->name('parts.edit');
        Route::put('/parts/{id}', [AdminController::class, 'updatePart'])->name('parts.update');
        Route::delete('/parts/{id}', [AdminController::class, 'deletePart'])->name('parts.delete');

        Route::get('/statistics', [AdminController::class, 'statistics'])->name('statistics');
        Route::get('/usage-analytics', [AdminController::class, 'usageAnalytics'])->name('analytics');
        Route::get('/lab-entries', [AdminController::class, 'labEntries'])->name('lab.entries');

        Route::get('/alerts', [AdminController::class, 'alerts'])->name('alerts');
        Route::post('/alerts/create', [AdminController::class, 'createAlert'])->name('alerts.create');
        Route::delete('/alerts/{id}', [AdminController::class, 'deleteAlert'])->name('alerts.delete');
        Route::get('/maintenance', [AdminController::class, 'maintenanceAlerts'])->name('maintenance');

        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    });

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
