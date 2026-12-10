<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FriendRequestController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\UserStatusController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function(){
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::get('/users', [UserController::class, 'index'])
    ->middleware('auth')
    ->name('users.index');

    //friend request
Route::post('/friends/request/{user}',[FriendRequestController::class,'send'])
->middleware('auth')->name('friends.request');

Route::get('/friend-requests', [FriendRequestController::class, 'index'])
    ->middleware('auth')
    ->name('friend-requests.index');

Route::post('/friend-requests/{friendRequest}/accept',[FriendRequestController::class,'accept'])
->middleware('auth')->name('friend-requests.accept');

Route::post('/friend-requests/{friendRequest}/reject',[FriendRequestController::class,'reject'])
->middleware('auth')->name('friend-requests.reject');

Route::get('/friends',[FriendRequestController::class,'friends'])
->middleware('auth')->name('friends.index');

//Message 
Route::get('/chat/{user}',[MessageController::class,'chat'])
->middleware('auth')->name('chat');

Route::post('/chat/{user}/send',[MessageController::class,'send'])
->middleware('auth')->name('chat.send');

//User online/offline status
Route::post('/user/online',[UserStatusController::class,'online'])
->middleware('auth')->name('user.online');

Route::post('/user/offline',[UserStatusController::class,'offline'])
->middleware('auth')->name('user.offline');

//delete message
Route::delete('/messages/{message}', [MessageController::class, 'destroy'])
    ->middleware('auth')
    ->name('messages.destroy');