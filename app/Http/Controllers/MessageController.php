<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Mark a message as read.
     */
    public function markAsRead($id)
    {
        $this->userService->markMessageRead(auth()->user(), $id);
        return response()->json(['success' => true]);
    }

    /**
     * Mark all messages as read.
     */
    public function markAllAsRead()
    {
        $this->userService->markAllMessagesRead(auth()->user());
        return redirect()->back()->with('success', '所有消息已标记为已读');
    }
}
