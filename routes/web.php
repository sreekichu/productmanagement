<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// index,create,store,edit,show,update,destroy

// index-get route
// create-get route
// edit-get route
// show-get route
// store-post route
// update-patch/put route
// destroy-delete route

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [HomeController::class, 'index']);
Route::view('/dash','dash');
Route::get('/documents/kichu/laravel', [HomeController::class, 'open'])->name('document')->middleware('guest');
Route::get('/login', [SessionController::class,'login'])->name('login')->middleware('guest');
Route::post('/register', [SessionController::class, 'store'])->name('storeuserdetails')->middleware('guest');
Route::post('/login',[SessionController::class,'loginUser'])->name('login')->middleware('guest');
Route::view('/pros','admin.pros');
Route::middleware('auth')->group(function () {

    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::delete('/logout',[SessionController::class,'logOut'])->name('logout');
   
    Route::resource('/admin/products',ProductController::class);
});
