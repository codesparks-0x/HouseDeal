<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Agent;
use Illuminate\Http\Request;

class AgentApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Agent::query();
        if ($keyword = $request->get('keyword')) {
            $query->where('name', 'like', "%{$keyword}%")->orWhere('agency', 'like', "%{$keyword}%");
        }
        $agents = $query->latest()->paginate($request->get('per_page', 12));
        return response()->json(['success' => true, 'data' => $agents]);
    }
}
