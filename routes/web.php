<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;




Route::get('users', [UserController::class, 'loadAllUsers'])->name('viewUsers');
Route::get('add/user', [UserController::class, 'loadAddUserForm'])->name('addUsers');

Route::post('add/user', [UserController::class, 'AddUser'])->name('AddUser');

Route::get('/edit/{id}', [UserController::class, 'loadEditForm']);
Route::get('/delete/{id}', [UserController::class, 'deleteUser']);

Route::post('/edit/user', [UserController::class, 'EditUser'])->name('EditUser');
