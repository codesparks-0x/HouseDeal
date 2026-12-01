<?php

namespace App\Http\Controllers;

use App\Services\HouseService;
use Illuminate\Http\Request;

class HouseController extends Controller
{
    protected $houseService;

    public function __construct(HouseService $houseService)
    {
        $this->houseService = $houseService;
    }

    /**
     * Home page with featured and latest houses.
     */
    public function home()
    {
        $featured = $this->houseService->getFeatured(4);
        $houses   = $this->houseService->getLatest(8);
        return view('welcome', compact('featured', 'houses'));
    }

    /**
     * Display a listing of houses.
     */
    public function index(Request $request)
    {
        $filters  = $request->only(['keyword', 'type', 'status', 'min_price', 'max_price']);
        $houses   = $this->houseService->search($filters, 12);
        $featured = $this->houseService->getFeatured(4);
        return view('houses.index', compact('houses', 'featured'));
    }

    /**
     * Show the form for creating a new house.
     */
    public function create()
    {
        return view('houses.create');
    }

    /**
     * Store a newly created house.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'title'         => 'required|string|max:255',
            'description'   => 'nullable|string',
            'price'         => 'nullable|numeric|min:0',
            'rent_price'    => 'nullable|numeric|min:0',
            'type'          => 'required|in:new,second,rent',
            'city'          => 'nullable|string|max:50',
            'district'      => 'nullable|string|max:50',
            'address'       => 'nullable|string|max:255',
            'area'          => 'nullable|numeric|min:0',
            'bedrooms'      => 'nullable|integer|min:0',
            'living_rooms'  => 'nullable|integer|min:0',
            'bathrooms'     => 'nullable|integer|min:0',
            'floor'         => 'nullable|string',
            'total_floor'   => 'nullable|string',
            'orientation'   => 'nullable|string|max:20',
            'decoration'    => 'nullable|string|max:20',
        ]);

        $this->houseService->create($request->all(), auth()->id());
        return redirect()->route('user.houses')->with('success', '房源发布成功');
    }

    /**
     * Display the specified house.
     */
    public function show($id)
    {
        $house   = $this->houseService->getDetail($id);
        $related = $this->houseService->getRelated($house);
        return view('houses.show', compact('house', 'related'));
    }

    /**
     * Show the form for editing the specified house.
     */
    public function edit($id)
    {
        // 仅允许编辑本人发布的房源，防止越权
        $house = auth()->user()->houses()->findOrFail($id);
        return view('houses.edit', compact('house'));
    }

    /**
     * Update the specified house.
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'title'         => 'required|string|max:255',
            'description'   => 'nullable|string',
            'price'         => 'nullable|numeric|min:0',
            'rent_price'    => 'nullable|numeric|min:0',
            'type'          => 'required|in:new,second,rent',
            'city'          => 'nullable|string|max:50',
            'district'      => 'nullable|string|max:50',
            'address'       => 'nullable|string|max:255',
            'area'          => 'nullable|numeric|min:0',
            'bedrooms'      => 'nullable|integer|min:0',
            'living_rooms'  => 'nullable|integer|min:0',
            'bathrooms'     => 'nullable|integer|min:0',
            'floor'         => 'nullable|string',
            'total_floor'   => 'nullable|string',
            'orientation'   => 'nullable|string|max:20',
            'decoration'    => 'nullable|string|max:20',
        ]);

        // 仅允许更新本人发布的房源，防止越权
        $house = auth()->user()->houses()->findOrFail($id);
        $this->houseService->update($house->id, $request->all());
        return redirect()->route('user.houses')->with('success', '房源更新成功');
    }

    /**
     * Remove the specified house.
     */
    public function destroy($id)
    {
        // 仅允许删除本人发布的房源，防止越权
        $this->houseService->deleteForUser((int) $id, (int) auth()->id());
        return redirect()->back()->with('success', '房源已删除');
    }
}
