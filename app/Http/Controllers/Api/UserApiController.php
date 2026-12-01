<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use App\Services\ViewingService;
use Illuminate\Http\Request;

class UserApiController extends Controller
{
    protected $userService;
    protected $viewingService;

    public function __construct(UserService $userService, ViewingService $viewingService)
    {
        $this->userService    = $userService;
        $this->viewingService = $viewingService;
    }

    public function favorites(Request $request)
    {
        $houses = $this->userService->myFavorites($request->user(), 15);
        return response()->json(['success' => true, 'data' => $houses]);
    }

    public function toggleFavorite(Request $request, $id)
    {
        $favorited = $this->userService->toggleFavorite($request->user(), $id);
        return response()->json(['success' => true, 'message' => $favorited ? '收藏成功' : '已取消收藏']);
    }

    public function viewings(Request $request)
    {
        $viewings = $this->viewingService->listForUser($request->user()->id, 15);
        return response()->json(['success' => true, 'data' => $viewings]);
    }

    public function storeViewing(Request $request)
    {
        $this->validate($request, [
            'house_id'         => 'required|exists:houses,id',
            'name'             => 'required|string|max:255',
            'phone'            => 'required|string|max:20',
            'appointment_time' => 'required|date|after:now',
        ]);

        $viewing = $this->viewingService->create($request->all(), $request->user()->id);
        return response()->json(['success' => true, 'data' => $viewing], 201);
    }

    public function messages(Request $request)
    {
        $messages = $this->userService->myMessages($request->user(), 15);
        return response()->json(['success' => true, 'data' => $messages]);
    }

    public function markMessageRead(Request $request, $id)
    {
        $this->userService->markMessageRead($request->user(), $id);
        return response()->json(['success' => true]);
    }
}
