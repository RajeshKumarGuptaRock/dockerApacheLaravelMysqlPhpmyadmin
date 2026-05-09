<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', function () {
   // dd("Rajesh");
    return view('welcome');
});


Route::resource('posts', PostController::class);


Route::get('/debug-test', function () {

    $user = [
        'name' => 'Rajesh',
        'role' => 'Developer'
    ];

    return response()->json($user);
});
