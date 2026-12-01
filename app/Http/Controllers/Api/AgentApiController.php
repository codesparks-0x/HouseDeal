<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AgentService;
use Illuminate\Http\Request;

class AgentApiController extends Controller
{
    protected $agentService;

    public function __construct(AgentService $agentService)
    {
        $this->agentService = $agentService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['keyword']);
        $agents  = $this->agentService->search($filters, (int) $request->get('per_page', 12));
        return response()->json(['success' => true, 'data' => $agents]);
    }
}
