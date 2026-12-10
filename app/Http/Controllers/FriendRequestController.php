<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\FriendRequest;
use App\Models\Message;
use App\Events\FriendRequestSent;

class FriendRequestController extends Controller
{
    public function send(User $user)
{
    $existingRequest = FriendRequest::where(function ($query) use ($user) {
        $query->where('sender_id', auth()->id())
              ->where('receiver_id', $user->id);
    })
    ->orWhere(function ($query) use ($user) {
        $query->where('sender_id', $user->id)
              ->where('receiver_id', auth()->id());
    })
    ->first();

    if ($existingRequest) {

        if ($existingRequest->status == 'accepted') {
            return back()->with('error', 'You are already friends.');
        }

        if ($existingRequest->status == 'pending') {
            return back()->with('error', 'Friend request already exists.');
        }

        // If old request was rejected
        $existingRequest->sender_id = auth()->id();
        $existingRequest->receiver_id = $user->id;
        $existingRequest->status = 'pending';
        $existingRequest->save();

        return back()->with('success', 'Friend request sent.');
    }

    $friendRequest = FriendRequest::create([
    'sender_id' => auth()->id(),
    'receiver_id' => $user->id,
    'status' => 'pending',
    ]);

    broadcast(new FriendRequestSent($friendRequest));

    return back()->with('success', 'Friend request sent.');
}

    public function index(){
        $requests = auth()->user()->receivedFriendRequests()
        ->where('status','pending')->get();
        return view('friend-requests',compact('requests'));
    }

    public function accept(FriendRequest $friendRequest){
        if($friendRequest->receiver_id != auth()->id()){
            return back()->with('error', 'You cannot accpet this request');
        }
        $friendRequest->status = 'accepted';
        $friendRequest->save();

        return back()->with('success','Friend request accepted.');
    }

    public function reject(FriendRequest $friendRequest){
        if($friendRequest->receiver_id != auth()->id()){
            return back()->with('error','You cannot reject this request.');
        }

        $friendRequest->status = 'rejected';
        $friendRequest->save();

        return back()->with('success','Friend request rejected');
    
    } 

   public function friends()
{
    $userId = auth()->id();

    $sentRequests = FriendRequest::where('sender_id', $userId)
        ->where('status', 'accepted')
        ->with('receiver')
        ->get();

    $receivedRequests = FriendRequest::where('receiver_id', $userId)
        ->where('status', 'accepted')
        ->with('sender')
        ->get();

    foreach ($sentRequests as $request) {
        $request->unread_count = Message::where('sender_id', $request->receiver_id)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->count();
    }

    foreach ($receivedRequests as $request) {
        $request->unread_count = Message::where('sender_id', $request->sender_id)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->count();
    }

    $pendingRequests = FriendRequest::where('receiver_id', auth()->id())
    ->where('status', 'pending')
    ->count();

    return view('friends', compact(
    'sentRequests',
    'receivedRequests',
    'pendingRequests'
    ));

    return view('friends', compact('sentRequests', 'receivedRequests'));
}
}




// $sender = auth()->user();

//         if($sender->id === $user->id){
//             return back()->with('error','You cannnot send a friend request to yourself');
//         }

//         $existingRequest = FriendRequest::where('sender_id', $sender->id)
//         ->where('receiver_id', '$user->id')
//         ->where('status','pending')->exists();

//         if($existingRequest){
//             return back()->with('error','Friend request already sent.');
//         }

//         FriendRequest::create([
//             'sender_id' => $sender_id,
//             'receiver_id' => $user_id,
//             'status' => 'pending',
//         ]);

//         return back()->with('success','Friend request sent.');