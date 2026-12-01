<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DealService;
use Illuminate\Http\Request;

class DealController extends Controller
{
    protected $dealService;

    public function __construct(DealService $dealService)
    {
        $this->dealService = $dealService;
    }

    /**
     * Display a listing of deals.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['status', 'keyword']);
        $deals   = $this->dealService->search($filters, 15);
        return view('admin.deals.index', compact('deals'));
    }

    /**
     * Show the form for editing the specified deal.
     */
    public function edit($id)
    {
        $deal = $this->dealService->getDetail($id);
        return view('admin.deals.edit', compact('deal'));
    }

    /**
     * Update the specified deal.
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'status'     => 'required|in:pending,deposit,contract,done,canceled',
            'deal_price' => 'nullable|numeric|min:0',
        ]);

        $this->dealService->updateStatus($id, $request->get('status'), $request->get('deal_price'));
        return redirect()->route('admin.deals.index')->with('success', '交易状态更新成功');
    }

    /**
     * Remove the specified deal.
     */
    public function destroy($id)
    {
        $this->dealService->delete($id);
        return redirect()->route('admin.deals.index')->with('success', '交易记录已删除');
    }
}
