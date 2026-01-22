<?php

Route::get('/', function(){return redirect('/home');});
Route::get('/home', 'UserController@home')->name('home');
Route::get('/blog', 'UserController@blog')->name('blog');
Route::get('/blog/{slug}', 'UserController@show_article')->name('blog.show');
Route::get('/destination', 'UserController@destination')->name('destination');
Route::get('/destination/{slug}', 'UserController@show_destination')->name('destination.show');
Route::get('/contact', 'UserController@contact')->name('contact');
Route::get('/galeri', 'GaleriController@galeri')->name('galeri');


Route::get('/login/admin', 'LoginControllerTes@login')->name('login-tes');
Route::post('/login/tes/action', 'LoginControllerTes@actionlogin')->name('login-tes-action');
Route::get('/register', 'LoginControllerTes@register')->name('register');
Route::post('/register', 'LoginControllerTes@actionregister')->name('register');
Route::post('/logout', 'LoginControllerTes@actionlogout')->name('logout');

Route::prefix('admin')->group(function(){

  Route::get('/', function(){
    return view('auth/login');
  });

  // handle route register
  Route::match(["GET", "POST"], "/register", function(){
    return redirect("/login/admin");
  })->name("register");

  Auth::routes();




  Route::get('/change-password', 'ChangePasswordController@changePassword')->name('change-password');
  Route::post('/change-password', 'ChangePasswordController@updatePassword' )->name('update-password');



  // Route Dashboard
  Route::get('/dashboard', 'DashboardController@index')->middleware('auth')->name("dashboard");

  // route categories
  Route::get('/categories/{category}/restore', 'CategoryController@restore')->name('categories.restore');
  Route::delete('/categories/{category}/delete-permanent', 'CategoryController@deletePermanent')->name('categories.delete-permanent');
  Route::get('/ajax/categories/search', 'CategoryController@ajaxSearch');
  Route::resource('categories', 'CategoryController')->middleware('auth');

  // route article
  Route::post('/articles/upload', 'ArticleController@upload')->name('articles.upload')->middleware('auth');
  Route::resource('/articles', 'ArticleController')->middleware('auth');

  // route destination
  Route::resource('/destinations', 'DestinationController')->middleware('auth');

  // Route about
  Route::get('/abouts', 'AboutController@index')->name('abouts.index')->middleware('auth');
  Route::get('/abouts/{about}/edit', 'AboutController@edit')->name('abouts.edit')->middleware('auth');
  Route::put('/abouts/{about}', 'AboutController@update')->name('abouts.update')->middleware('auth');

 //Route Upload
 Route::get('/upload', 'UploadController@upload')->middleware('auth');
 Route::post('/upload/proses', 'UploadController@proses_upload')->middleware('auth');

 //hapus File
 Route::get('/upload/hapus/{id}', 'UploadController@hapus')->middleware('auth');;
});

use App\Http\Controllers\BookingController;

Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::post('/booking/{id}/confirm', [BookingController::class, 'confirmPayment'])->name('booking.confirm');
Route::get('/booking/{id}/confirm', [BookingController::class, 'confirmPayment']);

// Admin Dashboard Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', 'AdminController@dashboard')->name('admin.dashboard');
    Route::get('/admin/transactions', 'AdminController@transactions')->name('admin.transactions');
    Route::get('/admin/transactions/search', 'AdminController@searchTransactions')->name('admin.transactions.search');
    Route::get('/admin/facilities', 'AdminController@facilities')->name('admin.facilities');
    Route::get('/admin/users', 'AdminController@users')->name('admin.users');
    Route::delete('/admin/users/{user}', 'AdminController@destroyUser')->name('admin.users.destroy');
});
