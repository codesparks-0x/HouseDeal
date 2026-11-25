<?php

namespace App\Http\Controllers;

use App\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * Mark a message as read.
     */
    public function markAsRead($id)
    {
        $message = Message::where('user_id', auth()->id())->findOrFail($id);
        $message->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }

    /**
     * Mark all messages as read.
     */
    public function markAllAsRead()
    {
        Message::where('user_id', auth()->id())->where('is_read', false)->update(['is_read' => true]);
        return redirect()->back()->with('success', '所有消息已标记为已读');
    }
}
