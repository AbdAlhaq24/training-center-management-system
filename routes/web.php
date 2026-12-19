<?php

use App\Http\Controllers\CoursesController;
use App\Http\Controllers\StudentsController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'layouts.layout');
Route::get('/courses', [CoursesController::class, 'index'])->name('courses.index');
Route::get('/addcourse', [CoursesController::class, 'add'])->name('courses.add');
Route::post('/addcourse', [CoursesController::class, 'create'])->name('courses.create');
Route::delete('/deletecourse/{id}', [CoursesController::class, 'delete'])->name('courses.delete');

Route::get('/students', [StudentsController::class, 'index'])->name('students.index');
Route::get('/addstudent', [StudentsController::class, 'add'])->name('students.add');
Route::post('/addstudent', [StudentsController::class, 'create'])->name('students.create');
Route::delete('/deleteStudent/{id}', [StudentsController::class, 'delete'])->name('students.delete');

