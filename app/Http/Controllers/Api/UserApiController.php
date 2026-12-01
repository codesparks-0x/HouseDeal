<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use App\Services\ViewingService;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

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

    /**
     * API 登录：校验账号密码，签发 Sanctum token。
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json(['success' => false, 'error' => '邮箱或密码错误'], 401);
        }

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'success' => true,
            'token'   => $token,
            'user'    => $user,
        ]);
    }

    /**
     * API 登出：撤销当前请求使用的 token。
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['success' => true, 'message' => '已退出登录']);
    }
}
