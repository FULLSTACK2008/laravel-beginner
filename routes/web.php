<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Inter;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use function Laravel\Prompts\alert;

Route::middleware(['auth'])->group(function(){
    


Route::post('/form', [Inter::class, 'CreateForm']);

Route::get('/add', [Inter::class, 'showAddForm']);



Route::get('/', [Inter::class, 'getAllStudents']);

Route::post('/students', [Inter::class, 'ShowStudents']);


Route::get('/students/{id}', [Inter::class, 'getIndexStudent']);


Route::post('/students/{id}', [Inter::class, 'UpdateStudent']);

Route::get('/logout',[Inter::class,'logoutStudent']);

Route::delete('/students/{id}', [Inter::class, 'DeleteStudent']);
});


Route::middleware(['guest'])->group(function(){



Route::get('/register', [Inter::class, 'RegisterStudent']);

Route::post('/register', [Inter::class, 'RegisterStudent']);

Route::post('/login', [AuthController::class, 'loginUser']);

Route::get('/login', [Inter::class, 'LoginStudent'])->name('login');

Route::post('/signUp', [AuthController::class, 'signupUser']);
});
