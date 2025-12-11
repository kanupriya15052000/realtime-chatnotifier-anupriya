<?php

namespace App\Events;

use App\Models\Message;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageReceived implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Message $message)
    {
    }

    /**
     * The channel the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        // Must match: pusher.subscribe('messages.channel')
        return [
            new Channel('messages.channel'),
        ];
    }

    /**
     * Custom event name (what JS listens to).
     */
    public function broadcastAs(): string
    {
        // Must match: channel.bind('message.received', ...)
        return 'message.received';
    }

    /**
     * Payload sent to the frontend.
     */
    public function broadcastWith(): array
    {
       

        return [
            'id'        => $this->message->id,
            'sender_id' => $this->message->sender_id,
            'message'   => $this->message->message,
            'metadata'  => $this->message->metadata,
        ];
    }
}
