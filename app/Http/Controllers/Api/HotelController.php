<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function index() { return response()->json(Hotel::orderBy('id','desc')->get(), 200); }

    public function show($id)
    {
        $h = Hotel::find($id);
        if (!$h) return response()->json(['message'=>'Hotel not found.'], 404);
        return response()->json($h, 200);
    }

    public function store(Request $request)
    {
        // ตัวอย่าง 400 (ตามโจทย์)
        if (!$request->has(['name','location'])) {
            return response()->json(['message'=>'Bad request.'], 400);
        }

        $data = $request->validate([
            'name'             => ['required','string','max:255'],
            'location'         => ['required','string','max:255'],
            'price_per_night'  => ['required','numeric','min:0'],
            'rating'           => ['nullable','numeric','min:0','max:5'],
            'available_rooms'  => ['required','integer','min:0'],
            'description'      => ['nullable','string'],
        ]);

        $h = Hotel::create($data);
        return response()->json(['message'=>'Hotel created successfully.','hotel'=>$h], 201);
    }

    public function update(Request $request, $id)
    {
        $h = Hotel::find($id);
        if (!$h) return response()->json(['message'=>'Hotel not found.'], 404);

        $data = $request->validate([
            'name'             => ['sometimes','string','max:255'],
            'location'         => ['sometimes','string','max:255'],
            'price_per_night'  => ['sometimes','numeric','min:0'],
            'rating'           => ['sometimes','numeric','min:0','max:5'],
            'available_rooms'  => ['sometimes','integer','min:0'],
            'description'      => ['sometimes','string','nullable'],
        ]);

        $h->update($data);
        return response()->json(['message'=>'Hotel updated successfully.','hotel'=>$h], 200);
    }

    public function destroy($id)
    {
        $h = Hotel::find($id);
        if (!$h) return response()->json(['message'=>'Hotel not found.'], 404);

        $h->delete();
        return response()->json(['message'=>'Hotel deleted successfully.'], 200);
    }
}
