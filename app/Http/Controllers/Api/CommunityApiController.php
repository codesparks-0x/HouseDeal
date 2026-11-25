<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Community;
use Illuminate\Http\Request;

class CommunityApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Community::query();
        if ($keyword = $request->get('keyword')) {
            $query->where('name', 'like', "%{$keyword}%")->orWhere('city', 'like', "%{$keyword}%");
        }
        $communities = $query->latest()->paginate($request->get('per_page', 12));
        return response()->json(['success' => true, 'data' => $communities]);
    }

    public function show($id)
    {
        $community = Community::with('houses', 'facilities')->findOrFail($id);
        return response()->json(['success' => true, 'data' => $community]);
    }
}
