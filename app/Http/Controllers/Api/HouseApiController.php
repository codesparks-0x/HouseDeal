<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\HouseService;
use Illuminate\Http\Request;

class HouseApiController extends Controller
{
    protected $houseService;

    public function __construct(HouseService $houseService)
    {
        $this->houseService = $houseService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['keyword', 'type', 'status', 'min_price', 'max_price']);
        $houses  = $this->houseService->search($filters, (int) $request->get('per_page', 12));
        return response()->json(['success' => true, 'data' => $houses]);
    }

    public function show($id)
    {
        $house = $this->houseService->getDetail($id);
        return response()->json(['success' => true, 'data' => $house]);
    }

    public function featured()
    {
        $houses = $this->houseService->getFeatured(8);
        return response()->json(['success' => true, 'data' => $houses]);
    }

    public function myHouses(Request $request)
    {
        $houses = $request->user()->houses()->latest()->paginate(15);
        return response()->json(['success' => true, 'data' => $houses]);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|string|max:255',
            'type'  => 'required|in:new,second,rent',
            'price' => 'nullable|numeric|min:0',
        ]);

        $house = $this->houseService->create($request->all(), $request->user()->id);
        return response()->json(['success' => true, 'data' => $house], 201);
    }

    public function update(Request $request, $id)
    {
        $house = $this->houseService->update($id, $request->all());
        return response()->json(['success' => true, 'data' => $house]);
    }

    public function destroy(Request $request, $id)
    {
        $this->houseService->delete($id);
        return response()->json(['success' => true, 'message' => '已删除']);
    }
}
