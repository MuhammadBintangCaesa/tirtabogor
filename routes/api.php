<?php

use Illuminate\Http\Request;
use App\Models\Destination;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::get('about', 'Api\DataController@get_about');

// route category
Route::get('categories', 'Api\DataController@get_categories');
Route::get('categories/{category}', 'Api\DataController@get_category_by_id');

// route article
Route::get('articles', 'Api\DataController@get_all_articles');
Route::get('articles/{article}', 'Api\DataController@get_article_by_id');

Route::get('/facilities', function() {
    // Ambil hanya fasilitas tambahan, exclude tiket masuk dan parkir
    return \App\Destination::whereNotNull('price')
        ->where('price', '>', 0)
        ->where(function($q) {
            $q->where('title', 'not like', '%Tiket Masuk%')
              ->where('title', 'not like', '%Parkir%');
        })
        ->get(['id','title','price']);
});
Route::get('/ticket-prices', function() {
    $dewasa = \App\Destination::where('title', 'like', '%Dewasa%')->first();
    $anak = \App\Destination::where('title', 'like', '%Anak%')->first();
    return [
        'dewasa' => $dewasa ? $dewasa->price : 0,
        'anak' => $anak ? $anak->price : 0
    ];
});
