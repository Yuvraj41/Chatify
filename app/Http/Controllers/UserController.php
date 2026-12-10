<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\FriendRequest;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('id', '!=', auth()->id())->get();

        foreach ($users as $user) {

            $friendRequest = FriendRequest::where(function ($query) use ($user) {
                $query->where('sender_id', auth()->id())
                      ->where('receiver_id', $user->id);
            })
            ->orWhere(function ($query) use ($user) {
                $query->where('sender_id', $user->id)
                      ->where('receiver_id', auth()->id());
            })
            ->first();

            if (!$friendRequest) {

                $user->friend_status = 'none';

            } elseif ($friendRequest->status == 'accepted') {

                $user->friend_status = 'accepted';

            } elseif (
                $friendRequest->status == 'pending' &&
                $friendRequest->sender_id == auth()->id()
            ) {

                $user->friend_status = 'sent';

            } elseif (
                $friendRequest->status == 'pending' &&
                $friendRequest->receiver_id == auth()->id()
            ) {

                $user->friend_status = 'received';

            } else {

                $user->friend_status = 'none';

            }
        }

        return view('users', compact('users'));
    }
}
