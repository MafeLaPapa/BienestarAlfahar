<?php

use App\Models\Timetable;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DateController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\MassageController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\MasseuseController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\WorkshopController;
use App\Http\Controllers\SelectionController;
use App\Http\Controllers\TimetableController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/home', [HomeController::class, 'index'])->name('home');

/* Usuarios */

Route::get('/users', [RegisterController::class, 'index'])->name('users.index');
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::get('/users/{user:name}', [RegisterController::class, 'show'])->name('users.show');

/* Masajes */

Route::get('/massages', [MassageController::class, 'index'])->name('massages.index');
Route::get('/massages/create', [MassageController::class, 'create'])->name('massages.create');
Route::get('/massages/{massage:name}', [MassageController::class, 'show'])->name('massages.show');
Route::get('/massages/{massage:name}/edit', [MassageController::class, 'edit'])->name('massages.edit');

/* Masajistas */

Route::get('/masseuses', [MasseuseController::class, 'index'])->name('masseuses.index');
Route::get('/masseuses/create', [MasseuseController::class, 'create'])->name('masseuses.create');
Route::get('/masseuses/{masseuse:name}', [MasseuseController::class, 'show'])->name('masseuses.show');
Route::get('/masseuses/{masseuse:name}/edit', [MasseuseController::class, 'edit'])->name('masseuses.edit');

/* Horarios */

Route::get('/timetables/{masseuse:name}', [TimetableController::class, 'index'])->name('timetables.index');
Route::get('/timetables/{masseuse:name}/create', [TimetableController::class, 'create'])->name('timetables.create');
Route::get('/timetables/{masseuse:name}/edit', [TimetableController::class, 'edit'])->name('timetables.edit');

/* Yoga */

Route::get('/programs', [ProgramController::class, 'index'])->name('programs.index');
Route::get('/programs/create', [ProgramController::class, 'create'])->name('programs.create');
Route::get('/programs/{program:package}', [ProgramController::class, 'show'])->name('programs.show');
Route::get('/programs/{program:package}/edit', [ProgramController::class, 'edit'])->name('programs.edit');

/* Citas de masajes */

Route::get('/dates', [DateController::class, 'index'])->name('dates.index');
Route::get('/dates/create', [DateController::class, 'create'])->name('dates.create');
Route::get('/dates/{date:name}', [DateController::class, 'show'])->name('dates.show');
Route::get('/dates/{date:name}/edit', [DateController::class, 'edit'])->name('dates.edit');

/* Clases de yoga */

Route::get('/workshops', [WorkshopController::class, 'index'])->name('workshops.index');
Route::get('/workshops/create', [WorkshopController::class, 'create'])->name('workshops.create');
Route::get('/workshops/{workshop:name}', [WorkshopController::class, 'show'])->name('workshops.show');
Route::get('/workshops/{workshop:name}/edit', [WorkshopController::class, 'edit'])->name('workshops.edit');

/* Informacion */

Route::get('/infos', [InfoController::class, 'index'])->name('infos.index');
Route::get('/infos/{year}/{month}', [InfoController::class, 'show'])->name('infos.show');
// Route::get('/balances/{year}/{month}', [BalanceController::class, 'showDetail'])->name('balances.showDetail');


