<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RoomType;
use Illuminate\Support\Facades\Storage;

class RoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::get();
        return view('backend.room_types.index', [
            'roomTypes' => $roomTypes
        ]);
    }

    public function create()
    {
        return view('backend.room_types.create');
    }

    public function store(Request $request)
    {
        // dd($request->all());

        // CHANGED: validate instead of $request->all()
        $data = $request->validate([
            'thumbnail'     => 'required|image|max:2048', // max 2 MB
            'price'         => 'required|numeric|min:0',
            'name'          => 'required|string|max:255',
            'star'          => 'required|integer|between:1,5',
            'accessories'   => 'nullable|array',
            'accessories.*' => 'string',
            'description'   => 'nullable|string',

        ]);

        // ADDED: upload the image and save its path
        $data['thumbnail'] = $request->file('thumbnail')->store('room-types', 'public');

        // CHANGED: the selector already sends an array, so explode/array_reduce is removed
        $data['accessories'] = $data['accessories'] ?? [];

        RoomType::create($data);

        return redirect(route('room-types.index'));
        
    }
        public function edit(RoomType $roomType)
    {
        return view('backend.room_types.edit', compact('roomType'));
    }

    public function update(Request $request, RoomType $roomType)
    {
        $data = $request->validate([
            'thumbnail'     => 'nullable|image|max:2048',
            'price'         => 'required|numeric|min:0',
            'name'          => 'required|string|max:255',
            'star'          => 'required|integer|between:1,5',
            'accessories'   => 'nullable|array',
            'accessories.*' => 'string',
            'description'   => 'nullable|string',
        ]);

        if ($request->hasFile('thumbnail')) {
            Storage::disk('public')->delete($roomType->thumbnail);
            $data['thumbnail'] = $request->file('thumbnail')->store('room-types', 'public');
        }

        $data['accessories'] = $data['accessories'] ?? [];

        $roomType->update($data);

        return redirect(route('room-types.index'));
    }
    public function destroy(RoomType $roomType){

        $roomType->delete();

        return redirect(route('room-types.index'));
    }


    
}
