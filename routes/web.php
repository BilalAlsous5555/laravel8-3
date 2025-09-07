<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostsController;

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
// Route::view('/','home.index')->name('home.index');
// Route::view('/contact','home.contact')->name('home.contact');
$posts = [
    1 => [
        'title' => 'intro to laravel',
        'content' => 'routes in laravel',
        'is_new' => true 
    ],
    2 => [
        'title' => 'intro to JS',
        'content' => 'Events in JS',
        'is_new' => false 
    ],
    3 => [
        'title' => 'intro to HTML',
        'content' => 'Tags in Html',
        'is_new' => false 
    ]
];
Route::patch('/posts/{post}/restore',[PostsController::class,'restore'])->name('posts.restore');

Route::get('/', [HomeController::class , 'home'])->name('home.index')
// ->middleware('auth')
;
Route::get('/contact', [HomeController::class , 'contact'])->name('home.contact');
Route::resource('posts',PostsController::class);
Auth::routes();
Route::get('recent-posts/{days_ago?}', function($days_ago = 20){
    return "BlogPosts From " . $days_ago ."days ago";
});

Route::prefix('fun')->name('fun.')->group(function () use($posts){
    Route::get('/response' , function () use($posts){
        return response($posts , 201)
        ->header('Content-Type','application\json')
        ->cookie('MY_COOKIE','123' ,3600);
    })->name('response');

    Route::get('/away',function () {
        return redirect()->away('https://google.com');
    })->name('away');

    Route::get('/json' , function () use($posts){
        return response()->json($posts);
    })->name('json');

    Route::get('/download' , function(){
        return response()->download(public_path('cute-little-boy-head-comic-character-free-vector.jpg'),'ddd.jpg');
    })->name('download');

    Route::get('/back',function(){
        return back();
    })->name('back');
});
