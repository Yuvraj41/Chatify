<?php

namespace App\Http\Controllers;
use App\Events\UserOnline;
use App\Events\UserOffline;
use Illuminate\Http\Request;

class UserStatusController extends Controller
{
   public function online(){
    $user = auth()->user();

    $user->update([
        'is_online' => true,
    ]);

    broadcast(new UserOnline($user->id));

    return response()->json([
        'success'=>true,
    ]);
   }

   public function offline(){
    $user = auth()->user();

    $user->update([
      'is_online'=>false,
      'last_seen_at'=>now(),
    ]);

    broadcast(new UserOffline($user->id));

    return response()->json([
        'success'=>true,
    ]);
   }
}
