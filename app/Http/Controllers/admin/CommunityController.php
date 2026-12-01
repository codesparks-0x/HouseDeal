<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CommunityService;
use Illuminate\Http\Request;

class CommunityController extends Controller
{
    protected $communityService;

    public function __construct(CommunityService $communityService)
    {
        $this->communityService = $communityService;
    }

    /**
     * Display a listing of communities.
     */
    public function index(Request $request)
    {
        $filters     = $request->only(['keyword', 'city']);
        $communities = $this->communityService->search($filters, 15);
        return view('admin.communities.index', compact('communities'));
    }

    /**
     * Show the form for creating a new community.
     */
    public function create()
    {
        return view('admin.communities.create');
    }

    /**
     * Store a newly created community.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name'          => 'required|string|max:255',
            'city'          => 'nullable|string|max:50',
            'district'      => 'nullable|string|max:50',
            'address'       => 'nullable|string|max:255',
            'build_year'    => 'nullable|integer|min:1900|max:' . date('Y'),
            'developer'     => 'nullable|string|max:255',
            'green_rate'    => 'nullable|numeric|min:0|max:100',
            'avg_price'     => 'nullable|integer|min:0',
            'description'   => 'nullable|string',
        ]);

        $this->communityService->create($request->all());
        return redirect()->route('admin.communities.index')->with('success', '小区添加成功');
    }

    /**
     * Display the specified community.
     */
    public function show($id)
    {
        $community = $this->communityService->getDetail($id);
        return view('admin.communities.show', compact('community'));
    }

    /**
     * Show the form for editing the specified community.
     */
    public function edit($id)
    {
        $community = $this->communityService->getById($id);
        return view('admin.communities.edit', compact('community'));
    }

    /**
     * Update the specified community.
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name'          => 'required|string|max:255',
            'city'          => 'nullable|string|max:50',
            'district'      => 'nullable|string|max:50',
            'address'       => 'nullable|string|max:255',
            'build_year'    => 'nullable|integer|min:1900|max:' . date('Y'),
            'developer'     => 'nullable|string|max:255',
            'green_rate'    => 'nullable|numeric|min:0|max:100',
            'avg_price'     => 'nullable|integer|min:0',
            'description'   => 'nullable|string',
        ]);

        $this->communityService->update($id, $request->all());
        return redirect()->route('admin.communities.index')->with('success', '小区更新成功');
    }

    /**
     * Remove the specified community.
     */
    public function destroy($id)
    {
        $this->communityService->delete($id);
        return redirect()->route('admin.communities.index')->with('success', '小区已删除');
    }
}
