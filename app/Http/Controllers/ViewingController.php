<?php

namespace App\Http\Controllers;

use App\Services\ViewingService;
use Illuminate\Http\Request;

class ViewingController extends Controller
{
    protected $viewingService;

    public function __construct(ViewingService $viewingService)
    {
        $this->viewingService = $viewingService;
    }

    /**
     * Store a viewing appointment.
     */
    public function store(Request $request, $houseId)
    {
        $this->validate($request, [
            'name'              => 'required|string|max:255',
            'phone'             => 'required|string|max:20',
            'appointment_time'  => 'required|date|after:now',
            'remark'            => 'nullable|string|max:500',
        ]);

        $this->viewingService->create([
            'house_id'         => $houseId,
            'name'             => $request->name,
            'phone'            => $request->phone,
            'appointment_time' => $request->appointment_time,
            'remark'           => $request->remark,
        ], auth()->id());

        return redirect()->back()->with('success', '看房预约提交成功，经纪人将尽快与您确认');
    }

    /**
     * Cancel a viewing.
     */
    public function cancel($id)
    {
        $this->viewingService->cancel($id, auth()->id());
        return redirect()->back()->with('success', '预约已取消');
    }
}
