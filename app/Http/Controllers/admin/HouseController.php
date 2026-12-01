<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
     * Display a listing of houses.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['keyword', 'status']);
        $houses  = $this->houseService->search($filters, 15);
        return view('admin.houses.index', compact('houses'));
    }

    /**
     * Show the form for creating a new house.
     */
    public function create()
    {
        return view('admin.houses.create');
    }

    /**
     * Store a newly created house.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'title'       => 'required|string|max:255',
            'price'       => 'nullable|numeric|min:0',
            'type'        => 'required|in:new,second,rent',
            'city'        => 'nullable|string|max:50',
            'district'    => 'nullable|string|max:50',
            'area'        => 'nullable|numeric|min:0',
            'bedrooms'    => 'nullable|integer|min:0',
            'status'      => 'required|in:sale,sold,rent,rented,offline',
        ]);

        $this->houseService->create($request->all(), auth()->id());
        return redirect()->route('admin.houses.index')->with('success', '房源添加成功');
    }

    /**
     * Display the specified house.
     */
    public function show($id)
    {
        $house = $this->houseService->getDetail($id);
        return view('admin.houses.show', compact('house'));
    }

    /**
     * Show the form for editing the specified house.
     */
    public function edit($id)
    {
        $house = $this->houseService->getById($id);
        return view('admin.houses.edit', compact('house'));
    }

    /**
     * Update the specified house.
     */
    public function update(Request $request, $id)
    {
        $this->houseService->update($id, $request->all());
        return redirect()->route('admin.houses.index')->with('success', '房源更新成功');
    }

    /**
     * Remove the specified house.
     */
    public function destroy($id)
    {
        $this->houseService->delete($id);
        return redirect()->route('admin.houses.index')->with('success', '房源已删除');
    }
}
