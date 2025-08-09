<?php
 
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;

use Illuminate\Support\Facades\Storage;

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
    return view('home');
})->name('home');
 
// Route::get('/about', [UserController::class, 'about'])->name('about');
 
Route::controller(AuthController::class)->group(function () {
    
    Route::get('register', 'register')->name('register');
    Route::post('register', 'registerSave')->name('register.save');
 
    Route::get('login', 'login')->name('login');
    Route::post('login', 'loginAction')->name('login.action');
 
    Route::get('logout', 'logout')->middleware('auth')->name('logout');
});
 
//Normal Users Routes List
Route::middleware(['auth', 'user-access:user'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/profile', [UserController::class, 'userprofile'])->name('profile');
    Route::get('/about', [UserController::class, 'about'])->name('about');
    Route::get('/contact', [UserController::class, 'contact'])->name('contact');
    Route::post('/contact/submit', [ContactController::class, 'submit'])->name('contact.submit');

    // Review Submission Route
    Route::post('/review/submit', [ReviewController::class, 'submit'])->name('reviews.submit');
   
});


//Admin Routes List
Route::middleware(['auth', 'user-access:admin'])->group(function () {
    Route::get('/admin/home', [HomeController::class, 'adminHome'])->name('admin/home');
    
    Route::get('/admin/profile', [AdminController::class, 'profilepage'])->name('admin/profile');
    Route::put('/admin/profile/update', [AdminController::class, 'updateProfile'])->name('admin/profile/update');
 
    Route::get('/admin/places', [PlaceController::class, 'index'])->name('admin/places');
    Route::get('/admin/places/create', [PlaceController::class, 'create'])->name('admin/places/create');
    Route::post('/admin/places/store', [PlaceController::class, 'store'])->name('admin/places/store');
    Route::get('/admin/places/show/{id}', [PlaceController::class, 'show'])->name('admin/places/show');
    Route::get('/admin/places/edit/{id}', [PlaceController::class, 'edit'])->name('admin/places/edit');
    Route::put('/admin/places/edit/{id}', [PlaceController::class, 'update'])->name('admin/places/update');
    Route::delete('/admin/places/destroy/{id}', [PlaceController::class, 'destroy'])->name('admin/places/destroy');

    Route::get('/places/{id}/map', [PlaceController::class, 'showMap'])->name('admin/places/showMap')->middleware('auth');

     // Review Management Route
     Route::get('/admin/reviews', [ReviewController::class, 'index'])->name('admin/reviews');
     Route::delete('/admin/reviews/destroy/{id}', [ReviewController::class, 'destroy'])->name('admin/reviews/destroy');


    //for managing user queries
    Route::get('/admin/contacts', [ContactController::class, 'index'])->name('admin/contacts');
    Route::get('/admin/contacts/create', [ContactController::class, 'create'])->name('admin/contacts/create');
    Route::get('/admin/contacts/destroy/{id}', [ContactController::class, 'destroy'])->name('admin/contacts/destroy');


    //for managing users acc
    Route::get('admin/users', [UserController::class, 'index'])->name('admin/users/index');
    Route::get('/admin/users/create', [UserController::class, 'create'])->name('admin/users/create');
    Route::post('/admin/users/store', [UserController::class, 'store'])->name('admin/users/store');
    Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])->name('admin/users/edit');
    Route::put('/admin/users/{user}', [UserController::class, 'update'])->name('admin/users/update');
    Route::delete('/admin/users/{user}/destroy/{id}', [UserController::class, 'destroy'])->name('admin/users/destroy');

});
