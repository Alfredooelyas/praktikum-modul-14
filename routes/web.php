
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LoginController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'authenticate'])
        ->name('login.authenticate')
        ->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {

    Route::get('/', fn () => redirect()->route('employees.index'));

    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/profile', ProfileController::class)->name('profile');

    Route::resource('employees', EmployeeController::class);

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // BAB 5
    Route::get('/local-disk', function () {
        Storage::disk('local')->put('local-example.txt', 'This is local example content');
        return Storage::disk('local')->path('local-example.txt');
    });

    Route::get('/public-disk', function () {
        Storage::disk('public')->put('public-example.txt', 'This is public example content');
        return Storage::disk('public')->url('public-example.txt');
    });

    // BAB 6
    Route::get('/retrieve-local-file', function () {
        return Storage::disk('local')->exists('local-example.txt')
            ? Storage::disk('local')->get('local-example.txt')
            : 'File does not exist';
    });

    Route::get('/retrieve-public-file', function () {
        return Storage::disk('public')->exists('public-example.txt')
            ? Storage::disk('public')->get('public-example.txt')
            : 'File does not exist';
    });

    Route::get('/download-local-file', function () {
        return Storage::disk('local')->download('local-example.txt', 'local-file.txt');
    });

    Route::get('/download-public-file', function () {
        return Storage::disk('public')->download('public-example.txt', 'public-file.txt');
    });

    Route::get('/file-url', function () {
        return Storage::disk('public')->url('public-example.txt');
    });

    Route::get('/file-size', function () {
        return Storage::disk('local')->size('local-example.txt');
    });

    Route::get('/file-path', function () {
        return Storage::disk('local')->path('local-example.txt');
    });

    // BAB 7 - FORM UPLOAD
    Route::get('/upload-example', function () {
        return view('upload_example', ['pageTitle' => 'Upload Example']);
    });

    Route::post('/upload-example', function (Request $request) {
        $path = $request->file('avatar')->store('avatars', 'public');

        return Storage::disk('public')->url($path);
    })->name('upload-example');

    // BAB 7 - HAPUS FILE LOCAL
    Route::get('/delete-local-file', function () {
        Storage::disk('local')->delete('local-example.txt');

        return 'Deleted';
    });

    // BAB 7 - HAPUS FILE PUBLIC
    Route::get('/delete-public-file', function () {
        Storage::disk('public')->delete('public-example.txt');

        return 'Deleted';
    });

    Route::get('download-file/{employeeId}', [
    EmployeeController::class,
    'downloadFile'
])->name('employees.downloadFile');

});
