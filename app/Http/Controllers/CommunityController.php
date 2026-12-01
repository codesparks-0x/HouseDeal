<?php

namespace App\Http\Controllers;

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
        $communities = $this->communityService->search($filters, 12);
        return view('communities.index', compact('communities'));
    }

    /**
     * Display the specified community.
     */
    public function show($id)
    {
        $community = $this->communityService->getDetail($id);
        return view('communities.show', compact('community'));
    }
}
