<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessMessage;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'sender_id' => ['required', 'integer'],
            'message'   => ['required', 'string', 'max:1000'],
        ]);

        // 1. Store message in DB (raw, not yet processed)
        $message = Message::create($data);

        // 2. Dispatch to queue
        ProcessMessage::dispatch($message);

        // 3. Return JSON with message ID
        return response()->json([
            'id'      => $message->id,
            'status'  => 'queued',
            'message' => 'Message stored and queued for processing.',
        ], 201);
    }
}
