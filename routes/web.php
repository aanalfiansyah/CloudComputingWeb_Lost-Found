<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\CommentController; // <--- Tambahkan ini
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\AdminItemController;
use App\Http\Controllers\Admin\AdminClaimController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/items/my-reports', [ItemController::class, 'myReports'])->name('items.my-reports');
    Route::resource('items', ItemController::class);
    Route::resource('claims', ClaimController::class)->only(['create', 'store']);

    // Route komentar baru
    Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategoryController::class);
    Route::resource('locations', LocationController::class);
    
    Route::get('/items', [AdminItemController::class, 'index'])->name('items.index');
    Route::patch('/items/{item}/verify', [AdminItemController::class, 'verify'])->name('items.verify');
    Route::delete('/items/{item}', [AdminItemController::class, 'destroy'])->name('items.destroy');
    
    Route::get('/claims', [AdminClaimController::class, 'index'])->name('claims.index');
    Route::patch('/claims/{claim}/approve', [AdminClaimController::class, 'approve'])->name('claims.approve');
    Route::patch('/claims/{claim}/reject', [AdminClaimController::class, 'reject'])->name('claims.reject');
    Route::get('/claims/{claim}/proof', [AdminClaimController::class, 'showProof'])->name('claims.proof');
    Route::get('/admin/claims/{claim}/proof', [AdminClaimController::class, 'showProof'])->name('admin.claims.proof');
});
