<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('category/create',[CategoryController::class,'create'])->name('category.create');
Route::post('/category',[CategoryController::class,'store'])->name('category.store');
Route::get('/category',[CategoryController::class,'index'])->name('category.index');
Route::delete('/category/destroy/{id}',[CategoryController::class,'destroy'])->name('category.destroy');
Route::get('/category/edit/{id}', [CategoryController::class, 'edit'])->name('category.edit');
Route::put('/category/update/{id}',[CategoryController::class,'update'])->name('category.update');

Route::resource('item',ItemController::class);

// Route::prefix('admin')->name('adminRoute.')->group(function(){
//     Route::get('dashboard', function () {
//         return 'admin/dashboard';
//     })->name('dashboard');

//     Route::get('static', function () {
//         return 'admin/dashboard/static';
//     })->name('static');

// });

Route::resource('admin',AdminController::class);
Route::resource('profile',ProfileController::class);
Route::resource('company',CompanyController::class);
Route::resource('device',DeviceController::class);
Route::resource('post',PostController::class);
Route::resource('blog',BlogController::class);
Route::resource('tag',TagController::class);
Route::resource('country',CountryController::class);
Route::resource('profile',ProfileController::class);
Route::resource('user',UserController::class);







