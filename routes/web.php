<?php

use App\Http\Controllers\PostPageController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/',[PostPageController::class,'index'])->name('home');
Route::get('/posts/create', [PostPageController::class, 'create'])->name('posts.create');