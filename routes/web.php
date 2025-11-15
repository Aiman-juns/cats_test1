<?php

// --- These are from your existing file ---
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

// --- We need to ADD this one for Google Auth ---
use App\Http\Controllers\Auth\GoogleController;

// --- This is your existing 'home' route ---
Route::get('/', function () {
    return view('welcome');
})->name('home');

// --- This is your existing 'dashboard' route for USERS ---
Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// --- This is your existing 'settings' group for USERS ---
Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('profile.edit');
    Route::get('settings/password', Password::class)->name('user-password.edit');
    Route::get('settings/appearance', Appearance::class)->name('appearance.edit');

    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
        

        Route::view('training/phishing', 'livewire.training.phishing-simulation')
        ->name('training.phishing');

});

// --- ADD THIS NEW ADMIN GROUP ---
// This adds the protected /admin/dashboard route
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::view('/dashboard', 'admin.dashboard') // We will create this view
        ->name('dashboard');

    // Add other admin routes here later
    // Route::get('/users', ...)
});


// --- ADD THESE NEW GOOGLE OAUTH ROUTES ---
Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');

// We DO NOT need `require __DIR__.'/auth.php';` because your project
// handles this automatically in bootstrap/app.php