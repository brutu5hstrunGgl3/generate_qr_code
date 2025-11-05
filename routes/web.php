<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExamController;

Route::get('/', function () {
    return view('test');
});

Route::get('/exams', [ExamController::class, 'index'])->name('exam.index');
Route::get('/exams/create', [ExamController::class, 'create'])->name('exam.create');
Route::post('/exams', [ExamController::class, 'store'])->name('exam.store');
Route::get('/exams/{id}/qr', [ExamController::class, 'showQr'])->name('exam.qr');
Route::delete('/exams/{id}', [ExamController::class, 'destroy'])->name('exams.destroy');
