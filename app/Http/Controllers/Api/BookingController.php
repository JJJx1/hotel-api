<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BookingController extends Controller
{
    private function nights($in, $out): int {
        $d1 = Carbon::parse($in)->startOfDay();
        $d2 = Carbon::parse($out)->startOfDay();
        return max($d1->diffInDays($d2), 0);
    }

    public function index(Request $request)
    {
        $list = Booking::with('hotel')
            ->where('user_id', $request->user()->id)
            ->orderBy('id','desc')->get();
        return response()->json($list, 200);
    }

    public function show(Request $request, $id)
    {
        $b = Booking::with('hotel')->find($id);
        if (!$b) return response()->json(['message'=>'Booking not found.'], 404);
        if ($b->user_id !== $request->user()->id) return response()->json(['message'=>'Forbidden.'], 403);
        return response()->json($b, 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'hotel_id'  => ['required','exists:hotels,id'],
            'check_in'  => ['required','date'],
            'check_out' => ['required','date','after:check_in'],
            'guests'    => ['required','integer','min:1'],
            'status'    => ['nullable','in:pending,confirmed,modified,cancelled'],
        ]);

        $hotel  = Hotel::find($data['hotel_id']);
        $nights = $this->nights($data['check_in'], $data['check_out']);
        if ($nights <= 0) return response()->json(['message'=>'Invalid date range.'], 422);

        $total = $nights * (float)$hotel->price_per_night;

        $b = Booking::create([
            'user_id'     => $request->user()->id,
            'hotel_id'    => $data['hotel_id'],
            'check_in'    => $data['check_in'],
            'check_out'   => $data['check_out'],
            'guests'      => $data['guests'],
            'status'      => $data['status'] ?? 'confirmed',
            'total_price' => $total,
        ]);

        return response()->json(['message'=>'Booking created successfully.','booking'=>$b], 201);
    }

    public function update(Request $request, $id)
    {
        $b = Booking::find($id);
        if (!$b) return response()->json(['message'=>'Booking not found.'], 404);
        if ($b->user_id !== $request->user()->id) return response()->json(['message'=>'Forbidden.'], 403);

        $data = $request->validate([
            'check_in'  => ['sometimes','date'],
            'check_out' => ['sometimes','date','after:check_in'],
            'guests'    => ['sometimes','integer','min:1'],
            'status'    => ['sometimes','in:pending,confirmed,modified,cancelled'],
        ]);

        $ci = $data['check_in']  ?? $b->check_in;
        $co = $data['check_out'] ?? $b->check_out;

        $nights = $this->nights($ci, $co);
        if ($nights <= 0) return response()->json(['message'=>'Invalid date range.'], 422);

        $hotel = Hotel::find($b->hotel_id);
        $total = $nights * (float)$hotel->price_per_night;

        $b->update(array_merge($data, ['total_price'=>$total]));
        return response()->json(['message'=>'Booking updated successfully.','booking'=>$b], 200);
    }

    public function destroy(Request $request, $id)
    {
        $b = Booking::find($id);
        if (!$b) return response()->json(['message'=>'Booking not found.'], 404);
        if ($b->user_id !== $request->user()->id) return response()->json(['message'=>'Forbidden.'], 403);

        $b->delete();
        return response()->json(['message'=>'Booking deleted successfully.'], 200);
    }
}
