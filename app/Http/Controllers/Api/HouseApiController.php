<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\House;
use Illuminate\Http\Request;

class HouseApiController extends Controller
{
    public function index(Request $request)
    {
        $query = House::with('user', 'agent', 'community');
        if ($keyword = $request->get('keyword')) {
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")->orWhere('city', 'like', "%{$keyword}%")->orWhere('district', 'like', "%{$keyword}%");
            });
        }
        if ($type = $request->get('type')) $query->where('type', $type);
        if ($status = $request->get('status')) $query->where('status', $status);
        if ($min = $request->get('min_price')) $query->where('price', '>=', $min);
        if ($max = $request->get('max_price')) $query->where('price', '<=', $max);
        $houses = $query->latest()->paginate($request->get('per_page', 12));
        return response()->json(['success' => true, 'data' => $houses]);
    }

    public function show($id)
    {
        $house = House::with('user', 'agent', 'community', 'deals')->findOrFail($id);
        $house->incrementViewCount();
        return response()->json(['success' => true, 'data' => $house]);
    }

    public function featured()
    {
        $houses = House::featured()->latest()->limit(8)->get();
        return response()->json(['success' => true, 'data' => $houses]);
    }

    public function myHouses(Request $request)
    {
        $houses = $request->user()->houses()->latest()->paginate(15);
        return response()->json(['success' => true, 'data' => $houses]);
    }

    public function store(Request $request)
    {
        $this->validate($request, ['title' => 'required|string|max:255', 'type' => 'required|in:new,second,rent', 'price' => 'nullable|numeric|min:0']);
        $data = $request->all();
        $data['user_id'] = $request->user()->id;
        $house = House::create($data);
        return response()->json(['success' => true, 'data' => $house], 201);
    }

    public function update(Request $request, $id)
    {
        $house = House::where('user_id', $request->user()->id)->findOrFail($id);
        $house->update($request->all());
        return response()->json(['success' => true, 'data' => $house]);
    }

    public function destroy(Request $request, $id)
    {
        $house = House::where('user_id', $request->user()->id)->findOrFail($id);
        $house->delete();
        return response()->json(['success' => true, 'message' => '已删除']);
    }
}
