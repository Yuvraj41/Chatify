<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\FriendRequest;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = User::where('id', '!=', auth()->id());

        // Search users by name or email
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        $users = $query->get();

        // Check friendship status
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

        return view('users', compact('users', 'search'));
    }
}