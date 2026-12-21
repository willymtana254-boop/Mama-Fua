<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminServiceController;
use App\Http\Controllers\ClientRequestController;
use App\Http\Controllers\ClientBookingController;
use App\Http\Controllers\MamaFuaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/',[PublicController::class,'index'])->name('home');

// Breeze sends users to  /dashboard after login: route each role to its own area
Route::get('/dashboard',fn () => match(auth()->user()->role) {
    'admin'    => redirect()->route('admin.index'),
    'mama_fua' => redirect()->route('fua.dashboard'),
    default    => redirect()->route('home'),
})->middleware('auth')->name('dashboard');

Route::middleware(['auth','role:client'])->group(function(){
    Route::post('/mama-fuas/{profile}/request',[ClientRequestController::class,'store'])->name('requests.store');
    Route::get('/requests/{serviceRequest}/rebook',[ClientRequestController::class,'rebook'])->name('requests.rebook');

    Route::get('/my-bookings', [ClientBookingController::class,'index'])->name('client.bookings');
    Route::patch('/my-bookings/{servicesRequest}/cancel', [ClientBookingController::class,'cancel'])->name('client.bookings.cancel');
    Route::post('/my-bookings/{serviceRequest}/review',[ClientBookingController::class,'review'])->name('client.bookings.review');
});

Route::middleware(['auth','role:mama_fua'])->prefix('fua')->group(function() {
    Route::get('/',[MamaFuaController::class,'dashboard'])->name('fua.dashboard');
    Route::patch('/requests/{serviceRequest}',[MamaFuaController::class,'updateRequest'])->name('fua.requests.update');
    Route::get('/services',[MamaFuaController::class, 'services'])->name('fua.services');
    Route::put('/services',[MamaFuaController::class,  'saveServices'])->name('fua.services.save');
});

Route::middleware(['auth','role:admin'])->prefix('admin')->group(function(){
    Route::get('/',[AdminController::class,'index'])->name('admin.index');
    Route::patch('/mama-fuas/{profile}',[AdminController::class,'setstatus'])->name('admin.status');
    Route::get('/mama-fuas/{profile}/id', [AdminController::class,'idPhoto'])->name('admin.id');

    Route::get('/services', [AdminServiceController::class, 'index'])->name('admin.services');
    Route::post('/services',[AdminServiceController::class,  'store'])->name('admin.services.store');
    Route::patch('/services/{service}',[AdminServiceController::class, 'update'])->name('admin.services.update');
    
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
