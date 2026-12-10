<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\User;
use App\Models\FriendRequest;
use App\Events\MessageSent;

class MessageController extends Controller
{
    public function chat(User $user){
        $myId= auth()->id();

        $isFriend = FriendRequest::where(function($query) use ($myId, $user){
             $query->where('sender_id',$myId)->where('receiver_id',$user->id);
        })
        ->orWhere(function($query) use ($myId,$user){
            $query->where('sender_id',$user->id)->where('receiver_id',$myId);
        })->where('status','accepted')->exists();
       
        if(!$isFriend){
            return redirect('/friends')->with('error','You can only chat with your friends');
        }

        // Mark unread messages as read
        Message::where('sender_id', $user->id)
        ->where('receiver_id', $myId)
        ->where('is_read', false)
        ->update([
            'is_read' => true,
        ]);

        $messages = Message::where(function ($query) use ($myId, $user) {
        $query->where('sender_id', $myId)
              ->where('receiver_id', $user->id);
        })
        ->orWhere(function ($query) use ($myId, $user) {
            $query->where('sender_id', $user->id)
                  ->where('receiver_id', $myId);
        })
        ->get();

    return view('chat', compact('user', 'messages'));
    }

    //send message
    public function send(Request $request, User $user)
{
    $myId = auth()->id();

    $isFriend = FriendRequest::where(function ($query) use ($myId, $user) {
        $query->where('sender_id', $myId)
              ->where('receiver_id', $user->id);
    })
    ->orWhere(function ($query) use ($myId, $user) {
        $query->where('sender_id', $user->id)
              ->where('receiver_id', $myId);
    })
    ->where('status', 'accepted')
    ->exists();

    if (!$isFriend) {
        return redirect('/friends')
            ->with('error', 'You can only message your friends.');
    }

    $request->validate([
        'message' => 'required|string',
    ]);

    $message = Message::create([
        'sender_id' => $myId,
        'receiver_id' => $user->id,
        'message' => $request->message,
    ]);

    broadcast(new MessageSent($message));

    return redirect()->route('chat', $user);
}

   public function destroy(Message $message){
    //message belongs to the logged-in user
    if($message->sender_id != auth()->id()){
        return back()->with('error','You can only delete your own message');
    }
    $message->delete();
    return back();
   }

}

