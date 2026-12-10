<?php

namespace App\Events;

use App\Models\FriendRequest;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FriendRequestSent implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public $receiverId;

    public $senderId;

    public function __construct(FriendRequest $friendRequest)
    {
        $this->receiverId = $friendRequest->receiver_id;
        $this->senderId = $friendRequest->sender_id;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('friend-requests.' . $this->receiverId),
        ];
    }
}