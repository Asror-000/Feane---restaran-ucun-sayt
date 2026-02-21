<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FoodsController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\TableReservationController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\UserController;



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


Route::get('/',[PageController::class,'homePage'])->name('home.page');
Route::get('/about',[PageController::class,'aboutPage'])->name('about.page');
Route::get('/book',[PageController::class,'bookPage'])->name('book.page');
Route::get('/menu',[PageController::class,'menuPage'])->name('menu.page');
Route::get('/all-menu',[PageController::class,'allMenu'])->name('all.menu');

//search
Route::get('/search', [SearchController::class, 'index'])->name('search');


// TableReservationController
Route::post('/table_reservations/store', [TableReservationController::class, 'store'])
    ->name('table_reservations.store');




Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth','role:admin,director'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function(){

        // ADMIN DASHBOARD
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::resource('categories', CategoryController::class);
        Route::resource('foods', FoodsController::class);
        Route::resource('tables', TableController::class);
        Route::resource('comments', CommentController::class);

        Route::resource('reservations', TableReservationController::class)
            ->only(['index','edit','update','destroy']);

//user
Route::get('/users',[UserController::class,'userPage'])->name('user.page');
Route::get('/users/edit/{user}',[UserController::class,'userEdit'])->name('user.edit');
Route::put('/users/edit/{user}',[UserController::class,'userUpdate'])->name('user.update');
Route::delete('/users/delete/{user}',[UserController::class,'userDelete'])->name('user.delete');


});


require __DIR__.'/auth.php';

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


