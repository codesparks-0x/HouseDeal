<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ViewingService;
use Illuminate\Http\Request;

class ViewingController extends Controller
{
    protected $viewingService;

    public function __construct(ViewingService $viewingService)
    {
        $this->viewingService = $viewingService;
    }

    /**
     * Display a listing of viewings.
     */
    public function index(Request $request)
    {
        $filters  = $request->only(['status']);
        $viewings = $this->viewingService->search($filters, 15);
        return view('admin.viewings.index', compact('viewings'));
    }

    /**
     * Show the form for editing the specified viewing.
     */
    public function edit($id)
    {
        $viewing = $this->viewingService->getDetail($id);
        return view('admin.viewings.edit', compact('viewing'));
    }

    /**
     * Update the specified viewing (confirm / complete / cancel).
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'status' => 'required|in:pending,confirmed,completed,canceled',
        ]);

        $this->viewingService->updateStatus($id, $request->get('status'));
        return redirect()->route('admin.viewings.index')->with('success', '预约状态更新成功');
    }

    /**
     * Remove the specified viewing.
     */
    public function destroy($id)
    {
        $this->viewingService->delete($id);
        return redirect()->route('admin.viewings.index')->with('success', '预约记录已删除');
    }
}
