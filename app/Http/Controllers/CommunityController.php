<?php

namespace App\Http\Controllers;

use App\Community;
use Illuminate\Http\Request;

class CommunityController extends Controller
{
    /**
     * Display a listing of communities.
     */
    public function index(Request $request)
    {
        $query = Community::query();

        if ($keyword = $request->get('keyword')) {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('city', 'like', "%{$keyword}%")
                  ->orWhere('district', 'like', "%{$keyword}%");
            });
        }
        if ($city = $request->get('city')) {
            $query->where('city', $city);
        }

        $communities = $query->latest()->paginate(12);
        return view('communities.index', compact('communities'));
    }

    /**
     * Display the specified community.
     */
    public function show($id)
    {
        $community = Community::with('houses', 'facilities')->findOrFail($id);
        return view('communities.show', compact('community'));
    }
}
