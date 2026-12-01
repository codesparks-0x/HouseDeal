<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AgentService;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    protected $agentService;

    public function __construct(AgentService $agentService)
    {
        $this->agentService = $agentService;
    }

    /**
     * Display a listing of agents.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['keyword']);
        $agents  = $this->agentService->search($filters, 15);
        return view('admin.agents.index', compact('agents'));
    }

    /**
     * Show the form for creating a new agent.
     */
    public function create()
    {
        return view('admin.agents.create');
    }

    /**
     * Store a newly created agent.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name'       => 'required|string|max:255',
            'phone'      => 'nullable|string|max:20',
            'email'      => 'nullable|email|max:255',
            'agency'     => 'nullable|string|max:255',
            'license_no' => 'nullable|string|max:50',
            'description'=> 'nullable|string',
            'rating'     => 'nullable|numeric|min:0|max:5',
        ]);

        $this->agentService->create($request->all());
        return redirect()->route('admin.agents.index')->with('success', '经纪人添加成功');
    }

    /**
     * Show the form for editing the specified agent.
     */
    public function edit($id)
    {
        $agent = $this->agentService->getDetail($id);
        return view('admin.agents.edit', compact('agent'));
    }

    /**
     * Update the specified agent.
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name'       => 'required|string|max:255',
            'phone'      => 'nullable|string|max:20',
            'email'      => 'nullable|email|max:255',
            'agency'     => 'nullable|string|max:255',
            'license_no' => 'nullable|string|max:50',
            'description'=> 'nullable|string',
            'rating'     => 'nullable|numeric|min:0|max:5',
        ]);

        $this->agentService->update($id, $request->all());
        return redirect()->route('admin.agents.index')->with('success', '经纪人更新成功');
    }

    /**
     * Remove the specified agent.
     */
    public function destroy($id)
    {
        $this->agentService->delete($id);
        return redirect()->route('admin.agents.index')->with('success', '经纪人已删除');
    }
}
