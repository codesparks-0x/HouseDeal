<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CommunityService;
use Illuminate\Http\Request;

class CommunityApiController extends Controller
{
    protected $communityService;

    public function __construct(CommunityService $communityService)
    {
        $this->communityService = $communityService;
    }

    public function index(Request $request)
    {
        $filters    = $request->only(['keyword']);
        $communities = $this->communityService->search($filters, (int) $request->get('per_page', 12));
        return response()->json(['success' => true, 'data' => $communities]);
    }

    public function show($id)
    {
        $community = $this->communityService->getDetail((int) $id);
        return response()->json(['success' => true, 'data' => $community]);
    }
}
