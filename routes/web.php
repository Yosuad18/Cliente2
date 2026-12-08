<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\FigtherController;
use App\Http\Controllers\RecordController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

      
        Route::get('country/list', [CountryController::class, 'index'])->name('country.index');
        Route::get('country/create', [CountryController::class, 'create'])->name('country.create');
        Route::get('country/{id}', [CountryController::class, 'show'])->name('country.show');
        Route::get('country/{id}/edit', [CountryController::class, 'edit'])->name('country.edit');
        Route::put('country/{id}', [CountryController::class, 'update'])->name('country.update');
        Route::delete('country/{id}', [CountryController::class, 'destroy'])->name('country.destroy');
        Route::post('country/store', [CountryController::class, 'store'])->name('country.store');

        Route::get('figther/list', [FigtherController::class, 'index'])->name('figther.index');
        Route::get('figther/create', [FigtherController::class, 'create'])->name('figther.create');
        Route::get('figther/{id}', [FigtherController::class, 'show'])->name('figther.show');
        Route::get('figther/{id}/edit', [FigtherController::class, 'edit'])->name('figther.edit');
        Route::put('figther/{id}', [FigtherController::class, 'update'])->name('figther.update');
        Route::delete('figther/{id}', [FigtherController::class, 'destroy'])->name('figther.destroy');
        Route::post('figther/store', [FigtherController::class, 'store'])->name('figther.store');

        Route::get('record/list', [RecordController::class, 'index'])->name('record.index');
        Route::get('record/create', [RecordController::class, 'create'])->name('record.create');
        Route::get('record/{id}', [RecordController::class, 'show'])->name('record.show');
        Route::get('record/{id}/edit', [RecordController::class, 'edit'])->name('record.edit');
        Route::put('record/{id}', [RecordController::class, 'update'])->name('record.update');
        Route::delete('record/{id}', [RecordController::class, 'destroy'])->name('record.destroy');
        Route::post('record/store', [RecordController::class, 'store'])->name('record.store');


