<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['keyword', 'role']);
        $users   = $this->userService->search($filters, 15);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit($id)
    {
        $user = $this->userService->getById($id);
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'role'  => 'required|in:admin,agent,user',
        ]);

        $this->userService->update($id, $request->only('name', 'email', 'phone', 'role'));
        return redirect()->route('admin.users.index')->with('success', '用户更新成功');
    }

    /**
     * Remove the specified user.
     */
    public function destroy($id)
    {
        $this->userService->delete($id);
        return redirect()->route('admin.users.index')->with('success', '用户已删除');
    }
}
