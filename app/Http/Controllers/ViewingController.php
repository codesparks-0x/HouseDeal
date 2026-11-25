<?php

namespace App\Http\Controllers;

use App\Viewing;
use App\House;
use App\Message;
use Illuminate\Http\Request;

class ViewingController extends Controller
{
    /**
     * Store a viewing appointment.
     */
    public function store(Request $request, $houseId)
    {
        $house = House::findOrFail($houseId);

        $this->validate($request, [
            'name'              => 'required|string|max:255',
            'phone'             => 'required|string|max:20',
            'appointment_time'  => 'required|date|after:now',
            'remark'            => 'nullable|string|max:500',
        ]);

        $viewing = Viewing::create([
            'house_id'         => $houseId,
            'user_id'          => auth()->id(),
            'agent_id'         => $house->agent_id,
            'name'             => $request->name,
            'phone'            => $request->phone,
            'appointment_time' => $request->appointment_time,
            'remark'           => $request->remark,
            'status'           => Viewing::STATUS_PENDING,
        ]);

        // Notify agent if exists
        if ($house->agent && $house->agent->user_id) {
            Message::create([
                'user_id'     => $house->agent->user_id,
                'from_user_id'=> auth()->id(),
                'type'        => Message::TYPE_VIEWING,
                'title'       => '新的看房预约',
                'content'     => "用户 {$request->name} 预约了 {$house->title} 的看房，时间：{$request->appointment_time}",
                'link_url'    => route('houses.show', $houseId),
            ]);
        }

        return redirect()->back()->with('success', '看房预约提交成功，经纪人将尽快与您确认');
    }

    /**
     * Cancel a viewing.
     */
    public function cancel($id)
    {
        $viewing = Viewing::where('user_id', auth()->id())->findOrFail($id);
        $viewing->update(['status' => Viewing::STATUS_CANCELED]);
        return redirect()->back()->with('success', '预约已取消');
    }
}
