<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\House;
use App\Viewing;
use App\Message;
use Illuminate\Http\Request;

class UserApiController extends Controller
{
    public function favorites(Request $request)
    {
        $houses = $request->user()->favorites()->latest()->paginate(15);
        return response()->json(['success' => true, 'data' => $houses]);
    }

    public function toggleFavorite(Request $request, $id)
    {
        $house = House::findOrFail($id);
        $user = $request->user();
        if ($user->favorites()->where('house_id', $id)->exists()) {
            $user->favorites()->detach($id);
            return response()->json(['success' => true, 'message' => '已取消收藏']);
        }
        $user->favorites()->attach($id);
        return response()->json(['success' => true, 'message' => '收藏成功']);
    }

    public function viewings(Request $request)
    {
        $viewings = $request->user()->viewings()->with('house', 'agent')->latest()->paginate(15);
        return response()->json(['success' => true, 'data' => $viewings]);
    }

    public function storeViewing(Request $request)
    {
        $this->validate($request, [
            'house_id' => 'required|exists:houses,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'appointment_time' => 'required|date|after:now',
        ]);
        $house = House::findOrFail($request->house_id);
        $viewing = Viewing::create([
            'house_id' => $request->house_id,
            'user_id' => $request->user()->id,
            'agent_id' => $house->agent_id,
            'name' => $request->name,
            'phone' => $request->phone,
            'appointment_time' => $request->appointment_time,
            'remark' => $request->remark,
            'status' => Viewing::STATUS_PENDING,
        ]);
        return response()->json(['success' => true, 'data' => $viewing], 201);
    }

    public function messages(Request $request)
    {
        $messages = $request->user()->messages()->latest()->paginate(15);
        return response()->json(['success' => true, 'data' => $messages]);
    }

    public function markMessageRead(Request $request, $id)
    {
        $message = Message::where('user_id', $request->user()->id)->findOrFail($id);
        $message->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }
}
