<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Events\MessageReceived;
use App\Models\Message;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class ProcessMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Message $message)
    {
    }

    public function handle(): void
    {
        // 1. Sanitize message content (simple example)
        $cleanText = strip_tags($this->message->message);

        // 2. Append metadata
        $metadata = [
            'length' => mb_strlen($cleanText),
            'processed_by' => 'ProcessMessage',
            'processed_at' => now()->toDateTimeString(),
        ];

        // 3. Update message record
        $this->message->update([
            'message'      => $cleanText,
            'metadata'     => $metadata,
            'processed' => true
        ]);

        // 4. Broadcast event
        event(new MessageReceived($this->message->fresh()));
    }
}
