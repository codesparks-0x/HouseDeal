<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use App\Services\ViewingService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $userService;
    protected $viewingService;

    public function __construct(UserService $userService, ViewingService $viewingService)
    {
        $this->userService    = $userService;
        $this->viewingService = $viewingService;
    }

    /**
     * User dashboard.
     */
    public function dashboard()
    {
        $data = $this->userService->getDashboardData(auth()->user());
        return view('user.dashboard', $data);
    }

    /**
     * My houses.
     */
    public function myHouses()
    {
        $houses = $this->userService->myHouses(auth()->user(), 10);
        return view('user.houses', compact('houses'));
    }

    /**
     * My favorites.
     */
    public function favorites()
    {
        $houses = $this->userService->myFavorites(auth()->user(), 10);
        return view('user.favorites', compact('houses'));
    }

    /**
     * Toggle favorite.
     */
    public function toggleFavorite($id)
    {
        $favorited = $this->userService->toggleFavorite(auth()->user(), $id);
        return redirect()->back()->with('success', $favorited ? '收藏成功' : '已取消收藏');
    }

    /**
     * My viewing appointments.
     */
    public function viewings()
    {
        $viewings = $this->viewingService->listForUser(auth()->id(), 10);
        return view('user.viewings', compact('viewings'));
    }

    /**
     * My messages.
     */
    public function messages()
    {
        $messages = $this->userService->myMessages(auth()->user(), 15);
        return view('user.messages', compact('messages'));
    }
}
