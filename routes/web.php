<?php

use App\Http\Controllers\BackupController;
use App\Http\Controllers\BuildingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ImprintController;
use App\Http\Controllers\InstrumentController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\Settings\SecurityController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Sign-in, registration, password reset and two-factor routes come from
// Fortify; see config/fortify.php and App\Providers\FortifyServiceProvider.

/* Public: anyone in the lab can scan a label, move an instrument, reprint a label. */

Route::get('/', fn (Request $request) => to_route($request->user() ? 'dashboard' : 'instruments.index'))->name('home');

Route::controller(InstrumentController::class)->prefix('instruments')->name('instruments.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{instrument}', 'show')->whereNumber('instrument')->name('show');
    Route::get('/{instrument}/labels', 'labels')->whereNumber('instrument')->name('labels');
    Route::put('/{instrument}/location', 'move')->whereNumber('instrument')->middleware('throttle:public-write')->name('move');
});

Route::get('/imprint', [ImprintController::class, 'show'])->name('imprint');

/* Any signed-in user */

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('instruments', InstrumentController::class)->except(['index', 'show']);

    Route::get('/locations', LocationController::class)->name('locations');
    Route::apiResource('buildings', BuildingController::class)->only(['store', 'update', 'destroy']);
    Route::apiResource('rooms', RoomController::class)->only(['store', 'update', 'destroy']);
    Route::apiResource('places', PlaceController::class)->only(['store', 'update', 'destroy']);

    Route::redirect('/settings', '/settings/profile');
    Route::get('/settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/settings/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/settings/security', SecurityController::class)->middleware('password.confirm')->name('security');
    Route::inertia('/settings/appearance', 'settings/Appearance')->name('appearance');

    /* Admins */

    Route::middleware('can:administer')->group(function () {
        Route::resource('users', UserController::class)->except('show');

        Route::get('/settings/imprint', [ImprintController::class, 'edit'])->name('imprint.edit');
        Route::put('/settings/imprint', [ImprintController::class, 'update'])->name('imprint.update');

        Route::resource('settings/backups', BackupController::class)->only(['index', 'store', 'show', 'destroy']);
    });
});

/* Addresses from before the redesign, for bookmarks and links in documents. */

Route::get('/find', fn (Request $request) => to_route('instruments.index', $request->only('q')));
Route::get('/find/{id}', fn (int $id) => to_route('instruments.show', $id))->whereNumber('id');

foreach ([
    '/home' => '/dashboard',
    '/admin/home' => '/dashboard',
    '/userhome' => '/dashboard',
    '/search' => '/instruments',
    '/add-instrument' => '/instruments/create',
    '/building' => '/locations',
    '/room' => '/locations',
    '/place' => '/locations',
    '/user/profile' => '/settings/profile',
    '/setting/impressum' => '/settings/imprint',
] as $old => $new) {
    Route::permanentRedirect($old, $new);
}

// Unknown addresses go through the web middleware, so the error page knows who is signed in.
Route::fallback(fn () => abort(404));
