<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\NasController;
use App\Http\Controllers\RadPostAuthController;
use App\Http\Controllers\RadiusUserController;
use App\Http\Controllers\ProfileController;

// Halaman Depan redirect ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Route Authentication
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Route Dashboard (Hanya bisa diakses setelah login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        // Contoh mengambil data NAS untuk ditampilkan
        $nasCount = \App\Models\Nas::count();
        $userCount = \App\Models\RadCheck::count();
        $profileCount = \App\Models\RadGroupReply::count();
        $recentLogs = \App\Models\RadPostAuth::orderBy('authdate', 'desc')->take(5)->get();
        
        // Get top 10 users with most usage
        $topUsers = \App\Models\RadCheck::query()
            ->leftJoin('radusergroup', 'radcheck.username', '=', 'radusergroup.username')
            ->select('radcheck.username', 'radcheck.id', 'radusergroup.groupname')
            ->whereIn('radcheck.attribute', ['Cleartext-Password', 'User-Password', 'MD5-Password'])
            ->distinct()
            ->get()
            ->map(function ($user) {
                // Load latest usage for each user
                $user->load('latestUsage');
                return $user;
            })
            ->sortByDesc(function ($user) {
                $input = $user->latestUsage?->acctinputoctets ?? 0;
                $output = $user->latestUsage?->acctoutputoctets ?? 0;
                return $input + $output;
            })
            ->take(10);
        
        return view('dashboard', compact('nasCount', 'userCount', 'profileCount', 'recentLogs', 'topUsers'));
    })->name('dashboard');
    
    // Di sini Anda bisa menambahkan Route Resource untuk NAS, User, dll
    Route::get('nas/export', [NasController::class, 'export'])->name('nas.export');
    Route::post('nas/import', [NasController::class, 'import'])->name('nas.import');
    Route::resource('nas', NasController::class);
    Route::get('radpostauth', [RadPostAuthController::class, 'index'])->name('radpostauth.index');
    Route::get('users/export', [RadiusUserController::class, 'export'])->name('users.export');
    Route::post('users/import', [RadiusUserController::class, 'import'])->name('users.import');
    Route::get('/users/check-username', [App\Http\Controllers\RadiusUserController::class, 'checkUsername'])->name('users.check-username');
    Route::get('/users/usage-details', [App\Http\Controllers\RadiusUserController::class, 'getUsageDetails'])->name('users.usage-details');
    Route::resource('users', RadiusUserController::class);
    Route::get('profiles/export', [ProfileController::class, 'export'])->name('profiles.export');
    Route::post('profiles/import', [ProfileController::class, 'import'])->name('profiles.import');
    Route::resource('profiles', ProfileController::class);

});
